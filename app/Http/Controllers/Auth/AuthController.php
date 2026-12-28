<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash, Password};
use Illuminate\Validation\Rules\Password as PasswordRule;
class AuthController extends Controller {
 public function showLogin() { return view('auth.login'); }
 public function login(Request $request) {
  $credentials = $request->validate(['email'=>['required','email'],'password'=>['required']]);
  if (!Auth::attempt($credentials, $request->boolean('remember'))) {
   return back()->withErrors(['email'=>'These credentials do not match our records.'])->onlyInput('email');
  }
  $user = Auth::user();
  if (!$user->is_active) { Auth::logout(); return back()->withErrors(['email'=>'Your account is deactivated. Contact an administrator.']); }
  $request->session()->regenerate();
  $user->forceFill(['last_login_at'=>now()])->save();
  ActivityLog::record('auth.login', $user->name.' signed in', $user);
  return redirect()->intended(route('admin.dashboard'));
 }
 public function logout(Request $request) {
  ActivityLog::record('auth.logout', auth()->user()?->name.' signed out');
  Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
  return redirect()->route('login');
 }
 public function showForgot() { return view('auth.forgot'); }
 public function forgot(Request $request) {
  $request->validate(['email'=>['required','email']]);
  Password::sendResetLink($request->only('email'));
  return back()->with('status','If that email exists, a password reset link has been sent.');
 }
 public function showReset(string $token) { return view('auth.reset', ['token'=>$token,'email'=>request('email')]); }
 public function reset(Request $request) {
  $request->validate(['token'=>['required'],'email'=>['required','email'],
   'password'=>['required','confirmed',PasswordRule::min(8)]]);
  $status = Password::reset($request->only('email','password','password_confirmation','token'),
   function ($user, $password) { $user->forceFill(['password'=>Hash::make($password)])->save(); });
  return $status === Password::PASSWORD_RESET
   ? redirect()->route('login')->with('status','Password reset. Please sign in.')
   : back()->withErrors(['email'=>__($status)]);
 }
}
