@extends('frontend.layout')
@section('title',$title)
@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
 <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
  <div><h1 class="text-4xl font-extrabold">{{ $title }}</h1>
  <p class="text-slate-500 dark:text-slate-400 mt-1">Tech news, reviews and guides from InnoPark IT.</p></div>
  <form method="GET" class="flex gap-2 w-full sm:w-auto">
   <input name="search" value="{{ request('search') }}" placeholder="Search posts…" class="input sm:w-64">
   <button class="btn btn-primary shrink-0">Search</button>
  </form>
 </div>
 <div class="flex flex-wrap gap-2 mb-8">
  <a href="{{ route('blog.index') }}" class="btn {{ request()->routeIs('blog.index') ? 'btn-primary' : 'btn-ghost' }} !py-1.5">All</a>
  @foreach($categories as $cat)
  <a href="{{ route('blog.category',$cat->slug) }}" class="btn btn-ghost !py-1.5">{{ $cat->name }}</a>
  @endforeach
 </div>
 <x-ad-space :space-key="$adPrefix.'-top'" />
 <div class="grid lg:grid-cols-[1fr,320px] gap-8 items-start">
  <div>
   @if($posts->isEmpty())
   <div class="card p-10 text-center text-slate-600 dark:text-slate-400">No posts found. Try another search or category.</div>
   @else
   <div class="grid sm:grid-cols-2 gap-5">
    @foreach($posts as $post)@include('frontend.post-card')@endforeach
   </div>
   <div class="mt-8">{{ $posts->links() }}</div>
   @endif
  </div>
  @include('frontend.blog.sidebar')
 </div>
 <x-ad-space :space-key="$adPrefix.'-bottom'" />
</section>
@endsection
