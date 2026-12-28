{{-- Magazine-style secondary nav for blog/article/category/tag/author pages.
     Visibility + order controlled from Admin → Homepage Sections → Blog Navigation. --}}
@php
 $navOn = \App\Models\Setting::get('blog_nav_enabled','1') !== '0';
 $navCats = collect();
 $navBreaking = collect();
 try {
  $navCats = \App\Models\Category::topLevel()->orderBy('sort_order')->get();
  if (\Illuminate\Support\Facades\Schema::hasColumn('posts','is_breaking'))
   $navBreaking = \App\Models\Post::published()->where('is_breaking',true)
    ->latest('published_at')->take(6)->get();
 } catch (\Throwable) {}
 $order = array_filter(array_map('trim', explode(',',
  \App\Models\Setting::get('blog_nav_order','categories,featured,breaking,most_read,writer'))));
 if (!$order) $order = ['categories','featured','breaking','most_read','writer'];
@endphp
@if($navOn)
<style>
.ipb-nav{background:#0f172a;color:#fff;position:sticky!important;top:var(--ip-header-h,65px);z-index:55;visibility:visible;transform:none;transition:top .35s ease;box-shadow:0 2px 10px rgba(2,6,23,.25)}
.ipb-nav-in{max-width:1240px;margin:0 auto;padding:.35rem 1rem 0;display:flex;align-items:center;gap:.4rem;flex-wrap:wrap;overflow:visible}
.ipb-nav .brand{font-weight:800;color:#fff;text-decoration:none;padding:.7rem .4rem .7rem 0;white-space:nowrap;flex:none}
.ipb-nav .brand span{color:#38bdf8}
/* Links take their own full-width row and wrap — never truncated.
   (Previously one nowrap scroll row with hidden scrollbar cut links off
   after 'Social' at desktop width with no visible way to reach them.) */
.ipb-nav .links{display:flex;gap:.15rem;flex-wrap:wrap;flex:1 1 100%;order:3;min-width:0;align-items:center;padding-bottom:.35rem}
.ipb-nav .links a{color:#cbd5e1;text-decoration:none;font-weight:600;font-size:.88rem;padding:.7rem .65rem;white-space:nowrap;border-bottom:3px solid transparent}
.ipb-nav .links a:hover,.ipb-nav .links a.on{color:#fff;border-bottom-color:#38bdf8}
.ipb-nav .links a.hot{color:#fca5a5}
.ipb-nav form{display:flex;align-items:center;gap:.3rem;flex:none;order:2}
.ipb-nav .ip-user,.ipb-nav .ip-guest-links{order:2;margin-left:auto;align-self:center}
.ipb-nav .ip-user{display:flex;align-items:center;height:40px;max-height:40px}
.ipb-nav input{background:#1e293b;border:1px solid #334155;color:#fff;border-radius:999px;padding:.35rem .8rem;font-size:.85rem;width:9rem}
.ipb-nav input::placeholder{color:#94a3b8}
.ipb-nav .ipb-search-btn{background:#2563eb;color:#fff;border:0;border-radius:999px;padding:.4rem .8rem;cursor:pointer;font-weight:700;height:40px;max-height:40px;flex:none;display:inline-flex;align-items:center;justify-content:center;line-height:1}
.ipb-nav-ticker{background:#dc2626;color:#fff}
.ipb-nav-ticker .in{max-width:1240px;margin:0 auto;padding:.4rem 1rem;display:flex;gap:1rem;align-items:center;overflow:hidden}
.ipb-nav-ticker b{background:#fff;color:#dc2626;padding:.1rem .55rem;border-radius:999px;font-size:.72rem;text-transform:uppercase;white-space:nowrap;flex:none;position:relative;z-index:2}
/* Breaking marquee: single line, moves continuously, never stacks.
   List is duplicated once; track shifts -50% for a seamless loop. */
.ipb-nav-ticker .viewport{flex:1;min-width:0;overflow:hidden;
 -webkit-mask-image:linear-gradient(90deg,transparent,#000 1.2rem,#000 calc(100% - 1.2rem),transparent);
 mask-image:linear-gradient(90deg,transparent,#000 1.2rem,#000 calc(100% - 1.2rem),transparent)}
.ipb-nav-ticker .track{display:flex;flex-wrap:nowrap;width:max-content;animation:ipTickerMove 36s linear infinite;will-change:transform}
.ipb-nav-ticker .set{display:flex;flex-wrap:nowrap;gap:2.2rem;padding-right:2.2rem;flex:none;align-items:center}
.ipb-nav-ticker a{color:#fff;text-decoration:none;font-weight:600;font-size:.88rem;white-space:nowrap;flex:none;line-height:1.5}
.ipb-nav-ticker a::before{content:"•";margin-right:.6rem;opacity:.75}
.ipb-nav-ticker:hover .track,.ipb-nav-ticker:focus-within .track,
.ipb-nav-ticker:active .track{animation-play-state:paused}
@keyframes ipTickerMove{from{transform:translateX(0)}to{transform:translateX(-50%)}}
@media(prefers-reduced-motion:reduce){
 .ipb-nav-ticker .track{animation:none}
 .ipb-nav-ticker .viewport{overflow-x:auto;scrollbar-width:none;-webkit-mask-image:none;mask-image:none}
 .ipb-nav-ticker .set[aria-hidden="true"]{display:none}}
@media(max-width:640px){.ipb-nav input{width:6.5rem}.ipb-nav .brand{font-size:.92rem}
.ipb-nav .links{flex-wrap:nowrap;overflow-x:auto;-webkit-overflow-scrolling:touch;scrollbar-width:thin;padding-bottom:.55rem}
.ipb-nav .links a{padding:.55rem .55rem;font-size:.84rem;flex:none}}
html.ip-header-hidden .ipb-nav{top:0!important;position:sticky!important;visibility:visible!important;transform:none!important;opacity:1!important}
</style>
<div class="ipb-nav"><div class="ipb-nav-in">
 <a class="brand" href="{{ route('blog.index') }}">InnoPark <span>News</span></a>
 <nav class="links">
  @foreach($order as $item)
   @if($item==='categories')
    @foreach($navCats as $cat)
    <a href="{{ route('blog.category',$cat->slug) }}" class="{{ request()->routeIs('blog.category') && request()->route('slug')===$cat->slug ? 'on':'' }}">{{ $cat->name }}</a>
    @endforeach
   @elseif($item==='featured' && \App\Models\Setting::get('blog_nav_featured','1')!=='0')
    <a href="{{ route('blog.index') }}#featured">⭐ Featured</a>
   @elseif($item==='breaking' && \App\Models\Setting::get('blog_nav_breaking','1')!=='0')
    <a href="{{ route('blog.index') }}#breaking" class="hot">🔴 Breaking</a>
   @elseif($item==='most_read' && \App\Models\Setting::get('blog_nav_most_read','1')!=='0')
    <a href="{{ route('blog.index') }}#most-read">🔥 Most Read</a>
   @elseif($item==='writer' && \App\Models\Setting::get('blog_nav_writer','1')!=='0')
    <a href="{{ route('writer.apply') }}" class="{{ request()->routeIs('writer.apply')?'on':'' }}">✍️ Become a Writer</a>
   @endif
  @endforeach
  @foreach(\App\Models\Menu::items('blog') as $mi)
   @unless(in_array($mi->url,['/blog#featured','/blog#breaking','/blog#most-read','/become-a-writer']))
   <a href="{{ str_starts_with($mi->url,'http') ? $mi->url : url($mi->url) }}">{{ $mi->label }}</a>
   @endunless
  @endforeach
 </nav>
 @include('frontend.user-status')
 @if(\App\Models\Setting::get('blog_nav_search','1')!=='0')
 <form method="GET" action="{{ route('blog.index') }}">
  <input name="search" value="{{ request('search') }}" placeholder="Search…" aria-label="Search posts">
  <button type="submit" class="ipb-search-btn" aria-label="Search">🔍</button>
 </form>
 @endif
</div></div>
@if($navBreaking->isNotEmpty() && \App\Models\Setting::get('blog_nav_breaking','1')!=='0')
<div class="ipb-nav-ticker" id="breaking" aria-label="Breaking news"><div class="in"><b>Breaking</b>
 <div class="viewport"><div class="track" style="animation-duration:{{ max(20, $navBreaking->count() * 9) }}s">
  @for($copy=0;$copy<2;$copy++)
  <div class="set" @if($copy===1)aria-hidden="true"@endif>
   @foreach($navBreaking as $bp)<a href="{{ route('blog.show',$bp->slug) }}" @if($copy===1)tabindex="-1"@endif>{{ $bp->title }}</a>@endforeach
  </div>
  @endfor
 </div></div>
</div></div>
@endif
@endif
