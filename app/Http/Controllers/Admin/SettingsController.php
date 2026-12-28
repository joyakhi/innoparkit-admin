<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\SettingsRequest;
use App\Models\{ActivityLog, Setting};
use Illuminate\Support\Facades\Storage;
class SettingsController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('settings.view'),403);
  return view('admin.settings.index',['settings'=>Setting::allKeyed()]);
 }
 public function update(SettingsRequest $request) {
  abort_unless(auth()->user()->can('settings.edit'),403);
  foreach (['app_name','app_description','contact_email','website_url'] as $k) Setting::set($k,$request->input($k));
  foreach (['logo','favicon'] as $file) {
   if ($request->hasFile($file)) {
    $old = Setting::get($file);
    if ($old) Storage::disk('public')->delete($old);
    Setting::set($file, $request->file($file)->store('branding','public'));
   }
  }
  ActivityLog::record('settings.updated','Updated application settings');
  return back()->with('success','Settings saved.');
 }
}
