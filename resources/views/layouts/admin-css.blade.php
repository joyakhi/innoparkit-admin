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
</style>
