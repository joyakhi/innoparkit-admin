@php $th = \App\Support\Theme::get(); @endphp
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="{{ \App\Support\Theme::fontsUrl($th) }}" rel="stylesheet">
<style id="ip-theme-vars">
/* ===== Theme Control (Admin → Theme): CSS variables, frontend + admin ===== */
:root{
 --theme-primary:{{ $th['primary_color'] }};
 --theme-accent:{{ $th['accent_color'] }};
 --theme-gradient-start:{{ $th['gradient_start'] }};
 --theme-gradient-end:{{ $th['gradient_end'] }};
 --theme-bg-light:{{ $th['bg_light'] }};
 --theme-bg-dark:{{ $th['bg_dark'] }};
 --theme-text:{{ $th['text_color'] }};
 --theme-muted:{{ $th['muted_text'] }};
 --theme-card:{{ $th['card_bg'] }};
 --theme-border:{{ $th['border_color'] }};
 --theme-link:{{ $th['link_color'] }};
 --theme-link-hover:{{ $th['link_hover'] }};
 --theme-badge-bg:{{ $th['badge_bg'] }};
 --theme-badge-text:{{ $th['badge_text'] }};
 --theme-sidebar-bg:{{ $th['sidebar_bg'] }};
 --theme-sidebar-text:{{ $th['sidebar_text'] }};
 --theme-topbar-bg:{{ $th['topbar_bg'] }};
 --theme-topbar-text:{{ $th['topbar_text'] }};
 --theme-hero-start:{{ $th['hero_gradient_start'] }};
 --theme-hero-end:{{ $th['hero_gradient_end'] }};
 --theme-section-alt:{{ $th['section_alt_bg'] }};
 --theme-heading-font:'{{ $th['heading_font'] }}',ui-sans-system,system-ui,sans-serif;
 --theme-body-font:'{{ $th['body_font'] }}',ui-sans-system,system-ui,sans-serif;
 --theme-radius:{{ (int) $th['border_radius'] }}px;
 --theme-logo-size:{{ (int) $th['logo_size'] }}px;
 --theme-container:{{ (int) $th['container_width'] }}px;
 --theme-shadow:{{ \App\Support\Theme::shadowCss($th) }};
 --theme-section-pad:{{ \App\Support\Theme::densityPad($th) }};
 /* admin design-system variables follow the theme */
 --adm-bg:{{ $th['bg_light'] }};
 --adm-card:{{ $th['card_bg'] }};
 --adm-ink:{{ $th['text_color'] }};
 --adm-mut:{{ $th['muted_text'] }};
 --adm-line:{{ $th['border_color'] }};
 --adm-sky:{{ $th['primary_color'] }};
 --adm-soft:{{ $th['section_alt_bg'] }};
}
.dark{--adm-bg:{{ $th['bg_dark'] }};--adm-ink:#f1f5f9;--adm-card:#0f172a;--adm-mut:#a8b6c8;--adm-line:#1e293b;--adm-soft:#0b1e33}
/* container width + spacing density + shadow */
body .ip-wrap,body .ip-header-in,body .ip-footer-in,body .ip-footer-bottom-in,
body .ip-page-wrap,body .ip-ad-wrap,body .ip-cookies-in,body .ip-slide-in{max-width:var(--theme-container)}
body .ip-sec{padding-top:var(--theme-section-pad);padding-bottom:var(--theme-section-pad)}
.card,.ip-card,.ip-pcard{box-shadow:var(--theme-shadow)}
/* card / border / muted / link / badge colours (light mode) */
html:not(.dark) .ip-home,html:not(.dark) .ip-page{--ink:var(--theme-text);--card:var(--theme-card);--line:var(--theme-border);--mut:var(--theme-muted);--soft:var(--theme-section-alt);--sky:var(--theme-primary);--sky2:var(--theme-accent)}
html:not(.dark) a{color:var(--theme-link)}html:not(.dark) a:hover{color:var(--theme-link-hover)}
html:not(.dark) .ip-eyebrow,html:not(.dark) .ip-eyebrow2,html:not(.dark) .ip-tag,html:not(.dark) .ip-tag2,html:not(.dark) .badge{background:var(--theme-badge-bg);color:var(--theme-badge-text)}
html:not(.dark) .ip-soft{background:var(--theme-section-alt)}
html.dark .ip-soft{background:#0b1226}
/* hero gradient tint over each slide */
.ip-hero{background:linear-gradient(135deg,var(--theme-hero-start),var(--theme-hero-end))}
.ip-slide-bg::before{content:"";position:absolute;inset:0;background:linear-gradient(135deg,var(--theme-hero-start),var(--theme-hero-end));opacity:.55}
.ip-grad{background:linear-gradient(92deg,var(--theme-gradient-start),var(--theme-gradient-end));-webkit-background-clip:text;background-clip:text}
/* admin sidebar + topbar colours */
#sidebar{background:var(--theme-sidebar-bg);color:var(--theme-sidebar-text)}
#sidebar .navlink,#sidebar .adm-group{color:var(--theme-sidebar-text)}
#sidebar .navlink:hover{background:var(--theme-section-alt);color:var(--theme-sidebar-text)}
.adm-topbar{background:var(--theme-topbar-bg);color:var(--theme-topbar-text)}
.adm-topbar a,.adm-topbar span{color:inherit}
@if($th['animation']==='off')
*,*::before,*::after{animation:none!important;transition:none!important}
html.ip-anim .ip-reveal{opacity:1!important;transform:none!important}
.ip-slide .ip-badge,.ip-slide h1,.ip-slide h2,.ip-slide p,.ip-slide .ip-cta,.ip-slide .ip-stats{opacity:1!important;transform:none!important}
@endif
/* fonts + base colours */
body{font-family:var(--theme-body-font);background:var(--theme-bg-light);color:var(--theme-text)}
.dark body,body.dark{background:var(--theme-bg-dark);color:#f1f5f9}
h1,h2,h3,h4,h5,h6{font-family:var(--theme-heading-font)}
/* radius */
.card,.btn,.input,.adm-input,.navlink,.dropdown-menu,
.ip-pcard,.ip-btn2,.ip-in,.ip-quote,.ip-footer-cta,.ip-info,.ip-chip{border-radius:var(--theme-radius)}
/* logo size */
.ip-brand img,.adm-logo{width:var(--theme-logo-size)!important;height:var(--theme-logo-size)!important}
/* primary-colour accents */
.ip-brand-name span{color:var(--theme-primary)}
.dark .ip-brand-name span{color:var(--theme-primary)}
.ip-nav a.ip-active{color:var(--theme-primary)}
.ip-stat3 b{color:var(--theme-primary)}
.article-content a{color:var(--theme-primary)}
input[type=checkbox],input[type=radio]{accent-color:var(--theme-primary)}
@if($th['button_style']==='gradient')
.btn-primary,.navlink.active,.ip-quote,.ip-btn2-p,.ip-footer-cta,.ip-chip.on,.ip-cookies button,
nav[role="navigation"] span[aria-current] span{background:linear-gradient(135deg,var(--theme-gradient-start),var(--theme-gradient-end));color:#fff;border-color:transparent}
@elseif($th['button_style']==='solid')
.btn-primary,.navlink.active,.ip-quote,.ip-btn2-p,.ip-footer-cta,.ip-chip.on,.ip-cookies button,
nav[role="navigation"] span[aria-current] span{background:var(--theme-primary);color:#fff;border-color:transparent}
@else
.btn-primary,.ip-quote,.ip-btn2-p,.ip-footer-cta,.ip-cookies button{background:transparent;color:var(--theme-primary)!important;border:2px solid var(--theme-primary);box-shadow:none}
.navlink.active,.ip-chip.on,nav[role="navigation"] span[aria-current] span{background:var(--theme-primary);color:#fff;border-color:transparent}
@endif
@if($th['header_style']==='dark')
.ip-header{background:rgba(2,6,23,.97);color:#f1f5f9;border-bottom-color:#1e293b}
.ip-header .ip-nav a:hover{background:#1e293b}
.ip-header .ip-icon-btn{border-color:#334155}
.adm-topbar{background:#0f172a;color:#f1f5f9;border-bottom-color:#1e293b}
.adm-topbar a,.adm-topbar span{color:inherit}
@elseif($th['header_style']==='primary')
.ip-header{background:var(--theme-primary);color:#fff;border-bottom-color:transparent}
.ip-header .ip-brand-name span{color:#fff}
.ip-header .ip-nav a{color:#fff}.ip-header .ip-nav a:hover{background:rgba(255,255,255,.18)}
.ip-header .ip-nav a.ip-active{color:#fff;text-decoration:underline}
.ip-header .ip-icon-btn{border-color:rgba(255,255,255,.45);color:#fff}
.ip-header .ip-quote{background:#fff;color:var(--theme-primary)!important}
.adm-topbar{background:var(--theme-primary);color:#fff;border-bottom-color:transparent}
.adm-topbar a,.adm-topbar span{color:inherit}
@endif
@if($th['footer_style']==='light')
.ip-footer{background:#f8fafc;color:#334155;border-top:1px solid #e2e8f0}
.ip-footer h4{color:#0f172a}.ip-footer p{color:#64748b}
.ip-footer a{color:#334155}.ip-footer ul a:hover{color:var(--theme-primary)}
.ip-footer-contact li{color:#334155}.ip-footer-contact .ic{background:#e2e8f0}
.ip-socials a{background:#e2e8f0;color:#334155}
.ip-footer-bottom{background:#eef2f7;border-top-color:#e2e8f0}
.ip-footer-bottom-in,.ip-footer-bottom a{color:#64748b}
@elseif($th['footer_style']==='primary')
.ip-footer{background:linear-gradient(180deg,var(--theme-gradient-start),var(--theme-gradient-end));color:#e0f2fe}
.ip-footer h4{color:#fff}.ip-footer p{color:#e0f2fe}
.ip-footer a{color:#f0f9ff}.ip-footer-contact li{color:#f0f9ff}
.ip-footer-contact .ic{background:rgba(255,255,255,.2)}
.ip-socials a{background:rgba(255,255,255,.2);color:#fff}
.ip-footer-cta{background:#fff;color:var(--theme-primary)!important}
@endif

/* ===== FINAL card contrast guard (Joy: dark-mode homepage cards invisible) =====
   Theme colours are a LIGHT palette (card_bg/text/muted/badge/link). They must
   never paint dark-mode cards. Dark mode therefore uses a fixed readable dark
   card palette, light mode the paired theme colours. html.dark / html:not(.dark)
   + !important = final word over page <style> blocks rendered after this file
   (home/blog/service-detail styles live in the body). Covers every card type:
   service, about, AI glass, quote, portfolio, blog post, testimonial, FAQ,
   newsletter, counters, poll, sidebar, article, comments, service-detail. */
html.dark body{background:var(--theme-bg-dark)!important;color:#f1f5f9!important}
html.dark .ip-home,html.dark .ip-page{--ink:#f1f5f9!important;--mut:#b6c4d6!important;--card:#0f172a!important;--line:#263449!important;--soft:#0b1226!important;--sky:#38bdf8!important;--sky2:#7dd3fc!important}
html:not(.dark) .ip-home,html:not(.dark) .ip-page{--ink:var(--theme-text)!important;--mut:var(--theme-muted)!important;--card:var(--theme-card)!important;--line:var(--theme-border)!important;--soft:var(--theme-section-alt)!important}
/* Card containers */
html.dark .ip-card,html.dark .ip-pcard,html.dark .ip-count,html.dark .ip-faq details,
html.dark .ip-news,html.dark .ip-info,html.dark .ip-sd-card,html.dark .ip-sd-rcard,
html.dark .ipb-author,html.dark .ip-user-menu{background:#0f172a!important;color:#f1f5f9!important;border-color:#263449!important}
html:not(.dark) .ip-card,html:not(.dark) .ip-pcard,html:not(.dark) .ip-count,
html:not(.dark) .ip-faq details,html:not(.dark) .ip-news,html:not(.dark) .ip-info,
html:not(.dark) .ip-sd-card,html:not(.dark) .ip-sd-rcard,html:not(.dark) .ipb-author,
html:not(.dark) .ip-user-menu{background:var(--theme-card)!important;color:var(--theme-text)!important;border-color:var(--theme-border)!important}
html.dark .ip-soft{background:#0b1226!important;border-color:#1e293b!important}
html:not(.dark) .ip-soft{background:var(--theme-section-alt)!important;border-color:var(--theme-border)!important}
/* Headings / primary text inside cards */
html.dark .ip-card h3,html.dark .ip-pcard h3,html.dark .ip-work-in h3,
html.dark .ip-post-in2 h3 a,html.dark .ip-tcard .ip-quote-txt,html.dark .ip-who,
html.dark .ip-faq summary,html.dark .ip-news h3,html.dark .ip-field label,
html.dark .ip-check,html.dark .ip-info a,html.dark .ip-info span.v,
html.dark .ip-side h3,html.dark .ip-cat-list a,html.dark .ip-pop b,
html.dark .ip-svc-card h2,html.dark .article-content,html.dark .ip-comment .who,
html.dark .ip-comment .body,html.dark .ip-react h2,html.dark .ip-comments h2,
html.dark .ip-sd-card h2,html.dark .ip-sd-rcard h3,html.dark .ip-sd-body h2,
html.dark .ip-sd-body h3,html.dark .ip-sd-rel h2,html.dark .ipb-author a,
html.dark .ipb-rank a,html.dark .ip-h2,html.dark .ip-page h1,html.dark .ipb-sec h2,
html.dark .ip-prose strong,html.dark .ip-sub strong,html.dark .ip-faq details strong,
html.dark .ip-user-menu a,html.dark .ip-user-menu button{color:#f1f5f9!important}
html:not(.dark) .ip-card h3,html:not(.dark) .ip-pcard h3,html:not(.dark) .ip-work-in h3,
html:not(.dark) .ip-post-in2 h3 a,html:not(.dark) .ip-tcard .ip-quote-txt,
html:not(.dark) .ip-who,html:not(.dark) .ip-faq summary,html:not(.dark) .ip-news h3,
html:not(.dark) .ip-field label,html:not(.dark) .ip-check,html:not(.dark) .ip-info a,
html:not(.dark) .ip-info span.v,html:not(.dark) .ip-side h3,
html:not(.dark) .ip-cat-list a,html:not(.dark) .ip-pop b,html:not(.dark) .ip-svc-card h2,
html:not(.dark) .article-content,html:not(.dark) .ip-comment .who,
html:not(.dark) .ip-comment .body,html:not(.dark) .ip-react h2,
html:not(.dark) .ip-comments h2,html:not(.dark) .ip-sd-card h2,
html:not(.dark) .ip-sd-rcard h3,html:not(.dark) .ip-sd-body h2,
html:not(.dark) .ip-sd-body h3,html:not(.dark) .ip-sd-rel h2,
html:not(.dark) .ipb-author a,html:not(.dark) .ipb-rank a,html:not(.dark) .ip-h2,
html:not(.dark) .ip-page h1,html:not(.dark) .ipb-sec h2,
html:not(.dark) .ip-prose strong,html:not(.dark) .ip-sub strong,
html:not(.dark) .ip-faq details strong{color:var(--theme-text)!important}
/* Muted / body text inside cards (incl. portfolio + FAQ rich-text divs) */
html.dark .ip-card p,html.dark .ip-work-in>div,html.dark .ip-sub,html.dark .ip-page-sub,
html.dark .ip-post-in2 p,html.dark .ip-meta2,html.dark .ip-who span,
html.dark .ip-faq details p,html.dark .ip-faq details>div,html.dark .ip-news p,
html.dark .ip-count span,html.dark .ip-quote-out span,html.dark .ip-svc-card p,
html.dark .ip-prose,html.dark .ip-info b,html.dark .ip-cat-list ul a,
html.dark .ip-pop span,html.dark .ip-crumbs,html.dark .ip-crumbs a,
html.dark .ip-byline,html.dark .ip-fig figcaption,html.dark .ip-empty,
html.dark .ip-comment .when,html.dark .ip-sd-feat li,html.dark .ip-sd-quote p,
html.dark .ip-sd-rcard p,html.dark .ip-sd-body,html.dark .ipb-rank small,
html.dark .ipb-author small,html.dark .ip-user-head span{color:#b6c4d6!important}
html:not(.dark) .ip-card p,html:not(.dark) .ip-work-in>div,html:not(.dark) .ip-sub,
html:not(.dark) .ip-page-sub,html:not(.dark) .ip-post-in2 p,html:not(.dark) .ip-meta2,
html:not(.dark) .ip-who span,html:not(.dark) .ip-faq details p,
html:not(.dark) .ip-faq details>div,html:not(.dark) .ip-news p,
html:not(.dark) .ip-count span,html:not(.dark) .ip-quote-out span,
html:not(.dark) .ip-svc-card p,html:not(.dark) .ip-prose,html:not(.dark) .ip-info b,
html:not(.dark) .ip-cat-list ul a,html:not(.dark) .ip-pop span,
html:not(.dark) .ip-crumbs,html:not(.dark) .ip-crumbs a,html:not(.dark) .ip-byline,
html:not(.dark) .ip-fig figcaption,html:not(.dark) .ip-empty,
html:not(.dark) .ip-comment .when,html:not(.dark) .ip-sd-feat li,
html:not(.dark) .ip-sd-quote p,html:not(.dark) .ip-sd-rcard p,
html:not(.dark) .ip-sd-body,html:not(.dark) .ipb-rank small,
html:not(.dark) .ipb-author small{color:var(--theme-muted)!important}
/* Card links, icons, badges */
html.dark .ip-more,html.dark .article-content a,html.dark .ip-sd-more,
html.dark .ip-sd-body a,html.dark .ip-sd-crumbs a,html.dark .ip-cat-list a:hover,
html.dark .ip-crumbs a:hover,html.dark .ip-post-in2 h3 a:hover{color:#7dd3fc!important}
html:not(.dark) .ip-more,html:not(.dark) .article-content a,html:not(.dark) .ip-sd-more,
html:not(.dark) .ip-sd-body a,html:not(.dark) .ip-sd-crumbs a,
html:not(.dark) .ip-cat-list a:hover,html:not(.dark) .ip-crumbs a:hover,
html:not(.dark) .ip-post-in2 h3 a:hover{color:var(--theme-link)!important}
html.dark .ip-ico,html.dark .ip-svc-ico,html.dark .ip-sd-rico{background:rgba(56,189,248,.16)!important;color:#7dd3fc!important}
html:not(.dark) .ip-ico,html:not(.dark) .ip-svc-ico,html:not(.dark) .ip-sd-rico{background:var(--theme-badge-bg)!important;color:var(--theme-primary)!important}
html.dark .ip-eyebrow,html.dark .ip-eyebrow2,html.dark .ip-tag,html.dark .ip-tag2,
html.dark .badge{background:rgba(56,189,248,.16)!important;color:#bae6fd!important;border-color:rgba(125,211,252,.35)!important}
html:not(.dark) .ip-eyebrow,html:not(.dark) .ip-eyebrow2,html:not(.dark) .ip-tag,
html:not(.dark) .ip-tag2,html:not(.dark) .badge{background:var(--theme-badge-bg)!important;color:var(--theme-badge-text)!important}
html.dark .ip-count b,html.dark .ip-stat3 b,html.dark .ip-quote-out b,
html.dark .ip-sd-quote .pr,html.dark .ipb-rank .n{color:#7dd3fc!important}
html:not(.dark) .ip-count b,html:not(.dark) .ip-stat3 b,
html:not(.dark) .ip-quote-out b,html:not(.dark) .ip-sd-quote .pr,
html:not(.dark) .ipb-rank .n{color:var(--theme-primary)!important}
/* Inputs, chips, filters, poll, tabs, reactions (incl. inline-styled poll) */
html.dark .ip-input,html.dark .ip-in,html.dark .ip-cform input,html.dark .ip-cform textarea,
html.dark .ip-chip:not(.on),html.dark .ip-filter:not(.active),html.dark .ip-btn-o,
html.dark .ip-btn2-o,html.dark .ip-react-btn,html.dark .ipb-tabs button:not(.on),
html.dark [data-poll-opt]{background:#0b1226!important;color:#f1f5f9!important;border-color:#334155!important}
html:not(.dark) .ip-input,html:not(.dark) .ip-in,html:not(.dark) .ip-cform input,
html:not(.dark) .ip-cform textarea,html:not(.dark) .ip-chip:not(.on),
html:not(.dark) .ip-filter:not(.active),html:not(.dark) .ip-btn-o,
html:not(.dark) .ip-btn2-o,html:not(.dark) .ip-react-btn,
html:not(.dark) .ipb-tabs button:not(.on),html:not(.dark) [data-poll-opt]{background:var(--theme-card)!important;color:var(--theme-text)!important;border-color:var(--theme-border)!important}
html.dark .ip-input::placeholder,html.dark .ip-in::placeholder,
html.dark .ip-cform input::placeholder,html.dark .ip-cform textarea::placeholder{color:#94a3b8!important;opacity:1}
html.dark select option{color:#0f172a;background:#ffffff}
html.dark .ip-quote-out{background:rgba(56,189,248,.12)!important;border-color:rgba(125,211,252,.4)!important}
html.dark .ip-chip.on,html.dark .ip-filter.active,html.dark .ipb-tabs button.on{color:#ffffff!important}
@media(max-width:640px){html.dark .ipb-rank{background:#0f172a!important;border-color:#263449!important}
 html:not(.dark) .ipb-rank{background:var(--theme-card)!important;border-color:var(--theme-border)!important}}
html.dark .ip-tcard .ip-quote-txt p,html.dark .ip-faq details h2,html.dark .ip-faq details h3,
html.dark .ip-faq details h4,html.dark .ip-work-in strong,html.dark .ip-news .ip-ok-text{color:#f1f5f9!important}
html.dark .ip-news .ip-ok-text{color:#34d399!important}
html:not(.dark) .ip-tcard .ip-quote-txt p,html:not(.dark) .ip-faq details h2,
html:not(.dark) .ip-faq details h3,html:not(.dark) .ip-faq details h4,
html:not(.dark) .ip-work-in strong{color:var(--theme-text)!important}
html:not(.dark) .ip-news .ip-ok-text{color:#059669!important}
/* Always-dark sections/cards stay readable in BOTH modes (Joy, light mode:
   AI Services heading dark-on-dark, hero primary button blue-on-blue).
   Root cause: the light-mode guard above uses html:not(.dark) .ip-h2 /
   .ip-sub with !important (specificity 0,2,1) and html:not(.dark) a for the
   theme link colour (0,1,2) — both beat the old .ip-dark .ip-h2 (0,2,0)
   and .ip-btn-p (0,1,0) rules, so dark sections got dark text and filled
   buttons got link-blue text in light mode. Every selector below therefore
   carries html body + the section class (≥0,3,x) with !important, which
   also beats page <style> blocks rendered later in the body. */
html body .ip-home .ip-dark .ip-h2,html body .ip-dark .ip-h2,
html body .ip-glass h3,html body .ip-cta-band h2,
html body .ip-hero .ip-slide h1,html body .ip-hero .ip-slide h2,
html body .ipb-writer h2,html body .ip-sd-hero h1{color:#ffffff!important}
html body .ip-home .ip-dark .ip-sub,html body .ip-dark .ip-sub,
html body .ip-glass p,html body .ip-cta-band p,
html body .ip-hero .ip-slide p,html body .ipb-writer p,
html body .ip-sd-hero p{color:#cbd5e1!important}
html body .ip-dark .ip-eyebrow,html body .ip-hero .ip-badge,
html body .ip-slide .ip-badge{background:rgba(56,189,248,.18)!important;color:#bae6fd!important;border-color:rgba(125,211,252,.35)!important}
.ip-glass{background:rgba(255,255,255,.07)!important;border-color:rgba(255,255,255,.16)!important}
html body .ip-glass a{color:#7dd3fc!important}
.ip-stat{background:rgba(255,255,255,.07)!important;border-color:rgba(255,255,255,.16)!important}
.ip-stat b{color:#ffffff!important}.ip-stat span{color:#cbd5e1!important}
/* Filled / glass buttons: white text in both modes, never theme link colour.
   .ip-btn-p is always a hardcoded gradient (not theme button_style), so it
   is unconditional; themed buttons are white only for gradient/solid. */
html body a.ip-btn-p,html body button.ip-btn-p,html body a.ip-btn-g,
html body .ip-cta-band a.ip-btn-g,html body a.ip-chip.on,
html body .ip-filter.active,html body .ipb-tabs button.on,
html body .ip-sd-quote a.ip-sd-btn,html body .ip-sd-hero a.ip-sd-btn-g,
html body .ip-gallery-arrow,html body .ip-gallery-count,
html body .ipb-arrow{color:#ffffff!important}
html body .ip-sd-hero a.ip-sd-btn-p,html body .ipb-writer a{color:#075985!important}
/* Writer CTA cards are always gradient-dark in BOTH modes. The generic
   light/dark card guard above (html:not(.dark)/html.dark .ip-pcard,
   !important) was repainting the sidebar card white in light mode while
   its inline pale text (#dbeafe) stayed — invisible (Joy screenshot).
   These selectors carry html body + .ip-side (≥0,3,x) so they beat the
   card guard and the body-end dark-card style in the frontend layout. */
html body .ip-side .ip-writer-cta,html body .ipb-writer,html body .ip-cta-band{
 background:linear-gradient(135deg,#1e3a8a,#7c3aed)!important;color:#ffffff!important;border-color:transparent!important}
html body .ip-cta-band{background:linear-gradient(120deg,#0284c7,#4f46e5)!important}
/* Homepage AI Image section is always gradient-dark in BOTH modes.
   Light guard html:not(.dark) .ip-h2/.ip-sub !important painted its
   heading dark-on-dark (Joy screenshot); html body + .ip-ai-cta beats it. */
html body .ip-ai-cta{background:linear-gradient(150deg,var(--theme-hero-start),var(--theme-hero-end))!important;
 background:radial-gradient(50rem 24rem at 90% -20%,color-mix(in srgb,var(--theme-accent) 45%,transparent),transparent 60%),radial-gradient(40rem 22rem at -10% 115%,color-mix(in srgb,var(--theme-gradient-end) 35%,transparent),transparent 60%),linear-gradient(150deg,var(--theme-hero-start),var(--theme-hero-end))!important;color:#ffffff!important;border-radius:calc(var(--theme-radius)*1.6)!important}
html body .ip-ai-cta .ip-h2{color:#ffffff!important}
html body .ip-ai-cta .ip-sub{color:#cbd5e1!important}
html body .ip-ai-cta .ip-badge{background:rgba(56,189,248,.18)!important;color:#bae6fd!important;border-color:rgba(125,211,252,.35)!important}
html body .ip-ai-cta input{color:#ffffff!important;background:transparent!important}
html body .ip-ai-cta input::placeholder{color:#94a3b8!important;opacity:1}
html body .ip-ai-cta select{background:rgba(2,6,23,.55)!important;color:#ffffff!important;border-color:rgba(255,255,255,.3)!important}
html body .ip-ai-cta .ai-chip{background:rgba(255,255,255,.1)!important;color:#e2e8f0!important;border-color:rgba(255,255,255,.3)!important}
html body .ip-ai-cta p{color:#cbd5e1!important}
/* Section surface/spacing guard: in light mode the AI panel must sit on a
   light band with clear space below the previous dark section, never flush
   against / overlapping it. */
html:not(.dark) body .ip-ai-sec{background:var(--theme-section-alt)!important}
html.dark body .ip-ai-sec{background:var(--theme-bg-dark)!important}
/* spacing follows Theme density, with a floor so it never sits flush
   against the hero slider above it */
html body .ip-ai-sec{padding-top:max(2.2rem,var(--theme-section-pad))!important}
/* Generate button follows Theme button_style, readable on the dark panel */
@if($th['button_style']==='gradient')
html body .ip-ai-cta .ai-gen-btn{background:linear-gradient(135deg,var(--theme-gradient-start),var(--theme-gradient-end))!important;color:#ffffff!important;border-color:transparent!important}
@elseif($th['button_style']==='solid')
html body .ip-ai-cta .ai-gen-btn{background:var(--theme-primary)!important;color:#ffffff!important;border-color:transparent!important}
@else
html body .ip-ai-cta .ai-gen-btn{background:transparent!important;color:#ffffff!important;border:2px solid color-mix(in srgb,var(--theme-accent) 70%,#ffffff)!important;box-shadow:none!important}
@endif
html body .ip-ai-cta .ip-btn-g{color:#ffffff!important;border-color:rgba(255,255,255,.4)!important}
/* AI Gallery page: cards/buttons/eyebrow already use theme vars; keep
   heading/muted readable in both modes under every preset */
html:not(.dark) body .ip-ai-gallery h1{color:var(--theme-text)!important}
html.dark body .ip-ai-gallery h1{color:#f1f5f9!important}
html.dark body .ip-ai-gallery .ip-pcard{background:#0f172a!important;border-color:#1e293b!important}
html.dark body .ip-ai-gallery .ip-pcard span{color:#cbd5e1!important}
html body .ip-side .ip-writer-cta h3{color:#ffffff!important}
html body .ip-side .ip-writer-cta p{color:#dbeafe!important}
html body .ip-side .ip-writer-cta a,html body .ipb-writer a{
 background:#ffffff!important;color:#1e3a8a!important}
/* Sidebar card body text (newsletter etc.): inline #64748b is unreadable
   on the dark card; the muted guard only covered .ip-card p. */
html.dark .ip-side .ip-pcard:not(.ip-writer-cta) p{color:#b6c4d6!important}
html:not(.dark) .ip-side .ip-pcard:not(.ip-writer-cta) p{color:var(--theme-muted)!important}
/* Author card inline slate/blue text is unreadable on the dark card. */
html.dark .ip-author-card p{color:#b6c4d6!important}
html.dark .ip-author-card h1{color:#f1f5f9!important}
@if($th['button_style']!=='outline')
html body a.btn-primary,html body button.btn-primary,html body a.ip-btn2-p,
html body button.ip-btn2-p,html body a.ip-quote,html body a.ip-footer-cta,
html body .ip-cookies button,html body a.navlink.active{color:#ffffff!important}
@endif
/* Blog magazine nav + breaking ticker (always dark/red) */
html body .ipb-nav .brand,html body .ipb-nav .links a:hover,
html body .ipb-nav .links a.on,html body .ipb-nav .ip-user-btn,
html body .ipb-nav-ticker a{color:#ffffff!important}
html body .ipb-nav .links a,html body .ipb-nav .ip-guest-links a{color:#cbd5e1!important}
html body .ipb-nav .links a.hot{color:#fca5a5!important}
html body .ipb-nav .brand span{color:#38bdf8!important}
html body .ipb-nav input{color:#ffffff!important}
html body .ipb-nav .ipb-search-btn{color:#ffffff!important}
/* Blog featured slider overlay + cookies bar (always dark) */
html body .ipb-slide h2,html body .ipb-slide h2 a,html body .ipb-slide .cat{color:#ffffff!important}
html body .ipb-slide p{color:#cbd5e1!important}
html body .ip-cookies,html body .ip-cookies p{color:#f1f5f9!important}
html body .ip-cookies a{color:#e2e8f0!important}
@if($th['footer_style']==='dark')
/* Default dark footer: light-mode link colour must not paint its links */
html body .ip-footer h4{color:#ffffff!important}
html body .ip-footer a,html body .ip-footer-contact li{color:#cbd5e1!important}
html body .ip-footer p,html body .ip-footer-bottom-in,
html body .ip-footer-bottom a{color:#94a3b8!important}
html body .ip-footer ul a:hover,html body .ip-footer-bottom a:hover{color:#38bdf8!important}
html body .ip-socials a{color:#e2e8f0!important}
@endif
@if($th['header_style']==='dark')
html body .ip-header .ip-nav a,html body .ip-header .ip-brand-name,
html body .ip-header .ip-guest-links a,html body .ip-header .ip-user-btn{color:#f1f5f9!important}
@elseif($th['header_style']==='primary')
html body .ip-header .ip-nav a,html body .ip-header .ip-brand-name,
html body .ip-header .ip-guest-links a,html body .ip-header .ip-user-btn{color:#ffffff!important}
@endif
html.dark .ip-brand-name span,html.dark .ip-nav a.ip-active{color:#7dd3fc!important}
html.dark nav[role="navigation"] a,html.dark nav[role="navigation"] span[aria-disabled] span{background:#0f172a!important;border-color:#263449!important;color:#f1f5f9!important}

/* ===== FINAL admin dark chrome guard (Joy screenshot: sidebar menu labels
   dark-on-dark, only active FAQ visible) =====
   Root cause: theme sidebar/topbar colours are a LIGHT palette
   (sidebar_text #0f172a) applied unconditionally, and #sidebar .navlink
   (ID specificity) in this file beats admin-css html.dark .navlink.
   Dark mode therefore forces a fixed readable chrome palette with
   html body + ID/class selectors and !important, in both html.dark and
   body.dark forms. Light mode keeps the theme sidebar/topbar colours. */
html.dark body #sidebar,html body.dark #sidebar{background:#0f172a!important;color:#e2e8f0!important;border-right-color:#1e293b!important}
html.dark body #sidebar>a,html body.dark #sidebar>a{color:#f1f5f9!important;border-bottom-color:#1e293b!important}
html.dark body #sidebar>a span,html body.dark #sidebar>a span{color:#f1f5f9!important}
html.dark body #sidebar .adm-sidebar-close,html body.dark #sidebar .adm-sidebar-close{color:#e2e8f0!important;background:#1e293b!important}
html.dark body #sidebar .adm-group,html body.dark #sidebar .adm-group{color:#94a3b8!important}
html.dark body #sidebar .navlink,html body.dark #sidebar .navlink{color:#cbd5e1!important;background:transparent!important}
html.dark body #sidebar .navlink span,html body.dark #sidebar .navlink span,
html.dark body #sidebar .navlink svg,html body.dark #sidebar .navlink svg{color:inherit!important}
html.dark body #sidebar .navlink:hover,html body.dark #sidebar .navlink:hover{background:rgba(56,189,248,.14)!important;color:#ffffff!important}
html.dark body #sidebar .navlink.active,html body.dark #sidebar .navlink.active{background:linear-gradient(135deg,var(--theme-gradient-start),var(--theme-gradient-end))!important;color:#ffffff!important}
html.dark body #sidebar .navlink.active span,html body.dark #sidebar .navlink.active span,
html.dark body #sidebar .navlink.active svg,html body.dark #sidebar .navlink.active svg{color:#ffffff!important}
html.dark body #sidebar .adm-badge-count,html body.dark #sidebar .adm-badge-count{background:#e11d48!important;color:#ffffff!important}
html.dark body #sidebar>div,html body.dark #sidebar>div{color:#a8b6c8!important;border-top-color:#1e293b!important}
/* Topbar */
html.dark body .adm-topbar,html body.dark .adm-topbar{background:#0f172a!important;color:#f1f5f9!important;border-bottom-color:#1e293b!important}
html.dark body .adm-topbar a,html body.dark .adm-topbar a,
html.dark body .adm-topbar span,html body.dark .adm-topbar span,
html.dark body .adm-topbar nav,html body.dark .adm-topbar nav{color:#e2e8f0!important}
html.dark body .adm-topbar .btn-ghost,html body.dark .adm-topbar .btn-ghost{background:#0b1e33!important;color:#f1f5f9!important;border-color:#1e293b!important}
html.dark body .adm-topbar .btn-ghost svg,html body.dark .adm-topbar .btn-ghost svg{color:#f1f5f9!important}
html.dark body .adm-topbar input,html body.dark .adm-topbar input{background:#0b1220!important;color:#f1f5f9!important;border-color:#1e293b!important}
html.dark body .adm-topbar input::placeholder,html body.dark .adm-topbar input::placeholder{color:#94a3b8!important;opacity:1!important}
html.dark body .adm-profile-details summary,html body.dark .adm-profile-details summary{color:#f1f5f9!important}
html.dark body .adm-profile-details summary span span:last-child,html body.dark .adm-profile-details summary span span:last-child{color:#a8b6c8!important}
html.dark body .dropdown-menu,html body.dark .dropdown-menu{background:#0f172a!important;color:#f1f5f9!important;border-color:#1e293b!important}
html.dark body .dropdown-menu p,html body.dark .dropdown-menu p{color:#f1f5f9!important}
html.dark body .dropdown-menu .navlink,html body.dark .dropdown-menu .navlink{color:#cbd5e1!important;background:transparent!important}
html.dark body .dropdown-menu .navlink:hover,html body.dark .dropdown-menu .navlink:hover{background:rgba(56,189,248,.14)!important;color:#ffffff!important}
html.dark body .dropdown-menu form button.navlink,html body.dark .dropdown-menu form button.navlink{color:#fb7185!important}
/* Admin main audit: headings, cards, tables, forms, tabs, muted text */
html.dark body .adm-main,html body.dark .adm-main{color:#e2e8f0!important}
html.dark body .adm-main h1,html body.dark .adm-main h1,
html.dark body .adm-main h2,html body.dark .adm-main h2,
html.dark body .adm-main h3,html body.dark .adm-main h3,
html.dark body .adm-main h4,html body.dark .adm-main h4,
html.dark body .adm-main label,html body.dark .adm-main label,
html.dark body .adm-main .label,html body.dark .adm-main .label,
html.dark body .adm-main .adm-label,html body.dark .adm-main .adm-label{color:#f1f5f9!important}
html.dark body .adm-main .card,html body.dark .adm-main .card,
html.dark body .adm-main .adm-card,html body.dark .adm-main .adm-card{background:#0f172a!important;color:#e2e8f0!important;border-color:#1e293b!important}
html.dark body .adm-main p,html body.dark .adm-main p,
html.dark body .adm-main .adm-hint,html body.dark .adm-main .adm-hint,
html.dark body .adm-main .adm-empty,html body.dark .adm-main .adm-empty,
html.dark body .adm-main .text-slate-400,html body.dark .adm-main .text-slate-400,
html.dark body .adm-main .text-slate-500,html body.dark .adm-main .text-slate-500,
html.dark body .adm-main .text-slate-600,html body.dark .adm-main .text-slate-600{color:#a8b6c8!important}
html.dark body .adm-main .text-slate-700,html body.dark .adm-main .text-slate-700,
html.dark body .adm-main .text-slate-800,html body.dark .adm-main .text-slate-800,
html.dark body .adm-main .text-slate-900,html body.dark .adm-main .text-slate-900{color:#f1f5f9!important}
html.dark body .adm-main input,html body.dark .adm-main input,
html.dark body .adm-main select,html body.dark .adm-main select,
html.dark body .adm-main textarea,html body.dark .adm-main textarea{background:#0b1220!important;color:#f1f5f9!important;border-color:#1e293b!important}
html.dark body .adm-main input::placeholder,html body.dark .adm-main input::placeholder,
html.dark body .adm-main textarea::placeholder,html body.dark .adm-main textarea::placeholder{color:#94a3b8!important;opacity:1!important}
html.dark body .adm-main select option,html body.dark .adm-main select option{background:#0f172a!important;color:#f1f5f9!important}
html.dark body .adm-main table th,html body.dark .adm-main table th{background:#0b1e33!important;color:#a8b6c8!important}
html.dark body .adm-main table td,html body.dark .adm-main table td{color:#e2e8f0!important}
html.dark body .adm-main tbody tr:hover,html body.dark .adm-main tbody tr:hover{background:#0b1e33!important}
html.dark body .adm-main .btn-ghost,html body.dark .adm-main .btn-ghost{background:#0b1e33!important;color:#f1f5f9!important;border-color:#1e293b!important}
html.dark body .adm-main .adm-mode,html body.dark .adm-main .adm-mode{border-color:#1e293b!important;color:#e2e8f0!important}
html.dark body .adm-main .adm-mode.on,html body.dark .adm-main .adm-mode.on{background:#0b1e33!important;border-color:#38bdf8!important}
html.dark body .adm-main a:not(.btn):not(.navlink),html body.dark .adm-main a:not(.btn):not(.navlink){color:#7dd3fc!important}

/* Admin filled buttons: white text both modes (Joy: Quick Actions primary
   blue-on-blue in light mode). Admin primary stays filled even when the
   frontend button_style is outline; theme link colour must never paint it. */
html body .adm-main .btn-primary,html body .adm-topbar .btn-primary,
html body #sidebar .navlink.active,html body .adm-main .settings-tab.btn-primary{
 background:linear-gradient(135deg,var(--theme-gradient-start),var(--theme-gradient-end))!important;
 color:#ffffff!important;border-color:transparent!important}
html body .adm-main .btn-primary *,html body .adm-main .settings-tab.btn-primary *{color:#ffffff!important}
html body .adm-main .btn-danger,html body .adm-main .btn-danger *{color:#ffffff!important}
html body .adm-main .adm-badge-count,html body .adm-topbar .adm-badge-count{color:#ffffff!important}
</style>
