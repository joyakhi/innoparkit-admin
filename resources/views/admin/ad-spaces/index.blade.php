@extends('layouts.app')
@section('title','Ad Spaces')
@section('content')
<h1 class="text-2xl font-extrabold mb-5">Ad Spaces</h1>
<div class="card p-6 space-y-5 max-w-4xl">
 <div class="grid sm:grid-cols-2 gap-4">
  <div><label class="label" for="language">Settings Language</label>
   <select id="language" class="input"><option>English</option></select></div>
  <div><label class="label" for="spaceSelect">Select Ad Space</label>
   <select id="spaceSelect" class="input" onchange="location.href='{{ route('admin.ad-spaces.index') }}?space='+this.value">
    @foreach($spaces as $s)<option value="{{ $s->key }}" @selected($selected && $s->id===$selected->id)>{{ $s->name }}</option>@endforeach
   </select></div>
 </div>
 @if($selected)
 <p class="text-sm text-slate-600 dark:text-slate-400">For each banner choose <strong>one</strong> option only: <strong>Option A</strong> — paste Ad Code, <em>or</em> <strong>Option B</strong> — Ad URL + image. Saving one option automatically clears the other. Choose <strong>None</strong> to show no ad.</p>
 @if($errors->any())<div role="alert" style="background:#fff1f2;border:1px solid #fda4af;color:#9f1239;border-radius:.8rem;padding:.8rem 1rem;font-weight:600">
  Ad not saved: {{ $errors->first() }}</div>@endif
 <form method="POST" novalidate enctype="multipart/form-data" action="{{ route('admin.ad-spaces.update',$selected) }}" class="space-y-6">
  @csrf @method('PUT')
  @foreach([['desktop','Desktop Banner (displayed on screens larger than 992px)'],['mobile','Mobile Banner (displayed on screens smaller than 992px)']] as [$device,$heading])
  <fieldset class="border border-slate-200 dark:border-slate-800 rounded-2xl p-5 space-y-4" data-ad-banner="{{ $device }}">
   <legend class="font-bold px-2">{{ $heading }}</legend>
   <div>
    <label class="label">Ad Size (image will be cropped/resized to exactly this)</label>
    <div class="flex items-center gap-2 max-w-xs">
     <input type="number" name="{{ $device }}_width" value="{{ old($device.'_width',$selected->{$device.'_width'}) }}" class="input" placeholder="Width" data-ad-width>
     <span class="text-slate-400">×</span>
     <input type="number" name="{{ $device }}_height" value="{{ old($device.'_height',$selected->{$device.'_height'}) }}" class="input" placeholder="Height" data-ad-height>
    </div>
   </div>
   @php $mode = old($device.'_mode', trim((string)$selected->{$device.'_code'})!=='' ? 'code' : ($selected->{$device.'_image'} ? 'image' : 'none')); @endphp
   <div class="adm-mode" data-mode-box="code">
    <label class="adm-mode-head"><input type="radio" name="{{ $device }}_mode" value="code" data-mode-radio @checked($mode==='code')>
     Option A — Only Ad Code <span class="badge">image + URL will be cleared</span></label>
    <label class="label" for="{{ $device }}_code">Ad Code</label>
    <textarea id="{{ $device }}_code" name="{{ $device }}_code" rows="5" class="input font-mono text-xs" placeholder="Paste ad script / HTML code here — no URL or image needed">{{ old($device.'_code',$selected->{$device.'_code'}) }}</textarea>
   </div>
   <div class="adm-mode" data-mode-box="image">
    <label class="adm-mode-head"><input type="radio" name="{{ $device }}_mode" value="image" data-mode-radio @checked($mode==='image')>
     Option B — Only Image + URL <span class="badge">ad code will be cleared</span></label>
    <div><label class="label" for="{{ $device }}_url">Ad URL</label>
     <input id="{{ $device }}_url" type="text" inputmode="url" name="{{ $device }}_url" value="{{ old($device.'_url',$selected->{$device.'_url'}) }}" class="input" placeholder="https://example.com"></div>
    <div><label class="label" for="{{ $device }}_image">Select Image</label>
     <input id="{{ $device }}_image" type="file" name="{{ $device }}_image" accept="image/*" class="input" data-ad-file></div>
    <div class="grid sm:grid-cols-2 gap-3">
     <div><label class="label" for="{{ $device }}_fit">Image Fit</label>
      <select id="{{ $device }}_fit" name="{{ $device }}_fit" class="input" data-ad-fit>
       <option value="crop" selected>Crop to fill (centre / drag to position)</option>
       <option value="contain">Contain whole image (pad empty space)</option>
      </select></div>
     <div><label class="label" for="{{ $device }}_zoom">Zoom</label>
      <input id="{{ $device }}_zoom" type="range" min="1" max="3" step="0.01" value="1" class="w-full" data-ad-zoom></div>
    </div>
    <div>
     <p class="label">Final banner preview — drag image to position, zoom to crop</p>
     <div class="rounded-lg border border-dashed border-slate-300 dark:border-slate-700 bg-[repeating-conic-gradient(#e2e8f0_0%_25%,#f8fafc_0%_50%)] bg-[length:16px_16px] p-2 overflow-hidden">
      <canvas data-ad-canvas @if($selected->{$device.'_image'}) data-existing="{{ \App\Models\AdSpace::imageUrl($selected->{$device.'_image'}) }}" @endif
       style="display:block;margin:0 auto;max-width:100%;height:auto;touch-action:none;cursor:grab;background:#fff"></canvas>
      <p class="text-xs text-center text-slate-500 mt-1" data-ad-preview-note>No image yet — choose an image to preview the exact banner.</p>
     </div>
    </div>
    @if($selected->{$device.'_image'})
    <div style="display:flex;align-items:center;gap:.8rem;flex-wrap:wrap">
     <img src="{{ \App\Models\AdSpace::imageUrl($selected->{$device.'_image'}) }}" alt="Current ad image" style="max-width:220px;max-height:90px;object-fit:contain;border:1px solid var(--adm-line);border-radius:.6rem">
     <label class="adm-check" style="color:#e11d48"><input type="checkbox" name="{{ $device }}_remove_image" value="1" data-remove-image> Remove image</label>
    </div>
    @endif
    <input type="hidden" name="{{ $device }}_crop_x" value="" data-ad-crop-x>
    <input type="hidden" name="{{ $device }}_crop_y" value="" data-ad-crop-y>
    <input type="hidden" name="{{ $device }}_crop_w" value="" data-ad-crop-w>
    <input type="hidden" name="{{ $device }}_crop_h" value="" data-ad-crop-h>
   </div>
   <div class="adm-mode" data-mode-box="none">
    <label class="adm-mode-head"><input type="radio" name="{{ $device }}_mode" value="none" data-mode-radio @checked($mode==='none')>
     None — show no ad <span class="badge badge-rose">clears code, image &amp; URL</span></label>
   </div>
  </fieldset>
  @endforeach
  <button class="btn btn-primary !px-6 !py-3">Save Changes</button>
 </form>
 @endif
</div>
<div class="card p-6 mt-6 max-w-4xl">
 <h2 class="font-bold text-lg">AdSense Activation Code</h2>
 <p class="text-sm text-slate-600 dark:text-slate-400 mt-1 mb-4">These codes will be added to the footer of the site.</p>
 <form method="POST" action="{{ route('admin.ad-spaces.adsense') }}" class="space-y-4">
  @csrf @method('PUT')
  <textarea name="adsense_activation_code" rows="5" class="input font-mono text-xs" placeholder="Paste AdSense activation code here">{{ old('adsense_activation_code',$adsenseCode) }}</textarea>
  <button class="btn btn-primary !px-6 !py-3">Save Changes</button>
 </form>
</div>
<script>
document.querySelectorAll('[data-ad-banner]').forEach(function(root){
 var radios=root.querySelectorAll('[data-mode-radio]');
 function paintMode(){
  var cur=root.querySelector('[data-mode-radio]:checked');
  root.querySelectorAll('[data-mode-box]').forEach(function(box){
   var on=cur&&box.dataset.modeBox===cur.value;
   box.classList.toggle('on',!!on);box.classList.toggle('off',!on);});
 }
 radios.forEach(function(r){r.addEventListener('change',paintMode);});paintMode();
 var rm=root.querySelector('[data-remove-image]');
 if(rm)rm.addEventListener('change',function(){
  var canvas=root.querySelector('[data-ad-canvas]');
  if(rm.checked&&canvas){canvas.dataset.existing='';var ctx=canvas.getContext('2d');ctx&&ctx.clearRect(0,0,canvas.width,canvas.height);}
 });
 var file=root.querySelector('[data-ad-file]'),canvas=root.querySelector('[data-ad-canvas]'),
     fit=root.querySelector('[data-ad-fit]'),zoom=root.querySelector('[data-ad-zoom]'),
     wIn=root.querySelector('[data-ad-width]'),hIn=root.querySelector('[data-ad-height]'),
     note=root.querySelector('[data-ad-preview-note]'),
     hx=root.querySelector('[data-ad-crop-x]'),hy=root.querySelector('[data-ad-crop-y]'),
     hw=root.querySelector('[data-ad-crop-w]'),hh=root.querySelector('[data-ad-crop-h]'),
     img=new Image(),loaded=false,panX=0,panY=0,drag=null;
 function size(){return{w:Math.max(1,parseInt(wIn.value)||728),h:Math.max(1,parseInt(hIn.value)||90)};}
 function draw(){
  var s=size();canvas.width=s.w;canvas.height=s.h;
  var ctx=canvas.getContext('2d');ctx.clearRect(0,0,s.w,s.h);
  ctx.fillStyle='#ffffff';ctx.fillRect(0,0,s.w,s.h);
  if(!loaded){hx.value=hy.value=hw.value=hh.value='';return;}
  var z=parseFloat(zoom.value)||1,base,scale,dw,dh,dx,dy;
  if(fit.value==='contain'){
   base=Math.min(s.w/img.naturalWidth,s.h/img.naturalHeight);scale=base*z;
   dw=img.naturalWidth*scale;dh=img.naturalHeight*scale;
   dx=(s.w-dw)/2+panX;dy=(s.h-dh)/2+panY;
   hx.value=0;hy.value=0;hw.value=1;hh.value=1;
  }else{
   base=Math.max(s.w/img.naturalWidth,s.h/img.naturalHeight);scale=base*z;
   dw=img.naturalWidth*scale;dh=img.naturalHeight*scale;
   dx=Math.min(0,Math.max(s.w-dw,(s.w-dw)/2+panX));
   dy=Math.min(0,Math.max(s.h-dh,(s.h-dh)/2+panY));
   panX=dx-(s.w-dw)/2;panY=dy-(s.h-dh)/2;
   hx.value=(-dx/scale/img.naturalWidth).toFixed(6);
   hy.value=(-dy/scale/img.naturalHeight).toFixed(6);
   hw.value=(s.w/scale/img.naturalWidth).toFixed(6);
   hh.value=(s.h/scale/img.naturalHeight).toFixed(6);
  }
  ctx.drawImage(img,dx,dy,dw,dh);
  note.textContent='Preview at exact size '+s.w+' × '+s.h+' px'+(fit.value==='crop'?' — drag to reposition.':' — whole image contained.');
 }
 function load(src){img.onload=function(){loaded=true;panX=panY=0;zoom.value=1;draw();};img.src=src;}
 file.addEventListener('change',function(){if(file.files[0])load(URL.createObjectURL(file.files[0]));});
 [fit,zoom,wIn,hIn].forEach(function(el){el.addEventListener('input',draw);el.addEventListener('change',draw);});
 canvas.addEventListener('pointerdown',function(e){drag={x:e.clientX,y:e.clientY,px:panX,py:panY};canvas.setPointerCapture(e.pointerId);canvas.style.cursor='grabbing';});
 canvas.addEventListener('pointermove',function(e){if(!drag)return;var r=canvas.getBoundingClientRect(),k=canvas.width/Math.max(1,r.width);
  panX=drag.px+(e.clientX-drag.x)*k;panY=drag.py+(e.clientY-drag.y)*k;draw();});
 ['pointerup','pointercancel'].forEach(function(ev){canvas.addEventListener(ev,function(){drag=null;canvas.style.cursor='grab';});});
 if(canvas.dataset.existing)load(canvas.dataset.existing);else draw();
});
</script>
@endsection
