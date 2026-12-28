<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
@php
 $seoSiteTitle=\App\Models\Setting::get('seo_site_title','InnoPark IT');
 $seoHomeTitle=\App\Models\Setting::get('seo_home_title');
 $seoDesc=\App\Models\Setting::get('seo_site_description','InnoPark IT — transforming your digital dreams into reality. Graphics design, video editing, web & app development, custom software and IT consulting from Kishoreganj, Bangladesh.');
 $seoKeywords=\App\Models\Setting::get('seo_keywords');
@endphp
@php
 $pageTitle=html_entity_decode(trim($__env->yieldContent('title')),ENT_QUOTES,'UTF-8');
 $pageDesc=html_entity_decode(trim($__env->yieldContent('meta_description')),ENT_QUOTES,'UTF-8');
 $fullTitle=(request()->routeIs('home') && $seoHomeTitle) ? $seoHomeTitle : (($pageTitle!=='' && $pageTitle!==$seoSiteTitle) ? $pageTitle.' · '.$seoSiteTitle : $seoSiteTitle);
 $metaDesc=$pageDesc!=='' ? $pageDesc : $seoDesc;
@endphp
<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $metaDesc }}">
@if(!empty($metaKeywords))<meta name="keywords" content="{{ $metaKeywords }}">@elseif($seoKeywords)<meta name="keywords" content="{{ $seoKeywords }}">@endif
<meta property="og:site_name" content="{{ $seoSiteTitle }}">
<meta property="og:type" content="@yield('og_type','website')">
<meta property="og:title" content="{{ $pageTitle!=='' ? $pageTitle : $seoSiteTitle }}">
<meta property="og:description" content="{{ $metaDesc }}">
<meta property="og:url" content="{{ url()->current() }}">
@if(\App\Models\Setting::get('seo_og_image'))<meta property="og:image" content="{{ \App\Models\Setting::get('seo_og_image') }}">@endif
<meta name="twitter:card" content="summary_large_image">
<link rel="canonical" href="{{ url()->current() }}">
@if(\App\Models\Setting::get('seo_gsc_verification'))<meta name="google-site-verification" content="{{ \App\Models\Setting::get('seo_gsc_verification') }}">@endif
{!! \App\Models\Setting::get('seo_ga_code','') !!}
<link rel="icon" href="{{ \App\Models\Setting::get('favicon') ? asset('storage/'.\App\Models\Setting::get('favicon')) : asset('favicon.svg') }}">
<script>(function(){if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark');document.addEventListener('DOMContentLoaded',function(){document.body.classList.add('dark')});}})();</script>
@vite(['resources/css/app.css','resources/js/app.js'])
<style>
/* Self-contained chrome CSS (header/footer/WhatsApp) — independent of compiled bundle */
*{box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:84px}
body.has-blog-nav{scroll-padding-top:0}
body.has-blog-nav [id]{scroll-margin-top:168px}
[id]{scroll-margin-top:84px}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}.ip-header,.ipb-nav{transition:none!important}}
body{margin:0;background:#fff;color:#0f172a;min-height:100vh;padding-top:64px}main{width:100%;min-height:calc(100vh - 64px)}.ip-ad-wrap{max-width:80rem;margin:0 auto;padding:0 1rem;width:100%;box-sizing:border-box}.ip-header-ad{position:relative;z-index:1;margin-top:.75rem}.ip-header-ad .ip-ad{margin:.25rem auto}.ip-cookies{position:fixed;left:0;right:0;bottom:0;z-index:80;background:rgba(2,6,23,.97);color:#f1f5f9;border-top:1px solid #334155}.ip-cookies-in{max-width:80rem;margin:0 auto;padding:.9rem 1rem;display:flex;flex-wrap:wrap;gap:.7rem;align-items:center}.ip-cookies p{flex:1;min-width:12rem;font-size:.88rem;margin:0;line-height:1.5}.ip-cookies a,.ip-cookies button{min-height:42px;padding:.55rem 1.1rem;border-radius:.7rem;font-weight:700;font-size:.9rem;cursor:pointer;text-decoration:none}.ip-cookies button{background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff;border:none}.ip-cookies a{border:1px solid #475569;color:#e2e8f0}
.dark body{background:#020617;color:#f1f5f9}
img{max-width:100%}
.ip-header{position:fixed;top:0;left:0;right:0;z-index:60;width:100%;transition:transform .35s ease,visibility .35s ease,box-shadow .25s ease;will-change:transform;box-shadow:0 1px 0 rgba(2,6,23,.04),0 6px 18px -12px rgba(2,6,23,.25)}
.ip-header.ip-scrolled{box-shadow:0 10px 28px -12px rgba(2,6,23,.38)}
html.ip-header-hidden .ip-header{transform:translateY(-100%)!important;visibility:hidden;pointer-events:none}
.ip-header{background:rgba(255,255,255,.96);border-bottom:1px solid #e2e8f0;backdrop-filter:blur(8px)}
.dark .ip-header{background:rgba(2,6,23,.96);border-bottom-color:#1e293b}
.ip-header-in{max-width:80rem;margin:0 auto;padding:0 1rem;height:64px;display:flex;align-items:center;gap:1rem}
.ip-brand{display:flex;align-items:center;gap:10px;flex:none;text-decoration:none;color:inherit}
.ip-brand img{width:36px;height:36px;flex:none;display:block;border-radius:10px}
.ip-brand-name{font-weight:800;font-size:1.1rem;letter-spacing:-.02em;white-space:nowrap}
.ip-brand-name span{color:#0369a1}.dark .ip-brand-name span{color:#38bdf8}
.ip-nav{display:flex;align-items:center;gap:2px;margin-left:1rem}
.ip-nav a{padding:.5rem .8rem;border-radius:.6rem;text-decoration:none;color:inherit;font-size:.92rem;font-weight:600}
.ip-nav a:hover{background:#f1f5f9}.dark .ip-nav a:hover{background:#1e293b}
.ip-nav a.ip-active{color:#0369a1}.dark .ip-nav a.ip-active{color:#38bdf8}
.ip-header-right{margin-left:auto;display:flex;align-items:center;gap:.5rem;flex:none}
.ip-icon-btn{width:40px;height:40px;border:1px solid #e2e8f0;background:transparent;border-radius:.65rem;cursor:pointer;display:flex;align-items:center;justify-content:center;color:inherit}
.dark .ip-icon-btn{border-color:#334155}
.ip-icon-btn svg{width:20px;height:20px}
.ip-quote{background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff!important;text-decoration:none;font-weight:700;font-size:.9rem;padding:.6rem 1.05rem;border-radius:.7rem;white-space:nowrap;box-shadow:0 6px 16px rgba(2,132,199,.3)}
.ip-quote:hover{filter:brightness(1.08)}
.ip-admin-link{font-size:.88rem;font-weight:600;text-decoration:none;color:#475569;white-space:nowrap}
.dark .ip-admin-link{color:#94a3b8}
.ip-burger{display:none}
.ip-mobile-menu{display:none;position:absolute;top:100%;left:0;right:0;max-height:calc(100dvh - 64px);overflow-y:auto;background:inherit;border-top:1px solid #e2e8f0;padding:.6rem 1rem 1rem;box-shadow:0 18px 28px -18px rgba(2,6,23,.45)}
.dark .ip-mobile-menu{border-top-color:#1e293b}
.ip-mobile-menu.open{display:block}
.ip-mobile-menu a{display:block;padding:.7rem .8rem;border-radius:.6rem;text-decoration:none;color:inherit;font-weight:600}
.ip-mobile-menu a:hover{background:#f1f5f9}.dark .ip-mobile-menu a:hover{background:#1e293b}
.ip-mobile-menu .ip-quote{display:block;text-align:center;margin-top:.5rem}
@media(max-width:820px){.ip-nav{display:none}.ip-burger{display:flex}}
@media(max-width:480px){.ip-quote-head{display:none}.ip-brand-name{font-size:1rem}.ip-header-in{padding:0 .75rem;gap:.5rem}}
.ip-footer{background:linear-gradient(180deg,#0b1e33,#020617);color:#cbd5e1;margin-top:4rem;border-top:3px solid transparent;border-image:linear-gradient(90deg,#0284c7,#2563eb,#059669) 1}
.dark .ip-footer{background:linear-gradient(180deg,#020617,#000)}
.ip-footer-in{max-width:80rem;margin:0 auto;padding:3rem 1rem 2.2rem;display:grid;gap:2.2rem;
 grid-template-columns:1.5fr .85fr .85fr 1.15fr 1fr;
 grid-template-areas:"brand services links contact stay"}
.ip-footer-brand{grid-area:brand}.ip-footer-services{grid-area:services}
.ip-footer-links{grid-area:links}.ip-footer-contact{grid-area:contact}.ip-footer-stay{grid-area:stay}
.ip-footer h4{color:#fff;font-size:.95rem;margin:0 0 .95rem;letter-spacing:.02em;position:relative;padding-bottom:.5rem}
.ip-footer h4:after{content:"";position:absolute;left:0;bottom:0;width:2rem;height:2px;border-radius:2px;background:linear-gradient(90deg,#38bdf8,#34d399)}
.ip-footer p{font-size:.9rem;line-height:1.65;color:#94a3b8;margin:.7rem 0 0}
.ip-footer ul{list-style:none;margin:0;padding:0;display:grid;gap:.5rem;font-size:.9rem}
.ip-footer a{color:#cbd5e1;text-decoration:none;transition:color .2s,transform .2s}
.ip-footer ul a{display:inline-block}
.ip-footer ul a:hover{color:#38bdf8;transform:translateX(3px)}
.ip-footer-contact li{display:flex;gap:.55rem;align-items:flex-start;line-height:1.5;color:#cbd5e1}
.ip-footer-contact .ic{flex:none;width:1.35rem;height:1.35rem;border-radius:.45rem;background:#1e293b;display:flex;align-items:center;justify-content:center;font-size:.78rem}
.ip-footer-contact a{word-break:break-word}
.ip-socials{display:flex;flex-wrap:wrap;gap:.45rem;margin-top:1rem}
.ip-socials a{font-size:.75rem;padding:.32rem .65rem;border-radius:999px;background:#1e293b;color:#e2e8f0}
.ip-socials a:hover{background:#0284c7;color:#fff}
.ip-footer-cta{display:inline-flex;align-items:center;justify-content:center;min-height:42px;padding:.55rem 1rem;border-radius:.7rem;background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff!important;font-weight:700;font-size:.88rem;margin-top:.9rem;box-shadow:0 8px 20px -8px rgba(2,132,199,.8)}
.ip-footer-cta:hover{filter:brightness(1.1)}
.ip-footer-bottom{border-top:1px solid #1e293b;background:rgba(0,0,0,.25)}
.ip-footer-bottom-in{max-width:80rem;margin:0 auto;padding:.9rem 1rem;display:flex;flex-wrap:wrap;gap:.6rem;align-items:center;justify-content:space-between;font-size:.8rem;color:#94a3b8}
.ip-footer-bottom nav{display:flex;gap:1.1rem}
.ip-footer-bottom a{color:#94a3b8;text-decoration:none}.ip-footer-bottom a:hover{color:#38bdf8}
@media(max-width:1024px){.ip-footer-in{grid-template-columns:1fr 1fr 1fr;gap:1.7rem 1.6rem;padding:2.3rem 1rem 1.7rem;
 grid-template-areas:"brand brand services" "links contact stay"}}
@media(max-width:639px){
 /* Simplified phone footer (360–430px): brand row, services|links,
    contact|stay — balanced 2-col, no orphan, no overflow. */
 .ip-footer{margin-top:2.4rem;overflow:hidden}
 .ip-footer-in{grid-template-columns:minmax(0,1fr) minmax(0,1fr);
  gap:1.25rem 1rem;padding:1.6rem 1rem 1.2rem;
  grid-template-areas:"brand brand" "services links" "contact stay"}
 .ip-footer-in>*{min-width:0}
 .ip-footer-brand p{font-size:.85rem;line-height:1.55;margin-top:.5rem}
 .ip-footer h4{font-size:.9rem;margin-bottom:.65rem;padding-bottom:.4rem}
 .ip-footer ul{gap:.3rem;font-size:.85rem}
 .ip-footer ul a{padding:.28rem 0;overflow-wrap:break-word}
 .ip-footer-contact li{gap:.45rem;font-size:.85rem;min-width:0}
 .ip-footer-contact li>*{min-width:0}
 .ip-footer-contact a{overflow-wrap:anywhere;word-break:break-word}
 .ip-footer-contact .ic{width:1.2rem;height:1.2rem;font-size:.7rem;flex:none}
 .ip-footer-stay p{font-size:.85rem;line-height:1.55;margin-top:0}
 .ip-footer-cta{width:100%;box-sizing:border-box;margin-top:.7rem;
  padding:.6rem .5rem;font-size:.85rem;text-align:center;white-space:normal}
 .ip-socials{margin-top:.7rem;gap:.35rem}
 .ip-socials a{font-size:.72rem;padding:.35rem .65rem;min-height:32px;
  display:inline-flex;align-items:center}
 .ip-footer-bottom-in{padding:.85rem 1rem 1rem;flex-direction:column;
  gap:.45rem;text-align:center;justify-content:center;align-items:center;
  font-size:.78rem;line-height:1.5}
 .ip-footer-bottom nav{gap:.4rem 1.1rem;flex-wrap:wrap;justify-content:center}
 .ip-footer-bottom nav a{padding:.35rem .25rem;min-height:32px;
  display:inline-flex;align-items:center}}
@media(max-width:380px){.ip-footer-in{gap:1.1rem .85rem;padding:1.45rem .85rem 1.05rem}
 .ip-footer ul,.ip-footer-contact li,.ip-footer-stay p,.ip-footer-brand p{font-size:.82rem}}
.ip-wa{position:fixed;right:18px;bottom:18px;z-index:999;width:56px;height:56px;border-radius:50%;background:#22c55e;color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 26px rgba(34,197,94,.45);text-decoration:none;animation:ip-wa-pulse 2.4s infinite}
.ip-wa:hover{background:#16a34a}
.ip-wa svg{width:30px;height:30px;display:block}
@keyframes ip-wa-pulse{0%{box-shadow:0 10px 26px rgba(34,197,94,.45),0 0 0 0 rgba(34,197,94,.45)}70%{box-shadow:0 10px 26px rgba(34,197,94,.45),0 0 0 14px rgba(34,197,94,0)}100%{box-shadow:0 10px 26px rgba(34,197,94,.45),0 0 0 0 rgba(34,197,94,0)}}
@media(max-width:540px){.ip-wa{right:14px;bottom:14px;width:52px;height:52px}}

/* ===== Shared frontend page system (services/about/contact/blog/article) ===== */
.ip-page{--ink:#0f172a;--mut:#475569;--line:#e2e8f0;--card:#fff;--soft:#f1f7fd;color:var(--ink)}
.dark .ip-page{--ink:#f1f5f9;--mut:#a8b6c8;--line:#1e293b;--card:#0f172a;--soft:#0b1226}
.ip-page-wrap{max-width:80rem;margin:0 auto;padding:2.6rem 1rem 3.2rem}
.ip-page-narrow{max-width:56rem}
.ip-page-head{text-align:center;max-width:44rem;margin:0 auto 2.2rem}
.ip-page-head.left{text-align:left;margin-left:0}
.ip-eyebrow2{display:inline-block;padding:.32rem .85rem;border-radius:999px;background:rgba(14,165,233,.12);color:#0369a1;font-size:.75rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
.dark .ip-eyebrow2{color:#7dd3fc}
.ip-page h1{font-size:2.3rem;line-height:1.12;font-weight:800;letter-spacing:-.02em;margin:.7rem 0 0;color:var(--ink)}
.ip-page-sub{color:var(--mut);font-size:1.02rem;line-height:1.65;margin:.7rem 0 0}

.ip-page,.ip-page *{box-sizing:border-box;min-width:0}
.ip-pcard,.ip-card{overflow:hidden;overflow-wrap:anywhere;word-break:break-word}
.ip-pcard h1,.ip-pcard h2,.ip-pcard h3,.ip-pcard p,.ip-card h3,.ip-card p{max-width:100%;overflow-wrap:anywhere}
img,video,iframe,table{max-width:100%}
.ip-pcard{background:var(--card);border:1px solid var(--line);border-radius:1.25rem;padding:1.5rem;box-shadow:0 6px 24px -16px rgba(2,6,23,.22)}
.ip-pgrid{display:grid;gap:1rem}
.ip-svc-ico{width:3.2rem;height:3.2rem;border-radius:1rem;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,rgba(14,165,233,.16),rgba(99,102,241,.16));color:#0284c7;flex:none}
.dark .ip-svc-ico{color:#38bdf8}.ip-svc-ico svg{width:1.6rem;height:1.6rem}
.ip-btn2{display:inline-flex;align-items:center;justify-content:center;gap:.45rem;padding:.72rem 1.35rem;min-height:44px;border-radius:.85rem;font-weight:700;font-size:.94rem;text-decoration:none;border:1px solid transparent;cursor:pointer;white-space:nowrap}
.ip-btn2-p{background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff;box-shadow:0 10px 24px -10px rgba(2,132,199,.65)}
.ip-btn2-o{background:var(--card);color:#0369a1;border-color:var(--line)}
.dark .ip-btn2-o{color:#7dd3fc}
.ip-stat3{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin:2rem 0}
.ip-stat3 .ip-pcard{text-align:center;padding:1.2rem .6rem}
.ip-stat3 b{display:block;font-size:1.7rem;font-weight:800;color:#0284c7}
.dark .ip-stat3 b{color:#38bdf8}.ip-stat3 span{display:block;font-size:.82rem;color:var(--mut);margin-top:.25rem}
.ip-prose{font-size:1.02rem;line-height:1.75;color:var(--mut)}
.ip-prose strong{color:var(--ink)}
.ip-contact-grid{display:grid;gap:1.6rem;align-items:start}
.ip-info-list{display:grid;gap:.8rem;margin-top:1.4rem}
.ip-info{display:flex;gap:.85rem;align-items:flex-start;background:var(--card);border:1px solid var(--line);border-radius:1rem;padding:.95rem 1.05rem}
.ip-info b{display:block;font-size:.82rem;color:var(--mut);font-weight:700;text-transform:uppercase;letter-spacing:.05em}
.ip-info a,.ip-info span.v{color:var(--ink);font-weight:700;text-decoration:none;word-break:break-word}
.ip-map-card{margin-top:1.6rem;background:var(--card);border:1px solid var(--line);border-radius:1.25rem;padding:1.25rem;box-shadow:0 6px 24px -16px rgba(2,6,23,.22);overflow:hidden}
.ip-map-head{display:flex;flex-wrap:wrap;gap:.8rem;align-items:center;justify-content:space-between;margin-bottom:1rem}
.ip-map-head h2{font-size:1.35rem;font-weight:800;letter-spacing:-.01em;margin:0;color:var(--ink)}
.ip-map-head p{color:var(--mut);font-size:.95rem;margin:.25rem 0 0;overflow-wrap:anywhere}
.ip-map{position:relative;width:100%;aspect-ratio:16/9;max-height:30rem;border-radius:1rem;overflow:hidden;border:1px solid var(--line);background:var(--soft)}
.ip-map iframe{position:absolute;inset:0;width:100%;height:100%;border:0;display:block}
.dark .ip-map iframe{filter:invert(90%) hue-rotate(180deg) contrast(.92) saturate(.85)}
@media(max-width:640px){.ip-map{aspect-ratio:4/5;max-height:26rem}.ip-map-card{padding:1rem}.ip-map-head .ip-btn2{width:100%}}
.ip-form{display:grid;gap:1rem}
.ip-form .row2{display:grid;gap:1rem}
.ip-form label{display:block;font-size:.88rem;font-weight:700;margin-bottom:.35rem;color:var(--ink)}
.ip-in{width:100%;box-sizing:border-box;padding:.78rem .95rem;min-height:46px;border-radius:.85rem;border:1px solid var(--line);background:var(--card);color:var(--ink);font-size:1rem}
.ip-in:focus{outline:2px solid rgba(56,189,248,.6);border-color:#38bdf8}
.ip-err{color:#e11d48;font-size:.85rem;margin:.3rem 0 0}
.ip-ok{border-radius:.9rem;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;padding:.85rem 1rem;font-size:.92rem}
.dark .ip-ok{background:#022c22;border-color:#065f46;color:#a7f3d0}
.ip-blog-head{display:flex;flex-wrap:wrap;gap:1rem;align-items:flex-end;justify-content:space-between;margin-bottom:1.2rem}
.ip-search{display:flex;gap:.5rem;width:100%}
.ip-search .ip-in{flex:1;min-width:0}
.ip-chips{display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:1.4rem}
.ip-chip{display:inline-flex;align-items:center;min-height:40px;padding:.45rem 1rem;border-radius:999px;border:1px solid var(--line);background:var(--card);color:var(--ink);font-weight:700;font-size:.88rem;text-decoration:none}
.ip-chip.on{background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff;border-color:transparent}
.ip-blog-grid{display:grid;gap:1.6rem;align-items:start}
.ip-posts{display:grid;gap:1.1rem;align-items:stretch}
.ip-pcard-post{overflow:hidden;padding:0;display:flex;flex-direction:column;height:100%;min-width:0}
.ip-card-media{display:block;width:100%;aspect-ratio:16/10;overflow:hidden;background:linear-gradient(135deg,#0f2f5f,#2563eb 58%,#0ea5e9);flex:none}
.ip-pcard-post .ip-card-media img{width:100%;height:100%;aspect-ratio:16/10;object-fit:cover;display:block}
.ip-card-placeholder{height:100%;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.92);font-size:.82rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
.ip-post-in2{padding:1.1rem;display:flex;flex-direction:column;gap:.55rem;flex:1;min-width:0}
.ip-post-in2 h3{font-size:1.05rem;line-height:1.4;font-weight:800;margin:0;min-height:2.8em;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.ip-post-in2 h3 a{color:var(--ink);text-decoration:none}
.ip-post-in2 h3 a:hover{color:#0284c7}
.ip-post-in2 p{color:var(--mut);font-size:.9rem;line-height:1.6;margin:0}
.ip-post-in2 .ip-card-summary{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.ip-tag2{align-self:flex-start;display:inline-flex;align-items:center;min-height:1.35rem;max-width:100%;padding:.24rem .7rem;border-radius:999px;background:rgba(14,165,233,.13);color:#0369a1;font-size:.76rem;line-height:1.15;font-weight:700;text-decoration:none;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ip-tag2-empty{visibility:hidden}
.dark .ip-tag2{color:#7dd3fc}
.ip-meta2{margin-top:auto;padding-top:.5rem;font-size:.8rem;line-height:1.45;color:var(--mut)}
.ip-side{display:grid;gap:1.1rem}
.ip-side h3{font-size:1rem;font-weight:800;margin:0 0 .8rem;color:var(--ink)}
.ip-cat-list{list-style:none;margin:0;padding:0;display:grid;gap:.15rem;font-size:.92rem}
.ip-cat-list a{display:block;padding:.42rem .5rem;border-radius:.55rem;color:var(--ink);text-decoration:none;font-weight:600}
.ip-cat-list a:hover{background:var(--soft);color:#0284c7}
.ip-cat-list ul{list-style:none;margin:.1rem 0 .3rem 1rem;padding:0}
.ip-cat-list ul a{font-weight:500;color:var(--mut);padding:.32rem .5rem}
.ip-pop{display:grid;gap:.85rem}
.ip-pop a{display:flex;gap:.75rem;text-decoration:none;align-items:flex-start}
.ip-pop img{width:4rem;height:3rem;border-radius:.6rem;object-fit:cover;flex:none}
.ip-pop b{font-size:.9rem;line-height:1.4;color:var(--ink);display:block}
.ip-pop span{font-size:.76rem;color:var(--mut)}
.ip-crumbs{font-size:.86rem;color:var(--mut);margin-bottom:1rem;display:flex;flex-wrap:wrap;gap:.4rem}
.ip-crumbs a{color:var(--mut);text-decoration:none;font-weight:600}
.ip-crumbs a:hover{color:#0284c7}
.ip-article{padding:1.8rem;min-width:0}
.ip-article h1{font-size:2rem}
.ip-article .sum{font-size:1.08rem;color:var(--mut);line-height:1.65;margin:.7rem 0 0}
.ip-byline{display:flex;flex-wrap:wrap;align-items:center;gap:.8rem;margin:1.2rem 0;padding-bottom:1.1rem;border-bottom:1px solid var(--line);font-size:.88rem;color:var(--mut)}
.ip-avatar{width:2.6rem;height:2.6rem;border-radius:50%;background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;flex:none}
.ip-share{margin-left:auto;display:flex;gap:.45rem;flex-wrap:wrap}
.ip-share a{min-height:40px;display:inline-flex;align-items:center;padding:.45rem .85rem;border-radius:.7rem;border:1px solid var(--line);color:var(--ink);font-weight:700;font-size:.84rem;text-decoration:none}
.ip-fig{margin:1.3rem 0}.ip-fig img{width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:1rem;display:block}
.ip-fig figcaption{text-align:center;font-size:.85rem;color:var(--mut);margin-top:.55rem}
.article-content{line-height:1.8;font-size:1.02rem;color:var(--ink);overflow-wrap:break-word}
.article-content img{max-width:100%;height:auto;border-radius:.9rem}
.article-content h2{font-size:1.45rem;margin:1.6rem 0 .7rem}.article-content h3{font-size:1.2rem;margin:1.3rem 0 .6rem}
.article-content p{margin:.85rem 0}.article-content a{color:#0284c7}
.dark .article-content a{color:#38bdf8}
.ip-tags{display:flex;flex-wrap:wrap;gap:.5rem;align-items:center;margin-top:1.8rem;padding-top:1.2rem;border-top:1px solid var(--line)}
.ip-empty{padding:2.6rem 1.2rem;text-align:center;color:var(--mut)}
@media(min-width:640px){.ip-page-wrap{padding:3.2rem 1.5rem 4rem}.ip-page h1{font-size:2.7rem}.ip-search{width:auto}.ip-search .ip-in{width:16rem}.ip-posts{grid-template-columns:repeat(2,minmax(0,1fr))}.ip-posts-3{grid-template-columns:repeat(3,minmax(0,1fr))}.ip-form .row2{grid-template-columns:1fr 1fr}}
@media(min-width:1024px){.ip-blog-grid{grid-template-columns:minmax(0,1fr) 320px}.ip-contact-grid{grid-template-columns:1fr 1.4fr}}
@media(max-width:639px){
 .ip-page-wrap{padding:1.6rem .9rem 2.2rem}
 .ip-page-head{margin-bottom:1.4rem}.ip-page h1{font-size:1.75rem}.ip-page-sub{font-size:.94rem}
 .ip-pcard{padding:1.05rem;border-radius:1.05rem}
   .ip-svc-ico{width:2.6rem;height:2.6rem;border-radius:.85rem}.ip-svc-ico svg{width:1.3rem;height:1.3rem}
  .ip-stat3{gap:.6rem;margin:1.3rem 0}.ip-stat3 b{font-size:1.25rem}.ip-stat3 .ip-pcard{padding:.9rem .3rem}
 .ip-prose{font-size:.96rem}
 .ip-article{padding:1.1rem}.ip-article h1{font-size:1.55rem}.ip-article .sum{font-size:.98rem}
 .ip-share{margin-left:0;width:100%}.ip-share a{flex:1;justify-content:center}
 /* Compact, equal-height 2-column news cards (Latest/Breaking/Featured/category/related) */
 .ip-posts,.ip-posts-3{grid-template-columns:repeat(2,minmax(0,1fr));gap:.65rem}
 .ip-pcard-post{border-radius:.9rem;box-shadow:0 5px 18px -14px rgba(2,6,23,.28)}
 .ip-post-in2{padding:.65rem .65rem .7rem;gap:.38rem}
 .ip-tag2{min-height:1.15rem;padding:.16rem .45rem;font-size:.62rem}
 .ip-post-in2 h3{font-size:.86rem;line-height:1.32;min-height:2.64em}
 .ip-post-in2 .ip-card-summary{display:none}
 .ip-meta2{padding-top:.35rem;font-size:.68rem;line-height:1.35;min-height:2.7em}
 .ip-meta-author{display:none}
 .ip-chips{gap:.4rem}.ip-chip{min-height:38px;padding:.4rem .8rem;font-size:.84rem}
}
@media(max-width:380px){
 .ip-posts,.ip-posts-3{gap:.55rem}
 .ip-post-in2{padding:.58rem .58rem .62rem;gap:.34rem}
 .ip-tag2{font-size:.6rem;padding:.14rem .4rem}
 .ip-post-in2 h3{font-size:.82rem}
 .ip-meta2{font-size:.65rem}
}

/* Pagination (Laravel markup) self-contained */
nav[role="navigation"]{font-size:.9rem;color:var(--mut,#475569)}
nav[role="navigation"] svg{width:1.1rem;height:1.1rem}
nav[role="navigation"] a,nav[role="navigation"] span[aria-current] span,nav[role="navigation"] span[aria-disabled] span{display:inline-flex;align-items:center;justify-content:center;min-width:42px;min-height:42px;padding:.45rem .7rem;border:1px solid #e2e8f0;border-radius:.65rem;background:#fff;color:#0f172a;text-decoration:none;font-weight:600}
.dark nav[role="navigation"] a,.dark nav[role="navigation"] span[aria-current] span,.dark nav[role="navigation"] span[aria-disabled] span{background:#0f172a;border-color:#1e293b;color:#f1f5f9}
nav[role="navigation"] span[aria-current] span{background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff;border-color:transparent}
nav[role="navigation"]>div{display:flex;flex-wrap:wrap;gap:.4rem;align-items:center}


/* Full audit: all-screen responsive + readability */
html,body{max-width:100%;overflow-x:hidden}
/* overflow-x:hidden on html/body creates a scroll container and BREAKS
   position:sticky (blog InnoPark News bar scrolled away with the header).
   overflow-x:clip prevents horizontal scroll without breaking sticky. */
@supports (overflow:clip){html,body{overflow-x:clip}}
img,video,iframe,table{max-width:100%}
table{display:block;overflow-x:auto;-webkit-overflow-scrolling:touch}
input,select,textarea,button{max-width:100%;box-sizing:border-box}
*{min-width:0}
@media(max-width:640px){h1{font-size:1.65rem!important;line-height:1.2}h2{font-size:1.35rem!important}}
</style>
@include('layouts.theme-css')
{!! \App\Models\Setting::get('custom_code_before_head','') !!}
</head>
<body style="font-size:{{ (int) \App\Models\Setting::get('font_size','16') }}px">
{!! \App\Models\Setting::get('custom_code_header','') !!}
<header class="ip-header">
 <div class="ip-header-in">
  <a href="{{ route('home') }}" class="ip-brand">
   <img src="{{ \App\Models\Setting::get('logo') ? asset('storage/'.\App\Models\Setting::get('logo')) : asset('images/logo.svg') }}" alt="InnoPark IT">
   <span class="ip-brand-name">InnoPark <span>IT</span></span>
  </a>
  <nav class="ip-nav">
   @php $mainMenu = \App\Models\Menu::items('main'); @endphp
   @if($mainMenu->isNotEmpty())
    @foreach($mainMenu as $mi)
    <a href="{{ str_starts_with($mi->url,'http') ? $mi->url : url($mi->url) }}"
     class="{{ request()->path()===trim($mi->url,'/') || ($mi->url==='/blog' && request()->routeIs('blog.*')) || ($mi->url==='/' && request()->routeIs('home')) ? 'ip-active' : '' }}">{{ $mi->label }}</a>
    @endforeach
   @else
    @foreach([['home','Home'],['services','Services'],['blog.index','Blog'],['about','About'],['contact','Contact']] as [$r,$l])
    <a href="{{ route($r) }}" class="{{ request()->routeIs($r) || ($r==='blog.index' && request()->routeIs('blog.*')) ? 'ip-active' : '' }}">{{ $l }}</a>
    @endforeach
   @endif
  </nav>
  <div class="ip-header-right">
   <button class="ip-icon-btn" onclick="var d=document.documentElement.classList.toggle('dark');document.body.classList.toggle('dark',d);document.documentElement.style.colorScheme=d?'dark':'light';void document.body.offsetHeight;localStorage.setItem('theme',d?'dark':'light')" aria-label="Toggle dark mode">
    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg></button>
   <a href="{{ route('contact') }}" class="ip-quote ip-quote-head">{{ \App\Models\Setting::get('header_cta_text','Get a Quote') }}</a>
   @include('frontend.user-status')
   <button id="mobileMenuBtn" class="ip-icon-btn ip-burger" aria-label="Menu" aria-expanded="false">
    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
  </div>
 </div>
 <nav id="mobileMenu" class="ip-mobile-menu">
  @if($mainMenu->isNotEmpty())
   @foreach($mainMenu as $mi)<a href="{{ str_starts_with($mi->url,'http') ? $mi->url : url($mi->url) }}">{{ $mi->label }}</a>@endforeach
  @else
   @foreach([['home','Home'],['services','Services'],['blog.index','Blog'],['about','About'],['contact','Contact']] as [$r,$l])
   <a href="{{ route($r) }}">{{ $l }}</a>
   @endforeach
  @endif
  @auth
   <a href="{{ route('admin.dashboard') }}">📊 Dashboard — {{ auth()->user()->name }} ({{ auth()->user()->getRoleNames()->first() ?? 'User' }})</a>
   @role('Writer')<a href="{{ route('admin.posts.index') }}">✍️ My Posts</a>@endrole
   <a href="{{ route('admin.profile') }}">👤 Profile</a>
   <form method="POST" action="{{ route('logout') }}" style="margin:0">@csrf
    <button type="submit" style="display:block;width:100%;text-align:left;padding:.7rem .8rem;border-radius:.6rem;background:transparent;border:0;color:inherit;font:inherit;font-weight:600;cursor:pointer">🚪 Logout</button></form>
  @endauth
  @guest
   <a href="{{ route('login') }}">Login</a>
   <a href="{{ route('writer.apply') }}">Become a Writer</a>
  @endguest
  <a href="{{ route('contact') }}" class="ip-quote">{{ \App\Models\Setting::get('header_cta_text','Get a Quote') }}</a>
 </nav>
</header>

<div class="ip-ad-wrap ip-header-ad"><x-ad-space space-key="header" /></div>
<main>@yield('content')</main>
<footer class="ip-footer">
 <div class="ip-footer-in">
  <div class="ip-footer-brand">
   <a href="{{ route('home') }}" class="ip-brand" style="color:#fff"><img src="{{ asset('images/logo.svg') }}" alt="InnoPark IT" class="w-9 h-9 rounded-xl" style="width:36px;height:36px;flex:none;display:block">
   <span class="ip-brand-name">InnoPark <span>IT</span></span></a>
   <p>{{ \App\Models\Setting::get('footer_about','Transforming your digital dreams into reality since 2023.') }}</p>
   @php $socials = collect(['Facebook'=>'social_facebook','X'=>'social_x','Instagram'=>'social_instagram','LinkedIn'=>'social_linkedin','YouTube'=>'social_youtube','Pinterest'=>'social_pinterest','Telegram'=>'social_telegram','WhatsApp'=>'social_whatsapp','Reddit'=>'social_reddit','Discord'=>'social_discord','TikTok'=>'social_tiktok','GitHub'=>'social_github'])->map(fn($k)=>\App\Models\Setting::get($k))->filter(); @endphp
   @if($socials->isNotEmpty())<div class="ip-socials">@foreach($socials as $label=>$url)<a href="{{ $url }}" target="_blank" rel="noopener">{{ $label }}</a>@endforeach</div>@endif
  </div>
  <div class="ip-footer-services"><h4>Services</h4>
   <ul>
   @php $footSvcs = \Illuminate\Support\Facades\Schema::hasTable('services')
     ? \App\Models\Service::where('is_active',true)->orderBy('sort_order')->take(7)->get() : collect(); @endphp
   @forelse($footSvcs as $fs)<li><a href="{{ $fs->detailUrl() }}">{{ $fs->title }}</a></li>
   @empty<li><a href="{{ route('services') }}">Our Services</a></li>@endforelse
   </ul></div>
  <div class="ip-footer-links"><h4>Quick Links</h4>
   <ul><li><a href="{{ route('home') }}">Home</a></li><li><a href="{{ route('services') }}">Services</a></li><li><a href="{{ route('about') }}">About Us</a></li>
   <li><a href="{{ route('blog.index') }}">Blog</a></li>
   <li><a href="{{ route('contact') }}">Contact</a></li>
   @auth<li><a href="{{ route('admin.dashboard') }}">Dashboard ({{ auth()->user()->name }})</a></li>@endauth
   @guest<li><a href="{{ route('login') }}">Login</a></li>@endguest
   @php try { $footerPages=\App\Models\Page::where('is_published',true)->where('show_in_footer',true)->orderBy('sort_order')->get(); } catch (\Throwable) { $footerPages=collect(); } @endphp
   @foreach($footerPages as $fp)<li><a href="{{ route('page.show',$fp->slug) }}">{{ $fp->title }}</a></li>@endforeach
   </ul></div>
  <div class="ip-footer-contact"><h4>Contact</h4>
   @if(\App\Models\Setting::get('show_contact_in_footer','1') === '1')
   <ul>
    <li><span class="ic">📍</span><span>{{ \App\Models\Setting::get('contact_address','Kishoreganj, Dhaka, Bangladesh') }}</span></li>
    <li><span class="ic">✉️</span><a href="mailto:{{ \App\Models\Setting::get('contact_email','info@innoparkit.com') }}">{{ \App\Models\Setting::get('contact_email','info@innoparkit.com') }}</a></li>
    <li><span class="ic">📞</span><a href="tel:{{ preg_replace('/[^+0-9]/','',\App\Models\Setting::get('contact_phone','+8801712-916848')) }}">{{ \App\Models\Setting::get('contact_phone','+8801712-916848') }}</a></li>
    @if(\App\Models\Setting::get('contact_phone_2'))<li>{{ \App\Models\Setting::get('contact_phone_2') }}</li>@endif
    @if(\App\Models\Setting::get('contact_short_description'))<li>{{ \App\Models\Setting::get('contact_short_description') }}</li>@endif
   </ul>@endif</div>
  <div class="ip-footer-stay"><h4>{{ \App\Models\Setting::get('footer_stay_heading','Stay Updated') }}</h4>
   <p>{{ \App\Models\Setting::get('footer_stay_text','Tech news, guides and project ideas — read the blog or write with us.') }}</p>
   <a href="{{ route('contact') }}" class="ip-footer-cta">{{ \App\Models\Setting::get('footer_cta_text','Get a Free Quote') }}</a>
   <ul style="margin-top:.8rem"><li><a href="{{ route('blog.index') }}">Latest Articles</a></li>
   <li><a href="{{ route('writer.apply') }}">Become a Writer</a></li></ul></div>
 </div>
 <div class="ip-footer-bottom"><div class="ip-footer-bottom-in">
  <span>{{ \App\Models\Setting::get('copyright','© '.date('Y').' InnoPark IT. All rights reserved.') }}</span>
  <nav><a href="{{ route('about') }}">About</a><a href="{{ route('blog.index') }}">Blog</a><a href="{{ route('contact') }}">Contact</a></nav>
 </div></div>
</footer>

@php $waNumber = preg_replace('/[^0-9]/','',\App\Models\Setting::get('whatsapp_number') ?: '+8801712916848'); @endphp
@if($waNumber)
<a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Hi InnoPark IT, I have a project in mind.') }}" target="_blank" rel="noopener"
 class="ip-wa" aria-label="Chat on WhatsApp">
 <svg fill="currentColor" viewBox="0 0 24 24"><path d="M17.5 14.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.39-1.47-.88-.79-1.47-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.9 1.22 3.1.15.2 2.11 3.22 5.1 4.51.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.58-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35M12.05 21.8h-.01a9.77 9.77 0 01-4.98-1.36l-.36-.21-3.7.97 1-3.6-.24-.37a9.74 9.74 0 01-1.49-5.2C2.27 6.62 6.65 2.24 12.05 2.24c2.62 0 5.08 1.02 6.93 2.87a9.73 9.73 0 012.87 6.94c0 5.39-4.38 9.75-9.8 9.75m8.42-18.3A11.8 11.8 0 0012.05.2C5.5.2.18 5.52.18 12.07c0 2.1.55 4.15 1.59 5.96L.08 24l6.1-1.6a11.83 11.83 0 005.87 1.5h.01c6.55 0 11.87-5.32 11.87-11.87 0-3.17-1.24-6.15-3.46-8.53"/></svg>
</a>
@endif

@if(\App\Models\Setting::get('cookies_warning_enabled','0')==='1')
<div id="cookiesWarning" class="ip-cookies">
 <div class="ip-cookies-in">
  <p>{{ \App\Models\Setting::get('cookies_text','We use cookies to improve your experience on our site.') }}</p>
  @if(\App\Models\Setting::get('cookies_button_url'))
  <a href="{{ \App\Models\Setting::get('cookies_button_url') }}" >Learn More</a>@endif
  <button id="cookiesAccept">{{ \App\Models\Setting::get('cookies_button_text','Accept') }}</button>
 </div>
</div>
<script>
if(localStorage.getItem('cookiesAccepted')==='1')document.getElementById('cookiesWarning').style.display='none';
document.getElementById('cookiesAccept').addEventListener('click',()=>{
 localStorage.setItem('cookiesAccepted','1');
 document.getElementById('cookiesWarning').style.display='none';});
</script>
@endif
<script>
(function(){var h=document.querySelector('.ip-header');if(!h)return;var f=function(){h.classList.toggle('ip-scrolled',(window.scrollY||0)>8)};f();window.addEventListener('scroll',f,{passive:true});})();
document.getElementById('mobileMenuBtn')?.addEventListener('click',function(){var m=document.getElementById('mobileMenu');m.classList.toggle('open');this.setAttribute('aria-expanded',m.classList.contains('open'));});
</script>
@include('frontend.blog-scroll-js')

{!! \App\Models\Setting::get('adsense_activation_code','') !!}
{!! \App\Models\Setting::get('custom_code_footer','') !!}
<style>
/* FINAL dark cards: after ALL page styles, html.dark AND body.dark */
html.dark .ip-card,body.dark .ip-card,html.dark .ip-pcard,body.dark .ip-pcard,
html.dark .ip-count,body.dark .ip-count,html.dark .ip-faq details,body.dark .ip-faq details,
html.dark .ip-news,body.dark .ip-news,html.dark .ip-info,body.dark .ip-info,
html.dark .ip-tcard,body.dark .ip-tcard,html.dark .ip-work,body.dark .ip-work{
 background-color:#0f172a!important;background-image:none!important;color:#f1f5f9!important;border-color:#263449!important}
html.dark .ip-card h3,body.dark .ip-card h3,html.dark .ip-pcard h3,body.dark .ip-pcard h3,
html.dark .ip-tcard .ip-quote-txt,body.dark .ip-tcard .ip-quote-txt,
html.dark .ip-faq summary,body.dark .ip-faq summary,html.dark .ip-news h3,body.dark .ip-news h3,
html.dark .ip-h2,body.dark .ip-h2{color:#f1f5f9!important}
html.dark .ip-card p,body.dark .ip-card p,html.dark .ip-sub,body.dark .ip-sub{color:#b6c4d6!important}
html.dark .ip-home,body.dark .ip-home{--card:#0f172a!important;--ink:#f1f5f9!important;--mut:#b6c4d6!important;--line:#263449!important;--soft:#0b1226!important}
</style>
</body></html>
