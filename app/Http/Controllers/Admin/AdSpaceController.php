<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, AdSpace, Setting};
use App\Services\AdImageCropper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class AdSpaceController extends Controller {
 public function index(Request $request) {
  abort_unless(auth()->user()->can('ads.view'),403);
  $spaces = AdSpace::orderBy('sort_order')->get();
  $selected = $spaces->firstWhere('key',$request->query('space')) ?? $spaces->first();
  $adsenseCode = Setting::get('adsense_activation_code','');
  return view('admin.ad-spaces.index',compact('spaces','selected','adsenseCode'));
 }
 public function update(Request $request, AdSpace $adSpace) {
  abort_unless(auth()->user()->can('ads.edit'),403);
  // Ad Code alone must save: URL/image are only for "Create Ad Code".
  // Normalise empty strings to null and add a scheme to bare domains so
  // validation never forces an Ad URL when only code is pasted.
  // Mode wins BEFORE validation: fields from the unchosen option must
  // never block saving (seeded relative URL '/services' in the image box
  // used to become 'https:///services' and fail url validation, so pasting
  // Header ad code silently never saved).
  foreach (['desktop','mobile'] as $d) {
   $mode = $request->input("{$d}_mode");
   if ($mode === 'code' || $mode === 'none') $request->merge(["{$d}_url"=>null]);
   if ($mode === 'image' || $mode === 'none') $request->merge(["{$d}_code"=>null]);
  }
  foreach (['desktop_url','mobile_url'] as $f) {
   $v = trim((string) $request->input($f,''));
   // Relative site paths (/services) are valid ad URLs: keep as-is.
   if ($v !== '' && !preg_match('#^(https?://|/)#i',$v)) $v = 'https://'.$v;
   $request->merge([$f => $v === '' ? null : $v]);
  }
  foreach (['desktop_code','mobile_code'] as $f)
   if (trim((string) $request->input($f,'')) === '') $request->merge([$f => null]);
  $data = $request->validate([
   'desktop_width'=>'nullable|integer|min:0|max:2000','desktop_height'=>'nullable|integer|min:0|max:2000',
   'mobile_width'=>'nullable|integer|min:0|max:2000','mobile_height'=>'nullable|integer|min:0|max:2000',
   'desktop_code'=>'nullable|string','mobile_code'=>'nullable|string',
   'desktop_url'=>['nullable','max:500','regex:#^(https?://[^\s]+|/[^\s]*)$#i'],'mobile_url'=>['nullable','max:500','regex:#^(https?://[^\s]+|/[^\s]*)$#i'],
   'desktop_image'=>['nullable',new \App\Rules\AnyImage],'mobile_image'=>['nullable',new \App\Rules\AnyImage],
   'desktop_fit'=>'nullable|in:crop,contain','mobile_fit'=>'nullable|in:crop,contain',
   'desktop_mode'=>'nullable|in:code,image,none','mobile_mode'=>'nullable|in:code,image,none',
   'desktop_remove_image'=>'nullable|boolean','mobile_remove_image'=>'nullable|boolean',
   'desktop_crop_x'=>'nullable|numeric|min:0|max:1','desktop_crop_y'=>'nullable|numeric|min:0|max:1',
   'desktop_crop_w'=>'nullable|numeric|min:0|max:1','desktop_crop_h'=>'nullable|numeric|min:0|max:1',
   'mobile_crop_x'=>'nullable|numeric|min:0|max:1','mobile_crop_y'=>'nullable|numeric|min:0|max:1',
   'mobile_crop_w'=>'nullable|numeric|min:0|max:1','mobile_crop_h'=>'nullable|numeric|min:0|max:1',
  ]);
  // Chosen option must actually contain something, else say so loudly
  // instead of silently saving an empty ad.
  $errors = [];
  foreach (['desktop','mobile'] as $d) {
   $mode = $data["{$d}_mode"] ?? null;
   if ($mode === 'code' && empty($data["{$d}_code"]))
    $errors["{$d}_code"] = ucfirst($d).' banner: paste the ad code, or choose Image / None.';
   if ($mode === 'image' && !$request->hasFile("{$d}_image")
       && !$adSpace->{"{$d}_image"} && empty($data["{$d}_remove_image"]))
    $errors["{$d}_image"] = ucfirst($d).' banner: choose an image, or choose Code / None.';
  }
  if ($errors) return back()->withErrors($errors)->withInput();
  $cropper = app(AdImageCropper::class);
  foreach (['desktop','mobile'] as $d) {
   $fit = $data["{$d}_fit"] ?? 'crop';
   $crop = null;
   if (isset($data["{$d}_crop_w"], $data["{$d}_crop_h"])) {
    $crop = ['x'=>(float)($data["{$d}_crop_x"] ?? 0),'y'=>(float)($data["{$d}_crop_y"] ?? 0),
             'w'=>(float)$data["{$d}_crop_w"],'h'=>(float)$data["{$d}_crop_h"]];
   }
   unset($data["{$d}_fit"],$data["{$d}_crop_x"],$data["{$d}_crop_y"],$data["{$d}_crop_w"],$data["{$d}_crop_h"]);
   if ($request->hasFile("{$d}_image")) {
    // Crop/resize server-side to the exact configured Ad Size.
    $w = (int)($data["{$d}_width"] ?? $adSpace->{"{$d}_width"} ?: 728);
    $h = (int)($data["{$d}_height"] ?? $adSpace->{"{$d}_height"} ?: 90);
    $data["{$d}_image"] = $cropper->store($request->file("{$d}_image"), $w, $h, $fit, $crop);
   } else unset($data["{$d}_image"]);
  }
  // EITHER only Ad Code OR only image+URL (Joy): the chosen mode wins and
  // the other side is cleared, so an old image never lingers behind code.
  foreach (['desktop','mobile'] as $d) {
   $mode = $data["{$d}_mode"] ?? null;
   $removeImage = !empty($data["{$d}_remove_image"]);
   unset($data["{$d}_mode"], $data["{$d}_remove_image"]);
   if (!$mode) { // infer for older forms/tests
    if (!empty($data["{$d}_code"])) $mode='code';
    elseif ($request->hasFile("{$d}_image") || !empty($data["{$d}_url"])) $mode='image';
   }
   $clearImage = function () use (&$data,$adSpace,$d) {
    $old = $adSpace->{"{$d}_image"};
    if ($old && !str_starts_with($old,'images/')) Storage::disk('public')->delete($old);
    $data["{$d}_image"] = null;
   };
   if ($mode === 'code') { $data["{$d}_url"] = null; $clearImage(); }
   elseif ($mode === 'image') {
    $data["{$d}_code"] = null;
    if ($removeImage && !$request->hasFile("{$d}_image")) $clearImage();
   } elseif ($mode === 'none') {
    $data["{$d}_code"] = null; $data["{$d}_url"] = null; $clearImage();
   } elseif ($removeImage) $clearImage();
  }
  $adSpace->update($data);
  ActivityLog::create(['user_id'=>auth()->id(),'action'=>'ads.updated','description'=>"Ad space updated: {$adSpace->name}"]);
  return redirect()->route('admin.ad-spaces.index',['space'=>$adSpace->key])->with('success',"Ad space '{$adSpace->name}' saved.");
 }
 public function updateAdsense(Request $request) {
  abort_unless(auth()->user()->can('ads.edit'),403);
  // Ad Code alone must save: URL/image are only for "Create Ad Code".
  // Normalise empty strings to null and add a scheme to bare domains so
  // validation never forces an Ad URL when only code is pasted.
  foreach (['desktop_url','mobile_url'] as $f) {
   $v = trim((string) $request->input($f,''));
   if ($v !== '' && !preg_match('#^https?://#i',$v)) $v = 'https://'.$v;
   $request->merge([$f => $v === '' ? null : $v]);
  }
  foreach (['desktop_code','mobile_code'] as $f)
   if (trim((string) $request->input($f,'')) === '') $request->merge([$f => null]);
  $data = $request->validate(['adsense_activation_code'=>'nullable|string']);
  Setting::set('adsense_activation_code',$data['adsense_activation_code'] ?? '');
  ActivityLog::create(['user_id'=>auth()->id(),'action'=>'ads.adsense','description'=>'AdSense activation code updated']);
  return back()->with('success','AdSense activation code saved.');
 }
}
