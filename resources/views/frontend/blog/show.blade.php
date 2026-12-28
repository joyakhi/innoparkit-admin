@extends('frontend.layout')
@section('title',$post->title)
@section('meta_description',$post->summary ?? $post->title)
@section('content')
@php $metaKeywords = $post->keywords; @endphp
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
 <nav class="text-sm text-slate-600 dark:text-slate-400 mb-4"><a href="{{ route('home') }}" class="hover:text-sky-700 dark:text-sky-400">Home</a> /
  <a href="{{ route('blog.index') }}" class="hover:text-sky-700 dark:text-sky-400">Blog</a>
  @if($post->category) / <a href="{{ route('blog.category',$post->category->slug) }}" class="hover:text-sky-700 dark:text-sky-400">{{ $post->category->name }}</a>@endif</nav>
 <x-ad-space space-key="post-details-top" />
 <div class="grid lg:grid-cols-[1fr,320px] gap-8 items-start">
  <article class="card p-6 sm:p-8 min-w-0">
   @if($post->category)<a href="{{ route('blog.category',$post->category->slug) }}" class="badge">{{ $post->subcategory?->name ?? $post->category->name }}</a>@endif
   <h1 class="text-3xl sm:text-4xl font-extrabold leading-tight mt-3">{{ $post->title }}</h1>
   @if($post->summary)<p class="mt-3 text-lg text-slate-500 dark:text-slate-400">{{ $post->summary }}</p>@endif
   <div class="flex flex-wrap items-center gap-3 mt-5 pb-5 border-b border-slate-200 dark:border-slate-800 text-sm text-slate-600 dark:text-slate-400">
    <span class="w-10 h-10 rounded-full bg-sky-600 text-white flex items-center justify-center font-bold">{{ strtoupper(substr($post->author?->name ?? 'I',0,1)) }}</span>
    <span>By <span class="font-semibold text-slate-800 dark:text-slate-100">{{ $post->author?->name ?? 'InnoPark IT' }}</span><br>
    {{ optional($post->published_at)->format('F j, Y') }} · {{ number_format($post->pageviews) }} views</span>
    <span class="ml-auto flex gap-2">
     <a target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" class="btn btn-ghost !py-1.5 !px-3">Facebook</a>
     <a target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}" class="btn btn-ghost !py-1.5 !px-3">X</a>
     <a target="_blank" rel="noopener" href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" class="btn btn-ghost !py-1.5 !px-3">LinkedIn</a>
    </span>
   </div>
   @if($post->imageUrl())
   <figure class="mt-6"><img src="{{ $post->imageUrl() }}" alt="{{ $post->image_description ?? $post->title }}" class="w-full aspect-video object-cover rounded-2xl">
   @if($post->image_description)<figcaption class="text-center text-sm text-slate-600 dark:text-slate-400 mt-2">{{ $post->image_description }}</figcaption>@endif</figure>
   @endif
   <div class="article-content mt-6">{!! $content !!}</div>
   @if($post->tags->isNotEmpty())
   <div class="flex flex-wrap gap-2 mt-8 pt-5 border-t border-slate-200 dark:border-slate-800">
    <span class="text-sm font-semibold mr-1">Tags:</span>
    @foreach($post->tags as $tag)<a href="{{ route('blog.tag',$tag->slug) }}" class="badge">#{{ $tag->name }}</a>@endforeach
   </div>
   @endif

   @if(\App\Models\Setting::get('facebook_comments_enabled','0')==='1')
   <div class="mt-8 pt-5 border-t border-slate-200 dark:border-slate-800">
    <h2 class="font-bold text-lg mb-3">Comments</h2>
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous"
     src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v19.0{{ \App\Models\Setting::get('facebook_app_id') ? '&appId='.\App\Models\Setting::get('facebook_app_id') : '' }}"></script>
    <div class="fb-comments" data-href="{{ url()->current() }}" data-width="100%" data-numposts="10"></div>
   </div>
   @endif
  </article>
  @include('frontend.blog.sidebar')
 </div>
 <x-ad-space space-key="post-details-bottom" />
 @if($related->isNotEmpty())
 <h2 class="text-2xl font-extrabold mt-10 mb-5">Related Posts</h2>
 <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
  @foreach($related as $post)@include('frontend.post-card')@endforeach
 </div>
 @endif
</section>
@endsection
