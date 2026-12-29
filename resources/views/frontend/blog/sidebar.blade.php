<aside class="ip-side">
 @php $widgets = \App\Models\Widget::ordered(); @endphp
 @if($widgets->isEmpty())
  <div class="ip-pcard"><h3>Categories</h3>
   <ul class="ip-cat-list">@foreach($categories as $cat)
   <li><a href="{{ route('blog.category',$cat->slug) }}">{{ $cat->name }}</a></li>@endforeach</ul></div>
  <x-ad-space space-key="sidebar-1" />
  <div class="ip-pcard"><h3>Popular Posts</h3><div class="ip-pop">
   @foreach($popular as $p)<a href="{{ route('blog.show',$p->slug) }}">
    @if($p->imageUrl())<img src="{{ $p->imageUrl() }}" alt="" loading="lazy">@endif
    <span><b>{{ $p->title }}</b><span>{{ number_format($p->pageviews) }} views</span></span></a>@endforeach
  </div></div>
  <x-ad-space space-key="sidebar-2" />
 @else
  @foreach($widgets as $w)
   @if($w->key==='categories')
   <div class="ip-pcard"><h3>{{ $w->title }}</h3>
    <ul class="ip-cat-list">
     @foreach($categories as $cat)
     <li><a href="{{ route('blog.category',$cat->slug) }}">{{ $cat->name }}</a>
      @if($cat->children->isNotEmpty())
      <ul>@foreach($cat->children as $sub)<li><a href="{{ route('blog.category',$sub->slug) }}">{{ $sub->name }}</a></li>@endforeach</ul>
      @endif</li>
     @endforeach
    </ul></div>
   <x-ad-space space-key="sidebar-1" />
   @elseif($w->key==='popular')
   <div class="ip-pcard"><h3>{{ $w->title }}</h3><div class="ip-pop">
     @foreach($popular as $p)
     <a href="{{ route('blog.show',$p->slug) }}">
      @if($p->imageUrl())<img src="{{ $p->imageUrl() }}" alt="" loading="lazy">@endif
      <span><b>{{ $p->title }}</b><span>{{ optional($p->published_at)->format('M j, Y') }} · {{ number_format($p->pageviews) }} views</span></span>
     </a>@endforeach
    </div></div>
   <x-ad-space space-key="sidebar-2" />
   @elseif($w->key==='poll')
   @include('frontend.poll',['pollWhere'=>'blog'])
   @elseif($w->key==='newsletter')
   <div class="ip-pcard"><h3>{{ $w->title }}</h3>
    <p style="color:#64748b;font-size:.9rem">Get the best tech stories in your inbox.</p>
    <form method="POST" action="{{ route('newsletter.subscribe') }}" style="display:flex;gap:.4rem">
     @csrf<input type="email" name="email" required placeholder="Your email" class="ip-in" style="flex:1;min-width:0">
     <button class="ip-btn2 ip-btn2-p">Join</button></form></div>
   @elseif($w->key==='tags')
   @php try { $sideTags=\App\Models\Tag::withCount('posts')->orderByDesc('posts_count')->take(14)->get(); } catch (\Throwable) { $sideTags=collect(); } @endphp
   @if($sideTags->isNotEmpty())
   <div class="ip-pcard"><h3>{{ $w->title }}</h3>
    <div style="display:flex;flex-wrap:wrap;gap:.4rem">
     @foreach($sideTags as $t)<a href="{{ route('blog.tag',$t->slug) }}" class="ip-chip">#{{ $t->name }}</a>@endforeach
    </div></div>
   @endif
   @elseif($w->key==='writer_cta')
   <div class="ip-pcard ip-writer-cta" style="background:linear-gradient(135deg,#1e3a8a,#7c3aed);color:#fff">
    <h3 style="color:#fff">{{ $w->title }} ✍️</h3>
    <p style="color:#dbeafe;font-size:.92rem">Write for InnoPark IT and earn rewards from your readers.</p>
    <a href="{{ route('writer.apply') }}" style="background:#fff;color:#1e3a8a;font-weight:800;padding:.55rem 1.1rem;border-radius:.6rem;text-decoration:none;display:inline-block">Apply Now</a>
   </div>
   @endif
  @endforeach
 @endif
</aside>
