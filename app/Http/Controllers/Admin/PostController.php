<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Category, Media, Post, PostPhoto, Tag, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
class PostController extends Controller {
 /** Writer = Writer role without any staff role. Writers: own posts, draft/pending only. */
 private function isWriter(): bool {
  $u=auth()->user();
  return $u && $u->hasRole('Writer')
   && !$u->hasAnyRole(['Super Admin','Admin','Editor']);
 }
 private function guardOwn(Post $post): void {
  if ($this->isWriter()) abort_unless($post->author_id===auth()->id(),403);
 }
 public function index(Request $request) {
  abort_unless(auth()->user()->can('posts.view'),403);
  $posts = Post::with(['category','subcategory','author','tags'])
   ->when($this->isWriter(),fn($q)=>$q->where('author_id',auth()->id()))
   ->when($request->flag==='slider',fn($q)=>$q->where('is_slider',true))
   ->when($request->flag==='featured',fn($q)=>$q->where('is_featured',true))
   ->when($request->flag==='breaking',fn($q)=>$q->where('is_breaking',true))
   ->when($request->flag==='recommended',fn($q)=>$q->where('is_recommended',true))
   ->when($request->search,fn($q,$s)=>$q->where('title','like',"%$s%"))
   ->when($request->category_id,fn($q,$c)=>$q->where('category_id',$c))
   ->when($request->status,fn($q,$s)=>$q->where('status',$s))
   ->latest()->paginate(15)->withQueryString();
  $categories = Category::topLevel()->orderBy('sort_order')->get();
  return view('admin.posts.index',compact('posts','categories'));
 }
 public function create() {
  abort_unless(auth()->user()->can('posts.create'),403);
  return view('admin.posts.form',$this->formData(new Post(['status'=>'published','author_id'=>auth()->id()])));
 }
 public function store(Request $request) {
  abort_unless(auth()->user()->can('posts.create'),403);
  $post = DB::transaction(fn() => $this->save(new Post, $request));
  ActivityLog::create(['user_id'=>auth()->id(),'action'=>'posts.created','description'=>"Post created: {$post->title}"]);
  return redirect()->route('admin.posts.index')->with('success','Post created successfully.');
 }
 public function show(Post $post) {
  abort_unless(auth()->user()->can('posts.view'),403);
  $this->guardOwn($post);
  $post->load(['category','subcategory','author','tags','photos']);
  $commentCount = \Illuminate\Support\Facades\Schema::hasTable('comments')
   ? $post->comments()->count() : 0;
  $pendingComments = \Illuminate\Support\Facades\Schema::hasTable('comments')
   ? $post->comments()->where('status','pending')->count() : 0;
  $reactionTotal = \Illuminate\Support\Facades\Schema::hasTable('reactions')
   ? $post->reactions()->count() : 0;
  return view('admin.posts.show',compact('post','commentCount','pendingComments','reactionTotal'));
 }
 public function edit(Post $post) {
  abort_unless(auth()->user()->can('posts.edit'),403);
  $this->guardOwn($post);
  return view('admin.posts.form',$this->formData($post));
 }
 public function update(Request $request, Post $post) {
  abort_unless(auth()->user()->can('posts.edit'),403);
  $this->guardOwn($post);
  DB::transaction(fn() => $this->save($post,$request));
  ActivityLog::create(['user_id'=>auth()->id(),'action'=>'posts.updated','description'=>"Post updated: {$post->title}"]);
  return redirect()->route('admin.posts.index')->with('success','Post updated successfully.');
 }
 public function destroy(Post $post) {
  abort_unless(auth()->user()->can('posts.delete'),403);
  $this->guardOwn($post);
  $title = $post->title; $post->delete();
  ActivityLog::create(['user_id'=>auth()->id(),'action'=>'posts.deleted','description'=>"Post deleted: $title"]);
  return back()->with('success','Post deleted.');
 }
 /** Admin approves a writer's pending post -> published. */
 public function approve(Post $post) {
  abort_unless(auth()->user()->can('posts.edit') && !$this->isWriter(),403);
  $post->update(['status'=>'published','published_at'=>$post->published_at ?: now()]);
  ActivityLog::create(['user_id'=>auth()->id(),'action'=>'posts.approved',
   'description'=>"Post approved & published: {$post->title}"]);
  return back()->with('success','Post approved and published.');
 }
 /** Deleted Posts recycle bin. */
 public function deleted() {
  abort_unless(auth()->user()->can('posts.delete'),403);
  $posts = Post::onlyTrashed()->with(['category','author'])
   ->when($this->isWriter(),fn($q)=>$q->where('author_id',auth()->id()))
   ->latest('deleted_at')->paginate(20);
  return view('admin.posts.deleted',compact('posts'));
 }
 public function restore(int $id) {
  abort_unless(auth()->user()->can('posts.delete'),403);
  $post = Post::onlyTrashed()->findOrFail($id);
  $this->guardOwn($post);
  $post->restore();
  return back()->with('success',"Post restored: {$post->title}");
 }
 public function forceDelete(int $id) {
  abort_unless(auth()->user()->can('posts.delete') && !$this->isWriter(),403);
  $post = Post::onlyTrashed()->findOrFail($id);
  $title = $post->title; $post->forceDelete();
  return back()->with('success',"Post permanently deleted: $title");
 }
 /** Bulk Post Upload: CSV (title,summary,content,category,tags,status) or ZIP of .md/.txt/.html files. */
 public function bulkForm() {
  abort_unless(auth()->user()->can('posts.create'),403);
  return view('admin.posts.bulk');
 }
 public function bulkStore(Request $request) {
  abort_unless(auth()->user()->can('posts.create'),403);
  $request->validate(['file'=>'required|file|max:20480']);
  $file=$request->file('file'); $ext=strtolower($file->getClientOriginalExtension());
  $created=0; $skipped=0;
  $make=function($title,$summary,$content,$categoryName,$tags,$status) use (&$created,&$skipped) {
   $title=trim((string)$title); if ($title==='') { $skipped++; return; }
   if (Post::withTrashed()->where('slug',Str::slug($title))->exists()) { $skipped++; return; }
   $cat=null;
   if ($categoryName) $cat=Category::firstOrCreate(
    ['slug'=>Str::slug($categoryName)],['name'=>trim($categoryName)]);
   $status=in_array($status,['published','draft','pending']) ? $status : 'draft';
   if ($this->isWriter()) $status='pending';
   $post=Post::create(['title'=>$title,'summary'=>$summary ?: null,
    'content'=>$content ?: null,'category_id'=>$cat?->id,
    'author_id'=>auth()->id(),'status'=>$status,
    'published_at'=>$status==='published' ? now() : null]);
   if ($tags) {
    $ids=collect(explode(',',(string)$tags))->map(fn($t)=>trim($t))->filter()
     ->map(fn($n)=>Tag::firstOrCreate(['slug'=>Str::slug($n)],['name'=>$n])->id);
    $post->tags()->sync($ids);
   }
   $created++;
  };
  if ($ext==='csv' || $ext==='txt') {
   $rows=array_map('str_getcsv',file($file->getRealPath()));
   $head=array_map(fn($h)=>strtolower(trim($h)),array_shift($rows) ?? []);
   foreach ($rows as $row) {
    if (count($row)<1 || trim(implode('',$row))==='') continue;
    $d=array_combine($head,array_pad($row,count($head),null)) ?: [];
    $make($d['title'] ?? $row[0] ?? '',$d['summary'] ?? null,$d['content'] ?? null,
     $d['category'] ?? null,$d['tags'] ?? null,$d['status'] ?? 'draft');
   }
  } elseif ($ext==='zip' && class_exists('ZipArchive')) {
   $zip=new \ZipArchive();
   if ($zip->open($file->getRealPath())===true) {
    for ($i=0;$i<$zip->numFiles;$i++) {
     $name=$zip->getNameIndex($i);
     if (!preg_match('/\.(md|txt|html)$/i',$name)) continue;
     $body=$zip->getFromIndex($i);
     $title=trim(preg_replace('/^#+\s*/','',strtok($body,"\n")));
     if ($title==='' || strlen($title)>200) $title=pathinfo($name,PATHINFO_FILENAME);
     $make($title,null,'<p>'.nl2br(e($body)).'</p>',null,null,'draft');
    }
    $zip->close();
   }
  } else {
   return back()->withErrors(['file'=>'Please upload a .csv or .zip file.']);
  }
  ActivityLog::create(['user_id'=>auth()->id(),'action'=>'posts.bulk',
   'description'=>"Bulk upload: $created created, $skipped skipped"]);
  return redirect()->route('admin.posts.index')
   ->with('success',"Bulk upload done: $created posts created, $skipped skipped (duplicate/empty).");
 }
 private function formData(Post $post): array {
  $post->loadMissing('photos');
  return ['post'=>$post,
   'categories'=>Category::topLevel()->with('children')->orderBy('sort_order')->get(),
   'authors'=>User::where('is_active',true)->orderBy('name')->get(),
   'allTags'=>Tag::orderBy('name')->pluck('name')];
 }
 private function save(Post $post, Request $request): Post {
  $data = $request->validate([
   'title'=>'required|string|max:255',
   'slug'=>['nullable','string','max:255',Rule::unique('posts','slug')->ignore($post->id)],
   'summary'=>'nullable|string|max:500',
   'content'=>'nullable|string',
   'category_id'=>'nullable|exists:categories,id',
   'subcategory_id'=>'nullable|exists:categories,id',
   'author_id'=>'nullable|exists:users,id',
   'image_description'=>'nullable|string|max:255',
   'keywords'=>'nullable|string|max:500',
   'status'=>'required|in:published,draft,pending,scheduled',
   'scheduled_at'=>'nullable|date',
   'tags'=>'nullable|string|max:1000',
   'featured_image'=>['nullable',new \App\Rules\AnyImage],
   'featured_media_id'=>'nullable|integer|exists:media,id',
   'new_photo_files'=>['nullable','array'],'new_photo_files.*'=>[new \App\Rules\AnyImage],
   'new_photo_captions'=>'nullable|array','new_photo_captions.*'=>'nullable|string|max:255',
   'gallery_photo_ids'=>'nullable|array','gallery_photo_ids.*'=>'integer|exists:media,id',
   'gallery_photo_captions'=>'nullable|array','gallery_photo_captions.*'=>'nullable|string|max:255',
   'existing_photos'=>'nullable|array',
  ]);
  unset($data['tags'],$data['featured_image'],$data['featured_media_id'],
   $data['new_photo_files'],$data['new_photo_captions'],$data['gallery_photo_ids'],
   $data['gallery_photo_captions'],$data['existing_photos']);
  $post->fill($data);
  if (\Illuminate\Support\Facades\Schema::hasColumn('posts','is_slider')) {
   if ($this->isWriter()) {
    // Writers cannot publish directly or set editorial flags.
    $post->status = in_array($post->status,['draft','pending']) ? $post->status : 'pending';
    $post->author_id = auth()->id();
    $post->is_slider = $post->is_featured = $post->is_breaking = false;
    if (\Illuminate\Support\Facades\Schema::hasColumn('posts','is_recommended')) $post->is_recommended = false;
   } else {
    $post->is_slider = $request->boolean('is_slider');
    $post->is_featured = $request->boolean('is_featured');
    $post->is_breaking = $request->boolean('is_breaking');
    if (\Illuminate\Support\Facades\Schema::hasColumn('posts','is_recommended'))
     $post->is_recommended = $request->boolean('is_recommended');
   }
  } elseif ($this->isWriter()) {
   $post->status = in_array($post->status,['draft','pending']) ? $post->status : 'pending';
   $post->author_id = auth()->id();
  }
  if ($post->status==='scheduled' && !$post->scheduled_at) $post->status='draft';
  if ($post->status==='published' && !$post->published_at) $post->published_at = now();
  if ($request->hasFile('featured_image'))
   $post->featured_image = \App\Services\ImageUpload::store($request->file('featured_image'),'posts',$request->input('image_description'));
  elseif ($request->filled('featured_media_id')) {
   $media = Media::find($request->input('featured_media_id'));
   if ($media) $post->featured_image = $media->path;
  }
  $post->save();
  $this->savePhotos($post,$request);
  $tagIds = collect(explode(',',(string)$request->input('tags')))
   ->map(fn($t)=>trim($t))->filter()->unique()
   ->map(fn($name)=>Tag::firstOrCreate(['slug'=>Str::slug($name)],['name'=>$name])->id);
  $post->tags()->sync($tagIds);
  return $post;
 }
 /** Add More Photos: existing (caption/order/remove) + uploads + gallery picks. */
 private function savePhotos(Post $post, Request $request): void {
  if (!\Illuminate\Support\Facades\Schema::hasTable('post_photos')) return;
  foreach ((array)$request->input('existing_photos',[]) as $id=>$row) {
   $photo = $post->photos()->where('id',(int)$id)->first();
   if (!$photo) continue;
   if (!empty($row['remove'])) { $photo->delete(); continue; }
   $photo->update(['caption'=>$row['caption'] ?? null,
    'sort_order'=>(int)($row['sort_order'] ?? $photo->sort_order)]);
  }
  $sort = (int)($post->photos()->max('sort_order') ?? -1) + 1;
  foreach ((array)$request->file('new_photo_files',[]) as $i=>$file) {
   if (!$file) continue;
   $caption = $request->input("new_photo_captions.$i");
   $path = \App\Services\ImageUpload::store($file,'posts/photos',$caption);
   $media = Media::where('path',$path)->first();
   $post->photos()->create(['media_id'=>$media?->id,'path'=>$path,
    'caption'=>$caption,'sort_order'=>$sort++]);
  }
  foreach ((array)$request->input('gallery_photo_ids',[]) as $i=>$mediaId) {
   $media = Media::find((int)$mediaId);
   if (!$media) continue;
   if ($post->photos()->where('media_id',$media->id)->exists()) continue;
   $post->photos()->create(['media_id'=>$media->id,'path'=>$media->path,
    'caption'=>$request->input("gallery_photo_captions.$i") ?: $media->caption,
    'sort_order'=>$sort++]);
  }
 }
}
