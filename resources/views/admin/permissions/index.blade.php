@extends('layouts.app')@section('title','Permissions')@section('content')
<div class="flex flex-wrap items-center gap-3 mb-5"><h1 class="text-2xl font-bold">Permissions</h1>
 @can('permissions.create')<a href="{{ route('admin.permissions.create') }}" class="btn btn-primary ml-auto">+ New Permission</a>@endcan</div>
<form method="GET" class="card p-4 mb-4 grid sm:grid-cols-3 gap-3">
 <input name="search" value="{{ request('search') }}" placeholder="Search permissions…" class="input">
 <select name="module" class="input"><option value="">All modules</option>
  @foreach($modules as $m)<option value="{{ $m }}" @selected(request('module')===$m)>{{ ucfirst(str_replace('-',' ',$m)) }}</option>@endforeach</select>
 <div class="flex gap-2"><button class="btn btn-primary">Filter</button><a href="{{ route('admin.permissions.index') }}" class="btn btn-ghost">Reset</a></div></form>
<div class="card overflow-x-auto"><table class="w-full min-w-[560px]">
 <thead class="border-b border-slate-200 dark:border-slate-800"><tr><th class="th">Permission</th><th class="th">Module</th><th class="th">Roles</th><th class="th text-right">Actions</th></tr></thead>
 <tbody>@forelse($permissions as $p)<tr class="border-b border-slate-100 dark:border-slate-800">
  <td class="td font-mono text-[13px]">{{ $p->name }}</td><td class="td capitalize">{{ str_replace('-',' ',strtok($p->name,'.')) }}</td><td class="td">{{ $p->roles_count }}</td>
  <td class="td"><div class="flex justify-end gap-1">
   @can('update',$p)<a href="{{ route('admin.permissions.edit',$p) }}" class="btn btn-ghost !px-2.5 !py-1.5 text-xs">Edit</a>@endcan
   @can('delete',$p)<form method="POST" action="{{ route('admin.permissions.destroy',$p) }}" data-confirm="Delete permission {{ $p->name }}?">@csrf @method('DELETE')<button class="btn btn-danger !px-2.5 !py-1.5 text-xs">Delete</button></form>@endcan
  </div></td></tr>
 @empty<tr><td colspan="4" class="td text-center py-10 text-slate-600 dark:text-slate-400">No permissions found.</td></tr>@endforelse</tbody></table></div>
<div class="mt-4">{{ $permissions->links() }}</div>@endsection
