@extends('layouts.app')
@section('title','Settings')
@section('content')
<h1 class="text-2xl font-extrabold mb-1">Settings</h1>
<p class="text-sm text-slate-600 dark:text-slate-400 mb-5">All site settings in one place, ordered by importance. Save each section as you go.</p>
@php
 $tabs = ['general'=>'1. General','logo'=>'2. Logo & Branding','contact'=>'3. Contact','social'=>'4. Social Media',
  'codes'=>'5. Custom Codes','ads'=>'6. Ads / AdSense','email'=>'7. Email / SMTP','font'=>'8. Font & Appearance',
  'maintenance'=>'9. Maintenance Mode','integrations'=>'10. Integrations','language'=>'11. Language','social-login'=>'12. Social Login','route'=>'13. Route Settings','ai'=>'14. AI Image'];
 $socialFields = ['social_facebook'=>'Facebook','social_x'=>'X','social_instagram'=>'Instagram','social_linkedin'=>'LinkedIn',
  'social_youtube'=>'YouTube','social_pinterest'=>'Pinterest','social_telegram'=>'Telegram','social_whatsapp'=>'WhatsApp',
  'social_reddit'=>'Reddit','social_discord'=>'Discord','social_tiktok'=>'TikTok','social_github'=>'GitHub'];
 $saveBtn = '<div class="pt-4 border-t border-slate-200 dark:border-slate-800"><button class="btn btn-primary !px-6 !py-2.5">Save Changes</button></div>';
@endphp
<div class="flex flex-wrap gap-2 mb-5">
 @foreach($tabs as $key=>$label)
 <a href="{{ route('admin.settings.index',['tab'=>$key]) }}" data-tab="{{ $key }}" class="settings-tab btn {{ ($activeTab??'general')===$key ? 'btn-primary' : 'btn-ghost' }} !py-2" style="text-decoration:none">{{ $label }}</a>
 @endforeach
</div>
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="card p-6 max-w-3xl">
 @csrf @method('PUT')
 <input type="hidden" name="_tab" value="{{ $activeTab??'general' }}">

 @if(($activeTab??'general')==='general')
 <div data-panel="general" class="settings-panel active space-y-4">
  <div><h2 class="font-bold text-lg">General Settings</h2><p class="text-sm text-slate-600 dark:text-slate-400">Site name, timezone and footer text.</p></div>
  <div><label class="label">Application Name *</label><input name="app_name" value="{{ old('app_name',$settings['app_name']??'') }}" required class="input">
   <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Shown in the header, footer and browser title.</p>@error('app_name')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
  <div><label class="label">Description</label><textarea name="app_description" rows="3" class="input">{{ old('app_description',$settings['app_description']??'') }}</textarea>
   <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Short description used for SEO meta tags.</p></div>
  <div class="grid sm:grid-cols-2 gap-4">
   <div><label class="label">Timezone</label>
    <select name="timezone" class="input">
     @foreach(['Asia/Dhaka','UTC','Asia/Kolkata','Europe/London','America/New_York','Australia/Sydney'] as $tz)
     <option value="{{ $tz }}" @selected(old('timezone',$settings['timezone']??'Asia/Dhaka')===$tz)>{{ $tz }}</option>@endforeach
    </select></div>
   <div><label class="label">Website URL</label><input type="url" name="website_url" value="{{ old('website_url',$settings['website_url']??'') }}" class="input"></div>
  </div>
  <div><label class="label">Footer About Section</label><textarea name="footer_about" rows="3" class="input">{{ old('footer_about',$settings['footer_about']??'') }}</textarea>
   <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Text shown under the logo in the footer.</p></div>
  <div><label class="label">Copyright</label><input name="copyright" value="{{ old('copyright',$settings['copyright']??'') }}" class="input">
   <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Copyright line at the very bottom of the site.</p></div>
  {!! $saveBtn !!}
 </div>
 @endif

 @if(($activeTab??'general')==='logo')
 <div data-panel="logo" class="settings-panel active space-y-5">
  <div><h2 class="font-bold text-lg">Logo & Branding</h2><p class="text-sm text-slate-600 dark:text-slate-400">Upload logo, footer logo and favicon.</p></div>
  <div><label class="label">Logo (180×50 recommended)</label>
   <img src="{{ !empty($settings['logo'])?asset('storage/'.$settings['logo']):asset('images/logo.svg') }}" class="h-16 rounded-2xl object-contain border border-slate-200 dark:border-slate-700 mb-2" alt="Current logo">
   <input type="file" name="logo" accept="image/*" class="input">@error('logo')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
  <div><label class="label">Footer Logo</label>
   <img src="{{ !empty($settings['footer_logo'])?asset('storage/'.$settings['footer_logo']):asset('images/logo.svg') }}" class="h-16 rounded-2xl object-contain border border-slate-200 dark:border-slate-700 mb-2 bg-slate-950 p-2" alt="Current footer logo">
   <input type="file" name="footer_logo" accept="image/*" class="input">@error('footer_logo')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
  <div><label class="label">Favicon (16×16 recommended)</label>
   <img src="{{ !empty($settings['favicon'])?asset('storage/'.$settings['favicon']):asset('favicon.svg') }}" class="w-16 h-16 rounded-2xl object-contain border border-slate-200 dark:border-slate-700 mb-2" alt="Current favicon">
   <input type="file" name="favicon" accept="image/*,.ico" class="input">@error('favicon')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
  {!! $saveBtn !!}
 </div>
 @endif

 @if(($activeTab??'general')==='contact')
 <div data-panel="contact" class="settings-panel active space-y-4">
  <div><h2 class="font-bold text-lg">Contact Settings</h2><p class="text-sm text-slate-600 dark:text-slate-400">How visitors reach you — shown in footer and contact page.</p></div>
  <div><label class="label">Address</label><input name="contact_address" value="{{ old('contact_address',$settings['contact_address']??'') }}" class="input"></div>
  <div class="grid sm:grid-cols-2 gap-4">
   <div><label class="label">Email</label><input type="email" name="contact_email" value="{{ old('contact_email',$settings['contact_email']??'') }}" class="input"></div>
   <div><label class="label">Phone</label><input name="contact_phone" value="{{ old('contact_phone',$settings['contact_phone']??'') }}" class="input"></div>
   <div><label class="label">WhatsApp Number</label><input name="whatsapp_number" value="{{ old('whatsapp_number',$settings['whatsapp_number']??'') }}" class="input" placeholder="+8801712916848">
    <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Used for the floating WhatsApp chat button.</p></div>
   <div><label class="label">Phone 2</label><input name="contact_phone_2" value="{{ old('contact_phone_2',$settings['contact_phone_2']??'') }}" class="input"></div>
  </div>
  <div><label class="label">Short Description</label><textarea name="contact_short_description" rows="2" class="input">{{ old('contact_short_description',$settings['contact_short_description']??'') }}</textarea></div>
  <label class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-200">
   <input type="checkbox" name="show_contact_in_footer" value="1" @checked(($settings['show_contact_in_footer']??'1')==='1') class="w-4 h-4">
   Show Contact Info in Footer</label>
  <div class="border-t border-slate-200 dark:border-slate-700 pt-4 space-y-3">
   <h3 class="font-bold">Contact Page Map</h3>
   <label class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-200">
    <input type="checkbox" name="show_contact_map" value="1" @checked(($settings['show_contact_map']??'1')!=='0') class="w-4 h-4">
    Show Map on Contact Page</label>
   <div><label class="label">Google Maps Embed (optional)</label>
    <textarea name="contact_map_embed" rows="3" class="input" placeholder="Paste the Google Maps embed &lt;iframe&gt; code or its URL — leave empty to use the Address above">{{ old('contact_map_embed',$settings['contact_map_embed']??'') }}</textarea>
    <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">No API key needed. Google Maps → Share → Embed a map → copy HTML, paste here for an exact pin. Empty = map is built from the Address field above. Only Google Maps embed URLs are accepted.</p>
    @error('contact_map_embed')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
  </div>
  {!! $saveBtn !!}
 </div>
 @endif

 @if(($activeTab??'general')==='social')
 <div data-panel="social" class="settings-panel active space-y-4">
  <div><h2 class="font-bold text-lg">Social Media Settings</h2><p class="text-sm text-slate-600 dark:text-slate-400">Profile URLs shown as links in the footer. Leave empty to hide.</p></div>
  @foreach($socialFields as $key=>$label)
  <div><label class="label">{{ $label }} URL</label>
   <input type="url" name="{{ $key }}" value="{{ old($key,$settings[$key]??'') }}" class="input" placeholder="https://…">
   @error($key)<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
  @endforeach
  {!! $saveBtn !!}
 </div>
 @endif

 @if(($activeTab??'general')==='codes')
 <div data-panel="codes" class="settings-panel active space-y-4">
  <div><h2 class="font-bold text-lg">Custom Codes</h2><p class="text-sm text-slate-600 dark:text-slate-400">Analytics, verification and other scripts added to every frontend page.</p></div>
  <div><label class="label">Custom Code Before &lt;/head&gt;</label>
   <textarea name="custom_code_before_head" rows="4" class="input font-mono text-xs" placeholder="Analytics, verification meta tags, etc.">{{ old('custom_code_before_head',$settings['custom_code_before_head']??'') }}</textarea></div>
  <div><label class="label">Header Code</label>
   <textarea name="custom_code_header" rows="4" class="input font-mono text-xs" placeholder="Code added right after the opening body/header">{{ old('custom_code_header',$settings['custom_code_header']??'') }}</textarea></div>
  <div><label class="label">Footer Code</label>
   <textarea name="custom_code_footer" rows="4" class="input font-mono text-xs" placeholder="Code added before the closing body tag">{{ old('custom_code_footer',$settings['custom_code_footer']??'') }}</textarea></div>
  {!! $saveBtn !!}
 </div>
 @endif

 @if(($activeTab??'general')==='ads')
 <div data-panel="ads" class="settings-panel active space-y-4">
  <div><h2 class="font-bold text-lg">Ads / AdSense</h2>
  <p class="text-sm text-slate-600 dark:text-slate-400">Ad banners and the AdSense activation code are managed on the Ad Spaces page — 11 spaces (Header, Index, Post Details, Posts, Sidebar, In-Article), desktop and mobile.</p></div>
  <a href="{{ route('admin.ad-spaces.index') }}" class="btn btn-primary !px-6 !py-3">Open Ad Spaces</a>
 </div>
 @endif

 @if(($activeTab??'general')==='email')
 <div data-panel="email" class="settings-panel active space-y-4">
  <div><h2 class="font-bold text-lg">Email / SMTP</h2><p class="text-sm text-slate-600 dark:text-slate-400">Outgoing mail server settings. Password is stored securely and never shown back.</p></div>
  <div class="grid sm:grid-cols-2 gap-4">
   <div><label class="label">SMTP Host</label><input name="smtp_host" value="{{ old('smtp_host',$settings['smtp_host']??'') }}" class="input" placeholder="mail.example.com"></div>
   <div><label class="label">SMTP Port</label><input type="number" name="smtp_port" value="{{ old('smtp_port',$settings['smtp_port']??'587') }}" class="input"></div>
   <div><label class="label">SMTP Username</label><input name="smtp_username" value="{{ old('smtp_username',$settings['smtp_username']??'') }}" class="input" autocomplete="off"></div>
   <div><label class="label">SMTP Password</label><input type="password" name="smtp_password" value="" class="input" autocomplete="new-password" placeholder="Leave blank to keep current"></div>
   <div><label class="label">Mail Title (From Name)</label><input name="mail_title" value="{{ old('mail_title',$settings['mail_title']??'') }}" class="input"></div>
   <div><label class="label">Mail From Address</label><input type="email" name="mail_from" value="{{ old('mail_from',$settings['mail_from']??'') }}" class="input"></div>
  </div>
  {!! $saveBtn !!}
 </div>
 @endif

 @if(($activeTab??'general')==='font')
 <div data-panel="font" class="settings-panel active space-y-4">
  <div><h2 class="font-bold text-lg">Font & Appearance</h2><p class="text-sm text-slate-600 dark:text-slate-400">Frontend typography.</p></div>
  <div><label class="label">Primary Font</label>
   <input name="font_primary" value="{{ old('font_primary',$settings['font_primary']??'Inter') }}" class="input" placeholder="Inter"></div>
  <div><label class="label">Base Font Size (px)</label>
   <input type="number" name="font_size" min="10" max="32" value="{{ old('font_size',$settings['font_size']??'16') }}" class="input"></div>
  {!! $saveBtn !!}
 </div>
 @endif

 @if(($activeTab??'general')==='maintenance')
 <div data-panel="maintenance" class="settings-panel active space-y-4">
  <div><h2 class="font-bold text-lg">Maintenance Mode</h2><p class="text-sm text-slate-600 dark:text-slate-400">When enabled, visitors see the maintenance page. Admins can still sign in and work.</p></div>
  <label class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-200">
   <input type="checkbox" name="maintenance_mode" value="1" @checked(($settings['maintenance_mode']??'0')==='1') class="w-4 h-4">
   Enable Maintenance Mode</label>
  <div><label class="label">Maintenance Title</label><input name="maintenance_title" value="{{ old('maintenance_title',$settings['maintenance_title']??'') }}" class="input"></div>
  <div><label class="label">Maintenance Description</label><textarea name="maintenance_description" rows="3" class="input">{{ old('maintenance_description',$settings['maintenance_description']??'') }}</textarea></div>
  {!! $saveBtn !!}
 </div>
 @endif

 @if(($activeTab??'general')==='integrations')
 <div data-panel="integrations" class="settings-panel active space-y-6">
  <div><h2 class="font-bold text-lg">Integrations</h2><p class="text-sm text-slate-600 dark:text-slate-400">reCAPTCHA, Facebook Comments and Cookies warning.</p></div>
  <fieldset class="border border-slate-200 dark:border-slate-800 rounded-2xl p-4 space-y-3">
   <legend class="font-bold px-2">Google reCAPTCHA</legend>
   <div><label class="label">Site Key</label><input name="recaptcha_site_key" value="{{ old('recaptcha_site_key',$settings['recaptcha_site_key']??'') }}" class="input"></div>
   <div><label class="label">Secret Key</label><input type="password" name="recaptcha_secret_key" value="" class="input" autocomplete="new-password" placeholder="Leave blank to keep current"></div>
  </fieldset>
  <fieldset class="border border-slate-200 dark:border-slate-800 rounded-2xl p-4 space-y-3">
   <legend class="font-bold px-2">Facebook Comments</legend>
   <label class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-200">
    <input type="checkbox" name="facebook_comments_enabled" value="1" @checked(($settings['facebook_comments_enabled']??'0')==='1') class="w-4 h-4">
    Enable Facebook Comments on blog posts</label>
   <div><label class="label">Facebook App ID</label><input name="facebook_app_id" value="{{ old('facebook_app_id',$settings['facebook_app_id']??'') }}" class="input"></div>
  </fieldset>
  <fieldset class="border border-slate-200 dark:border-slate-800 rounded-2xl p-4 space-y-3">
   <legend class="font-bold px-2">Cookies Warning</legend>
   <label class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-200">
    <input type="checkbox" name="cookies_warning_enabled" value="1" @checked(($settings['cookies_warning_enabled']??'0')==='1') class="w-4 h-4">
    Enable Cookies Warning banner</label>
   <div><label class="label">Warning Text</label><textarea name="cookies_text" rows="2" class="input">{{ old('cookies_text',$settings['cookies_text']??'') }}</textarea></div>
   <div class="grid sm:grid-cols-2 gap-4">
    <div><label class="label">Button Text</label><input name="cookies_button_text" value="{{ old('cookies_button_text',$settings['cookies_button_text']??'Accept') }}" class="input"></div>
    <div><label class="label">Button URL</label><input type="url" name="cookies_button_url" value="{{ old('cookies_button_url',$settings['cookies_button_url']??'') }}" class="input" placeholder="Privacy policy URL (optional)"></div>
   </div>
  </fieldset>
  {!! $saveBtn !!}
 </div>
 @endif

 @if(($activeTab??'general')==='language')
 <div data-panel="language" class="settings-panel active space-y-4"><h2 class="font-bold text-lg">Language Settings</h2>
  <div><label class="label">Language Name</label><input name="language_name" value="{{ $settings['language_name']??'English' }}" class="input"></div>
  <div><label class="label">Language Code</label><input name="language_code" value="{{ $settings['language_code']??'en-US' }}" class="input"></div>
  <div><label class="label">Text Direction</label><select name="language_direction" class="input">
   <option value="ltr" @selected(($settings['language_direction']??'ltr')==='ltr')>LTR</option>
   <option value="rtl" @selected(($settings['language_direction']??'ltr')==='rtl')>RTL</option></select></div>{!! $saveBtn !!}</div>
 @endif
 @if(($activeTab??'general')==='social-login')
 <div data-panel="social-login" class="settings-panel active space-y-4"><h2 class="font-bold text-lg">Social Login Settings</h2>
  <label class="flex items-center gap-2"><input type="checkbox" name="social_login_facebook_enabled" value="1" @checked(($settings['social_login_facebook_enabled']??'0')==='1')> Facebook Login</label>
  <div><label class="label">Facebook App ID</label><input name="social_login_facebook_id" value="{{ $settings['social_login_facebook_id']??'' }}" class="input"></div>
  <div><label class="label">Facebook App Secret</label><input type="password" name="social_login_facebook_secret" placeholder="Leave blank to keep saved" class="input"></div>
  <label class="flex items-center gap-2"><input type="checkbox" name="social_login_google_enabled" value="1" @checked(($settings['social_login_google_enabled']??'0')==='1')> Google Login</label>
  <div><label class="label">Google Client ID</label><input name="social_login_google_id" value="{{ $settings['social_login_google_id']??'' }}" class="input"></div>
  <div><label class="label">Google Client Secret</label><input type="password" name="social_login_google_secret" placeholder="Leave blank to keep saved" class="input"></div>{!! $saveBtn !!}</div>
 @endif
 @if(($activeTab??'general')==='route')
 <div data-panel="route" class="settings-panel active space-y-4"><h2 class="font-bold text-lg">Route Settings</h2>
  <p class="text-sm">Preferred URL slugs (no special characters). Saved for reference; changing live routes needs a deploy.</p>
  @foreach(['route_admin'=>'Admin','route_blog'=>'Blog','route_login'=>'Login','route_register'=>'Register','route_search'=>'Search','route_tag'=>'Tag','route_author'=>'Author'] as $k=>$label)
  <div><label class="label">{{ $label }}</label><input name="{{ $k }}" value="{{ $settings[$k]??str_replace('route_','',$k) }}" pattern="[A-Za-z0-9\-]+" class="input"></div>@endforeach
  {!! $saveBtn !!}</div>
 @endif

 @if(($activeTab??'general')==='ai')
 <div data-panel="ai" class="settings-panel active space-y-5">
  <div><h2 class="font-bold text-lg">AI Image Generator</h2>
   <p class="text-sm text-slate-600 dark:text-slate-400">Full control of the AI image tool and its homepage section. Keys/tokens are stored encrypted and never shown again.</p></div>
  <fieldset class="border border-slate-200 dark:border-slate-800 rounded-2xl p-4 space-y-3">
   <legend class="font-bold px-2">Provider</legend>
   <div><label class="label">Image Provider</label>
    <select name="ai_image_provider" class="input">
     @foreach(['pollinations'=>'Pollinations — FREE, no key/account (default; ~1 image/45s, small logo)','cloudflare'=>'Cloudflare Workers AI FLUX — FREE daily quota, no card (best quality/volume)','gemini'=>'Gemini — needs billing (no free image quota)'] as $pv=>$pl)
     <option value="{{ $pv }}" @selected(old('ai_image_provider',$settings['ai_image_provider']??'pollinations')===$pv)>{{ $pl }}</option>@endforeach
    </select>
    <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Pollinations works immediately with nothing to set up. Cloudflare gives ~57–170 free FLUX images/day after a free account (below) and no logo. Gemini image generation has no free tier.</p></div>
  </fieldset>
  <fieldset class="border border-slate-200 dark:border-slate-800 rounded-2xl p-4 space-y-3">
   <legend class="font-bold px-2">Cloudflare Workers AI (free)</legend>
   @if($cloudflareTokenSaved ?? false)
   <p class="text-sm font-semibold" style="color:#047857">✓ Cloudflare Account ID + token saved (token encrypted).</p>
   @else
   <p class="text-sm">Free, no card: sign up at <a href="https://dash.cloudflare.com" target="_blank" rel="noopener" class="underline font-semibold">dash.cloudflare.com</a> → Workers AI → <strong>Use REST API</strong> → create token, copy Account ID + token below.</p>
   @endif
   <div><label class="label">Cloudflare Account ID</label>
    <input name="cloudflare_account_id" value="{{ old('cloudflare_account_id',$settings['cloudflare_account_id']??'') }}" class="input" placeholder="e.g. 1234567890abcdef1234567890abcdef">
    @error('cloudflare_account_id')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
   <div><label class="label">Cloudflare API Token</label>
    <input type="password" name="cloudflare_api_token" value="" class="input" autocomplete="new-password"
     placeholder="{{ ($cloudflareTokenSaved ?? false) ? 'Leave blank to keep current token' : 'Paste your Cloudflare API token' }}"></div>
   @if($cloudflareTokenSaved ?? false)
   <label class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-200">
    <input type="checkbox" name="clear_cloudflare_api_token" value="1" class="w-4 h-4"> Remove saved token</label>
   @endif
  </fieldset>
  <fieldset class="border border-slate-200 dark:border-slate-800 rounded-2xl p-4 space-y-3">
   <legend class="font-bold px-2">Gemini API Key</legend>
   @if($geminiKeySaved ?? false)
   <p class="text-sm font-semibold" style="color:#047857">✓ API key saved (encrypted). Leave blank to keep it.</p>
   @else
   <p class="text-sm">No key saved yet. Get a <strong>free</strong> key (no card needed) at
    <a href="https://aistudio.google.com/apikey" target="_blank" rel="noopener" class="underline font-semibold">aistudio.google.com/apikey</a>, then paste it below.</p>
   @endif
   <div><label class="label">Gemini API Key</label>
    <input type="password" name="gemini_api_key" value="" class="input" autocomplete="new-password"
     placeholder="{{ ($geminiKeySaved ?? false) ? 'Leave blank to keep current key' : 'Paste your Gemini API key' }}">
    @error('gemini_api_key')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
   @if($geminiKeySaved ?? false)
   <label class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-200">
    <input type="checkbox" name="clear_gemini_api_key" value="1" class="w-4 h-4"> Remove saved key</label>
   @endif
   <div><label class="label">Image Model</label>
    <select name="gemini_image_model" class="input">
     @foreach(['gemini-2.5-flash-image'=>'Gemini 2.5 Flash Image (Nano Banana — billing required)','gemini-3-pro-image-preview'=>'Gemini 3 Pro Image (higher quality)'] as $mv=>$ml)
     <option value="{{ $mv }}" @selected(old('gemini_image_model',$settings['gemini_image_model']??'gemini-2.5-flash-image')===$mv)>{{ $ml }}</option>@endforeach
    </select></div>
  </fieldset>
  <fieldset class="border border-slate-200 dark:border-slate-800 rounded-2xl p-4 space-y-3">
   <legend class="font-bold px-2">Tool Control</legend>
   <label class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-200">
    <input type="checkbox" name="ai_image_enabled" value="1" @checked(($settings['ai_image_enabled']??'1')==='1') class="w-4 h-4">
    Enable AI Image Generator tool</label>
   <label class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-200">
    <input type="checkbox" name="ai_image_guest_allowed" value="1" @checked(($settings['ai_image_guest_allowed']??'0')==='1') class="w-4 h-4">
    Allow guests (not logged in) to generate from the homepage</label>
   <label class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-200">
    <input type="checkbox" name="ai_gallery_public" value="1" @checked(($settings['ai_gallery_public']??'1')==='1') class="w-4 h-4">
    AI Gallery page is public (off = only users with AI Image permission can open it)</label>
   <div><label class="label">Daily Limit per User (0 = unlimited)</label>
    <input type="number" name="ai_image_daily_limit" min="0" max="1000" value="{{ old('ai_image_daily_limit',$settings['ai_image_daily_limit']??'20') }}" class="input">
    <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Applies per logged-in user, and per guest IP when guests are allowed. Protects your free quota.</p>
    @error('ai_image_daily_limit')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
  </fieldset>
  <fieldset class="border border-slate-200 dark:border-slate-800 rounded-2xl p-4 space-y-3">
   <legend class="font-bold px-2">Homepage Section</legend>
   <label class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-200">
    <input type="checkbox" name="show_ai_image_home" value="1" @checked(($settings['show_ai_image_home']??'1')==='1') class="w-4 h-4">
    Show AI Image Generator section on homepage</label>
   <div><label class="label">Section Title</label>
    <input name="ai_image_home_heading" value="{{ old('ai_image_home_heading',$settings['ai_image_home_heading']??'Create Stunning Images with AI') }}" class="input"></div>
   <div><label class="label">Section Subtitle</label>
    <textarea name="ai_image_home_subheading" rows="2" class="input">{{ old('ai_image_home_subheading',$settings['ai_image_home_subheading']??'Describe it in words — our AI turns your idea into a ready-to-use image in seconds. Perfect for blog covers, social posts and product visuals.') }}</textarea></div>
   <div><label class="label">Button Text</label>
    <input name="ai_image_home_button" value="{{ old('ai_image_home_button',$settings['ai_image_home_button']??'✨ Generate Image') }}" class="input"></div>
  </fieldset>
  {!! $saveBtn !!}
 </div>
 @endif
</form>
@endsection
