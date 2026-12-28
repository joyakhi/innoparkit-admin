<aside class="space-y-6">
 <div class="card p-5">
  <h3 class="font-bold mb-3">Categories</h3>
  <ul class="space-y-1.5 text-sm">
   @foreach($categories as $cat)
   <li><a href="{{ route('blog.category',$cat->slug) }}" class="hover:text-sky-700 dark:text-sky-400 font-medium">{{ $cat->name }}</a>
    @if($cat->children->isNotEmpty())
    <ul class="ml-4 mt-1 space-y-1 text-slate-500 dark:text-slate-400">
     @foreach($cat->children as $sub)<li><a href="{{ route('blog.category',$sub->slug) }}" class="hover:text-sky-700 dark:text-sky-400">{{ $sub->name }}</a></li>@endforeach
    </ul>@endif</li>
   @endforeach
  </ul>
 </div>
 <x-ad-space space-key="sidebar-1" />
 <div class="card p-5">
  <h3 class="font-bold mb-3">Popular Posts</h3>
  <ul class="space-y-3">
   @foreach($popular as $p)
   <li class="flex gap-3">
    @if($p->imageUrl())<img src="{{ $p->imageUrl() }}" alt="" class="w-16 h-12 rounded-lg object-cover shrink-0">@endif
    <div><a href="{{ route('blog.show',$p->slug) }}" class="text-sm font-medium leading-snug hover:text-sky-700 dark:text-sky-400">{{ $p->title }}</a>
    <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">{{ optional($p->published_at)->format('M j, Y') }} · {{ number_format($p->pageviews) }} views</p></div>
   </li>
   @endforeach
  </ul>
 </div>
 <x-ad-space space-key="sidebar-2" />
</aside>
