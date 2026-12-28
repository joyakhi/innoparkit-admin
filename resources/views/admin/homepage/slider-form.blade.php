@extends('layouts.app')
@section('title',$slide->exists?'Edit Slide':'Add Slide')
@section('content')
<div class="adm-head"><div><h1>{{ $slide->exists?'Edit Slide':'Add Slide' }}</h1>
<p>Wrap words in {curly braces} in the headline to show them in gradient colour, e.g. Transforming your {digital dreams} into reality.</p></div>
<a href="{{ route('admin.sliders.index') }}" class="btn btn-ghost">← All Slides</a></div>
<form method="POST" enctype="multipart/form-data" class="card p-6 adm-form" style="max-width:820px"
 action="{{ $slide->exists?route('admin.sliders.update',$slide):route('admin.sliders.store') }}">
 @csrf @if($slide->exists)@method('PUT')@endif
 <div class="adm-row adm-row-2">
  <div><label class="label">Badge label</label>
   <input name="badge" value="{{ old('badge',$slide->badge) }}" class="input" placeholder="Web & App Development"></div>
  <div><label class="label">Theme / gradient</label>
   <select name="theme" class="input">
    @foreach(\App\Models\Slider::$themes as $key=>[$label,$grad])
    <option value="{{ $key }}" @selected(old('theme',$slide->theme)===$key)>{{ $label }}</option>@endforeach
   </select></div>
 </div>
 <div><label class="label">Headline *</label>
  <input name="headline" value="{{ old('headline',$slide->headline) }}" required class="input">
  @error('headline')<p class="adm-err">{{ $message }}</p>@enderror</div>
 <div><label class="label">Description</label>
  <textarea name="description" rows="3" class="input">{{ old('description',$slide->description) }}</textarea></div>
 <div class="adm-row adm-row-2">
  <div><label class="label">Button 1 text</label>
   <input name="cta1_text" value="{{ old('cta1_text',$slide->cta1_text) }}" class="input"></div>
  <div><label class="label">Button 1 link</label>
   <input name="cta1_link" value="{{ old('cta1_link',$slide->cta1_link) }}" class="input" placeholder="/contact"></div>
  <div><label class="label">Button 2 text</label>
   <input name="cta2_text" value="{{ old('cta2_text',$slide->cta2_text) }}" class="input"></div>
  <div><label class="label">Button 2 link</label>
   <input name="cta2_link" value="{{ old('cta2_link',$slide->cta2_link) }}" class="input" placeholder="/services"></div>
 </div>
 <div class="adm-row adm-row-2">
  <div><label class="label">Background image (optional)</label>
   <input type="file" name="image" accept="image/*" class="input">
   @if($slide->imageUrl())<img src="{{ $slide->imageUrl() }}" alt="" style="margin-top:.6rem;width:220px;height:110px;object-fit:cover;border-radius:.8rem">
   <label class="adm-check"><input type="checkbox" name="remove_image" value="1"> Remove current image</label>@endif
  </div>
  <div><label class="label">Sort order</label>
   <input type="number" name="sort_order" value="{{ old('sort_order',$slide->sort_order ?? 0) }}" min="0" class="input">
   <label class="adm-check" style="margin-top:.7rem"><span class="adm-switch"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$slide->is_active))><i></i></span> Active (visible on homepage)</label>
  </div>
 </div>
 <div><button class="btn btn-primary" style="padding:.8rem 1.8rem">{{ $slide->exists?'Save Changes':'Create Slide' }}</button></div>
</form>
@endsection
