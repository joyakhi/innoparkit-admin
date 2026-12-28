@extends('layouts.app')
@section('title','Polls')
@section('content')
<div class="adm-head"><div><h1>Polls</h1><p>Reader polls shown in the blog sidebar / homepage. One vote per visitor.</p></div>
<a class="btn btn-primary" href="{{ route('admin.polls.create') }}">+ New Poll</a></div>
<div class="card" style="overflow-x:auto">
@if($polls->isEmpty())<div class="adm-empty">No polls yet.</div>@else
<table class="adm-table"><thead><tr><th>Question</th><th>Show on</th><th>Votes</th><th>Status</th><th></th></tr></thead>
<tbody>@foreach($polls as $poll)<tr>
<td><b>{{ $poll->question }}</b><br><small>{{ $poll->options->map(fn($o)=>$o->label.': '.$o->votes)->implode(' · ') }}</small></td>
<td>{{ ucfirst($poll->show_on) }}</td><td>{{ $poll->options->sum('votes') }}</td>
<td><span class="badge {{ $poll->is_active?'badge-green':'badge-amber' }}">{{ $poll->is_active?'Active':'Off' }}</span></td>
<td class="adm-actions"><a class="btn btn-ghost btn-sm" href="{{ route('admin.polls.edit',$poll) }}">Edit</a>
<form method="POST" action="{{ route('admin.polls.destroy',$poll) }}" style="display:inline" onsubmit="return confirm('Delete this poll?')">@csrf @method('DELETE')
<button class="btn btn-danger btn-sm">Delete</button></form></td>
</tr>@endforeach</tbody></table>
<div style="padding:1rem">{{ $polls->links() }}</div>@endif
</div>
@endsection
