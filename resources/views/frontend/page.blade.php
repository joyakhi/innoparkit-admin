@extends('frontend.layout')
@section('title',$page->title)
@section('content')
<div class="ip-page"><section class="ip-page-wrap" style="max-width:860px">
 <span class="ip-eyebrow2">InnoPark IT</span>
 <h1>{{ $page->title }}</h1>
 <div class="ip-pcard" style="margin-top:1.2rem;line-height:1.75;color:#334155">
  {!! $page->content !!}
 </div>
</section></div>
@endsection
