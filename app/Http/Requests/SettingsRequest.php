<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class SettingsRequest extends FormRequest {
 public function authorize(): bool { return true; }
 public function rules(): array { return [
  'app_name'=>['required_if:_tab,general','nullable','string','max:255'],'_tab'=>['nullable','string','max:32'],'app_description'=>['nullable','string','max:1000'],
  'contact_email'=>['nullable','email'],'website_url'=>['nullable','url'],
  'logo'=>['nullable',new \App\Rules\AnyImage],
  'footer_logo'=>['nullable',new \App\Rules\AnyImage],
  'favicon'=>['nullable',new \App\Rules\AnyImage],
  'custom_code_before_head'=>['nullable','string'],'custom_code_header'=>['nullable','string'],'custom_code_footer'=>['nullable','string'],
  'timezone'=>['nullable','string','max:64'],'footer_about'=>['nullable','string','max:1000'],
  'copyright'=>['nullable','string','max:255'],'maintenance_mode'=>['nullable','boolean'],
  'maintenance_title'=>['nullable','string','max:255'],'maintenance_description'=>['nullable','string','max:1000'],
  'contact_address'=>['nullable','string','max:500'],'contact_phone'=>['nullable','string','max:64'],
  'contact_phone_2'=>['nullable','string','max:64'],'whatsapp_number'=>['nullable','string','max:32'],'contact_short_description'=>['nullable','string','max:500'],
  'show_contact_in_footer'=>['nullable','boolean'],'show_contact_map'=>['nullable','boolean'],'contact_map_embed'=>['nullable','string','max:2000'],
  'social_*'=>['nullable','url','max:500'],
  'smtp_host'=>['nullable','string','max:255'],'smtp_port'=>['nullable','integer','min:1','max:65535'],
  'smtp_username'=>['nullable','string','max:255'],'smtp_password'=>['nullable','string','max:255'],
  'mail_title'=>['nullable','string','max:255'],'mail_from'=>['nullable','email'],
  'font_primary'=>['nullable','string','max:120'],'font_size'=>['nullable','integer','min:10','max:32'],
  'recaptcha_site_key'=>['nullable','string','max:255'],'recaptcha_secret_key'=>['nullable','string','max:255'],
  'facebook_comments_enabled'=>['nullable','boolean'],'facebook_app_id'=>['nullable','string','max:64'],
  'gemini_api_key'=>['nullable','string','max:255'],'clear_gemini_api_key'=>['nullable','boolean'],
  'gemini_image_model'=>['nullable','string','max:120','regex:/^[A-Za-z0-9._-]+$/'],
  'ai_image_provider'=>['nullable','string','in:pollinations,cloudflare,gemini'],
  'cloudflare_account_id'=>['nullable','string','max:64','regex:/^[A-Za-z0-9_-]+$/'],
  'cloudflare_api_token'=>['nullable','string','max:255'],'clear_cloudflare_api_token'=>['nullable','boolean'],
  'show_ai_image_home'=>['nullable','boolean'],
  'ai_image_home_heading'=>['nullable','string','max:160'],'ai_image_home_subheading'=>['nullable','string','max:500'],
  'ai_image_home_button'=>['nullable','string','max:60'],'ai_image_daily_limit'=>['nullable','integer','min:0','max:1000'],
  'ai_image_enabled'=>['nullable','boolean'],'ai_image_guest_allowed'=>['nullable','boolean'],'ai_gallery_public'=>['nullable','boolean'],
  'cookies_warning_enabled'=>['nullable','boolean'],'cookies_text'=>['nullable','string','max:1000'],
  'cookies_button_text'=>['nullable','string','max:64'],'cookies_button_url'=>['nullable','url','max:500'],
 ]; }
}
