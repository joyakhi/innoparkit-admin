@extends('layouts.app')
@section('title','Ad Spaces')
@section('content')
<h1 class="text-2xl font-extrabold mb-5">Ad Spaces</h1>
<div class="card p-6 space-y-5 max-w-4xl">
 <div class="grid sm:grid-cols-2 gap-4">
  <div><label class="label" for="language">Settings Language</label>
   <select id="language" class="input"><option>English</option></select></div>
  <div><label class="label" for="spaceSelect">Select Ad Space</label>
   <select id="spaceSelect" class="input" onchange="location.href='{{ route('admin.ad-spaces.index') }}?space='+this.value">
    @foreach($spaces as $s)<option value="{{ $s->key }}" @selected($selected && $s->id===$selected->id)>{{ $s->name }}</option>@endforeach
   </select></div>
 </div>
 @if($selected)
 <form method="POST" novalidate enctype="multipart/form-data" action="{{ route('admin.ad-spaces.update',$selected) }}" class="space-y-6">
  @csrf @method('PUT')
  @foreach([['desktop','Desktop Banner (displayed on screens larger than 992px)'],['mobile','Mobile Banner (displayed on screens smaller than 992px)']] as [$device,$heading])
  <fieldset class="border border-slate-200 dark:border-slate-800 rounded-2xl p-5 space-y-4">
   <legend class="font-bold px-2">{{ $heading }}</legend>
   <div>
    <label class="label">Ad Size</label>
    <div class="flex items-center gap-2 max-w-xs">
     <input type="number" name="{{ $device }}_width" value="{{ old($device.'_width',$selected->{$device.'_width'}) }}" class="input" placeholder="Width">
     <span class="text-slate-400">×</span>
     <input type="number" name="{{ $device }}_height" value="{{ old($device.'_height',$selected->{$device.'_height'}) }}" class="input" placeholder="Height">
    </div>
   </div>
   <div><label class="label" for="{{ $device }}_code">Ad Code</label>
    <textarea id="{{ $device }}_code" name="{{ $device }}_code" rows="5" class="input font-mono text-xs" placeholder="Paste ad script / HTML code here">{{ old($device.'_code',$selected->{$device.'_code'}) }}</textarea></div>
   <div class="rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 p-4 space-y-3">
    <p class="font-semibold text-sm">Create Ad Code <span class="font-normal text-slate-500">(optional — only if you don't have an ad code above; Ad URL + image)</span></p>
    <div><label class="label" for="{{ $device }}_url">Ad URL</label>
     <input id="{{ $device }}_url" type="text" inputmode="url" name="{{ $device }}_url" value="{{ old($device.'_url',$selected->{$device.'_url'}) }}" class="input" placeholder="https://example.com"></div>
    <div><label class="label" for="{{ $device }}_image">Select Image</label>
     @if($selected->{$device.'_image'})<img src="{{ str_starts_with($selected->{$device.'_image'},'images/') ? asset($selected->{$device.'_image'}) : asset('storage/'.$selected->{$device.'_image'}) }}" alt="" class="max-h-24 rounded-lg mb-2">@endif
     <input id="{{ $device }}_image" type="file" name="{{ $device }}_image" accept="image/*" class="input"></div>
   </div>
  </fieldset>
  @endforeach
  <button class="btn btn-primary !px-6 !py-3">Save Changes</button>
 </form>
 @endif
</div>
<div class="card p-6 mt-6 max-w-4xl">
 <h2 class="font-bold text-lg">AdSense Activation Code</h2>
 <p class="text-sm text-slate-600 dark:text-slate-400 mt-1 mb-4">These codes will be added to the footer of the site.</p>
 <form method="POST" action="{{ route('admin.ad-spaces.adsense') }}" class="space-y-4">
  @csrf @method('PUT')
  <textarea name="adsense_activation_code" rows="5" class="input font-mono text-xs" placeholder="Paste AdSense activation code here">{{ old('adsense_activation_code',$adsenseCode) }}</textarea>
  <button class="btn btn-primary !px-6 !py-3">Save Changes</button>
 </form>
</div>
@endsection
