@extends('frontend.layout')
@section('title','AI Gallery')
@section('content')
<div class="ip-page ip-ai-gallery"><section class="ip-page-wrap">
 <div class="ip-page-head">
  <span class="ip-eyebrow2">✨ AI Image Generator</span>
  <h1>AI Gallery</h1>
  <p class="ip-page-sub">Every image created with our AI Image Generator, newest first.</p>
  <div style="margin-top:1.2rem;display:flex;gap:.7rem;justify-content:center;flex-wrap:wrap">
   <a href="{{ url('/#ai-image-generator') }}" class="ip-btn2 ip-btn2-p">✨ Generate an Image</a>
   @auth @can('ai-image.view')<a href="{{ route('admin.ai-image.index') }}" class="ip-btn2 ip-btn2-o">Open AI Image Tool</a>@endcan @endauth
  </div>
 </div>
 @if($images->isEmpty())
 <div class="ip-pcard" style="text-align:center;padding:2.6rem 1.4rem">
  <p style="margin:0;font-weight:700;color:var(--ink)">No AI images yet.</p>
  <p class="ip-page-sub">Generate the first one from the homepage and it will appear here.</p>
 </div>
 @else
 <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,260px),1fr));gap:1.1rem">
  @foreach($images as $image)
  <figure class="ip-pcard" style="padding:0;overflow:hidden;margin:0;display:flex;flex-direction:column">
   <img src="{{ $image->url() }}" alt="{{ $image->caption ?? 'AI generated image' }}" loading="lazy"
    style="width:100%;aspect-ratio:16/10;object-fit:cover;display:block">
   <figcaption style="padding:1rem;display:flex;flex-direction:column;gap:.55rem;flex:1">
    @if($image->caption)<span style="color:var(--ink);font-size:.92rem;line-height:1.55">{{ \Illuminate\Support\Str::limit($image->caption,140) }}</span>@endif
    <span style="color:var(--mut);font-size:.82rem">{{ $image->created_at?->format('M j, Y') }}</span>
    <a href="{{ route('ai-image.guest-download',$image) }}" class="ip-btn2 ip-btn2-o" style="margin-top:auto;align-self:flex-start">⬇ Download</a>
   </figcaption>
  </figure>
  @endforeach
 </div>
 <div style="margin-top:2rem">{{ $images->links() }}</div>
 @endif
</section></div>
@endsection
