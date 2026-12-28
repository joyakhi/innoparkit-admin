@extends('layouts.app')
@section('title',$service->exists?'Edit Service':'Add Service')
@section('content')
<div class="adm-head"><div><h1>{{ $service->exists?'Edit Service':'Add Service' }}</h1>
<p>Card + detail page (/services/{{ $service->slug ?: 'your-slug' }}) — everything below is editable.</p></div>
<span style="display:flex;gap:.5rem;flex-wrap:wrap">
@if($service->exists && $service->slug)<a href="{{ $service->detailUrl() }}" target="_blank" class="btn btn-ghost">View detail page ↗</a>@endif
<a href="{{ route('admin.services.index') }}" class="btn btn-ghost">← All Services</a></span></div>
<form method="POST" enctype="multipart/form-data" class="card p-6 adm-form" style="max-width:820px"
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
 <div class="adm-row adm-row-2">
  <div><label class="label">Slug (detail page URL)</label>
   <input name="slug" value="{{ old('slug',$service->slug) }}" placeholder="auto from title" class="input">
   <p style="font-size:.8rem;color:var(--adm-mut);margin:.3rem 0 0">/services/<strong>{{ $service->slug ?: 'your-slug' }}</strong></p>
   @error('slug')<p class="adm-err">{{ $message }}</p>@enderror</div>
  <div><label class="label">Price / from</label>
   <input name="price_from" value="{{ old('price_from',$service->price_from) }}" placeholder="From $600" class="input"></div>
 </div>
 <div><label class="label">Short description (card)</label>
  <textarea name="description" rows="3" class="input">{{ old('description',$service->description) }}</textarea></div>
 <div><label class="label">Detail page content (HTML allowed)</label>
  <x-rich-editor name="content" :value="old('content',$service->content)" :rows="10" placeholder="Full service description…" />
  <p style="font-size:.8rem;color:var(--adm-mut);margin:.3rem 0 0">Shown on the detail page. Use &lt;h2&gt;, &lt;h3&gt;, &lt;p&gt;, &lt;ul&gt; etc.</p></div>
 <div><label class="label">Features (one per line)</label>
  <textarea name="features" rows="5" class="input" placeholder="Fast delivery&#10;SEO friendly">{{ old('features',implode("\n",$service->featureList())) }}</textarea></div>
 <div class="adm-row adm-row-2">
  <div><label class="label">Detail image</label>
   <input type="file" name="image" accept="image/*" class="input">
   @if($service->imageUrl())<img src="{{ $service->imageUrl() }}" alt="" style="max-width:220px;border-radius:.7rem;margin-top:.5rem;display:block">
   <label class="adm-check" style="margin-top:.4rem"><input type="checkbox" name="remove_image" value="1"> Remove image</label>@endif
   @error('image')<p class="adm-err">{{ $message }}</p>@enderror</div>
  <div>
   <label class="label">CTA button text</label>
   <input name="cta_text" value="{{ old('cta_text',$service->cta_text) }}" placeholder="Get a Free Quote" class="input">
   <label class="label" style="margin-top:.8rem">CTA button link</label>
   <input name="cta_link" value="{{ old('cta_link',$service->cta_link) }}" placeholder="/contact" class="input"></div>
 </div>
 <div class="adm-row adm-row-2">
  <div><label class="label">SEO title</label>
   <input name="seo_title" value="{{ old('seo_title',$service->seo_title) }}" class="input"></div>
  <div><label class="label">SEO description</label>
   <input name="seo_description" value="{{ old('seo_description',$service->seo_description) }}" maxlength="320" class="input"></div>
 </div>
 <div class="adm-row adm-row-2">
  <div><label class="label">Sort order</label>
   <input type="number" name="sort_order" value="{{ old('sort_order',$service->sort_order ?? 0) }}" min="0" class="input"></div>
  <div><label class="adm-check" style="margin-top:1.6rem"><span class="adm-switch"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$service->is_active))><i></i></span> Active (visible)</label></div>
 </div>
 <div><button class="btn btn-primary" style="padding:.8rem 1.8rem">{{ $service->exists?'Save Changes':'Create Service' }}</button></div>
</form>
@endsection
