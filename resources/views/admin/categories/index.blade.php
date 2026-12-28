@extends('layouts.app')
@section('title','Categories')
@section('content')
<div class="flex items-center justify-between mb-5">
 <h1 class="text-2xl font-extrabold">Categories</h1>
 @can('categories.create')<a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Add Category</a>@endcan
</div>
<div class="card overflow-x-auto"><table class="w-full min-w-[560px]">
 <thead><tr class="border-b border-slate-200 dark:border-slate-800"><th class="th">Name</th><th class="th">Slug</th><th class="th">Posts</th><th class="th">Actions</th></tr></thead>
 <tbody>
 @foreach($categories as $cat)
  <tr class="border-b border-slate-100 dark:border-slate-800/60">
   <td class="td font-semibold">{{ $cat->name }}</td><td class="td">{{ $cat->slug }}</td><td class="td">{{ $cat->posts_count }}</td>
   <td class="td"><div class="flex gap-3">
    <a href="{{ route('blog.category',$cat->slug) }}" target="_blank" class="text-sky-700 dark:text-sky-400 text-sm font-medium">View</a>
    @can('categories.edit')<a href="{{ route('admin.categories.edit',$cat) }}" class="text-sky-700 dark:text-sky-400 text-sm font-medium">Edit</a>@endcan
    @can('categories.delete')<form method="POST" action="{{ route('admin.categories.destroy',$cat) }}" data-confirm="Delete this category?">@csrf @method('DELETE')<button class="text-rose-600 text-sm font-medium">Delete</button></form>@endcan
   </div></td></tr>
  @foreach($cat->children as $sub)
  <tr class="border-b border-slate-100 dark:border-slate-800/60">
   <td class="td pl-10">↳ {{ $sub->name }}</td><td class="td">{{ $sub->slug }}</td><td class="td">{{ $sub->posts_count }}</td>
   <td class="td"><div class="flex gap-3">
    <a href="{{ route('blog.category',$sub->slug) }}" target="_blank" class="text-sky-700 dark:text-sky-400 text-sm font-medium">View</a>
    @can('categories.edit')<a href="{{ route('admin.categories.edit',$sub) }}" class="text-sky-700 dark:text-sky-400 text-sm font-medium">Edit</a>@endcan
    @can('categories.delete')<form method="POST" action="{{ route('admin.categories.destroy',$sub) }}" data-confirm="Delete this subcategory?">@csrf @method('DELETE')<button class="text-rose-600 text-sm font-medium">Delete</button></form>@endcan
   </div></td></tr>
  @endforeach
 @endforeach
 </tbody></table></div>
@endsection
