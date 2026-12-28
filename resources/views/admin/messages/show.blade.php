@extends('layouts.app')
@section('title','Message')
@section('content')
<a href="{{ route('admin.messages.index') }}" class="text-sky-700 dark:text-sky-400 text-sm font-medium">← Back to Messages</a>
<div class="card p-6 max-w-3xl mt-4">
 <h1 class="text-xl font-extrabold">{{ $message->subject ?: 'Contact message' }}</h1>
 <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">From {{ $message->name }} &lt;{{ $message->email }}&gt; · {{ $message->created_at->format('F j, Y H:i') }}</p>
 <div class="mt-5 whitespace-pre-line text-slate-700 dark:text-slate-200">{{ $message->message }}</div>
 <div class="flex gap-3 mt-6">
  <a href="mailto:{{ $message->email }}" class="btn btn-primary">Reply by Email</a>
  @can('messages.delete')<form method="POST" action="{{ route('admin.messages.destroy',$message) }}" data-confirm="Delete this message?">@csrf @method('DELETE')<button class="btn btn-danger">Delete</button></form>@endcan
 </div>
</div>
@endsection
