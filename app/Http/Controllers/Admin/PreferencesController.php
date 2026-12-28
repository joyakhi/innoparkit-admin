<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{ActivityLog,Setting};
use Illuminate\Http\Request;
class PreferencesController extends Controller {
 public static array $keys=['pref_comments_auto_approve','pref_reactions_enabled','pref_writer_applications_open','pref_newsletter_enabled','pref_registration_open','pref_show_pageviews','pref_breaking_ticker'];
 public function index(){ abort_unless(auth()->user()->can('preferences.view'),403);
  return view('admin.preferences',['settings'=>Setting::allKeyed()]); }
 public function update(Request $request){ abort_unless(auth()->user()->can('preferences.edit'),403);
  foreach(self::$keys as $k) Setting::set($k,$request->boolean($k)?'1':'0');
  ActivityLog::record('preferences.updated','Updated site preferences');
  return back()->with('success','Preferences saved.'); }
}
