@extends('layouts.app')@section('title','Preferences')@section('content')
<h1 class="text-2xl font-extrabold mb-4">Preferences</h1>
<form method="POST" action="{{ route('admin.preferences.update') }}" class="card p-5" style="max-width:640px">@csrf @method('PUT')
@foreach(['pref_comments_auto_approve'=>'Auto-approve comments','pref_reactions_enabled'=>'Enable post reactions','pref_writer_applications_open'=>'Writer applications open','pref_newsletter_enabled'=>'Newsletter signup enabled','pref_registration_open'=>'Registration open','pref_show_pageviews'=>'Show pageviews on posts','pref_breaking_ticker'=>'Show breaking news ticker'] as $k=>$label)
<label style="display:flex;gap:.6rem;align-items:center;padding:.55rem 0"><input type="checkbox" name="{{ $k }}" value="1" @checked(($settings[$k]??'1')==='1')> {{ $label }}</label>
@endforeach<button class="btn btn-primary" style="margin-top:1rem">Save Preferences</button></form>@endsection
