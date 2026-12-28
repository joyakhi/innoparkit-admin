@extends('frontend.layout')
@section('title','About Us')
@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 py-14">
 <h1 class="text-4xl font-extrabold">About InnoPark IT</h1>
 <p class="mt-5 text-lg text-slate-600 dark:text-slate-300">InnoPark IT was founded in <strong>2023</strong> in <strong>Kishoreganj, Dhaka, Bangladesh</strong>. We are a compact team of 2–10 designers, developers and editors with one goal: transforming your digital dreams into reality.</p>
 <p class="mt-4 text-slate-600 dark:text-slate-300">We started as a technology solutions studio — graphics design, video editing, web and app development — and grew into custom software, e-commerce, HR &amp; education management systems, WordPress development, AI customization and IT consulting. Our blog shares the tech news, reviews and guides we learn from every day.</p>
 <div class="grid sm:grid-cols-3 gap-4 mt-10">
  <div class="card p-5 text-center"><p class="text-3xl font-extrabold text-sky-700 dark:text-sky-400">2023</p><p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Founded</p></div>
  <div class="card p-5 text-center"><p class="text-3xl font-extrabold text-sky-700 dark:text-sky-400">2–10</p><p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Team members</p></div>
  <div class="card p-5 text-center"><p class="text-3xl font-extrabold text-sky-700 dark:text-sky-400">Kishoreganj</p><p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Dhaka, Bangladesh</p></div>
 </div>
 <div class="card p-6 mt-8">
  <h2 class="font-bold text-xl mb-3">Get in touch</h2>
  <p class="text-sm text-slate-600 dark:text-slate-300">Email: <a class="text-sky-700 dark:text-sky-400" href="mailto:info@innoparkit.com">info@innoparkit.com</a><br>
  Phone: <a class="text-sky-700 dark:text-sky-400" href="tel:+8801712916848">+8801712-916848</a><br>
  Location: Kishoreganj, Dhaka, Bangladesh</p>
  <a href="{{ route('contact') }}" class="btn btn-primary mt-5">Contact Us</a>
 </div>
</section>
@endsection
