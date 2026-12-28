@extends('layouts.app')
@section('title',$post->exists ? 'Edit Post' : 'Add Post')
@section('content')
<h1 class="text-2xl font-extrabold mb-5">{{ $post->exists ? 'Edit Post' : 'Add Post' }}</h1>
<form method="POST" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.posts.update',$post) : route('admin.posts.store') }}" class="grid lg:grid-cols-[1fr,340px] gap-5 items-start">
 @csrf @if($post->exists)@method('PUT')@endif
 <div class="space-y-5">
  <div class="card p-5 space-y-4">
   <div><label class="label" for="title">Title *</label>
    <input id="title" name="title" value="{{ old('title',$post->title) }}" required class="input" placeholder="Post title">
    <p class="text-xs text-slate-600 dark:text-slate-400 mt-1"><span id="titleCount">0</span> characters (keep ≤ 45 for SEO title)</p>
    @error('title')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
   <div><label class="label" for="slug">Slug</label>
    <input id="slug" name="slug" value="{{ old('slug',$post->slug) }}" class="input" placeholder="auto-generated-from-title">
    @error('slug')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
   <div><label class="label" for="summary">Summary (Meta Description)</label>
    <textarea id="summary" name="summary" rows="3" class="input" placeholder="150–160 characters for search engines">{{ old('summary',$post->summary) }}</textarea>
    <p class="text-xs text-slate-600 dark:text-slate-400 mt-1"><span id="summaryCount">0</span> characters</p></div>
   <div>
    <div class="flex items-center justify-between mb-1">
     <label class="label !mb-0" for="content">Content</label>
     <div class="flex gap-1">
      <button type="button" id="visualBtn" class="btn btn-primary !py-1 !px-3 text-xs">Visual</button>
      <button type="button" id="sourceBtn" class="btn btn-ghost !py-1 !px-3 text-xs">Source Code</button>
     </div>
    </div>
    <div id="toolbar" class="flex flex-wrap gap-1 mb-2">
     @foreach([['bold','B'],['italic','I'],['underline','U'],['insertUnorderedList','• List'],['insertOrderedList','1. List'],['createLink','Link'],['insertImage','Image']] as [$cmd,$label])
     <button type="button" data-cmd="{{ $cmd }}" class="btn btn-ghost !py-1 !px-2.5 text-xs">{{ $label }}</button>
     @endforeach
     <button type="button" data-block="h2" class="btn btn-ghost !py-1 !px-2.5 text-xs">H2</button>
     <button type="button" data-block="h3" class="btn btn-ghost !py-1 !px-2.5 text-xs">H3</button>
     <button type="button" data-block="p" class="btn btn-ghost !py-1 !px-2.5 text-xs">Paragraph</button>
    </div>
    <div id="visualEditor" contenteditable="true" class="input article-content min-h-[380px] overflow-y-auto">{!! old('content',$post->content) !!}</div>
    <textarea id="content" name="content" rows="18" class="input font-mono text-xs hidden" placeholder="Paste full HTML here in Source Code mode">{{ old('content',$post->content) }}</textarea>
   </div>
   <div><label class="label" for="keywords">Keywords</label>
    <input id="keywords" name="keywords" value="{{ old('keywords',$post->keywords) }}" class="input" placeholder="keyword one, keyword two"></div>
  </div>
 </div>
 <div class="space-y-5">
  <div class="card p-5 space-y-4">
   <h2 class="font-bold">Publish</h2>
   <div><label class="label" for="status">Status</label>
    <select id="status" name="status" class="input">
     <option value="published" @selected(old('status',$post->status)==='published')>Published</option>
     <option value="draft" @selected(old('status',$post->status)==='draft')>Draft</option></select></div>
   <div><label class="label" for="author_id">Post Owner (Author)</label>
    <select id="author_id" name="author_id" class="input">
     @foreach($authors as $a)<option value="{{ $a->id }}" @selected(old('author_id',$post->author_id)==$a->id)>{{ $a->name }}</option>@endforeach
    </select></div>
   <button class="btn btn-primary w-full justify-center !py-3">{{ $post->exists ? 'Update Post' : 'Publish Post' }}</button>
   <a href="{{ route('admin.posts.index') }}" class="btn btn-ghost w-full justify-center">Cancel</a>
  </div>
  <div class="card p-5 space-y-4">
   <h2 class="font-bold">Category</h2>
   <div><label class="label" for="category_id">Category</label>
    <select id="category_id" name="category_id" class="input"><option value="">Select Category</option>
     @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id',$post->category_id)==$c->id)>{{ $c->name }}</option>@endforeach
    </select></div>
   <div><label class="label" for="subcategory_id">Subcategory</label>
    <select id="subcategory_id" name="subcategory_id" class="input"><option value="">Select Subcategory</option></select></div>
   <div><label class="label" for="tags">Tags</label>
    <input id="tags" name="tags" value="{{ old('tags',$post->exists ? $post->tags->pluck('name')->join(', ') : '') }}" class="input" placeholder="tag one, tag two" list="tagList">
    <datalist id="tagList">@foreach($allTags as $t)<option value="{{ $t }}">@endforeach</datalist>
    <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Comma separated. New tags are created automatically.</p></div>
  </div>
  <div class="card p-5 space-y-4">
   <h2 class="font-bold">Featured Image</h2>
   <img id="imagePreview" src="{{ $post->imageUrl() ?? '' }}" alt="" class="w-full aspect-video object-cover rounded-xl {{ $post->imageUrl() ? '' : 'hidden' }}">
   <div><label class="label" for="featured_image">Select Image</label>
    <input id="featured_image" type="file" name="featured_image" accept="image/*" class="input">
    @error('featured_image')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
   <div><label class="label" for="image_description">Image Description</label>
    <input id="image_description" name="image_description" value="{{ old('image_description',$post->image_description) }}" class="input" placeholder="Short factual description"></div>
  </div>
 </div>
</form>
<script>
const subcategories = @json($categories->mapWithKeys(fn($c)=>[$c->id=>$c->children->map(fn($s)=>['id'=>$s->id,'name'=>$s->name])]));
const catSel=document.getElementById('category_id'), subSel=document.getElementById('subcategory_id');
const currentSub = {{ (int) old('subcategory_id',$post->subcategory_id ?? 0) }};
function fillSubs(){ const list=subcategories[catSel.value]||[];
 subSel.innerHTML='<option value="">Select Subcategory</option>'+list.map(s=>`<option value="${s.id}" ${s.id===currentSub?'selected':''}>${s.name}</option>`).join(''); }
catSel.addEventListener('change',fillSubs); fillSubs();
const title=document.getElementById('title'),slug=document.getElementById('slug'),summary=document.getElementById('summary');
const count=(el,id)=>document.getElementById(id).textContent=el.value.length;
title.addEventListener('input',()=>{count(title,'titleCount');
 if(!slug.dataset.touched) slug.value=title.value.toLowerCase().trim().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'');});
slug.addEventListener('input',()=>slug.dataset.touched=1);
summary.addEventListener('input',()=>count(summary,'summaryCount'));
count(title,'titleCount'); count(summary,'summaryCount');
document.getElementById('featured_image').addEventListener('change',e=>{
 const f=e.target.files[0]; if(!f)return;
 const img=document.getElementById('imagePreview'); img.src=URL.createObjectURL(f); img.classList.remove('hidden');});
const visual=document.getElementById('visualEditor'), source=document.getElementById('content'),
 toolbar=document.getElementById('toolbar'), vBtn=document.getElementById('visualBtn'), sBtn=document.getElementById('sourceBtn');
let mode='visual';
function setMode(m){ if(m===mode)return;
 if(m==='source'){ source.value=visual.innerHTML; visual.classList.add('hidden'); toolbar.classList.add('hidden'); source.classList.remove('hidden'); }
 else { visual.innerHTML=source.value; source.classList.add('hidden'); visual.classList.remove('hidden'); toolbar.classList.remove('hidden'); }
 mode=m;
 vBtn.className='btn !py-1 !px-3 text-xs '+(m==='visual'?'btn-primary':'btn-ghost');
 sBtn.className='btn !py-1 !px-3 text-xs '+(m==='source'?'btn-primary':'btn-ghost'); }
vBtn.addEventListener('click',()=>setMode('visual'));
sBtn.addEventListener('click',()=>setMode('source'));
document.querySelectorAll('[data-cmd]').forEach(b=>b.addEventListener('click',()=>{
 const cmd=b.dataset.cmd;
 if(cmd==='createLink'||cmd==='insertImage'){ const url=prompt(cmd==='createLink'?'Link URL':'Image URL'); if(url)document.execCommand(cmd,false,url); }
 else document.execCommand(cmd,false,null);
 visual.focus(); }));
document.querySelectorAll('[data-block]').forEach(b=>b.addEventListener('click',()=>{
 document.execCommand('formatBlock',false,b.dataset.block); visual.focus(); }));
visual.closest('form').addEventListener('submit',()=>{ if(mode==='visual') source.value=visual.innerHTML; });
</script>
@endsection
