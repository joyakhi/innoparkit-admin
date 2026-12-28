@extends('layouts.app')@section('title',$permission->exists?'Edit Permission':'New Permission')@section('content')
<h1 class="text-2xl font-bold mb-5">{{ $permission->exists?'Edit Permission':'New Permission' }}</h1>
<form method="POST" action="{{ $permission->exists?route('admin.permissions.update',$permission):route('admin.permissions.store') }}" class="card p-6 max-w-xl space-y-4">@csrf
 @if($permission->exists)@method('PUT')@endif
 <div><label class="label">Permission name (module.action)</label>
 <input name="name" value="{{ old('name',$permission->name) }}" placeholder="e.g. reports.export" required class="input font-mono">
 @error('name')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror
 <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">New permissions are automatically granted to Super Admin.</p></div>
 <div class="flex gap-2"><button class="btn btn-primary">{{ $permission->exists?'Save changes':'Create permission' }}</button>
 <a href="{{ route('admin.permissions.index') }}" class="btn btn-ghost">Cancel</a></div>
</form>@endsection
