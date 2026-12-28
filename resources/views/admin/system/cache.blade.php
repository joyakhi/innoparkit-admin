@extends('layouts.app')
@section('title','Cache System')
@section('content')
<div class="adm-head"><div><h1>Cache System</h1>
<p>Clear caches after changing settings, design or code. Safe to run anytime.</p></div></div>
<div class="card"><div class="card-body adm-form">
 @foreach(['all'=>'Clear Everything','cache'=>'Application Cache','views'=>'Compiled Views (Blade)','config'=>'Config Cache','route'=>'Route Cache'] as $what=>$label)
 <form method="POST" action="{{ route('admin.cache.clear') }}">@csrf
  <input type="hidden" name="what" value="{{ $what }}">
  <button class="btn {{ $what==='all'?'btn-primary':'btn-ghost' }}">{{ $label }}</button>
 </form>
 @endforeach
</div></div>
@endsection
