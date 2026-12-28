{{-- Poll widget: $pollWhere = 'blog'|'homepage' --}}
@php $poll = \App\Models\Poll::current($pollWhere ?? 'blog'); @endphp
@if($poll)
<div class="ip-pcard" id="ipPoll{{ $poll->id }}">
 <h3>📊 {{ $poll->question }}</h3>
 <div class="ip-poll-opts">
  @foreach($poll->options as $o)
  <button type="button" data-poll-opt="{{ $o->id }}"
   style="display:block;width:100%;text-align:left;margin:.45rem 0;padding:.6rem .9rem;border:1px solid #cbd5e1;border-radius:.7rem;background:#fff;cursor:pointer;font-weight:600;color:#0f172a">{{ $o->label }}</button>
  @endforeach
 </div>
 <div class="ip-poll-results" style="display:none"></div>
</div>
<script>
(function(){var box=document.getElementById('ipPoll{{ $poll->id }}');if(!box)return;
box.querySelectorAll('[data-poll-opt]').forEach(function(b){b.onclick=function(){
 var fd=new FormData();fd.append('option_id',b.dataset.pollOpt);
 fetch('{{ route('poll.vote',$poll) }}',{method:'POST',
  headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},body:fd})
 .then(function(r){return r.json()}).then(function(d){
  var html='';
  d.options.forEach(function(o){
   html+='<div style="margin:.6rem 0"><div style="display:flex;justify-content:space-between;font-size:.9rem"><b>'+o.label+'</b><span>'+o.percent+'% ('+o.votes+')</span></div>'
    +'<div style="height:.55rem;background:#e2e8f0;border-radius:999px;overflow:hidden"><div style="height:100%;width:'+o.percent+'%;background:#2563eb"></div></div></div>';});
  box.querySelector('.ip-poll-opts').style.display='none';
  var res=box.querySelector('.ip-poll-results');res.innerHTML=html;res.style.display='';
 }).catch(function(){});
};});})();
</script>
@endif
