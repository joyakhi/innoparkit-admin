@extends('layouts.app')
@section('title','Writer Application')
@section('content')
<div class="adm-head"><div><h1>{{ $application->name }}</h1>
<p>{{ $application->email }} · applied {{ $application->created_at->format('M j, Y H:i') }} ·
<span class="badge {{ $application->status==='approved'?'badge-green':($application->status==='rejected'?'badge-red':'badge-amber') }}">{{ ucfirst($application->status) }}</span></p></div>
<a class="btn btn-ghost" href="{{ route('admin.writer-applications.index') }}">← All Applications</a></div>
<div class="adm-grid" style="grid-template-columns:2fr 1fr;align-items:start">
 <div class="card"><div class="card-body adm-form">
  <div><span class="adm-label">Expertise / Categories</span><p>{{ $application->expertise ?? '—' }}</p></div>
  <div><span class="adm-label">Bio</span><p style="white-space:pre-line">{{ $application->bio ?? '—' }}</p></div>
  <div><span class="adm-label">Sample Link</span>
   @if($application->sample_link)<p><a href="{{ $application->sample_link }}" target="_blank" rel="noopener">{{ $application->sample_link }}</a></p>@else<p>—</p>@endif</div>
  <div><span class="adm-label">Sample Writing</span><p style="white-space:pre-line">{{ $application->sample_text ?? '—' }}</p></div>
  <div><span class="adm-label">Social Links</span><p style="white-space:pre-line">{{ $application->social_links ?? '—' }}</p></div>
  @if($application->review_note)<div><span class="adm-label">Review Note</span><p>{{ $application->review_note }}</p></div>@endif
 </div></div>
 <div class="card"><div class="card-body adm-form">
  @if($application->status==='pending')
  <form method="POST" action="{{ route('admin.writer-applications.approve',$application) }}" class="adm-form">@csrf
   <div><label class="adm-label" for="note1">Note (optional)</label>
   <textarea id="note1" name="review_note" rows="2" class="adm-input"></textarea></div>
   <button class="btn btn-primary">✓ Approve — Create Writer Account</button>
   <p class="adm-hint">A set-password email is sent to {{ $application->email }}. If hosting mail is not configured, the writer can use “Forgot password” on the login page.</p>
  </form>
  <form method="POST" action="{{ route('admin.writer-applications.reject',$application) }}" class="adm-form" onsubmit="return confirm('Reject this application?')">@csrf
   <div><label class="adm-label" for="note2">Rejection note</label>
   <textarea id="note2" name="review_note" rows="2" class="adm-input"></textarea></div>
   <button class="btn btn-danger">Reject</button>
  </form>
  @else
  <p class="adm-hint">This application is {{ $application->status }}.
  @if($application->user) Writer account: <b>{{ $application->user->name }}</b> ({{ $application->user->email }}).@endif</p>
  @endif
 </div></div>
</div>
@endsection
