@extends('layouts.app')@section('title','Newsletter Subscribers')@section('content')
<h1 class="text-2xl font-extrabold mb-5">Newsletter Subscribers</h1>
<div class="card overflow-x-auto"><table class="w-full min-w-[480px]">
<thead><tr class="border-b border-slate-200 dark:border-slate-800"><th class="th">Email</th><th class="th">Subscribed</th><th class="th">Actions</th></tr></thead>
<tbody>@forelse($subscribers as $s)
<tr class="border-b border-slate-100 dark:border-slate-800/60"><td class="td">{{ $s->email }}</td>
<td class="td">{{ $s->created_at->format('M j, Y') }}</td>
<td class="td">@can('newsletter.delete')<form method="POST" action="{{ route('admin.newsletter.destroy',$s) }}" data-confirm="Remove this subscriber?">@csrf @method('DELETE')<button class="text-rose-600 text-sm font-medium">Remove</button></form>@endcan</td></tr>
@empty<tr><td colspan="3" class="td text-center py-10 text-slate-600 dark:text-slate-400">No subscribers yet.</td></tr>@endforelse
</tbody></table></div><div class="mt-5">{{ $subscribers->links() }}</div>@endsection
