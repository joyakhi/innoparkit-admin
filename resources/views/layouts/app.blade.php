<!DOCTYPE html>
@php
 /* Single theme source of truth: the theme cookie (set on every toggle)
    wins; the saved DB preference is only the first-visit fallback. */
 $admTheme = in_array(request()->cookie('theme'), ['dark','light'], true)
  ? request()->cookie('theme')
  : (auth()->user()?->theme === 'dark' ? 'dark' : 'light');
@endphp
<html lang="en" class="{{ $admTheme === 'dark' ? 'dark' : '' }}" data-theme="{{ $admTheme }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<script>/* Pre-paint: cookie wins, then localStorage; apply before CSS paints. */
(function(){try{var m=document.cookie.match(/(?:^|;\s*)theme=(dark|light)(?:;|$)/);var t=m?m[1]:(localStorage.getItem('theme')==='dark'||localStorage.getItem('theme')==='light'?localStorage.getItem('theme'):null);if(t){document.documentElement.classList.toggle('dark',t==='dark');document.documentElement.setAttribute('data-theme',t);document.documentElement.style.colorScheme=t;}}catch(e){}})();</script>
<title>@yield('title','Dashboard') · {{ \App\Models\Setting::get('app_name','Innopark IT') }}</title>
<link rel="icon" href="{{ \App\Models\Setting::get('favicon') ? asset('storage/'.\App\Models\Setting::get('favicon')) : asset('favicon.svg') }}">
@vite(['resources/css/app.css','resources/js/app.js'])
@include('layouts.admin-css')
@include('layouts.theme-css')
<script>
function admToggleSidebar(){document.body.classList.toggle('adm-sidebar-open');}
function admCloseSidebar(){document.body.classList.remove('adm-sidebar-open');}
</script>
<style>html.dark #themeToggle .adm-icon-moon{display:none!important}html:not(.dark) #themeToggle .adm-icon-sun{display:none!important}</style>
</head>
<body class="{{ $admTheme === 'dark' ? 'dark' : '' }}" data-theme="{{ $admTheme }}" data-theme-url="{{ route('admin.theme') }}" data-csrf-token="{{ csrf_token() }}">
<script>/* Sync body with pre-paint html theme before content paints. */
(function(){var d=document.documentElement.classList.contains('dark');document.body.classList.toggle('dark',d);document.body.setAttribute('data-theme',d?'dark':'light');})();</script>
<div id="sidebarOverlay" data-adm-close aria-hidden="true"></div>
<aside id="sidebar">
 <a href="{{ route('admin.dashboard') }}" style="display:flex;align-items:center;gap:.7rem;padding:0 1.25rem;min-height:64px;border-bottom:1px solid var(--adm-line);text-decoration:none;color:var(--adm-ink);flex:none">
  <img src="{{ \App\Models\Setting::get('logo') ? asset('storage/'.\App\Models\Setting::get('logo')) : asset('images/logo.svg') }}" alt="Logo" class="adm-logo" style="width:36px;height:36px;border-radius:.7rem;object-fit:contain;flex:none">
  <span style="font-weight:800;font-size:1.1rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ \App\Models\Setting::get('app_name','Innopark IT') }}</span>
 </a>
 <button type="button" id="sidebarClose" data-adm-close aria-label="Close sidebar" class="adm-sidebar-close">✕</button>
 <nav style="flex:1;overflow-y:auto;padding:.6rem .7rem 1rem">
  @php
   $pendingComments = 0;
   try { if (\Illuminate\Support\Facades\Schema::hasTable('comments'))
    $pendingComments = \App\Models\Comment::where('status','pending')->count(); } catch (\Throwable) {}
   $pendingWriters = 0; $pendingPosts = 0;
   try { if (\Illuminate\Support\Facades\Schema::hasTable('writer_applications'))
    $pendingWriters = \App\Models\WriterApplication::where('status','pending')->count(); } catch (\Throwable) {}
   try { $pendingPosts = \App\Models\Post::where('status','pending')->count(); } catch (\Throwable) {}
   $groups = [
    'Overview' => [
     ['admin.dashboard','Dashboard','M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10','dashboard.view'],
    ],
    'Content' => [
     ['admin.posts.create','Add Post','M12 5v14M5 12h14','posts.create'],
     ['admin.posts.index','Posts','M19 3H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2zM7 8h10M7 12h10M7 16h6','posts.view'],
     ['admin.posts.bulk','Bulk Post Upload','M12 3v12m0 0l-4-4m4 4l4-4M4 21h16','posts.create'],
     ['admin.posts.deleted','Deleted Posts','M3 6h18M8 6V4h8v2m1 0v14a2 2 0 01-2 2H9a2 2 0 01-2-2V6','posts.delete'],
     ['admin.categories.index','Categories','M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z','categories.view'],
     ['admin.gallery.index','Gallery','M4 4h16v16H4zM4 15l5-5 4 4 3-3 4 4M9 8a1.5 1.5 0 100-3 1.5 1.5 0 000 3z','gallery.view'],
     ['admin.ai-image.index','AI Image Generator','M12 3l1.8 4.6L18 9l-4.2 1.4L12 15l-1.8-4.6L6 9l4.2-1.4L12 3zM19 15l.9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15z','ai-image.view'],
     ['ai-gallery','AI Gallery','M4 4h16v16H4zM4 15l5-5 4 4 3-3 4 4M9 8a1.5 1.5 0 100-3 1.5 1.5 0 000 3z','ai-image.view'],
     ['admin.albums.index','Albums','M4 4h16v16H4zM4 15l5-5 4 4 3-3 4 4','albums.view'],
     ['admin.gallery-categories.index','Gallery Categories','M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z','gallery-categories.view'],
     ['admin.homepage.index','Homepage Sections','M3 5h18v4H3zM3 12h18v3H3zM3 18h18v1H3z','homepage.view'],
     ['admin.sliders.index','Hero Slider','M4 5h16a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1zM9 9l-3 3 3 3M15 9l3 3-3 3','sliders.view'],
     ['admin.services.index','Services','M12 2l2.4 4.9L20 8l-4 3.9.9 5.6L12 14.9 7.1 17.5 8 11.9 4 8l5.6-1.1z','services.view'],
     ['admin.faqs.index','FAQ','M8.2 9a3 3 0 115.9 1c-.6 1.2-2.1 1.6-2.1 3M12 17h.01M12 22a10 10 0 100-20 10 10 0 000 20z','faqs.view'],
     ['admin.portfolio.index','Portfolio','M4 4h16v16H4zM4 9h16M9 9v11','portfolio.view'],
     ['admin.pages.index','Pages','M6 2h9l5 5v15H6zM14 2v6h6','pages.view'],
     ['admin.navigation.index','Navigation','M4 6h16M4 12h16M4 18h10','navigation.view'],
     ['admin.widgets.index','Widgets','M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z','widgets.view'],
     ['admin.polls.index','Polls','M5 20V10M12 20V4M19 20v-7','polls.view'],
     ['admin.testimonials.index','Testimonials','M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z','testimonials.view'],
    ],
    'Engagement' => [
     ['admin.comments.index','Comments','M21 11.5a8.4 8.4 0 01-8.5 8.4 8.6 8.6 0 01-3.8-.9L3 20l1.1-5.4a8.4 8.4 0 1116.9-3.1z','comments.view'],
     ['admin.messages.index','Messages','M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2zM22 6l-10 7L2 6','messages.view'],
     ['admin.settings.index','Contact & Map','M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11zM12 12.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z','contact.view',['tab'=>'contact']],
     ['admin.writer-applications.index','Writer Applications','M12 20h9M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4z','writers.view'],
     ['admin.rewards.index','Reward System','M12 2l2.4 4.9L20 8l-4 3.9.9 5.6L12 14.9 7.1 17.5 8 11.9 4 8l5.6-1.1z','rewards.view'],
     ['admin.newsletter.index','Newsletter','M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2zM22 6l-10 7L2 6','newsletter.view'],
    ],
    'Monetization' => [
     ['admin.ad-spaces.index','Ad Spaces','M3 5h18v14H3zM3 10h18M12 10v9','ads.view'],
    ],
    'System' => [
     ['admin.users.index','Users','M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75','users.view'],
     ['admin.roles.index','Roles','M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z','roles.view'],
     ['admin.permissions.index','Permissions','M15 7a4 4 0 11-8 0 4 4 0 018 0zM11 11v10M8 18h6','permissions.view'],
     ['admin.rss.index','RSS Feeds','M5 19a1 1 0 100-2 1 1 0 000 2zM4 11a9 9 0 019 9M4 4a16 16 0 0116 16','rss.view'],
     ['admin.google-news.index','Google News','M4 5h16v14H4zM8 9h8M8 13h5','seo.view'],
     ['admin.cache.index','Cache System','M21 12a9 9 0 11-3-6.7M21 3v6h-6','cache.view'],
     ['admin.storage.index','Storage & Backup','M12 3v12m0 0l4-4m-4 4l-4-4M4 21h16','storage.view'],
     ['admin.seo-tools.index','SEO Tools','M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z','seo.view'],
     ['admin.activity.index','Activity Logs','M12 8v4l3 3M21 12a9 9 0 11-18 0 9 9 0 0118 0z','activity-logs.view'],
     ['admin.theme-control.index','Theme','M12 3a9 9 0 100 18 9 9 0 000-18zM12 3a9 9 0 010 18zM7.5 10.5h.01M12 7.5h.01M16.5 10.5h.01','theme.view'],
     ['admin.preferences.index','Preferences','M4 8h10M18 8h2M4 16h2M10 16h10M14 5v6M6 13v6','preferences.view'],
     ['admin.settings.index','Settings','M12 15a3 3 0 100-6 3 3 0 000 6zM19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 11-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 110-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 114 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 110 4h-.09a1.65 1.65 0 00-1.51 1z','settings.view'],
    ],
   ];
  @endphp
  @foreach($groups as $group=>$items)
   @php $visible = collect($items)->filter(fn($i)=>auth()->user()->can($i[3])); @endphp
   @if($visible->isNotEmpty())
   <div class="adm-group">{{ $group }}</div><div class="adm-group-items">
   @foreach($visible as $item) @php [$route,$label,$path,$perm]=$item; $params=$item[4]??[]; @endphp
   @php $curRoute = request()->route()?->getName(); $prefix = str_ends_with($route,'.index') ? substr($route,0,-6) : null;
    $isActive = ($params ? ($curRoute === $route && request('tab')===($params['tab']??null)) : ($curRoute === $route && !($route==='admin.settings.index' && request('tab')==='contact')))
     || ($prefix && in_array($curRoute,[$prefix.'.edit',$prefix.'.show'],true))
     || ($prefix && $curRoute === $prefix.'.create' && $route !== 'admin.posts.index'); @endphp
   <a href="{{ route($route,$params) }}" class="navlink {{ $isActive?'active':'' }}">
    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
    <span>{{ $label }}</span>
    @if($route==='admin.comments.index' && $pendingComments>0)<span class="adm-badge-count">{{ $pendingComments }}</span>@endif
    @if($route==='admin.writer-applications.index' && $pendingWriters>0)<span class="adm-badge-count">{{ $pendingWriters }}</span>@endif
    @if($route==='admin.posts.index' && $pendingPosts>0)<span class="adm-badge-count" title="Pending review">{{ $pendingPosts }}</span>@endif
   </a>
   @endforeach
   </div>
   @endif
  @endforeach
  <div class="adm-group">Website</div><div class="adm-group-items">
  <a href="{{ route('home') }}" target="_blank" rel="noopener" class="navlink">
   <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6M15 3h6v6M10 14L21 3"/></svg>
   <span>View Website</span></a>
  </div>
 </nav>
 <div style="padding:.8rem 1.25rem;border-top:1px solid var(--adm-line);font-size:.8rem;color:var(--adm-mut);flex:none">
  {{ auth()->user()->name }} · {{ auth()->user()->getRoleNames()->join(', ') }}
 </div>
</aside>
<div class="adm-main-wrap">
 <header class="adm-topbar">
  <button type="button" id="sidebarToggle" data-adm-toggle class="btn btn-ghost adm-chrome-btn" aria-label="Toggle sidebar" title="Menu" style="min-width:52px;min-height:52px;display:flex;align-items:center;justify-content:center;gap:.4rem;cursor:pointer;touch-action:manipulation;-webkit-tap-highlight-color:transparent">
   <svg style="width:24px;height:24px;pointer-events:none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
  <nav style="font-size:.9rem;color:var(--adm-mut)" class="hidden sm:block">
   <a href="{{ route('admin.dashboard') }}" style="color:inherit;text-decoration:none">Home</a>
   <span style="margin:0 .3rem">/</span>
   <span style="color:var(--adm-ink);font-weight:700">@yield('title','Dashboard')</span>
  </nav>
  <form action="{{ route('admin.users.index') }}" method="GET" class="hidden md:block" style="margin-left:auto;width:240px">
   <input name="search" value="{{ request('search') }}" placeholder="Search users…" class="input" style="min-height:38px;padding:.45rem .8rem">
  </form>
  @if($pendingComments>0)
  <a href="{{ route('admin.comments.index',['status'=>'pending']) }}" class="btn btn-ghost btn-sm" style="margin-left:auto" title="Pending comments">
   💬 <span class="adm-badge-count" style="margin:0">{{ $pendingComments }}</span></a>
  @endif
  <a href="{{ route('admin.theme.toggle') }}" id="themeToggle" data-adm-theme aria-pressed="{{ $admTheme==='dark' ? 'true' : 'false' }}" class="btn btn-ghost adm-chrome-btn" aria-label="Toggle dark mode" title="{{ $admTheme==='dark' ? 'Switch to light mode' : 'Switch to dark mode' }}" style="min-width:52px;min-height:52px;display:flex;align-items:center;justify-content:center;cursor:pointer;touch-action:manipulation;-webkit-tap-highlight-color:transparent;{{ $pendingComments>0?'':'margin-left:auto' }}">
   <svg class="adm-icon-sun" style="width:24px;height:24px;pointer-events:none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
   <svg class="adm-icon-moon" style="width:24px;height:24px;pointer-events:none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
  </a>
  <details class="relative adm-profile-details">
   <summary style="display:flex;align-items:center;gap:.55rem;cursor:pointer;color:var(--adm-ink);padding:.25rem;list-style:none;min-height:48px">
    <span style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;flex:none">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span>
    <span class="hidden sm:block" style="text-align:left;line-height:1.25">
     <span style="display:block;font-size:.9rem;font-weight:700">{{ auth()->user()->name }}</span>
     <span style="display:block;font-size:.75rem;color:var(--adm-mut)">{{ auth()->user()->email }}</span></span>
   </summary>
   <div id="profileMenu" class="dropdown-menu" style="position:absolute;right:0;top:calc(100% + .5rem);z-index:80;width:230px;padding:.5rem">
    <div style="padding:.5rem .75rem;border-bottom:1px solid var(--adm-line);margin-bottom:.35rem">
     <p style="font-weight:700;font-size:.9rem;margin:0">{{ auth()->user()->name }}</p>
     <p style="font-size:.78rem;color:var(--adm-mut);margin:.15rem 0 0">{{ auth()->user()->email }}</p></div>
    <a href="{{ route('admin.profile') }}" class="navlink">My Profile</a>
    <a href="{{ route('admin.profile') }}#settings" class="navlink">Account Settings</a>
    <a href="{{ route('admin.profile') }}#password" class="navlink">Change Password</a>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="navlink" style="color:#e11d48">Logout</button></form>
   </div>
  </details>
 </header>
 <main class="adm-main">
  @if(session('success'))<div style="margin-bottom:1rem;border-radius:.9rem;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;padding:.8rem 1rem;font-size:.92rem;font-weight:600">{{ session('success') }}</div>@endif
  @if(session('error'))<div style="margin-bottom:1rem;border-radius:.9rem;background:#fff1f2;border:1px solid #fecdd3;color:#9f1239;padding:.8rem 1rem;font-size:.92rem;font-weight:600">{{ session('error') }}</div>@endif
  @yield('content')
 </main>
</div>
<script>if(!window.__admSidebarBound){window.__admSidebarBound=true;window.addEventListener('click',function(e){var t=e.target.closest('[data-adm-toggle]');var c=e.target.closest('[data-adm-close]');if(!t&&!c)return;e.preventDefault();e.stopImmediatePropagation();if(t)document.body.classList.toggle('adm-sidebar-open');else document.body.classList.remove('adm-sidebar-open');},true);}</script>
<script>if(!window.__admThemeBound){window.__admThemeBound=true;var __admThemeLast=0;window.addEventListener('click',function(e){var b=e.target.closest('[data-adm-theme]');if(!b)return;e.preventDefault();e.stopImmediatePropagation();var now=Date.now();if(now-__admThemeLast<400)return;__admThemeLast=now;var next=document.documentElement.classList.contains('dark')?'light':'dark';var dark=next==='dark';document.documentElement.classList.toggle('dark',dark);document.body.classList.toggle('dark',dark);document.documentElement.setAttribute('data-theme',next);document.body.setAttribute('data-theme',next);document.documentElement.style.colorScheme=next;b.setAttribute('aria-pressed',dark?'true':'false');b.title=dark?'Switch to light mode':'Switch to dark mode';try{document.cookie='theme='+next+';path=/;max-age=31536000;SameSite=Lax'+(location.protocol==='https:'?';Secure':'');localStorage.setItem('theme',next);}catch(err){}try{fetch(document.body.getAttribute('data-theme-url'),{method:'POST',keepalive:true,headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.body.getAttribute('data-csrf-token')},body:JSON.stringify({theme:next})}).catch(function(){});}catch(err){}},true);}</script>
</body></html>
