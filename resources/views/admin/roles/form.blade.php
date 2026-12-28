@extends('layouts.app')@section('title',$role->exists?'Edit Role':'New Role')@section('content')
<h1 class="text-2xl font-bold mb-5">{{ $role->exists?'Edit Role':'New Role' }}</h1>
@if($role->name==='Super Admin')<div class="mb-4 rounded-xl bg-amber-50 dark:bg-amber-950 border border-amber-200 dark:border-amber-800 px-4 py-3 text-sm">Super Admin is protected: it always keeps every permission and cannot be renamed or deleted.</div>@endif
<form method="POST" action="{{ $role->exists?route('admin.roles.update',$role):route('admin.roles.store') }}" class="card p-6 space-y-5">@csrf
 @if($role->exists)@method('PUT')@endif
 <div class="max-w-md"><label class="label">Role name</label>
 <input name="name" value="{{ old('name',$role->name) }}" required class="input" @disabled($role->name==='Super Admin')>
 @if($role->name==='Super Admin')<input type="hidden" name="name" value="Super Admin">@endif
 @error('name')<p class="text-rose-600 text-sm">{{ $message }}</p>@enderror</div>
 <div><label class="label">Permissions by module</label>
 <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">
 @foreach($grouped as $module=>$permissions)<fieldset class="rounded-2xl border border-slate-200 dark:border-slate-700 p-4">
  <legend class="px-1 text-sm font-semibold capitalize">{{ str_replace('-',' ',$module) }} <label class="text-xs font-normal"><input type="checkbox" onchange="this.closest('fieldset').querySelectorAll('input[name=permissions\\[\\]]').forEach(c=>c.checked=this.checked)"> all</label></legend>
  @foreach($permissions as $p)<label class="flex items-center gap-2 py-1 text-sm">
   <input type="checkbox" name="permissions[]" value="{{ $p->name }}"
    @checked($role->name==='Super Admin' || in_array($p->name, old('permissions',$role->permissions->pluck('name')->all())))>
   {{ $p->name }}</label>@endforeach</fieldset>@endforeach
 </div></div>
 <div class="flex gap-2"><button class="btn btn-primary">{{ $role->exists?'Save changes':'Create role' }}</button>
 <a href="{{ route('admin.roles.index') }}" class="btn btn-ghost">Cancel</a></div>
</form>@endsection
