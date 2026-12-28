@extends('layouts.app')
@section('title','FAQ')
@section('content')
<div class="adm-head"><div><h1>FAQ</h1><p>Homepage frequently asked questions.</p></div>
@can('homepage.create')<a href="{{ route('admin.faqs.create') }}" class="btn btn-primary">+ Add FAQ</a>@endcan</div>
<div class="adm-form" style="max-width:860px">
@forelse($faqs as $faq)
 <div class="card p-5" style="display:flex;gap:1rem;align-items:flex-start;flex-wrap:wrap">
  <div style="flex:1;min-width:240px">
   <strong>{{ $faq->question }}</strong>
   <p style="color:var(--adm-mut);font-size:.9rem;margin:.4rem 0 0">{{ \Illuminate\Support\Str::limit(strip_tags($faq->answer),160) }}</p>
   <p style="margin:.6rem 0 0"><span class="badge {{ $faq->is_active?'badge-green':'badge-amber' }}">{{ $faq->is_active?'Active':'Hidden' }}</span>
   <span class="badge">Order {{ $faq->sort_order }}</span></p>
  </div>
  <span class="adm-actions">
   @can('homepage.edit')<a href="{{ route('admin.faqs.edit',$faq) }}" class="btn btn-ghost btn-sm">Edit</a>@endcan
   @can('homepage.delete')<form method="POST" action="{{ route('admin.faqs.destroy',$faq) }}" data-confirm="Delete this FAQ?">
    @csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete</button></form>@endcan
  </span>
 </div>
@empty<div class="card adm-empty">No FAQs yet.</div>@endforelse
</div>
@endsection
