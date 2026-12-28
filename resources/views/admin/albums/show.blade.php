@extends('layouts.app')@section('title',$album->name)@section('content')
<h1 class="text-2xl font-extrabold mb-2">{{ $album->name }}</h1><p class="mb-4">{{ $album->description }}</p>
<form method="POST" action="{{ route('admin.albums.attach',$album) }}" class="card p-4 mb-4" style="display:flex;gap:.6rem;flex-wrap:wrap">@csrf
<select name="media_id" required class="adm-input" style="flex:1;min-width:200px"><option value="">Add gallery image…</option>
@foreach($unassigned as $m)<option value="{{ $m->id }}">{{ $m->name }}</option>@endforeach</select>
<button class="btn btn-primary">Add to Album</button></form>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:.8rem">
@forelse($items as $m)<figure class="card" style="overflow:hidden"><img src="{{ $m->url() }}" alt="{{ $m->caption ?? $m->name }}" style="width:100%;aspect-ratio:16/10;object-fit:cover"><figcaption class="p-2 text-sm">{{ $m->name }}</figcaption></figure>
@empty<p>No images in this album yet.</p>@endforelse</div>{{ $items->links() }}@endsection
