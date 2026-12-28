@extends('layouts.app')
@section('title','Google News')
@section('content')
<div class="adm-head"><div><h1>Google News</h1>
<p>News sitemap (last 48 hours, {{ $count }} posts now):
<a href="{{ route('news-sitemap') }}" target="_blank">{{ route('news-sitemap') }}</a></p></div></div>
<form method="POST" action="{{ route('admin.google-news.update') }}">@csrf @method('PUT')
<div class="card"><div class="card-body adm-form">
 <label class="adm-check"><input type="checkbox" name="gnews_enabled" value="1" @checked(($settings['gnews_enabled'] ?? '1')==='1')> News sitemap enabled</label>
 <div><label class="adm-label">Publication Name</label>
 <input name="gnews_publication" value="{{ $settings['gnews_publication'] ?? '' }}" class="adm-input" placeholder="InnoPark IT"></div>
 <div><label class="adm-label">Language code</label>
 <input name="gnews_language" value="{{ $settings['gnews_language'] ?? 'en' }}" class="adm-input" style="max-width:8rem"></div>
 <p class="adm-hint">Submit the news sitemap URL in Google Search Console → Sitemaps. It updates automatically with new posts.</p>
 <div><button class="btn btn-primary">Save Google News Settings</button></div>
</div></div></form>
@endsection
