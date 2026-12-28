<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\SettingsRequest;
use App\Models\{ActivityLog, Setting};
use Illuminate\Support\Facades\Storage;
class SettingsController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('settings.view'),403);
  $settings = Setting::allKeyed();
  unset($settings['smtp_password'],$settings['recaptcha_secret_key']); // never expose stored secrets back
  $tabs=['general','logo','contact','social','codes','ads','email','font','maintenance','integrations'];
  $tab=in_array(request('tab'),$tabs,true)?request('tab'):'general';
  return view('admin.settings.index',['settings'=>$settings,'activeTab'=>$tab]);
 }
 public function update(SettingsRequest $request) {
  abort_unless(auth()->user()->can('settings.edit'),403);
  $fields = ['app_name','app_description','contact_email','website_url',
   'custom_code_before_head','custom_code_header','custom_code_footer',
   'timezone','footer_about','copyright','maintenance_title','maintenance_description',
   'contact_address','contact_phone','contact_phone_2','whatsapp_number','contact_short_description',
   'social_facebook','social_x','social_instagram','social_linkedin','social_youtube',
   'social_pinterest','social_telegram','social_whatsapp','social_reddit','social_discord',
   'social_tiktok','social_github',
   'smtp_host','smtp_port','smtp_username','mail_title','mail_from','font_primary','font_size',
   'recaptcha_site_key','facebook_app_id','cookies_text','cookies_button_text','cookies_button_url'];
  foreach ($fields as $k) if ($request->has($k)) Setting::set($k,$request->input($k));
  /* Only the submitted tab's checkboxes are authoritative (other panels
     are not rendered server-side, so absent != unchecked). */
  $tab=$request->input('_tab'); /* null = legacy full-form submit: all checkboxes count */
  if($tab===null||$tab==='maintenance') Setting::set('maintenance_mode',$request->boolean('maintenance_mode') ? '1' : '0');
  if($tab===null||$tab==='contact') Setting::set('show_contact_in_footer',$request->boolean('show_contact_in_footer') ? '1' : '0');
  if($tab===null||$tab==='integrations'){
   Setting::set('facebook_comments_enabled',$request->boolean('facebook_comments_enabled') ? '1' : '0');
   Setting::set('cookies_warning_enabled',$request->boolean('cookies_warning_enabled') ? '1' : '0');
  }
  if ($request->filled('smtp_password')) Setting::set('smtp_password',$request->input('smtp_password'));
  if ($request->filled('recaptcha_secret_key')) Setting::set('recaptcha_secret_key',$request->input('recaptcha_secret_key'));
  foreach (['logo','footer_logo','favicon'] as $file) {
   if ($request->hasFile($file)) {
    $old = Setting::get($file);
    if ($old) Storage::disk('public')->delete($old);
    Setting::set($file, \App\Services\ImageUpload::store($request->file($file),'branding'));
   }
  }
  ActivityLog::record('settings.updated','Updated application settings');
  return redirect()->route('admin.settings.index',['tab'=>$request->input('_tab','general')])->with('success','Settings saved.');
 }
}
