@extends('layouts.app')@section('title','Testimonials')@section('content')
<div class="flex items-center justify-between mb-5"><h1 class="text-2xl font-extrabold">Testimonials</h1>
@can('testimonials.create')<a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary">+ Add Testimonial</a>@endcan</div>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
@forelse($items as $item)
 <div class="card p-5"><p class="text-amber-500">{{ str_repeat('★',$item->rating) }}</p>
  <p class="mt-2 text-slate-700 dark:text-slate-200">“{{ strip_tags($item->quote) }}”</p>
  <p class="mt-3 font-semibold">{{ $item->name }}</p><p class="text-sm text-slate-600 dark:text-slate-400">{{ $item->role }}</p>
  <div class="flex gap-3 mt-3">
   @can('testimonials.edit')<a href="{{ route('admin.testimonials.edit',$item) }}" class="text-sky-700 dark:text-sky-400 text-sm font-medium">Edit</a>@endcan
   @can('testimonials.delete')<form method="POST" action="{{ route('admin.testimonials.destroy',$item) }}" data-confirm="Delete this testimonial?">@csrf @method('DELETE')<button class="text-rose-600 text-sm font-medium">Delete</button></form>@endcan
  </div></div>
@empty <div class="card p-10 text-center text-slate-600 dark:text-slate-400 sm:col-span-2 lg:col-span-3">No testimonials yet.</div>
@endforelse</div>@endsection
