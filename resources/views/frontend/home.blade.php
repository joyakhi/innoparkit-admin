@extends('frontend.layout')
@section('title','Tech Solutions, Graphics, Video, Web & App Development')
@section('content')
{{-- Self-contained premium homepage CSS: critical layout does NOT depend on the
     compiled Tailwind bundle, so the page stays styled even if a stale/partial
     CSS file is served after a deploy. --}}
<style>
.ip-home{--navy:#020617;--navy2:#0b1226;--sky:#0ea5e9;--sky2:#38bdf8;--indigo:#6366f1;--emerald:#10b981;--ink:#0f172a;--mut:#475569;--line:#e2e8f0;--card:#ffffff;--soft:#f1f7fd;font-family:inherit;color:var(--ink)}
.dark .ip-home{--ink:#f1f5f9;--mut:#a8b6c8;--line:#1e293b;--card:#0f172a;--soft:#0b1226}
.ip-wrap{max-width:80rem;margin:0 auto;padding-left:1rem;padding-right:1rem}
@media(min-width:640px){.ip-wrap{padding-left:1.5rem;padding-right:1.5rem}}
.ip-sec{padding:4.5rem 0}
.ip-eyebrow{display:inline-block;padding:.35rem .9rem;border-radius:999px;background:rgba(14,165,233,.12);color:#0369a1;font-size:.78rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
.dark .ip-eyebrow{color:#7dd3fc}
.ip-h2{font-size:2rem;line-height:1.15;font-weight:800;letter-spacing:-.02em;margin:.8rem 0 0;color:var(--ink)}
@media(min-width:640px){.ip-h2{font-size:2.5rem}}
.ip-sub{color:var(--mut);margin:.8rem auto 0;max-width:42rem;font-size:1.05rem;line-height:1.65}
.ip-center{text-align:center}
.ip-btn{display:inline-flex;align-items:center;gap:.5rem;padding:.85rem 1.6rem;border-radius:.9rem;font-weight:700;font-size:.98rem;text-decoration:none;transition:transform .25s,box-shadow .25s,background .25s;border:1px solid transparent;cursor:pointer}
.ip-btn:hover{transform:translateY(-2px)}
.ip-btn-p{background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff;box-shadow:0 12px 28px -10px rgba(2,132,199,.65)}
.ip-btn-p:hover{box-shadow:0 18px 34px -10px rgba(2,132,199,.75)}
.ip-btn-g{background:rgba(255,255,255,.08);color:#fff;border-color:rgba(255,255,255,.35);backdrop-filter:blur(6px)}
.ip-btn-g:hover{background:rgba(255,255,255,.18)}
.ip-btn-o{background:var(--card);color:#0369a1;border-color:var(--line)}
.dark .ip-btn-o{color:#7dd3fc}
/* ---------- Premium hero slider ---------- */
.ip-hero{position:relative;background:#020617;color:#fff;overflow:hidden}
.ip-slides{position:relative;min-height:560px}
@media(max-width:640px){.ip-slides{min-height:600px}}
.ip-slide{position:absolute;inset:0;opacity:0;visibility:hidden;transition:opacity .9s ease,visibility .9s;display:flex;align-items:center}
.ip-slide.active{opacity:1;visibility:visible;position:relative}
.ip-slide-bg{position:absolute;inset:0}
.ip-slide-bg::after{content:"";position:absolute;inset:0;background:radial-gradient(60rem 30rem at 85% -10%,rgba(56,189,248,.35),transparent 60%),radial-gradient(40rem 24rem at -10% 110%,rgba(99,102,241,.35),transparent 60%)}
.ip-slide-in{position:relative;z-index:2;width:100%;max-width:80rem;margin:0 auto;box-sizing:border-box;min-width:0;padding:5.5rem 1.5rem 6.5rem}
.ip-badge{display:inline-flex;align-items:center;gap:.5rem;padding:.4rem 1rem;border-radius:999px;background:rgba(56,189,248,.16);border:1px solid rgba(56,189,248,.45);color:#bae6fd;font-size:.82rem;font-weight:700;letter-spacing:.04em}
.ip-slide h1,.ip-slide h2{font-size:2.4rem;line-height:1.08;font-weight:800;letter-spacing:-.025em;margin:1.2rem 0 0;max-width:46rem;color:#fff}
@media(min-width:640px){.ip-slide h1,.ip-slide h2{font-size:3.6rem}}
.ip-grad{background:linear-gradient(92deg,#38bdf8,#818cf8,#34d399);-webkit-background-clip:text;background-clip:text;color:transparent}
.ip-slide p{margin:1.2rem 0 0;font-size:1.12rem;line-height:1.7;color:#cbd5e1;max-width:38rem}
.ip-cta{display:flex;flex-wrap:wrap;gap:.8rem;margin-top:2rem}
.ip-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem;max-width:30rem;margin-top:2.8rem}
.ip-stat{padding:.9rem .5rem;border-radius:1rem;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.14);text-align:center}
.ip-stat b{display:block;font-size:1.5rem;font-weight:800;color:#fff}
.ip-stat span{display:block;margin-top:.2rem;font-size:.8rem;color:#94a3b8}
.ip-slide .ip-badge,.ip-slide h1,.ip-slide h2,.ip-slide p,.ip-slide .ip-cta,.ip-slide .ip-stats{opacity:0;transform:translateY(26px)}
.ip-slide.active .ip-badge{animation:ipUp .7s .05s forwards}
.ip-slide.active h1,.ip-slide.active h2{animation:ipUp .7s .18s forwards}
.ip-slide.active p{animation:ipUp .7s .32s forwards}
.ip-slide.active .ip-cta{animation:ipUp .7s .46s forwards}
.ip-slide.active .ip-stats{animation:ipUp .7s .6s forwards}
@keyframes ipUp{to{opacity:1;transform:none}}
.ip-arrow{position:absolute;top:50%;transform:translateY(-50%);z-index:5;width:3rem;height:3rem;border-radius:50%;border:1px solid rgba(255,255,255,.35);background:rgba(2,6,23,.45);color:#fff;font-size:1.3rem;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .25s}
.ip-arrow:hover{background:rgba(14,165,233,.65)}
.ip-prev{left:1rem}.ip-next{right:1rem}
@media(max-width:640px){.ip-arrow{display:none}}
.ip-dots{position:absolute;left:0;right:0;bottom:1.6rem;z-index:5;display:flex;justify-content:center;gap:.55rem}
.ip-dot{width:.7rem;height:.7rem;border-radius:999px;border:none;background:rgba(255,255,255,.35);cursor:pointer;transition:all .35s;padding:0}
.ip-dot.active{width:2.2rem;background:linear-gradient(90deg,#38bdf8,#818cf8)}
.ip-progress{position:absolute;left:0;bottom:0;height:4px;z-index:6;background:linear-gradient(90deg,#38bdf8,#818cf8,#34d399);width:0}
.ip-hero-art{position:absolute;right:-4rem;top:50%;transform:translateY(-50%);width:34rem;height:34rem;opacity:.5;pointer-events:none}
@media(max-width:900px){.ip-hero-art{display:none}}
/* ---------- Sections ---------- */
.ip-grid{display:grid;gap:1.25rem;margin-top:2.8rem}
@media(min-width:640px){.ip-grid-2{grid-template-columns:repeat(2,1fr)}.ip-grid-3{grid-template-columns:repeat(2,1fr)}}
@media(min-width:1024px){.ip-grid-3{grid-template-columns:repeat(3,1fr)}.ip-grid-4{grid-template-columns:repeat(4,1fr)}}
.ip-card{background:var(--card);border:1px solid var(--line);border-radius:1.4rem;padding:1.7rem;box-shadow:0 6px 24px -14px rgba(2,6,23,.18);transition:transform .3s,box-shadow .3s,border-color .3s}
.ip-card:hover{transform:translateY(-6px);box-shadow:0 24px 44px -18px rgba(2,132,199,.4);border-color:rgba(56,189,248,.55)}
.ip-ico{width:3.4rem;height:3.4rem;border-radius:1.05rem;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,rgba(14,165,233,.16),rgba(99,102,241,.16));color:#0284c7;margin-bottom:1.1rem}
.dark .ip-ico{color:#38bdf8}
.ip-ico svg{width:1.7rem;height:1.7rem}
.ip-card h3{font-size:1.12rem;font-weight:800;margin:0;color:var(--ink)}
.ip-card p{color:var(--mut);font-size:.94rem;line-height:1.65;margin:.55rem 0 0}
.ip-more{display:inline-block;margin-top:1rem;font-weight:700;font-size:.92rem;color:#0284c7;text-decoration:none}
.dark .ip-more{color:#38bdf8}
.ip-soft{background:var(--soft);border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.ip-split{display:grid;gap:2.6rem;align-items:center}
@media(min-width:1024px){.ip-split{grid-template-columns:1fr 1fr}}
.ip-dark{background:linear-gradient(160deg,#020617,#082f49 55%,#0b1226);color:#fff}
.ip-dark .ip-h2{color:#fff}.ip-dark .ip-sub{color:#b6c6da}
/* AI generator sits AFTER the dark AI-services band: give it its own
   light surface + real top spacing so the dark panel never looks like
   it is pushed up into / overlapping the previous section (Joy, white mode). */
.ip-ai-sec{position:relative;isolation:isolate;background:var(--soft);border-top:1px solid var(--line);margin-top:0}
.ip-ai-sec .ip-ai-cta{margin-top:0;transform:none}

.ip-glass{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.14);border-radius:1.4rem;padding:1.7rem;transition:transform .3s,background .3s}
.ip-glass:hover{transform:translateY(-6px);background:rgba(255,255,255,.1)}
.ip-glass h3{color:#fff;font-size:1.12rem;font-weight:800;margin:0}
.ip-glass p{color:#c3d2e4;font-size:.94rem;line-height:1.65;margin:.55rem 0 0}
.ip-glass a{color:#7dd3fc;font-weight:700;font-size:.92rem;text-decoration:none;display:inline-block;margin-top:1rem}
.ip-field{margin-bottom:1rem}
.ip-field label{display:block;font-size:.9rem;font-weight:700;margin-bottom:.4rem;color:var(--ink)}
.ip-input{width:100%;box-sizing:border-box;padding:.8rem 1rem;border-radius:.85rem;border:1px solid var(--line);background:var(--card);color:var(--ink);font-size:.98rem}
.ip-check{display:flex;align-items:center;gap:.6rem;font-size:.95rem;color:var(--ink);margin:.6rem 0;cursor:pointer}
.ip-check input{width:1.1rem;height:1.1rem;accent-color:#0284c7}
.ip-quote-out{border-radius:1.1rem;padding:1.2rem;text-align:center;background:linear-gradient(135deg,rgba(14,165,233,.13),rgba(99,102,241,.13));border:1px solid rgba(56,189,248,.4)}
.ip-quote-out b{font-size:1.7rem;font-weight:800;color:#0369a1}
.dark .ip-quote-out b{color:#7dd3fc}
.ip-counts{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-top:2rem}
.ip-count{background:var(--card);border:1px solid var(--line);border-radius:1.2rem;padding:1.2rem .5rem;text-align:center}
.ip-count b{font-size:1.6rem;font-weight:800;color:#0284c7}
.dark .ip-count b{color:#38bdf8}
.ip-count span{display:block;font-size:.8rem;color:var(--mut);margin-top:.25rem}
.ip-filters{display:flex;flex-wrap:wrap;justify-content:center;gap:.6rem;margin:2.2rem 0 2rem}
.ip-filter{padding:.55rem 1.3rem;border-radius:999px;border:1px solid var(--line);background:var(--card);color:var(--ink);font-weight:700;font-size:.92rem;cursor:pointer;transition:all .25s}
.ip-filter.active{background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff;border-color:transparent}
.ip-work{overflow:hidden;padding:0}
.ip-work img{width:100%;aspect-ratio:16/9;object-fit:cover;display:block}
.ip-work-in{padding:1.4rem}
.ip-tag{display:inline-block;padding:.25rem .75rem;border-radius:999px;background:rgba(14,165,233,.13);color:#0369a1;font-size:.78rem;font-weight:700}
.dark .ip-tag{color:#7dd3fc}
/* Homepage Latest Blog: same compact card system as blog page (post-card) */
.ip-home-blog{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1.1rem;align-items:stretch}
@media(min-width:1024px){.ip-home-blog{grid-template-columns:repeat(3,minmax(0,1fr))}}
.ip-home-blog>*{min-width:0}
/* Equal-height, clamped homepage cards (services/about/AI/portfolio/testimonials) */
.ip-grid{align-items:stretch}
.ip-grid>.ip-card,.ip-grid>.ip-glass{height:100%;box-sizing:border-box;min-width:0;display:flex;flex-direction:column}
.ip-grid .ip-card h3,.ip-grid .ip-glass h3{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.ip-grid .ip-card p,.ip-grid .ip-glass p{display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.ip-grid .ip-more,.ip-grid .ip-glass a{margin-top:auto;padding-top:.8rem}
.ip-work{display:flex;flex-direction:column}
.ip-work img,.ip-work-ph{width:100%;aspect-ratio:16/10;object-fit:cover;display:block;flex:none}
.ip-work-ph{background:linear-gradient(135deg,#0f2f5f,#2563eb 58%,#0ea5e9);color:rgba(255,255,255,.92);display:flex;align-items:center;justify-content:center;font-size:.82rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
.ip-work-in{flex:1;display:flex;flex-direction:column}
.ip-work-in p{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.ip-tcard{display:flex;flex-direction:column}
.ip-tcard .ip-quote-txt{display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden}
.ip-tcard .ip-who{margin-top:auto;padding-top:1rem}
.ip-cta-band{border-radius:1.8rem;padding:3rem 1.5rem;text-align:center;color:#fff;background:linear-gradient(120deg,#0284c7,#4f46e5);box-shadow:0 30px 60px -24px rgba(37,99,235,.6)}
.ip-cta-band h2{font-size:2rem;font-weight:800;margin:0;color:#fff}
.ip-cta-band p{color:#dbeafe;margin:.7rem 0 0}
.ip-stars{color:#f59e0b;font-size:1.05rem;letter-spacing:.15em}
.ip-quote-txt{font-size:1.02rem;line-height:1.7;color:var(--ink);margin:.7rem 0 0}
.ip-who{margin-top:1.1rem;font-weight:800;color:var(--ink)}
.ip-who span{display:block;font-weight:500;font-size:.88rem;color:var(--mut)}
.ip-faq{max-width:52rem;margin:2.6rem auto 0;display:grid;gap:.85rem}
.ip-faq details{background:var(--card);border:1px solid var(--line);border-radius:1.1rem;padding:1.15rem 1.4rem}
.ip-faq summary{font-weight:800;cursor:pointer;list-style:none;display:flex;justify-content:space-between;gap:1rem;color:var(--ink)}
.ip-faq summary::-webkit-details-marker{display:none}
.ip-faq details p{color:var(--mut);font-size:.95rem;line-height:1.65;margin:.8rem 0 0}
.ip-news{max-width:52rem;margin:2.2rem auto 0;text-align:center;background:var(--card);border:1px solid var(--line);border-radius:1.5rem;padding:2.2rem 1.5rem}
.ip-news form{display:flex;gap:.6rem;max-width:28rem;margin:1.3rem auto 0;flex-direction:column}
@media(min-width:640px){.ip-news form{flex-direction:row}}
.ip-news input{flex:1}
html.ip-anim .ip-reveal{opacity:0;transform:translateY(30px);transition:opacity .8s ease,transform .8s ease}
html.ip-anim .ip-reveal.in{opacity:1;transform:none}

/* ===== Mobile/tablet compact redesign (Joy: hero shorter, cards smaller) ===== */
@media(max-width:1024px){
 .ip-sec{padding:3.2rem 0}.ip-h2{font-size:2.1rem}
 .ip-slides{min-height:480px}.ip-slide-in{padding:3.6rem 1.5rem 4.6rem}
 .ip-slide h1,.ip-slide h2{font-size:2.7rem}.ip-slide p{font-size:1.02rem}
}
@media(max-width:639px){
 .ip-sec{padding:2.1rem 0}
 .ip-h2{font-size:1.55rem;margin-top:.55rem}
 .ip-sub{font-size:.92rem;margin-top:.55rem;line-height:1.55}
 .ip-eyebrow{font-size:.7rem;padding:.28rem .75rem}
 .ip-btn{padding:.72rem 1.15rem;font-size:.92rem;min-height:44px}
 /* Hero: compact 420-480px */
 .ip-slides{min-height:0}
 .ip-slide-in{padding:2rem 1.25rem 3.6rem}
 .ip-badge{font-size:.72rem;padding:.32rem .8rem}
 .ip-slide h1,.ip-slide h2{font-size:1.72rem;line-height:1.14;margin-top:.85rem}
 .ip-slide p{font-size:.94rem;line-height:1.55;margin-top:.75rem}
 .ip-cta{gap:.55rem;margin-top:1.25rem}
 .ip-cta .ip-btn{flex:1;justify-content:center;padding:.72rem .6rem}
 .ip-stats{gap:.55rem;margin-top:1.4rem;max-width:none}
 .ip-stat{padding:.6rem .25rem;border-radius:.8rem}
 .ip-stat b{font-size:1.1rem}.ip-stat span{font-size:.68rem}
 .ip-dots{bottom:1rem}.ip-dot{width:.55rem;height:.55rem}.ip-dot.active{width:1.7rem}
 /* Grids + cards compact; services 2-col */
 .ip-grid{gap:.7rem;margin-top:1.6rem}
 .ip-grid-3{grid-template-columns:repeat(2,1fr)}
 .ip-grid-4{grid-template-columns:repeat(2,1fr)}
 .ip-grid-2{grid-template-columns:repeat(2,1fr)}
 .ip-card{padding:1rem;border-radius:1.05rem}
 .ip-card:hover{transform:none}
 .ip-ico{width:2.5rem;height:2.5rem;border-radius:.8rem;margin-bottom:.65rem}
 .ip-ico svg{width:1.25rem;height:1.25rem}
 .ip-card h3{font-size:.95rem;line-height:1.3}
 .ip-card p{font-size:.82rem;line-height:1.5;margin-top:.4rem}
 .ip-more{font-size:.82rem;margin-top:.6rem;padding:.25rem 0}
 .ip-glass{padding:1rem;border-radius:1.05rem}
 .ip-glass h3{font-size:.95rem}.ip-glass p{font-size:.82rem;line-height:1.5}
 .ip-glass a{font-size:.82rem;margin-top:.6rem}
 .ip-split{gap:1.6rem}
 .ip-counts{gap:.6rem;margin-top:1.3rem}
 .ip-count{padding:.85rem .3rem;border-radius:.95rem}
 .ip-count b{font-size:1.2rem}.ip-count span{font-size:.7rem}
 .ip-field{margin-bottom:.75rem}.ip-input{padding:.7rem .85rem;font-size:.95rem;min-height:44px}
 .ip-quote-out{padding:.9rem}.ip-quote-out b{font-size:1.35rem}
 .ip-filters{gap:.45rem;margin:1.4rem 0 1.2rem}
 .ip-filter{padding:.5rem 1rem;font-size:.86rem;min-height:40px}
 .ip-tag{font-size:.7rem;padding:.2rem .6rem}
 .ip-home-blog{gap:.65rem}
 .ip-grid .ip-card p,.ip-grid .ip-glass p{-webkit-line-clamp:3}
 .ip-tcard .ip-quote-txt{-webkit-line-clamp:4;font-size:.86rem;line-height:1.5}
 .ip-work-in{padding:.75rem}
 .ip-cta-band{border-radius:1.3rem;padding:1.9rem 1.1rem}
 .ip-cta-band h2{font-size:1.45rem}.ip-cta-band p{font-size:.92rem}
 .ip-cta-band .ip-cta .ip-btn{flex:1 1 100%}
 .ip-stars{font-size:.95rem}.ip-quote-txt{font-size:.94rem}
 .ip-faq{gap:.6rem;margin-top:1.6rem}
 .ip-faq details{padding:.95rem 1.05rem;border-radius:.95rem}
 .ip-faq summary{font-size:.94rem;min-height:40px;align-items:center}
 .ip-news{padding:1.5rem 1.05rem;border-radius:1.2rem;margin-top:1.5rem}
 .ip-news h3{font-size:1.15rem!important}
}
@media(max-width:380px){
 .ip-slide h1,.ip-slide h2{font-size:1.5rem}
 .ip-card h3{font-size:.9rem}.ip-card p{font-size:.79rem}
 .ip-home-blog{gap:.55rem}
}
@media(prefers-reduced-motion:reduce){.ip-slide *{animation:none!important;opacity:1!important;transform:none!important}html.ip-anim .ip-reveal{opacity:1;transform:none;transition:none}}
/* ===== Hero slider safe text area (Joy: text was touching screen sides) =====
   .ip-slide-in padding shorthand used to zero out .ip-wrap side padding.
   Keep a safe gutter at every breakpoint; arrows get their own lane. */
.ip-slide{min-width:0}
.ip-slide-in{box-sizing:border-box;min-width:0;overflow-wrap:break-word}
.ip-slide .ip-badge{max-width:100%;box-sizing:border-box;flex-wrap:wrap;white-space:normal;overflow-wrap:break-word;line-height:1.45}
.ip-slide h1,.ip-slide h2{max-width:min(46rem,100%);overflow-wrap:break-word;word-break:normal;hyphens:auto}
.ip-slide p{max-width:min(38rem,100%);overflow-wrap:break-word}
.ip-slide .ip-cta{max-width:100%}
.ip-slide .ip-cta .ip-btn{min-width:0;max-width:100%;white-space:normal;text-align:center;overflow-wrap:break-word}
.ip-stats{max-width:min(30rem,100%)}
.ip-stat{min-width:0;overflow-wrap:break-word}
.ip-stat b,.ip-stat span{overflow-wrap:anywhere}
/* Arrows visible 641px+: reserve a lane so they never sit on the text
   until the centred 80rem wrap clears them on wide screens. */
@media(min-width:641px) and (max-width:1400px){
 .ip-slide-in{padding-left:4.75rem;padding-right:4.75rem}
}
@media(max-width:640px){
 .ip-slide-in{padding-left:1.25rem;padding-right:1.25rem;padding-bottom:3.6rem}
 .ip-slide h1,.ip-slide h2{font-size:clamp(1.5rem,7.6vw,1.72rem);line-height:1.16;letter-spacing:-.015em}
 .ip-slide p{font-size:.94rem}
 .ip-dots{bottom:.95rem;padding:0 1rem;box-sizing:border-box}
}
@media(max-width:380px){
 .ip-slide-in{padding-left:1.1rem;padding-right:1.1rem}
 .ip-slide h1,.ip-slide h2{font-size:clamp(1.32rem,7.4vw,1.5rem)}
 .ip-badge{font-size:.68rem}
}
</style>
<script>document.documentElement.classList.add('ip-anim');</script>
<div class="ip-home">
{{-- ===== Premium hero slider ===== --}}
<section class="ip-hero" id="ipHero" aria-roledescription="carousel" aria-label="InnoPark IT highlights">
 <div class="ip-slides">
  @foreach($slides as $i=>$slide)
  <article class="ip-slide {{ $i===0?'active':'' }}" aria-hidden="{{ $i===0?'false':'true' }}">
   <div class="ip-slide-bg" style="background:{{ $slide->gradient() }}"></div>
   @if($slide->imageUrl())<img src="{{ $slide->imageUrl() }}" alt="" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.35">@endif
   <svg class="ip-hero-art" viewBox="0 0 200 200" fill="none" aria-hidden="true"><circle cx="100" cy="100" r="78" stroke="rgba(56,189,248,.5)" stroke-width="1"/><circle cx="100" cy="100" r="55" stroke="rgba(129,140,248,.5)" stroke-width="1"/><circle cx="100" cy="100" r="32" stroke="rgba(52,211,153,.6)" stroke-width="1"/><circle cx="178" cy="100" r="5" fill="#38bdf8"/><circle cx="100" cy="45" r="4" fill="#818cf8"/><circle cx="68" cy="100" r="4" fill="#34d399"/></svg>
   <div class="ip-wrap ip-slide-in">
    @if($slide->badge)<span class="ip-badge">{{ \App\Models\Setting::get('app_name','InnoPark IT') }} · {{ $slide->badge }}</span>@endif
    @php $headlineHtml = preg_replace('/\{(.+?)\}/','<span class="ip-grad">$1</span>', e($slide->headline)); @endphp
    @if($i===0)<h1>{!! $headlineHtml !!}</h1>@else<h2>{!! $headlineHtml !!}</h2>@endif
    @if($slide->description)<p>{{ $slide->description }}</p>@endif
    <div class="ip-cta">
     @if($slide->cta1_text)<a href="{{ $slide->cta1_link ?: route('contact') }}" class="ip-btn ip-btn-p">{{ $slide->cta1_text }}</a>@endif
     @if($slide->cta2_text)<a href="{{ $slide->cta2_link ?: route('services') }}" class="ip-btn ip-btn-g">{{ $slide->cta2_text }}</a>@endif
    </div>
    @if($i===0)
    <div class="ip-stats">
     @for($n=1;$n<=3;$n++)<div class="ip-stat"><b>{{ $settings['home_stat'.$n.'_value'] ?? '' }}</b><span>{{ $settings['home_stat'.$n.'_label'] ?? '' }}</span></div>@endfor
    </div>
    @endif
   </div>
  </article>
  @endforeach
 </div>
 <button class="ip-arrow ip-prev" id="ipPrev" aria-label="Previous slide">‹</button>
 <button class="ip-arrow ip-next" id="ipNext" aria-label="Next slide">›</button>
 <div class="ip-dots" id="ipDots"></div>
 <div class="ip-progress" id="ipProgress"></div>
</section>

{{-- ===== AI Image Generator (Joy's explicit request; Settings -> AI controls it) ===== --}}
@if(\App\Services\GeminiImage::enabled() && ($settings['show_ai_image_home'] ?? '1') === '1')
@php
 $aiGuest = \App\Services\GeminiImage::guestAllowed();
 $aiCanUse = auth()->check() && auth()->user()->can('ai-image.create');
 $aiGenerated = session('ai_generated_id')
  ? \App\Models\Media::where('path','like','ai-images/%')->find(session('ai_generated_id')) : null;
 $aiLatest = $aiGenerated ?: \App\Models\Media::where('path','like','ai-images/%')->latest('id')->first();
@endphp
<section class="ip-sec ip-ai-sec" id="ai-image-generator"><div class="ip-wrap">
 <div class="ip-reveal ip-ai-cta" style="position:relative;overflow:hidden;border-radius:calc(var(--theme-radius,16px)*1.6);padding:2.6rem 1.4rem;color:#fff;box-shadow:var(--theme-shadow,0 30px 60px -25px rgba(2,6,23,.7))">
  <div class="ip-center" style="position:relative;z-index:2">
   <span class="ip-badge">✨ NEW · AI IMAGE GENERATOR</span>
   <h2 class="ip-h2" style="color:#fff">{{ $settings['ai_image_home_heading'] ?? 'Create Stunning Images with AI' }}</h2>
   <p class="ip-sub" style="color:#cbd5e1">{{ $settings['ai_image_home_subheading'] ?? 'Describe it in words — our AI turns your idea into a ready-to-use image in seconds. Perfect for blog covers, social posts and product visuals.' }}</p>
  </div>
  @if(session('error'))<p style="position:relative;z-index:2;max-width:44rem;margin:1.2rem auto 0;background:rgba(244,63,94,.16);border:1px solid rgba(253,164,175,.5);color:#fecdd3;border-radius:.9rem;padding:.8rem 1rem;font-weight:600;text-align:center">{{ session('error') }}</p>@endif
  <div style="position:relative;z-index:2;max-width:44rem;margin:1.8rem auto 0">
   @if($aiGuest)
   <form method="POST" action="{{ route('ai-image.guest-generate') }}" id="aiHomeForm">
    @csrf
    <div style="display:flex;gap:.6rem;flex-wrap:wrap;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.28);border-radius:1.1rem;padding:.55rem;backdrop-filter:blur(8px)">
     <input name="prompt" id="aiHomePrompt" required maxlength="2000" value="{{ old('prompt') }}"
      placeholder="Describe your image… e.g. a futuristic smartphone floating over Dhaka at sunset, realistic photo"
      style="flex:1;min-width:min(100%,260px);background:transparent;border:none;outline:none;color:#fff;font-size:1rem;padding:.7rem .8rem">
     <select name="aspect" aria-label="Aspect ratio" style="background:rgba(2,6,23,.55);color:#fff;border:1px solid rgba(255,255,255,.3);border-radius:.8rem;padding:.6rem">
      <option value="16:9">16:9</option><option value="1:1">1:1</option><option value="4:3">4:3</option>
      <option value="3:4">3:4</option><option value="9:16">9:16</option>
     </select>
     <button class="ip-btn ip-btn-p ai-gen-btn" id="aiHomeBtn" style="border:none">{{ $settings['ai_image_home_button'] ?? '✨ Generate Image' }}</button>
    </div>
   </form>
   @elseif($aiCanUse)
   <form method="GET" action="{{ route('admin.ai-image.index') }}">
    <div style="display:flex;gap:.6rem;flex-wrap:wrap;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.28);border-radius:1.1rem;padding:.55rem;backdrop-filter:blur(8px)">
     <input name="prompt" id="aiHomePrompt" maxlength="2000"
      placeholder="Describe your image… e.g. a futuristic smartphone floating over Dhaka at sunset, realistic photo"
      style="flex:1;min-width:min(100%,260px);background:transparent;border:none;outline:none;color:#fff;font-size:1rem;padding:.7rem .8rem">
     <button class="ip-btn ip-btn-p ai-gen-btn">{{ $settings['ai_image_home_button'] ?? '✨ Generate Image' }}</button>
    </div>
   </form>
   @else
   <div style="text-align:center">
    <div style="display:flex;gap:.6rem;flex-wrap:wrap;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.28);border-radius:1.1rem;padding:.55rem;backdrop-filter:blur(8px)">
     <input id="aiHomePrompt" maxlength="2000"
      placeholder="Describe your image… e.g. a futuristic smartphone floating over Dhaka at sunset, realistic photo"
      style="flex:1;min-width:min(100%,260px);background:transparent;border:none;outline:none;color:#fff;font-size:1rem;padding:.7rem .8rem">
     <a href="{{ route('login') }}" class="ip-btn ip-btn-p ai-gen-btn">{{ $settings['ai_image_home_button'] ?? '✨ Generate Image' }}</a>
    </div>
    <p style="color:#94a3b8;font-size:.88rem;margin:.8rem 0 0">Log in to generate — it takes a minute.</p>
   </div>
   @endif
   <div style="display:flex;gap:.5rem;flex-wrap:wrap;justify-content:center;margin-top:1rem">
    @foreach(['A modern smartphone with a glowing software update screen, realistic photo','A cozy tea stall in Kishoreganj at golden hour, cinematic','A futuristic AI robot helping a student study, digital illustration'] as $chip)
    <button type="button" class="ai-chip" data-prompt="{{ $chip }}"
     style="background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.3);color:#e2e8f0;border-radius:999px;padding:.45rem .9rem;font-size:.82rem;cursor:pointer">{{ \Illuminate\Support\Str::limit($chip,42) }}</button>
    @endforeach
   </div>
  </div>
  {{-- Only the LATEST generated image here; all of them live on the AI Gallery page. --}}
  <div style="position:relative;z-index:2;max-width:44rem;margin:2rem auto 0;text-align:center">
   @if($aiLatest)
   <p style="color:#7dd3fc;font-size:.8rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;margin:0 0 .7rem">Latest AI Creation</p>
   <img src="{{ $aiLatest->url() }}" alt="{{ $aiLatest->caption ?? 'Latest AI generated image' }}" loading="lazy"
    style="width:100%;aspect-ratio:16/10;object-fit:cover;border-radius:1.1rem;display:block;border:1px solid rgba(255,255,255,.25);box-shadow:0 24px 50px -20px rgba(0,0,0,.8)">
   @if($aiLatest->caption)<p style="color:#cbd5e1;font-size:.9rem;margin:.8rem 0 0">{{ \Illuminate\Support\Str::limit($aiLatest->caption,120) }}</p>@endif
   @else
   <img src="{{ asset('images/photos/ai-tools.webp') }}" alt="AI image example" loading="lazy"
    style="width:100%;aspect-ratio:16/10;object-fit:cover;border-radius:1.1rem;display:block;border:1px solid rgba(255,255,255,.25)">
   @endif
   <div style="display:flex;gap:.7rem;justify-content:center;flex-wrap:wrap;margin-top:1.1rem">
    @if($aiGenerated)<a href="{{ route('ai-image.guest-download',$aiGenerated) }}" class="ip-btn ip-btn-p ai-gen-btn">⬇ Download Image</a>@endif
    <a href="{{ route('ai-gallery') }}" class="ip-btn ip-btn-g">🖼 View AI Gallery</a>
    @auth<a href="{{ route('admin.ai-image.index') }}" class="ip-btn ip-btn-g">Open AI Image Tool</a>@endauth
   </div>
  </div>
 </div>
</div></section>
<script>
(function(){
 var input=document.getElementById('aiHomePrompt');
 document.querySelectorAll('.ai-chip').forEach(function(c){
  c.addEventListener('click',function(){ if(input){input.value=c.getAttribute('data-prompt'); input.focus();} });
 });
 var form=document.getElementById('aiHomeForm'), btn=document.getElementById('aiHomeBtn');
 if(form&&btn) form.addEventListener('submit',function(){ btn.disabled=true; btn.textContent='Generating… please wait'; });
})();
</script>
@endif

{{-- ===== Services ===== --}}
@if($sections['services']['enabled'])<section class="ip-sec"><div class="ip-wrap">
 <div class="ip-center ip-reveal">@if($sections['services']['eyebrow'])<span class="ip-eyebrow">{{ $sections['services']['eyebrow'] }}</span>@endif
  <h2 class="ip-h2">{{ $sections['services']['heading'] }}</h2>
  @if($sections['services']['subheading'])<p class="ip-sub">{{ $sections['services']['subheading'] }}</p>@endif</div>
 <div class="ip-grid ip-grid-3">
  @foreach($services as $svc)
  <div class="ip-card ip-reveal">
   <span class="ip-ico"><svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $svc->iconPath() }}"/></svg></span>
   <h3>{{ $svc->title }}</h3><p>{{ $svc->description }}</p>
   <a href="{{ $svc->detailUrl() }}" class="ip-more">Learn more →</a>
  </div>
  @endforeach
 </div>
</div></section>@endif

{{-- ===== About / why us ===== --}}
@if($sections['about']['enabled'])<section class="ip-sec ip-soft"><div class="ip-wrap ip-split">
 <div class="ip-reveal">@if($sections['about']['eyebrow'])<span class="ip-eyebrow">{{ $sections['about']['eyebrow'] }}</span>@endif
  <h2 class="ip-h2">{{ $sections['about']['heading'] }}</h2>
  <div class="ip-sub" style="margin-left:0">{!! $settings['home_about_text'] ?? '' !!}</div>
  <div style="margin-top:1.8rem"><a href="{{ route('about') }}" class="ip-btn ip-btn-p">More About Us</a></div>
 </div>
 <div class="ip-grid ip-grid-2" style="margin-top:0">
  @for($n=1;$n<=4;$n++)
  @if(!empty($settings['home_about_card'.$n.'_title']))
  <div class="ip-card ip-reveal"><h3>{{ $settings['home_about_card'.$n.'_title'] }}</h3><p>{{ $settings['home_about_card'.$n.'_text'] ?? '' }}</p></div>
  @endif
  @endfor
 </div>
</div></section>@endif

{{-- ===== AI services ===== --}}
@if($sections['ai']['enabled'])<section class="ip-sec ip-dark"><div class="ip-wrap">
 <div class="ip-center ip-reveal">@if($sections['ai']['eyebrow'])<span class="ip-eyebrow">{{ $sections['ai']['eyebrow'] }}</span>@endif
  <h2 class="ip-h2">{{ $sections['ai']['heading'] }}</h2>
  @if($sections['ai']['subheading'])<p class="ip-sub">{{ $sections['ai']['subheading'] }}</p>@endif</div>
 <div class="ip-grid ip-grid-4">
  @for($n=1;$n<=4;$n++)
  @if(!empty($settings['home_ai_card'.$n.'_title']))
  <div class="ip-glass ip-reveal"><h3>{{ $settings['home_ai_card'.$n.'_title'] }}</h3><p>{{ $settings['home_ai_card'.$n.'_text'] ?? '' }}</p>
   <a href="{{ route('contact',['subject'=>'AI Services: '.$settings['home_ai_card'.$n.'_title']]) }}">Ask about this →</a></div>
  @endif
  @endfor
 </div>
</div></section>@endif

{{-- ===== Quote calculator + counters ===== --}}
@if($sections['quote']['enabled'])<section class="ip-sec" id="quote"><div class="ip-wrap ip-split" style="align-items:start">
 <div class="ip-reveal">@if($sections['quote']['eyebrow'])<span class="ip-eyebrow">{{ $sections['quote']['eyebrow'] }}</span>@endif
  <h2 class="ip-h2">{{ $sections['quote']['heading'] }}</h2>
  @if($sections['quote']['subheading'])<p class="ip-sub" style="margin-left:0">{{ $sections['quote']['subheading'] }}</p>@endif
  <div class="ip-counts">
   @for($n=1;$n<=3;$n++)<div class="ip-count"><b><span data-count="{{ (int)($settings['home_counter'.$n.'_value'] ?? 0) }}">0</span>+</b><span>{{ $settings['home_counter'.$n.'_label'] ?? '' }}</span></div>@endfor
  </div>
 </div>
 <div class="ip-card ip-reveal">
  <div class="ip-field"><label for="quoteService">Service</label>
   <select id="quoteService" class="ip-input">
    <option value="web">Web Design & Development</option>
    <option value="app">Mobile App Development</option>
    <option value="graphics">Graphics Design</option>
    <option value="video">Video Editing</option>
    <option value="ecommerce">E-Commerce Solutions</option>
    <option value="ai">AI Chatbot / Automation</option>
   </select></div>
  <div class="ip-field"><label for="quoteSize">Project Size</label>
   <select id="quoteSize" class="ip-input">
    <option value="1">Small / Starter</option>
    <option value="2" selected>Medium / Business</option>
    <option value="4">Large / Advanced</option>
   </select></div>
  <label class="ip-check"><input type="checkbox" id="quoteRush"> Rush delivery (+30%)</label>
  <label class="ip-check"><input type="checkbox" id="quoteSupport"> 3 months support (+20%)</label>
  <div class="ip-quote-out" style="margin:1.1rem 0"><span style="display:block;font-size:.9rem;color:var(--mut)">Estimated range</span>
   <b id="quoteResult">—</b></div>
  <a id="quoteCta" href="{{ route('contact') }}" class="ip-btn ip-btn-p" style="width:100%;justify-content:center;box-sizing:border-box">Get Exact Quote</a>
 </div>
</div></section>@endif

@if($sections['portfolio']['enabled'] && $portfolio->isNotEmpty())
{{-- ===== Portfolio ===== --}}
<section class="ip-sec ip-soft"><div class="ip-wrap">
 <div class="ip-center ip-reveal">@if($sections['portfolio']['eyebrow'])<span class="ip-eyebrow">{{ $sections['portfolio']['eyebrow'] }}</span>@endif
  <h2 class="ip-h2">{{ $sections['portfolio']['heading'] }}</h2>
  @if($sections['portfolio']['subheading'])<p class="ip-sub">{{ $sections['portfolio']['subheading'] }}</p>@endif</div>
 <div class="ip-filters">
  @foreach(['All','Graphics','Video','Web','App'] as $f)
  <button type="button" data-filter="{{ $f }}" class="ip-filter portfolio-filter {{ $f==='All'?'active':'' }}">{{ $f }}</button>
  @endforeach
 </div>
 <div class="ip-grid ip-grid-3" style="margin-top:0">
  @foreach($portfolio as $item)
  <article class="ip-card ip-work portfolio-item ip-reveal" data-category="{{ $item->category }}">
   @if($item->imageUrl())<img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" loading="lazy">@else<div class="ip-work-ph" aria-hidden="true">InnoPark IT</div>@endif
   <div class="ip-work-in"><span class="ip-tag">{{ $item->category }}</span>
    <h3 style="margin-top:.7rem">{{ $item->title }}</h3><div>{{ \Illuminate\Support\Str::limit(strip_tags($item->description),140) }}</div></div>
  </article>
  @endforeach
 </div>
</div></section>
@endif

@if($sections['blog']['enabled'] && $latest->isNotEmpty())
{{-- ===== Blog ===== --}}
<section class="ip-sec"><div class="ip-wrap">
 <div class="ip-reveal" style="display:flex;flex-wrap:wrap;gap:1rem;align-items:flex-end;justify-content:space-between">
  <div>@if($sections['blog']['eyebrow'])<span class="ip-eyebrow">{{ $sections['blog']['eyebrow'] }}</span>@endif<h2 class="ip-h2">{{ $sections['blog']['heading'] }}</h2>
  @if($sections['blog']['subheading'])<p class="ip-sub" style="margin-left:0">{{ $sections['blog']['subheading'] }}</p>@endif</div>
  <a href="{{ route('blog.index') }}" class="ip-btn ip-btn-o">View All Posts</a>
 </div>
 <div class="ip-grid ip-home-blog">
  @foreach($latest as $post)@include('frontend.post-card',['cardClass'=>'ip-reveal'])@endforeach
 </div>
</div></section>
@endif

{{-- ===== CTA band ===== --}}
@if($sections['cta']['enabled'])<section class="ip-sec" style="padding-top:0"><div class="ip-wrap">
 <div class="ip-cta-band ip-reveal">
  <h2>{{ $sections['cta']['heading'] }}</h2>
  @if($sections['cta']['subheading'])<p>{{ $sections['cta']['subheading'] }}</p>@endif
  <div class="ip-cta" style="justify-content:center">
   <a href="{{ route('contact') }}" class="ip-btn" style="background:#fff;color:#0369a1">Contact Us</a>
   <a href="mailto:info@innoparkit.com" class="ip-btn ip-btn-g">info@innoparkit.com</a>
   <a href="tel:+8801712916848" class="ip-btn ip-btn-g">+8801712-916848</a>
  </div>
 </div>
</div></section>@endif

@if($sections['testimonials']['enabled'] && $testimonials->isNotEmpty())
{{-- ===== Testimonials ===== --}}
<section class="ip-sec" style="padding-top:0"><div class="ip-wrap">
 <div class="ip-center ip-reveal">@if($sections['testimonials']['eyebrow'])<span class="ip-eyebrow">{{ $sections['testimonials']['eyebrow'] }}</span>@endif
  <h2 class="ip-h2">{{ $sections['testimonials']['heading'] }}</h2></div>
 <div class="ip-grid ip-grid-3">
  @foreach($testimonials as $t)
  <figure class="ip-card ip-tcard ip-reveal" style="margin:0">
   <div class="ip-stars">{{ str_repeat('★',$t->rating) }}</div>
   <blockquote class="ip-quote-txt" style="margin-left:0;margin-right:0">{!! $t->quote !!}</blockquote>
   <figcaption class="ip-who">{{ $t->name }}@if($t->role)<span>{{ $t->role }}</span>@endif</figcaption>
  </figure>
  @endforeach
 </div>
</div></section>
@endif

{{-- ===== FAQ + newsletter ===== --}}
@if($sections['faq']['enabled'] || $sections['newsletter']['enabled'])<section class="ip-sec" style="padding-top:0"><div class="ip-wrap">
 @if($sections['faq']['enabled'])
 <div class="ip-center ip-reveal">@if($sections['faq']['eyebrow'])<span class="ip-eyebrow">{{ $sections['faq']['eyebrow'] }}</span>@endif
  <h2 class="ip-h2">{{ $sections['faq']['heading'] }}</h2></div>
 <div class="ip-faq">
  @foreach($faqs as $faq)
  <details class="ip-reveal"><summary>{{ $faq->question }}<span style="color:#0284c7">+</span></summary><div>{!! $faq->answer !!}</div></details>
  @endforeach
 </div>
 @endif
 @if($sections['newsletter']['enabled'])
 <div class="ip-news ip-reveal">
  <h3 style="font-size:1.35rem;font-weight:800;margin:0;color:var(--ink)">{{ $sections['newsletter']['heading'] }}</h3>
  @if($sections['newsletter']['subheading'])<p style="color:var(--mut);margin:.6rem 0 0">{{ $sections['newsletter']['subheading'] }}</p>@endif
  @if(session('success'))<p class="ip-ok-text" style="color:#059669;font-weight:700;margin-top:.8rem">{{ session('success') }}</p>@endif
  <form method="POST" action="{{ route('newsletter.subscribe') }}">
   @csrf
   <input type="email" name="email" required placeholder="Your email address" class="ip-input">
   <button class="ip-btn ip-btn-p" style="justify-content:center">Subscribe</button>
  </form>
 </div>
 @endif
</div></section>@endif
</div>
<script>
(function(){
 /* Premium hero slider: autoplay, arrows, dots, swipe, pause on hover/touch */
 var hero=document.getElementById('ipHero');
 if(hero){
  var slides=[].slice.call(hero.querySelectorAll('.ip-slide')),
      dotsBox=document.getElementById('ipDots'),bar=document.getElementById('ipProgress'),
      i=0,timer=null,DUR=5500,start=0,raf=null;
  slides.forEach(function(_,n){var d=document.createElement('button');d.className='ip-dot'+(n===0?' active':'');
   d.setAttribute('aria-label','Go to slide '+(n+1));d.addEventListener('click',function(){go(n);restart();});dotsBox.appendChild(d);});
  var dots=[].slice.call(dotsBox.children);
  function go(n){slides[i].classList.remove('active');slides[i].setAttribute('aria-hidden','true');dots[i].classList.remove('active');
   i=(n+slides.length)%slides.length;
   slides[i].classList.add('active');slides[i].setAttribute('aria-hidden','false');dots[i].classList.add('active');}
  function progress(ts){if(!start)start=ts;var p=Math.min(1,(ts-start)/DUR);bar.style.width=(p*100)+'%';
   if(p<1)raf=requestAnimationFrame(progress);}
  function restart(){clearTimeout(timer);cancelAnimationFrame(raf);start=0;bar.style.width='0';
   raf=requestAnimationFrame(progress);
   timer=setTimeout(function(){go(i+1);restart();},DUR);}
  function pause(){clearTimeout(timer);cancelAnimationFrame(raf);}
  document.getElementById('ipPrev').addEventListener('click',function(){go(i-1);restart();});
  document.getElementById('ipNext').addEventListener('click',function(){go(i+1);restart();});
  hero.addEventListener('mouseenter',pause);hero.addEventListener('mouseleave',restart);
  hero.addEventListener('focusin',pause);hero.addEventListener('focusout',restart);
  var tx=null;
  hero.addEventListener('touchstart',function(e){tx=e.touches[0].clientX;pause();},{passive:true});
  hero.addEventListener('touchend',function(e){if(tx===null)return;var dx=e.changedTouches[0].clientX-tx;
   if(Math.abs(dx)>45)go(i+(dx<0?1:-1));tx=null;restart();},{passive:true});
  document.addEventListener('keydown',function(e){if(e.key==='ArrowLeft'){go(i-1);restart();}
   if(e.key==='ArrowRight'){go(i+1);restart();}});
  restart();
 }
 /* Scroll reveal */
 var els=document.querySelectorAll('.ip-reveal');
 if('IntersectionObserver' in window){
  var io=new IntersectionObserver(function(es){es.forEach(function(e){
   if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);}});},{threshold:.12});
  els.forEach(function(el){io.observe(el);});
 }else{els.forEach(function(el){el.classList.add('in');});}
 /* Quote calculator */
 var base={web:[300,900],app:[800,2500],graphics:[50,300],video:[40,250],ecommerce:[600,1800],ai:[400,1500]};
 var names={web:'Web Design & Development',app:'Mobile App Development',graphics:'Graphics Design',video:'Video Editing',ecommerce:'E-Commerce Solutions',ai:'AI Chatbot / Automation'};
 var svc=document.getElementById('quoteService'),size=document.getElementById('quoteSize'),
  rush=document.getElementById('quoteRush'),support=document.getElementById('quoteSupport'),
  out=document.getElementById('quoteResult'),cta=document.getElementById('quoteCta');
 function calc(){if(!svc)return;var lo=base[svc.value][0],hi=base[svc.value][1];
  var mult=parseFloat(size.value)*(rush.checked?1.3:1)*(support.checked?1.2:1);
  lo=Math.round(lo*mult/10)*10;hi=Math.round(hi*mult/10)*10;
  out.textContent='$'+lo.toLocaleString()+' – $'+hi.toLocaleString();
  var msg='Hi InnoPark IT, I used the Instant Quote calculator for '+names[svc.value]+' (estimated $'+lo+'–$'+hi+'). Please send me an exact quote.';
  cta.href='{{ route('contact') }}?subject='+encodeURIComponent('Quote: '+names[svc.value])+'&message='+encodeURIComponent(msg);}
 [svc,size,rush,support].forEach(function(el){el&&el.addEventListener('change',calc);});calc();
 /* Portfolio filter */
 document.querySelectorAll('.portfolio-filter').forEach(function(btn){btn.addEventListener('click',function(){
  document.querySelectorAll('.portfolio-filter').forEach(function(b){b.classList.remove('active');});
  btn.classList.add('active');
  document.querySelectorAll('.portfolio-item').forEach(function(item){
   item.style.display=(btn.dataset.filter==='All'||item.dataset.category===btn.dataset.filter)?'':'none';});
 });});
 /* Animated counters */
 document.querySelectorAll('[data-count]').forEach(function(el){
  var target=parseInt(el.dataset.count),n=0;
  (function tick(){n+=Math.max(1,Math.ceil(target/30));if(n>=target)n=target;el.textContent=n;
   if(n<target)requestAnimationFrame(tick);})();
 });
})();
</script>
<section style="max-width:1240px;margin:0 auto;padding:0 1rem 2.5rem">
 <div style="max-width:560px">@include('frontend.poll',['pollWhere'=>'homepage'])</div>
</section>
@endsection
