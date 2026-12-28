<!DOCTYPE html>
<html lang="en" class="{{ auth()->user()?->theme === 'dark' ? 'dark' : '' }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Dashboard') · {{ \App\Models\Setting::get('app_name','Innopark IT') }}</title>
<link rel="icon" href="{{ \App\Models\Setting::get('favicon') ? asset('storage/'.\App\Models\Setting::get('favicon')) : asset('favicon.svg') }}">
<script>(function(){var t=localStorage.getItem('theme')||'{{ auth()->user()?->theme ?? 'light' }}';if(t==='dark')document.documentElement.classList.add('dark');})();</script>
@vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 min-h-screen transition-colors">
<div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden"></div>
<aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 lg:w-64 -translate-x-full lg:translate-x-0 transition-all duration-300 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 flex flex-col">
 <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-5 h-16 border-b border-slate-200 dark:border-slate-800 shrink-0">
  <img src="{{ \App\Models\Setting::get('logo') ? asset('storage/'.\App\Models\Setting::get('logo')) : asset('images/logo.svg') }}" alt="Logo" class="w-9 h-9 rounded-xl object-contain">
  <span class="nav-label font-bold text-lg truncate">{{ \App\Models\Setting::get('app_name','Innopark IT') }}</span>
 </a>
 <nav class="flex-1 overflow-y-auto p-3 space-y-1">
  @php $nav=[['admin.dashboard','Dashboard','M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10','dashboard.view'],
   ['admin.posts.index','Posts','M19 3H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2zM7 8h10M7 12h10M7 16h6','posts.view'],
   ['admin.categories.index','Categories','M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z','categories.view'],
   ['admin.ad-spaces.index','Ad Spaces','M3 5h18v14H3zM3 10h18','ads.view'],
   ['admin.messages.index','Messages','M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2zM22 6l-10 7L2 6','messages.view'],
   ['admin.portfolio.index','Portfolio','M4 4h16v16H4zM4 9h16M9 9v11','portfolio.view'],
   ['admin.testimonials.index','Testimonials','M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z','testimonials.view'],
   ['admin.newsletter.index','Newsletter','M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2zM22 6l-10 7L2 6','newsletter.view'],
   ['admin.users.index','Users','M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75','users.view'],
   ['admin.roles.index','Roles','M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z','roles.view'],
   ['admin.permissions.index','Permissions','M15 7a4 4 0 11-8 0 4 4 0 018 0zM11 11v10M8 18h6','permissions.view'],
   ['admin.activity.index','Activity Logs','M12 8v4l3 3M21 12a9 9 0 11-18 0 9 9 0 0118 0z','activity-logs.view'],
   ['admin.seo-tools.index','SEO Tools','M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z','seo.view'],
   ['admin.settings.index','Settings','M12 15a3 3 0 100-6 3 3 0 000 6zM19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 11-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 110-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 114 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 110 4h-.09a1.65 1.65 0 00-1.51 1z','settings.view']]; @endphp
  @foreach($nav as [$route,$label,$path,$perm])
   @can($perm)<a href="{{ route($route) }}" class="navlink {{ request()->routeIs(str_replace('.index','.*',$route))||request()->routeIs($route)?'active':'' }}">
    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
    <span class="nav-label">{{ $label }}</span></a>@endcan
  @endforeach
  <button data-submenu="accessMenu" class="navlink w-full text-left">
   <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
   <span class="nav-label">Access Control ▾</span></button>
  <div id="accessMenu" class="hidden pl-8 space-y-1">
   @can('roles.view')<a class="navlink" href="{{ route('admin.roles.index') }}"><span class="nav-label">All Roles</span></a>@endcan
   @can('permissions.view')<a class="navlink" href="{{ route('admin.permissions.index') }}"><span class="nav-label">All Permissions</span></a>@endcan
  </div>
 </nav>
 <div class="p-3 border-t border-slate-200 dark:border-slate-800 text-xs text-slate-600 dark:text-slate-400 nav-label">{{ auth()->user()->getRoleNames()->join(', ') }}</div>
</aside>
<div class="lg:pl-64 transition-all">
 <header class="sticky top-0 z-20 h-16 bg-white/90 dark:bg-slate-900/90 backdrop-blur border-b border-slate-200 dark:border-slate-800 flex items-center gap-3 px-4 sm:px-6">
  <button id="sidebarToggle" class="btn-ghost btn !px-2" aria-label="Toggle sidebar"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
  <nav class="text-sm text-slate-600 dark:text-slate-400 hidden sm:block"><a href="{{ route('admin.dashboard') }}" class="hover:text-sky-700 dark:text-sky-400">Home</a> <span class="mx-1">/</span> <span class="text-slate-800 dark:text-slate-100 font-medium">@yield('title','Dashboard')</span></nav>
  <form action="{{ route('admin.users.index') }}" method="GET" class="ml-auto hidden md:block w-64">
   <input name="search" value="{{ request('search') }}" placeholder="Search users…" class="input !py-1.5">
  </form>
  <button class="btn-ghost btn !px-2 ml-auto md:ml-0" aria-label="Notifications" title="Notifications">
   <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 10-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 01-3.46 0"/></svg></button>
  <button id="themeToggle" class="btn-ghost btn !px-2" aria-label="Toggle dark mode">
   <svg class="w-5 h-5 dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
   <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg></button>
  <div class="relative">
   <button data-dropdown="profileMenu" class="flex items-center gap-2">
    <span class="w-9 h-9 rounded-full bg-sky-600 text-white flex items-center justify-center font-bold">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span>
    <span class="hidden sm:block text-left leading-tight"><span class="block text-sm font-medium">{{ auth()->user()->name }}</span><span class="block text-xs text-slate-600 dark:text-slate-400">{{ auth()->user()->email }}</span></span>
   </button>
   <div id="profileMenu" class="dropdown-menu hidden absolute right-0 mt-2 w-56 card p-2 z-50">
    <div class="px-3 py-2 border-b border-slate-200 dark:border-slate-800"><p class="font-medium text-sm">{{ auth()->user()->name }}</p><p class="text-xs text-slate-600 dark:text-slate-400">{{ auth()->user()->email }}</p></div>
    <a href="{{ route('admin.profile') }}" class="navlink">My Profile</a>
    <a href="{{ route('admin.profile') }}#settings" class="navlink">Account Settings</a>
    <a href="{{ route('admin.profile') }}#password" class="navlink">Change Password</a>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="navlink w-full text-left text-rose-600">Logout</button></form>
   </div>
  </div>
 </header>
 <main class="p-4 sm:p-6 max-w-[1400px] mx-auto w-full overflow-x-hidden">
  @if(session('success'))<div class="toast mb-4 rounded-xl bg-emerald-50 dark:bg-emerald-950 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 px-4 py-3 text-sm">{{ session('success') }}</div>@endif
  @if(session('error'))<div class="toast mb-4 rounded-xl bg-rose-50 dark:bg-rose-950 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 px-4 py-3 text-sm">{{ session('error') }}</div>@endif
  @yield('content')
 </main>
</div>
</body></html>
