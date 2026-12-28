@extends('layouts.app')
@section('title','Deleted Posts')
@section('content')
<div class="adm-head"><div><h1>Deleted Posts</h1>
<p>Recycle bin — restore a post or delete it permanently.</p></div>
<a class="btn btn-ghost" href="{{ route('admin.posts.index') }}">← All Posts</a></div>
<div class="card" style="overflow-x:auto">
@if($posts->isEmpty())<div class="adm-empty">Recycle bin is empty.</div>@else
<table class="adm-table"><thead><tr><th>Title</th><th>Author</th><th>Deleted</th><th></th></tr></thead>
<tbody>@foreach($posts as $post)<tr>
<td><b>{{ $post->title }}</b></td><td>{{ $post->author?->name ?? '—' }}</td>
<td>{{ optional($post->deleted_at)->format('M j, Y H:i') }}</td>
<td class="adm-actions">
 <form method="POST" action="{{ route('admin.posts.restore',$post->id) }}" style="display:inline">@csrf
 <button class="btn btn-primary btn-sm">Restore</button></form>
 <form method="POST" action="{{ route('admin.posts.force-delete',$post->id) }}" style="display:inline"
  onsubmit="return confirm('Permanently delete this post? This cannot be undone.')">@csrf @method('DELETE')
 <button class="btn btn-danger btn-sm">Delete Forever</button></form>
</td></tr>@endforeach</tbody></table>
<div style="padding:1rem">{{ $posts->links() }}</div>@endif
</div>
@endsection
