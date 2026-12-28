@extends('frontend.layout')
@section('title','Contact Us')
@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 py-14 grid lg:grid-cols-[1fr,1.4fr] gap-10">
 <div>
  <h1 class="text-4xl font-extrabold">Contact Us</h1>
  <p class="mt-3 text-slate-500 dark:text-slate-400">Tell us about your project. We usually reply within one business day.</p>
  <ul class="mt-8 space-y-4 text-sm">
   <li><span class="font-semibold block">Email</span><a class="text-sky-700 dark:text-sky-400" href="mailto:info@innoparkit.com">info@innoparkit.com</a></li>
   <li><span class="font-semibold block">Phone</span><a class="text-sky-700 dark:text-sky-400" href="tel:+8801712916848">+8801712-916848</a></li>
   <li><span class="font-semibold block">Location</span>Kishoreganj, Dhaka, Bangladesh</li>
  </ul>
 </div>
 <div class="card p-6 sm:p-8">
  @if(session('success'))<div class="mb-4 rounded-xl bg-emerald-50 dark:bg-emerald-950 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 px-4 py-3 text-sm">{{ session('success') }}</div>@endif
  <form method="POST" action="{{ route('contact.send') }}" class="space-y-4">
   @csrf
   <div class="grid sm:grid-cols-2 gap-4">
    <div><label class="label" for="name">Your Name *</label><input id="name" name="name" value="{{ old('name') }}" required class="input">@error('name')<p class="text-rose-600 text-sm mt-1">{{ $message }}</p>@enderror</div>
    <div><label class="label" for="email">Email *</label><input id="email" type="email" name="email" value="{{ old('email') }}" required class="input">@error('email')<p class="text-rose-600 text-sm mt-1">{{ $message }}</p>@enderror</div>
   </div>
   <div><label class="label" for="subject">Subject</label><input id="subject" name="subject" value="{{ old('subject',$prefillSubject ?? '') }}" class="input"></div>
   <div><label class="label" for="message">Message *</label><textarea id="message" name="message" rows="6" required class="input">{{ old('message',$prefillMessage ?? '') }}</textarea>@error('message')<p class="text-rose-600 text-sm mt-1">{{ $message }}</p>@enderror</div>
   @if(\App\Models\Setting::get('recaptcha_site_key'))
   <div class="g-recaptcha" data-sitekey="{{ \App\Models\Setting::get('recaptcha_site_key') }}"></div>
   <script src="https://www.google.com/recaptcha/api.js" async defer></script>
   @endif
   <button class="btn btn-primary !px-6 !py-3">Send Message</button>
  </form>
 </div>
</section>
@endsection
