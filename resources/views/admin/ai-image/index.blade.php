@extends('layouts.app')
@section('title','AI Image Generator')
@section('content')
<div class="adm-head"><div><h1>AI Image Generator</h1>
<p>Describe an image and Gemini creates it. Generated images are saved to the Gallery — download them or set one as a post's featured image. Model: {{ $model }}.</p></div></div>

@if(!$enabled)
<div class="card p-5" style="margin-bottom:1.2rem;border:1px solid #fda4af;background:#fff1f2;color:#9f1239">
 <strong>AI Image Generator is disabled</strong> in <a href="{{ route('admin.settings.index',['tab'=>'ai']) }}" style="color:#9f1239;font-weight:700;text-decoration:underline">Settings → AI</a>. Turn it on to generate images.
</div>
@endif
@if(!$hasKey)
<div class="card p-5" style="margin-bottom:1.2rem;border:1px solid #fcd34d;background:#fffbeb;color:#92400e">
 <strong>No Gemini API key saved yet — generation is off.</strong>
 <ol style="margin:.6rem 0 0;padding-left:1.2rem;line-height:1.7">
  <li>Get a free key (no card needed): <a href="https://aistudio.google.com/apikey" target="_blank" rel="noopener" style="color:#92400e;font-weight:700;text-decoration:underline">aistudio.google.com/apikey</a></li>
  <li>Paste it in <a href="{{ route('admin.settings.index',['tab'=>'ai']) }}" style="color:#92400e;font-weight:700;text-decoration:underline">Settings → AI</a> and save.</li>
  <li>Come back here and generate.</li>
 </ol>
</div>
@endif

@can('ai-image.create')
<form method="POST" action="{{ route('admin.ai-image.generate') }}" class="card p-5" id="aiImageForm" style="margin-bottom:1.2rem">
 @csrf
 <div style="display:grid;gap:1rem">
  <div><label class="label">Prompt — describe the image</label>
   <textarea name="prompt" rows="3" required maxlength="2000" class="input"
    placeholder="e.g. A modern smartphone on a desk with a glowing blue software-update screen, realistic photo, soft daylight">{{ old('prompt',$prefillPrompt ?? '') }}</textarea>
   @error('prompt')<p class="adm-err">{{ $message }}</p>@enderror
   <p style="font-size:.8rem;color:var(--adm-mut);margin:.35rem 0 0">Tip: say the subject, style (realistic photo / illustration), lighting and mood. For blog featured images use 16:9.</p></div>
  <div style="display:flex;flex-wrap:wrap;gap:1rem;align-items:end">
   <div style="flex:1;min-width:150px"><label class="label">Aspect ratio</label>
    <select name="aspect" class="input">
     @foreach($aspects as $a)<option value="{{ $a }}" @selected(old('aspect','16:9')===$a)>{{ $a }}{{ $a==='16:9' ? ' — featured image' : ($a==='1:1' ? ' — square' : ($a==='9:16' ? ' — story/reel' : '')) }}</option>@endforeach
    </select></div>
   <div style="flex:1;min-width:120px"><label class="label">Size</label>
    <select name="size" class="input">
     @foreach($sizes as $s)<option value="{{ $s }}" @selected(old('size','1K')===$s)>{{ $s }}</option>@endforeach
    </select></div>
   <button class="btn btn-primary" id="aiGenerateBtn" @disabled(!$hasKey || !$enabled)
    style="min-height:48px;padding:.7rem 1.6rem">✨ Generate Image</button>
  </div>
  @if($dailyLimit>0)<p style="font-size:.8rem;color:var(--adm-mut);margin:0">Today: {{ $usedToday }} / {{ $dailyLimit }} images used (daily limit per user, set in Settings → AI).</p>@endif
 </div>
</form>
<script>
document.getElementById('aiImageForm')?.addEventListener('submit',function(){
 var b=document.getElementById('aiGenerateBtn');
 if(b){b.disabled=true;b.textContent='Generating… please wait (can take up to a minute)';}
});
</script>
@endcan

@if($generated)
<div class="card p-5" style="margin-bottom:1.2rem">
 <h2 style="margin:0 0 .8rem;font-size:1.05rem">Your generated image</h2>
 <img src="{{ $generated->url() }}" alt="{{ $generated->caption }}"
  style="width:100%;max-height:560px;object-fit:contain;border-radius:.9rem;background:var(--adm-soft);display:block">
 @if($generated->caption)<p style="font-size:.85rem;color:var(--adm-mut);margin:.6rem 0 0">{{ $generated->caption }}</p>@endif
 @include('admin.ai-image.actions',['item'=>$generated])
</div>
@endif

<h2 style="font-size:1.05rem;margin:0 0 .8rem">Recent AI images</h2>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,220px),1fr));gap:1rem">
@forelse($recent as $item)
 <div class="card" style="overflow:hidden">
  <img src="{{ $item->url() }}" alt="{{ $item->caption ?? $item->name }}" loading="lazy"
   style="width:100%;aspect-ratio:16/10;object-fit:cover;display:block;background:var(--adm-soft)">
  <div style="padding:.75rem">
   @if($item->caption)<p style="font-size:.8rem;color:var(--adm-mut);margin:0">{{ \Illuminate\Support\Str::limit($item->caption,90) }}</p>@endif
   <p style="font-size:.75rem;color:var(--adm-mut);margin:.35rem 0 0">{{ $item->created_at?->diffForHumans() }}@if($item->size) · {{ number_format($item->size/1024) }} KB @endif</p>
   @include('admin.ai-image.actions',['item'=>$item])
  </div>
 </div>
@empty
 <div class="card adm-empty" style="grid-column:1/-1">No AI images yet — write a prompt above and generate your first one.</div>
@endforelse
</div>
@endsection
