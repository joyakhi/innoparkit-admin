@extends('frontend.layout')
@section('title',$post->title)
@section('meta_description',$post->summary ?? $post->title)
@section('content')
@include('frontend.blog.nav')
@php $metaKeywords = $post->keywords; @endphp
<div class="ip-page"><section class="ip-page-wrap">
 <nav class="ip-crumbs"><a href="{{ route('home') }}">Home</a><span>/</span>
  <a href="{{ route('blog.index') }}">Blog</a>
  @if($post->category)<span>/</span><a href="{{ route('blog.category',$post->category->slug) }}">{{ $post->category->name }}</a>@endif</nav>
 <x-ad-space space-key="post-details-top" />
 <div class="ip-blog-grid">
  <article class="ip-pcard ip-article">
   @if($post->category)<a href="{{ route('blog.category',$post->category->slug) }}" class="ip-tag2">{{ $post->subcategory?->name ?? $post->category->name }}</a>@endif
   <h1>{{ $post->title }}</h1>
   @if($post->summary)<p class="sum">{{ $post->summary }}</p>@endif
   <div class="ip-byline">
    <span class="ip-avatar">{{ strtoupper(substr($post->author?->name ?? 'I',0,1)) }}</span>
    <span>By <b style="color:var(--ink)">{{ $post->author?->name ?? 'InnoPark IT' }}</b><br>
    {{ optional($post->published_at)->format('F j, Y') }} · {{ number_format($post->pageviews) }} views</span>
    <span class="ip-share">
     <a target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}">Facebook</a>
     <a target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}">X</a>
     <a target="_blank" rel="noopener" href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}">LinkedIn</a>
    </span>
   </div>
   @php
    $galleryPhotos = collect();
    if ($post->imageUrl()) $galleryPhotos->push(['url'=>$post->imageUrl(),'caption'=>$post->image_description]);
    foreach ($post->photos ?? [] as $ph) $galleryPhotos->push(['url'=>$ph->url(),'caption'=>$ph->caption]);
   @endphp
   @if($galleryPhotos->isNotEmpty())
   <style>
   .ip-gallery{margin:0 0 1.4rem}
   .ip-gallery-main{position:relative;border-radius:1rem;overflow:hidden;background:#020617}
   .ip-gallery-main img{width:100%;aspect-ratio:16/9;object-fit:cover;display:block;cursor:zoom-in}
   .ip-gallery-cap{color:var(--mut);font-size:.88rem;margin:.55rem 0 0;text-align:center}
   .ip-gallery-arrow{position:absolute;top:50%;transform:translateY(-50%);z-index:3;width:42px;height:42px;border-radius:50%;border:1px solid rgba(255,255,255,.4);background:rgba(2,6,23,.55);color:#fff;font-size:1.25rem;cursor:pointer;display:flex;align-items:center;justify-content:center}
   .ip-gallery-arrow:hover{background:rgba(2,132,199,.8)}
   .ip-gallery-count{position:absolute;right:.7rem;bottom:.7rem;z-index:3;background:rgba(2,6,23,.65);color:#fff;font-size:.78rem;font-weight:700;padding:.2rem .6rem;border-radius:999px}
   .ip-thumbs{display:flex;gap:.55rem;margin-top:.65rem;overflow-x:auto;padding-bottom:.3rem;-webkit-overflow-scrolling:touch}
   .ip-thumb{flex:none;width:86px;height:58px;border-radius:.65rem;overflow:hidden;border:3px solid transparent;padding:0;cursor:pointer;background:none}
   .ip-thumb img{width:100%;height:100%;object-fit:cover;display:block}
   .ip-thumb.active{border-color:#0284c7}
   @media(max-width:639px){.ip-thumb{width:68px;height:46px}.ip-gallery-arrow{width:36px;height:36px}}
   .ip-lightbox{display:none;position:fixed;inset:0;z-index:90;background:rgba(2,6,23,.94);align-items:center;justify-content:center;padding:1rem}
   .ip-lightbox.open{display:flex}
   .ip-lightbox img{max-width:100%;max-height:88vh;border-radius:.8rem}
   .ip-lightbox button{position:absolute;top:1rem;right:1rem;width:44px;height:44px;border-radius:50%;border:none;background:rgba(255,255,255,.15);color:#fff;font-size:1.3rem;cursor:pointer}
   </style>
   <figure class="ip-gallery" id="postGallery" style="margin-left:0;margin-right:0">
    <div class="ip-gallery-main">
     <img id="galleryMain" src="{{ $galleryPhotos[0]['url'] }}" alt="{{ $galleryPhotos[0]['caption'] ?? $post->title }}">
     @if($galleryPhotos->count()>1)
     <button type="button" class="ip-gallery-arrow" id="galleryPrev" style="left:.6rem" aria-label="Previous photo">‹</button>
     <button type="button" class="ip-gallery-arrow" id="galleryNext" style="right:.6rem" aria-label="Next photo">›</button>
     <span class="ip-gallery-count"><span id="galleryNow">1</span> / {{ $galleryPhotos->count() }}</span>
     @endif
    </div>
    <figcaption class="ip-gallery-cap" id="galleryCap">{{ $galleryPhotos[0]['caption'] ?? '' }}</figcaption>
    @if($galleryPhotos->count()>1)
    <div class="ip-thumbs">
     @foreach($galleryPhotos as $i=>$gp)
     <button type="button" class="ip-thumb {{ $i===0?'active':'' }}" data-gallery-thumb="{{ $i }}"
      data-url="{{ $gp['url'] }}" data-caption="{{ $gp['caption'] ?? '' }}" aria-label="Photo {{ $i+1 }}">
      <img src="{{ $gp['url'] }}" alt="{{ $gp['caption'] ?? '' }}" loading="lazy"></button>
     @endforeach
    </div>
    @endif
   </figure>
   <div class="ip-lightbox" id="galleryLightbox"><button type="button" aria-label="Close">✕</button><img src="" alt=""></div>
   <script>
   (function(){
    var thumbs=[].slice.call(document.querySelectorAll('[data-gallery-thumb]')),
        main=document.getElementById('galleryMain'),cap=document.getElementById('galleryCap'),
        now=document.getElementById('galleryNow'),i=0;
    function show(n){
     if(!thumbs.length)return;
     i=(n+thumbs.length)%thumbs.length;
     main.src=thumbs[i].dataset.url;cap.textContent=thumbs[i].dataset.caption||'';
     if(now)now.textContent=i+1;
     thumbs.forEach(function(t,k){t.classList.toggle('active',k===i);});
     thumbs[i].scrollIntoView({block:'nearest',inline:'center',behavior:'smooth'});
    }
    thumbs.forEach(function(t,k){t.addEventListener('click',function(){show(k);});});
    var prev=document.getElementById('galleryPrev'),next=document.getElementById('galleryNext');
    if(prev)prev.addEventListener('click',function(){show(i-1);});
    if(next)next.addEventListener('click',function(){show(i+1);});
    var lb=document.getElementById('galleryLightbox');
    main.addEventListener('click',function(){lb.querySelector('img').src=main.src;lb.classList.add('open');});
    lb.addEventListener('click',function(){lb.classList.remove('open');});
    var tx=null,gal=document.getElementById('postGallery');
    gal.addEventListener('touchstart',function(e){tx=e.touches[0].clientX;},{passive:true});
    gal.addEventListener('touchend',function(e){if(tx===null)return;
     var dx=e.changedTouches[0].clientX-tx;if(Math.abs(dx)>45)show(i+(dx<0?1:-1));tx=null;},{passive:true});
   })();
   </script>
   @endif
   <div class="article-content">{!! $content !!}</div>
   @if($post->tags->isNotEmpty())
   <div class="ip-tags">
    <span style="font-size:.9rem;font-weight:700;color:var(--ink)">Tags:</span>
    @foreach($post->tags as $tag)<a href="{{ route('blog.tag',$tag->slug) }}" class="ip-tag2">#{{ $tag->name }}</a>@endforeach
   </div>
   @endif
   {{-- ===== Reactions + Comments (Joy) ===== --}}
   <style>
   .ip-react{margin-top:1.8rem;padding:1.1rem;border:1px solid var(--line);border-radius:1.1rem;background:var(--soft,#f8fafc)}
   .dark .ip-react{background:#0b1226}
   .ip-react h2,.ip-comments h2{font-size:1.1rem;font-weight:800;margin:0 0 .8rem;color:var(--ink)}
   .ip-react-row{display:flex;flex-wrap:wrap;gap:.5rem}
   .ip-react-btn{display:inline-flex;align-items:center;gap:.4rem;padding:.5rem .95rem;border-radius:999px;border:1px solid var(--line);background:var(--card,#fff);color:var(--ink);font-weight:700;font-size:.92rem;cursor:pointer;min-height:42px;transition:all .2s}
   .dark .ip-react-btn{background:#0f172a}
   .ip-react-btn:hover{border-color:#38bdf8;transform:translateY(-1px)}
   .ip-react-btn.mine{background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff;border-color:transparent}
   .ip-react-btn .n{font-size:.85rem;opacity:.85}
   .ip-comments{margin-top:1.8rem;padding-top:1.2rem;border-top:1px solid var(--line)}
   .ip-comment{display:flex;gap:.75rem;padding:1rem 0;border-bottom:1px solid var(--line)}
   .ip-comment .av{width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,#0284c7,#6366f1);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;flex:none}
   .ip-comment .who{font-weight:800;color:var(--ink);font-size:.95rem}
   .ip-comment .when{color:var(--mut);font-size:.8rem}
   .ip-comment .body{color:var(--ink);line-height:1.65;margin:.3rem 0 0;font-size:.96rem;overflow-wrap:anywhere}
   .ip-replies{margin-left:2.2rem;border-left:2px solid var(--line);padding-left:1rem}
   @media(max-width:639px){.ip-replies{margin-left:.6rem;padding-left:.7rem}.ip-comment{gap:.55rem}.ip-comment .av{width:34px;height:34px}}
   .ip-cform{margin-top:1.2rem;display:grid;gap:.7rem}
   .ip-cform .row{display:grid;gap:.7rem}
   @media(min-width:640px){.ip-cform .row{grid-template-columns:1fr 1fr}}
   .ip-cform input,.ip-cform textarea{width:100%;box-sizing:border-box;padding:.75rem .95rem;border-radius:.85rem;border:1px solid var(--line);background:var(--card,#fff);color:var(--ink);font-size:.96rem}
   .dark .ip-cform input,.dark .ip-cform textarea{background:#0f172a}
   .ip-cform button{justify-self:start}
   .ip-reply-btn{background:none;border:none;color:#0284c7;font-weight:700;font-size:.85rem;cursor:pointer;padding:.3rem 0}
   .dark .ip-reply-btn{color:#38bdf8}
   </style>

   @if(\App\Models\Setting::get('reactions_enabled','1')==='1')
   <div class="ip-react" id="reactions">
    <h2>How did this article make you feel?</h2>
    <div class="ip-react-row">
     @foreach(\App\Models\Reaction::$types as $type=>$emoji)
     <form method="POST" action="{{ route('blog.react',$post->slug) }}" class="ip-react-form" style="margin:0">
      @csrf<input type="hidden" name="type" value="{{ $type }}">
      <button type="submit" class="ip-react-btn {{ $myReaction===$type?'mine':'' }}" data-type="{{ $type }}"
       aria-pressed="{{ $myReaction===$type?'true':'false' }}">{{ $emoji }} {{ ucfirst($type) }}
       <span class="n" data-count>{{ $reactionCounts[$type] ?? 0 }}</span></button>
     </form>
     @endforeach
    </div>
   </div>
   <script>
   document.querySelectorAll('.ip-react-form').forEach(function(f){
    f.addEventListener('submit',function(e){
     e.preventDefault();
     fetch(f.action,{method:'POST',headers:{'X-CSRF-TOKEN':f.querySelector('[name=_token]').value,
      'Accept':'application/json','Content-Type':'application/x-www-form-urlencoded'},
      body:new URLSearchParams(new FormData(f))})
     .then(function(r){return r.json();})
     .then(function(d){
      document.querySelectorAll('.ip-react-btn').forEach(function(b){
       b.querySelector('[data-count]').textContent=d.counts[b.dataset.type]||0;
       b.classList.toggle('mine',d.mine===b.dataset.type);
       b.setAttribute('aria-pressed',d.mine===b.dataset.type?'true':'false');});
     }).catch(function(){f.submit();});
    });});
   </script>
   @endif

   @if(\App\Models\Setting::get('comments_enabled','1')==='1')
   <div class="ip-comments" id="comments">
    <h2>Comments ({{ $commentCount }})</h2>
    @if(session('success'))<p style="color:#059669;font-weight:700;margin:.5rem 0">{{ session('success') }}</p>@endif
    @forelse($comments as $comment)
     <div class="ip-comment">
      <span class="av">{{ strtoupper(substr($comment->name,0,1)) }}</span>
      <div style="flex:1;min-width:0">
       <span class="who">{{ $comment->name }}</span>
       <span class="when"> · {{ $comment->created_at->diffForHumans() }}</span>
       <p class="body">{{ $comment->body }}</p>
       <button type="button" class="ip-reply-btn" data-reply="{{ $comment->id }}" data-name="{{ $comment->name }}">↩ Reply</button>
       @if($comment->replies->isNotEmpty())
       <div class="ip-replies">
        @foreach($comment->replies as $reply)
        <div class="ip-comment" style="border-bottom:none;padding:.7rem 0">
         <span class="av">{{ strtoupper(substr($reply->name,0,1)) }}</span>
         <div style="flex:1;min-width:0">
          <span class="who">{{ $reply->name }}</span>
          <span class="when"> · {{ $reply->created_at->diffForHumans() }}</span>
          <p class="body">{{ $reply->body }}</p>
         </div>
        </div>
        @endforeach
       </div>
       @endif
      </div>
     </div>
    @empty
     <p style="color:var(--mut)">No comments yet — be the first to share your thoughts.</p>
    @endforelse

    <form method="POST" action="{{ route('blog.comments.store',$post->slug) }}" class="ip-cform" id="commentForm">
     @csrf
     <input type="hidden" name="parent_id" id="commentParent" value="">
     <div style="position:absolute;left:-9999px" aria-hidden="true">
      <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
     <p id="replyingTo" style="display:none;margin:0;font-weight:700;color:#0369a1"></p>
     <div class="row">
      <input name="name" value="{{ old('name') }}" required maxlength="80" placeholder="Your name *">
      <input name="email" type="email" value="{{ old('email') }}" maxlength="160" placeholder="Email (optional, not shown)">
     </div>
     <textarea name="body" required minlength="2" maxlength="2000" rows="4" placeholder="Write your comment…">{{ old('body') }}</textarea>
     @error('body')<p style="color:#e11d48;margin:0">{{ $message }}</p>@enderror
     @error('name')<p style="color:#e11d48;margin:0">{{ $message }}</p>@enderror
     <button class="ip-btn2 ip-btn2-p" type="submit">Post Comment</button>
     <p style="color:var(--mut);font-size:.82rem;margin:0">Comments are moderated — yours may appear after approval.</p>
    </form>
    <script>
    document.querySelectorAll('[data-reply]').forEach(function(b){
     b.addEventListener('click',function(){
      document.getElementById('commentParent').value=b.dataset.reply;
      var note=document.getElementById('replyingTo');
      note.textContent='Replying to '+b.dataset.name+' — write below ↓';
      note.style.display='block';
      document.getElementById('commentForm').scrollIntoView({behavior:'smooth',block:'center'});
     });});
    </script>
   </div>
   @endif

   @if(\App\Models\Setting::get('facebook_comments_enabled','0')==='1')
   <div style="margin-top:1.8rem;padding-top:1.2rem;border-top:1px solid var(--line)">
    <h2 style="font-size:1.1rem;font-weight:800;margin:0 0 .8rem;color:var(--ink)">Comments</h2>
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous"
     src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v19.0{{ \App\Models\Setting::get('facebook_app_id') ? '&appId='.\App\Models\Setting::get('facebook_app_id') : '' }}"></script>
    <div class="fb-comments" data-href="{{ url()->current() }}" data-width="100%" data-numposts="10"></div>
   </div>
   @endif
  </article>
  @include('frontend.blog.sidebar')
 </div>
 <x-ad-space space-key="post-details-bottom" />
 @if(!empty($recommended) && $recommended->isNotEmpty())
 <h2 style="font-size:1.5rem;font-weight:800;margin:2.2rem 0 1.1rem;color:var(--ink)">⭐ Recommended Posts</h2>
 <div class="ip-posts">
  @foreach($recommended as $post)@include('frontend.post-card')@endforeach
 </div>
 @endif
 @if($related->isNotEmpty())
 <h2 style="font-size:1.5rem;font-weight:800;margin:2.2rem 0 1.1rem;color:var(--ink)">Related Posts</h2>
 <div class="ip-posts" style="grid-template-columns:repeat(auto-fill,minmax(min(100%,19rem),1fr))">
  @foreach($related as $post)@include('frontend.post-card')@endforeach
 </div>
 @endif
</section></div>
@endsection
