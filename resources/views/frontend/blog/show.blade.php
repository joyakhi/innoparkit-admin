@extends('frontend.layout')
@section('title',$post->title)
@section('meta_description',$post->summary ?? $post->title)
@section('content')
@php $metaKeywords = $post->keywords; @endphp
<div class="ip-page"><section class="ip-page-wrap">
 <nav class="ip-crumbs"><a href="{{ route('home') }}">Home</a><span>/</span>
  <a href="{{ route('blog.index') }}">Blog</a>
  @if($post->category)<span>/</span><a href="{{ route('blog.category',$post->category->slug) }}">{{ $post->category->name }}</a>@endif</nav>
 <x-ad-space space-key="post-details-top" />
 <div class="ip-blog-grid">
  <article class="ip-pcard ip-article">
   @if($post->category)<a href="{{ route('blog.category',$post->category->slug) }}" class="ip-tag2">{{ $post->subcategory?->name ?? $post->category->name }}</a>@endif
   <h1>{{ $post->title }}</h1>
   @if($post->summary)<p class="sum">{{ $post->summary }}</p>@endif
   <div class="ip-byline">
    <span class="ip-avatar">{{ strtoupper(substr($post->author?->name ?? 'I',0,1)) }}</span>
    <span>By <b style="color:var(--ink)">{{ $post->author?->name ?? 'InnoPark IT' }}</b><br>
    {{ optional($post->published_at)->format('F j, Y') }} · {{ number_format($post->pageviews) }} views</span>
    <span class="ip-share">
     <a target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}">Facebook</a>
     <a target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}">X</a>
     <a target="_blank" rel="noopener" href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}">LinkedIn</a>
    </span>
   </div>
   @if($post->imageUrl())
   <figure class="ip-fig"><img src="{{ $post->imageUrl() }}" alt="{{ $post->image_description ?? $post->title }}">
   @if($post->image_description)<figcaption>{{ $post->image_description }}</figcaption>@endif</figure>
   @endif
   <div class="article-content">{!! $content !!}</div>
   @if($post->tags->isNotEmpty())
   <div class="ip-tags">
    <span style="font-size:.9rem;font-weight:700;color:var(--ink)">Tags:</span>
    @foreach($post->tags as $tag)<a href="{{ route('blog.tag',$tag->slug) }}" class="ip-tag2">#{{ $tag->name }}</a>@endforeach
   </div>
   @endif
   @if(\App\Models\Setting::get('facebook_comments_enabled','0')==='1')
   <div style="margin-top:1.8rem;padding-top:1.2rem;border-top:1px solid var(--line)">
    <h2 style="font-size:1.1rem;font-weight:800;margin:0 0 .8rem;color:var(--ink)">Comments</h2>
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
 <h2 style="font-size:1.5rem;font-weight:800;margin:2.2rem 0 1.1rem;color:var(--ink)">Related Posts</h2>
 <div class="ip-posts" style="grid-template-columns:repeat(auto-fill,minmax(min(100%,19rem),1fr))">
  @foreach($related as $post)@include('frontend.post-card')@endforeach
 </div>
 @endif
</section></div>
@endsection
