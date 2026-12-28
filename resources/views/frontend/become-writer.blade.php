@extends('frontend.layout')
@section('title','Become a Writer')
@section('content')
@include('frontend.blog.nav')
<div class="ip-page"><section class="ip-page-wrap">
 <div class="ip-contact-grid">
  <div>
   <span class="ip-eyebrow2">Write for us</span>
   <h1>{{ \App\Models\Setting::get('page_writer_heading','Become a Writer') }}</h1>
   <p class="ip-page-sub">Join the InnoPark IT writing team. Approved writers get their own author page, can submit posts for review, and reach readers in the US, UK, Australia and beyond.</p>
   <div class="ip-info-list">
    <div class="ip-info"><div><b>1. Apply</b><span class="v">Tell us about yourself and share a writing sample.</span></div></div>
    <div class="ip-info"><div><b>2. Get approved</b><span class="v">We review every application and email you a set-password link.</span></div></div>
    <div class="ip-info"><div><b>3. Write &amp; publish</b><span class="v">Submit drafts; our editors review and publish with your byline.</span></div></div>
   </div>
  </div>
  <div class="ip-pcard">
   @if(session('status'))<div class="ip-ok" style="margin-bottom:1rem">{{ session('status') }}</div>@endif
   <form method="POST" action="{{ route('writer.apply.store') }}" class="ip-form">
    @csrf
    <div style="position:absolute;left:-9999px" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
    <div class="row2">
     <div><label for="name">Your Name *</label><input id="name" name="name" value="{{ old('name') }}" required class="ip-in">@error('name')<p class="ip-err">{{ $message }}</p>@enderror</div>
     <div><label for="email">Email *</label><input id="email" type="email" name="email" value="{{ old('email') }}" required class="ip-in">@error('email')<p class="ip-err">{{ $message }}</p>@enderror</div>
    </div>
    <div><label for="expertise">Expertise / Categories</label>
     <input id="expertise" name="expertise" value="{{ old('expertise') }}" placeholder="e.g. Mobile Phones, AI, Gaming" class="ip-in"></div>
    <div><label for="bio">Short Bio</label>
     <textarea id="bio" name="bio" rows="3" class="ip-in" placeholder="Who are you? This appears on your author page.">{{ old('bio') }}</textarea></div>
    <div><label for="sample_link">Sample Writing Link</label>
     <input id="sample_link" type="url" name="sample_link" value="{{ old('sample_link') }}" placeholder="https://…" class="ip-in">@error('sample_link')<p class="ip-err">{{ $message }}</p>@enderror</div>
    <div><label for="sample_text">Or Paste a Short Sample</label>
     <textarea id="sample_text" name="sample_text" rows="5" class="ip-in">{{ old('sample_text') }}</textarea>@error('sample_text')<p class="ip-err">{{ $message }}</p>@enderror</div>
    <div><label for="social_links">Social Links</label>
     <input id="social_links" name="social_links" value="{{ old('social_links') }}" placeholder="X / Facebook / LinkedIn URLs" class="ip-in"></div>
    <button class="ip-btn2 ip-btn2-p" style="justify-self:start">Submit Application</button>
   </form>
  </div>
 </div>
</section></div>
@endsection
