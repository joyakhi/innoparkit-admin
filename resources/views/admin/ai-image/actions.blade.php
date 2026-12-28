<div class="adm-actions" style="margin-top:.7rem;display:flex;flex-wrap:wrap;gap:.5rem">
 <a href="{{ route('admin.ai-image.download',$item) }}" class="btn btn-primary btn-sm" style="text-decoration:none">Download</a>
 <button type="button" class="btn btn-ghost btn-sm"
  onclick="navigator.clipboard&&navigator.clipboard.writeText('{{ $item->url() }}');this.textContent='Copied ✓'">Copy URL</button>
 @can('ai-image.delete')
 <form method="POST" action="{{ route('admin.ai-image.destroy',$item) }}" data-confirm="Delete this AI image? Posts using it will lose the image.">
  @csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete</button></form>
 @endcan
</div>
@can('ai-image.edit')
@if($posts->isNotEmpty())
<form method="POST" action="{{ route('admin.ai-image.featured',$item) }}"
 style="margin-top:.6rem;display:flex;gap:.5rem;flex-wrap:wrap">
 @csrf
 <select name="post_id" required class="input" style="flex:1;min-width:160px;min-height:38px;padding:.4rem .7rem">
  <option value="">Use as featured image for…</option>
  @foreach($posts as $p)<option value="{{ $p->id }}">{{ \Illuminate\Support\Str::limit($p->title,60) }} ({{ $p->status }})</option>@endforeach
 </select>
 <button class="btn btn-ghost btn-sm">Set Featured</button>
</form>
@endif
@endcan
