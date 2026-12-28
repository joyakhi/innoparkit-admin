@props(['space' => null, 'spaceKey' => null])
@php $space = $space ?? ($spaceKey ? \App\Models\AdSpace::byKey($spaceKey) : null); @endphp
@if($space && $space->hasAd())
@once
<style>
/* Ad spaces: self-contained, never crop the creative on any screen */
.ip-ad{max-width:100%;margin:1rem auto;text-align:center;overflow:hidden;box-sizing:border-box}
.ip-ad *{box-sizing:border-box}
.ip-ad-inner{max-width:100%;margin:0 auto;text-align:center;overflow:hidden}
.ip-ad img{max-width:100%!important;height:auto!important;object-fit:contain;display:block;margin:0 auto}
.ip-ad a{display:inline-block;max-width:100%;line-height:0}
.ip-ad iframe,.ip-ad ins,.ip-ad video,.ip-ad embed,.ip-ad object{max-width:100%!important;display:block;margin:0 auto}
.ip-ad table{max-width:100%!important}
.ip-ad-desktop{display:none}
.ip-ad-mobile{display:block}
@media (min-width:993px){
 .ip-ad-desktop{display:block}
 .ip-ad-mobile{display:none}
}
</style>
@endonce
<div class="ip-ad" data-ad-space="{{ $space->key }}" style="max-width:100%;margin:1rem auto;text-align:center;overflow:hidden">
 <div class="ip-ad-inner ip-ad-desktop">{!! $space->bannerHtml('desktop') !!}</div>
 <div class="ip-ad-inner ip-ad-mobile">{!! $space->bannerHtml('mobile') !!}</div>
</div>
@endif
