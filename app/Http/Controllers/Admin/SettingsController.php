<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\SettingsRequest;
use App\Models\{ActivityLog, Setting};
use Illuminate\Support\Facades\Storage;
class SettingsController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('settings.view')
   || (request('tab')==='contact' && auth()->user()->can('contact.view')),403);
  $settings = Setting::allKeyed();
  unset($settings['smtp_password'],$settings['recaptcha_secret_key'],$settings['social_login_facebook_secret'],$settings['social_login_google_secret'],$settings['gemini_api_key'],$settings['cloudflare_api_token']); // never expose stored secrets back
  $tabs=['general','logo','contact','social','codes','ads','email','font','maintenance','integrations','language','social-login','route','ai'];
  $tab=in_array(request('tab'),$tabs,true)?request('tab'):'general';
  return view('admin.settings.index',['settings'=>$settings,'activeTab'=>$tab,'geminiKeySaved'=>\App\Services\GeminiImage::hasKey(),'cloudflareTokenSaved'=>\App\Services\GeminiImage::hasCloudflare()]);
 }
 public function update(SettingsRequest $request) {
  abort_unless(auth()->user()->can('settings.edit')
   || ($request->input('_tab')==='contact' && auth()->user()->can('contact.edit')),403);
  /* Contact fields (incl. map embed) always need contact.edit unless the
     user already holds full settings.edit. */
  $contactFields=['contact_address','contact_map_embed','contact_phone','contact_phone_2','whatsapp_number','contact_short_description','contact_email'];
  if(!auth()->user()->can('settings.edit') && !auth()->user()->can('contact.edit')
     && collect($contactFields)->contains(fn($k)=>$request->has($k))) abort(403);
  $fields = ['app_name','app_description','contact_email','website_url',
   'custom_code_before_head','custom_code_header','custom_code_footer',
   'timezone','footer_about','copyright','maintenance_title','maintenance_description',
   'contact_address','contact_map_embed','contact_phone','contact_phone_2','whatsapp_number','contact_short_description',
   'social_facebook','social_x','social_instagram','social_linkedin','social_youtube',
   'social_pinterest','social_telegram','social_whatsapp','social_reddit','social_discord',
   'social_tiktok','social_github',
   'smtp_host','smtp_port','smtp_username','mail_title','mail_from','font_primary','font_size',
   'recaptcha_site_key','facebook_app_id','language_name','language_code','language_direction','social_login_facebook_id','social_login_google_id','gemini_image_model','ai_image_provider','cloudflare_account_id','ai_image_home_heading','ai_image_home_subheading','ai_image_home_button','ai_image_daily_limit','route_admin','route_blog','route_login','route_register','route_search','route_tag','route_author','cookies_text','cookies_button_text','cookies_button_url'];
  foreach ($fields as $k) if ($request->has($k)) Setting::set($k,$request->input($k));
  /* Only the submitted tab's checkboxes are authoritative (other panels
     are not rendered server-side, so absent != unchecked). */
  $tab=$request->input('_tab'); /* null = legacy full-form submit: all checkboxes count */
  if($tab===null||$tab==='maintenance') Setting::set('maintenance_mode',$request->boolean('maintenance_mode') ? '1' : '0');
  if($tab===null||$tab==='contact') Setting::set('show_contact_in_footer',$request->boolean('show_contact_in_footer') ? '1' : '0');
  if($tab===null||$tab==='contact') Setting::set('show_contact_map',$request->boolean('show_contact_map') ? '1' : '0');
  if($tab===null||$tab==='integrations'){
   Setting::set('facebook_comments_enabled',$request->boolean('facebook_comments_enabled') ? '1' : '0');
   Setting::set('cookies_warning_enabled',$request->boolean('cookies_warning_enabled') ? '1' : '0');
  }
  /* Gemini key: encrypted at rest, blank keeps current, never rendered back. */
  if($tab==='ai' || $tab===null){
   if ($request->boolean('clear_gemini_api_key')) \App\Services\GeminiImage::clearKey();
   elseif ($request->filled('gemini_api_key')) \App\Services\GeminiImage::saveKey($request->input('gemini_api_key'));
   if ($request->boolean('clear_cloudflare_api_token')) \App\Services\GeminiImage::clearCloudflareToken();
   elseif ($request->filled('cloudflare_api_token')) \App\Services\GeminiImage::saveCloudflareToken($request->input('cloudflare_api_token'));
   if($tab==='ai'){
    Setting::set('show_ai_image_home',$request->boolean('show_ai_image_home') ? '1' : '0');
    Setting::set('ai_image_enabled',$request->boolean('ai_image_enabled') ? '1' : '0');
    Setting::set('ai_image_guest_allowed',$request->boolean('ai_image_guest_allowed') ? '1' : '0');
    Setting::set('ai_gallery_public',$request->boolean('ai_gallery_public') ? '1' : '0');
   }
  }
  if ($request->filled('smtp_password')) Setting::set('smtp_password',$request->input('smtp_password'));
  if ($request->filled('recaptcha_secret_key')) Setting::set('recaptcha_secret_key',$request->input('recaptcha_secret_key'));
  if ($request->filled('social_login_facebook_secret')) Setting::set('social_login_facebook_secret',$request->input('social_login_facebook_secret'));
  if ($request->filled('social_login_google_secret')) Setting::set('social_login_google_secret',$request->input('social_login_google_secret'));
  if($tab==='social-login'){ Setting::set('social_login_facebook_enabled',$request->boolean('social_login_facebook_enabled')?'1':'0');
   Setting::set('social_login_google_enabled',$request->boolean('social_login_google_enabled')?'1':'0'); }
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
