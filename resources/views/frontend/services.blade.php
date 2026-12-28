@extends('frontend.layout')
@section('title','Our Services')
@section('content')
<div class="ip-page"><section class="ip-page-wrap">
 <div class="ip-page-head"><span class="ip-eyebrow2">What We Do</span>
  <h1>Our Services</h1>
  <p class="ip-page-sub">Everything your business needs to look great and work smarter online.</p></div>
 <div class="ip-pgrid">
  @foreach($services as $svc)
  <div class="ip-pcard ip-svc-row">
   <span class="ip-svc-ico"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $svc->iconPath() }}"/></svg></span>
   <div><h2>{{ $svc->title }}</h2><p>{{ $svc->description }}</p></div>
   <a href="{{ route('contact',['subject'=>$svc->title]) }}" class="ip-btn2 ip-btn2-p">Get a Quote</a>
  </div>
  @endforeach
 </div>
</section></div>
@endsection
