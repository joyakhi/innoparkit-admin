@extends('frontend.layout')
@section('title','Tech Solutions, Graphics, Video, Web & App Development')
@section('content')
<section class="relative overflow-hidden bg-slate-950 bg-gradient-to-br from-slate-950 via-sky-950 to-slate-900 text-white" style="background-color:#020617;background-image:linear-gradient(to bottom right,#020617,#082f49,#0f172a);color:#fff">
 <div class="max-w-7xl mx-auto px-4 sm:px-6 py-20 sm:py-28 grid lg:grid-cols-2 gap-12 items-center">
  <div>
   <span class="badge !bg-sky-500/20 !text-sky-300 mb-5">InnoPark IT · Since 2023 · Kishoreganj, Bangladesh</span>
   <h1 class="text-white text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight">Transforming your <span class="text-sky-400">digital dreams</span> into reality</h1>
   <p class="mt-5 text-lg text-slate-300 max-w-xl">Graphics design, video editing, web &amp; app development, custom software and e-commerce solutions — one creative technology team for your whole digital journey.</p>
   <div class="mt-8 flex flex-wrap gap-3">
    <a href="{{ route('contact') }}" class="btn btn-primary !px-6 !py-3">Start Your Project</a>
    <a href="{{ route('services') }}" class="btn !px-6 !py-3 bg-white/10 text-white hover:bg-white/20">Explore Services</a>
   </div>
   <div class="mt-10 grid grid-cols-3 gap-4 sm:gap-8 text-sm max-w-md" style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;max-width:28rem;margin-top:2.5rem">
    <div class="text-center sm:text-left" style="text-align:center;padding:0 4px"><p class="text-2xl font-extrabold text-white" style="margin:0">2023</p><p class="text-slate-400" style="display:block;margin:4px 0 0">Founded</p></div>
    <div class="text-center sm:text-left" style="text-align:center;padding:0 4px"><p class="text-2xl font-extrabold text-white" style="margin:0">2–10</p><p class="text-slate-400" style="display:block;margin:4px 0 0">Team members</p></div>
    <div class="text-center sm:text-left" style="text-align:center;padding:0 4px"><p class="text-2xl font-extrabold text-white" style="margin:0">9+</p><p class="text-slate-400" style="display:block;margin:4px 0 0">Service areas</p></div>
   </div>
  </div>
  <div class="grid grid-cols-2 gap-4">
   @foreach(array_slice($services,0,4) as [$name,$desc,$icon])
   <div class="rounded-2xl bg-white/5 border border-white/10 p-5 backdrop-blur">
    <svg class="w-8 h-8 text-sky-400 mb-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
    <h3 class="font-semibold text-white">{{ $name }}</h3><p class="text-xs text-slate-400 mt-1 line-clamp-3">{{ $desc }}</p>
   </div>
   @endforeach
  </div>
 </div>
</section>
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
 <div class="text-center max-w-2xl mx-auto mb-10">
  <h2 class="text-3xl font-extrabold">Our Services</h2>
  <p class="text-slate-600 dark:text-slate-400 mt-2">From a logo to a full software platform — everything your business needs online.</p>
 </div>
 <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
  @foreach($services as [$name,$desc,$icon])
  <div class="card p-6 hover:shadow-lg transition">
   <span class="w-12 h-12 rounded-2xl bg-sky-100 dark:bg-sky-900/50 text-sky-700 dark:text-sky-400 flex items-center justify-center mb-4">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg></span>
   <h3 class="font-bold text-lg">{{ $name }}</h3>
   <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">{{ $desc }}</p>
   <a href="{{ route('services') }}" class="text-sm font-medium text-sky-700 dark:text-sky-400 mt-3 inline-block">Learn more →</a>
  </div>
  @endforeach
 </div>
</section>
<section class="bg-slate-50 dark:bg-slate-900/60 border-y border-slate-200 dark:border-slate-800">
 <div class="max-w-7xl mx-auto px-4 sm:px-6 py-16 grid lg:grid-cols-2 gap-10 items-center">
  <div>
   <h2 class="text-3xl font-extrabold">About InnoPark IT</h2>
   <p class="mt-4 text-slate-600 dark:text-slate-300">Founded in 2023 in Kishoreganj, Dhaka, Bangladesh, InnoPark IT is a small, focused team of designers, developers and editors helping businesses go digital — with honest advice, modern technology and designs people remember.</p>
   <a href="{{ route('about') }}" class="btn btn-primary mt-6">More About Us</a>
  </div>
  <div class="grid sm:grid-cols-2 gap-4">
   @foreach([['Creative first','Design-led thinking in every project, from branding to software UI.'],['End-to-end','Design, development, content and support under one roof.'],['Honest pricing','Clear quotes, no hidden costs, made for growing businesses.'],['Ongoing support','We stay with you after launch — updates, fixes and growth.']] as [$t,$d])
   <div class="card p-5"><h3 class="font-bold">{{ $t }}</h3><p class="text-sm text-slate-600 dark:text-slate-400 mt-1">{{ $d }}</p></div>
   @endforeach
  </div>
 </div>
</section>

<section class="bg-slate-950 text-white" style="background-color:#020617;color:#fff">
 <div class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
  <div class="text-center max-w-2xl mx-auto mb-10">
   <span class="badge !bg-sky-500/20 !text-sky-300">AI Services</span>
   <h2 class="text-3xl font-extrabold mt-3">AI Solutions for Your Business</h2>
   <p class="text-slate-300 mt-2">Practical AI that saves time and wins customers — built and supported by our team.</p>
  </div>
  <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
   @foreach([['AI Chatbot Development','Customer-support and sales chatbots for your website, Facebook page and WhatsApp.'],
    ['AI Automation','Automate replies, reports, data entry and repetitive workflows.'],
    ['AI Customization','Custom AI features trained around your products, documents and processes.'],
    ['AI Video & Graphics','AI-assisted video editing, product photos and ad creatives at speed.']] as [$t,$d])
   <div class="rounded-2xl bg-white/5 border border-white/10 p-6">
    <h3 class="font-bold text-lg text-white">{{ $t }}</h3>
    <p class="text-sm text-slate-300 mt-2">{{ $d }}</p>
    <a href="{{ route('contact',['subject'=>'AI Services: '.$t]) }}" class="text-sm font-medium text-sky-300 mt-3 inline-block">Ask about this →</a>
   </div>
   @endforeach
  </div>
 </div>
</section>
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-16" id="quote">
 <div class="grid lg:grid-cols-2 gap-10 items-start">
  <div>
   <h2 class="text-3xl font-extrabold">Instant Quote Calculator</h2>
   <p class="text-slate-600 dark:text-slate-400 mt-2">Pick a service and options to see an estimated price range. Final quote depends on your exact requirements.</p>
   <div class="grid grid-cols-3 gap-4 mt-8 text-center">
    <div class="card p-4"><p class="text-2xl font-extrabold text-sky-700 dark:text-sky-400"><span data-count="3">0</span>+</p><p class="text-xs text-slate-600 dark:text-slate-400">Years since 2023</p></div>
    <div class="card p-4"><p class="text-2xl font-extrabold text-sky-700 dark:text-sky-400"><span data-count="50">0</span>+</p><p class="text-xs text-slate-600 dark:text-slate-400">Projects delivered</p></div>
    <div class="card p-4"><p class="text-2xl font-extrabold text-sky-700 dark:text-sky-400"><span data-count="9">0</span>+</p><p class="text-xs text-slate-600 dark:text-slate-400">Service areas</p></div>
   </div>
  </div>
  <div class="card p-6 space-y-4">
   <div><label class="label" for="quoteService">Service</label>
    <select id="quoteService" class="input">
     <option value="web">Web Design & Development</option>
     <option value="app">Mobile App Development</option>
     <option value="graphics">Graphics Design</option>
     <option value="video">Video Editing</option>
     <option value="ecommerce">E-Commerce Solutions</option>
     <option value="ai">AI Chatbot / Automation</option>
    </select></div>
   <div><label class="label" for="quoteSize">Project Size</label>
    <select id="quoteSize" class="input">
     <option value="1">Small / Starter</option>
     <option value="2" selected>Medium / Business</option>
     <option value="4">Large / Advanced</option>
    </select></div>
   <label class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-200"><input type="checkbox" id="quoteRush" class="w-4 h-4"> Rush delivery (+30%)</label>
   <label class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-200"><input type="checkbox" id="quoteSupport" class="w-4 h-4"> 3 months support (+20%)</label>
   <div class="rounded-2xl bg-sky-50 dark:bg-sky-950 border border-sky-200 dark:border-sky-800 p-4 text-center">
    <p class="text-sm text-slate-600 dark:text-slate-300">Estimated range</p>
    <p id="quoteResult" class="text-2xl font-extrabold text-sky-800 dark:text-sky-200">—</p>
   </div>
   <a id="quoteCta" href="{{ route('contact') }}" class="btn btn-primary w-full justify-center !py-3">Get Exact Quote</a>
  </div>
 </div>
</section>
@if($portfolio->isNotEmpty())
<section class="bg-slate-50 dark:bg-slate-900/60 border-y border-slate-200 dark:border-slate-800">
 <div class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
  <div class="text-center mb-8"><h2 class="text-3xl font-extrabold">Our Portfolio</h2>
  <p class="text-slate-600 dark:text-slate-400 mt-2">Recent work across graphics, video, web and apps.</p></div>
  <div class="flex flex-wrap justify-center gap-2 mb-8">
   @foreach(['All','Graphics','Video','Web','App'] as $f)
   <button type="button" data-filter="{{ $f }}" class="portfolio-filter btn {{ $f==='All' ? 'btn-primary' : 'btn-ghost' }} !py-1.5">{{ $f }}</button>
   @endforeach
  </div>
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
   @foreach($portfolio as $item)
   <article class="card overflow-hidden portfolio-item" data-category="{{ $item->category }}">
    @if($item->imageUrl())<img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" class="w-full aspect-video object-cover" loading="lazy">@endif
    <div class="p-5"><span class="badge">{{ $item->category }}</span>
     <h3 class="font-bold mt-2">{{ $item->title }}</h3>
     <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">{{ $item->description }}</p></div>
   </article>
   @endforeach
  </div>
 </div>
</section>
@endif

@if($latest->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
 <div class="flex items-end justify-between mb-8">
  <div><h2 class="text-3xl font-extrabold">Latest from the Blog</h2>
  <p class="text-slate-600 dark:text-slate-400 mt-1">Tech news, reviews and guides from the InnoPark IT team.</p></div>
  <a href="{{ route('blog.index') }}" class="btn btn-ghost shrink-0">View All Posts</a>
 </div>
 <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
  @foreach($latest as $post)@include('frontend.post-card')@endforeach
 </div>
</section>
@endif
<section class="max-w-7xl mx-auto px-4 sm:px-6 pb-4">
 <div class="rounded-3xl bg-sky-600 bg-gradient-to-r from-sky-600 to-indigo-600 text-white" style="background-color:#0284c7;background-image:linear-gradient(to right,#0284c7,#4f46e5);color:#fff" p-8 sm:p-12 text-center">
  <h2 class="text-3xl font-extrabold">Have a project in mind?</h2>
  <p class="mt-2 text-sky-100">Tell us about it — we usually reply within one business day.</p>
  <div class="mt-6 flex flex-wrap justify-center gap-3">
   <a href="{{ route('contact') }}" class="btn bg-white text-sky-700 hover:bg-sky-50 !px-6 !py-3">Contact Us</a>
   <a href="mailto:info@innoparkit.com" class="btn bg-white/15 text-white hover:bg-white/25 !px-6 !py-3">info@innoparkit.com</a>
   <a href="tel:+8801712916848" class="btn bg-white/15 text-white hover:bg-white/25 !px-6 !py-3">+8801712-916848</a>
  </div>
 </div>
</section>

@if($testimonials->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
 <div class="text-center mb-10"><h2 class="text-3xl font-extrabold">What Clients Say</h2></div>
 <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
  @foreach($testimonials as $t)
  <figure class="card p-6">
   <p class="text-amber-500 text-lg">{{ str_repeat('★',$t->rating) }}</p>
   <blockquote class="mt-2 text-slate-700 dark:text-slate-200">“{{ $t->quote }}”</blockquote>
   <figcaption class="mt-4"><span class="font-semibold">{{ $t->name }}</span>
   @if($t->role)<span class="block text-sm text-slate-600 dark:text-slate-400">{{ $t->role }}</span>@endif</figcaption>
  </figure>
  @endforeach
 </div>
</section>
@endif
<section class="max-w-4xl mx-auto px-4 sm:px-6 pb-16">
 <h2 class="text-3xl font-extrabold text-center mb-8">Frequently Asked Questions</h2>
 <div class="space-y-3">
  @foreach([['How much does a website cost?','It depends on pages and features. Use the Instant Quote calculator above for a range, then contact us for an exact quote — no hidden costs.'],
   ['How long does a project take?','A logo or social media pack takes days, a business website 1–3 weeks, and custom software or apps are planned in milestones with you.'],
   ['Do you work with clients outside Bangladesh?','Yes — we work remotely with clients in the US, UK, Australia, Canada and beyond, with clear English communication.'],
   ['Can you add AI features to my existing site?','Yes. We build AI chatbots, automation and custom AI features that integrate with your current website or workflow.'],
   ['What support do you offer after launch?','Updates, fixes and growth support packages are available for every project we deliver.']] as [$q,$a])
  <details class="card p-5 group">
   <summary class="font-semibold cursor-pointer list-none flex justify-between gap-4">{{ $q }}<span class="text-sky-700 dark:text-sky-400 group-open:rotate-45 transition">+</span></summary>
   <p class="text-sm text-slate-600 dark:text-slate-400 mt-3">{{ $a }}</p>
  </details>
  @endforeach
 </div>
 <div class="card p-6 sm:p-8 mt-10 text-center">
  <h3 class="text-xl font-extrabold">Join Our Newsletter</h3>
  <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Tech tips, offers and new blog posts — once in a while, no spam.</p>
  @if(session('success'))<p class="mt-3 text-sm text-emerald-700 dark:text-emerald-300">{{ session('success') }}</p>@endif
  <form method="POST" action="{{ route('newsletter.subscribe') }}" class="flex flex-col sm:flex-row gap-2 max-w-md mx-auto mt-5">
   @csrf
   <input type="email" name="email" required placeholder="Your email address" class="input flex-1">
   <button class="btn btn-primary justify-center">Subscribe</button>
  </form>
 </div>
</section>
<script>
(function(){
 const base={web:[300,900],app:[800,2500],graphics:[50,300],video:[40,250],ecommerce:[600,1800],ai:[400,1500]};
 const names={web:'Web Design & Development',app:'Mobile App Development',graphics:'Graphics Design',video:'Video Editing',ecommerce:'E-Commerce Solutions',ai:'AI Chatbot / Automation'};
 const svc=document.getElementById('quoteService'),size=document.getElementById('quoteSize'),
  rush=document.getElementById('quoteRush'),support=document.getElementById('quoteSupport'),
  out=document.getElementById('quoteResult'),cta=document.getElementById('quoteCta');
 function calc(){ if(!svc)return;
  let [lo,hi]=base[svc.value]; const m=parseFloat(size.value);
  let mult=m*(rush.checked?1.3:1)*(support.checked?1.2:1);
  lo=Math.round(lo*mult/10)*10; hi=Math.round(hi*mult/10)*10;
  out.textContent='$'+lo.toLocaleString()+' – $'+hi.toLocaleString();
  const msg='Hi InnoPark IT, I used the Instant Quote calculator for '+names[svc.value]+
   ' (estimated $'+lo+'–$'+hi+'). Please send me an exact quote.';
  cta.href='{{ route('contact') }}?subject='+encodeURIComponent('Quote: '+names[svc.value])+
   '&message='+encodeURIComponent(msg);
 }
 [svc,size,rush,support].forEach(el=>el&&el.addEventListener('change',calc)); calc();
 document.querySelectorAll('.portfolio-filter').forEach(btn=>btn.addEventListener('click',()=>{
  document.querySelectorAll('.portfolio-filter').forEach(b=>b.className='portfolio-filter btn btn-ghost !py-1.5');
  btn.className='portfolio-filter btn btn-primary !py-1.5';
  document.querySelectorAll('.portfolio-item').forEach(item=>{
   item.style.display=(btn.dataset.filter==='All'||item.dataset.category===btn.dataset.filter)?'':'none';});
 }));
 document.querySelectorAll('[data-count]').forEach(el=>{
  const target=parseInt(el.dataset.count); let n=0;
  const tick=()=>{ n+=Math.max(1,Math.ceil(target/30)); if(n>=target)n=target; el.textContent=n; if(n<target)requestAnimationFrame(tick); };
  tick();
 });
})();
</script>

@endsection
