<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
class ProfileController extends Controller {
 public function show() { abort_unless(auth()->user()->can('profile.view'),403); return view('admin.profile',['user'=>auth()->user()->load('roles')]); }
 public function update(Request $request) {
  abort_unless(auth()->user()->can('profile.edit'),403);
  $user = auth()->user();
  $data = $request->validate(['name'=>['required','string','max:255'],
   'email'=>['required','email',Rule::unique('users','email')->ignore($user->id)]]);
  $user->update($data);
  ActivityLog::record('profile.updated','Updated own profile',$user);
  return back()->with('success','Profile updated.');
 }
 public function password(Request $request) {
  abort_unless(auth()->user()->can('profile.edit'),403);
  $request->validate(['current_password'=>['required','current_password'],
   'password'=>['required','confirmed',Password::min(8)]]);
  auth()->user()->update(['password'=>Hash::make($request->password)]);
  ActivityLog::record('profile.password','Changed own password');
  return back()->with('success','Password changed.');
 }
 public function theme(Request $request) {
  $request->validate(['theme'=>['required','in:light,dark']]);
  auth()->user()->update(['theme'=>$request->theme]);
  return response()->json(['theme'=>$request->theme])
   ->cookie('theme',$request->theme,60*24*365,'/',null,$request->secure(),false,false,'lax');
 }
 /* No-JS theme toggle: plain link, server flips cookie + DB, redirects back.
    One press = one server roundtrip = guaranteed visual change. */
 public function toggleTheme(Request $request) {
  $current = in_array($request->cookie('theme'),['dark','light'],true)
   ? $request->cookie('theme')
   : (auth()->user()->theme === 'dark' ? 'dark' : 'light');
  $next = $current === 'dark' ? 'light' : 'dark';
  auth()->user()->update(['theme'=>$next]);
  return redirect()->back(fallback: route('admin.dashboard'))
   ->cookie('theme',$next,60*24*365,'/',null,$request->secure(),false,false,'lax');
 }
 /* No-JS sidebar toggle: plain link like theme. ?state=open|closed sets
    explicitly (layout renders the right target per breakpoint, since the
    server cannot know the viewport); no state flips the cookie. */
 public function toggleSidebar(Request $request) {
  $state = $request->query('state');
  if (!in_array($state,['open','closed'],true)) {
   $current = in_array($request->cookie('sidebar'),['open','closed'],true)
    ? $request->cookie('sidebar') : 'open';
   $state = $current === 'open' ? 'closed' : 'open';
  }
  return redirect()->back(fallback: route('admin.dashboard'))
   ->cookie('sidebar',$state,60*24*365,'/',null,$request->secure(),false,false,'lax');
 }
}
