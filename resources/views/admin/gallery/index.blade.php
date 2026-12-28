@extends('layouts.app')
@section('title','Gallery')
@section('content')
<div class="adm-head"><div><h1>Gallery — Images</h1>
<p>All previously uploaded / used images. Pick from here when writing a post, or upload new (any image type: jpg, png, gif, webp, svg, avif, bmp, tiff, heic — up to 20MB).</p></div></div>

@can('gallery.create')
<form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="card p-5" style="margin-bottom:1.2rem">
 @csrf
 <div style="display:flex;flex-wrap:wrap;gap:.8rem;align-items:end">
  <div style="flex:2;min-width:220px"><label class="label">Upload image</label>
   <input type="file" name="image" accept="image/*,.heic,.heif,.tiff,.bmp,.avif" required class="input">
   @error('image')<p class="adm-err">{{ $message }}</p>@enderror</div>
  <div style="flex:2;min-width:200px"><label class="label">Caption / alt text (optional)</label>
   <input name="caption" class="input" placeholder="Short factual description"></div>
  <button class="btn btn-primary">Upload to Gallery</button>
 </div>
</form>
@endcan

<form method="GET" class="card p-4" style="margin-bottom:1.2rem;display:flex;gap:.7rem;flex-wrap:wrap">
 <input name="search" value="{{ request('search') }}" placeholder="Search images by name or caption…" class="input" style="flex:1;min-width:200px">
 <button class="btn btn-primary">Search</button>
 @if(request('search'))<a href="{{ route('admin.gallery.index') }}" class="btn btn-ghost">Clear</a>@endif
</form>

<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,170px),1fr));gap:1rem">
@forelse($items as $item)
 <div class="card" style="overflow:hidden">
  <img src="{{ $item->url() }}" alt="{{ $item->caption ?? $item->name }}" loading="lazy"
   style="width:100%;aspect-ratio:4/3;object-fit:cover;display:block;background:var(--adm-soft)">
  <div style="padding:.75rem">
   <p style="font-size:.82rem;font-weight:700;margin:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="{{ $item->name }}">{{ $item->name ?? basename($item->path) }}</p>
   @if($item->caption)<p style="font-size:.8rem;color:var(--adm-mut);margin:.25rem 0 0">{{ \Illuminate\Support\Str::limit($item->caption,60) }}</p>@endif
   <p style="font-size:.75rem;color:var(--adm-mut);margin:.35rem 0 0">{{ $item->mime ?? '' }}@if($item->size) · {{ number_format($item->size/1024) }} KB @endif</p>
   <div class="adm-actions" style="margin-top:.6rem">
    <button type="button" class="btn btn-ghost btn-sm" onclick="navigator.clipboard&&navigator.clipboard.writeText('{{ $item->url() }}');this.textContent='Copied ✓'">Copy URL</button>
    @can('gallery.delete')
    <form method="POST" action="{{ route('admin.gallery.destroy',$item) }}" data-confirm="Delete this image from gallery? Posts using it will lose the image.">
     @csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete</button></form>
    @endcan
   </div>
  </div>
 </div>
@empty
 <div class="card adm-empty" style="grid-column:1/-1">No images yet — upload your first image above.</div>
@endforelse
</div>
<div style="margin-top:1.2rem">{{ $items->links() }}</div>
@endsection
