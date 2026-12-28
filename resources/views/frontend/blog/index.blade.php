@extends('frontend.layout')
@section('title',$title)
@section('content')
<div class="ip-page"><section class="ip-page-wrap">
 <div class="ip-blog-head">
  <div><span class="ip-eyebrow2">Blog</span><h1>{{ $title }}</h1>
  <p class="ip-page-sub">Tech news, reviews and guides from InnoPark IT.</p></div>
  <form method="GET" class="ip-search">
   <input name="search" value="{{ request('search') }}" placeholder="Search posts…" class="ip-in" aria-label="Search posts">
   <button class="ip-btn2 ip-btn2-p">Search</button>
  </form>
 </div>
 <div class="ip-chips">
  <a href="{{ route('blog.index') }}" class="ip-chip {{ request()->routeIs('blog.index') ? 'on' : '' }}">All</a>
  @foreach($categories as $cat)
  <a href="{{ route('blog.category',$cat->slug) }}" class="ip-chip {{ request()->routeIs('blog.category') && request()->route('slug')===$cat->slug ? 'on' : '' }}">{{ $cat->name }}</a>
  @endforeach
 </div>
 <x-ad-space :space-key="$adPrefix.'-top'" />
 <div class="ip-blog-grid">
  <div style="min-width:0">
   @if($posts->isEmpty())
   <div class="ip-pcard ip-empty">No posts found. Try another search or category.</div>
   @else
   <div class="ip-posts">
    @foreach($posts as $post)@include('frontend.post-card')@endforeach
   </div>
   <div style="margin-top:1.6rem;overflow-x:auto">{{ $posts->links() }}</div>
   @endif
  </div>
  @include('frontend.blog.sidebar')
 </div>
 <x-ad-space :space-key="$adPrefix.'-bottom'" />
</section></div>
@endsection
