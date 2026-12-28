<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\{AdSpace, Category, Post, Tag};
use Illuminate\Http\Request;
class BlogController extends Controller {
 private function listing(Request $request, $query, string $title, string $adPrefix) {
  if ($s = $request->query('search')) $query->where(fn($q)=>$q->where('title','like',"%$s%")
   ->orWhere('summary','like',"%$s%")->orWhere('content','like',"%$s%"));
  $posts = $query->published()->with(['category','subcategory','author','tags'])
   ->latest('published_at')->paginate(9)->withQueryString();
  $categories = Category::topLevel()->with('children')->orderBy('sort_order')->get();
  $popular = Post::published()->orderByDesc('pageviews')->take(5)->get();
  return view('frontend.blog.index',compact('posts','categories','popular','title','adPrefix'));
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
 public function show(Post $post) {
  abort_unless($post->status==='published',404);
  $post->increment('pageviews');
  $post->load(['category','subcategory','author','tags']);
  $related = Post::published()->where('id','!=',$post->id)
   ->where('category_id',$post->category_id)->latest('published_at')->take(3)->get();
  if ($related->count() < 3) $related = $related->concat(
   Post::published()->where('id','!=',$post->id)->whereNotIn('id',$related->pluck('id'))
    ->latest('published_at')->take(3-$related->count())->get());
  $categories = Category::topLevel()->with('children')->orderBy('sort_order')->get();
  $popular = Post::published()->where('id','!=',$post->id)->orderByDesc('pageviews')->take(5)->get();
  $content = $this->insertInArticleAds($post->content ?? '');
  return view('frontend.blog.show',compact('post','related','categories','popular','content'));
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
