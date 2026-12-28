@extends('layouts.app')
@section('title',$service->exists?'Edit Service':'Add Service')
@section('content')
<div class="adm-head"><div><h1>{{ $service->exists?'Edit Service':'Add Service' }}</h1></div>
<a href="{{ route('admin.services.index') }}" class="btn btn-ghost">← All Services</a></div>
<form method="POST" class="card p-6 adm-form" style="max-width:720px"
 action="{{ $service->exists?route('admin.services.update',$service):route('admin.services.store') }}">
 @csrf @if($service->exists)@method('PUT')@endif
 <div class="adm-row adm-row-2">
  <div><label class="label">Title *</label>
   <input name="title" value="{{ old('title',$service->title) }}" required class="input">
   @error('title')<p class="adm-err">{{ $message }}</p>@enderror</div>
  <div><label class="label">Icon</label>
   <select name="icon" class="input">
    @foreach(\App\Models\Service::$icons as $key=>[$label,$path])
    <option value="{{ $key }}" @selected(old('icon',$service->icon)===$key)>{{ $label }}</option>@endforeach
   </select></div>
 </div>
 <div><label class="label">Description</label>
  <textarea name="description" rows="3" class="input">{{ old('description',$service->description) }}</textarea></div>
 <div class="adm-row adm-row-2">
  <div><label class="label">Sort order</label>
   <input type="number" name="sort_order" value="{{ old('sort_order',$service->sort_order ?? 0) }}" min="0" class="input"></div>
  <div><label class="adm-check" style="margin-top:1.6rem"><span class="adm-switch"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$service->is_active))><i></i></span> Active (visible)</label></div>
 </div>
 <div><button class="btn btn-primary" style="padding:.8rem 1.8rem">{{ $service->exists?'Save Changes':'Create Service' }}</button></div>
</form>
@endsection
