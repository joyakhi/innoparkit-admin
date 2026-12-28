<article class="ip-pcard ip-pcard-post {{ $cardClass ?? '' }}">
 <a class="ip-card-media" href="{{ route('blog.show',$post->slug) }}" aria-label="{{ $post->title }}">
  @if($post->imageUrl())<img src="{{ $post->imageUrl() }}" alt="{{ $post->image_description ?? $post->title }}" loading="lazy">
  @else<span class="ip-card-placeholder" aria-hidden="true">InnoPark News</span>@endif
 </a>
 <div class="ip-post-in2">
  @if($post->category)<a href="{{ route('blog.category',$post->category->slug) }}" class="ip-tag2">{{ $post->subcategory?->name ?? $post->category->name }}</a>
  @else<span class="ip-tag2 ip-tag2-empty" aria-hidden="true">&nbsp;</span>@endif
  <h3><a href="{{ route('blog.show',$post->slug) }}">{{ $post->title }}</a></h3>
  @if($post->summary)<p class="ip-card-summary">{{ \Illuminate\Support\Str::limit($post->summary,130) }}</p>@endif
  <p class="ip-meta2"><span class="ip-meta-author">By <b>{{ $post->author?->name ?? 'InnoPark IT' }}</b> · </span><span>{{ optional($post->published_at)->format('M j, Y') }} · {{ number_format($post->pageviews) }} views</span></p>
 </div>
</article>
