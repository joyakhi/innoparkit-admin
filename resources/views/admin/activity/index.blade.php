@extends('layouts.app')@section('title','Activity Logs')@section('content')
<h1 class="text-2xl font-bold mb-5">Activity Logs</h1>
<form method="GET" class="card p-4 mb-4 flex gap-3"><input name="search" value="{{ request('search') }}" placeholder="Search activity…" class="input">
 <button class="btn btn-primary">Search</button></form>
<div class="card overflow-x-auto"><table class="w-full min-w-[640px]">
 <thead class="border-b border-slate-200 dark:border-slate-800"><tr><th class="th">Action</th><th class="th">Description</th><th class="th">User</th><th class="th">IP</th><th class="th">When</th></tr></thead>
 <tbody>@forelse($logs as $log)<tr class="border-b border-slate-100 dark:border-slate-800">
  <td class="td"><span class="badge">{{ $log->action }}</span></td><td class="td">{{ $log->description }}</td>
  <td class="td">{{ $log->user?->name ?? 'System' }}</td><td class="td">{{ $log->ip_address ?? '—' }}</td>
  <td class="td">{{ $log->created_at->format('M j, Y H:i') }}</td></tr>
 @empty<tr><td colspan="5" class="td text-center py-10 text-slate-600 dark:text-slate-400">No activity yet.</td></tr>@endforelse</tbody></table></div>
<div class="mt-4">{{ $logs->links() }}</div>@endsection
