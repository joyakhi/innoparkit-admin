@extends('layouts.app')
@section('title','Hero Slider')
@section('content')
<div class="adm-head"><div><h1>Hero Slider</h1><p>Homepage top slider slides. Order = display order. Inactive slides are hidden.</p></div>
@can('homepage.create')<a href="{{ route('admin.sliders.create') }}" class="btn btn-primary">+ Add Slide</a>@endcan</div>
<div class="adm-grid adm-grid-2">
@forelse($slides as $slide)
 <div class="card" style="overflow:hidden">
  <div style="background:{{ $slide->gradient() }};color:#fff;padding:1.4rem;min-height:130px;position:relative">
   @if($slide->imageUrl())<img src="{{ $slide->imageUrl() }}" alt="" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.35">@endif
   <div style="position:relative">
    @if($slide->badge)<span class="badge">{{ $slide->badge }}</span>@endif
    <p style="font-size:1.25rem;font-weight:800;margin:.6rem 0 0;line-height:1.25">{{ $slide->headline }}</p>
    @if($slide->description)<p style="color:#cbd5e1;font-size:.9rem;margin:.5rem 0 0">{{ \Illuminate\Support\Str::limit($slide->description,120) }}</p>@endif
   </div>
  </div>
  <div style="padding:1rem;display:flex;align-items:center;gap:.6rem;flex-wrap:wrap">
   <span class="badge {{ $slide->is_active?'badge-green':'badge-amber' }}">{{ $slide->is_active?'Active':'Hidden' }}</span>
   <span class="badge">Order {{ $slide->sort_order }}</span>
   <span class="badge">{{ \App\Models\Slider::$themes[$slide->theme][0] ?? $slide->theme }}</span>
   <span style="margin-left:auto" class="adm-actions">
    @can('homepage.edit')<a href="{{ route('admin.sliders.edit',$slide) }}" class="btn btn-ghost btn-sm">Edit</a>@endcan
    @can('homepage.delete')
    <form method="POST" action="{{ route('admin.sliders.destroy',$slide) }}" data-confirm="Delete this slide?">
     @csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete</button></form>
    @endcan
   </span>
  </div>
 </div>
@empty
 <div class="card adm-empty" style="grid-column:1/-1">No slides yet. Add your first slide.</div>
@endforelse
</div>
@endsection
