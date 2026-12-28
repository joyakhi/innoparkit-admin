@extends('layouts.app')
@section('title',$poll->exists?'Edit Poll':'New Poll')
@section('content')
<div class="adm-head"><div><h1>{{ $poll->exists?'Edit Poll':'New Poll' }}</h1></div>
<a class="btn btn-ghost" href="{{ route('admin.polls.index') }}">← Polls</a></div>
<form method="POST" action="{{ $poll->exists?route('admin.polls.update',$poll):route('admin.polls.store') }}">
@csrf @if($poll->exists)@method('PUT')@endif
<div class="card"><div class="card-body adm-form">
 <div><label class="adm-label">Question *</label>
 <input name="question" value="{{ old('question',$poll->question) }}" class="adm-input" required></div>
 <div><label class="adm-label">Show on</label>
 <select name="show_on" class="adm-input">
  @foreach(['both'=>'Blog + Homepage','blog'=>'Blog sidebar','homepage'=>'Homepage'] as $v=>$l)
  <option value="{{ $v }}" @selected(old('show_on',$poll->show_on)===$v)>{{ $l }}</option>@endforeach
 </select></div>
 <div><span class="adm-label">Options (blank = remove)</span>
  @if($poll->exists)
   @foreach($poll->options as $o)
   <input name="options[{{ $o->id }}]" value="{{ $o->label }}" class="adm-input" style="margin-bottom:.5rem">
   @endforeach
   <input name="options[new1]" class="adm-input" placeholder="Add another option">
  @else
   @for($i=0;$i<4;$i++)<input name="options[]" class="adm-input" style="margin-bottom:.5rem" placeholder="Option {{ $i+1 }}">@endfor
  @endif
 </div>
 <label class="adm-check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$poll->is_active))> Active</label>
 <div><button class="btn btn-primary">{{ $poll->exists?'Save Poll':'Create Poll' }}</button></div>
</div></div></form>
@endsection
