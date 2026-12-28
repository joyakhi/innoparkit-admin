@extends('layouts.app')@section('title','User Details')@section('content')
<h1 class="text-2xl font-bold mb-5">User Details</h1>
<div class="card p-6 max-w-2xl">
 <div class="flex items-center gap-4 mb-5"><span class="w-14 h-14 rounded-full bg-sky-600 text-white flex items-center justify-center text-xl font-bold">{{ strtoupper(substr($user->name,0,1)) }}</span>
 <div><p class="text-lg font-semibold">{{ $user->name }}</p><p class="text-sm text-slate-600 dark:text-slate-400">{{ $user->email }}</p></div></div>
 <dl class="grid sm:grid-cols-2 gap-4 text-sm">
  <div><dt class="text-slate-600 dark:text-slate-400">Status</dt><dd class="font-medium">{{ $user->is_active?'Active':'Inactive' }}</dd></div>
  <div><dt class="text-slate-600 dark:text-slate-400">Joined</dt><dd class="font-medium">{{ $user->created_at->format('M j, Y') }}</dd></div>
  <div><dt class="text-slate-600 dark:text-slate-400">Last login</dt><dd class="font-medium">{{ $user->last_login_at?->diffForHumans() ?? 'Never' }}</dd></div>
  <div><dt class="text-slate-600 dark:text-slate-400">Roles</dt><dd>@foreach($user->roles as $r)<span class="badge mr-1">{{ $r->name }}</span>@endforeach</dd></div>
 </dl>
 <div class="flex flex-wrap gap-2 mt-6">
  @can('update',$user)<a href="{{ route('admin.users.edit',$user) }}" class="btn btn-primary">Edit</a>
  <form method="POST" action="{{ route('admin.users.toggle',$user) }}">@csrf<button class="btn btn-ghost">{{ $user->is_active?'Deactivate':'Activate' }}</button></form>@endcan
  <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Back</a></div>
</div>@endsection
