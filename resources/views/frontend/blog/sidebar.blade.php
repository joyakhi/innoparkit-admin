<aside class="ip-side">
 <div class="ip-pcard">
  <h3>Categories</h3>
  <ul class="ip-cat-list">
   @foreach($categories as $cat)
   <li><a href="{{ route('blog.category',$cat->slug) }}">{{ $cat->name }}</a>
    @if($cat->children->isNotEmpty())
    <ul>@foreach($cat->children as $sub)<li><a href="{{ route('blog.category',$sub->slug) }}">{{ $sub->name }}</a></li>@endforeach</ul>
    @endif</li>
   @endforeach
  </ul>
 </div>
 <x-ad-space space-key="sidebar-1" />
 <div class="ip-pcard">
  <h3>Popular Posts</h3>
  <div class="ip-pop">
   @foreach($popular as $p)
   <a href="{{ route('blog.show',$p->slug) }}">
    @if($p->imageUrl())<img src="{{ $p->imageUrl() }}" alt="" loading="lazy">@endif
    <span><b>{{ $p->title }}</b><span>{{ optional($p->published_at)->format('M j, Y') }} · {{ number_format($p->pageviews) }} views</span></span>
   </a>
   @endforeach
  </div>
 </div>
 <x-ad-space space-key="sidebar-2" />
</aside>
