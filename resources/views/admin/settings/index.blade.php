@extends('layouts.app')@section('title','Settings')@section('content')
<h1 class="text-2xl font-bold mb-5">Settings</h1>
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="card p-6 max-w-2xl space-y-4">@csrf @method('PUT')
 <div><label class="label">Application name</label><input name="app_name" value="{{ old('app_name',$settings['app_name']??'') }}" required class="input">@error('app_name')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
 <div><label class="label">Description</label><textarea name="app_description" rows="3" class="input">{{ old('app_description',$settings['app_description']??'') }}</textarea></div>
 <div class="grid sm:grid-cols-2 gap-4">
  <div><label class="label">Contact email</label><input type="email" name="contact_email" value="{{ old('contact_email',$settings['contact_email']??'') }}" class="input"></div>
  <div><label class="label">Website URL</label><input type="url" name="website_url" value="{{ old('website_url',$settings['website_url']??'') }}" class="input"></div></div>
 <div class="grid sm:grid-cols-2 gap-4">
  <div><label class="label">Logo</label>
   <img src="{{ !empty($settings['logo'])?asset('storage/'.$settings['logo']):asset('images/logo.svg') }}" class="w-16 h-16 rounded-2xl object-contain border border-slate-200 dark:border-slate-700 mb-2" alt="Current logo">
   <input type="file" name="logo" accept="image/*" class="input">@error('logo')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
  <div><label class="label">Favicon</label>
   <img src="{{ !empty($settings['favicon'])?asset('storage/'.$settings['favicon']):asset('favicon.svg') }}" class="w-16 h-16 rounded-2xl object-contain border border-slate-200 dark:border-slate-700 mb-2" alt="Current favicon">
   <input type="file" name="favicon" accept="image/*,.ico" class="input">@error('favicon')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div></div>
 <button class="btn btn-primary">Save settings</button>
</form>@endsection
