<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WriterApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
class WriterApplicationController extends Controller {
 public function index(Request $request) {
  abort_unless(auth()->user()->can('writers.view'),403);
  $status=$request->query('status','pending');
  $q=WriterApplication::latest();
  if (in_array($status,['pending','approved','rejected'])) $q->where('status',$status);
  return view('admin.writer-applications.index',[
   'applications'=>$q->paginate(20)->withQueryString(),'status'=>$status,
   'counts'=>['pending'=>WriterApplication::where('status','pending')->count(),
    'approved'=>WriterApplication::where('status','approved')->count(),
    'rejected'=>WriterApplication::where('status','rejected')->count()],
  ]);
 }
 public function show(WriterApplication $application) {
  abort_unless(auth()->user()->can('writers.view'),403);
  return view('admin.writer-applications.show',compact('application'));
 }
 public function approve(Request $request, WriterApplication $application) {
  abort_unless(auth()->user()->can('writers.edit'),403);
  $existing=User::where('email',$application->email)->first();
  if ($existing) {
   $user=$existing;
   if (!$user->hasRole('Writer')) $user->assignRole('Writer');
   $user->update(['bio'=>$user->bio ?: $application->bio,
    'expertise'=>$user->expertise ?: $application->expertise,
    'social_links'=>$user->social_links ?: $application->social_links,'is_active'=>true]);
   $note='Existing account granted Writer role.';
  } else {
   Role::findOrCreate('Writer','web');
   $user=User::create(['name'=>$application->name,'email'=>$application->email,
    'password'=>Hash::make(Str::random(40)),'is_active'=>true,
    'bio'=>$application->bio,'expertise'=>$application->expertise,
    'social_links'=>$application->social_links]);
   $user->assignRole('Writer');
   // Set-password flow: send password reset link by email (logged if mail driver is log).
   try { Password::sendResetLink(['email'=>$user->email]); }
   catch (\Throwable $e) { Log::warning('Writer set-password email failed: '.$e->getMessage()); }
   $note='Writer account created. A set-password email was sent to '.$user->email.' (if mail is not configured on hosting, use Forgot Password on the login page).';
  }
  $application->update(['status'=>'approved','user_id'=>$user->id,
   'review_note'=>$request->input('review_note')]);
  return redirect()->route('admin.writer-applications.index',['status'=>'approved'])
   ->with('status',$note);
 }
 public function reject(Request $request, WriterApplication $application) {
  abort_unless(auth()->user()->can('writers.edit'),403);
  $application->update(['status'=>'rejected','review_note'=>$request->input('review_note')]);
  return redirect()->route('admin.writer-applications.index')
   ->with('status','Application rejected.');
 }
}
