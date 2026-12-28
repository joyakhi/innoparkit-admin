@extends('frontend.layout')
@section('title',$title)
@section('content')
@include('frontend.blog.nav')
<style>
.ipb-sec{margin:2rem 0}.ipb-sec h2{font-size:1.35rem;font-weight:800;margin:0 0 1rem;color:var(--ink,#0f172a)}
.ipb-ticker{display:flex;gap:.7rem;align-items:center;background:#dc2626;color:#fff;border-radius:.8rem;padding:.55rem .9rem;overflow:hidden;margin-top:1rem}
.ipb-ticker b{background:#fff;color:#dc2626;padding:.15rem .6rem;border-radius:999px;font-size:.75rem;white-space:nowrap;text-transform:uppercase}
.ipb-ticker a{color:#fff;text-decoration:none;font-weight:600;white-space:nowrap}
.ipb-ticker .track{display:flex;gap:2rem;overflow-x:auto;scrollbar-width:none}
.ipb-slider{position:relative;border-radius:1.1rem;overflow:hidden;background:#0f172a;margin-top:1rem;aspect-ratio:21/9;max-height:460px}
.ipb-slide{position:absolute;inset:0;opacity:0;transition:opacity .6s;pointer-events:none}
.ipb-slide.on{opacity:1;pointer-events:auto}
.ipb-slide img{width:100%;height:100%;object-fit:cover;display:block}
.ipb-slide .ov{position:absolute;inset:0;background:linear-gradient(180deg,rgba(2,6,23,.05) 35%,rgba(2,6,23,.88));display:flex;flex-direction:column;justify-content:flex-end;padding:1.4rem;color:#fff}
.ipb-slide .cat{align-self:flex-start;background:#2563eb;color:#fff;font-size:.72rem;font-weight:700;padding:.2rem .65rem;border-radius:999px;text-transform:uppercase}
.ipb-slide h2{margin:.5rem 0 .3rem;font-size:clamp(1.15rem,3vw,2rem);line-height:1.25;color:#fff}
.ipb-slide h2 a{color:#fff;text-decoration:none}
.ipb-slide p{margin:0;color:#cbd5e1;font-size:.88rem}
.ipb-arrow{position:absolute;top:50%;transform:translateY(-50%);z-index:3;width:2.4rem;height:2.4rem;border-radius:50%;border:0;background:rgba(15,23,42,.55);color:#fff;font-size:1.2rem;cursor:pointer}
.ipb-arrow:hover{background:rgba(37,99,235,.85)}
.ipb-dots{position:absolute;right:1rem;bottom:1rem;z-index:3;display:flex;gap:.4rem}
.ipb-dots button{width:.6rem;height:.6rem;border-radius:999px;border:0;background:rgba(255,255,255,.45);cursor:pointer;padding:0}
.ipb-dots button.on{background:#fff;width:1.4rem}
.ipb-grid4{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:1rem;align-items:stretch}
.ipb-grid3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem;align-items:stretch}
.ipb-tabs{display:flex;gap:.4rem;margin-bottom:.9rem}
.ipb-tabs button{border:1px solid #cbd5e1;background:#fff;border-radius:999px;padding:.3rem .9rem;font-weight:700;font-size:.82rem;cursor:pointer;color:#334155}
.ipb-tabs button.on{background:#2563eb;color:#fff;border-color:#2563eb}
.ipb-mr{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.35rem 1.4rem}
.ipb-rank{display:flex;gap:.8rem;align-items:flex-start;padding:.65rem 0;border-bottom:1px solid #e2e8f0;min-width:0}
.ipb-rank .n{font-size:1.5rem;font-weight:800;color:#2563eb;line-height:1;min-width:1.6rem}
.ipb-rank a{color:var(--ink,#0f172a);font-weight:700;text-decoration:none;font-size:.95rem;line-height:1.35;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.ipb-rank small{color:var(--mut,#64748b);display:block;margin-top:.15rem}
.ipb-author{text-align:center;background:var(--card,#fff);border:1px solid var(--line,#e2e8f0);border-radius:1rem;padding:1.1rem .7rem}
.ipb-author .av{width:3.4rem;height:3.4rem;border-radius:50%;background:linear-gradient(135deg,#2563eb,#7c3aed);color:#fff;font-weight:800;font-size:1.3rem;display:flex;align-items:center;justify-content:center;margin:0 auto .6rem}
.ipb-author a{color:var(--ink,#0f172a);font-weight:800;text-decoration:none}
.ipb-author small{color:var(--mut,#64748b);display:block}
.ipb-writer{background:linear-gradient(120deg,#1e3a8a,#7c3aed);color:#fff;border-radius:1.1rem;padding:1.8rem;display:flex;gap:1.2rem;align-items:center;justify-content:space-between;flex-wrap:wrap}
.ipb-writer h2{color:#fff;margin:0 0 .4rem}.ipb-writer p{margin:0;color:#dbeafe;max-width:34rem}
.ipb-writer a{background:#fff;color:#1e3a8a;font-weight:800;padding:.7rem 1.4rem;border-radius:.7rem;text-decoration:none;white-space:nowrap}
@media(max-width:900px){.ipb-grid4,.ipb-grid3{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:640px){.ipb-slider{aspect-ratio:16/10;max-height:300px}.ipb-slide .ov{padding:1rem}.ipb-arrow{width:2rem;height:2rem}
.ipb-sec{margin:1.45rem 0}.ipb-sec h2{font-size:1.08rem;margin-bottom:.65rem}
.ipb-grid4,.ipb-grid3{grid-template-columns:repeat(2,minmax(0,1fr));gap:.65rem}
.ipb-tabs{overflow-x:auto;scrollbar-width:none;padding-bottom:.1rem}.ipb-tabs button{flex:none;padding:.28rem .75rem;font-size:.78rem}
.ipb-mr{gap:.6rem}.ipb-rank{gap:.5rem;padding:.6rem;border:1px solid var(--line,#e2e8f0);border-radius:.85rem;background:var(--card,#fff)}
.ipb-rank .n{font-size:1.05rem;min-width:auto}.ipb-rank a{font-size:.8rem;line-height:1.3;min-height:2.6em}
.ipb-rank small{font-size:.67rem;line-height:1.35;margin-top:.25rem}
.ipb-author{padding:.75rem .45rem;border-radius:.9rem}.ipb-author .av{width:2.6rem;height:2.6rem;font-size:1.05rem;margin-bottom:.45rem}
.ipb-author a{font-size:.84rem}.ipb-author small{font-size:.7rem;line-height:1.35}}
@media(max-width:380px){.ipb-grid4,.ipb-grid3,.ipb-mr{gap:.55rem}.ipb-rank{padding:.55rem}}
</style>
<div class="ip-page"><section class="ip-page-wrap">
 <div class="ip-blog-head">
  <div><span class="ip-eyebrow2">Blog</span><h1>{{ $title }}</h1>
  <p class="ip-page-sub">Tech news, reviews and guides from InnoPark IT.</p></div>
  <form method="GET" class="ip-search">
   <input name="search" value="{{ request('search') }}" placeholder="Search posts…" class="ip-in" aria-label="Search posts">
   <button class="ip-btn2 ip-btn2-p">Search</button>
  </form>
 </div>
 <div class="ip-chips">
  <a href="{{ route('blog.index') }}" class="ip-chip {{ request()->routeIs('blog.index') ? 'on' : '' }}">All</a>
  @foreach($categories as $cat)
  <a href="{{ route('blog.category',$cat->slug) }}" class="ip-chip {{ request()->routeIs('blog.category') && request()->route('slug')===$cat->slug ? 'on' : '' }}">{{ $cat->name }}</a>
  @endforeach
 </div>

 @if(!empty($enhanced))
  @if($breaking->isNotEmpty())
  <div class="ipb-ticker"><b>Breaking</b><div class="track">
   @foreach($breaking as $bp)<a href="{{ route('blog.show',$bp->slug) }}">{{ $bp->title }}</a>@endforeach
  </div></div>
  @endif

  @if($sliderPosts->isNotEmpty())
  <div class="ipb-slider" id="ipbSlider">
   @foreach($sliderPosts as $i=>$sp)
   <div class="ipb-slide {{ $i===0?'on':'' }}">
    @if($sp->imageUrl())<img src="{{ $sp->imageUrl() }}" alt="{{ $sp->image_description ?? $sp->title }}" {{ $i>0?'loading=lazy':'' }}>@endif
    <div class="ov">
     @if($sp->category)<span class="cat">{{ $sp->category->name }}</span>@endif
     <h2><a href="{{ route('blog.show',$sp->slug) }}">{{ $sp->title }}</a></h2>
     <p>By {{ $sp->author?->name ?? 'InnoPark IT' }} · {{ optional($sp->published_at)->format('M j, Y') }} · {{ number_format($sp->pageviews) }} views</p>
    </div>
   </div>
   @endforeach
   @if($sliderPosts->count()>1)
   <button class="ipb-arrow" style="left:.8rem" id="ipbPrev" aria-label="Previous">‹</button>
   <button class="ipb-arrow" style="right:.8rem" id="ipbNext" aria-label="Next">›</button>
   <div class="ipb-dots" id="ipbDots">
    @foreach($sliderPosts as $i=>$sp)<button class="{{ $i===0?'on':'' }}" aria-label="Slide {{ $i+1 }}"></button>@endforeach
   </div>
   @endif
  </div>
  <script>
  (function(){var s=document.querySelectorAll('#ipbSlider .ipb-slide'),d=document.querySelectorAll('#ipbDots button');
  if(s.length<2)return;var i=0,t;
  function go(n){i=(n+s.length)%s.length;s.forEach(function(x,k){x.classList.toggle('on',k===i)});
   d.forEach(function(x,k){x.classList.toggle('on',k===i)});}
  function auto(){clearInterval(t);t=setInterval(function(){go(i+1)},5000);}
  document.getElementById('ipbNext').onclick=function(){go(i+1);auto();};
  document.getElementById('ipbPrev').onclick=function(){go(i-1);auto();};
  d.forEach(function(b,k){b.onclick=function(){go(k);auto();};});
  var el=document.getElementById('ipbSlider'),sx=null;
  el.addEventListener('touchstart',function(e){sx=e.touches[0].clientX},{passive:true});
  el.addEventListener('touchend',function(e){if(sx===null)return;var dx=e.changedTouches[0].clientX-sx;
   if(Math.abs(dx)>40){go(i+(dx<0?1:-1));auto();}sx=null;},{passive:true});
  el.addEventListener('mouseenter',function(){clearInterval(t)});
  el.addEventListener('mouseleave',auto);auto();})();
  </script>
  @endif
 @endif

 <x-ad-space :space-key="$adPrefix.'-top'" />
 <div class="ip-blog-grid">
  <div style="min-width:0">
   @if(!empty($enhanced))<h2 style="font-size:1.35rem;font-weight:800;margin:.4rem 0 1rem;color:#0f172a">Latest Posts</h2>@endif
   @if($posts->isEmpty())
   <div class="ip-pcard ip-empty">No posts found. Try another search or category.</div>
   @else
   <div class="ip-posts">
    @foreach($posts as $post)@include('frontend.post-card')@endforeach
   </div>
   <div style="margin-top:1.6rem;overflow-x:auto">{{ $posts->links() }}</div>
   @endif
  </div>
  @include('frontend.blog.sidebar')
 </div>
 <x-ad-space :space-key="$adPrefix.'-bottom'" />

 @if(!empty($enhanced))
  @if($breaking->isNotEmpty())
  <section class="ipb-sec" id="breaking"><h2>🔴 Breaking News</h2>
   <div class="ipb-grid4">@foreach($breaking->take(4) as $post)@include('frontend.post-card')@endforeach</div>
  </section>
  @endif

  @if($featured->isNotEmpty())
  <section class="ipb-sec" id="featured"><h2>⭐ Featured Posts</h2>
   <div class="ipb-grid4">@foreach($featured->take(4) as $post)@include('frontend.post-card')@endforeach</div>
  </section>
  @endif

  <section class="ipb-sec" id="most-read"><h2>🔥 Most Read</h2>
   <div class="ipb-tabs" id="ipbMrTabs">
    <button class="on" data-t="all">All Time</button><button data-t="week">This Week</button><button data-t="today">Today</button>
   </div>
   @foreach(['all','week','today'] as $key)
   <div class="ipb-mr" data-p="{{ $key }}" style="{{ $key!=='all'?'display:none':'' }}">
    @forelse($mostRead[$key] as $i=>$mp)
    <div class="ipb-rank"><span class="n">{{ $i+1 }}</span>
     <div><a href="{{ route('blog.show',$mp->slug) }}">{{ $mp->title }}</a>
     <small>{{ number_format($mp->real_views ?? $mp->pageviews) }} views · {{ optional($mp->published_at)->format('M j, Y') }}</small></div>
    </div>
    @empty<p style="color:#64748b">No posts in this period yet.</p>@endforelse
   </div>
   @endforeach
   <script>
   document.querySelectorAll('#ipbMrTabs button').forEach(function(b){b.onclick=function(){
    document.querySelectorAll('#ipbMrTabs button').forEach(function(x){x.classList.remove('on')});
    b.classList.add('on');
    document.querySelectorAll('.ipb-mr').forEach(function(p){p.style.display=p.dataset.p===b.dataset.t?'':'none';});
   };});
   </script>
  </section>

  @foreach($categorySections as $cat)
  <section class="ipb-sec"><h2>{{ $cat->name }}
   <a href="{{ route('blog.category',$cat->slug) }}" style="font-size:.85rem;color:#2563eb;text-decoration:none">View all →</a></h2>
   <div class="ipb-grid4">@foreach($cat->sectionPosts as $post)@include('frontend.post-card')@endforeach</div>
  </section>
  @endforeach

  @if($authors->isNotEmpty())
  <section class="ipb-sec"><h2>✍️ Our Writers</h2>
   <div class="ipb-grid4">
    @foreach($authors as $a)
    <div class="ipb-author"><div class="av">{{ strtoupper(substr($a->name,0,1)) }}</div>
     <a href="{{ route('blog.author',$a->id) }}">{{ $a->name }}</a>
     <small>{{ $a->expertise ?: 'Writer' }} · {{ $a->posts_count }} posts</small>
    </div>
    @endforeach
   </div>
  </section>
  @endif

  <section class="ipb-sec">
   <div class="ipb-writer">
    <div><h2>Become a Writer ✍️</h2>
    <p>Love technology? Write for InnoPark IT, build your author profile and reach readers in the US, UK, Australia and beyond.</p></div>
    <a href="{{ route('writer.apply') }}">Apply Now</a>
   </div>
  </section>
 @endif
</section></div>
@endsection
