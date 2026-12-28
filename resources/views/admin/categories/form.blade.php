@extends('layouts.app')
@section('title',$category->exists ? 'Edit Category' : 'Add Category')
@section('content')
<h1 class="text-2xl font-extrabold mb-5">{{ $category->exists ? 'Edit Category' : 'Add Category' }}</h1>
<form method="POST" action="{{ $category->exists ? route('admin.categories.update',$category) : route('admin.categories.store') }}" class="card p-6 max-w-xl space-y-4">
 @csrf @if($category->exists)@method('PUT')@endif
 <div><label class="label" for="name">Name *</label><input id="name" name="name" value="{{ old('name',$category->name) }}" required class="input">@error('name')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
 <div><label class="label" for="slug">Slug</label><input id="slug" name="slug" value="{{ old('slug',$category->slug) }}" class="input" placeholder="auto-generated">@error('slug')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
 <div><label class="label" for="parent_id">Parent Category</label>
  <select id="parent_id" name="parent_id" class="input"><option value="">None (top level)</option>
  @foreach($parents as $p)<option value="{{ $p->id }}" @selected(old('parent_id',$category->parent_id)==$p->id)>{{ $p->name }}</option>@endforeach</select></div>
 <div><label class="label" for="sort_order">Sort Order</label><input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order',$category->sort_order ?? 0) }}" class="input"></div>
 <div class="flex gap-3"><button class="btn btn-primary">Save Category</button><a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">Cancel</a></div>
</form>
@endsection
