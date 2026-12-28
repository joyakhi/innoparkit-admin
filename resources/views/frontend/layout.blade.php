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
/* Critical chrome CSS: header/footer stay correct even if compiled CSS is stale */
body{margin:0;background:#fff;color:#0f172a}
.dark body{background:#020617;color:#f1f5f9}
header{position:sticky;top:0;z-index:40;background:rgba(255,255,255,.94);border-bottom:1px solid #e2e8f0}
.dark header{background:rgba(2,6,23,.94);border-bottom-color:#1e293b}
footer{background:#020617;color:#cbd5e1;margin-top:4rem}
footer a{color:#cbd5e1;text-decoration:none}
footer a:hover{color:#38bdf8}
img{max-width:100%}
</style>
{!! \App\Models\Setting::get('custom_code_before_head','') !!}
</head>
<body class="bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 min-h-screen flex flex-col transition-colors" style="font-family:'{{ \App\Models\Setting::get('font_primary','Inter') }}',ui-sans-system,system-ui,sans-serif;font-size:{{ (int) \App\Models\Setting::get('font_size','16') }}px">
{!! \App\Models\Setting::get('custom_code_header','') !!}
<header class="sticky top-0 z-40 bg-white/90 dark:bg-slate-950/90 backdrop-blur border-b border-slate-200 dark:border-slate-800">
 <div class="max-w-7xl mx-auto px-3 sm:px-6 h-16 flex items-center gap-2 sm:gap-6">
  <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0" style="display:flex;align-items:center;gap:10px;flex:none;overflow:visible">
   <img src="{{ \App\Models\Setting::get('logo') ? asset('storage/'.\App\Models\Setting::get('logo')) : asset('images/logo.svg') }}" alt="InnoPark IT" class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl shrink-0" style="width:34px;height:34px;flex:none;display:block">
   <span class="font-extrabold text-base sm:text-lg tracking-tight whitespace-nowrap" style="white-space:nowrap;padding-left:2px;overflow:visible">InnoPark <span class="text-sky-700 dark:text-sky-400">IT</span></span>
  </a>
  <nav class="hidden md:flex items-center gap-1 text-sm font-medium ml-4">
   @foreach([['home','Home'],['services','Services'],['blog.index','Blog'],['about','About'],['contact','Contact']] as [$r,$l])
   <a href="{{ route($r) }}" class="px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 {{ request()->routeIs($r) || ($r==='blog.index' && request()->routeIs('blog.*')) ? 'text-sky-700 dark:text-sky-400' : '' }}">{{ $l }}</a>
   @endforeach
  </nav>
  <div class="ml-auto flex items-center gap-1 sm:gap-2 shrink-0">
   <button onclick="var d=document.documentElement.classList.toggle('dark');localStorage.setItem('theme',d?'dark':'light')" class="btn btn-ghost !px-2" aria-label="Toggle dark mode">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg></button>
   <a href="{{ route('contact') }}" class="btn btn-primary hidden sm:inline-flex">Get a Quote</a>
   <a href="{{ route('login') }}" class="hidden min-[420px]:inline text-sm font-medium whitespace-nowrap text-slate-600 dark:text-slate-400 hover:text-sky-700 dark:text-sky-400">Admin Login</a>
   <button id="mobileMenuBtn" class="btn btn-ghost !px-2 md:hidden" aria-label="Menu">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
  </div>
 </div>
 <nav id="mobileMenu" class="hidden md:hidden border-t border-slate-200 dark:border-slate-800 px-4 py-3 space-y-1 text-sm font-medium">
  @foreach([['home','Home'],['services','Services'],['blog.index','Blog'],['about','About'],['contact','Contact']] as [$r,$l])
  <a href="{{ route($r) }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">{{ $l }}</a>
  @endforeach
  <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Admin Login</a>
 </nav>
</header>
<div class="max-w-7xl mx-auto px-4 sm:px-6 w-full"><x-ad-space space-key="header" /></div>
<main class="flex-1 w-full">@yield('content')</main>
<footer class="bg-slate-950 text-slate-300 mt-16">
 <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 grid gap-10 md:grid-cols-4">
  <div>
   <div class="flex items-center gap-2.5 mb-3" style="display:flex;align-items:center;gap:10px"><img src="{{ asset('images/logo.svg') }}" alt="InnoPark IT" class="w-9 h-9 rounded-xl" style="width:36px;height:36px;flex:none;display:block">
   <span class="font-extrabold text-lg text-white" style="white-space:nowrap;padding-left:2px">InnoPark <span class="text-sky-400">IT</span></span></div>
   <p class="text-sm text-slate-400">{{ \App\Models\Setting::get('footer_about','Transforming your digital dreams into reality since 2023.') }}</p>
   @php $socials = collect(['Facebook'=>'social_facebook','X'=>'social_x','Instagram'=>'social_instagram','LinkedIn'=>'social_linkedin','YouTube'=>'social_youtube','Pinterest'=>'social_pinterest','Telegram'=>'social_telegram','WhatsApp'=>'social_whatsapp','Reddit'=>'social_reddit','Discord'=>'social_discord','TikTok'=>'social_tiktok','GitHub'=>'social_github'])->map(fn($k)=>\App\Models\Setting::get($k))->filter(); @endphp
   @if($socials->isNotEmpty())<div class="flex flex-wrap gap-2 mt-4">@foreach($socials as $label=>$url)<a href="{{ $url }}" target="_blank" rel="noopener" class="text-xs px-2.5 py-1 rounded-full bg-slate-800 hover:bg-sky-600 text-slate-200">{{ $label }}</a>@endforeach</div>@endif
  </div>
  <div><h4 class="font-semibold text-white mb-3">Services</h4>
   <ul class="space-y-2 text-sm"><li><a class="hover:text-sky-400" href="{{ route('services') }}">Graphics Design</a></li>
   <li><a class="hover:text-sky-400" href="{{ route('services') }}">Video Editing</a></li>
   <li><a class="hover:text-sky-400" href="{{ route('services') }}">Web Development</a></li>
   <li><a class="hover:text-sky-400" href="{{ route('services') }}">App Development</a></li></ul></div>
  <div><h4 class="font-semibold text-white mb-3">Company</h4>
   <ul class="space-y-2 text-sm"><li><a class="hover:text-sky-400" href="{{ route('about') }}">About Us</a></li>
   <li><a class="hover:text-sky-400" href="{{ route('blog.index') }}">Blog</a></li>
   <li><a class="hover:text-sky-400" href="{{ route('contact') }}">Contact</a></li>
   <li><a class="hover:text-sky-400" href="{{ route('login') }}">Admin Login</a></li></ul></div>
  <div><h4 class="font-semibold text-white mb-3">Contact</h4>
   @if(\App\Models\Setting::get('show_contact_in_footer','1') === '1')
   <ul class="space-y-2 text-sm">
    <li>{{ \App\Models\Setting::get('contact_address','Kishoreganj, Dhaka, Bangladesh') }}</li>
    <li><a class="hover:text-sky-400" href="mailto:{{ \App\Models\Setting::get('contact_email','info@innoparkit.com') }}">{{ \App\Models\Setting::get('contact_email','info@innoparkit.com') }}</a></li>
    <li><a class="hover:text-sky-400" href="tel:{{ preg_replace('/[^+0-9]/','',\App\Models\Setting::get('contact_phone','+8801712-916848')) }}">{{ \App\Models\Setting::get('contact_phone','+8801712-916848') }}</a></li>
    @if(\App\Models\Setting::get('contact_phone_2'))<li>{{ \App\Models\Setting::get('contact_phone_2') }}</li>@endif
    @if(\App\Models\Setting::get('contact_short_description'))<li class="text-slate-400">{{ \App\Models\Setting::get('contact_short_description') }}</li>@endif
   </ul>@endif</div>
 </div>
 <div class="border-t border-slate-800 py-4 text-center text-xs text-slate-600 dark:text-slate-400">{{ \App\Models\Setting::get('copyright','© '.date('Y').' InnoPark IT. All rights reserved.') }}</div>
</footer>

@php $waNumber = preg_replace('/[^0-9]/','',\App\Models\Setting::get('whatsapp_number','+8801712916848')); @endphp
@if($waNumber)
<a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Hi InnoPark IT, I have a project in mind.') }}" target="_blank" rel="noopener"
 class="fixed bottom-5 right-5 z-50 w-14 h-14 rounded-full bg-emerald-500 hover:bg-emerald-400 text-white shadow-lg flex items-center justify-center" aria-label="Chat on WhatsApp">
 <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M17.5 14.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.39-1.47-.88-.79-1.47-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.9 1.22 3.1.15.2 2.11 3.22 5.1 4.51.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.58-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35M12.05 21.8h-.01a9.77 9.77 0 01-4.98-1.36l-.36-.21-3.7.97 1-3.6-.24-.37a9.74 9.74 0 01-1.49-5.2C2.27 6.62 6.65 2.24 12.05 2.24c2.62 0 5.08 1.02 6.93 2.87a9.73 9.73 0 012.87 6.94c0 5.39-4.38 9.75-9.8 9.75m8.42-18.3A11.8 11.8 0 0012.05.2C5.5.2.18 5.52.18 12.07c0 2.1.55 4.15 1.59 5.96L.08 24l6.1-1.6a11.83 11.83 0 005.87 1.5h.01c6.55 0 11.87-5.32 11.87-11.87 0-3.17-1.24-6.15-3.46-8.53"/></svg>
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
<script>document.getElementById('mobileMenuBtn')?.addEventListener('click',()=>document.getElementById('mobileMenu').classList.toggle('hidden'));</script>
{!! \App\Models\Setting::get('adsense_activation_code','') !!}
{!! \App\Models\Setting::get('custom_code_footer','') !!}
</body></html>
