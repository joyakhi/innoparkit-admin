@extends('layouts.app')
@section('title','Homepage Sections')
@section('content')
<div class="adm-head"><div><h1>Homepage Sections</h1>
<p>Control every homepage section from here — show/hide, headings, stats and cards. Slider, Services and FAQ have their own pages in the Content menu.</p></div>
<a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-ghost">View Homepage ↗</a></div>

<form method="POST" action="{{ route('admin.homepage.update') }}" class="adm-form" style="max-width:980px">
 @csrf @method('PUT')

 <div class="card p-6">
  <h2 class="adm-section-title">Sections — show / hide &amp; headings</h2>
  <p class="adm-hint" style="margin-bottom:1rem">Turn a section off to hide it from the homepage. Eyebrow is the small label above the heading.</p>
  <div class="adm-form">
  @foreach($sections as $key=>[$eye,$head,$sub])
   <div style="border:1px solid var(--adm-line);border-radius:1rem;padding:1rem">
    <div style="display:flex;align-items:center;gap:.8rem;flex-wrap:wrap">
     <span class="adm-switch"><input type="checkbox" name="home_{{ $key }}_enabled" value="1" @checked(($settings['home_'.$key.'_enabled'] ?? '1')==='1')><i></i></span>
     <strong style="text-transform:capitalize">{{ str_replace('_',' ',$key) }} section</strong>
     <span class="badge">{{ $key }}</span>
    </div>
    <div class="adm-row adm-row-3" style="margin-top:.9rem">
     <div><label class="label">Eyebrow label</label>
      <input name="home_{{ $key }}_eyebrow" value="{{ old('home_'.$key.'_eyebrow',$settings['home_'.$key.'_eyebrow'] ?? $eye) }}" class="input"></div>
     <div><label class="label">Heading</label>
      <input name="home_{{ $key }}_heading" value="{{ old('home_'.$key.'_heading',$settings['home_'.$key.'_heading'] ?? $head) }}" class="input"></div>
     <div><label class="label">Subheading</label>
      <input name="home_{{ $key }}_subheading" value="{{ old('home_'.$key.'_subheading',$settings['home_'.$key.'_subheading'] ?? $sub) }}" class="input"></div>
    </div>
   </div>
  @endforeach
  </div>
 </div>

 <div class="card p-6">
  <h2 class="adm-section-title">Hero stats (first slide)</h2>
  <div class="adm-row adm-row-3" style="margin-top:1rem">
  @for($n=1;$n<=3;$n++)
   <div><label class="label">Stat {{ $n }} value</label>
    <input name="home_stat{{ $n }}_value" value="{{ old('home_stat'.$n.'_value',$settings['home_stat'.$n.'_value'] ?? '') }}" class="input">
    <label class="label" style="margin-top:.6rem">Stat {{ $n }} label</label>
    <input name="home_stat{{ $n }}_label" value="{{ old('home_stat'.$n.'_label',$settings['home_stat'.$n.'_label'] ?? '') }}" class="input"></div>
  @endfor
  </div>
  <h2 class="adm-section-title" style="margin-top:1.6rem">Quote section counters</h2>
  <div class="adm-row adm-row-3" style="margin-top:1rem">
  @for($n=1;$n<=3;$n++)
   <div><label class="label">Counter {{ $n }} number</label>
    <input name="home_counter{{ $n }}_value" value="{{ old('home_counter'.$n.'_value',$settings['home_counter'.$n.'_value'] ?? '') }}" class="input">
    <label class="label" style="margin-top:.6rem">Counter {{ $n }} label</label>
    <input name="home_counter{{ $n }}_label" value="{{ old('home_counter'.$n.'_label',$settings['home_counter'.$n.'_label'] ?? '') }}" class="input"></div>
  @endfor
  </div>
 </div>

 <div class="card p-6">
  <h2 class="adm-section-title">About text &amp; cards</h2>
  <div style="margin-top:1rem"><label class="label">About paragraph</label>
   <x-rich-editor name="home_about_text" :value="old('home_about_text',$settings['home_about_text'] ?? '')" :rows="5" placeholder="About text…" /></div>
  <div class="adm-row adm-row-2" style="margin-top:1rem">
  @for($n=1;$n<=4;$n++)
   <div style="border:1px solid var(--adm-line);border-radius:1rem;padding:1rem">
    <label class="label">Card {{ $n }} title</label>
    <input name="home_about_card{{ $n }}_title" value="{{ old('home_about_card'.$n.'_title',$settings['home_about_card'.$n.'_title'] ?? '') }}" class="input">
    <label class="label" style="margin-top:.6rem">Card {{ $n }} text</label>
    <textarea name="home_about_card{{ $n }}_text" rows="2" class="input">{{ old('home_about_card'.$n.'_text',$settings['home_about_card'.$n.'_text'] ?? '') }}</textarea>
   </div>
  @endfor
  </div>
 </div>

 <div class="card p-6">
  <h2 class="adm-section-title">AI section cards</h2>
  <div class="adm-row adm-row-2" style="margin-top:1rem">
  @for($n=1;$n<=4;$n++)
   <div style="border:1px solid var(--adm-line);border-radius:1rem;padding:1rem">
    <label class="label">AI card {{ $n }} title</label>
    <input name="home_ai_card{{ $n }}_title" value="{{ old('home_ai_card'.$n.'_title',$settings['home_ai_card'.$n.'_title'] ?? '') }}" class="input">
    <label class="label" style="margin-top:.6rem">AI card {{ $n }} text</label>
    <textarea name="home_ai_card{{ $n }}_text" rows="2" class="input">{{ old('home_ai_card'.$n.'_text',$settings['home_ai_card'.$n.'_text'] ?? '') }}</textarea>
   </div>
  @endfor
  </div>
 </div>

 <div class="card p-6">
  <h2 class="adm-section-title">Blog Navigation (magazine bar)</h2>
  <p class="adm-hint">Shown on blog, article, category, tag and author pages. Order: comma list of categories, featured, breaking, most_read, writer.</p>
  <div class="adm-form" style="margin-top:1rem">
   @foreach(['blog_nav_enabled'=>'Show blog navigation bar','blog_nav_featured'=>'Featured link','blog_nav_breaking'=>'Breaking link + ticker','blog_nav_most_read'=>'Most Read link','blog_nav_writer'=>'Become a Writer link','blog_nav_search'=>'Search box'] as $k=>$label)
   <label class="adm-check"><input type="checkbox" name="{{ $k }}" value="1" @checked(old($k,$settings[$k] ?? '1')==='1' || old($k)==='1')> {{ $label }}</label>
   @endforeach
   <div><label class="label">Menu order</label>
   <input name="blog_nav_order" value="{{ old('blog_nav_order',$settings['blog_nav_order'] ?? 'categories,featured,breaking,most_read,writer') }}" class="input"></div>
  </div>
 </div>

 <div><button class="btn btn-primary" style="padding:.8rem 1.8rem">Save Homepage Settings</button></div>
<div class="card p-6"><h2 class="adm-section-title">Frontend page texts &amp; buttons</h2>
 <div class="adm-row adm-row-2" style="margin-top:1rem">
 @foreach(['page_services_heading'=>'Services page heading','page_services_sub'=>'Services page subheading','page_about_heading'=>'About page heading','page_about_sub'=>'About page subheading','page_contact_heading'=>'Contact page heading','page_contact_sub'=>'Contact page subheading','page_blog_heading'=>'Blog heading','page_blog_sub'=>'Blog subheading','page_writer_heading'=>'Become a Writer heading','page_writer_sub'=>'Become a Writer subheading','header_cta_text'=>'Header button text','header_cta_link'=>'Header button link','footer_stay_heading'=>'Footer Stay Updated heading','footer_stay_text'=>'Footer Stay Updated text','footer_cta_text'=>'Footer button text','footer_cta_link'=>'Footer button link'] as $k=>$label)
  <div><label class="label">{{ $label }}</label><input name="{{ $k }}" value="{{ old($k,$settings[$k] ?? '') }}" class="input"></div>
 @endforeach</div></div>
</form>
@endsection
