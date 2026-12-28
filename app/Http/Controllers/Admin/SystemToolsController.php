<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
class SystemToolsController extends Controller {
 private function guard(string $perm='system.view'): void {
  abort_unless(auth()->user()->can($perm),403);
 }
 /** Cache System */
 public function cache() { $this->guard('cache.view'); return view('admin.system.cache'); }
 public function clearCache(Request $request) {
  $this->guard('cache.edit');
  $what=$request->input('what','all');
  $done=[];
  if (in_array($what,['all','cache'])) { Artisan::call('cache:clear'); $done[]='application cache'; }
  if (in_array($what,['all','views'])) { Artisan::call('view:clear'); $done[]='compiled views'; }
  if (in_array($what,['all','config'])) { Artisan::call('config:clear'); $done[]='config cache'; }
  if (in_array($what,['all','route'])) { Artisan::call('route:clear'); $done[]='route cache'; }
  return back()->with('success','Cleared: '.implode(', ',$done).'.');
 }
 /** Storage usage */
 public function storage() {
  $this->guard('storage.view');
  $dirs=[
   'Uploaded files (storage/app/public)'=>storage_path('app/public'),
   'Public images'=>public_path('images'),
   'Database (sqlite)'=>database_path(),
   'Cache & logs'=>storage_path(),
  ];
  $rows=[];
  foreach ($dirs as $label=>$path) {
   $size=0; $files=0;
   if (File::exists($path)) {
    foreach (File::allFiles($path) as $f) { $size+=$f->getSize(); $files++; }
   }
   $rows[]=['label'=>$label,'path'=>$path,'size'=>$size,'files'=>$files];
  }
  $db=database_path('database.sqlite');
  return view('admin.system.storage',['rows'=>$rows,
   'dbSize'=>File::exists($db) ? File::size($db) : 0,
   'free'=>@disk_free_space(base_path()) ?: 0,
   'total'=>@disk_total_space(base_path()) ?: 0]);
 }
 /** Download Database Backup (sqlite) — Super Admin / settings.manage only. */
 public function backup() {
  abort_unless(auth()->user()->can('storage.manage') || auth()->user()->can('system.manage')
   || auth()->user()->hasRole('Super Admin'),403);
  $db=database_path('database.sqlite');
  abort_unless(File::exists($db),404,'Database file not found.');
  return response()->download($db,'innoparkit-backup-'.now()->format('Ymd-His').'.sqlite');
 }
 /** RSS Feeds settings */
 public function rss() {
  $this->guard('rss.view');
  return view('admin.system.rss',['settings'=>Setting::allKeyed()]);
 }
 public function updateRss(Request $request) {
  $this->guard('rss.edit');
  $d=$request->validate(['rss_enabled'=>'nullable|boolean',
   'rss_title'=>'nullable|string|max:190','rss_description'=>'nullable|string|max:500',
   'rss_count'=>'nullable|integer|min:1|max:100','rss_full_text'=>'nullable|boolean']);
  Setting::set('rss_enabled',$request->boolean('rss_enabled')?'1':'0');
  Setting::set('rss_full_text',$request->boolean('rss_full_text')?'1':'0');
  Setting::set('rss_title',$d['rss_title'] ?? '');
  Setting::set('rss_description',$d['rss_description'] ?? '');
  Setting::set('rss_count',(string)($d['rss_count'] ?? 20));
  return back()->with('success','RSS settings saved.');
 }
 /** Google News sitemap settings + generate */
 public function googleNews() {
  $this->guard('seo.view');
  return view('admin.system.google-news',['settings'=>Setting::allKeyed(),
   'count'=>\App\Models\Post::published()
     ->where('published_at','>=',now()->subDays(2))->count()]);
 }
 public function updateGoogleNews(Request $request) {
  $this->guard('seo.edit');
  $d=$request->validate(['gnews_enabled'=>'nullable|boolean',
   'gnews_publication'=>'nullable|string|max:120','gnews_language'=>'nullable|string|max:10']);
  Setting::set('gnews_enabled',$request->boolean('gnews_enabled')?'1':'0');
  Setting::set('gnews_publication',$d['gnews_publication'] ?? '');
  Setting::set('gnews_language',$d['gnews_language'] ?? 'en');
  return back()->with('success','Google News settings saved.');
 }
}
