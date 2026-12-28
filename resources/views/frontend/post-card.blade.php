<article class="ip-pcard ip-pcard-post">
 @if($post->imageUrl())<a href="{{ route('blog.show',$post->slug) }}"><img src="{{ $post->imageUrl() }}" alt="{{ $post->image_description ?? $post->title }}" loading="lazy"></a>@endif
 <div class="ip-post-in2">
  @if($post->category)<a href="{{ route('blog.category',$post->category->slug) }}" class="ip-tag2">{{ $post->subcategory?->name ?? $post->category->name }}</a>@endif
  <h3><a href="{{ route('blog.show',$post->slug) }}">{{ $post->title }}</a></h3>
  @if($post->summary)<p>{{ \Illuminate\Support\Str::limit($post->summary,130) }}</p>@endif
  <p class="ip-meta2">By <b>{{ $post->author?->name ?? 'InnoPark IT' }}</b> · {{ optional($post->published_at)->format('M j, Y') }} · {{ number_format($post->pageviews) }} views</p>
 </div>
</article>
