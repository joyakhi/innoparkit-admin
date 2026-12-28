@extends('layouts.app')@section('title','Portfolio')@section('content')
<div class="flex items-center justify-between mb-5"><h1 class="text-2xl font-extrabold">Portfolio</h1>
@can('portfolio.create')<a href="{{ route('admin.portfolio.create') }}" class="btn btn-primary">+ Add Item</a>@endcan</div>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
@forelse($items as $item)
 <div class="card overflow-hidden">
  @if($item->imageUrl())<img src="{{ $item->imageUrl() }}" alt="" class="w-full aspect-video object-cover">@endif
  <div class="p-4"><span class="badge">{{ $item->category }}</span>
   <h3 class="font-bold mt-2">{{ $item->title }}</h3>
   <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">{{ strip_tags($item->description) }}</p>
   <div class="flex gap-3 mt-3">
    @can('portfolio.edit')<a href="{{ route('admin.portfolio.edit',$item) }}" class="text-sky-700 dark:text-sky-400 text-sm font-medium">Edit</a>@endcan
    @can('portfolio.delete')<form method="POST" action="{{ route('admin.portfolio.destroy',$item) }}" data-confirm="Delete this item?">@csrf @method('DELETE')<button class="text-rose-600 text-sm font-medium">Delete</button></form>@endcan
   </div></div></div>
@empty <div class="card p-10 text-center text-slate-600 dark:text-slate-400 sm:col-span-2 lg:col-span-3">No portfolio items yet.</div>
@endforelse</div>@endsection
