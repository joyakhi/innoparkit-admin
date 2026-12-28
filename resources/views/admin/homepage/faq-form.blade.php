@extends('layouts.app')
@section('title',$faq->exists?'Edit FAQ':'Add FAQ')
@section('content')
<div class="adm-head"><div><h1>{{ $faq->exists?'Edit FAQ':'Add FAQ' }}</h1></div>
<a href="{{ route('admin.faqs.index') }}" class="btn btn-ghost">← All FAQs</a></div>
<form method="POST" class="card p-6 adm-form" style="max-width:720px"
 action="{{ $faq->exists?route('admin.faqs.update',$faq):route('admin.faqs.store') }}">
 @csrf @if($faq->exists)@method('PUT')@endif
 <div><label class="label">Question *</label>
  <input name="question" value="{{ old('question',$faq->question) }}" required class="input">
  @error('question')<p class="adm-err">{{ $message }}</p>@enderror</div>
 <div><label class="label">Answer *</label>
  <x-rich-editor name="answer" :value="old('answer',$faq->answer)" :rows="4" required placeholder="FAQ answer…" /></div>
 <div class="adm-row adm-row-2">
  <div><label class="label">Sort order</label>
   <input type="number" name="sort_order" value="{{ old('sort_order',$faq->sort_order ?? 0) }}" min="0" class="input"></div>
  <div><label class="adm-check" style="margin-top:1.6rem"><span class="adm-switch"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$faq->is_active))><i></i></span> Active (visible)</label></div>
 </div>
 <div><button class="btn btn-primary" style="padding:.8rem 1.8rem">{{ $faq->exists?'Save Changes':'Create FAQ' }}</button></div>
</form>
@endsection
