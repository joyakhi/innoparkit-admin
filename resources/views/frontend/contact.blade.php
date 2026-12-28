@extends('frontend.layout')
@section('title','Contact Us')
@section('content')
@php
 $cEmail = \App\Models\Setting::get('contact_email','info@innoparkit.com') ?: 'info@innoparkit.com';
 $cPhone = \App\Models\Setting::get('contact_phone','+8801712-916848') ?: '+8801712-916848';
 $cAddress = \App\Support\ContactMap::address();
@endphp
<div class="ip-page"><section class="ip-page-wrap">
 <div class="ip-contact-grid">
  <div>
   <span class="ip-eyebrow2">Contact</span>
   <h1>{{ \App\Models\Setting::get('page_contact_heading','Contact Us') }}</h1>
   <p class="ip-page-sub">Tell us about your project. We usually reply within one business day.</p>
   <div class="ip-info-list">
    <div class="ip-info"><div><b>Email</b><a href="mailto:{{ $cEmail }}">{{ $cEmail }}</a></div></div>
    <div class="ip-info"><div><b>Phone / WhatsApp</b><a href="tel:{{ preg_replace('/[^+0-9]/','',$cPhone) }}">{{ $cPhone }}</a></div></div>
    <div class="ip-info"><div><b>Location</b><span class="v">{{ $cAddress }}</span></div></div>
   </div>
  </div>
  <div class="ip-pcard">
   @if(session('success'))<div class="ip-ok" style="margin-bottom:1rem">{{ session('success') }}</div>@endif
   <form method="POST" action="{{ route('contact.send') }}" class="ip-form">
    @csrf
    <div class="row2">
     <div><label for="name">Your Name *</label><input id="name" name="name" value="{{ old('name') }}" required class="ip-in">@error('name')<p class="ip-err">{{ $message }}</p>@enderror</div>
     <div><label for="email">Email *</label><input id="email" type="email" name="email" value="{{ old('email') }}" required class="ip-in">@error('email')<p class="ip-err">{{ $message }}</p>@enderror</div>
    </div>
    <div><label for="subject">Subject</label><input id="subject" name="subject" value="{{ old('subject',$prefillSubject ?? '') }}" class="ip-in"></div>
    <div><label for="message">Message *</label><textarea id="message" name="message" rows="6" required class="ip-in">{{ old('message',$prefillMessage ?? '') }}</textarea>@error('message')<p class="ip-err">{{ $message }}</p>@enderror</div>
    @if(\App\Models\Setting::get('recaptcha_site_key'))
    <div class="g-recaptcha" data-sitekey="{{ \App\Models\Setting::get('recaptcha_site_key') }}"></div>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
    <button class="ip-btn2 ip-btn2-p" style="justify-self:start">Send Message</button>
   </form>
  </div>
 </div>
 @if(\App\Support\ContactMap::enabled())
 <div class="ip-map-card">
  <div class="ip-map-head">
   <div>
    <h2>Find Us</h2>
    <p>{{ $cAddress }}</p>
   </div>
   <a class="ip-btn2 ip-btn2-o" href="{{ \App\Support\ContactMap::directionsUrl() }}" target="_blank" rel="noopener">Get Directions</a>
  </div>
  <div class="ip-map">
   <iframe src="{{ \App\Support\ContactMap::embedUrl() }}" title="Map — {{ $cAddress }}" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
 </div>
 @endif
</section></div>
@endsection
