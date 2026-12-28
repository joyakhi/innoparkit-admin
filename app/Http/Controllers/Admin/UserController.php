<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\{ActivityLog, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Hash};
use Spatie\Permission\Models\Role;
class UserController extends Controller {
 public function index(Request $request) {
  $this->authorize('viewAny', User::class);
  $users = User::with('roles')
   ->when($request->search, fn($q,$s)=>$q->where(fn($w)=>$w->where('name','like',"%$s%")->orWhere('email','like',"%$s%")))
   ->when($request->role, fn($q,$r)=>$q->role($r))
   ->when($request->filled('status'), fn($q)=>$q->where('is_active',$request->status==='active'))
   ->latest()->paginate(10)->withQueryString();
  return view('admin.users.index', ['users'=>$users,'roles'=>Role::all()]);
 }
 public function create() { $this->authorize('create',User::class); return view('admin.users.form',['user'=>new User,'roles'=>$this->assignableRoles()]); }
 public function store(UserRequest $request) {
  $this->authorize('create',User::class);
  $data = $request->validated(); $roles = $this->guardRoles($data['roles'] ?? []);
  $user = DB::transaction(function () use ($data,$roles,$request) {
   $u = User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>Hash::make($data['password']),
    'is_active'=>$request->boolean('is_active',true)]);
   $u->syncRoles($roles); return $u;
  });
  ActivityLog::record('users.created','Created user '.$user->email,$user);
  return redirect()->route('admin.users.index')->with('success','User created.');
 }
 public function show(User $user) { $this->authorize('view',$user); $user->load('roles','permissions'); return view('admin.users.show',compact('user')); }
 public function edit(User $user) { $this->authorize('update',$user); return view('admin.users.form',['user'=>$user,'roles'=>$this->assignableRoles()]); }
 public function update(UserRequest $request, User $user) {
  $this->authorize('update',$user);
  $data = $request->validated(); $roles = $this->guardRoles($data['roles'] ?? [], $user);
  DB::transaction(function () use ($data,$roles,$user,$request) {
   $user->fill(['name'=>$data['name'],'email'=>$data['email'],'is_active'=>$request->boolean('is_active')]);
   if (!empty($data['password'])) $user->password = Hash::make($data['password']);
   $user->save(); $user->syncRoles($roles);
  });
  ActivityLog::record('users.updated','Updated user '.$user->email,$user);
  return redirect()->route('admin.users.index')->with('success','User updated.');
 }
 public function destroy(User $user) {
  $this->authorize('delete',$user);
  ActivityLog::record('users.deleted','Deleted user '.$user->email,$user);
  $user->delete();
  return redirect()->route('admin.users.index')->with('success','User deleted.');
 }
 public function toggle(User $user) {
  $this->authorize('update',$user);
  if ($user->isSuperAdmin()) return back()->with('error','Super Admin cannot be deactivated.');
  $user->update(['is_active'=>!$user->is_active]);
  ActivityLog::record('users.toggled',($user->is_active?'Activated ':'Deactivated ').$user->email,$user);
  return back()->with('success','User status updated.');
 }
 public function bulk(Request $request) {
  $request->validate(['ids'=>['required','array'],'ids.*'=>['integer','exists:users,id'],'action'=>['required','in:activate,deactivate,delete']]);
  $count = 0;
  foreach (User::whereIn('id',$request->ids)->get() as $user) {
   if ($user->isSuperAdmin() || $user->id===auth()->id()) continue;
   match($request->action){ 'activate'=>$user->update(['is_active'=>true]),
    'deactivate'=>$user->update(['is_active'=>false]), 'delete'=>$user->delete() };
   $count++;
  }
  ActivityLog::record('users.bulk',"Bulk {$request->action} on $count users");
  return back()->with('success',"$count user(s) processed. Super Admin and yourself are always protected.");
 }
 private function assignableRoles() {
  return auth()->user()->isSuperAdmin() ? Role::all() : Role::where('name','!=','Super Admin')->get();
 }
 private function guardRoles(array $roles, ?User $target = null): array {
  // Nobody can grant Super Admin unless they are one; existing Super Admin keeps it.
  if (!auth()->user()->isSuperAdmin()) $roles = array_values(array_diff($roles,['Super Admin']));
  if ($target?->isSuperAdmin() && !in_array('Super Admin',$roles)) $roles[] = 'Super Admin';
  return $roles;
 }
}
