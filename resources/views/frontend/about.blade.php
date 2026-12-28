@extends('frontend.layout')
@section('title','About Us')
@section('content')
<div class="ip-page"><section class="ip-page-wrap ip-page-narrow">
 <div class="ip-page-head left"><span class="ip-eyebrow2">About Us</span>
  <h1>{{ \App\Models\Setting::get('page_about_heading','About InnoPark IT') }}</h1></div>
 <p class="ip-prose">InnoPark IT was founded in <strong>2023</strong> in <strong>Kishoreganj, Dhaka, Bangladesh</strong>. We are a compact team of 2–10 designers, developers and editors with one goal: transforming your digital dreams into reality.</p>
 <p class="ip-prose" style="margin-top:1rem">We started as a technology solutions studio — graphics design, video editing, web and app development — and grew into custom software, e-commerce, HR &amp; education management systems, WordPress development, AI customization and IT consulting. Our blog shares the tech news, reviews and guides we learn from every day.</p>
 <div class="ip-stat3">
  <div class="ip-pcard"><b>2023</b><span>Founded</span></div>
  <div class="ip-pcard"><b>2–10</b><span>Team members</span></div>
  <div class="ip-pcard"><b>Kishoreganj</b><span>Dhaka, Bangladesh</span></div>
 </div>
 <div class="ip-pcard">
  <h2 style="font-size:1.15rem;font-weight:800;margin:0 0 .8rem;color:var(--ink)">Get in touch</h2>
  <div class="ip-info-list" style="margin-top:0">
   <div class="ip-info"><div><b>Email</b><a href="mailto:info@innoparkit.com">info@innoparkit.com</a></div></div>
   <div class="ip-info"><div><b>Phone</b><a href="tel:+8801712916848">+8801712-916848</a></div></div>
   <div class="ip-info"><div><b>Location</b><span class="v">Kishoreganj, Dhaka, Bangladesh</span></div></div>
  </div>
  <a href="{{ route('contact') }}" class="ip-btn2 ip-btn2-p" style="margin-top:1.1rem">Contact Us</a>
 </div>
</section></div>
@endsection
