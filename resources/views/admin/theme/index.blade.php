@extends('layouts.app')
@section('title','Theme')
@section('content')
<div class="adm-head">
 <div><h1>Theme Control</h1>
 <p>Colours, gradients, fonts and styles for the whole site — frontend and admin. Changes apply on save.</p></div>
 <form method="POST" action="{{ route('admin.theme-control.reset') }}"
  onsubmit="return confirm('Reset theme to the default navy/sky look?')">@csrf
  <button class="btn btn-ghost" type="submit">↺ Reset to defaults</button></form>
</div>

@php
 $groups = [
  '🎨 Main colours' => [
   'primary_color' => ['Primary colour','Buttons, links, active menu'],
   'accent_color'  => ['Accent colour','Highlights, secondary accents'],
   'gradient_start'=> ['Gradient start','Button / footer gradient begins'],
   'gradient_end'  => ['Gradient end','Button / footer gradient ends'],
   'bg_light'      => ['Background (light)','Page background in light mode'],
   'bg_dark'       => ['Background (dark)','Page background in dark mode'],
   'text_color'    => ['Text colour','Main text in light mode'],
   'muted_text'    => ['Muted text','Secondary / hint text'],
   'card_bg'       => ['Card background','Cards and panels (light)'],
   'border_color'  => ['Border colour','Card and input borders'],
   'section_alt_bg'=> ['Alternate section bg','Soft / striped sections'],
  ],
  '🔗 Links & badges' => [
   'link_color' => ['Link colour','Normal links'],
   'link_hover' => ['Link hover','Link colour on hover'],
   'badge_bg'   => ['Badge background','Eyebrow / tag pills'],
   'badge_text' => ['Badge text','Text inside pills'],
  ],
  '🧭 Admin sidebar & topbar' => [
   'sidebar_bg'   => ['Sidebar background','Admin left menu'],
   'sidebar_text' => ['Sidebar text','Admin menu text'],
   'topbar_bg'    => ['Topbar background','Admin top bar'],
   'topbar_text'  => ['Topbar text','Admin top bar text'],
  ],
  '🌅 Hero slider' => [
   'hero_gradient_start' => ['Hero gradient start','Homepage slider tint begins'],
   'hero_gradient_end'   => ['Hero gradient end','Homepage slider tint ends'],
  ],
 ];
@endphp

<form method="POST" action="{{ route('admin.theme-control.update') }}" id="themeForm">
@csrf @method('PUT')
<div class="adm-grid adm-grid-2" style="align-items:start">
 <div style="display:grid;gap:1rem">
  <div class="card"><div class="card-body">
   <h2 class="adm-section-title">🎨 Preset palettes ({{ count($presets) }})</h2>
   <p class="adm-hint">One tap fills every colour below. Then press Save.</p>
   <div style="display:flex;flex-wrap:wrap;gap:.6rem;margin-top:.8rem">
    @foreach($presets as $preset)
    <button type="button" class="theme-preset" title="{{ $preset['name'] }}"
     data-colors='@json($preset['colors'])'
     style="display:flex;align-items:center;gap:.45rem;padding:.45rem .7rem;border-radius:.7rem;border:1px solid var(--adm-line);background:var(--adm-card);color:var(--adm-ink);cursor:pointer;font-weight:600;font-size:.83rem;min-height:40px">
     <span style="display:inline-flex"><i style="width:16px;height:16px;border-radius:50%;background:{{ $preset['colors']['primary_color'] }};display:block"></i><i style="width:16px;height:16px;border-radius:50%;background:{{ $preset['colors']['accent_color'] }};display:block;margin-left:-6px;border:2px solid var(--adm-card)"></i><i style="width:16px;height:16px;border-radius:50%;background:{{ $preset['colors']['hero_gradient_end'] }};display:block;margin-left:-6px;border:2px solid var(--adm-card)"></i></span>
     {{ $preset['name'] }}</button>
    @endforeach
   </div>
  </div></div>

  @foreach($groups as $groupTitle => $colors)
  <div class="card"><div class="card-body">
   <h2 class="adm-section-title">{{ $groupTitle }}</h2>
   <div class="adm-row adm-row-2" style="margin-top:.8rem">
    @foreach($colors as $key => [$label,$hint])
    <div>
     <label class="label" for="{{ $key }}">{{ $label }}</label>
     <div style="display:flex;gap:.5rem;align-items:center">
      <input type="color" id="{{ $key }}_picker" value="{{ old($key,$theme[$key]) }}"
       style="width:52px;height:44px;padding:2px;border:1px solid var(--adm-line);border-radius:.6rem;background:var(--adm-card);cursor:pointer;flex:none">
      <input type="text" name="{{ $key }}" id="{{ $key }}" class="input theme-hex"
       value="{{ old($key,$theme[$key]) }}" pattern="#[0-9a-fA-F]{6}" maxlength="7" required
       style="font-family:ui-monospace,monospace;text-transform:uppercase">
     </div>
     <p class="adm-hint">{{ $hint }}</p>
     @error($key)<p class="adm-err">{{ $message }}</p>@enderror
    </div>
    @endforeach
   </div>
  </div></div>
  @endforeach

  <div class="card"><div class="card-body">
   <h2 class="adm-section-title">🔤 Fonts</h2>
   <div class="adm-row adm-row-2" style="margin-top:.8rem">
    <div><label class="label" for="heading_font">Heading font</label>
     <select name="heading_font" id="heading_font" class="input">
      @foreach($fonts as $font)<option value="{{ $font }}" @selected(old('heading_font',$theme['heading_font'])===$font)>{{ $font }}</option>@endforeach
     </select>@error('heading_font')<p class="adm-err">{{ $message }}</p>@enderror</div>
    <div><label class="label" for="body_font">Body font</label>
     <select name="body_font" id="body_font" class="input">
      @foreach($fonts as $font)<option value="{{ $font }}" @selected(old('body_font',$theme['body_font'])===$font)>{{ $font }}</option>@endforeach
     </select>@error('body_font')<p class="adm-err">{{ $message }}</p>@enderror</div>
   </div>
   <p class="adm-hint">Google Fonts — loaded automatically on frontend and admin.</p>
  </div></div>

  <div class="card"><div class="card-body">
   <h2 class="adm-section-title">🧩 Style</h2>
   <div class="adm-row adm-row-2" style="margin-top:.8rem">
    <div><label class="label" for="border_radius">Border radius: <span id="radiusVal">{{ old('border_radius',$theme['border_radius']) }}</span>px</label>
     <input type="range" name="border_radius" id="border_radius" min="0" max="32" step="1"
      value="{{ old('border_radius',$theme['border_radius']) }}" style="width:100%;min-height:40px">
     <p class="adm-hint">Corners of cards, buttons and inputs (0 = square, 32 = very round).</p></div>
    <div><label class="label" for="logo_size">Logo size: <span id="logoVal">{{ old('logo_size',$theme['logo_size']) }}</span>px</label>
     <input type="range" name="logo_size" id="logo_size" min="24" max="72" step="2"
      value="{{ old('logo_size',$theme['logo_size']) }}" style="width:100%;min-height:40px">
     <p class="adm-hint">Header, footer and admin sidebar logo.</p></div>
    <div><label class="label" for="container_width">Container width: <span id="containerVal">{{ old('container_width',$theme['container_width']) }}</span>px</label>
     <input type="range" name="container_width" id="container_width" min="960" max="1600" step="20"
      value="{{ old('container_width',$theme['container_width']) }}" style="width:100%;min-height:40px">
     <p class="adm-hint">How wide the page content can grow on big screens.</p></div>
    <div><label class="label" for="button_style">Button style</label>
     <select name="button_style" id="button_style" class="input">
      @foreach(['gradient'=>'Gradient','solid'=>'Solid','outline'=>'Outline'] as $v=>$l)
      <option value="{{ $v }}" @selected(old('button_style',$theme['button_style'])===$v)>{{ $l }}</option>@endforeach
     </select></div>
    <div><label class="label" for="header_style">Header style</label>
     <select name="header_style" id="header_style" class="input">
      @foreach(['light'=>'Light','dark'=>'Dark','primary'=>'Primary colour'] as $v=>$l)
      <option value="{{ $v }}" @selected(old('header_style',$theme['header_style'])===$v)>{{ $l }}</option>@endforeach
     </select></div>
    <div><label class="label" for="footer_style">Footer style</label>
     <select name="footer_style" id="footer_style" class="input">
      @foreach(['dark'=>'Dark','light'=>'Light','primary'=>'Primary colour'] as $v=>$l)
      <option value="{{ $v }}" @selected(old('footer_style',$theme['footer_style'])===$v)>{{ $l }}</option>@endforeach
     </select></div>
    <div><label class="label" for="shadow_intensity">Shadow intensity</label>
     <select name="shadow_intensity" id="shadow_intensity" class="input">
      @foreach(['none'=>'None','soft'=>'Soft','medium'=>'Medium','strong'=>'Strong'] as $v=>$l)
      <option value="{{ $v }}" @selected(old('shadow_intensity',$theme['shadow_intensity'])===$v)>{{ $l }}</option>@endforeach
     </select></div>
    <div><label class="label" for="spacing_density">Spacing density</label>
     <select name="spacing_density" id="spacing_density" class="input">
      @foreach(['compact'=>'Compact','comfortable'=>'Comfortable','spacious'=>'Spacious'] as $v=>$l)
      <option value="{{ $v }}" @selected(old('spacing_density',$theme['spacing_density'])===$v)>{{ $l }}</option>@endforeach
     </select></div>
    <div><label class="label" for="animation">Animation</label>
     <select name="animation" id="animation" class="input">
      @foreach(['on'=>'On','off'=>'Off'] as $v=>$l)
      <option value="{{ $v }}" @selected(old('animation',$theme['animation'])===$v)>{{ $l }}</option>@endforeach
     </select>
     <p class="adm-hint">Off = no slide/fade motion anywhere.</p></div>
   </div>
  </div></div>
 </div>

 <div style="display:grid;gap:1rem;position:sticky;top:84px">
  <div class="card"><div class="card-body">
   <h2 class="adm-section-title">👁️ Live preview</h2>
   <p class="adm-hint">Updates as you change — nothing is saved until you press Save.</p>
   <div id="themePreview" style="margin-top:.9rem;border:1px solid var(--adm-line);border-radius:1rem;overflow:hidden">
    <div id="pvHeader" style="display:flex;align-items:center;gap:.6rem;padding:.7rem .9rem">
     <img id="pvLogo" src="{{ \App\Models\Setting::get('logo') ? asset('storage/'.\App\Models\Setting::get('logo')) : asset('images/logo.svg') }}" alt="" style="object-fit:contain">
     <strong id="pvBrand">InnoPark <span id="pvBrandAccent">IT</span></strong>
     <span style="margin-left:auto;font-size:.85rem;font-weight:600">Home&nbsp;&nbsp;Blog</span>
     <span id="pvQuote" style="font-size:.83rem;font-weight:700;padding:.45rem .8rem">Get a Quote</span>
    </div>
    <div id="pvHero" style="padding:1rem .9rem;color:#fff">
     <strong id="pvHeroTitle" style="font-size:1.15rem">Hero slider headline</strong>
     <div style="font-size:.85rem;opacity:.85;margin-top:.25rem">Hero gradient preview</div>
    </div>
    <div id="pvBody" style="padding:1.1rem .9rem">
     <h3 id="pvHeading" style="margin:0;font-size:1.45rem;line-height:1.2">Transforming your digital dreams</h3>
     <p id="pvText" style="margin:.55rem 0 .4rem;line-height:1.6;font-size:.94rem">Graphics design, video editing, web &amp; app development — body text preview.</p>
     <p id="pvMuted" style="margin:0 0 1rem;font-size:.86rem">Muted text · <a href="#" id="pvLink" onclick="return false" style="font-weight:700">a link</a></p>
     <div id="pvCard" style="padding:1rem;margin-bottom:1rem">
      <strong id="pvCardTitle">Latest article</strong>
      <p id="pvCardText" style="margin:.35rem 0 0;font-size:.88rem">A card with your colours, border, radius and shadow.</p>
     </div>
     <span id="pvButton" style="display:inline-block;font-weight:700;padding:.65rem 1.2rem">Primary button</span>
     <span id="pvBadge" style="display:inline-block;font-weight:700;font-size:.78rem;padding:.3rem .7rem;border-radius:999px;margin-left:.5rem">Badge</span>
    </div>
    <div id="pvAlt" style="padding:.85rem .9rem;font-size:.88rem">Alternate section background</div>
    <div style="display:flex">
     <div id="pvSidebar" style="flex:1;padding:.85rem .9rem;font-size:.88rem"><strong>Admin sidebar</strong><br>Dashboard · Posts</div>
     <div id="pvTopbar" style="flex:1;padding:.85rem .9rem;font-size:.88rem"><strong>Admin topbar</strong><br>Search · Profile</div>
    </div>
    <div id="pvFooter" style="padding:.85rem .9rem;font-size:.85rem">© InnoPark IT — footer preview</div>
    <div id="pvDark" style="padding:.85rem .9rem;font-size:.88rem"><strong>Dark mode</strong> background preview</div>
   </div>
  </div></div>
  <button class="btn btn-primary" type="submit" style="justify-content:center;min-height:48px;font-size:1rem">💾 Save theme</button>
 </div>
</div>
</form>

<script>
(function(){
 var $=function(id){return document.getElementById(id)};
 var keys=@json(\App\Support\Theme::COLOR_KEYS);
 function val(id){return $(id).value}
 var shadows={none:'none',soft:'0 6px 24px -14px rgba(2,6,23,.18)',
  medium:'0 14px 34px -14px rgba(2,6,23,.35)',strong:'0 26px 52px -18px rgba(2,6,23,.5)'};
 var densities={compact:'1.4rem',comfortable:'2.2rem',spacious:'3rem'};
 function paint(){
  var p=val('primary_color'),a=val('accent_color'),bl=val('bg_light'),bd=val('bg_dark'),tx=val('text_color');
  var gs=val('gradient_start'),ge=val('gradient_end');
  var r=val('border_radius')+'px',logo=val('logo_size')+'px';
  var hf="'"+val('heading_font')+"',sans-serif",bf="'"+val('body_font')+"',sans-serif";
  var bs=val('button_style'),hs=val('header_style'),fs=val('footer_style');
  $('radiusVal').textContent=val('border_radius');$('logoVal').textContent=val('logo_size');
  $('containerVal').textContent=val('container_width');
  $('themePreview').style.maxWidth=val('container_width')+'px';
  var btnBg=bs==='gradient'?'linear-gradient(135deg,'+gs+','+ge+')':(bs==='solid'?p:'transparent');
  var btnColor=bs==='outline'?p:'#fff';
  var btnBorder=bs==='outline'?'2px solid '+p:'2px solid transparent';
  [$('pvButton'),$('pvQuote')].forEach(function(el){
   el.style.background=btnBg;el.style.color=btnColor;el.style.border=btnBorder;el.style.borderRadius=r;});
  var head=$('pvHeader');
  if(hs==='dark'){head.style.background='#020617';head.style.color='#f1f5f9'}
  else if(hs==='primary'){head.style.background=p;head.style.color='#fff'}
  else{head.style.background='#ffffff';head.style.color=tx}
  $('pvBrand').style.fontFamily=hf;
  $('pvBrandAccent').style.color=hs==='primary'?'#fff':p;
  $('pvLogo').style.width=logo;$('pvLogo').style.height=logo;
  var hero=$('pvHero');
  hero.style.background='linear-gradient(135deg,'+val('hero_gradient_start')+','+val('hero_gradient_end')+')';
  $('pvHeroTitle').style.fontFamily=hf;
  var body=$('pvBody');body.style.background=bl;body.style.color=tx;body.style.fontFamily=bf;
  body.style.paddingTop=densities[val('spacing_density')];
  body.style.paddingBottom=densities[val('spacing_density')];
  $('pvHeading').style.fontFamily=hf;$('pvHeading').style.color=tx;
  $('pvMuted').style.color=val('muted_text');
  $('pvLink').style.color=val('link_color');
  $('pvLink').onmouseover=function(){this.style.color=val('link_hover')};
  $('pvLink').onmouseout=function(){this.style.color=val('link_color')};
  var card=$('pvCard');card.style.background=val('card_bg');card.style.color=tx;
  card.style.border='1px solid '+val('border_color');card.style.borderRadius=r;
  card.style.boxShadow=shadows[val('shadow_intensity')];
  $('pvCardTitle').style.fontFamily=hf;
  $('pvCardText').style.color=val('muted_text');
  var badge=$('pvBadge');badge.style.background=val('badge_bg');badge.style.color=val('badge_text');
  var alt=$('pvAlt');alt.style.background=val('section_alt_bg');alt.style.color=tx;alt.style.fontFamily=bf;
  var side=$('pvSidebar');side.style.background=val('sidebar_bg');side.style.color=val('sidebar_text');side.style.fontFamily=bf;
  var top=$('pvTopbar');top.style.background=val('topbar_bg');top.style.color=val('topbar_text');top.style.fontFamily=bf;
  var foot=$('pvFooter');
  if(fs==='light'){foot.style.background='#f8fafc';foot.style.color='#334155'}
  else if(fs==='primary'){foot.style.background='linear-gradient(180deg,'+gs+','+ge+')';foot.style.color='#fff'}
  else{foot.style.background='linear-gradient(180deg,#0b1e33,#020617)';foot.style.color='#cbd5e1'}
  foot.style.fontFamily=bf;
  var dark=$('pvDark');dark.style.background=bd;dark.style.color='#f1f5f9';dark.style.fontFamily=bf;
 }
 keys.forEach(function(k){
  var picker=$(k+'_picker'),hex=$(k);
  if(!picker||!hex)return;
  picker.addEventListener('input',function(){hex.value=picker.value.toUpperCase();paint()});
  hex.addEventListener('input',function(){
   if(/^#[0-9a-fA-F]{6}$/.test(hex.value))picker.value=hex.value;paint()});
 });
 document.querySelectorAll('.theme-preset').forEach(function(btn){
  btn.addEventListener('click',function(){
   var colors=JSON.parse(btn.dataset.colors);
   keys.forEach(function(k){
    if(colors[k]){$(k).value=colors[k].toUpperCase();$(k+'_picker').value=colors[k]}});
   paint();
  });
 });
 ['heading_font','body_font','border_radius','logo_size','container_width','button_style',
  'header_style','footer_style','shadow_intensity','spacing_density','animation']
  .forEach(function(id){$(id).addEventListener('input',paint);$(id).addEventListener('change',paint)});
 paint();
})();
</script>
@endsection
