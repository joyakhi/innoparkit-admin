@extends('layouts.app')@section('title','Users')@section('content')
<div class="flex flex-wrap items-center gap-3 mb-5"><h1 class="text-2xl font-bold">Users</h1>
 @can('users.create')<a href="{{ route('admin.users.create') }}" class="btn btn-primary ml-auto">+ New User</a>@endcan</div>
<form method="GET" class="card p-4 mb-4 grid sm:grid-cols-4 gap-3">
 <input name="search" value="{{ request('search') }}" placeholder="Search name or email…" class="input">
 <select name="role" class="input"><option value="">All roles</option>
  @foreach($roles as $r)<option value="{{ $r->name }}" @selected(request('role')===$r->name)>{{ $r->name }}</option>@endforeach</select>
 <select name="status" class="input"><option value="">All statuses</option>
  <option value="active" @selected(request('status')==='active')>Active</option>
  <option value="inactive" @selected(request('status')==='inactive')>Inactive</option></select>
 <div class="flex gap-2"><button class="btn btn-primary">Filter</button><a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Reset</a></div>
</form>
<form method="POST" action="{{ route('admin.users.bulk') }}" data-confirm="Apply this bulk action to selected users?">@csrf
<div class="card overflow-x-auto"><table class="w-full min-w-[720px]">
 <thead class="border-b border-slate-200 dark:border-slate-800"><tr>
  <th class="th"><input type="checkbox" id="checkAll"></th><th class="th">User</th><th class="th">Roles</th><th class="th">Status</th><th class="th">Joined</th><th class="th text-right">Actions</th></tr></thead>
 <tbody>@forelse($users as $user)<tr class="border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/50">
  <td class="td"><input type="checkbox" class="row-check" name="ids[]" value="{{ $user->id }}"></td>
  <td class="td"><div class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-sky-100 dark:bg-sky-900 text-sky-700 dark:text-sky-300 flex items-center justify-center font-bold">{{ strtoupper(substr($user->name,0,1)) }}</span>
   <div><p class="font-medium">{{ $user->name }}</p><p class="text-xs text-slate-600 dark:text-slate-400">{{ $user->email }}</p></div></div></td>
  <td class="td">@foreach($user->roles as $r)<span class="badge mr-1">{{ $r->name }}</span>@endforeach</td>
  <td class="td"><span class="badge {{ $user->is_active?'!bg-emerald-100 !text-emerald-700 dark:!bg-emerald-900 dark:!text-emerald-300':'!bg-rose-100 !text-rose-700 dark:!bg-rose-900 dark:!text-rose-300' }}">{{ $user->is_active?'Active':'Inactive' }}</span></td>
  <td class="td">{{ $user->created_at->format('M j, Y') }}</td>
  <td class="td"><div class="flex justify-end gap-1">
   <a href="{{ route('admin.users.show',$user) }}" class="btn btn-ghost !px-2.5 !py-1.5 text-xs">View</a>
   @can('update',$user)<a href="{{ route('admin.users.edit',$user) }}" class="btn btn-ghost !px-2.5 !py-1.5 text-xs">Edit</a>@endcan
   @can('delete',$user)<button type="submit" form="del-{{ $user->id }}" class="btn btn-danger !px-2.5 !py-1.5 text-xs">Delete</button>@endcan
  </div></td></tr>
 @empty<tr><td colspan="6" class="td text-center py-10 text-slate-600 dark:text-slate-400">No users found.</td></tr>@endforelse</tbody></table></div>
<div class="flex flex-wrap gap-2 mt-4 items-center">
 <select name="action" class="input !w-auto"><option value="activate">Activate</option><option value="deactivate">Deactivate</option><option value="delete">Delete</option></select>
 <button class="btn btn-ghost">Apply to selected</button></div>
</form>
@foreach($users as $user)@can('delete',$user)<form id="del-{{ $user->id }}" method="POST" action="{{ route('admin.users.destroy',$user) }}" data-confirm="Delete {{ $user->name }} permanently?">@csrf @method('DELETE')</form>@endcan
@endforeach
<div class="mt-4">{{ $users->links() }}</div>
@endsection
