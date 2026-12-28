@extends('layouts.app')
@section('title',$post->title)
@section('content')
<div class="adm-head"><div><h1 style="max-width:760px">{{ $post->title }}</h1>
<p>{{ $post->category?->name }}{{ $post->subcategory ? ' / '.$post->subcategory->name : '' }} ·
 By {{ $post->author?->name ?? '—' }} · {{ optional($post->published_at)->format('F j, Y') }}</p></div>
<span class="adm-actions">
 <a href="{{ route('blog.show',$post->slug) }}" target="_blank" rel="noopener" class="btn btn-ghost">View Live ↗</a>
 @can('posts.edit')<a href="{{ route('admin.posts.edit',$post) }}" class="btn btn-primary">Edit Post</a>@endcan
 <a href="{{ route('admin.posts.index') }}" class="btn btn-ghost">← All Posts</a>
</span></div>

<div class="adm-grid adm-grid-4" style="margin-bottom:1rem">
 @foreach([['Status',ucfirst($post->status)],['Pageviews',number_format($post->pageviews)],
   ['Comments',$commentCount.($pendingComments?' ('.$pendingComments.' pending)':'')],
   ['Reactions',$reactionTotal]] as [$label,$value])
 <div class="card p-5"><p style="color:var(--adm-mut);font-size:.88rem;margin:0">{{ $label }}</p>
  <p style="font-size:1.6rem;font-weight:800;margin:.35rem 0 0">{{ $value }}</p></div>
 @endforeach
</div>

<div style="display:grid;gap:1rem" class="lg:grid-cols-3">
 <div class="card p-6 lg:col-span-2">
  @if($post->summary)<p style="font-size:1.05rem;color:var(--adm-mut);line-height:1.65;margin-top:0">{{ $post->summary }}</p>@endif
  @if($post->imageUrl())
  <figure style="margin:0 0 1.2rem"><img src="{{ $post->imageUrl() }}" alt="{{ $post->image_description ?? $post->title }}"
   style="width:100%;border-radius:1rem;aspect-ratio:16/9;object-fit:cover">
   @if($post->image_description)<figcaption style="color:var(--adm-mut);font-size:.88rem;margin-top:.5rem">{{ $post->image_description }}</figcaption>@endif</figure>
  @endif
  @if($post->photos->isNotEmpty())
  <h2 class="adm-section-title" style="margin-bottom:.8rem">More Photos ({{ $post->photos->count() }})</h2>
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,150px),1fr));gap:.8rem;margin-bottom:1.4rem">
   @foreach($post->photos as $photo)
   <figure style="margin:0"><img src="{{ $photo->url() }}" alt="{{ $photo->caption ?? '' }}" loading="lazy"
    style="width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:.8rem">
    @if($photo->caption)<figcaption style="font-size:.8rem;color:var(--adm-mut);margin-top:.35rem">{{ $photo->caption }}</figcaption>@endif</figure>
   @endforeach
  </div>
  @endif
  <div class="article-content">{!! $post->content !!}</div>
 </div>
 <div class="adm-form" style="align-content:start">
  <div class="card p-5">
   <h2 class="adm-section-title" style="margin-bottom:.8rem">Post Details</h2>
   @foreach([['Slug',$post->slug],['Category',$post->category?->name ?? '—'],
     ['Subcategory',$post->subcategory?->name ?? '—'],['Author / Post Owner',$post->author?->name ?? '—'],
     ['Keywords',$post->keywords ?: '—'],['Created',$post->created_at->format('F j, Y g:i A')],
     ['Updated',$post->updated_at->format('F j, Y g:i A')]] as [$k,$v])
   <div style="display:flex;justify-content:space-between;gap:1rem;padding:.55rem 0;border-bottom:1px solid var(--adm-line);font-size:.9rem">
    <span style="color:var(--adm-mut)">{{ $k }}</span><strong style="text-align:right;overflow-wrap:anywhere">{{ $v }}</strong></div>
   @endforeach
   @if($post->tags->isNotEmpty())
   <p style="margin:1rem 0 .4rem;font-weight:700">Tags</p>
   <div style="display:flex;flex-wrap:wrap;gap:.4rem">
    @foreach($post->tags as $tag)<span class="badge">#{{ $tag->name }}</span>@endforeach</div>
   @endif
  </div>
  @can('comments.view')
  <a href="{{ route('admin.comments.index',['status'=>'pending']) }}" class="btn btn-ghost" style="justify-content:center">
   Moderate Comments @if($pendingComments)({{ $pendingComments }} pending)@endif</a>
  @endcan
 </div>
</div>
@endsection
