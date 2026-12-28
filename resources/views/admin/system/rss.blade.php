@extends('layouts.app')
@section('title','RSS Feeds')
@section('content')
<div class="adm-head"><div><h1>RSS Feeds</h1>
<p>Feed URL: <a href="{{ route('rss') }}" target="_blank">{{ route('rss') }}</a></p></div></div>
<form method="POST" action="{{ route('admin.rss.update') }}">@csrf @method('PUT')
<div class="card"><div class="card-body adm-form">
 <label class="adm-check"><input type="checkbox" name="rss_enabled" value="1" @checked(($settings['rss_enabled'] ?? '1')==='1')> RSS feed enabled</label>
 <div><label class="adm-label">Feed Title</label>
 <input name="rss_title" value="{{ $settings['rss_title'] ?? '' }}" class="adm-input" placeholder="InnoPark IT"></div>
 <div><label class="adm-label">Feed Description</label>
 <input name="rss_description" value="{{ $settings['rss_description'] ?? '' }}" class="adm-input"></div>
 <div><label class="adm-label">Number of posts</label>
 <input name="rss_count" type="number" min="1" max="100" value="{{ $settings['rss_count'] ?? 20 }}" class="adm-input"></div>
 <label class="adm-check"><input type="checkbox" name="rss_full_text" value="1" @checked(($settings['rss_full_text'] ?? '0')==='1')> Full text in feed (off = summary only)</label>
 <div><button class="btn btn-primary">Save RSS Settings</button></div>
</div></div></form>
@endsection
