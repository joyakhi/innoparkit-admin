@extends('frontend.layout')
@section('title',$service->seo_title ?: $service->title)
@section('meta_description',$service->seo_description ?: $service->description)
@section('content')
<style>
.ip-sd{max-width:80rem;margin:0 auto;padding:1.2rem 1rem 1rem;width:100%;box-sizing:border-box}
.ip-sd *{box-sizing:border-box}
.ip-sd-crumbs{display:flex;flex-wrap:wrap;gap:.45rem;align-items:center;font-size:.86rem;color:#64748b;margin-bottom:1.1rem}
.dark .ip-sd-crumbs{color:#94a3b8}
.ip-sd-crumbs a{color:#0369a1;text-decoration:none;font-weight:600}.dark .ip-sd-crumbs a{color:#38bdf8}
.ip-sd-hero{display:grid;grid-template-columns:1.15fr .85fr;gap:2rem;align-items:center;
 background:linear-gradient(135deg,#0b2a4a,#075985 55%,#2563eb);color:#fff;border-radius:1.4rem;
 padding:2.4rem;overflow:hidden;position:relative}
.ip-sd-hero:before{content:"";position:absolute;width:340px;height:340px;border-radius:50%;
 background:rgba(56,189,248,.25);top:-140px;right:-80px;filter:blur(10px)}
.ip-sd-ico{width:64px;height:64px;border-radius:1.1rem;background:rgba(255,255,255,.14);
 display:flex;align-items:center;justify-content:center;position:relative;z-index:1}
.ip-sd-ico svg{width:32px;height:32px}
.ip-sd-hero h1{font-size:clamp(1.7rem,4.5vw,2.7rem);line-height:1.12;margin:1rem 0 .7rem;position:relative;z-index:1;overflow-wrap:break-word}
.ip-sd-hero p{color:#dbeafe;line-height:1.65;margin:0;position:relative;z-index:1;max-width:36rem}
.ip-sd-price{display:inline-block;margin-top:1.1rem;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.35);
 padding:.45rem 1rem;border-radius:999px;font-weight:800;position:relative;z-index:1}
.ip-sd-actions{display:flex;flex-wrap:wrap;gap:.7rem;margin-top:1.3rem;position:relative;z-index:1}
.ip-sd-btn{display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:.75rem 1.5rem;
 border-radius:.8rem;font-weight:800;text-decoration:none;font-size:.95rem}
.ip-sd-btn-p{background:#fff;color:#075985}.ip-sd-btn-p:hover{filter:brightness(.96)}
.ip-sd-btn-g{border:1.5px solid rgba(255,255,255,.6);color:#fff}
.ip-sd-img{position:relative;z-index:1;border-radius:1.1rem;overflow:hidden;box-shadow:0 24px 50px -18px rgba(0,0,0,.55)}
.ip-sd-img img{width:100%;height:100%;max-height:360px;object-fit:cover;display:block}
.ip-sd-grid{display:grid;grid-template-columns:1.5fr .9fr;gap:2rem;margin-top:2.2rem;align-items:start}
.ip-sd-body{line-height:1.75;color:#334155;overflow-wrap:break-word}
.dark .ip-sd-body{color:#cbd5e1}
.ip-sd-body h2{color:#0f172a;font-size:1.5rem;margin:1.4rem 0 .6rem;line-height:1.25}
.ip-sd-body h2:first-child{margin-top:0}
.dark .ip-sd-body h2{color:#f1f5f9}
.ip-sd-body h3{color:#0f172a;font-size:1.15rem;margin:1.2rem 0 .45rem}
.dark .ip-sd-body h3{color:#f1f5f9}
.ip-sd-body img{max-width:100%;height:auto;border-radius:.9rem}
.ip-sd-body a{color:#0369a1}.dark .ip-sd-body a{color:#38bdf8}
.ip-sd-card{background:#fff;border:1px solid #e2e8f0;border-radius:1.15rem;padding:1.5rem;
 box-shadow:0 14px 34px -20px rgba(2,6,23,.25);position:sticky;top:84px}
.dark .ip-sd-card{background:#0f172a;border-color:#1e293b}
.ip-sd-card h2{font-size:1.12rem;margin:0 0 1rem;color:#0f172a}.dark .ip-sd-card h2{color:#f1f5f9}
.ip-sd-feat{list-style:none;margin:0;padding:0;display:grid;gap:.65rem}
.ip-sd-feat li{display:flex;gap:.6rem;align-items:flex-start;line-height:1.5;color:#334155;font-size:.94rem}
.dark .ip-sd-feat li{color:#cbd5e1}
.ip-sd-feat .ck{flex:none;width:1.35rem;height:1.35rem;border-radius:50%;background:#dcfce7;color:#15803d;
 display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:900;margin-top:.05rem}
.dark .ip-sd-feat .ck{background:#14532d;color:#86efac}
.ip-sd-quote{margin-top:1.3rem;padding-top:1.2rem;border-top:1px solid #e2e8f0}
.dark .ip-sd-quote{border-top-color:#1e293b}
.ip-sd-quote .pr{font-size:1.25rem;font-weight:900;color:#0369a1}.dark .ip-sd-quote .pr{color:#38bdf8}
.ip-sd-quote p{font-size:.86rem;color:#64748b;margin:.35rem 0 1rem;line-height:1.55}
.dark .ip-sd-quote p{color:#94a3b8}
.ip-sd-quote .ip-sd-btn{width:100%;background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff}
.ip-sd-rel{margin-top:3rem}
.ip-sd-rel h2{font-size:1.45rem;color:#0f172a;margin:0 0 1.2rem}.dark .ip-sd-rel h2{color:#f1f5f9}
.ip-sd-rgrid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.1rem}
.ip-sd-rcard{background:#fff;border:1px solid #e2e8f0;border-radius:1.1rem;padding:1.4rem;
 display:flex;flex-direction:column;transition:transform .2s,box-shadow .2s}
.dark .ip-sd-rcard{background:#0f172a;border-color:#1e293b}
.ip-sd-rcard:hover{transform:translateY(-4px);box-shadow:0 18px 36px -20px rgba(2,6,23,.35)}
.ip-sd-rico{width:48px;height:48px;border-radius:.9rem;background:#e0f2fe;color:#0284c7;
 display:flex;align-items:center;justify-content:center;margin-bottom:.9rem}
.dark .ip-sd-rico{background:#082f49;color:#38bdf8}
.ip-sd-rico svg{width:24px;height:24px}
.ip-sd-rcard h3{margin:0 0 .5rem;font-size:1.05rem;color:#0f172a;line-height:1.3}
.dark .ip-sd-rcard h3{color:#f1f5f9}
.ip-sd-rcard p{margin:0;color:#64748b;font-size:.9rem;line-height:1.6;flex:1}
.dark .ip-sd-rcard p{color:#94a3b8}
.ip-sd-more{margin-top:1rem;color:#0369a1;font-weight:800;text-decoration:none;font-size:.92rem}
.dark .ip-sd-more{color:#38bdf8}
@media(max-width:900px){
 .ip-sd-hero{grid-template-columns:1fr;padding:1.7rem 1.3rem;gap:1.4rem}
 .ip-sd-grid{grid-template-columns:1fr;gap:1.6rem}
 .ip-sd-card{position:static}
 .ip-sd-rgrid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:560px){
 .ip-sd{padding:.9rem .8rem 0}
 .ip-sd-hero{padding:1.4rem 1.1rem;border-radius:1.1rem}
 .ip-sd-actions .ip-sd-btn{flex:1}
 .ip-sd-rgrid{grid-template-columns:1fr 1fr;gap:.7rem}
 .ip-sd-rcard{padding:1rem}
 .ip-sd-rcard p{display:none}
}
</style>
<div class="ip-sd">
 <nav class="ip-sd-crumbs" aria-label="Breadcrumb">
  <a href="{{ route('home') }}">Home</a><span>›</span>
  <a href="{{ route('services') }}">Services</a><span>›</span>
  <span>{{ $service->title }}</span>
 </nav>

 <section class="ip-sd-hero">
  <div>
   <span class="ip-sd-ico"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $service->iconPath() }}"/></svg></span>
   <h1>{{ $service->title }}</h1>
   @if($service->description)<p>{{ $service->description }}</p>@endif
   @if($service->price_from)<span class="ip-sd-price">{{ $service->price_from }}</span>@endif
   <div class="ip-sd-actions">
    <a href="{{ $service->cta_link ?: route('contact',['subject'=>$service->title]) }}" class="ip-sd-btn ip-sd-btn-p">{{ $service->cta_text ?: 'Get a Free Quote' }}</a>
    <a href="{{ route('services') }}" class="ip-sd-btn ip-sd-btn-g">All Services</a>
   </div>
  </div>
  @if($service->imageUrl())
  <div class="ip-sd-img"><img src="{{ $service->imageUrl() }}" alt="{{ $service->title }}"></div>
  @endif
 </section>

 <div class="ip-sd-grid">
  <article class="ip-sd-body">
   @if($service->content){!! $service->content !!}
   @else<p>{{ $service->description }}</p>@endif
  </article>
  <aside class="ip-sd-card">
   @if(count($service->featureList()))
   <h2>What's included</h2>
   <ul class="ip-sd-feat">
    @foreach($service->featureList() as $f)<li><span class="ck">✓</span><span>{{ $f }}</span></li>@endforeach
   </ul>
   @endif
   <div class="ip-sd-quote">
    @if($service->price_from)<div class="pr">{{ $service->price_from }}</div>@endif
    <p>Tell us about your project — we usually reply within one business day with an honest quote.</p>
    <a href="{{ $service->cta_link ?: route('contact',['subject'=>$service->title]) }}" class="ip-sd-btn">{{ $service->cta_text ?: 'Get a Free Quote' }}</a>
   </div>
  </aside>
 </div>

 @if($related->count())
 <section class="ip-sd-rel">
  <h2>Related Services</h2>
  <div class="ip-sd-rgrid">
   @foreach($related as $rel)
   <div class="ip-sd-rcard">
    <span class="ip-sd-rico"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $rel->iconPath() }}"/></svg></span>
    <h3>{{ $rel->title }}</h3>
    <p>{{ $rel->description }}</p>
    <a href="{{ $rel->detailUrl() }}" class="ip-sd-more">Learn more →</a>
   </div>
   @endforeach
  </div>
 </section>
 @endif
</div>
@endsection
