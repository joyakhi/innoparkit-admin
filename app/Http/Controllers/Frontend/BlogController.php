<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\{AdSpace, Category, Comment, Post, Reaction, Setting, Tag};
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
class BlogController extends Controller {
 private function listing(Request $request, $query, string $title, string $adPrefix) {
  if ($s = $request->query('search')) $query->where(fn($q)=>$q->where('title','like',"%$s%")
   ->orWhere('summary','like',"%$s%")->orWhere('content','like',"%$s%"));
  $posts = $query->published()->with(['category','subcategory','author','tags'])
   ->latest('published_at')->paginate(9)->withQueryString();
  $categories = Category::topLevel()->with('children')->orderBy('sort_order')->get();
  $popular = Post::published()->orderByDesc('pageviews')->take(5)->get();
  $enhanced = $adPrefix==='index' && !$request->query('search');
  $sliderPosts = collect(); $breaking = collect(); $featured = collect();
  $mostRead = ['all'=>collect(),'week'=>collect(),'today'=>collect()];
  $categorySections = collect(); $authors = collect();
  if ($enhanced && Schema::hasColumn('posts','is_slider')) {
   $sliderPosts = Post::published()->where('is_slider',true)
    ->with(['category','author'])->latest('published_at')->take(6)->get();
   if ($sliderPosts->count() < 3) $sliderPosts = $sliderPosts->concat(
    Post::published()->whereNotIn('id',$sliderPosts->pluck('id'))
     ->whereNotNull('featured_image')->with(['category','author'])
     ->latest('published_at')->take(6-$sliderPosts->count())->get());
   $breaking = Post::published()->where('is_breaking',true)
    ->with('category')->latest('published_at')->take(8)->get();
   $featured = Post::published()->where('is_featured',true)
    ->with(['category','author'])->latest('published_at')->take(6)->get();
   if ($featured->isEmpty()) $featured = Post::published()
    ->with(['category','author'])->orderByDesc('pageviews')->take(4)->get();
   $realTop=function($from){
    $rows=\App\Models\PageView::topSince($from,5);
    if ($rows->isEmpty()) return collect();
    $posts=Post::published()->whereIn('id',$rows->pluck('post_id'))->get()->keyBy('id');
    return $rows->map(function($r) use ($posts){
     $p=$posts->get($r->post_id); if (!$p) return null;
     $p->real_views=(int)$r->real_views; return $p;
    })->filter()->values();
   };
   $mostRead = [
    'all'=>Post::published()->orderByDesc('pageviews')->take(5)->get(),
    'week'=>$realTop(now()->subDays(6)->toDateString()),
    'today'=>$realTop(now()->toDateString()),
   ];
   $categorySections = $categories->map(function($cat){
    $ids=$cat->children->pluck('id')->push($cat->id);
    $cat->sectionPosts = Post::published()
     ->where(fn($q)=>$q->whereIn('category_id',$ids)->orWhereIn('subcategory_id',$ids))
     ->with('author')->latest('published_at')->take(4)->get();
    return $cat;
   })->filter(fn($c)=>$c->sectionPosts->count()>=2)->take(4);
   $authors = \App\Models\User::where('is_active',true)
    ->withCount(['posts'=>fn($q)=>$q->where('status','published')])
    ->orderByDesc('posts_count')->take(6)->get()
    ->filter(fn($u)=>$u->posts_count>0)->values();
  }
  return view('frontend.blog.index',compact('posts','categories','popular','title','adPrefix',
   'enhanced','sliderPosts','breaking','featured','mostRead','categorySections','authors'));
 }
 public function index(Request $request) {
  return $this->listing($request, Post::query(), 'Blog', 'index');
 }
 public function category(Request $request, Category $category) {
  $ids = $category->children()->pluck('id')->push($category->id);
  $q = Post::where(fn($x)=>$x->whereIn('category_id',$ids)->orWhereIn('subcategory_id',$ids));
  return $this->listing($request,$q,$category->name,'posts');
 }
 public function tag(Request $request, Tag $tag) {
  return $this->listing($request,$tag->posts()->getQuery(),'#'.$tag->name,'posts');
 }
 public function show(Request $request, Post $post) {
  abort_unless($post->status==='published',404);
  // Real pageviews: unique per visitor/day. Only staff roles are excluded —
  // guests, readers and writers count (previously ANY signed-in user was
  // excluded, so views looked stuck at 0 while testing signed in).
  $visitorToken = $request->cookie('visitor_token') ?: session('visitor_token') ?: Str::random(40);
  session(['visitor_token'=>$visitorToken]);
  $isStaff = auth()->check() && auth()->user()->hasAnyRole(['Super Admin','Admin','Editor']);
  if (!$isStaff)
   \App\Models\PageView::record($post,$request->ip(),$request->userAgent(),$visitorToken);
  $post->load(['category','subcategory','author','tags','photos']);
  $related = Post::published()->where('id','!=',$post->id)
   ->where('category_id',$post->category_id)->latest('published_at')->take(3)->get();
  if ($related->count() < 3) $related = $related->concat(
   Post::published()->where('id','!=',$post->id)->whereNotIn('id',$related->pluck('id'))
    ->latest('published_at')->take(3-$related->count())->get());
  $categories = Category::topLevel()->with('children')->orderBy('sort_order')->get();
  $popular = Post::published()->where('id','!=',$post->id)->orderByDesc('pageviews')->take(5)->get();
  $recommended = collect();
  try {
   if (Schema::hasColumn('posts','is_recommended'))
    $recommended = Post::published()->where('is_recommended',true)
     ->where('id','!=',$post->id)->with(['category','author'])
     ->latest('published_at')->take(4)->get();
  } catch (\Throwable) {}
  $content = $this->insertInArticleAds($post->content ?? '');
  $comments = Schema::hasTable('comments')
   ? $post->comments()->approved()->whereNull('parent_id')
       ->with(['replies'=>fn($q)=>$q->approved()])->get() : collect();
  $commentCount = Schema::hasTable('comments') ? $post->comments()->approved()->count() : 0;
  $reactionCounts = Schema::hasTable('reactions')
   ? $post->reactions()->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total','type') : collect();
  $myReaction = null;
  if (Schema::hasTable('reactions') && $visitorToken)
   $myReaction = $post->reactions()->where('visitor_token',$visitorToken)->value('type');
  return response()->view('frontend.blog.show',compact('post','related','categories','popular','content',
   'comments','commentCount','reactionCounts','myReaction','recommended'))
   ->cookie('visitor_token',$visitorToken,60*24*365);
 }
 public function storeComment(Request $request, Post $post) {
  abort_unless($post->status==='published',404);
  abort_unless(Setting::get('comments_enabled','1')==='1',403);
  if (trim((string)$request->input('website','')) !== '') // honeypot: silently accept, save nothing
   return back()->with('success','Thanks! Your comment is awaiting moderation.')->withFragment('comments');
  $data = $request->validate([
   'name'=>'required|string|max:80','email'=>'nullable|email|max:160',
   'body'=>'required|string|min:2|max:2000',
   'parent_id'=>'nullable|integer|exists:comments,id']);
  if (!empty($data['parent_id'])) {
   $parent = Comment::find($data['parent_id']);
   abort_unless($parent && $parent->post_id===$post->id && !$parent->parent_id,422);
  }
  $auto = Setting::get('comments_auto_approve','0')==='1';
  $post->comments()->create($data+['status'=>$auto?'approved':'pending','ip'=>$request->ip()]);
  return back()->with('success',$auto?'Thanks! Your comment is live.':'Thanks! Your comment is awaiting moderation.')
   ->withFragment('comments');
 }
 public function react(Request $request, Post $post) {
  abort_unless($post->status==='published',404);
  abort_unless(Setting::get('reactions_enabled','1')==='1',403);
  $data = $request->validate(['type'=>'required|in:'.implode(',',array_keys(Reaction::$types))]);
  $token = $request->cookie('visitor_token') ?: session('visitor_token') ?: Str::random(40);
  session(['visitor_token'=>$token]);
  $existing = $post->reactions()->where('visitor_token',$token)->first();
  if ($existing && $existing->type === $data['type']) $existing->delete(); // toggle off
  elseif ($existing) $existing->update(['type'=>$data['type']]);           // change
  else $post->reactions()->create(['type'=>$data['type'],'visitor_token'=>$token]);
  if ($request->expectsJson()) {
   return response()->json([
    'counts'=>$post->reactions()->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total','type'),
    'mine'=>$post->reactions()->where('visitor_token',$token)->value('type'),
   ])->cookie('visitor_token',$token,60*24*365);
  }
  return back()->withFragment('reactions')->cookie('visitor_token',$token,60*24*365);
 }
 private function insertInArticleAds(string $html): string {
  $ads = [2=>'in-article-1',5=>'in-article-2'];
  $parts = preg_split('/(<\/p>)/i',$html,-1,PREG_SPLIT_DELIM_CAPTURE);
  if (!$parts) return $html;
  $out=''; $count=0;
  foreach ($parts as $part) {
   $out .= $part;
   if (strtolower($part)==='</p>') {
    $count++;
    if (isset($ads[$count])) {
     $space = AdSpace::byKey($ads[$count]);
     if ($space && $space->hasAd()) $out .= view('components.ad-space',['space'=>$space])->render();
    }
   }
  }
  return $out;
 }
}
