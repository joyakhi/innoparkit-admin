@extends('layouts.app')@section('title','Role Details')@section('content')
<h1 class="text-2xl font-bold mb-5">{{ $role->name }}</h1>
<div class="grid lg:grid-cols-2 gap-4">
 <div class="card p-6"><h2 class="font-semibold mb-3">Permissions ({{ $role->permissions->count() }})</h2>
  <div class="flex flex-wrap gap-1.5">@forelse($role->permissions as $p)<span class="badge">{{ $p->name }}</span>@empty<span class="text-sm text-slate-600 dark:text-slate-400">None</span>@endforelse</div></div>
 <div class="card p-6"><h2 class="font-semibold mb-3">Users ({{ $role->users->count() }})</h2>
  @forelse($role->users as $u)<p class="text-sm py-1.5 border-b border-slate-100 dark:border-slate-800">{{ $u->name }} <span class="text-slate-600 dark:text-slate-400">· {{ $u->email }}</span></p>
  @empty<p class="text-sm text-slate-600 dark:text-slate-400">No users with this role.</p>@endforelse</div>
</div>
<div class="flex gap-2 mt-4">@can('update',$role)<a href="{{ route('admin.roles.edit',$role) }}" class="btn btn-primary">Edit</a>@endcan
<a href="{{ route('admin.roles.index') }}" class="btn btn-ghost">Back</a></div>@endsection
