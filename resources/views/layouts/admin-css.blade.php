<style>
/* ===== Admin design system (self-contained: works even if compiled CSS is stale) ===== */
:root{--adm-bg:#f1f5f9;--adm-card:#fff;--adm-ink:#0f172a;--adm-mut:#52637a;--adm-line:#dbe4ef;--adm-sky:#0284c7;--adm-sky2:#0369a1;--adm-soft:#eef6fd;--adm-danger:#e11d48;--adm-ok:#059669;--adm-amber:#d97706}
.dark{--adm-bg:#020617;--adm-card:#0f172a;--adm-ink:#f1f5f9;--adm-mut:#a8b6c8;--adm-line:#1e293b;--adm-soft:#0b1e33}
body{background:var(--adm-bg)!important;color:var(--adm-ink)}
.card{background:var(--adm-card);color:var(--adm-ink);border:1px solid var(--adm-line);border-radius:1rem;box-shadow:0 4px 18px -12px rgba(2,6,23,.25)}
.btn{display:inline-flex;align-items:center;gap:.5rem;padding:.55rem 1rem;border-radius:.75rem;font-size:.9rem;font-weight:600;transition:all .2s;border:1px solid transparent;cursor:pointer;text-decoration:none;min-height:40px;box-sizing:border-box}
.btn-primary{background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff}.btn-primary:hover{filter:brightness(1.12)}
.btn-ghost{background:var(--adm-soft);color:var(--adm-ink);border-color:var(--adm-line)}.btn-ghost:hover{border-color:#38bdf8}
.btn-danger{background:#e11d48;color:#fff}.btn-danger:hover{background:#be123c}
.btn-sm{padding:.35rem .75rem;min-height:34px;font-size:.83rem}
.input{width:100%;box-sizing:border-box;border-radius:.75rem;border:1px solid var(--adm-line);background:var(--adm-card);color:var(--adm-ink);padding:.6rem .85rem;font-size:.92rem;min-height:42px}
.input:focus{outline:none;border-color:#38bdf8;box-shadow:0 0 0 3px rgba(56,189,248,.25)}
textarea.input{min-height:auto}select.input{appearance:auto}
.label{display:block;font-size:.88rem;font-weight:600;color:var(--adm-ink);margin-bottom:.35rem}
.th{padding:.8rem 1rem;text-align:left;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--adm-mut);background:var(--adm-soft);white-space:nowrap}
.td{padding:.8rem 1rem;font-size:.9rem;color:var(--adm-ink);vertical-align:middle}
table{border-collapse:collapse;width:100%}
tbody tr{border-top:1px solid var(--adm-line)}tbody tr:hover{background:var(--adm-soft)}
.badge{display:inline-flex;align-items:center;padding:.15rem .65rem;border-radius:999px;font-size:.75rem;font-weight:700;background:#e0f2fe;color:#0369a1;white-space:nowrap}
.dark .badge{background:#082f49;color:#7dd3fc}
.badge-amber{background:#fef3c7;color:#92400e}.dark .badge-amber{background:#451a03;color:#fcd34d}
.badge-green{background:#d1fae5;color:#065f46}.dark .badge-green{background:#022c22;color:#6ee7b7}
.badge-rose{background:#ffe4e6;color:#9f1239}.dark .badge-rose{background:#4c0519;color:#fda4af}
.navlink{display:flex;align-items:center;gap:.7rem;padding:.55rem .8rem;border-radius:.75rem;font-size:.92rem;font-weight:600;color:var(--adm-mut);text-decoration:none;transition:all .18s;border:none;background:none;cursor:pointer;width:100%;box-sizing:border-box;text-align:left}
.navlink:hover{background:var(--adm-soft);color:var(--adm-ink)}
.navlink.active{background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff}
.navlink svg{width:1.15rem;height:1.15rem;flex:none}
.adm-group{font-size:.68rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--adm-mut);padding:1.05rem .8rem .35rem}
.adm-badge-count{margin-left:auto;background:#e11d48;color:#fff;font-size:.7rem;font-weight:800;border-radius:999px;padding:.05rem .5rem}
.adm-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.8rem;margin-bottom:1.25rem}
.adm-head h1{font-size:1.55rem;font-weight:800;margin:0;letter-spacing:-.02em}
.adm-head p{color:var(--adm-mut);font-size:.9rem;margin:.25rem 0 0}
.adm-grid{display:grid;gap:1rem}.adm-grid-2{grid-template-columns:1fr}.adm-grid-3{grid-template-columns:1fr}.adm-grid-4{grid-template-columns:repeat(2,1fr)}
@media(min-width:768px){.adm-grid-2{grid-template-columns:repeat(2,1fr)}.adm-grid-3{grid-template-columns:repeat(2,1fr)}}
@media(min-width:1100px){.adm-grid-3{grid-template-columns:repeat(3,1fr)}.adm-grid-4{grid-template-columns:repeat(4,1fr)}}
.adm-form{display:grid;gap:1rem}.adm-row{display:grid;gap:1rem}
@media(min-width:640px){.adm-row-2{grid-template-columns:repeat(2,1fr)}.adm-row-3{grid-template-columns:repeat(3,1fr)}}
.adm-check{display:flex;align-items:center;gap:.6rem;font-weight:600;font-size:.92rem;cursor:pointer;min-height:40px}
.adm-check input{width:1.15rem;height:1.15rem;accent-color:#0284c7;flex:none}
.adm-switch{position:relative;width:46px;height:26px;flex:none}
.adm-switch input{opacity:0;width:100%;height:100%;position:absolute;margin:0;cursor:pointer;z-index:2}
.adm-switch i{position:absolute;inset:0;background:#cbd5e1;border-radius:999px;transition:.25s}
.adm-switch i:after{content:"";position:absolute;left:3px;top:3px;width:20px;height:20px;border-radius:50%;background:#fff;transition:.25s;box-shadow:0 1px 4px rgba(0,0,0,.3)}
.adm-switch input:checked+i{background:#0284c7}.adm-switch input:checked+i:after{transform:translateX(20px)}
.adm-tabs{display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:1.1rem}
.adm-empty{text-align:center;padding:2.6rem 1rem;color:var(--adm-mut)}
.adm-thumb{width:64px;height:42px;border-radius:.6rem;object-fit:cover;flex:none}
.adm-actions{display:flex;gap:.45rem;flex-wrap:wrap;align-items:center}
.adm-hint{font-size:.8rem;color:var(--adm-mut);margin-top:.3rem;line-height:1.5}
.adm-err{color:#e11d48;font-size:.85rem;margin-top:.3rem}
.adm-section-title{font-size:1.05rem;font-weight:800;margin:0}
.adm-mode{border:2px solid var(--adm-line);border-radius:1rem;padding:1rem;transition:border-color .2s,background .2s}
.adm-mode.on{border-color:#0284c7;background:var(--adm-soft)}
.adm-mode.off{opacity:.55}
.adm-mode-head{display:flex;align-items:center;gap:.6rem;font-weight:800;cursor:pointer;min-height:40px}
.adm-mode-head input{width:1.15rem;height:1.15rem;accent-color:#0284c7}
/* layout */
#sidebar{position:fixed;inset:0 auto 0 0;z-index:40;width:264px;transform:translateX(-100%);transition:transform .3s;background:var(--adm-card);border-right:1px solid var(--adm-line);display:flex;flex-direction:column}
#sidebar.open{transform:none;box-shadow:0 0 60px rgba(2,6,23,.35)}
@media(min-width:1024px){#sidebar{transform:none}.adm-main-wrap{padding-left:264px}}
#sidebarOverlay{position:fixed;inset:0;background:rgba(2,6,23,.55);z-index:30;display:none}
#sidebarOverlay.show{display:block}
@media(min-width:1024px){#sidebarOverlay{display:none!important}}
.adm-topbar{position:sticky;top:0;z-index:20;min-height:64px;background:var(--adm-card);border-bottom:1px solid var(--adm-line);display:flex;align-items:center;gap:.7rem;padding:.5rem 1rem}
.adm-main{padding:1.1rem;max-width:1400px;margin:0 auto;width:100%;box-sizing:border-box;overflow-x:hidden}
@media(min-width:640px){.adm-main{padding:1.5rem}}
.dropdown-menu{display:none;background:var(--adm-card);color:var(--adm-ink);border:1px solid var(--adm-line);border-radius:1rem;box-shadow:0 18px 40px -18px rgba(2,6,23,.4)}
.dropdown-menu.open{display:block}
.adm-topbar{z-index:60}
@media(min-width:1024px){body.adm-collapsed #sidebar{transform:translateX(-100%)}body.adm-collapsed .adm-main-wrap{padding-left:0}}
/* utility subset (stale-bundle insurance) */
.flex{display:flex}.grid{display:grid}.hidden{display:none}.block{display:block}.inline-flex{display:inline-flex}
.items-center{align-items:center}.items-start{align-items:flex-start}.items-end{align-items:flex-end}
.justify-between{justify-content:space-between}.justify-center{justify-content:center}.justify-end{justify-content:flex-end}
.flex-wrap{flex-wrap:wrap}.flex-col{flex-direction:column}.flex-1{flex:1}.shrink-0{flex:none}.ml-auto{margin-left:auto}.w-full{width:100%}
.gap-1{gap:.25rem}.gap-2{gap:.5rem}.gap-3{gap:.75rem}.gap-4{gap:1rem}.gap-5{gap:1.25rem}.gap-6{gap:1.5rem}
.space-y-1>*+*{margin-top:.25rem}.space-y-2>*+*{margin-top:.5rem}.space-y-3>*+*{margin-top:.75rem}.space-y-4>*+*{margin-top:1rem}.space-y-5>*+*{margin-top:1.25rem}.space-y-6>*+*{margin-top:1.5rem}
.p-2{padding:.5rem}.p-3{padding:.75rem}.p-4{padding:1rem}.p-5{padding:1.25rem}.p-6{padding:1.5rem}
.px-2{padding-left:.5rem;padding-right:.5rem}.px-3{padding-left:.75rem;padding-right:.75rem}.px-4{padding-left:1rem;padding-right:1rem}.px-5{padding-left:1.25rem;padding-right:1.25rem}.px-6{padding-left:1.5rem;padding-right:1.5rem}
.py-1{padding-top:.25rem;padding-bottom:.25rem}.py-2{padding-top:.5rem;padding-bottom:.5rem}.py-3{padding-top:.75rem;padding-bottom:.75rem}.py-10{padding-top:2.5rem;padding-bottom:2.5rem}
.pt-4{padding-top:1rem}.pb-4{padding-bottom:1rem}.pl-8{padding-left:2rem}
.m-0{margin:0}.mt-1{margin-top:.25rem}.mt-2{margin-top:.5rem}.mt-3{margin-top:.75rem}.mt-4{margin-top:1rem}.mt-5{margin-top:1.25rem}.mt-6{margin-top:1.5rem}
.mb-1{margin-bottom:.25rem}.mb-2{margin-bottom:.5rem}.mb-3{margin-bottom:.75rem}.mb-4{margin-bottom:1rem}.mb-5{margin-bottom:1.25rem}.mb-6{margin-bottom:1.5rem}
.mx-1{margin-left:.25rem;margin-right:.25rem}.mx-auto{margin-left:auto;margin-right:auto}
.text-xs{font-size:.75rem}.text-sm{font-size:.875rem}.text-base{font-size:1rem}.text-lg{font-size:1.125rem}.text-xl{font-size:1.25rem}.text-2xl{font-size:1.5rem}.text-3xl{font-size:1.875rem}
.font-medium{font-weight:500}.font-semibold{font-weight:600}.font-bold{font-weight:700}.font-extrabold{font-weight:800}.font-mono{font-family:ui-monospace,Menlo,monospace}
.text-center{text-align:center}.text-left{text-align:left}.text-right{text-align:right}
.text-slate-400,.text-slate-500,.text-slate-600{color:var(--adm-mut)}
.text-slate-700,.text-slate-800,.text-slate-900{color:var(--adm-ink)}
.dark .text-slate-400,.dark .text-slate-500{color:#94a3b8}
.text-sky-600,.text-sky-700{color:#0369a1}.dark .text-sky-400{color:#38bdf8}
.text-rose-600{color:#e11d48}.text-emerald-600{color:#059669}.text-amber-600{color:#d97706}.text-white{color:#fff}
.border{border:1px solid var(--adm-line)}.border-b{border-bottom:1px solid var(--adm-line)}.border-t{border-top:1px solid var(--adm-line)}
.border-slate-100,.border-slate-200,.border-slate-300{border-color:var(--adm-line)}
.dark .border-slate-700,.dark .border-slate-800{border-color:var(--adm-line)}
.rounded-lg{border-radius:.6rem}.rounded-xl{border-radius:.85rem}.rounded-2xl{border-radius:1rem}.rounded-full{border-radius:999px}
.overflow-x-auto{overflow-x:auto;-webkit-overflow-scrolling:touch}.overflow-hidden{overflow:hidden}.overflow-y-auto{overflow-y:auto}
.max-w-xs{max-width:20rem}.max-w-md{max-width:28rem}.max-w-2xl{max-width:42rem}.max-w-3xl{max-width:48rem}.max-w-4xl{max-width:56rem}.max-w-5xl{max-width:64rem}
.w-5{width:1.25rem}.h-5{height:1.25rem}.w-8{width:2rem}.h-8{height:2rem}.w-9{width:2.25rem}.h-9{height:2.25rem}.w-16{width:4rem}.h-10{height:2.5rem}.h-16{height:4rem}.h-40{height:10rem}
.object-cover{object-fit:cover}.object-contain{object-fit:contain}.truncate{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.min-w-0{min-width:0}.relative{position:relative}.absolute{position:absolute}.right-0{right:0}.z-50{z-index:50}
.bg-sky-600{background:#0284c7}.bg-emerald-600{background:#059669}.bg-indigo-600{background:#4f46e5}.bg-amber-600{background:#d97706}
.bg-slate-100,.bg-slate-200{background:var(--adm-soft)}
@media(min-width:640px){.sm\:grid-cols-2{grid-template-columns:repeat(2,1fr)}.sm\:grid-cols-3{grid-template-columns:repeat(3,1fr)}.sm\:grid-cols-4{grid-template-columns:repeat(4,1fr)}.sm\:block{display:block}.sm\:hidden{display:none}.sm\:px-6{padding-left:1.5rem;padding-right:1.5rem}}
@media(min-width:768px){.md\:block{display:block}.md\:grid-cols-2{grid-template-columns:repeat(2,1fr)}.md\:grid-cols-3{grid-template-columns:repeat(3,1fr)}}
@media(min-width:1024px){.lg\:grid-cols-2{grid-template-columns:repeat(2,1fr)}.lg\:grid-cols-3{grid-template-columns:repeat(3,1fr)}.lg\:col-span-2{grid-column:span 2}.lg\:hidden{display:none}}
@media(min-width:1280px){.xl\:grid-cols-4{grid-template-columns:repeat(4,1fr)}}
.grid-cols-2{grid-template-columns:repeat(2,1fr)}
input[type=checkbox],input[type=radio]{accent-color:#0284c7}
img{max-width:100%}

/* ===== Missing-class + dark-mode hardening (live fix) ===== */
.adm-input{width:100%;box-sizing:border-box;border-radius:.75rem;border:1px solid var(--adm-line);background:var(--adm-card);color:var(--adm-ink);padding:.6rem .85rem;font-size:.92rem;min-height:42px;font-family:inherit}
.adm-input:focus{outline:none;border-color:#38bdf8;box-shadow:0 0 0 3px rgba(56,189,248,.25)}
textarea.adm-input{min-height:auto;line-height:1.55}
.adm-label{display:block;font-size:.88rem;font-weight:700;color:var(--adm-ink);margin-bottom:.35rem}
.adm-error{color:#e11d48;font-size:.85rem;margin-top:.3rem}
.card-body{padding:1.25rem}
.adm-table{width:100%;border-collapse:collapse}
.adm-table th{padding:.8rem 1rem;text-align:left;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--adm-mut);background:var(--adm-soft);white-space:nowrap}
.adm-table td{padding:.8rem 1rem;font-size:.9rem;color:var(--adm-ink);vertical-align:middle}
.adm-table tbody tr{border-top:1px solid var(--adm-line)}
.settings-panel{display:block}.settings-panel.hidden{display:none!important}.settings-panel.active{display:block}
.settings-tab{cursor:pointer}
.badge-blue{background:#e0f2fe;color:#0369a1}.badge-red{background:#ffe4e6;color:#9f1239}
.aspect-video{aspect-ratio:16/9}.capitalize{text-transform:capitalize}.break-all{word-break:break-all}
.whitespace-nowrap{white-space:nowrap}.whitespace-pre-line{white-space:pre-line}.underline{text-decoration:underline}
.bg-white{background:var(--adm-card)}.bg-slate-50{background:var(--adm-soft)}.bg-slate-950{background:#020617}
.bg-amber-50{background:#fffbeb}.bg-emerald-50{background:#ecfdf5}.bg-sky-100{background:#e0f2fe}
.border-amber-200{border-color:#fde68a}.border-emerald-200{border-color:#a7f3d0}.border-dashed{border-style:dashed}
.text-amber-500{color:#f59e0b}.text-amber-700{color:#b45309}.text-emerald-800{color:#065f46}
.max-w-xl{max-width:36rem}.min-h-screen{min-height:100vh}.p-10{padding:2.5rem}
.px-1{padding-left:.25rem;padding-right:.25rem}.py-1\.5{padding-top:.375rem;padding-bottom:.375rem}
.pl-10{padding-left:2.5rem}.mr-1{margin-right:.25rem}.mr-4{margin-right:1rem}.mb-0{margin-bottom:0}
.gap-1\.5{gap:.375rem}.w-4{width:1rem}.h-4{height:1rem}.w-14{width:3.5rem}.h-14{height:3.5rem}
.w-2\.5{width:.625rem}.h-2\.5{height:.625rem}.rounded-t-lg{border-top-left-radius:.6rem;border-top-right-radius:.6rem}
.min-w-\[480px\]{min-width:480px}.min-w-\[560px\]{min-width:560px}.min-w-\[640px\]{min-width:640px}
.min-w-\[720px\]{min-width:720px}.min-w-\[760px\]{min-width:760px}.min-h-\[380px\]{min-height:380px}
.text-\[9px\]{font-size:9px}.text-\[10px\]{font-size:10px}.text-\[13px\]{font-size:13px}
.\!px-2\.5{padding-left:.625rem!important;padding-right:.625rem!important}
.\!px-3{padding-left:.75rem!important;padding-right:.75rem!important}
.\!px-6{padding-left:1.5rem!important;padding-right:1.5rem!important}
.\!py-1{padding-top:.25rem!important;padding-bottom:.25rem!important}
.\!py-1\.5{padding-top:.375rem!important;padding-bottom:.375rem!important}
.\!py-2{padding-top:.5rem!important;padding-bottom:.5rem!important}
.\!py-2\.5{padding-top:.625rem!important;padding-bottom:.625rem!important}
.\!py-3{padding-top:.75rem!important;padding-bottom:.75rem!important}
.\!mb-0{margin-bottom:0!important}.\!w-auto{width:auto!important}
.\!bg-amber-100{background:#fef3c7!important}.\!text-amber-700{color:#b45309!important}
.photo-row{display:flex;gap:.8rem;align-items:flex-start;flex-wrap:wrap}
.row-check{width:1.1rem;height:1.1rem;accent-color:#0284c7}
@media(min-width:640px){.sm\:col-span-2{grid-column:span 2}.sm\:p-8{padding:2rem}}
@media(min-width:1024px){.lg\:col-span-3{grid-column:span 3}.lg\:grid-cols-\[1fr\,340px\]{grid-template-columns:1fr 340px}}
@media(min-width:1280px){.xl\:grid-cols-3{grid-template-columns:repeat(3,1fr)}}
/* generic form safety: no unstyled field anywhere in admin */
.adm-main input[type=text],.adm-main input[type=email],.adm-main input[type=password],
.adm-main input[type=url],.adm-main input[type=number],.adm-main input[type=tel],
.adm-main input[type=search],.adm-main input[type=date],.adm-main input[type=datetime-local],
.adm-main input[type=file],.adm-main select,.adm-main textarea{
 box-sizing:border-box;border:1px solid var(--adm-line);border-radius:.75rem;
 background:var(--adm-card);color:var(--adm-ink);padding:.55rem .8rem;font-size:.92rem;
 min-height:40px;font-family:inherit;max-width:100%}
.adm-main textarea{line-height:1.55}
.adm-main input:focus,.adm-main select:focus,.adm-main textarea:focus{
 outline:none;border-color:#38bdf8;box-shadow:0 0 0 3px rgba(56,189,248,.25)}
.adm-main label{color:var(--adm-ink)}
.adm-main h1,.adm-main h2,.adm-main h3,.adm-main h4{color:var(--adm-ink)}
/* ===== Dark mode: fully self-contained, no utility dependence ===== */
html.dark{color-scheme:dark;--adm-bg:#020617;--adm-card:#0f172a;--adm-ink:#f1f5f9;--adm-mut:#a8b6c8;--adm-line:#1e293b;--adm-soft:#0b1e33}
html.dark body{background:#020617!important;color:#f1f5f9!important}
html.dark .card,html.dark #sidebar,html.dark .adm-topbar,html.dark .dropdown-menu{
 background:#0f172a!important;color:#f1f5f9!important;border-color:#1e293b!important}
html.dark .bg-white,html.dark .bg-slate-50,html.dark .bg-slate-100,html.dark .bg-slate-200{background:#0f172a!important}
html.dark .bg-amber-50{background:#451a03!important}html.dark .bg-emerald-50{background:#022c22!important}
html.dark .bg-sky-100{background:#082f49!important}
html.dark .input,html.dark .adm-input,html.dark .adm-main input,html.dark .adm-main select,html.dark .adm-main textarea{
 background:#0b1220!important;color:#f1f5f9!important;border-color:#1e293b!important}
html.dark .th,html.dark .adm-table th{background:#0b1e33!important;color:#a8b6c8!important}
html.dark .td,html.dark .adm-table td{color:#f1f5f9!important}
html.dark tbody tr{border-top-color:#1e293b}html.dark tbody tr:hover{background:#0b1e33}
html.dark .text-slate-400,html.dark .text-slate-500,html.dark .text-slate-600{color:#94a3b8!important}
html.dark .text-slate-700,html.dark .text-slate-800,html.dark .text-slate-900{color:#f1f5f9!important}
html.dark .dark\:text-slate-100,html.dark .dark\:text-slate-200,html.dark .dark\:text-slate-300{color:#e2e8f0}
html.dark .dark\:text-slate-400{color:#94a3b8}html.dark .dark\:text-white{color:#fff}
html.dark .dark\:text-sky-300,html.dark .dark\:text-sky-400{color:#38bdf8}
html.dark .dark\:text-amber-300{color:#fcd34d}
html.dark .dark\:bg-slate-700{background:#334155}html.dark .dark\:bg-slate-900\/60{background:rgba(15,23,42,.6)}
html.dark .dark\:bg-slate-950{background:#020617}html.dark .dark\:bg-sky-900{background:#0c4a6e}
html.dark .dark\:bg-amber-950{background:#451a03}
html.dark .dark\:border-slate-700,html.dark .dark\:border-slate-800,
html.dark .dark\:border-slate-800\/60{border-color:#1e293b}
html.dark .dark\:border-amber-800{border-color:#92400e}
html.dark .border-slate-100,html.dark .border-slate-200,html.dark .border-slate-300{border-color:#1e293b!important}
html.dark .btn-ghost{background:#0b1e33;color:#f1f5f9;border-color:#1e293b}
html.dark .navlink{color:#a8b6c8}html.dark .navlink:hover{background:#0b1e33;color:#f1f5f9}
html.dark select option{color:#f1f5f9;background:#0f172a}
html.dark input::placeholder,html.dark textarea::placeholder{color:#94a3b8;opacity:1}

/* ===== Instant dark repaint + one-click sidebar (live fix) ===== */
html{color-scheme:light}
html.dark,body.dark{color-scheme:dark;--adm-bg:#020617;--adm-card:#0f172a;--adm-ink:#f1f5f9;--adm-mut:#a8b6c8;--adm-line:#1e293b;--adm-soft:#0b1e33}
body,.card,#sidebar,.adm-topbar,.dropdown-menu,.input,.adm-input,.btn-ghost,.navlink,.th,.td{
 transition:background-color .25s ease,color .25s ease,border-color .25s ease}
#sidebar{transition:transform .3s ease,background-color .25s ease,color .25s ease}
body.dark{background:#020617!important;color:#f1f5f9!important}
body.dark .card,body.dark #sidebar,body.dark .adm-topbar,body.dark .dropdown-menu{
 background:#0f172a!important;color:#f1f5f9!important;border-color:#1e293b!important}
body.dark .bg-white,body.dark .bg-slate-50,body.dark .bg-slate-100,body.dark .bg-slate-200{background:#0f172a!important}
body.dark .input,body.dark .adm-input,body.dark .adm-main input,body.dark .adm-main select,body.dark .adm-main textarea{
 background:#0b1220!important;color:#f1f5f9!important;border-color:#1e293b!important}
body.dark .text-slate-700,body.dark .text-slate-800,body.dark .text-slate-900{color:#f1f5f9!important}
body.dark .text-slate-400,body.dark .text-slate-500,body.dark .text-slate-600{color:#94a3b8!important}
body.dark .border-slate-100,body.dark .border-slate-200,body.dark .border-slate-300{border-color:#1e293b!important}
body.dark .btn-ghost{background:#0b1e33;color:#f1f5f9;border-color:#1e293b}
body.dark .navlink{color:#a8b6c8}body.dark .navlink:hover{background:#0b1e33;color:#f1f5f9}
body.dark .adm-group{color:#a8b6c8}
/* one-click touch: no hover-delay double-tap, big targets */
button,a,.navlink,.adm-group-btn{touch-action:manipulation;-webkit-tap-highlight-color:transparent}
#sidebarToggle{min-width:44px;min-height:44px}
/* stacking: sidebar above topbar, overlay below sidebar but above content;
   overlay only intercepts clicks while open */
#sidebar{z-index:70}
#sidebarOverlay{z-index:65;pointer-events:none}
#sidebarOverlay.show{pointer-events:auto}
body.adm-sidebar-open #sidebar{transform:none;box-shadow:0 0 60px rgba(2,6,23,.35)}
body.adm-sidebar-open #sidebarOverlay{display:block;pointer-events:auto}
@media(min-width:1024px){body.adm-sidebar-open #sidebarOverlay{display:none}}
/* collapsible groups */
.adm-group-btn{display:flex;align-items:center;justify-content:space-between;width:100%;
 background:none;border:none;cursor:pointer;font-family:inherit;text-align:left;min-height:40px}
.adm-group-chev{transition:transform .25s ease;font-size:.8rem}
.adm-group-btn.collapsed .adm-group-chev{transform:rotate(-90deg)}
.adm-group-items{display:block}
.adm-group-items.collapsed{display:none}
@media(prefers-reduced-motion:reduce){body,.card,#sidebar,.adm-topbar{transition:none}}

/* ===== Mobile chrome hardening (Joy phone: sidebar/dark press did nothing) =====
   Big 48px tap targets, highest stacking in the topbar, taps land on the
   button itself (icon never intercepts), nothing can cover them. */
.adm-chrome-btn,#sidebarToggle,#sidebarToggleDesktop,#themeToggle{
 min-width:48px!important;min-height:48px!important;width:48px;height:48px;
 padding:0!important;display:inline-flex;align-items:center;justify-content:center;
 position:relative;z-index:90;pointer-events:auto;flex:none;
 touch-action:manipulation;-webkit-tap-highlight-color:transparent;cursor:pointer}
#sidebarToggle svg,#themeToggle svg{width:24px;height:24px;pointer-events:none;flex:none}
.adm-topbar{flex-wrap:nowrap}
.adm-topbar>*{flex:none}
.adm-sidebar-close{display:none}
@media(max-width:1023px){
 /* off-canvas: closed fully off-screen, open fully on-screen — !important
    so no stale/compiled rule can keep it translated away */
 #sidebar{left:0!important;width:min(300px,86vw)!important;z-index:95!important;
  transform:translateX(-105%)!important;visibility:hidden;
  transition:transform .3s ease,visibility 0s linear .3s}
 body.adm-sidebar-open #sidebar,#sidebar.open{
  transform:none!important;visibility:visible;
  transition:transform .3s ease,visibility 0s;
  box-shadow:0 0 60px rgba(2,6,23,.4)}
 #sidebarOverlay{z-index:94!important}
 .adm-topbar{z-index:60!important;padding:.4rem .6rem;gap:.45rem}
 .adm-sidebar-close{display:flex;position:absolute;top:8px;right:8px;
  width:48px;height:48px;min-width:48px;min-height:48px;z-index:96;
  align-items:center;justify-content:center;border:none;border-radius:.8rem;
  background:var(--adm-soft);color:var(--adm-ink);font-size:1.15rem;cursor:pointer;
  touch-action:manipulation;-webkit-tap-highlight-color:transparent}
}
@media(max-width:767px){
 /* keep the topbar uncrowded at phone width: breadcrumb + search hidden
    by media query directly, not utility classes */
 .adm-topbar nav,.adm-topbar form{display:none!important}
}
@media(min-width:1024px){
 #sidebar{visibility:visible}
 body.adm-collapsed #sidebar{transform:translateX(-105%)!important;visibility:hidden}
}

/* ===== Theme final word: light AND dark forced !important on EVERY surface =====
   Compiled Tailwind dark: utilities / stale bundles can never keep the
   dashboard dark in light mode (or light in dark mode) again. */
html:not(.dark){color-scheme:light;--adm-bg:#f1f5f9;--adm-card:#ffffff;--adm-ink:#0f172a;--adm-mut:#52637a;--adm-line:#dbe4ef;--adm-soft:#eef6fd}
html:not(.dark) body{background:#f1f5f9!important;color:#0f172a!important}
html:not(.dark) .adm-main,html:not(.dark) .adm-main-wrap{background:#f1f5f9!important;color:#0f172a!important}
html:not(.dark) .card,html:not(.dark) .adm-card,html:not(.dark) #sidebar,html:not(.dark) .adm-topbar,
html:not(.dark) .dropdown-menu,html:not(.dark) .settings-panel,html:not(.dark) .adm-mode{
 background:#ffffff!important;color:#0f172a!important;border-color:#dbe4ef!important}
html:not(.dark) .bg-white,html:not(.dark) .bg-slate-50,html:not(.dark) .bg-slate-100,
html:not(.dark) .bg-slate-200,html:not(.dark) .dark\:bg-slate-700,html:not(.dark) .dark\:bg-slate-800,
html:not(.dark) .dark\:bg-slate-900,html:not(.dark) .dark\:bg-slate-900\/60,
html:not(.dark) .dark\:bg-slate-950,html:not(.dark) .dark\:bg-sky-900{background:#ffffff!important}
html:not(.dark) .dark\:bg-amber-950{background:#fffbeb!important}
html:not(.dark) .input,html:not(.dark) .adm-input,html:not(.dark) .adm-main input,
html:not(.dark) .adm-main select,html:not(.dark) .adm-main textarea{
 background:#ffffff!important;color:#0f172a!important;border-color:#dbe4ef!important}
html:not(.dark) .th,html:not(.dark) .adm-table th,html:not(.dark) table th{
 background:#eef6fd!important;color:#52637a!important;border-color:#dbe4ef!important}
html:not(.dark) .td,html:not(.dark) .adm-table td,html:not(.dark) table td{
 color:#0f172a!important;border-color:#dbe4ef!important}
html:not(.dark) tbody tr{border-top-color:#dbe4ef!important}
html:not(.dark) tbody tr:hover{background:#eef6fd!important}
html:not(.dark) .text-slate-700,html:not(.dark) .text-slate-800,html:not(.dark) .text-slate-900,
html:not(.dark) .dark\:text-slate-100,html:not(.dark) .dark\:text-slate-200,
html:not(.dark) .dark\:text-slate-300,html:not(.dark) .dark\:text-white{color:#0f172a!important}
html:not(.dark) .text-slate-400,html:not(.dark) .text-slate-500,html:not(.dark) .text-slate-600,
html:not(.dark) .dark\:text-slate-400{color:#52637a!important}
html:not(.dark) .dark\:text-sky-300,html:not(.dark) .dark\:text-sky-400{color:#0369a1!important}
html:not(.dark) .dark\:text-amber-300{color:#b45309!important}
html:not(.dark) .border-slate-100,html:not(.dark) .border-slate-200,html:not(.dark) .border-slate-300,
html:not(.dark) .dark\:border-slate-700,html:not(.dark) .dark\:border-slate-800,
html:not(.dark) .dark\:border-slate-800\/60{border-color:#dbe4ef!important}
html:not(.dark) .btn-ghost{background:#eef6fd!important;color:#0f172a!important;border-color:#dbe4ef!important}
html:not(.dark) .navlink{color:#52637a!important}
html:not(.dark) .navlink:hover{background:#eef6fd!important;color:#0f172a!important}
html:not(.dark) .navlink.active{background:linear-gradient(135deg,#0284c7,#2563eb)!important;color:#fff!important}
html:not(.dark) .adm-group,html:not(.dark) .adm-hint,html:not(.dark) .adm-empty{color:#52637a!important}
html:not(.dark) .adm-head h1,html:not(.dark) .adm-section-title,html:not(.dark) .label,
html:not(.dark) .adm-label{color:#0f172a!important}
html:not(.dark) select option{color:#0f172a!important;background:#fff!important}
html:not(.dark) input::placeholder,html:not(.dark) textarea::placeholder{color:#64748b!important;opacity:1}
html.dark .adm-main,html.dark .adm-main-wrap{background:#020617!important;color:#f1f5f9!important}
html.dark .adm-card,html.dark .settings-panel,html.dark .adm-mode{
 background:#0f172a!important;color:#f1f5f9!important;border-color:#1e293b!important}
html.dark table th{background:#0b1e33!important;color:#a8b6c8!important;border-color:#1e293b!important}
html.dark table td{color:#f1f5f9!important;border-color:#1e293b!important}

/* ===== NO-JS chrome (final word): server-link sidebar + theme, details menu =====
   Sidebar state is a server-rendered body class from the sidebar cookie:
   sidebar-open / sidebar-closed / sidebar-default (desktop open, mobile
   closed). Menu/overlay/close are plain links. No checkbox, no label, no JS. */
#sidebarToggle,#sidebarToggleDesktop,#sidebarClose{text-decoration:none;cursor:pointer;touch-action:manipulation;-webkit-tap-highlight-color:transparent}
#themeToggle{text-decoration:none;cursor:pointer;touch-action:manipulation;-webkit-tap-highlight-color:transparent}
.adm-profile-details summary::-webkit-details-marker{display:none}
.adm-profile-details .dropdown-menu{display:none}
.adm-profile-details[open] .dropdown-menu{display:block!important}
.adm-menu-desktop{display:none!important}
@media(max-width:1023px){
 #sidebar{transform:translateX(-105%)!important;visibility:hidden!important;
  transition:transform .3s ease,visibility 0s linear .3s!important;z-index:95!important}
 body.sidebar-open #sidebar,body.adm-sidebar-open #sidebar{transform:none!important;visibility:visible!important;
  transition:transform .3s ease,visibility 0s!important;box-shadow:0 0 60px rgba(2,6,23,.4)}
 #sidebarOverlay{display:none!important}
 body.sidebar-open #sidebarOverlay,body.adm-sidebar-open #sidebarOverlay{display:block!important;position:fixed;inset:0;
  background:rgba(2,6,23,.55);z-index:94!important;cursor:pointer}
 .adm-main-wrap{padding-left:0!important}
}
@media(min-width:1024px){
 .adm-menu-mobile{display:none!important}
 .adm-menu-desktop{display:inline-flex!important}
 #sidebar{transform:none!important;visibility:visible!important;transition:transform .3s ease!important}
 .adm-main-wrap{padding-left:264px!important;transition:padding-left .3s ease}
 body.sidebar-closed #sidebar{transform:translateX(-105%)!important;visibility:hidden!important}
 body.sidebar-closed .adm-main-wrap{padding-left:0!important}
 #sidebarOverlay{display:none!important}
 .adm-sidebar-close{display:none!important}
}
.settings-panel{display:block}.settings-panel.hidden{display:none!important}.settings-panel.active{display:block}
.settings-tab{cursor:pointer}
.badge-blue{background:#e0f2fe;color:#0369a1}.badge-red{background:#ffe4e6;color:#9f1239}
.aspect-video{aspect-ratio:16/9}.capitalize{text-transform:capitalize}.break-all{word-break:break-all}
.whitespace-nowrap{white-space:nowrap}.whitespace-pre-line{white-space:pre-line}.underline{text-decoration:underline}
.bg-white{background:var(--adm-card)}.bg-slate-50{background:var(--adm-soft)}.bg-slate-950{background:#020617}
.bg-amber-50{background:#fffbeb}.bg-emerald-50{background:#ecfdf5}.bg-sky-100{background:#e0f2fe}
.border-amber-200{border-color:#fde68a}.border-emerald-200{border-color:#a7f3d0}.border-dashed{border-style:dashed}
.text-amber-500{color:#f59e0b}.text-amber-700{color:#b45309}.text-emerald-800{color:#065f46}
.max-w-xl{max-width:36rem}.min-h-screen{min-height:100vh}.p-10{padding:2.5rem}
.px-1{padding-left:.25rem;padding-right:.25rem}.py-1\.5{padding-top:.375rem;padding-bottom:.375rem}
.pl-10{padding-left:2.5rem}.mr-1{margin-right:.25rem}.mr-4{margin-right:1rem}.mb-0{margin-bottom:0}
.gap-1\.5{gap:.375rem}.w-4{width:1rem}.h-4{height:1rem}.w-14{width:3.5rem}.h-14{height:3.5rem}
.w-2\.5{width:.625rem}.h-2\.5{height:.625rem}.rounded-t-lg{border-top-left-radius:.6rem;border-top-right-radius:.6rem}
.min-w-\[480px\]{min-width:480px}.min-w-\[560px\]{min-width:560px}.min-w-\[640px\]{min-width:640px}
.min-w-\[720px\]{min-width:720px}.min-w-\[760px\]{min-width:760px}.min-h-\[380px\]{min-height:380px}
.text-\[9px\]{font-size:9px}.text-\[10px\]{font-size:10px}.text-\[13px\]{font-size:13px}
.\!px-2\.5{padding-left:.625rem!important;padding-right:.625rem!important}
.\!px-3{padding-left:.75rem!important;padding-right:.75rem!important}
.\!px-6{padding-left:1.5rem!important;padding-right:1.5rem!important}
.\!py-1{padding-top:.25rem!important;padding-bottom:.25rem!important}
.\!py-1\.5{padding-top:.375rem!important;padding-bottom:.375rem!important}
.\!py-2{padding-top:.5rem!important;padding-bottom:.5rem!important}
.\!py-2\.5{padding-top:.625rem!important;padding-bottom:.625rem!important}
.\!py-3{padding-top:.75rem!important;padding-bottom:.75rem!important}
.\!mb-0{margin-bottom:0!important}.\!w-auto{width:auto!important}
.\!bg-amber-100{background:#fef3c7!important}.\!text-amber-700{color:#b45309!important}
.photo-row{display:flex;gap:.8rem;align-items:flex-start;flex-wrap:wrap}
.row-check{width:1.1rem;height:1.1rem;accent-color:#0284c7}
@media(min-width:640px){.sm\:col-span-2{grid-column:span 2}.sm\:p-8{padding:2rem}}
@media(min-width:1024px){.lg\:col-span-3{grid-column:span 3}.lg\:grid-cols-\[1fr\,340px\]{grid-template-columns:1fr 340px}}
@media(min-width:1280px){.xl\:grid-cols-3{grid-template-columns:repeat(3,1fr)}}
/* generic form safety: no unstyled field anywhere in admin */
.adm-main input[type=text],.adm-main input[type=email],.adm-main input[type=password],
.adm-main input[type=url],.adm-main input[type=number],.adm-main input[type=tel],
.adm-main input[type=search],.adm-main input[type=date],.adm-main input[type=datetime-local],
.adm-main input[type=file],.adm-main select,.adm-main textarea{
 box-sizing:border-box;border:1px solid var(--adm-line);border-radius:.75rem;
 background:var(--adm-card);color:var(--adm-ink);padding:.55rem .8rem;font-size:.92rem;
 min-height:40px;font-family:inherit;max-width:100%}
.adm-main textarea{line-height:1.55}
.adm-main input:focus,.adm-main select:focus,.adm-main textarea:focus{
 outline:none;border-color:#38bdf8;box-shadow:0 0 0 3px rgba(56,189,248,.25)}
.adm-main label{color:var(--adm-ink)}
.adm-main h1,.adm-main h2,.adm-main h3,.adm-main h4{color:var(--adm-ink)}
/* ===== Dark mode: fully self-contained, no utility dependence ===== */
html.dark{color-scheme:dark;--adm-bg:#020617;--adm-card:#0f172a;--adm-ink:#f1f5f9;--adm-mut:#a8b6c8;--adm-line:#1e293b;--adm-soft:#0b1e33}
html.dark body{background:#020617!important;color:#f1f5f9!important}
html.dark .card,html.dark #sidebar,html.dark .adm-topbar,html.dark .dropdown-menu{
 background:#0f172a!important;color:#f1f5f9!important;border-color:#1e293b!important}
html.dark .bg-white,html.dark .bg-slate-50,html.dark .bg-slate-100,html.dark .bg-slate-200{background:#0f172a!important}
html.dark .bg-amber-50{background:#451a03!important}html.dark .bg-emerald-50{background:#022c22!important}
html.dark .bg-sky-100{background:#082f49!important}
html.dark .input,html.dark .adm-input,html.dark .adm-main input,html.dark .adm-main select,html.dark .adm-main textarea{
 background:#0b1220!important;color:#f1f5f9!important;border-color:#1e293b!important}
html.dark .th,html.dark .adm-table th{background:#0b1e33!important;color:#a8b6c8!important}
html.dark .td,html.dark .adm-table td{color:#f1f5f9!important}
html.dark tbody tr{border-top-color:#1e293b}html.dark tbody tr:hover{background:#0b1e33}
html.dark .text-slate-400,html.dark .text-slate-500,html.dark .text-slate-600{color:#94a3b8!important}
html.dark .text-slate-700,html.dark .text-slate-800,html.dark .text-slate-900{color:#f1f5f9!important}
html.dark .dark\:text-slate-100,html.dark .dark\:text-slate-200,html.dark .dark\:text-slate-300{color:#e2e8f0}
html.dark .dark\:text-slate-400{color:#94a3b8}html.dark .dark\:text-white{color:#fff}
html.dark .dark\:text-sky-300,html.dark .dark\:text-sky-400{color:#38bdf8}
html.dark .dark\:text-amber-300{color:#fcd34d}
html.dark .dark\:bg-slate-700{background:#334155}html.dark .dark\:bg-slate-900\/60{background:rgba(15,23,42,.6)}
html.dark .dark\:bg-slate-950{background:#020617}html.dark .dark\:bg-sky-900{background:#0c4a6e}
html.dark .dark\:bg-amber-950{background:#451a03}
html.dark .dark\:border-slate-700,html.dark .dark\:border-slate-800,
html.dark .dark\:border-slate-800\/60{border-color:#1e293b}
html.dark .dark\:border-amber-800{border-color:#92400e}
html.dark .border-slate-100,html.dark .border-slate-200,html.dark .border-slate-300{border-color:#1e293b!important}
html.dark .btn-ghost{background:#0b1e33;color:#f1f5f9;border-color:#1e293b}
html.dark .navlink{color:#a8b6c8}html.dark .navlink:hover{background:#0b1e33;color:#f1f5f9}
html.dark select option{color:#f1f5f9;background:#0f172a}
html.dark input::placeholder,html.dark textarea::placeholder{color:#94a3b8;opacity:1}

/* ===== Instant dark repaint + one-click sidebar (live fix) ===== */
html{color-scheme:light}
html.dark,body.dark{color-scheme:dark;--adm-bg:#020617;--adm-card:#0f172a;--adm-ink:#f1f5f9;--adm-mut:#a8b6c8;--adm-line:#1e293b;--adm-soft:#0b1e33}
body,.card,#sidebar,.adm-topbar,.dropdown-menu,.input,.adm-input,.btn-ghost,.navlink,.th,.td{
 transition:background-color .25s ease,color .25s ease,border-color .25s ease}
#sidebar{transition:transform .3s ease,background-color .25s ease,color .25s ease}
body.dark{background:#020617!important;color:#f1f5f9!important}
body.dark .card,body.dark #sidebar,body.dark .adm-topbar,body.dark .dropdown-menu{
 background:#0f172a!important;color:#f1f5f9!important;border-color:#1e293b!important}
body.dark .bg-white,body.dark .bg-slate-50,body.dark .bg-slate-100,body.dark .bg-slate-200{background:#0f172a!important}
body.dark .input,body.dark .adm-input,body.dark .adm-main input,body.dark .adm-main select,body.dark .adm-main textarea{
 background:#0b1220!important;color:#f1f5f9!important;border-color:#1e293b!important}
body.dark .text-slate-700,body.dark .text-slate-800,body.dark .text-slate-900{color:#f1f5f9!important}
body.dark .text-slate-400,body.dark .text-slate-500,body.dark .text-slate-600{color:#94a3b8!important}
body.dark .border-slate-100,body.dark .border-slate-200,body.dark .border-slate-300{border-color:#1e293b!important}
body.dark .btn-ghost{background:#0b1e33;color:#f1f5f9;border-color:#1e293b}
body.dark .navlink{color:#a8b6c8}body.dark .navlink:hover{background:#0b1e33;color:#f1f5f9}
body.dark .adm-group{color:#a8b6c8}
/* one-click touch: no hover-delay double-tap, big targets */
button,a,.navlink,.adm-group-btn{touch-action:manipulation;-webkit-tap-highlight-color:transparent}
#sidebarToggle{min-width:44px;min-height:44px}
/* stacking: sidebar above topbar, overlay below sidebar but above content;
   overlay only intercepts clicks while open */
#sidebar{z-index:70}
#sidebarOverlay{z-index:65;pointer-events:none}
#sidebarOverlay.show{pointer-events:auto}
body.adm-sidebar-open #sidebar{transform:none;box-shadow:0 0 60px rgba(2,6,23,.35)}
body.adm-sidebar-open #sidebarOverlay{display:block;pointer-events:auto}
@media(min-width:1024px){body.adm-sidebar-open #sidebarOverlay{display:none}}
/* collapsible groups */
.adm-group-btn{display:flex;align-items:center;justify-content:space-between;width:100%;
 background:none;border:none;cursor:pointer;font-family:inherit;text-align:left;min-height:40px}
.adm-group-chev{transition:transform .25s ease;font-size:.8rem}
.adm-group-btn.collapsed .adm-group-chev{transform:rotate(-90deg)}
.adm-group-items{display:block}
.adm-group-items.collapsed{display:none}
@media(prefers-reduced-motion:reduce){body,.card,#sidebar,.adm-topbar{transition:none}}

/* ===== Mobile chrome hardening (Joy phone: sidebar/dark press did nothing) =====
   Big 48px tap targets, highest stacking in the topbar, taps land on the
   button itself (icon never intercepts), nothing can cover them. */
.adm-chrome-btn,#sidebarToggle,#sidebarToggleDesktop,#themeToggle{
 min-width:48px!important;min-height:48px!important;width:48px;height:48px;
 padding:0!important;display:inline-flex;align-items:center;justify-content:center;
 position:relative;z-index:90;pointer-events:auto;flex:none;
 touch-action:manipulation;-webkit-tap-highlight-color:transparent;cursor:pointer}
#sidebarToggle svg,#themeToggle svg{width:24px;height:24px;pointer-events:none;flex:none}
.adm-topbar{flex-wrap:nowrap}
.adm-topbar>*{flex:none}
.adm-sidebar-close{display:none}
@media(max-width:1023px){
 /* off-canvas: closed fully off-screen, open fully on-screen — !important
    so no stale/compiled rule can keep it translated away */
 #sidebar{left:0!important;width:min(300px,86vw)!important;z-index:95!important;
  transform:translateX(-105%)!important;visibility:hidden;
  transition:transform .3s ease,visibility 0s linear .3s}
 body.adm-sidebar-open #sidebar,#sidebar.open{
  transform:none!important;visibility:visible;
  transition:transform .3s ease,visibility 0s;
  box-shadow:0 0 60px rgba(2,6,23,.4)}
 #sidebarOverlay{z-index:94!important}
 .adm-topbar{z-index:60!important;padding:.4rem .6rem;gap:.45rem}
 .adm-sidebar-close{display:flex;position:absolute;top:8px;right:8px;
  width:48px;height:48px;min-width:48px;min-height:48px;z-index:96;
  align-items:center;justify-content:center;border:none;border-radius:.8rem;
  background:var(--adm-soft);color:var(--adm-ink);font-size:1.15rem;cursor:pointer;
  touch-action:manipulation;-webkit-tap-highlight-color:transparent}
}
@media(max-width:767px){
 /* keep the topbar uncrowded at phone width: breadcrumb + search hidden
    by media query directly, not utility classes */
 .adm-topbar nav,.adm-topbar form{display:none!important}
}
@media(min-width:1024px){
 #sidebar{visibility:visible}
 body.adm-collapsed #sidebar{transform:translateX(-105%)!important;visibility:hidden}
}

/* ===== Theme final word: light AND dark forced !important on EVERY surface =====
   Compiled Tailwind dark: utilities / stale bundles can never keep the
   dashboard dark in light mode (or light in dark mode) again. */
html:not(.dark){color-scheme:light;--adm-bg:#f1f5f9;--adm-card:#ffffff;--adm-ink:#0f172a;--adm-mut:#52637a;--adm-line:#dbe4ef;--adm-soft:#eef6fd}
html:not(.dark) body{background:#f1f5f9!important;color:#0f172a!important}
html:not(.dark) .adm-main,html:not(.dark) .adm-main-wrap{background:#f1f5f9!important;color:#0f172a!important}
html:not(.dark) .card,html:not(.dark) .adm-card,html:not(.dark) #sidebar,html:not(.dark) .adm-topbar,
html:not(.dark) .dropdown-menu,html:not(.dark) .settings-panel,html:not(.dark) .adm-mode{
 background:#ffffff!important;color:#0f172a!important;border-color:#dbe4ef!important}
html:not(.dark) .bg-white,html:not(.dark) .bg-slate-50,html:not(.dark) .bg-slate-100,
html:not(.dark) .bg-slate-200,html:not(.dark) .dark\:bg-slate-700,html:not(.dark) .dark\:bg-slate-800,
html:not(.dark) .dark\:bg-slate-900,html:not(.dark) .dark\:bg-slate-900\/60,
html:not(.dark) .dark\:bg-slate-950,html:not(.dark) .dark\:bg-sky-900{background:#ffffff!important}
html:not(.dark) .dark\:bg-amber-950{background:#fffbeb!important}
html:not(.dark) .input,html:not(.dark) .adm-input,html:not(.dark) .adm-main input,
html:not(.dark) .adm-main select,html:not(.dark) .adm-main textarea{
 background:#ffffff!important;color:#0f172a!important;border-color:#dbe4ef!important}
html:not(.dark) .th,html:not(.dark) .adm-table th,html:not(.dark) table th{
 background:#eef6fd!important;color:#52637a!important;border-color:#dbe4ef!important}
html:not(.dark) .td,html:not(.dark) .adm-table td,html:not(.dark) table td{
 color:#0f172a!important;border-color:#dbe4ef!important}
html:not(.dark) tbody tr{border-top-color:#dbe4ef!important}
html:not(.dark) tbody tr:hover{background:#eef6fd!important}
html:not(.dark) .text-slate-700,html:not(.dark) .text-slate-800,html:not(.dark) .text-slate-900,
html:not(.dark) .dark\:text-slate-100,html:not(.dark) .dark\:text-slate-200,
html:not(.dark) .dark\:text-slate-300,html:not(.dark) .dark\:text-white{color:#0f172a!important}
html:not(.dark) .text-slate-400,html:not(.dark) .text-slate-500,html:not(.dark) .text-slate-600,
html:not(.dark) .dark\:text-slate-400{color:#52637a!important}
html:not(.dark) .dark\:text-sky-300,html:not(.dark) .dark\:text-sky-400{color:#0369a1!important}
html:not(.dark) .dark\:text-amber-300{color:#b45309!important}
html:not(.dark) .border-slate-100,html:not(.dark) .border-slate-200,html:not(.dark) .border-slate-300,
html:not(.dark) .dark\:border-slate-700,html:not(.dark) .dark\:border-slate-800,
html:not(.dark) .dark\:border-slate-800\/60{border-color:#dbe4ef!important}
html:not(.dark) .btn-ghost{background:#eef6fd!important;color:#0f172a!important;border-color:#dbe4ef!important}
html:not(.dark) .navlink{color:#52637a!important}
html:not(.dark) .navlink:hover{background:#eef6fd!important;color:#0f172a!important}
html:not(.dark) .navlink.active{background:linear-gradient(135deg,#0284c7,#2563eb)!important;color:#fff!important}
html:not(.dark) .adm-group,html:not(.dark) .adm-hint,html:not(.dark) .adm-empty{color:#52637a!important}
html:not(.dark) .adm-head h1,html:not(.dark) .adm-section-title,html:not(.dark) .label,
html:not(.dark) .adm-label{color:#0f172a!important}
html:not(.dark) select option{color:#0f172a!important;background:#fff!important}
html:not(.dark) input::placeholder,html:not(.dark) textarea::placeholder{color:#64748b!important;opacity:1}
html.dark .adm-main,html.dark .adm-main-wrap{background:#020617!important;color:#f1f5f9!important}
html.dark .adm-card,html.dark .settings-panel,html.dark .adm-mode{
 background:#0f172a!important;color:#f1f5f9!important;border-color:#1e293b!important}
html.dark table th{background:#0b1e33!important;color:#a8b6c8!important;border-color:#1e293b!important}
html.dark table td{color:#f1f5f9!important;border-color:#1e293b!important}

/* ===== NO-JS chrome (final word): server-link sidebar + theme, details menu =====
   Works with JavaScript completely disabled. One press = guaranteed. */
#sidebarToggle,#sidebarClose{cursor:pointer;touch-action:manipulation;-webkit-tap-highlight-color:transparent}
#themeToggle{text-decoration:none;cursor:pointer;touch-action:manipulation;-webkit-tap-highlight-color:transparent}
.adm-profile-details summary::-webkit-details-marker{display:none}
.adm-profile-details .dropdown-menu{display:none}
.adm-profile-details[open] .dropdown-menu{display:block!important}
@media(max-width:1023px){
 #sidebar{transform:translateX(-105%)!important;visibility:hidden!important;
  transition:transform .3s ease,visibility 0s linear .3s!important;z-index:95!important}
 body.sidebar-open #sidebar,body.adm-sidebar-open #sidebar{transform:none!important;visibility:visible!important;
  transition:transform .3s ease,visibility 0s!important;box-shadow:0 0 60px rgba(2,6,23,.4)}
 #sidebarOverlay{display:none!important}
 body.sidebar-open #sidebarOverlay,body.adm-sidebar-open #sidebarOverlay{display:block!important;position:fixed;inset:0;
  background:rgba(2,6,23,.55);z-index:94!important;cursor:pointer}
 .adm-main-wrap{padding-left:0!important}
}
@media(min-width:1024px){
 #sidebar{transform:none!important;visibility:visible!important;transition:transform .3s ease!important}
 .adm-main-wrap{padding-left:264px!important;transition:padding-left .3s ease}
 body.sidebar-closed #sidebar{transform:translateX(-105%)!important;visibility:hidden!important}
 body.sidebar-closed .adm-main-wrap{padding-left:0!important}
 #sidebarOverlay{display:none!important}
 .adm-sidebar-close{display:none!important}
}
.settings-panel{display:block}

/* ===== TAP-FIRST-TIME final word (Joy phone: first 2-3 taps did nothing) =====
   Nothing may cover the topbar: it sits above sidebar AND overlay.
   Overlay only receives taps while the mobile sidebar is open.
   Theme/hamburger are big 52px targets with visible text labels. */
.adm-main-wrap{position:relative;z-index:1}
.adm-topbar{position:sticky!important;top:0;z-index:9999!important;pointer-events:auto!important}
#sidebar{z-index:9000!important}
#sidebarOverlay{pointer-events:none!important;z-index:8999!important}
@media(max-width:1023px){
 body.sidebar-open #sidebarOverlay,body.adm-sidebar-open #sidebarOverlay{pointer-events:auto!important;z-index:8999!important}
 #sidebar{pointer-events:none!important}
 body.sidebar-open #sidebar,body.adm-sidebar-open #sidebar{pointer-events:auto!important}
}
@media(min-width:1024px){#sidebarOverlay{pointer-events:none!important}}
#sidebarToggle,#sidebarToggleDesktop,#themeToggle{
 min-width:52px!important;min-height:52px!important;width:auto!important;height:52px!important;
 padding:0 .9rem!important;display:inline-flex!important;align-items:center!important;
 justify-content:center!important;gap:.45rem;position:relative;z-index:10000!important;
 pointer-events:auto!important;cursor:pointer!important;flex:none;
 touch-action:manipulation!important;-webkit-tap-highlight-color:transparent!important;
 user-select:none;-webkit-user-select:none}
#sidebarToggle svg,#sidebarToggleDesktop svg,#themeToggle svg,#sidebarToggle span,#sidebarToggleDesktop span,#themeToggle span{pointer-events:none!important}
.adm-profile-details summary{min-height:52px;touch-action:manipulation;-webkit-tap-highlight-color:transparent}
/* Menu link per breakpoint: mobile link carries mobile target state,
   desktop link carries desktop target state. ID rules beat tap-target rule. */
@media(max-width:1023px){#sidebarToggleDesktop{display:none!important}}
@media(min-width:1024px){#sidebarToggle{display:none!important}#sidebarToggleDesktop{display:inline-flex!important}}

/* FINAL sidebar: instant inline JS body.adm-sidebar-open, no reload.
   Mobile: closed default, open slides in. Desktop: open default, class collapses. */
.adm-topbar{position:sticky!important;top:0!important;z-index:9999!important}
#sidebarToggle{display:inline-flex!important}
@media(max-width:1023px){
 #sidebar{transform:translateX(-105%)!important;visibility:hidden!important;pointer-events:none!important;z-index:9000!important;transition:transform .3s ease,visibility .3s ease!important}
 body.adm-sidebar-open #sidebar{transform:translateX(0)!important;visibility:visible!important;pointer-events:auto!important}
 #sidebarOverlay{display:none!important;pointer-events:none!important;position:fixed!important;inset:0!important;background:rgba(2,6,23,.55)!important;z-index:8999!important}
 body.adm-sidebar-open #sidebarOverlay{display:block!important;pointer-events:auto!important}
 .adm-main-wrap{padding-left:0!important}
}
@media(min-width:1024px){
 #sidebar{transform:translateX(0)!important;visibility:visible!important;pointer-events:auto!important;z-index:9000!important;transition:transform .3s ease,visibility .3s ease!important}
 body.adm-sidebar-open #sidebar{transform:translateX(-105%)!important;visibility:hidden!important;pointer-events:none!important}
 #sidebarOverlay{display:none!important;pointer-events:none!important}
 .adm-main-wrap{padding-left:264px!important;transition:padding-left .3s ease!important}
 body.adm-sidebar-open .adm-main-wrap{padding-left:0!important}
}


/* Full audit: all-screen responsive + readability */
html,body{max-width:100%;overflow-x:hidden}
img,video,iframe,table{max-width:100%}
table{display:block;overflow-x:auto;-webkit-overflow-scrolling:touch}
input,select,textarea,button{max-width:100%;box-sizing:border-box}
*{min-width:0}
@media(max-width:640px){h1{font-size:1.65rem!important;line-height:1.2}h2{font-size:1.35rem!important}}
</style>
