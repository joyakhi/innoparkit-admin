@extends('layouts.app')@section('title','Roles')@section('content')
<div class="flex flex-wrap items-center gap-3 mb-5"><h1 class="text-2xl font-bold">Roles</h1>
 @can('roles.create')<a href="{{ route('admin.roles.create') }}" class="btn btn-primary ml-auto">+ New Role</a>@endcan</div>
<form method="GET" class="card p-4 mb-4 flex gap-3"><input name="search" value="{{ request('search') }}" placeholder="Search roles…" class="input">
 <button class="btn btn-primary">Search</button></form>
<div class="card overflow-x-auto"><table class="w-full min-w-[640px]">
 <thead class="border-b border-slate-200 dark:border-slate-800"><tr><th class="th">Role</th><th class="th">Users</th><th class="th">Permissions</th><th class="th text-right">Actions</th></tr></thead>
 <tbody>@forelse($roles as $role)<tr class="border-b border-slate-100 dark:border-slate-800">
  <td class="td font-medium">{{ $role->name }} @if($role->name==='Super Admin')<span class="badge !bg-amber-100 !text-amber-700">Protected</span>@endif</td>
  <td class="td">{{ $role->users_count }}</td><td class="td">{{ $role->permissions_count }}</td>
  <td class="td"><div class="flex justify-end gap-1">
   <a href="{{ route('admin.roles.show',$role) }}" class="btn btn-ghost !px-2.5 !py-1.5 text-xs">View</a>
   @can('update',$role)<a href="{{ route('admin.roles.edit',$role) }}" class="btn btn-ghost !px-2.5 !py-1.5 text-xs">Edit</a>@endcan
   @can('delete',$role)<form method="POST" action="{{ route('admin.roles.destroy',$role) }}" data-confirm="Delete role {{ $role->name }}?">@csrf @method('DELETE')<button class="btn btn-danger !px-2.5 !py-1.5 text-xs">Delete</button></form>@endcan
  </div></td></tr>
 @empty<tr><td colspan="4" class="td text-center py-10 text-slate-600 dark:text-slate-400">No roles found.</td></tr>@endforelse</tbody></table></div>
<div class="mt-4">{{ $roles->links() }}</div>@endsection
