@props(['name','value'=>'','rows'=>8,'placeholder'=>'','required'=>false,'id'=>null])
@php $eid = $id ?: 'rte-'.$name.'-'.uniqid(); $minH = max(90, (int)$rows * 22); @endphp
<div class="rte" data-rte>
  <div class="rte-bar" role="toolbar" aria-label="Text formatting">
    <select class="rte-format" title="Paragraph style" aria-label="Paragraph style">
      <option value="p">Paragraph</option><option value="h2">Heading 2</option>
      <option value="h3">Heading 3</option><option value="h4">Heading 4</option>
      <option value="blockquote">Quote</option><option value="pre">Code block</option>
    </select>
    <button type="button" data-cmd="bold" title="Bold"><b>B</b></button>
    <button type="button" data-cmd="italic" title="Italic"><i>I</i></button>
    <button type="button" data-cmd="underline" title="Underline"><u>U</u></button>
    <button type="button" data-cmd="strikeThrough" title="Strikethrough"><s>S</s></button>
    <button type="button" data-cmd="insertUnorderedList" title="Bullet list">•≡</button>
    <button type="button" data-cmd="insertOrderedList" title="Numbered list">1≡</button>
    <button type="button" data-act="link" title="Insert link">🔗</button>
    <button type="button" data-act="unlink" title="Remove link">⛓✕</button>
    <button type="button" data-act="image" title="Insert image by URL">🖼</button>
    <button type="button" data-block="blockquote" title="Quote">❝</button>
    <button type="button" data-act="code" title="Inline code">&lt;/&gt;</button>
    <button type="button" data-cmd="justifyLeft" title="Align left">⬅</button>
    <button type="button" data-cmd="justifyCenter" title="Align center">↔</button>
    <button type="button" data-cmd="justifyRight" title="Align right">➡</button>
    <button type="button" data-cmd="justifyFull" title="Justify">☰</button>
    <label class="rte-color" title="Text colour">A<input type="color" data-act-color="foreColor" value="#0284c7"></label>
    <label class="rte-color" title="Highlight colour">▦<input type="color" data-act-color="hiliteColor" value="#fef08a"></label>
    <button type="button" data-cmd="undo" title="Undo">↩</button>
    <button type="button" data-cmd="redo" title="Redo">↪</button>
    <button type="button" data-cmd="removeFormat" title="Clear formatting">✕A</button>
    <button type="button" class="rte-source-btn" data-act="source" title="Source code mode">&lt;HTML&gt;</button>
  </div>
  <div class="rte-edit article-content" contenteditable="true" role="textbox" aria-multiline="true"
       data-placeholder="{{ $placeholder }}" style="min-height:{{ $minH }}px">{!! $value !!}</div>
  <textarea id="{{ $eid }}" name="{{ $name }}" rows="{{ $rows }}" class="rte-source input font-mono text-xs"
            placeholder="Paste full HTML here in Source Code mode" @if($required) data-rte-required @endif hidden>{{ $value }}</textarea>
</div>
@once
<style>
.rte{border:1px solid var(--adm-line,#cbd5e1);border-radius:.9rem;overflow:hidden;background:var(--adm-card,#fff)}
.rte-bar{display:flex;flex-wrap:wrap;gap:.3rem;align-items:center;padding:.45rem;background:var(--adm-soft,#f1f5f9);border-bottom:1px solid var(--adm-line,#cbd5e1);position:sticky;top:0;z-index:5}
.rte-bar button,.rte-bar select,.rte-color{min-height:38px;min-width:38px;padding:.35rem .55rem;border:1px solid var(--adm-line,#cbd5e1);border-radius:.55rem;background:var(--adm-card,#fff);color:var(--adm-ink,#0f172a);font-size:.85rem;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;touch-action:manipulation}
.rte-bar button:active,.rte-bar button.rte-on{background:#0284c7;color:#fff}
.rte-format{max-width:128px}
.rte-color{position:relative;font-weight:800}
.rte-color input{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%}
.rte-source-btn{margin-left:auto;font-weight:700}
.rte-edit{padding:.9rem 1rem;outline:none;overflow-y:auto;max-height:70vh;color:var(--adm-ink,#0f172a);line-height:1.65;word-break:break-word}
.rte-edit:empty::before{content:attr(data-placeholder);color:#94a3b8;pointer-events:none}
.rte-edit img{max-width:100%;height:auto;border-radius:.6rem}
.rte-edit blockquote{border-left:4px solid #0284c7;padding-left:1rem;margin-left:0;color:inherit}
.rte-edit pre{background:#0f172a;color:#e2e8f0;padding:.8rem;border-radius:.6rem;overflow-x:auto;white-space:pre-wrap}
.rte-edit code{background:rgba(2,132,199,.14);padding:.1rem .3rem;border-radius:.3rem}
.rte-source{width:100%;border:0;border-radius:0;min-height:180px}
@media(max-width:640px){.rte-bar{gap:.25rem;padding:.35rem}.rte-bar button,.rte-color{min-width:36px;min-height:40px;padding:.3rem .45rem}.rte-format{max-width:104px;min-height:40px}.rte-edit{padding:.75rem;max-height:60vh}}
</style>
<script>
(function(){
 if(window.__rteBound)return; window.__rteBound=true;
 function sync(w){var e=w.querySelector('.rte-edit'),s=w.querySelector('.rte-source');
  if(!s.hidden){e.innerHTML=s.value;}else{s.value=e.innerHTML.trim()==='<br>'?'':e.innerHTML;}}
 document.addEventListener('DOMContentLoaded',function(){
  document.querySelectorAll('[data-rte]').forEach(function(w){
   var e=w.querySelector('.rte-edit'),s=w.querySelector('.rte-source');
   // plain text (no tags) -> paragraphs so old content displays nicely
   if(e.textContent.trim()&&!/<[a-z][\s\S]*>/i.test(e.innerHTML)){
     e.innerHTML=e.textContent.trim().split(/\n{2,}/).map(function(p){return '<p>'+p.replace(/\n/g,'<br>')+'</p>';}).join('');}
   e.addEventListener('input',function(){s.value=e.innerHTML;});
   s.addEventListener('input',function(){e.innerHTML=s.value;});
   var form=w.closest('form');
   if(form)form.addEventListener('submit',function(){sync(w);
     if(s.hasAttribute('data-rte-required')&&!e.textContent.trim()&&s.hidden){/* server validates */}});
   w.querySelector('.rte-format').addEventListener('change',function(ev){
     document.execCommand('formatBlock',false,ev.target.value);e.focus();s.value=e.innerHTML;});
   w.querySelectorAll('[data-cmd]').forEach(function(b){
     b.addEventListener('mousedown',function(ev){ev.preventDefault();});
     b.addEventListener('click',function(){document.execCommand(b.dataset.cmd,false,null);e.focus();s.value=e.innerHTML;});});
   w.querySelectorAll('[data-block]').forEach(function(b){
     b.addEventListener('mousedown',function(ev){ev.preventDefault();});
     b.addEventListener('click',function(){document.execCommand('formatBlock',false,b.dataset.block);e.focus();s.value=e.innerHTML;});});
   w.querySelectorAll('[data-act-color]').forEach(function(inp){
     inp.addEventListener('input',function(){document.execCommand('styleWithCSS',false,true);
       document.execCommand(inp.dataset.actColor,false,inp.value);s.value=e.innerHTML;});});
   w.querySelectorAll('[data-act]').forEach(function(b){
     b.addEventListener('mousedown',function(ev){if(b.dataset.act!=='source')ev.preventDefault();});
     b.addEventListener('click',function(){
      var act=b.dataset.act;
      if(act==='source'){var toSource=s.hidden;
        if(toSource){s.value=e.innerHTML;e.hidden=true;s.hidden=false;b.classList.add('rte-on');b.textContent='Visual';}
        else{e.innerHTML=s.value;s.hidden=true;e.hidden=false;b.classList.remove('rte-on');b.textContent='<HTML>';}
        return;}
      if(act==='link'){var u=prompt('Link URL');if(u)document.execCommand('createLink',false,u);}
      else if(act==='unlink'){document.execCommand('unlink',false,null);}
      else if(act==='image'){var i=prompt('Image URL');if(i)document.execCommand('insertImage',false,i);}
      else if(act==='code'){var sel=window.getSelection().toString();
        document.execCommand('insertHTML',false,'<code>'+(sel?sel.replace(/</g,'&lt;'):'code')+'</code>');}
      e.focus();s.value=e.innerHTML;});});
  });
 });
})();
</script>
@endonce
