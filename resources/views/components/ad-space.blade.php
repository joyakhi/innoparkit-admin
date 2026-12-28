@props(['space' => null, 'spaceKey' => null])
@php $space = $space ?? ($spaceKey ? \App\Models\AdSpace::byKey($spaceKey) : null); @endphp
@if($space && $space->hasAd())
<div class="ad-space my-4 text-center" data-ad-space="{{ $space->key }}">
 <div class="hidden min-[993px]:block">{!! $space->bannerHtml('desktop') !!}</div>
 <div class="block min-[993px]:hidden">{!! $space->bannerHtml('mobile') !!}</div>
</div>
@endif
