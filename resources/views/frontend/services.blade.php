@extends('frontend.layout')
@section('title','Our Services')
@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-14">
 <div class="text-center max-w-2xl mx-auto mb-12">
  <h1 class="text-4xl font-extrabold">Our Services</h1>
  <p class="text-slate-500 dark:text-slate-400 mt-3">Everything your business needs to look great and work smarter online.</p>
 </div>
 <div class="space-y-5">
  @foreach($services as $i => [$name,$desc,$icon])
  <div class="card p-6 sm:p-8 grid sm:grid-cols-[auto,1fr,auto] gap-5 items-center">
   <span class="w-14 h-14 rounded-2xl bg-sky-100 dark:bg-sky-900/50 text-sky-700 dark:text-sky-400 flex items-center justify-center">
    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg></span>
   <div><h2 class="font-bold text-xl">{{ $name }}</h2><p class="text-slate-500 dark:text-slate-400 mt-1">{{ $desc }}</p></div>
   <a href="{{ route('contact') }}" class="btn btn-primary shrink-0">Get a Quote</a>
  </div>
  @endforeach
 </div>
</section>
@endsection
