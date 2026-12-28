@extends('layouts.app')
@section('title','Comments')
@section('content')
<div class="adm-head"><div><h1>Comments</h1><p>Moderate blog comments. Pending comments are hidden until approved.</p></div></div>

<div class="adm-tabs">
 <a href="{{ route('admin.comments.index') }}" class="btn {{ !$status?'btn-primary':'btn-ghost' }}">All</a>
 <a href="{{ route('admin.comments.index',['status'=>'pending']) }}" class="btn {{ $status==='pending'?'btn-primary':'btn-ghost' }}">Pending ({{ $pendingCount }})</a>
 <a href="{{ route('admin.comments.index',['status'=>'approved']) }}" class="btn {{ $status==='approved'?'btn-primary':'btn-ghost' }}">Approved ({{ $approvedCount }})</a>
</div>

<form method="POST" action="{{ route('admin.comments.settings') }}" class="card p-5" style="margin-bottom:1.2rem">
 @csrf @method('PUT')
 <div style="display:flex;flex-wrap:wrap;gap:1.4rem;align-items:center">
  <label class="adm-check"><span class="adm-switch"><input type="checkbox" name="comments_enabled" value="1" @checked(\App\Models\Setting::get('comments_enabled','1')==='1')><i></i></span> Comments enabled</label>
  <label class="adm-check"><span class="adm-switch"><input type="checkbox" name="comments_auto_approve" value="1" @checked(\App\Models\Setting::get('comments_auto_approve','0')==='1')><i></i></span> Auto-approve new comments</label>
  <label class="adm-check"><span class="adm-switch"><input type="checkbox" name="reactions_enabled" value="1" @checked(\App\Models\Setting::get('reactions_enabled','1')==='1')><i></i></span> Reactions enabled</label>
  <button class="btn btn-primary btn-sm">Save Settings</button>
 </div>
</form>

<div class="adm-form">
@forelse($comments as $comment)
 <div class="card p-5">
  <div style="display:flex;flex-wrap:wrap;gap:.6rem;align-items:center">
   <span style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#0284c7,#6366f1);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;flex:none">{{ strtoupper(substr($comment->name,0,1)) }}</span>
   <div style="min-width:0">
    <strong>{{ $comment->name }}</strong>
    @if($comment->email)<span style="color:var(--adm-mut);font-size:.85rem"> · {{ $comment->email }}</span>@endif
    <div style="font-size:.82rem;color:var(--adm-mut)">
     {{ $comment->created_at->diffForHumans() }}
     @if($comment->parent) · reply to {{ $comment->parent->name }}@endif
     @if($comment->post) · on <a href="{{ route('blog.show',$comment->post->slug) }}" target="_blank" rel="noopener" style="color:#0369a1;font-weight:600">{{ \Illuminate\Support\Str::limit($comment->post->title,60) }}</a>@endif
    </div>
   </div>
   <span class="badge {{ $comment->status==='approved'?'badge-green':'badge-amber' }}" style="margin-left:auto">{{ ucfirst($comment->status) }}</span>
  </div>
  <p style="margin:.8rem 0 0;line-height:1.65">{{ $comment->body }}</p>
  <div class="adm-actions" style="margin-top:1rem">
   @can('comments.edit')
    @if($comment->status!=='approved')
    <form method="POST" action="{{ route('admin.comments.approve',$comment) }}">@csrf<button class="btn btn-primary btn-sm">✓ Approve</button></form>
    @else
    <form method="POST" action="{{ route('admin.comments.unapprove',$comment) }}">@csrf<button class="btn btn-ghost btn-sm">Move to Pending</button></form>
    @endif
   @endcan
   @can('comments.delete')
   <form method="POST" action="{{ route('admin.comments.destroy',$comment) }}" data-confirm="Delete this comment and its replies?">
    @csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete</button></form>
   @endcan
  </div>
 </div>
@empty
 <div class="card adm-empty">No comments{{ $status ? ' ('.$status.')' : '' }} yet.</div>
@endforelse
</div>
<div style="margin-top:1.2rem">{{ $comments->links() }}</div>
@endsection
