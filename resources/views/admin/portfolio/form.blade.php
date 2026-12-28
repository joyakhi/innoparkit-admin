@extends('layouts.app')@section('title',$item->exists?'Edit Portfolio Item':'Add Portfolio Item')@section('content')
<h1 class="text-2xl font-extrabold mb-5">{{ $item->exists?'Edit':'Add' }} Portfolio Item</h1>
<form method="POST" enctype="multipart/form-data" action="{{ $item->exists?route('admin.portfolio.update',$item):route('admin.portfolio.store') }}" class="card p-6 max-w-xl space-y-4">
@csrf @if($item->exists)@method('PUT')@endif
<div><label class="label">Title *</label><input name="title" value="{{ old('title',$item->title) }}" required class="input"></div>
<div><label class="label">Category *</label><select name="category" class="input">
 @foreach(['Graphics','Video','Web','App'] as $c)<option @selected(old('category',$item->category)===$c)>{{ $c }}</option>@endforeach</select></div>
<div><label class="label">Description</label><x-rich-editor name="description" :value="old('description',$item->description)" :rows="5" placeholder="Portfolio description…" /></div>
<div><label class="label">Image</label>@if($item->imageUrl())<img src="{{ $item->imageUrl() }}" class="w-full aspect-video object-cover rounded-xl mb-2">@endif
 <input type="file" name="image" accept="image/*" class="input"></div>
<div><label class="label">Project URL</label><input type="url" name="url" value="{{ old('url',$item->url) }}" class="input"></div>
<div><label class="label">Sort Order</label><input type="number" name="sort_order" value="{{ old('sort_order',$item->sort_order??0) }}" class="input"></div>
<div class="flex gap-3"><button class="btn btn-primary">Save Item</button><a href="{{ route('admin.portfolio.index') }}" class="btn btn-ghost">Cancel</a></div>
</form>@endsection
