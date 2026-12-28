<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Category, Post, Setting};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SeoToolsController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('seo.view') || auth()->user()->can('settings.view'),403);
  $s = fn($k,$d='') => Setting::get($k,$d);
  return view('admin.seo-tools.index',[
   'siteTitle'=>$s('seo_site_title','InnoPark IT'),'homeTitle'=>$s('seo_home_title'),
   'siteDescription'=>$s('seo_site_description'),'keywords'=>$s('seo_keywords'),
   'ogImage'=>$s('seo_og_image'),'gscVerification'=>$s('seo_gsc_verification'),
   'indexingStatus'=>$s('seo_indexing_api_status','0'),
   'gaCode'=>$s('seo_ga_code'),
   'frequency'=>$s('sitemap_frequency','auto'),'lastmod'=>$s('sitemap_lastmod','auto'),
   'priority'=>$s('sitemap_priority','auto'),
   'sitemapExists'=>File::exists(public_path('sitemap.xml')),
   'cronUrl'=>url('/cron/update-sitemap'),
  ]);
 }
 private function guard(): void { abort_unless(auth()->user()->can('seo.edit') || auth()->user()->can('settings.edit'),403); }

 public function updateSettings(Request $request) {
  $this->guard();
  $data=$request->validate(['seo_site_title'=>'nullable|string|max:190','seo_home_title'=>'nullable|string|max:190',
   'seo_site_description'=>'nullable|string|max:500','seo_keywords'=>'nullable|string|max:1000',
   'seo_og_image'=>'nullable|string|max:500','seo_gsc_verification'=>'nullable|string|max:190']);
  foreach($data as $k=>$v) Setting::set($k,$v ?? '');
  ActivityLog::create(['user_id'=>auth()->id(),'action'=>'seo.settings','description'=>'SEO settings updated']);
  return back()->with('success','SEO settings saved.');
 }
 public function updateIndexing(Request $request) {
  $this->guard();
  $data=$request->validate(['seo_indexing_api_status'=>'required|in:0,1']);
  Setting::set('seo_indexing_api_status',$data['seo_indexing_api_status']);
  return back()->with('success','Google Indexing API status saved.');
 }
 public function testIndexing() {
  $this->guard();
  // No real API call is made: no Google service-account key is configured.
  return back()->with('error','Test API: no Google Indexing API key is configured, so no API call was made. Add a service-account key first. Status remains as saved (default: Disable).');
 }
 public function updateAnalytics(Request $request) {
  $this->guard();
  $data=$request->validate(['seo_ga_code'=>'nullable|string']);
  Setting::set('seo_ga_code',$data['seo_ga_code'] ?? '');
  return back()->with('success','Google Analytics code saved.');
 }
 public function updateSitemapSettings(Request $request) {
  $this->guard();
  $data=$request->validate(['sitemap_frequency'=>'required|in:auto,none',
   'sitemap_lastmod'=>'required|in:auto,none','sitemap_priority'=>'required|in:auto,none']);
  foreach($data as $k=>$v) Setting::set($k,$v);
  return back()->with('success','Sitemap settings saved.');
 }
 public static function sitemapXml(): string {
  $freq=Setting::get('sitemap_frequency','auto');$last=Setting::get('sitemap_lastmod','auto');
  $prio=Setting::get('sitemap_priority','auto');
  $urls=[];
  $add=function($loc,$f,$p,$lm=null)use(&$urls,$freq,$last,$prio){
   $urls[]=['loc'=>$loc,'freq'=>$freq==='auto'?$f:null,'prio'=>$prio==='auto'?$p:null,
    'lastmod'=>$last==='auto'?($lm?->toAtomString()):null];};
  $add(url('/'),'daily','1.0');$add(url('/services'),'weekly','0.9');
  if (\Illuminate\Support\Facades\Schema::hasTable('services'))
   foreach (\App\Models\Service::where('is_active',true)->whereNotNull('slug')->get() as $svc)
    $add($svc->detailUrl(),'monthly','0.8');
  $add(url('/about'),'monthly','0.7');$add(url('/contact'),'monthly','0.7');
  $add(url('/blog'),'daily','0.9');
  foreach(Category::all() as $c) $add(url('/blog/category/'.$c->slug),'weekly','0.6',$c->updated_at);
  foreach(Post::published()->latest('published_at')->take(49000)->get() as $p)
   $add(url('/blog/'.$p->slug),'weekly','0.8',$p->updated_at);
  $xml='<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
  foreach($urls as $u){$xml.=' <url><loc>'.e($u['loc']).'</loc>';
   if($u['lastmod'])$xml.='<lastmod>'.$u['lastmod'].'</lastmod>';
   if($u['freq'])$xml.='<changefreq>'.$u['freq'].'</changefreq>';
   if($u['prio'])$xml.='<priority>'.$u['prio'].'</priority>';
   $xml.='</url>'."\n";}
  return $xml.'</urlset>'."\n";
 }
 public static function writeSitemap(): void { File::put(public_path('sitemap.xml'),self::sitemapXml()); }
 public function refreshSitemap() { $this->guard(); self::writeSitemap();
  return back()->with('success','Sitemap refreshed.'); }
 public function downloadSitemap() { $this->guard();
  if(!File::exists(public_path('sitemap.xml'))) self::writeSitemap();
  return response()->download(public_path('sitemap.xml'),'sitemap.xml',['Content-Type'=>'application/xml']); }
 public function deleteSitemap() { $this->guard(); File::delete(public_path('sitemap.xml'));
  return back()->with('success','Sitemap deleted.'); }
 public function serveSitemap() {
  $xml=File::exists(public_path('sitemap.xml'))?File::get(public_path('sitemap.xml')):self::sitemapXml();
  return response($xml,200,['Content-Type'=>'application/xml']); }
 public function cronSitemap() { self::writeSitemap(); return response('Sitemap updated.',200); }
}
