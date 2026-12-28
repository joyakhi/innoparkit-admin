// Admin chrome (sidebar/theme/dropdown) is handled inline in layouts/app.blade.php
// so it works even with a stale bundle. Only generic helpers live here.
document.addEventListener('DOMContentLoaded',()=>{
 document.querySelectorAll('form[data-confirm]').forEach(f=>f.addEventListener('submit',e=>{
  if(!confirm(f.dataset.confirm))e.preventDefault();}));
 const checkAll=document.getElementById('checkAll');
 checkAll?.addEventListener('change',()=>document.querySelectorAll('.row-check').forEach(c=>c.checked=checkAll.checked));
 setTimeout(()=>document.querySelectorAll('.toast').forEach(t=>t.remove()),5000);
});
