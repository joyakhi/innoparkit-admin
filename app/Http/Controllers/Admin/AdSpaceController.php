<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, AdSpace, Setting};
use Illuminate\Http\Request;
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
  $data = $request->validate([
   'desktop_width'=>'nullable|integer|min:0|max:2000','desktop_height'=>'nullable|integer|min:0|max:2000',
   'mobile_width'=>'nullable|integer|min:0|max:2000','mobile_height'=>'nullable|integer|min:0|max:2000',
   'desktop_code'=>'nullable|string','mobile_code'=>'nullable|string',
   'desktop_url'=>'nullable|url|max:500','mobile_url'=>'nullable|url|max:500',
   'desktop_image'=>'nullable|image|max:5120','mobile_image'=>'nullable|image|max:5120',
  ]);
  foreach (['desktop','mobile'] as $d) {
   if ($request->hasFile("{$d}_image")) $data["{$d}_image"] = $request->file("{$d}_image")->store('ads','public');
   else unset($data["{$d}_image"]);
  }
  $adSpace->update($data);
  ActivityLog::create(['user_id'=>auth()->id(),'action'=>'ads.updated','description'=>"Ad space updated: {$adSpace->name}"]);
  return redirect()->route('admin.ad-spaces.index',['space'=>$adSpace->key])->with('success',"Ad space '{$adSpace->name}' saved.");
 }
 public function updateAdsense(Request $request) {
  abort_unless(auth()->user()->can('ads.edit'),403);
  $data = $request->validate(['adsense_activation_code'=>'nullable|string']);
  Setting::set('adsense_activation_code',$data['adsense_activation_code'] ?? '');
  ActivityLog::create(['user_id'=>auth()->id(),'action'=>'ads.adsense','description'=>'AdSense activation code updated']);
  return back()->with('success','AdSense activation code saved.');
 }
}
