@extends('layouts.app')
@section('title',$page->exists?'Edit Page':'New Page')
@section('content')
<div class="adm-head"><div><h1>{{ $page->exists?'Edit Page':'New Page' }}</h1></div>
<a class="btn btn-ghost" href="{{ route('admin.pages.index') }}">← Pages</a></div>
<form method="POST" action="{{ $page->exists?route('admin.pages.update',$page):route('admin.pages.store') }}">
@csrf @if($page->exists)@method('PUT')@endif
<div class="card"><div class="card-body adm-form">
 <div><label class="adm-label">Title *</label>
 <input name="title" value="{{ old('title',$page->title) }}" class="adm-input" required></div>
 <div class="adm-row adm-row-2">
  <div><label class="adm-label">Slug</label>
  <input name="slug" value="{{ old('slug',$page->slug) }}" class="adm-input" placeholder="auto from title"></div>
  <div><label class="adm-label">Order</label>
  <input name="sort_order" type="number" value="{{ old('sort_order',$page->sort_order ?? 0) }}" class="adm-input"></div>
 </div>
 <div><label class="adm-label">Content (HTML allowed)</label>
 <x-rich-editor name="content" :value="old('content',$page->content)" :rows="14" placeholder="Page content…" /></div>
 <label class="adm-check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published',$page->is_published))> Published</label>
 <label class="adm-check"><input type="checkbox" name="show_in_footer" value="1" @checked(old('show_in_footer',$page->show_in_footer))> Show link in footer</label>
 <div><button class="btn btn-primary">{{ $page->exists?'Save Page':'Create Page' }}</button></div>
</div></div></form>
@endsection
