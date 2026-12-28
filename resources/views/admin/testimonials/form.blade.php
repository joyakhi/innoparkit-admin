@extends('layouts.app')@section('title',$item->exists?'Edit Testimonial':'Add Testimonial')@section('content')
<h1 class="text-2xl font-extrabold mb-5">{{ $item->exists?'Edit':'Add' }} Testimonial</h1>
<form method="POST" action="{{ $item->exists?route('admin.testimonials.update',$item):route('admin.testimonials.store') }}" class="card p-6 max-w-xl space-y-4">
@csrf @if($item->exists)@method('PUT')@endif
<div><label class="label">Name *</label><input name="name" value="{{ old('name',$item->name) }}" required class="input"></div>
<div><label class="label">Role / Company</label><input name="role" value="{{ old('role',$item->role) }}" class="input"></div>
<div><label class="label">Quote *</label><x-rich-editor name="quote" :value="old('quote',$item->quote)" :rows="4" required placeholder="Testimonial quote…" /></div>
<div class="grid grid-cols-2 gap-4">
 <div><label class="label">Rating (1–5)</label><input type="number" name="rating" min="1" max="5" value="{{ old('rating',$item->rating??5) }}" class="input"></div>
 <div><label class="label">Sort Order</label><input type="number" name="sort_order" value="{{ old('sort_order',$item->sort_order??0) }}" class="input"></div></div>
<div class="flex gap-3"><button class="btn btn-primary">Save Testimonial</button><a href="{{ route('admin.testimonials.index') }}" class="btn btn-ghost">Cancel</a></div>
</form>@endsection
