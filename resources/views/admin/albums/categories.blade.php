@extends('layouts.app')

@section('title', 'Gallery Categories')

@section('content')
<h1 class="text-2xl font-extrabold mb-4">Gallery Categories</h1>
<form method="POST" action="{{ route('admin.gallery-categories.store') }}" class="card p-4 mb-4" style="display:flex;gap:.6rem">
    @csrf
    <input name="name" required placeholder="Category name" class="adm-input" style="flex:1">
    <button class="btn btn-primary">Add</button>
</form>
@forelse($categories as $c)
    <div class="card p-3 mb-2" style="display:flex;gap:.6rem;align-items:center;flex-wrap:wrap">
        <form method="POST" action="{{ route('admin.gallery-categories.update', $c) }}" style="display:flex;gap:.6rem;flex:1">
            @csrf
            @method('PUT')
            <input name="name" value="{{ $c->name }}" class="adm-input" style="flex:1">
            <span>{{ $c->albums_count }} albums</span>
            <button class="btn btn-ghost btn-sm">Save</button>
        </form>
        <form method="POST" action="{{ route('admin.gallery-categories.destroy', $c) }}" onsubmit="return confirm('Delete category?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-ghost btn-sm">Delete</button>
        </form>
    </div>
@empty
    <p>No gallery categories yet.</p>
@endforelse
@endsection
