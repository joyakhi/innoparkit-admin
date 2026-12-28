@extends('layouts.app')
@section('title','Posts')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
 <h1 class="text-2xl font-extrabold">Posts</h1>
 @can('posts.create')<a href="{{ route('admin.posts.create') }}" class="btn btn-primary">+ Add Post</a>@endcan
</div>
<form method="GET" class="card p-4 mb-5 grid sm:grid-cols-4 gap-3">
 <input name="search" value="{{ request('search') }}" placeholder="Search title…" class="input">
 <select name="category_id" class="input"><option value="">All Categories</option>
  @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id')==$c->id)>{{ $c->name }}</option>@endforeach</select>
 <select name="status" class="input"><option value="">All Status</option>
  <option value="published" @selected(request('status')==='published')>Published</option>
  <option value="draft" @selected(request('status')==='draft')>Draft</option></select>
 <button class="btn btn-primary justify-center">Filter</button>
</form>
<div class="card overflow-x-auto">
 <table class="w-full min-w-[760px]">
  <thead><tr class="border-b border-slate-200 dark:border-slate-800">
   <th class="th">Post</th><th class="th">Category</th><th class="th">Author</th><th class="th">Status</th><th class="th">Views</th><th class="th">Date</th><th class="th">Actions</th></tr></thead>
  <tbody>
  @forelse($posts as $post)
   <tr class="border-b border-slate-100 dark:border-slate-800/60">
    <td class="td"><div class="flex items-center gap-3">
     @if($post->imageUrl())<img src="{{ $post->imageUrl() }}" alt="" class="w-16 h-10 rounded-lg object-cover shrink-0">@endif
     <span class="font-medium">{{ $post->title }}</span></div></td>
    <td class="td">{{ $post->category?->name }}@if($post->subcategory) / {{ $post->subcategory->name }}@endif</td>
    <td class="td">{{ $post->author?->name }}</td>
    <td class="td"><span class="badge {{ $post->status==='draft' ? '!bg-amber-100 !text-amber-700 dark:!bg-amber-900 dark:!text-amber-300' : '' }}">{{ ucfirst($post->status) }}</span></td>
    <td class="td">{{ number_format($post->pageviews) }}</td>
    <td class="td whitespace-nowrap">{{ optional($post->published_at ?? $post->created_at)->format('M j, Y') }}</td>
    <td class="td"><div class="flex gap-2 whitespace-nowrap">
     @if($post->status==='published')<a href="{{ route('blog.show',$post->slug) }}" target="_blank" class="text-sky-700 dark:text-sky-400 text-sm font-medium">View</a>@endif
     @can('posts.edit')<a href="{{ route('admin.posts.edit',$post) }}" class="text-sky-700 dark:text-sky-400 text-sm font-medium">Edit</a>@endcan
     @can('posts.delete')<form method="POST" action="{{ route('admin.posts.destroy',$post) }}" data-confirm="Delete this post?">@csrf @method('DELETE')
      <button class="text-rose-600 text-sm font-medium">Delete</button></form>@endcan
    </div></td>
   </tr>
  @empty
   <tr><td colspan="7" class="td text-center py-10 text-slate-600 dark:text-slate-400">No posts yet.</td></tr>
  @endforelse
  </tbody>
 </table>
</div>
<div class="mt-5">{{ $posts->links() }}</div>
@endsection
