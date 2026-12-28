<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Category, Post, Tag, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
class PostController extends Controller {
 public function index(Request $request) {
  abort_unless(auth()->user()->can('posts.view'),403);
  $posts = Post::with(['category','subcategory','author','tags'])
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
 public function edit(Post $post) {
  abort_unless(auth()->user()->can('posts.edit'),403);
  return view('admin.posts.form',$this->formData($post));
 }
 public function update(Request $request, Post $post) {
  abort_unless(auth()->user()->can('posts.edit'),403);
  DB::transaction(fn() => $this->save($post,$request));
  ActivityLog::create(['user_id'=>auth()->id(),'action'=>'posts.updated','description'=>"Post updated: {$post->title}"]);
  return redirect()->route('admin.posts.index')->with('success','Post updated successfully.');
 }
 public function destroy(Post $post) {
  abort_unless(auth()->user()->can('posts.delete'),403);
  $title = $post->title; $post->delete();
  ActivityLog::create(['user_id'=>auth()->id(),'action'=>'posts.deleted','description'=>"Post deleted: $title"]);
  return back()->with('success','Post deleted.');
 }
 private function formData(Post $post): array {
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
   'status'=>'required|in:published,draft',
   'tags'=>'nullable|string|max:1000',
   'featured_image'=>'nullable|image|max:5120',
  ]);
  unset($data['tags'],$data['featured_image']);
  $post->fill($data);
  if ($request->hasFile('featured_image'))
   $post->featured_image = $request->file('featured_image')->store('posts','public');
  $post->save();
  $tagIds = collect(explode(',',(string)$request->input('tags')))
   ->map(fn($t)=>trim($t))->filter()->unique()
   ->map(fn($name)=>Tag::firstOrCreate(['slug'=>Str::slug($name)],['name'=>$name])->id);
  $post->tags()->sync($tagIds);
  return $post;
 }
}
