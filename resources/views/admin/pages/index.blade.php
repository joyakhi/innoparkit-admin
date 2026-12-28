@extends('layouts.app')
@section('title','Pages')
@section('content')
<div class="adm-head"><div><h1>Pages</h1><p>Static pages like About, Privacy Policy, Terms — shown at /page/slug.</p></div>
<a class="btn btn-primary" href="{{ route('admin.pages.create') }}">+ New Page</a></div>
<div class="card" style="overflow-x:auto">
@if($pages->isEmpty())<div class="adm-empty">No pages yet.</div>@else
<table class="adm-table"><thead><tr><th>Title</th><th>Slug</th><th>Status</th><th>Footer</th><th></th></tr></thead>
<tbody>@foreach($pages as $p)<tr>
<td><b>{{ $p->title }}</b></td><td>/page/{{ $p->slug }}</td>
<td><span class="badge {{ $p->is_published?'badge-green':'badge-amber' }}">{{ $p->is_published?'Published':'Draft' }}</span></td>
<td>{{ $p->show_in_footer?'Yes':'—' }}</td>
<td class="adm-actions">
 @if($p->is_published)<a class="btn btn-ghost btn-sm" href="{{ route('page.show',$p->slug) }}" target="_blank">View</a>@endif
 <a class="btn btn-ghost btn-sm" href="{{ route('admin.pages.edit',$p) }}">Edit</a>
 <form method="POST" action="{{ route('admin.pages.destroy',$p) }}" style="display:inline" onsubmit="return confirm('Delete this page?')">@csrf @method('DELETE')
 <button class="btn btn-danger btn-sm">Delete</button></form>
</td></tr>@endforeach</tbody></table>
<div style="padding:1rem">{{ $pages->links() }}</div>@endif
</div>
@endsection
