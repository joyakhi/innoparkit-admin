@extends('layouts.guest')@section('title','Forgot password')@section('content')
<h2 class="text-lg font-semibold mb-2">Forgot password</h2>
<p class="text-sm text-slate-600 dark:text-slate-400 mb-4">Enter your email and we will send a reset link.</p>
<form method="POST" action="{{ route('password.email') }}" class="space-y-4">@csrf
 <div><label class="label">Email</label><input type="email" name="email" required class="input">
 @error('email')<p class="text-rose-600 text-sm mt-1">{{ $message }}</p>@enderror</div>
 <button class="btn btn-primary w-full justify-center">Send reset link</button>
 <a href="{{ route('login') }}" class="block text-center text-sm text-sky-700 dark:text-sky-400">Back to sign in</a>
</form>@endsection
