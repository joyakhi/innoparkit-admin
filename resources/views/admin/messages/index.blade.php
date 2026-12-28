@extends('layouts.app')
@section('title','Messages')
@section('content')
<h1 class="text-2xl font-extrabold mb-5">Contact Messages</h1>
<div class="card overflow-x-auto"><table class="w-full min-w-[640px]">
 <thead><tr class="border-b border-slate-200 dark:border-slate-800"><th class="th">From</th><th class="th">Subject</th><th class="th">Date</th><th class="th">Status</th><th class="th">Actions</th></tr></thead>
 <tbody>
 @forelse($messages as $m)
  <tr class="border-b border-slate-100 dark:border-slate-800/60 {{ $m->is_read ? '' : 'font-semibold' }}">
   <td class="td">{{ $m->name }}<br><span class="text-xs text-slate-600 dark:text-slate-400">{{ $m->email }}</span></td>
   <td class="td">{{ $m->subject ?: '—' }}</td>
   <td class="td whitespace-nowrap">{{ $m->created_at->format('M j, Y H:i') }}</td>
   <td class="td"><span class="badge {{ $m->is_read ? '' : '!bg-amber-100 !text-amber-700' }}">{{ $m->is_read ? 'Read' : 'New' }}</span></td>
   <td class="td"><div class="flex gap-3">
    <a href="{{ route('admin.messages.show',$m) }}" class="text-sky-700 dark:text-sky-400 text-sm font-medium">View</a>
    @can('messages.delete')<form method="POST" action="{{ route('admin.messages.destroy',$m) }}" data-confirm="Delete this message?">@csrf @method('DELETE')<button class="text-rose-600 text-sm font-medium">Delete</button></form>@endcan
   </div></td></tr>
 @empty
  <tr><td colspan="5" class="td text-center py-10 text-slate-600 dark:text-slate-400">No messages yet.</td></tr>
 @endforelse
 </tbody></table></div>
<div class="mt-5">{{ $messages->links() }}</div>
@endsection
