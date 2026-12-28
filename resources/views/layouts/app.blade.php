<!DOCTYPE html>
<html lang="en" class="{{ auth()->user()?->theme === 'dark' ? 'dark' : '' }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Dashboard') · {{ \App\Models\Setting::get('app_name','Innopark IT') }}</title>
<link rel="icon" href="{{ \App\Models\Setting::get('favicon') ? asset('storage/'.\App\Models\Setting::get('favicon')) : asset('favicon.svg') }}">
<script>
(function(){try{var t=localStorage.getItem('theme')||(document.cookie.match(/(?:^|; )theme=(dark|light)/)||[])[1]||'{{ auth()->user()?->theme ?? 'light' }}';
if(t==='dark')document.documentElement.classList.add('dark');}catch(e){}})();
window.admApplyTheme=function(dark){
 document.documentElement.classList.toggle('dark',dark);
 if(document.body)document.body.classList.toggle('dark',dark);
 document.documentElement.setAttribute('data-theme',dark?'dark':'light');
 document.documentElement.style.colorScheme=dark?'dark':'light';
 if(document.body)void document.body.offsetHeight; /* force reflow: repaint now, not after reload */
};
/* Mobile in-app browsers can double-fire a tap (touch + synthetic click):
   a toggle firing twice in <300ms cancels itself out and looks broken.
   Debounce every chrome toggle so one press = one toggle. */
window.__admLastTap={};
window.admDebounce=function(key){
 var now=Date.now();
 if(now-(window.__admLastTap[key]||0)<300)return true;
 window.__admLastTap[key]=now;return false;
};
window.admToggleTheme=function(ev){
 if(ev){ev.preventDefault();ev.stopPropagation();}
 if(window.admDebounce('theme'))return;
 var dark=!document.documentElement.classList.contains('dark');
 window.admApplyTheme(dark);
 try{localStorage.setItem('theme',dark?'dark':'light');}catch(e){}
 try{document.cookie='theme='+(dark?'dark':'light')+';path=/;max-age=31536000;SameSite=Lax';}catch(e){}
 var b=document.getElementById('themeToggle');
 if(b){b.setAttribute('aria-pressed',dark?'true':'false');
  var moon=b.querySelector('.adm-icon-moon'),sun=b.querySelector('.adm-icon-sun');
  if(moon)moon.style.display=dark?'none':'block';
  if(sun)sun.style.display=dark?'block':'none';}
 try{fetch('{{ route('admin.theme') }}',{method:'POST',
  headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Content-Type':'application/json','Accept':'application/json'},
  body:JSON.stringify({theme:dark?'dark':'light'})}).catch(function(){});}catch(e){}
};
window.admToggleMenu=function(id,btn){
 if(window.admDebounce('menu-'+id))return;
 var m=document.getElementById(id);if(!m)return;
 var open=m.classList.toggle('open');
 if(btn)btn.setAttribute('aria-expanded',open?'true':'false');
};
window.admToggleSidebar=function(ev){
 if(ev){ev.preventDefault();ev.stopPropagation();}
 if(window.admDebounce('sidebar'))return;
 var sb=document.getElementById('sidebar'),ov=document.getElementById('sidebarOverlay');
 if(!sb)return;
 /* Always toggle the open classes (mobile off-canvas). Do NOT branch on
    innerWidth alone: phone in-app browsers / desktop-site mode can report
    a large width, which used to make the press do nothing visible. */
 var open=!document.body.classList.contains('adm-sidebar-open');
 document.body.classList.toggle('adm-sidebar-open',open);
 sb.classList.toggle('open',open);
 if(ov)ov.classList.toggle('show',open);
 if(window.matchMedia&&window.matchMedia('(min-width:1024px)').matches)
  document.body.classList.toggle('adm-collapsed',!open);
 var btn=document.getElementById('sidebarToggle');
 if(btn)btn.setAttribute('aria-expanded',open?'true':'false');
};
window.admCloseSidebar=function(){
 var sb=document.getElementById('sidebar'),ov=document.getElementById('sidebarOverlay');
 document.body.classList.remove('adm-sidebar-open');
 if(sb)sb.classList.remove('open');if(ov)ov.classList.remove('show');
 var btn=document.getElementById('sidebarToggle');
 if(btn)btn.setAttribute('aria-expanded','false');
};
window.admToggleGroup=function(btn){
 var box=btn.nextElementSibling;if(!box)return;
 var open=!box.classList.contains('collapsed');
 box.classList.toggle('collapsed',open);
 btn.classList.toggle('collapsed',open);
 btn.setAttribute('aria-expanded',open?'false':'true');
};
document.addEventListener('click',function(e){
 if(!e.target.closest||!e.target.closest('[data-dropdown]'))
  document.querySelectorAll('.dropdown-menu.open').forEach(function(m){m.classList.remove('open');});
});
document.addEventListener('keydown',function(e){
 if(e.key==='Escape'){document.querySelectorAll('.dropdown-menu.open').forEach(function(m){m.classList.remove('open');});admCloseSidebar();}
});
document.addEventListener('DOMContentLoaded',function(){
 var dark=document.documentElement.classList.contains('dark');
 window.admApplyTheme(dark);
 var b=document.getElementById('themeToggle');
 if(b){b.setAttribute('aria-pressed',dark?'true':'false');
  var moon=b.querySelector('.adm-icon-moon'),sun=b.querySelector('.adm-icon-sun');
  if(moon)moon.style.display=dark?'none':'block';
  if(sun)sun.style.display=dark?'block':'none';}
 var ov=document.getElementById('sidebarOverlay');
 if(ov)ov.addEventListener('click',admCloseSidebar);
});
</script>
@vite(['resources/css/app.css','resources/js/app.js'])
@include('layouts.admin-css')
</head>
<body class="{{ auth()->user()?->theme === 'dark' ? 'dark' : '' }}">
<div id="sidebarOverlay" onclick="admCloseSidebar()"></div>
<aside id="sidebar">
 <a href="{{ route('admin.dashboard') }}" style="display:flex;align-items:center;gap:.7rem;padding:0 1.25rem;min-height:64px;border-bottom:1px solid var(--adm-line);text-decoration:none;color:var(--adm-ink);flex:none">
  <img src="{{ \App\Models\Setting::get('logo') ? asset('storage/'.\App\Models\Setting::get('logo')) : asset('images/logo.svg') }}" alt="Logo" style="width:36px;height:36px;border-radius:.7rem;object-fit:contain;flex:none">
  <span style="font-weight:800;font-size:1.1rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ \App\Models\Setting::get('app_name','Innopark IT') }}</span>
 </a>
 <button type="button" id="sidebarClose" onclick="admCloseSidebar()" aria-label="Close sidebar" class="adm-sidebar-close">✕</button>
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
     ['admin.posts.index','Posts','M19 3H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2zM7 8h10M7 12h10M7 16h6','posts.view'],
     ['admin.posts.bulk','Bulk Post Upload','M12 3v12m0 0l-4-4m4 4l4-4M4 21h16','posts.create'],
     ['admin.posts.deleted','Deleted Posts','M3 6h18M8 6V4h8v2m1 0v14a2 2 0 01-2 2H9a2 2 0 01-2-2V6','posts.delete'],
     ['admin.categories.index','Categories','M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z','categories.view'],
     ['admin.gallery.index','Gallery','M4 4h16v16H4zM4 15l5-5 4 4 3-3 4 4M9 8a1.5 1.5 0 100-3 1.5 1.5 0 000 3z','gallery.view'],
     ['admin.homepage.index','Homepage Sections','M3 5h18v4H3zM3 12h18v3H3zM3 18h18v1H3z','homepage.view'],
     ['admin.sliders.index','Hero Slider','M4 5h16a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1zM9 9l-3 3 3 3M15 9l3 3-3 3','homepage.view'],
     ['admin.services.index','Services','M12 2l2.4 4.9L20 8l-4 3.9.9 5.6L12 14.9 7.1 17.5 8 11.9 4 8l5.6-1.1z','homepage.view'],
     ['admin.faqs.index','FAQ','M8.2 9a3 3 0 115.9 1c-.6 1.2-2.1 1.6-2.1 3M12 17h.01M12 22a10 10 0 100-20 10 10 0 000 20z','homepage.view'],
     ['admin.portfolio.index','Portfolio','M4 4h16v16H4zM4 9h16M9 9v11','portfolio.view'],
     ['admin.pages.index','Pages','M6 2h9l5 5v15H6zM14 2v6h6','homepage.view'],
     ['admin.navigation.index','Navigation','M4 6h16M4 12h16M4 18h10','homepage.view'],
     ['admin.widgets.index','Widgets','M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z','homepage.view'],
     ['admin.polls.index','Polls','M5 20V10M12 20V4M19 20v-7','homepage.view'],
     ['admin.testimonials.index','Testimonials','M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z','testimonials.view'],
    ],
    'Engagement' => [
     ['admin.comments.index','Comments','M21 11.5a8.4 8.4 0 01-8.5 8.4 8.6 8.6 0 01-3.8-.9L3 20l1.1-5.4a8.4 8.4 0 1116.9-3.1z','comments.view'],
     ['admin.messages.index','Messages','M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2zM22 6l-10 7L2 6','messages.view'],
     ['admin.writer-applications.index','Writer Applications','M12 20h9M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4z','writers.view'],
     ['admin.rewards.index','Reward System','M12 2l2.4 4.9L20 8l-4 3.9.9 5.6L12 14.9 7.1 17.5 8 11.9 4 8l5.6-1.1z','writer.view'],
     ['admin.newsletter.index','Newsletter','M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2zM22 6l-10 7L2 6','newsletter.view'],
    ],
    'Monetization' => [
     ['admin.ad-spaces.index','Ad Spaces','M3 5h18v14H3zM3 10h18M12 10v9','ads.view'],
    ],
    'System' => [
     ['admin.users.index','Users','M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75','users.view'],
     ['admin.roles.index','Roles','M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z','roles.view'],
     ['admin.permissions.index','Permissions','M15 7a4 4 0 11-8 0 4 4 0 018 0zM11 11v10M8 18h6','permissions.view'],
     ['admin.rss.index','RSS Feeds','M5 19a1 1 0 100-2 1 1 0 000 2zM4 11a9 9 0 019 9M4 4a16 16 0 0116 16','settings.view'],
     ['admin.google-news.index','Google News','M4 5h16v14H4zM8 9h8M8 13h5','seo.view'],
     ['admin.cache.index','Cache System','M21 12a9 9 0 11-3-6.7M21 3v6h-6','settings.view'],
     ['admin.storage.index','Storage & Backup','M12 3v12m0 0l4-4m-4 4l-4-4M4 21h16','settings.view'],
     ['admin.seo-tools.index','SEO Tools','M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z','seo.view'],
     ['admin.activity.index','Activity Logs','M12 8v4l3 3M21 12a9 9 0 11-18 0 9 9 0 0118 0z','activity-logs.view'],
     ['admin.settings.index','Settings','M12 15a3 3 0 100-6 3 3 0 000 6zM19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 11-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 110-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 114 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 110 4h-.09a1.65 1.65 0 00-1.51 1z','settings.view'],
    ],
   ];
  @endphp
  @foreach($groups as $group=>$items)
   @php $visible = collect($items)->filter(fn($i)=>auth()->user()->can($i[3])); @endphp
   @if($visible->isNotEmpty())
   <button type="button" class="adm-group adm-group-btn" onclick="admToggleGroup(this)" aria-expanded="true">{{ $group }}<span class="adm-group-chev" aria-hidden="true">▾</span></button><div class="adm-group-items">
   @foreach($visible as [$route,$label,$path,$perm])
   <a href="{{ route($route) }}" class="navlink {{ request()->routeIs(str_replace('.index','.*',$route))||request()->routeIs($route)?'active':'' }}">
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
  <button type="button" class="adm-group adm-group-btn" onclick="admToggleGroup(this)" aria-expanded="true">Website<span class="adm-group-chev" aria-hidden="true">▾</span></button><div class="adm-group-items">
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
  <button type="button" id="sidebarToggle" onclick="admToggleSidebar(event)" aria-expanded="false" aria-controls="sidebar" class="btn btn-ghost adm-chrome-btn" aria-label="Toggle sidebar">
   <svg style="width:20px;height:20px" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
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
  <button type="button" id="themeToggle" onclick="admToggleTheme(event)" aria-pressed="false" class="btn btn-ghost adm-chrome-btn" aria-label="Toggle dark mode" style="{{ $pendingComments>0?'':'margin-left:auto' }}">
   <svg class="adm-icon-moon" style="width:20px;height:20px" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg><svg class="adm-icon-sun" style="width:20px;height:20px;display:none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg></button>
  <div class="relative">
   <button type="button" data-dropdown="profileMenu" aria-haspopup="true" aria-expanded="false" onclick="admToggleMenu('profileMenu',this)" style="display:flex;align-items:center;gap:.55rem;background:none;border:none;cursor:pointer;color:var(--adm-ink);padding:.25rem">
    <span style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;flex:none">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span>
    <span class="hidden sm:block" style="text-align:left;line-height:1.25">
     <span style="display:block;font-size:.9rem;font-weight:700">{{ auth()->user()->name }}</span>
     <span style="display:block;font-size:.75rem;color:var(--adm-mut)">{{ auth()->user()->email }}</span></span>
   </button>
   <div id="profileMenu" class="dropdown-menu" style="position:absolute;right:0;top:calc(100% + .5rem);z-index:80;width:230px;padding:.5rem">
    <div style="padding:.5rem .75rem;border-bottom:1px solid var(--adm-line);margin-bottom:.35rem">
     <p style="font-weight:700;font-size:.9rem;margin:0">{{ auth()->user()->name }}</p>
     <p style="font-size:.78rem;color:var(--adm-mut);margin:.15rem 0 0">{{ auth()->user()->email }}</p></div>
    <a href="{{ route('admin.profile') }}" class="navlink">My Profile</a>
    <a href="{{ route('admin.profile') }}#settings" class="navlink">Account Settings</a>
    <a href="{{ route('admin.profile') }}#password" class="navlink">Change Password</a>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="navlink" style="color:#e11d48">Logout</button></form>
   </div>
  </div>
 </header>
 <main class="adm-main">
  @if(session('success'))<div style="margin-bottom:1rem;border-radius:.9rem;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;padding:.8rem 1rem;font-size:.92rem;font-weight:600">{{ session('success') }}</div>@endif
  @if(session('error'))<div style="margin-bottom:1rem;border-radius:.9rem;background:#fff1f2;border:1px solid #fecdd3;color:#9f1239;padding:.8rem 1rem;font-size:.92rem;font-weight:600">{{ session('error') }}</div>@endif
  @yield('content')
 </main>
</div>
</body></html>
