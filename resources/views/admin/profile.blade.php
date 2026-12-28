@extends('layouts.app')@section('title','My Profile')@section('content')
<h1 class="text-2xl font-bold mb-5">My Profile</h1>
<div class="grid lg:grid-cols-2 gap-4 max-w-4xl">
 <form id="settings" method="POST" action="{{ route('admin.profile.update') }}" class="card p-6 space-y-4">@csrf @method('PUT')
  <h2 class="font-semibold">Account Settings</h2>
  <div><label class="label">Name</label><input name="name" value="{{ old('name',$user->name) }}" required class="input"></div>
  <div><label class="label">Email</label><input type="email" name="email" value="{{ old('email',$user->email) }}" required class="input"></div>
  <p class="text-sm text-slate-600 dark:text-slate-400">Roles: {{ $user->getRoleNames()->join(', ') ?: 'None' }}</p>
  <button class="btn btn-primary">Save profile</button></form>
 <form id="password" method="POST" action="{{ route('admin.profile.password') }}" class="card p-6 space-y-4">@csrf @method('PUT')
  <h2 class="font-semibold">Change Password</h2>
  <div><label class="label">Current password</label><input type="password" name="current_password" required class="input">@error('current_password')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
  <div><label class="label">New password</label><input type="password" name="password" required class="input">@error('password')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
  <div><label class="label">Confirm new password</label><input type="password" name="password_confirmation" required class="input"></div>
  <button class="btn btn-primary">Change password</button></form>
</div>@endsection
