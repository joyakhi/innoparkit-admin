@extends('layouts.app')
@section('title',$post->exists ? 'Edit Post' : 'Add Post')
@section('content')
<div class="adm-head"><div><h1>{{ $post->exists ? 'Edit Post' : 'Add Post' }}</h1>
<p>Title, summary, content, category, tags, featured image + more photos — like the current Innopark admin.</p></div>
<a href="{{ route('admin.posts.index') }}" class="btn btn-ghost">← All Posts</a></div>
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
     <option value="draft" @selected(old('status',$post->status)==='draft')>Draft</option>
     <option value="pending" @selected(old('status',$post->status)==='pending')>Pending Review</option>
     <option value="scheduled" @selected(old('status',$post->status)==='scheduled')>Scheduled</option></select>
    <label class="adm-label" for="scheduled_at" style="margin-top:.6rem">Schedule publish at</label>
    <input id="scheduled_at" type="datetime-local" name="scheduled_at" class="input"
     value="{{ old('scheduled_at', optional($post->scheduled_at)->format('Y-m-d\TH:i')) }}">
    <p class="adm-hint">With status “Scheduled”, the post auto-publishes at this time.</p>
    @if(auth()->user()->hasRole('Writer') && !auth()->user()->hasAnyRole(['Super Admin','Admin','Editor']))
    <p class="adm-hint">Writers: posts are saved as Draft or Pending Review. An editor approves and publishes.</p>@endif</div>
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
   <input type="hidden" name="featured_media_id" id="featuredMediaId" value="">
   <div><label class="label" for="featured_image">Upload New Image</label>
    <input id="featured_image" type="file" name="featured_image" accept="image/*,.heic,.heif,.tiff,.bmp,.avif" class="input">
    <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Any image type: jpg, png, gif, webp, svg, avif, bmp, tiff, heic (max 20MB). Uploads are saved to the Gallery.</p>
    @error('featured_image')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
   <button type="button" class="btn btn-ghost w-full justify-center" data-open-picker="featured">
    🖼 Choose from Gallery (previously used images)</button>
   <div><label class="label" for="image_description">Image Description</label>
    <input id="image_description" name="image_description" value="{{ old('image_description',$post->image_description) }}" class="input" placeholder="Short factual description"></div>
  </div>
  <div class="card p-5 space-y-4">
   <h2 class="font-bold">Add More Photos</h2>
   <p class="text-xs text-slate-600 dark:text-slate-400">Extra photos show as a thumbnail gallery under the main image on the article page. Drag order with ↑ ↓, add a caption for each.</p>
   <div id="existingPhotos" class="space-y-3">
    @foreach($post->photos ?? [] as $photo)
    <div class="photo-row" data-photo-row style="border:1px solid var(--adm-line);border-radius:.9rem;padding:.7rem">
     <div style="display:flex;gap:.7rem;align-items:center">
      <img src="{{ $photo->url() }}" alt="" style="width:72px;height:52px;object-fit:cover;border-radius:.6rem;flex:none">
      <input name="existing_photos[{{ $photo->id }}][caption]" value="{{ $photo->caption }}" class="input" placeholder="Caption / alt text">
     </div>
     <div style="display:flex;gap:.5rem;align-items:center;margin-top:.6rem;flex-wrap:wrap">
      <label class="label" style="margin:0">Order</label>
      <input type="number" name="existing_photos[{{ $photo->id }}][sort_order]" value="{{ $photo->sort_order }}" class="input" data-sort style="width:80px">
      <button type="button" class="btn btn-ghost btn-sm" data-move="-1">↑</button>
      <button type="button" class="btn btn-ghost btn-sm" data-move="1">↓</button>
      <label class="adm-check" style="color:#e11d48;margin-left:auto"><input type="checkbox" name="existing_photos[{{ $photo->id }}][remove]" value="1"> Remove</label>
     </div>
    </div>
    @endforeach
   </div>
   <div id="newPhotos" class="space-y-3"></div>
   <div style="display:flex;gap:.6rem;flex-wrap:wrap">
    <button type="button" id="addPhotoBtn" class="btn btn-primary btn-sm">+ Add Photo (upload)</button>
    <button type="button" class="btn btn-ghost btn-sm" data-open-picker="photos">🖼 Pick from Gallery</button>
   </div>
  </div>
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

{{-- Media gallery picker modal --}}
<div id="pickerModal" style="display:none;position:fixed;inset:0;z-index:80;background:rgba(2,6,23,.65);padding:1rem;overflow-y:auto">
    @unless(auth()->user()->hasRole('Writer') && !auth()->user()->hasAnyRole(['Super Admin','Admin','Editor']))
   <div class="card"><div class="card-body adm-form">
    <h3 style="margin:0">Blog Placement</h3>
    <label class="adm-check"><input type="checkbox" name="is_slider" value="1" @checked(old('is_slider',$post->is_slider))> Slider Post <span class="adm-hint">(blog page top slider)</span></label>
    <label class="adm-check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$post->is_featured))> Featured Post</label>
    <label class="adm-check"><input type="checkbox" name="is_breaking" value="1" @checked(old('is_breaking',$post->is_breaking))> Breaking News</label>
    <label class="adm-check"><input type="checkbox" name="is_recommended" value="1" @checked(old('is_recommended',$post->is_recommended))> Recommended Post <span class="adm-hint">(article page section)</span></label>
   </div></div>
   @endunless
<div class="card" style="max-width:880px;margin:2rem auto;padding:1.3rem">
  <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap">
   <h2 class="adm-section-title" style="flex:1">Choose from Gallery</h2>
   <button type="button" id="pickerClose" class="btn btn-ghost btn-sm">✕ Close</button>
  </div>
  <div style="display:flex;gap:.6rem;flex-wrap:wrap;margin:1rem 0">
   <input id="pickerSearch" class="input" placeholder="Search previously used images…" style="flex:2;min-width:200px">
   <label class="btn btn-primary btn-sm" style="cursor:pointer">⬆ Upload New
    <input type="file" id="pickerUpload" accept="image/*,.heic,.heif,.tiff,.bmp,.avif" style="display:none"></label>
  </div>
  <p id="pickerMsg" class="adm-hint"></p>
  <div id="pickerGrid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,150px),1fr));gap:.8rem"></div>
 </div>
</div>
<script>
(function(){
 var modal=document.getElementById('pickerModal'),grid=document.getElementById('pickerGrid'),
     search=document.getElementById('pickerSearch'),msg=document.getElementById('pickerMsg'),
     target='featured',timer=null;
 function open(t){target=t;modal.style.display='block';load('');}
 function close(){modal.style.display='none';}
 document.querySelectorAll('[data-open-picker]').forEach(function(b){
  b.addEventListener('click',function(){open(b.dataset.openPicker);});});
 document.getElementById('pickerClose').addEventListener('click',close);
 modal.addEventListener('click',function(e){if(e.target===modal)close();});
 function load(q){
  msg.textContent='Loading images…';
  fetch('{{ route('admin.gallery.picker') }}?search='+encodeURIComponent(q),
   {headers:{'Accept':'application/json'}})
  .then(function(r){return r.json();})
  .then(function(d){
   msg.textContent=d.items.length?d.items.length+' images — click to select':'No images found. Upload a new one above.';
   grid.innerHTML='';
   d.items.forEach(function(item){
    var cell=document.createElement('button');cell.type='button';
    cell.style.cssText='border:2px solid var(--adm-line);border-radius:.9rem;overflow:hidden;padding:0;background:var(--adm-card);cursor:pointer;text-align:left';
    cell.innerHTML='<img src="'+item.url+'" alt="" loading="lazy" style="width:100%;aspect-ratio:4/3;object-fit:cover;display:block">'
     +'<span style="display:block;padding:.45rem .6rem;font-size:.78rem;font-weight:600;color:var(--adm-ink);overflow:hidden;text-overflow:ellipsis;white-space:nowrap">'
     +(item.caption||item.name||'')+'</span>';
    cell.addEventListener('click',function(){pick(item);});
    grid.appendChild(cell);
   });
  }).catch(function(){msg.textContent='Could not load gallery. Try again.';});
 }
 search.addEventListener('input',function(){clearTimeout(timer);
  timer=setTimeout(function(){load(search.value);},300);});
 function pick(item){
  if(target==='featured'){
   document.getElementById('featuredMediaId').value=item.id;
   var img=document.getElementById('imagePreview');
   img.src=item.url;img.classList.remove('hidden');
   var desc=document.getElementById('image_description');
   if(item.caption&&!desc.value)desc.value=item.caption;
   close();
  }else{
   addGalleryPhoto(item);
   msg.textContent='Added ✓ — pick more or close.';
  }
 }
 document.getElementById('pickerUpload').addEventListener('change',function(e){
  var f=e.target.files[0];if(!f)return;
  var fd=new FormData();fd.append('image',f);
  msg.textContent='Uploading…';
  fetch('{{ route('admin.gallery.store') }}',{method:'POST',
   headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},body:fd})
  .then(function(r){return r.json();})
  .then(function(d){if(d.item){pick(d.item);load(search.value);}else msg.textContent='Upload failed.';})
  .catch(function(){msg.textContent='Upload failed — check image type/size (max 20MB).';});
  e.target.value='';
 });
 /* More photos rows */
 var newBox=document.getElementById('newPhotos');
 function rowHtml(inner){
  var row=document.createElement('div');row.dataset.photoRow='';
  row.style.cssText='border:1px solid var(--adm-line);border-radius:.9rem;padding:.7rem';
  row.innerHTML=inner;return row;
 }
 document.getElementById('addPhotoBtn').addEventListener('click',function(){
  var row=rowHtml('<div style="display:flex;gap:.7rem;align-items:center;flex-wrap:wrap">'
   +'<input type="file" name="new_photo_files[]" accept="image/*,.heic,.heif,.tiff,.bmp,.avif" class="input" style="flex:2;min-width:180px">'
   +'<input name="new_photo_captions[]" class="input" placeholder="Caption / alt text" style="flex:2;min-width:160px">'
   +'<button type="button" class="btn btn-danger btn-sm" data-remove-row>Remove</button></div>');
  newBox.appendChild(row);bindRow(row);
 });
 function addGalleryPhoto(item){
  var row=rowHtml('<div style="display:flex;gap:.7rem;align-items:center">'
   +'<img src="'+item.url+'" alt="" style="width:72px;height:52px;object-fit:cover;border-radius:.6rem;flex:none">'
   +'<input type="hidden" name="gallery_photo_ids[]" value="'+item.id+'">'
   +'<input name="gallery_photo_captions[]" class="input" placeholder="Caption / alt text" value="'+(item.caption?item.caption.replace(/"/g,'&quot;'):'')+'">'
   +'<button type="button" class="btn btn-danger btn-sm" data-remove-row>Remove</button></div>');
  newBox.appendChild(row);bindRow(row);
 }
 function bindRow(row){
  var rm=row.querySelector('[data-remove-row]');
  if(rm)rm.addEventListener('click',function(){row.remove();});
 }
 document.querySelectorAll('[data-move]').forEach(function(b){
  b.addEventListener('click',function(){
   var row=b.closest('[data-photo-row]'),dir=parseInt(b.dataset.move);
   var sib=dir<0?row.previousElementSibling:row.nextElementSibling;
   if(!sib)return;
   if(dir<0)row.parentNode.insertBefore(row,sib);else row.parentNode.insertBefore(sib,row);
   document.querySelectorAll('#existingPhotos [data-sort]').forEach(function(inp,i){inp.value=i;});
  });});
})();
</script>

@endsection
