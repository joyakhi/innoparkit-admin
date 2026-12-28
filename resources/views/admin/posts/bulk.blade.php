@extends('layouts.app')
@section('title','Bulk Post Upload')
@section('content')
<div class="adm-head"><div><h1>Bulk Post Upload</h1>
<p>Import many posts at once from CSV or a ZIP of text files. Duplicates (same slug) are skipped.</p></div>
<a class="btn btn-ghost" href="{{ route('admin.posts.index') }}">← All Posts</a></div>
<div class="card"><div class="card-body adm-form">
 <form method="POST" action="{{ route('admin.posts.bulk.store') }}" enctype="multipart/form-data" class="adm-form">
  @csrf
  <div><label class="adm-label">CSV or ZIP file (max 20MB)</label>
  <input type="file" name="file" accept=".csv,.zip,.txt" class="adm-input" required>
  @error('file')<p class="adm-error">{{ $message }}</p>@enderror</div>
  <p class="adm-hint"><b>CSV columns:</b> title, summary, content, category, tags, status (published/draft/pending).
  First row must be the header. <b>ZIP:</b> .md/.txt/.html files — first line becomes the title, saved as drafts.</p>
  <div><button class="btn btn-primary">Upload &amp; Import</button></div>
 </form>
</div></div>
@endsection
