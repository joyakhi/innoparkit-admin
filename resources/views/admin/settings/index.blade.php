@extends('layouts.app')
@section('title','Settings')
@section('content')
<h1 class="text-2xl font-extrabold mb-1">Settings</h1>
<p class="text-sm text-slate-600 dark:text-slate-400 mb-5">All site settings in one place, ordered by importance. Save each section as you go.</p>
@php
 $tabs = ['general'=>'1. General','logo'=>'2. Logo & Branding','contact'=>'3. Contact','social'=>'4. Social Media',
  'codes'=>'5. Custom Codes','ads'=>'6. Ads / AdSense','email'=>'7. Email / SMTP','font'=>'8. Font & Appearance',
  'maintenance'=>'9. Maintenance Mode','integrations'=>'10. Integrations'];
 $socialFields = ['social_facebook'=>'Facebook','social_x'=>'X','social_instagram'=>'Instagram','social_linkedin'=>'LinkedIn',
  'social_youtube'=>'YouTube','social_pinterest'=>'Pinterest','social_telegram'=>'Telegram','social_whatsapp'=>'WhatsApp',
  'social_reddit'=>'Reddit','social_discord'=>'Discord','social_tiktok'=>'TikTok','social_github'=>'GitHub'];
 $saveBtn = '<div class="pt-4 border-t border-slate-200 dark:border-slate-800"><button class="btn btn-primary !px-6 !py-2.5">Save Changes</button></div>';
@endphp
<div class="flex flex-wrap gap-2 mb-5">
 @foreach($tabs as $key=>$label)
 <button type="button" data-tab="{{ $key }}" class="settings-tab btn {{ $loop->first ? 'btn-primary' : 'btn-ghost' }} !py-2">{{ $label }}</button>
 @endforeach
</div>
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="card p-6 max-w-3xl">
 @csrf @method('PUT')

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

 <div data-panel="logo" class="settings-panel hidden space-y-5">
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

 <div data-panel="contact" class="settings-panel hidden space-y-4">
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
  {!! $saveBtn !!}
 </div>

 <div data-panel="social" class="settings-panel hidden space-y-4">
  <div><h2 class="font-bold text-lg">Social Media Settings</h2><p class="text-sm text-slate-600 dark:text-slate-400">Profile URLs shown as links in the footer. Leave empty to hide.</p></div>
  @foreach($socialFields as $key=>$label)
  <div><label class="label">{{ $label }} URL</label>
   <input type="url" name="{{ $key }}" value="{{ old($key,$settings[$key]??'') }}" class="input" placeholder="https://…">
   @error($key)<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
  @endforeach
  {!! $saveBtn !!}
 </div>

 <div data-panel="codes" class="settings-panel hidden space-y-4">
  <div><h2 class="font-bold text-lg">Custom Codes</h2><p class="text-sm text-slate-600 dark:text-slate-400">Analytics, verification and other scripts added to every frontend page.</p></div>
  <div><label class="label">Custom Code Before &lt;/head&gt;</label>
   <textarea name="custom_code_before_head" rows="4" class="input font-mono text-xs" placeholder="Analytics, verification meta tags, etc.">{{ old('custom_code_before_head',$settings['custom_code_before_head']??'') }}</textarea></div>
  <div><label class="label">Header Code</label>
   <textarea name="custom_code_header" rows="4" class="input font-mono text-xs" placeholder="Code added right after the opening body/header">{{ old('custom_code_header',$settings['custom_code_header']??'') }}</textarea></div>
  <div><label class="label">Footer Code</label>
   <textarea name="custom_code_footer" rows="4" class="input font-mono text-xs" placeholder="Code added before the closing body tag">{{ old('custom_code_footer',$settings['custom_code_footer']??'') }}</textarea></div>
  {!! $saveBtn !!}
 </div>

 <div data-panel="ads" class="settings-panel hidden space-y-4">
  <div><h2 class="font-bold text-lg">Ads / AdSense</h2>
  <p class="text-sm text-slate-600 dark:text-slate-400">Ad banners and the AdSense activation code are managed on the Ad Spaces page — 11 spaces (Header, Index, Post Details, Posts, Sidebar, In-Article), desktop and mobile.</p></div>
  <a href="{{ route('admin.ad-spaces.index') }}" class="btn btn-primary !px-6 !py-3">Open Ad Spaces</a>
 </div>

 <div data-panel="email" class="settings-panel hidden space-y-4">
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

 <div data-panel="font" class="settings-panel hidden space-y-4">
  <div><h2 class="font-bold text-lg">Font & Appearance</h2><p class="text-sm text-slate-600 dark:text-slate-400">Frontend typography.</p></div>
  <div><label class="label">Primary Font</label>
   <input name="font_primary" value="{{ old('font_primary',$settings['font_primary']??'Inter') }}" class="input" placeholder="Inter"></div>
  <div><label class="label">Base Font Size (px)</label>
   <input type="number" name="font_size" min="10" max="32" value="{{ old('font_size',$settings['font_size']??'16') }}" class="input"></div>
  {!! $saveBtn !!}
 </div>

 <div data-panel="maintenance" class="settings-panel hidden space-y-4">
  <div><h2 class="font-bold text-lg">Maintenance Mode</h2><p class="text-sm text-slate-600 dark:text-slate-400">When enabled, visitors see the maintenance page. Admins can still sign in and work.</p></div>
  <label class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-200">
   <input type="checkbox" name="maintenance_mode" value="1" @checked(($settings['maintenance_mode']??'0')==='1') class="w-4 h-4">
   Enable Maintenance Mode</label>
  <div><label class="label">Maintenance Title</label><input name="maintenance_title" value="{{ old('maintenance_title',$settings['maintenance_title']??'') }}" class="input"></div>
  <div><label class="label">Maintenance Description</label><textarea name="maintenance_description" rows="3" class="input">{{ old('maintenance_description',$settings['maintenance_description']??'') }}</textarea></div>
  {!! $saveBtn !!}
 </div>

 <div data-panel="integrations" class="settings-panel hidden space-y-6">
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
</form>
<script>
/* Settings tabs: one click shows exactly that panel (class + inline display
   fallback, so no stylesheet can hide every panel again). */
(function(){
 var last=0;
 function show(key){
  document.querySelectorAll('.settings-panel').forEach(function(p){
   var on=p.dataset.panel===key;
   p.classList.toggle('hidden',!on);
   p.classList.toggle('active',on);
   p.style.setProperty('display',on?'block':'none','important');
  });
  document.querySelectorAll('.settings-tab').forEach(function(b){
   b.className='settings-tab btn '+(b.dataset.tab===key?'btn-primary':'btn-ghost')+' !py-2';
  });
 }
 document.addEventListener('click',function(e){
  var btn=e.target.closest?e.target.closest('.settings-tab'):null;
  if(!btn)return;
  var now=Date.now(); if(now-last<300)return; last=now;
  e.preventDefault(); show(btn.dataset.tab);
 });
 show('general');
})();
</script>
@endsection
