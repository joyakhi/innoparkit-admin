@extends('layouts.guest')@section('title','Sign in')@section('content')
<h2 class="text-lg font-semibold mb-4 text-slate-900 dark:text-white">Welcome back</h2>
<form method="POST" action="{{ route('login') }}" class="space-y-4">@csrf
 <div><label class="label">Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus class="input">
 @error('email')<p class="text-rose-600 text-sm mt-1">{{ $message }}</p>@enderror</div>
 <div><label class="label">Password</label><input type="password" name="password" required class="input">
 @error('password')<p class="text-rose-600 text-sm mt-1">{{ $message }}</p>@enderror</div>
 <div class="flex items-center justify-between text-sm">
  <label class="flex items-center gap-2 text-slate-700 dark:text-slate-200"><input type="checkbox" name="remember" class="rounded"> Remember me</label>
  <a href="{{ route('password.request') }}" class="text-sky-700 dark:text-sky-400 hover:underline font-medium">Forgot password?</a></div>
 <button class="btn btn-primary w-full justify-center !py-2.5">Sign in</button>
</form>@endsection
