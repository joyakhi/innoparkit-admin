<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Setting};
use App\Support\HomepageDefaults;
use Illuminate\Http\Request;
class HomepageController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('homepage.view'),403);
  HomepageDefaults::ensureSeeded();
  $settings = Setting::allKeyed();
  $sections = HomepageDefaults::$sections;
  return view('admin.homepage.index',compact('settings','sections'));
 }
 public function update(Request $request) {
  abort_unless(auth()->user()->can('homepage.edit'),403);
  $rules=[]; 
  foreach (array_keys(HomepageDefaults::$sections) as $k) {
   $rules["home_{$k}_enabled"]='nullable|boolean';
   $rules["home_{$k}_eyebrow"]='nullable|string|max:120';
   $rules["home_{$k}_heading"]='nullable|string|max:200';
   $rules["home_{$k}_subheading"]='nullable|string|max:500';
  }
  foreach (['home_about_text'=>'nullable|string|max:2000'] as $k=>$r) $rules[$k]=$r;
  foreach (['page_services_heading','page_services_sub','page_about_heading','page_about_sub','page_contact_heading','page_contact_sub','page_blog_heading','page_blog_sub','page_writer_heading','page_writer_sub','header_cta_text','header_cta_link','footer_stay_heading','footer_stay_text','footer_cta_text','footer_cta_link'] as $k)
   $rules[$k]='nullable|string|max:500';
  foreach (['blog_nav_enabled','blog_nav_featured','blog_nav_breaking','blog_nav_most_read','blog_nav_writer','blog_nav_search'] as $k)
   $rules[$k]='nullable|boolean';
  $rules['blog_nav_order']='nullable|string|max:255';
  for ($i=1;$i<=3;$i++) {
   $rules["home_stat{$i}_value"]='nullable|string|max:40';
   $rules["home_stat{$i}_label"]='nullable|string|max:80';
   $rules["home_counter{$i}_value"]='nullable|string|max:40';
   $rules["home_counter{$i}_label"]='nullable|string|max:80';
  }
  for ($i=1;$i<=4;$i++) {
   $rules["home_about_card{$i}_title"]='nullable|string|max:120';
   $rules["home_about_card{$i}_text"]='nullable|string|max:500';
   $rules["home_ai_card{$i}_title"]='nullable|string|max:120';
   $rules["home_ai_card{$i}_text"]='nullable|string|max:500';
  }
  $data=$request->validate($rules);
  foreach (array_keys(HomepageDefaults::$sections) as $k)
   $data["home_{$k}_enabled"]=$request->boolean("home_{$k}_enabled")?'1':'0';
  foreach (['blog_nav_enabled','blog_nav_featured','blog_nav_breaking','blog_nav_most_read','blog_nav_writer','blog_nav_search'] as $k)
   $data[$k]=$request->boolean($k)?'1':'0';
  foreach ($data as $k=>$v) Setting::set($k,$v ?? '');
  ActivityLog::create(['user_id'=>auth()->id(),'action'=>'homepage.updated','description'=>'Homepage sections updated']);
  return back()->with('success','Homepage settings saved. Refresh the homepage to see changes.');
 }
}
