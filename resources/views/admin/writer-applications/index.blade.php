@extends('layouts.app')
@section('title','Writer Applications')
@section('content')
<div class="adm-head"><div><h1>Writer Applications</h1>
<p>Approve to create a Writer account (set-password email is sent). Writers submit posts for review — they cannot publish directly.</p></div></div>
<div class="adm-tabs">
 @foreach(['pending','approved','rejected'] as $s)
 <a href="{{ route('admin.writer-applications.index',['status'=>$s]) }}" class="{{ $status===$s?'on':'' }}">{{ ucfirst($s) }} ({{ $counts[$s] }})</a>
 @endforeach
</div>
<div class="card" style="overflow-x:auto">
 @if($applications->isEmpty())<div class="adm-empty">No {{ $status }} applications.</div>
 @else
 <table class="adm-table"><thead><tr><th>Name</th><th>Email</th><th>Expertise</th><th>Applied</th><th>Status</th><th></th></tr></thead>
 <tbody>@foreach($applications as $a)
 <tr><td><b>{{ $a->name }}</b></td><td>{{ $a->email }}</td><td>{{ $a->expertise ?? '—' }}</td>
 <td>{{ $a->created_at->format('M j, Y') }}</td>
 <td><span class="badge {{ $a->status==='approved'?'badge-green':($a->status==='rejected'?'badge-red':'badge-amber') }}">{{ ucfirst($a->status) }}</span></td>
 <td class="adm-actions"><a class="btn btn-ghost btn-sm" href="{{ route('admin.writer-applications.show',$a) }}">View</a></td></tr>
 @endforeach</tbody></table>
 <div style="padding:1rem">{{ $applications->links() }}</div>
 @endif
</div>
@endsection
