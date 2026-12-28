@extends('frontend.layout')
@section('title','Our Services')
@section('content')
<style>
.ip-svcs{display:grid;grid-template-columns:1fr;gap:1rem;width:100%;box-sizing:border-box}
.ip-svcs *{box-sizing:border-box}
.ip-svc-card{overflow:hidden;overflow-wrap:anywhere;word-break:break-word;display:flex;flex-direction:column;align-items:stretch;gap:.7rem;min-width:0;width:100%}
.ip-svc-card .ip-svc-ico{align-self:flex-start}
.ip-svc-card h2{font-size:1.15rem;font-weight:800;margin:0;line-height:1.3;overflow-wrap:break-word}
.ip-svc-card h2 a{color:inherit;text-decoration:none}
.ip-svc-card p{max-width:100%;margin:0;line-height:1.65;overflow-wrap:break-word}
.ip-svc-price{font-weight:800;color:#0369a1}
.dark .ip-svc-price{color:#38bdf8}
.ip-svc-actions{display:flex;flex-direction:column;gap:.55rem;margin-top:auto;padding-top:.4rem;width:100%}
.ip-svc-actions .ip-btn2{width:100%;flex:1}
@media(min-width:640px){.ip-svcs{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(min-width:1024px){.ip-svcs{grid-template-columns:repeat(3,minmax(0,1fr));gap:1.2rem}.ip-svc-actions{flex-direction:row}}
</style>
<div class="ip-page"><section class="ip-page-wrap">
 <div class="ip-page-head"><span class="ip-eyebrow2">What We Do</span>
  <h1>{{ \App\Models\Setting::get('page_services_heading','Our Services') }}</h1>
  <p class="ip-page-sub">Everything your business needs to look great and work smarter online.</p></div>
 <div class="ip-svcs">
  @foreach($services as $svc)
  <div class="ip-pcard ip-svc-card">
   <span class="ip-svc-ico"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $svc->iconPath() }}"/></svg></span>
   <h2><a href="{{ $svc->detailUrl() }}">{{ $svc->title }}</a></h2>
   <p>{{ $svc->description }}</p>
   @if($svc->price_from)<p class="ip-svc-price">{{ $svc->price_from }}</p>@endif
   <div class="ip-svc-actions">
    <a href="{{ $svc->detailUrl() }}" class="ip-btn2 ip-btn2-o">Learn More</a>
    <a href="{{ route('contact',['subject'=>$svc->title]) }}" class="ip-btn2 ip-btn2-p">Get a Quote</a>
   </div>
  </div>
  @endforeach
 </div>
</section></div>
@endsection
