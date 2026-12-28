const root=document.documentElement;
function applyTheme(t){root.classList.toggle('dark',t==='dark');localStorage.setItem('theme',t);}
document.addEventListener('DOMContentLoaded',()=>{
 const toggle=document.getElementById('themeToggle');
 toggle?.addEventListener('click',async()=>{
  const next=root.classList.contains('dark')?'light':'dark';applyTheme(next);
  const token=document.querySelector('meta[name=csrf-token]')?.content;
  if(token) fetch('/admin/theme',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':token},body:JSON.stringify({theme:next})}).catch(()=>{});
 });
 const sidebar=document.getElementById('sidebar'),overlay=document.getElementById('sidebarOverlay');
 const openSidebar=o=>{sidebar?.classList.toggle('-translate-x-full',!o);overlay?.classList.toggle('hidden',!o);};
 document.getElementById('sidebarToggle')?.addEventListener('click',()=>{
  if(window.innerWidth<1024) openSidebar(sidebar.classList.contains('-translate-x-full'));
  else {sidebar.classList.toggle('lg:w-20');sidebar.classList.toggle('lg:w-64');
   document.querySelectorAll('.nav-label').forEach(e=>e.classList.toggle('lg:hidden'));}
 });
 overlay?.addEventListener('click',()=>openSidebar(false));
 document.querySelectorAll('[data-dropdown]').forEach(btn=>{
  btn.addEventListener('click',e=>{e.stopPropagation();
   const menu=document.getElementById(btn.dataset.dropdown);
   document.querySelectorAll('.dropdown-menu').forEach(m=>{if(m!==menu)m.classList.add('hidden')});
   menu?.classList.toggle('hidden');});
 });
 document.addEventListener('click',()=>document.querySelectorAll('.dropdown-menu').forEach(m=>m.classList.add('hidden')));
 document.querySelectorAll('[data-submenu]').forEach(btn=>btn.addEventListener('click',()=>{
  document.getElementById(btn.dataset.submenu)?.classList.toggle('hidden');}));
 document.querySelectorAll('form[data-confirm]').forEach(f=>f.addEventListener('submit',e=>{
  if(!confirm(f.dataset.confirm))e.preventDefault();}));
 const checkAll=document.getElementById('checkAll');
 checkAll?.addEventListener('change',()=>document.querySelectorAll('.row-check').forEach(c=>c.checked=checkAll.checked));
 setTimeout(()=>document.querySelectorAll('.toast').forEach(t=>t.remove()),5000);
});
