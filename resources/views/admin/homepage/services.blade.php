@extends('layouts.app')
@section('title','Services')
@section('content')
<div class="adm-head"><div><h1>Services</h1><p>Homepage + Services cards, each with its own detail page. Order = display order.</p></div>
@can('homepage.create')<a href="{{ route('admin.services.create') }}" class="btn btn-primary">+ Add Service</a>@endcan</div>
<div class="card overflow-x-auto"><table style="min-width:680px">
 <thead><tr><th class="th">Service</th><th class="th">Description</th><th class="th">Order</th><th class="th">Status</th><th class="th">Actions</th></tr></thead>
 <tbody>
 @forelse($services as $svc)
  <tr>
   <td class="td"><span style="display:flex;align-items:center;gap:.7rem">
    <span style="width:40px;height:40px;border-radius:.8rem;background:var(--adm-soft);color:#0284c7;display:flex;align-items:center;justify-content:center;flex:none">
     <svg style="width:20px;height:20px" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $svc->iconPath() }}"/></svg></span>
    <span><strong>{{ $svc->title }}</strong><br><small style="color:var(--adm-mut)">/services/{{ $svc->slug }}</small></span></span></td>
   <td class="td" style="color:var(--adm-mut)">{{ \Illuminate\Support\Str::limit($svc->description,90) }}</td>
   <td class="td">{{ $svc->sort_order }}</td>
   <td class="td"><span class="badge {{ $svc->is_active?'badge-green':'badge-amber' }}">{{ $svc->is_active?'Active':'Hidden' }}</span></td>
   <td class="td"><span class="adm-actions">
    @if($svc->slug)<a href="{{ $svc->detailUrl() }}" target="_blank" class="btn btn-ghost btn-sm">View</a>@endif
    @can('homepage.edit')<a href="{{ route('admin.services.edit',$svc) }}" class="btn btn-ghost btn-sm">Edit</a>@endcan
    @can('homepage.delete')<form method="POST" action="{{ route('admin.services.destroy',$svc) }}" data-confirm="Delete this service?">
     @csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete</button></form>@endcan
   </span></td>
  </tr>
 @empty<tr><td class="td adm-empty" colspan="5">No services yet.</td></tr>@endforelse
 </tbody></table></div>
@endsection
