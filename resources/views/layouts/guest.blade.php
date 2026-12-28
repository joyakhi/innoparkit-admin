<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','Sign in') · Innopark IT</title><link rel="icon" href="{{ asset('favicon.svg') }}">
<script>(function(){if(localStorage.getItem('theme')==='dark')document.documentElement.classList.add('dark');})();</script>
@vite(['resources/css/app.css','resources/js/app.js'])@include('layouts.admin-css')
@include('layouts.theme-css')
</head>
<body class="min-h-screen text-slate-900 dark:text-slate-100 bg-gradient-to-br from-sky-50 via-slate-50 to-indigo-100 dark:from-slate-950 dark:via-slate-900 dark:to-indigo-950 flex items-center justify-center p-4">
<div class="w-full max-w-md">
 <div class="text-center mb-6"><img src="{{ asset('images/logo.svg') }}" class="w-16 h-16 mx-auto rounded-2xl" alt="Innopark IT">
 <h1 class="text-2xl font-bold mt-3 text-slate-900 dark:text-white">{{ \App\Models\Setting::get('app_name','Innopark IT') }}</h1>
 <p class="text-sm text-slate-600 dark:text-slate-300">Admin Panel</p></div>
 <div class="card p-6 sm:p-8">
  @if(session('status'))<div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">{{ session('status') }}</div>@endif
  @yield('content')
 </div>
</div></body></html>
