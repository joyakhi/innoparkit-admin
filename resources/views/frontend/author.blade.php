@extends('frontend.layout')
@section('title',$user->name.' — Author')
@section('content')
@include('frontend.blog.nav')
<div class="ip-page"><section class="ip-page-wrap">
 <div class="ip-pcard ip-author-card" style="display:flex;gap:1.2rem;align-items:flex-start;flex-wrap:wrap;margin-bottom:1.6rem">
  <div style="width:4.5rem;height:4.5rem;border-radius:50%;background:linear-gradient(135deg,#2563eb,#7c3aed);color:#fff;font-weight:800;font-size:1.8rem;display:flex;align-items:center;justify-content:center;flex:none">{{ strtoupper(substr($user->name,0,1)) }}</div>
  <div style="flex:1;min-width:220px">
   <span class="ip-eyebrow2">Author</span>
   <h1 style="margin:.2rem 0">{{ $user->name }}</h1>
   @if($user->expertise)<p style="color:#2563eb;font-weight:700;margin:.2rem 0">{{ $user->expertise }}</p>@endif
   @if($user->bio)<p style="color:#475569;margin:.4rem 0">{{ $user->bio }}</p>@endif
   @if($user->social_links)<p style="color:#64748b;font-size:.9rem;margin:.4rem 0">{{ $user->social_links }}</p>@endif
   <p style="color:#64748b;font-size:.9rem">{{ $posts->total() }} published posts</p>
  </div>
 </div>
 @if($posts->isEmpty())
 <div class="ip-pcard ip-empty">No published posts yet.</div>
 @else
 <div class="ip-posts">
  @foreach($posts as $post)@include('frontend.post-card')@endforeach
 </div>
 <div style="margin-top:1.6rem;overflow-x:auto">{{ $posts->links() }}</div>
 @endif
</section></div>
@endsection
