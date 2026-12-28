@extends('layouts.app')@section('title',$user->exists?'Edit User':'New User')@section('content')
<h1 class="text-2xl font-bold mb-5">{{ $user->exists?'Edit User':'New User' }}</h1>
<form method="POST" action="{{ $user->exists?route('admin.users.update',$user):route('admin.users.store') }}" class="card p-6 max-w-2xl space-y-4">@csrf
 @if($user->exists)@method('PUT')@endif
 <div><label class="label">Name</label><input name="name" value="{{ old('name',$user->name) }}" required class="input">@error('name')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
 <div><label class="label">Email</label><input type="email" name="email" value="{{ old('email',$user->email) }}" required class="input">@error('email')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
 <div class="grid sm:grid-cols-2 gap-4">
  <div><label class="label">Password {{ $user->exists?'(leave blank to keep)':'' }}</label><input type="password" name="password" class="input">@error('password')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
  <div><label class="label">Confirm password</label><input type="password" name="password_confirmation" class="input"></div></div>
 <div><label class="label">Roles</label><div class="grid sm:grid-cols-2 gap-2">
  @foreach($roles as $role)<label class="flex items-center gap-2 rounded-xl border border-slate-200 dark:border-slate-700 px-3 py-2 text-sm">
   <input type="checkbox" name="roles[]" value="{{ $role->name }}" @checked(in_array($role->name, old('roles',$user->getRoleNames()->all())))> {{ $role->name }}</label>@endforeach</div></div>
 <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$user->is_active ?? true))> Active account</label>
 <div class="flex gap-2"><button class="btn btn-primary">{{ $user->exists?'Save changes':'Create user' }}</button>
 <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Cancel</a></div>
</form>@endsection
