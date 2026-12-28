<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
@php
 $seoSiteTitle=\App\Models\Setting::get('seo_site_title','InnoPark IT');
 $seoHomeTitle=\App\Models\Setting::get('seo_home_title');
 $seoDesc=\App\Models\Setting::get('seo_site_description','InnoPark IT — transforming your digital dreams into reality. Graphics design, video editing, web & app development, custom software and IT consulting from Kishoreganj, Bangladesh.');
 $seoKeywords=\App\Models\Setting::get('seo_keywords');
@endphp
@php
 $pageTitle=html_entity_decode(trim($__env->yieldContent('title')),ENT_QUOTES,'UTF-8');
 $pageDesc=html_entity_decode(trim($__env->yieldContent('meta_description')),ENT_QUOTES,'UTF-8');
 $fullTitle=(request()->routeIs('home') && $seoHomeTitle) ? $seoHomeTitle : (($pageTitle!=='' && $pageTitle!==$seoSiteTitle) ? $pageTitle.' · '.$seoSiteTitle : $seoSiteTitle);
 $metaDesc=$pageDesc!=='' ? $pageDesc : $seoDesc;
@endphp
<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $metaDesc }}">
@if(!empty($metaKeywords))<meta name="keywords" content="{{ $metaKeywords }}">@elseif($seoKeywords)<meta name="keywords" content="{{ $seoKeywords }}">@endif
<meta property="og:site_name" content="{{ $seoSiteTitle }}">
<meta property="og:type" content="@yield('og_type','website')">
<meta property="og:title" content="{{ $pageTitle!=='' ? $pageTitle : $seoSiteTitle }}">
<meta property="og:description" content="{{ $metaDesc }}">
<meta property="og:url" content="{{ url()->current() }}">
@if(\App\Models\Setting::get('seo_og_image'))<meta property="og:image" content="{{ \App\Models\Setting::get('seo_og_image') }}">@endif
<meta name="twitter:card" content="summary_large_image">
<link rel="canonical" href="{{ url()->current() }}">
@if(\App\Models\Setting::get('seo_gsc_verification'))<meta name="google-site-verification" content="{{ \App\Models\Setting::get('seo_gsc_verification') }}">@endif
{!! \App\Models\Setting::get('seo_ga_code','') !!}
<link rel="icon" href="{{ \App\Models\Setting::get('favicon') ? asset('storage/'.\App\Models\Setting::get('favicon')) : asset('favicon.svg') }}">
<script>(function(){if(localStorage.getItem('theme')==='dark')document.documentElement.classList.add('dark');})();</script>
@vite(['resources/css/app.css','resources/js/app.js'])
<style>
/* Self-contained chrome CSS (header/footer/WhatsApp) — independent of compiled bundle */
*{box-sizing:border-box}
body{margin:0;background:#fff;color:#0f172a}
.dark body{background:#020617;color:#f1f5f9}
img{max-width:100%}
.ip-header{position:sticky;top:0;z-index:60;background:rgba(255,255,255,.96);border-bottom:1px solid #e2e8f0;backdrop-filter:blur(8px)}
.dark .ip-header{background:rgba(2,6,23,.96);border-bottom-color:#1e293b}
.ip-header-in{max-width:80rem;margin:0 auto;padding:0 1rem;height:64px;display:flex;align-items:center;gap:1rem}
.ip-brand{display:flex;align-items:center;gap:10px;flex:none;text-decoration:none;color:inherit}
.ip-brand img{width:36px;height:36px;flex:none;display:block;border-radius:10px}
.ip-brand-name{font-weight:800;font-size:1.1rem;letter-spacing:-.02em;white-space:nowrap}
.ip-brand-name span{color:#0369a1}.dark .ip-brand-name span{color:#38bdf8}
.ip-nav{display:flex;align-items:center;gap:2px;margin-left:1rem}
.ip-nav a{padding:.5rem .8rem;border-radius:.6rem;text-decoration:none;color:inherit;font-size:.92rem;font-weight:600}
.ip-nav a:hover{background:#f1f5f9}.dark .ip-nav a:hover{background:#1e293b}
.ip-nav a.ip-active{color:#0369a1}.dark .ip-nav a.ip-active{color:#38bdf8}
.ip-header-right{margin-left:auto;display:flex;align-items:center;gap:.5rem;flex:none}
.ip-icon-btn{width:40px;height:40px;border:1px solid #e2e8f0;background:transparent;border-radius:.65rem;cursor:pointer;display:flex;align-items:center;justify-content:center;color:inherit}
.dark .ip-icon-btn{border-color:#334155}
.ip-icon-btn svg{width:20px;height:20px}
.ip-quote{background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff!important;text-decoration:none;font-weight:700;font-size:.9rem;padding:.6rem 1.05rem;border-radius:.7rem;white-space:nowrap;box-shadow:0 6px 16px rgba(2,132,199,.3)}
.ip-quote:hover{filter:brightness(1.08)}
.ip-admin-link{font-size:.88rem;font-weight:600;text-decoration:none;color:#475569;white-space:nowrap}
.dark .ip-admin-link{color:#94a3b8}
.ip-burger{display:none}
.ip-mobile-menu{display:none;border-top:1px solid #e2e8f0;padding:.6rem 1rem 1rem}
.dark .ip-mobile-menu{border-top-color:#1e293b}
.ip-mobile-menu.open{display:block}
.ip-mobile-menu a{display:block;padding:.7rem .8rem;border-radius:.6rem;text-decoration:none;color:inherit;font-weight:600}
.ip-mobile-menu a:hover{background:#f1f5f9}.dark .ip-mobile-menu a:hover{background:#1e293b}
.ip-mobile-menu .ip-quote{display:block;text-align:center;margin-top:.5rem}
@media(max-width:820px){.ip-nav{display:none}.ip-burger{display:flex}.ip-admin-link{display:none}}
@media(max-width:480px){.ip-quote-head{display:none}.ip-brand-name{font-size:1rem}.ip-header-in{padding:0 .75rem;gap:.5rem}}
.ip-footer{background:#020617;color:#cbd5e1;margin-top:4rem}
.ip-footer-in{max-width:80rem;margin:0 auto;padding:3.2rem 1rem 2rem;display:grid;grid-template-columns:1.5fr 1fr 1fr 1.2fr;gap:2.2rem}
.ip-footer h4{color:#fff;font-size:1rem;margin:0 0 .9rem}
.ip-footer p{font-size:.9rem;line-height:1.65;color:#94a3b8;margin:.7rem 0 0}
.ip-footer ul{list-style:none;margin:0;padding:0;display:grid;gap:.55rem;font-size:.9rem}
.ip-footer a{color:#cbd5e1;text-decoration:none}
.ip-footer a:hover{color:#38bdf8}
.ip-socials{display:flex;flex-wrap:wrap;gap:.45rem;margin-top:1rem}
.ip-socials a{font-size:.75rem;padding:.32rem .65rem;border-radius:999px;background:#1e293b;color:#e2e8f0}
.ip-socials a:hover{background:#0284c7;color:#fff}
.ip-footer-bottom{border-top:1px solid #1e293b}
.ip-footer-bottom-in{max-width:80rem;margin:0 auto;padding:1rem;display:flex;flex-wrap:wrap;gap:.6rem;align-items:center;justify-content:space-between;font-size:.8rem;color:#94a3b8}
.ip-footer-bottom nav{display:flex;gap:1.1rem}
@media(max-width:900px){.ip-footer-in{grid-template-columns:1fr 1fr}}
@media(max-width:540px){.ip-footer-in{grid-template-columns:1fr;gap:1.8rem;padding-top:2.4rem}.ip-footer-bottom-in{justify-content:center;text-align:center}}
.ip-wa{position:fixed;right:18px;bottom:18px;z-index:999;width:56px;height:56px;border-radius:50%;background:#22c55e;color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 26px rgba(34,197,94,.45);text-decoration:none;animation:ip-wa-pulse 2.4s infinite}
.ip-wa:hover{background:#16a34a}
.ip-wa svg{width:30px;height:30px;display:block}
@keyframes ip-wa-pulse{0%{box-shadow:0 10px 26px rgba(34,197,94,.45),0 0 0 0 rgba(34,197,94,.45)}70%{box-shadow:0 10px 26px rgba(34,197,94,.45),0 0 0 14px rgba(34,197,94,0)}100%{box-shadow:0 10px 26px rgba(34,197,94,.45),0 0 0 0 rgba(34,197,94,0)}}
@media(max-width:540px){.ip-wa{right:14px;bottom:14px;width:52px;height:52px}}

</style>
{!! \App\Models\Setting::get('custom_code_before_head','') !!}
</head>
<body class="bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 min-h-screen flex flex-col transition-colors" style="font-family:'{{ \App\Models\Setting::get('font_primary','Inter') }}',ui-sans-system,system-ui,sans-serif;font-size:{{ (int) \App\Models\Setting::get('font_size','16') }}px">
{!! \App\Models\Setting::get('custom_code_header','') !!}
<header class="ip-header">
 <div class="ip-header-in">
  <a href="{{ route('home') }}" class="ip-brand">
   <img src="{{ \App\Models\Setting::get('logo') ? asset('storage/'.\App\Models\Setting::get('logo')) : asset('images/logo.svg') }}" alt="InnoPark IT">
   <span class="ip-brand-name">InnoPark <span>IT</span></span>
  </a>
  <nav class="ip-nav">
   @foreach([['home','Home'],['services','Services'],['blog.index','Blog'],['about','About'],['contact','Contact']] as [$r,$l])
   <a href="{{ route($r) }}" class="{{ request()->routeIs($r) || ($r==='blog.index' && request()->routeIs('blog.*')) ? 'ip-active' : '' }}">{{ $l }}</a>
   @endforeach
  </nav>
  <div class="ip-header-right">
   <button class="ip-icon-btn" onclick="var d=document.documentElement.classList.toggle('dark');localStorage.setItem('theme',d?'dark':'light')" aria-label="Toggle dark mode">
    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg></button>
   <a href="{{ route('contact') }}" class="ip-quote ip-quote-head">Get a Quote</a>
   <a href="{{ route('login') }}" class="ip-admin-link">Admin Login</a>
   <button id="mobileMenuBtn" class="ip-icon-btn ip-burger" aria-label="Menu" aria-expanded="false">
    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
  </div>
 </div>
 <nav id="mobileMenu" class="ip-mobile-menu">
  @foreach([['home','Home'],['services','Services'],['blog.index','Blog'],['about','About'],['contact','Contact']] as [$r,$l])
  <a href="{{ route($r) }}">{{ $l }}</a>
  @endforeach
  <a href="{{ route('login') }}">Admin Login</a>
  <a href="{{ route('contact') }}" class="ip-quote">Get a Quote</a>
 </nav>
</header>

<div class="max-w-7xl mx-auto px-4 sm:px-6 w-full"><x-ad-space space-key="header" /></div>
<main class="flex-1 w-full">@yield('content')</main>
<footer class="ip-footer">
 <div class="ip-footer-in">
  <div>
   <a href="{{ route('home') }}" class="ip-brand" style="color:#fff"><img src="{{ asset('images/logo.svg') }}" alt="InnoPark IT" class="w-9 h-9 rounded-xl" style="width:36px;height:36px;flex:none;display:block">
   <span class="ip-brand-name">InnoPark <span>IT</span></span></a>
   <p>{{ \App\Models\Setting::get('footer_about','Transforming your digital dreams into reality since 2023.') }}</p>
   @php $socials = collect(['Facebook'=>'social_facebook','X'=>'social_x','Instagram'=>'social_instagram','LinkedIn'=>'social_linkedin','YouTube'=>'social_youtube','Pinterest'=>'social_pinterest','Telegram'=>'social_telegram','WhatsApp'=>'social_whatsapp','Reddit'=>'social_reddit','Discord'=>'social_discord','TikTok'=>'social_tiktok','GitHub'=>'social_github'])->map(fn($k)=>\App\Models\Setting::get($k))->filter(); @endphp
   @if($socials->isNotEmpty())<div class="ip-socials">@foreach($socials as $label=>$url)<a href="{{ $url }}" target="_blank" rel="noopener">{{ $label }}</a>@endforeach</div>@endif
  </div>
  <div><h4>Services</h4>
   <ul><li><a href="{{ route('services') }}">Graphics Design</a></li>
   <li><a href="{{ route('services') }}">Video Editing</a></li>
   <li><a href="{{ route('services') }}">Web Development</a></li>
   <li><a href="{{ route('services') }}">App Development</a></li><li><a href="{{ route('services') }}">Custom Software</a></li><li><a href="{{ route('services') }}">AI Solutions</a></li><li><a href="{{ route('services') }}">E-Commerce</a></li></ul></div>
  <div><h4>Quick Links</h4>
   <ul><li><a href="{{ route('home') }}">Home</a></li><li><a href="{{ route('services') }}">Services</a></li><li><a href="{{ route('about') }}">About Us</a></li>
   <li><a href="{{ route('blog.index') }}">Blog</a></li>
   <li><a href="{{ route('contact') }}">Contact</a></li>
   <li><a href="{{ route('login') }}">Admin Login</a></li></ul></div>
  <div><h4>Contact</h4>
   @if(\App\Models\Setting::get('show_contact_in_footer','1') === '1')
   <ul>
    <li>{{ \App\Models\Setting::get('contact_address','Kishoreganj, Dhaka, Bangladesh') }}</li>
    <li><a href="mailto:{{ \App\Models\Setting::get('contact_email','info@innoparkit.com') }}">{{ \App\Models\Setting::get('contact_email','info@innoparkit.com') }}</a></li>
    <li><a href="tel:{{ preg_replace('/[^+0-9]/','',\App\Models\Setting::get('contact_phone','+8801712-916848')) }}">{{ \App\Models\Setting::get('contact_phone','+8801712-916848') }}</a></li>
    @if(\App\Models\Setting::get('contact_phone_2'))<li>{{ \App\Models\Setting::get('contact_phone_2') }}</li>@endif
    @if(\App\Models\Setting::get('contact_short_description'))<li>{{ \App\Models\Setting::get('contact_short_description') }}</li>@endif
   </ul>@endif</div>
 </div>
 <div class="ip-footer-bottom"><div class="ip-footer-bottom-in">
  <span>{{ \App\Models\Setting::get('copyright','© '.date('Y').' InnoPark IT. All rights reserved.') }}</span>
  <nav><a href="{{ route('about') }}">About</a><a href="{{ route('blog.index') }}">Blog</a><a href="{{ route('contact') }}">Contact</a></nav>
 </div></div>
</footer>

@php $waNumber = preg_replace('/[^0-9]/','',\App\Models\Setting::get('whatsapp_number') ?: '+8801712916848'); @endphp
@if($waNumber)
<a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Hi InnoPark IT, I have a project in mind.') }}" target="_blank" rel="noopener"
 class="ip-wa" aria-label="Chat on WhatsApp">
 <svg fill="currentColor" viewBox="0 0 24 24"><path d="M17.5 14.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.39-1.47-.88-.79-1.47-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.9 1.22 3.1.15.2 2.11 3.22 5.1 4.51.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.58-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35M12.05 21.8h-.01a9.77 9.77 0 01-4.98-1.36l-.36-.21-3.7.97 1-3.6-.24-.37a9.74 9.74 0 01-1.49-5.2C2.27 6.62 6.65 2.24 12.05 2.24c2.62 0 5.08 1.02 6.93 2.87a9.73 9.73 0 012.87 6.94c0 5.39-4.38 9.75-9.8 9.75m8.42-18.3A11.8 11.8 0 0012.05.2C5.5.2.18 5.52.18 12.07c0 2.1.55 4.15 1.59 5.96L.08 24l6.1-1.6a11.83 11.83 0 005.87 1.5h.01c6.55 0 11.87-5.32 11.87-11.87 0-3.17-1.24-6.15-3.46-8.53"/></svg>
</a>
@endif

@if(\App\Models\Setting::get('cookies_warning_enabled','0')==='1')
<div id="cookiesWarning" class="fixed bottom-0 inset-x-0 z-50 bg-slate-950/95 text-slate-100 border-t border-slate-700">
 <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row items-center gap-3">
  <p class="text-sm flex-1">{{ \App\Models\Setting::get('cookies_text','We use cookies to improve your experience on our site.') }}</p>
  @if(\App\Models\Setting::get('cookies_button_url'))
  <a href="{{ \App\Models\Setting::get('cookies_button_url') }}" class="btn btn-ghost shrink-0">Learn More</a>@endif
  <button id="cookiesAccept" class="btn btn-primary shrink-0">{{ \App\Models\Setting::get('cookies_button_text','Accept') }}</button>
 </div>
</div>
<script>
if(localStorage.getItem('cookiesAccepted')==='1')document.getElementById('cookiesWarning').style.display='none';
document.getElementById('cookiesAccept').addEventListener('click',()=>{
 localStorage.setItem('cookiesAccepted','1');
 document.getElementById('cookiesWarning').style.display='none';});
</script>
@endif
<script>document.getElementById('mobileMenuBtn')?.addEventListener('click',function(){var m=document.getElementById('mobileMenu');m.classList.toggle('open');this.setAttribute('aria-expanded',m.classList.contains('open'));});</script>
{!! \App\Models\Setting::get('adsense_activation_code','') !!}
{!! \App\Models\Setting::get('custom_code_footer','') !!}
</body></html>
