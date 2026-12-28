@extends('layouts.app')
@section('title','Widgets')
@section('content')
<div class="adm-head"><div><h1>Widgets</h1>
<p>Blog sidebar widgets — toggle visibility and set order (low first).</p></div></div>
<form method="POST" action="{{ route('admin.widgets.update') }}">@csrf @method('PUT')
<div class="card" style="overflow-x:auto"><table class="adm-table">
<thead><tr><th>Widget</th><th>Title</th><th style="width:6rem">Order</th><th>Visible</th></tr></thead>
<tbody>@foreach($widgets as $w)<tr>
<td><code>{{ $w->key }}</code></td>
<td><input name="widgets[{{ $w->id }}][title]" value="{{ $w->title }}" class="adm-input"></td>
<td><input name="widgets[{{ $w->id }}][sort_order]" type="number" value="{{ $w->sort_order }}" class="adm-input"></td>
<td><label class="adm-check"><input type="checkbox" name="widgets[{{ $w->id }}][is_active]" value="1" @checked($w->is_active)> Show</label></td>
</tr>@endforeach</tbody></table></div>
<button class="btn btn-primary" style="margin-top:1rem">Save Widgets</button>
</form>
@endsection
