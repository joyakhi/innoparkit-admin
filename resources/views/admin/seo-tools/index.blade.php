@extends('layouts.app')
@section('title','SEO Tools')
@section('content')
<h1 class="text-2xl font-extrabold mb-5">SEO Tools</h1>
<div class="space-y-6 max-w-4xl">

 {{-- 1. Settings --}}
 <div class="card p-6">
  <h2 class="font-bold text-lg mb-4">Settings</h2>
  <form method="POST" action="{{ route('admin.seo-tools.settings') }}" class="space-y-4">
   @csrf @method('PUT')
   <div><label class="label">Language</label>
    <select class="input"><option>English</option></select></div>
   <div><label class="label" for="seo_site_title">Site Title</label>
    <input id="seo_site_title" name="seo_site_title" value="{{ old('seo_site_title',$siteTitle) }}" class="input"></div>
   <div><label class="label" for="seo_home_title">Home Title</label>
    <input id="seo_home_title" name="seo_home_title" value="{{ old('seo_home_title',$homeTitle) }}" class="input"></div>
   <div><label class="label" for="seo_site_description">Site Description</label>
    <textarea id="seo_site_description" name="seo_site_description" rows="3" class="input">{{ old('seo_site_description',$siteDescription) }}</textarea></div>
   <div><label class="label" for="seo_keywords">Keywords</label>
    <textarea id="seo_keywords" name="seo_keywords" rows="2" class="input">{{ old('seo_keywords',$keywords) }}</textarea></div>
   <div><label class="label" for="seo_og_image">OG Image URL</label>
    <input id="seo_og_image" name="seo_og_image" value="{{ old('seo_og_image',$ogImage) }}" class="input" placeholder="https://…/og-image.jpg"></div>
   <div><label class="label" for="seo_gsc_verification">Google Search Console Verification</label>
    <input id="seo_gsc_verification" name="seo_gsc_verification" value="{{ old('seo_gsc_verification',$gscVerification) }}" class="input"></div>
   <button class="btn btn-primary !px-6 !py-3">Save Changes</button>
  </form>
 </div>

 {{-- 2. Google Indexing API --}}
 <div class="card p-6">
  <h2 class="font-bold text-lg mb-2">Google Indexing API</h2>
  <p class="text-sm text-amber-700 dark:text-amber-300 mb-4">⚠ Read the documentation before enabling. Default is Disable — only enable if you fully understand the Google Indexing API policy.</p>
  <form method="POST" action="{{ route('admin.seo-tools.indexing') }}" class="space-y-4">
   @csrf @method('PUT')
   <div><span class="label">Status</span>
    <label class="flex items-center gap-2 text-sm mr-4"><input type="radio" name="seo_indexing_api_status" value="1" @checked($indexingStatus==='1')> Enable</label>
    <label class="flex items-center gap-2 text-sm"><input type="radio" name="seo_indexing_api_status" value="0" @checked($indexingStatus!=='1')> Disable</label>
   </div>
   <div class="flex flex-wrap gap-2">
    <button class="btn btn-primary !px-6 !py-3">Save Changes</button>
   </div>
  </form>
  <form method="POST" action="{{ route('admin.seo-tools.indexing-test') }}" class="mt-2">
   @csrf <button class="btn btn-ghost !px-6 !py-3">Test API</button>
  </form>
 </div>

 {{-- 3. Google Analytics --}}
 <div class="card p-6">
  <h2 class="font-bold text-lg mb-4">Google Analytics</h2>
  <form method="POST" action="{{ route('admin.seo-tools.analytics') }}" class="space-y-4">
   @csrf @method('PUT')
   <div><label class="label" for="seo_ga_code">GA Code</label>
    <textarea id="seo_ga_code" name="seo_ga_code" rows="5" class="input font-mono text-xs" placeholder="Paste Google Analytics code here">{{ old('seo_ga_code',$gaCode) }}</textarea></div>
   <button class="btn btn-primary !px-6 !py-3">Save Changes</button>
  </form>
 </div>

 {{-- 4. Sitemap settings --}}
 <div class="card p-6">
  <h2 class="font-bold text-lg mb-4">Sitemap</h2>
  <form method="POST" action="{{ route('admin.seo-tools.sitemap-settings') }}" class="space-y-4">
   @csrf @method('PUT')
   @foreach([['sitemap_frequency','Frequency',$frequency],['sitemap_lastmod','Last Modification',$lastmod],['sitemap_priority','Priority',$priority]] as [$name,$label,$val])
   <div><span class="label">{{ $label }}</span>
    <label class="flex items-center gap-2 text-sm mr-4"><input type="radio" name="{{ $name }}" value="auto" @checked($val==='auto')> Automatically Calculated</label>
    <label class="flex items-center gap-2 text-sm"><input type="radio" name="{{ $name }}" value="none" @checked($val==='none')> None</label>
   </div>
   @endforeach
   <button class="btn btn-primary !px-6 !py-3">Save Changes</button>
  </form>
 </div>

 {{-- 5. Generated Sitemaps --}}
 <div class="card p-6">
  <h2 class="font-bold text-lg mb-2">Generated Sitemaps</h2>
  <p class="text-sm text-amber-700 dark:text-amber-300 mb-4">⚠ A sitemap file can contain up to 49,000 links. If you have more, split into multiple sitemap files.</p>
  <p class="text-sm mb-4"><a href="{{ url('/sitemap.xml') }}" target="_blank" class="text-sky-700 dark:text-sky-400 font-medium underline">{{ url('/sitemap.xml') }}</a>
   <span class="text-slate-500">({{ $sitemapExists ? 'generated file exists' : 'not generated yet — served dynamically' }})</span></p>
  <div class="flex flex-wrap gap-2">
   <form method="POST" action="{{ route('admin.seo-tools.sitemap-refresh') }}">@csrf<button class="btn btn-primary">Refresh</button></form>
   <a href="{{ route('admin.seo-tools.sitemap-download') }}" class="btn btn-ghost">Download</a>
   <form method="POST" action="{{ route('admin.seo-tools.sitemap-delete') }}" onsubmit="return confirm('Delete sitemap.xml?')">@csrf @method('DELETE')<button class="btn btn-danger">Delete</button></form>
  </div>
  <div class="rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 p-4 mt-5">
   <h3 class="font-semibold text-sm mb-1">Cron Job</h3>
   <p class="text-sm text-slate-600 dark:text-slate-400">Set a cron job to visit this URL to regenerate the sitemap automatically:</p>
   <code class="block mt-2 text-xs break-all bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg px-3 py-2">{{ $cronUrl }}</code>
  </div>
 </div>
</div>
@endsection
