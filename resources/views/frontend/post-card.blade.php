<article class="card overflow-hidden flex flex-col hover:shadow-lg transition">
 @if($post->imageUrl())<a href="{{ route('blog.show',$post->slug) }}"><img src="{{ $post->imageUrl() }}" alt="{{ $post->image_description ?? $post->title }}" class="w-full aspect-video object-cover" loading="lazy"></a>@endif
 <div class="p-5 flex flex-col gap-2 flex-1">
  @if($post->category)<a href="{{ route('blog.category',$post->category->slug) }}" class="badge w-fit">{{ $post->subcategory?->name ?? $post->category->name }}</a>@endif
  <h3 class="font-bold text-lg leading-snug"><a href="{{ route('blog.show',$post->slug) }}" class="hover:text-sky-700 dark:text-sky-400">{{ $post->title }}</a></h3>
  @if($post->summary)<p class="text-sm text-slate-500 dark:text-slate-400 line-clamp-3">{{ $post->summary }}</p>@endif
  <p class="mt-auto pt-2 text-xs text-slate-600 dark:text-slate-400">By <span class="font-medium text-slate-700 dark:text-slate-300">{{ $post->author?->name ?? 'InnoPark IT' }}</span>
   · {{ optional($post->published_at)->format('M j, Y') }} · {{ number_format($post->pageviews) }} views</p>
 </div>
</article>
