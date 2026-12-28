<?php
namespace App\Http\Controllers;
use App\Models\Page;
use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use App\Models\Post;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
class SiteController extends Controller {
 public function page(Page $page) {
  abort_unless($page->is_published,404);
  return view('frontend.page',compact('page'));
 }
 public function rss() {
  abort_unless(Setting::get('rss_enabled','1')!=='0',404);
  $count=max(1,min(100,(int)(Setting::get('rss_count','20') ?: 20)));
  $posts=Post::published()->with(['category','author'])
   ->latest('published_at')->take($count)->get();
  $full=Setting::get('rss_full_text','0')==='1';
  $title=Setting::get('rss_title') ?: Setting::get('app_name','InnoPark IT');
  $desc=Setting::get('rss_description') ?: 'Latest posts';
  $items='';
  foreach ($posts as $p) {
   $link=route('blog.show',$p->slug);
   $body=$full ? ($p->content ?? '') : ($p->summary ?? Str::limit(strip_tags($p->content ?? ''),300));
   $items.='<item><title>'.e($p->title).'</title><link>'.e($link).'</link>'
    .'<guid isPermaLink="true">'.e($link).'</guid>'
    .'<pubDate>'.optional($p->published_at)->toRfc2822String().'</pubDate>'
    .($p->category?'<category>'.e($p->category->name).'</category>':'')
    .'<description><![CDATA['.$body.']]></description></item>';
  }
  $xml='<?xml version="1.0" encoding="UTF-8"?><rss version="2.0"><channel>'
   .'<title>'.e($title).'</title><link>'.e(route('blog.index')).'</link>'
   .'<description>'.e($desc).'</description>'.$items.'</channel></rss>';
  return response($xml,200,['Content-Type'=>'application/rss+xml; charset=UTF-8']);
 }
 public function newsSitemap() {
  abort_unless(Setting::get('gnews_enabled','1')!=='0',404);
  $pub=Setting::get('gnews_publication') ?: Setting::get('app_name','InnoPark IT');
  $lang=Setting::get('gnews_language','en') ?: 'en';
  $posts=Post::published()->where('published_at','>=',now()->subDays(2))
   ->latest('published_at')->take(1000)->get();
  $urls='';
  foreach ($posts as $p) {
   $urls.='<url><loc>'.e(route('blog.show',$p->slug)).'</loc>'
    .'<news:news><news:publication><news:name>'.e($pub).'</news:name>'
    .'<news:language>'.e($lang).'</news:language></news:publication>'
    .'<news:publication_date>'.optional($p->published_at)->toAtomString().'</news:publication_date>'
    .'<news:title>'.e($p->title).'</news:title></news:news></url>';
  }
  $xml='<?xml version="1.0" encoding="UTF-8"?>'
   .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" '
   .'xmlns:news="http://www.google.com/schemas/sitemap-news/0.9">'.$urls.'</urlset>';
  return response($xml,200,['Content-Type'=>'application/xml; charset=UTF-8']);
 }
 public function votePoll(Request $request, Poll $poll) {
  abort_unless($poll->is_active,404);
  $d=$request->validate(['option_id'=>'required|integer']);
  $option=PollOption::where('poll_id',$poll->id)->findOrFail($d['option_id']);
  $token=$request->cookie('visitor_token') ?: session('visitor_token');
  if (!$token) { $token=Str::random(40); session(['visitor_token'=>$token]); }
  $existing=PollVote::where('poll_id',$poll->id)->where('visitor_token',$token)->first();
  if (!$existing) {
   PollVote::create(['poll_id'=>$poll->id,'poll_option_id'=>$option->id,'visitor_token'=>$token]);
   $option->increment('votes');
  }
  $poll->load('options');
  if ($request->expectsJson()) {
   $total=max(1,$poll->options->sum('votes'));
   return response()->json(['voted'=>true,'already'=>(bool)$existing,
    'options'=>$poll->options->map(fn($o)=>['id'=>$o->id,'label'=>$o->label,
     'votes'=>$o->votes,'percent'=>round($o->votes/$total*100)])])
    ->withCookie(cookie('visitor_token',$token,60*24*365));
  }
  return back()->with('status','Thanks for voting!')
   ->withCookie(cookie('visitor_token',$token,60*24*365));
 }
 /** Cron endpoint: publish due scheduled posts. */
 public function publishScheduled() {
  $n=Post::publishDue();
  return response()->json(['published'=>$n]);
 }
}
