@extends('layouts.guest')@section('title','Reset password')@section('content')
<h2 class="text-lg font-semibold mb-4 text-slate-900 dark:text-white">Reset password</h2>
<form method="POST" action="{{ route('password.update') }}" class="space-y-4">@csrf
 <input type="hidden" name="token" value="{{ $token }}">
 <div><label class="label">Email</label><input type="email" name="email" value="{{ $email }}" required class="input"></div>
 <div><label class="label">New password</label><input type="password" name="password" required class="input">
 @error('password')<p class="text-rose-600 text-sm mt-1">{{ $message }}</p>@enderror</div>
 <div><label class="label">Confirm password</label><input type="password" name="password_confirmation" required class="input"></div>
 <button class="btn btn-primary w-full justify-center">Reset password</button>
</form>@endsection
