@extends('layouts.app')
@section('title','Navigation')
@section('content')
<div class="adm-head"><div><h1>Navigation</h1>
<p>Menu builder — Main menu (company header) and Blog menu (magazine bar). Order = sort number, low first. URLs can be paths like <code>/blog</code> or full links.</p></div></div>
@foreach(['main'=>'Main Menu (company header)','blog'=>'Blog Menu (magazine bar)'] as $loc=>$label)
<div class="card" style="margin-bottom:1.2rem"><div class="card-body">
 <h2 class="adm-section-title">{{ $label }}</h2>
 <form method="POST" action="{{ route('admin.navigation.update') }}">@csrf @method('PUT')
  <div style="overflow-x:auto"><table class="adm-table">
   <thead><tr><th>Label</th><th>URL</th><th style="width:6rem">Order</th><th>Visible</th><th></th></tr></thead>
   <tbody>@foreach(${$loc} as $m)
   <tr>
    <td><input name="items[{{ $m->id }}][label]" value="{{ $m->label }}" class="adm-input"></td>
    <td><input name="items[{{ $m->id }}][url]" value="{{ $m->url }}" class="adm-input"></td>
    <td><input name="items[{{ $m->id }}][sort_order]" type="number" value="{{ $m->sort_order }}" class="adm-input"></td>
    <td><label class="adm-check"><input type="checkbox" name="items[{{ $m->id }}][is_active]" value="1" @checked($m->is_active)> Show</label></td>
    <td><button type="submit" form="del-menu-{{ $m->id }}" class="btn btn-danger btn-sm">Remove</button></td>
   </tr>@endforeach</tbody>
  </table></div>
  <button class="btn btn-primary" style="margin-top:.8rem">Save {{ $label }}</button>
 </form>
 @foreach(${$loc} as $m)
 <form id="del-menu-{{ $m->id }}" method="POST" action="{{ route('admin.navigation.destroy',$m) }}" onsubmit="return confirm('Remove this menu item?')">@csrf @method('DELETE')</form>
 @endforeach
 <form method="POST" action="{{ route('admin.navigation.store') }}" class="adm-row" style="grid-template-columns:1fr 1fr 6rem auto;align-items:end;margin-top:1rem">
  @csrf <input type="hidden" name="location" value="{{ $loc }}">
  <div><label class="adm-label">New label</label><input name="label" class="adm-input" required></div>
  <div><label class="adm-label">URL</label><input name="url" class="adm-input" placeholder="/blog" required></div>
  <div><label class="adm-label">Order</label><input name="sort_order" type="number" value="99" class="adm-input"></div>
  <button class="btn btn-ghost">+ Add</button>
 </form>
</div></div>
@endforeach
@endsection
