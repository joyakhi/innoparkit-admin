@extends('layouts.app')@section('title','Albums')@section('content')
<h1 class="text-2xl font-extrabold mb-4">Gallery Albums</h1>
<form method="POST" action="{{ route('admin.albums.store') }}" class="card p-4 mb-4" style="display:flex;gap:.6rem;flex-wrap:wrap">@csrf
<input name="name" required placeholder="Album name" class="adm-input" style="flex:2;min-width:180px">
<input name="description" placeholder="Description" class="adm-input" style="flex:3;min-width:180px">
<select name="gallery_category_id" class="adm-input" style="flex:1;min-width:150px"><option value="">No category</option>
@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
<button class="btn btn-primary">Add Album</button></form>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1rem">
@forelse($albums as $a)<div class="card p-4"><h3 style="font-weight:800">{{ $a->name }}</h3>
<p class="text-sm">{{ $a->category?->name ?? 'No category' }} · {{ $a->media_count }} images</p>
<p class="text-sm">{{ $a->description }}</p>
<a class="btn btn-primary btn-sm" href="{{ route('admin.albums.show',$a) }}">Open</a>
<form method="POST" action="{{ route('admin.albums.destroy',$a) }}" style="display:inline" onsubmit="return confirm('Delete album? Images stay in gallery.')">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm">Delete</button></form></div>
@empty<p>No albums yet.</p>@endforelse</div>{{ $albums->links() }}@endsection
