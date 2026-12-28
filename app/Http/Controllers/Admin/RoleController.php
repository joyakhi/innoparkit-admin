<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\RoleRequest;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\{Permission, Role};
class RoleController extends Controller {
 public function index(Request $request) {
  $this->authorize('viewAny', Role::class);
  $roles = Role::withCount(['users','permissions'])
   ->when($request->search, fn($q,$s)=>$q->where('name','like',"%$s%"))
   ->orderBy('name')->paginate(10)->withQueryString();
  return view('admin.roles.index', compact('roles'));
 }
 public function create() { $this->authorize('create',Role::class); return view('admin.roles.form',['role'=>new Role,'grouped'=>$this->grouped()]); }
 public function store(RoleRequest $request) {
  $this->authorize('create',Role::class);
  $role = DB::transaction(function () use ($request) {
   $r = Role::create(['name'=>$request->name]);
   $r->syncPermissions($this->guardPermissions($request->permissions ?? [])); return $r;
  });
  ActivityLog::record('roles.created','Created role '.$role->name,$role);
  return redirect()->route('admin.roles.index')->with('success','Role created.');
 }
 public function show(Role $role) { $this->authorize('view',$role); $role->load('permissions','users'); return view('admin.roles.show',compact('role')); }
 public function edit(Role $role) { $this->authorize('update',$role); return view('admin.roles.form',['role'=>$role,'grouped'=>$this->grouped()]); }
 public function update(RoleRequest $request, Role $role) {
  $this->authorize('update',$role);
  DB::transaction(function () use ($request,$role) {
   if ($role->name !== 'Super Admin') $role->update(['name'=>$request->name]);
   // Super Admin always keeps every permission, whatever was submitted.
   $role->syncPermissions($role->name==='Super Admin' ? Permission::all() : $this->guardPermissions($request->permissions ?? []));
  });
  ActivityLog::record('roles.updated','Updated role '.$role->name,$role);
  return redirect()->route('admin.roles.index')->with('success','Role updated.');
 }
 public function destroy(Role $role) {
  $this->authorize('delete',$role);
  ActivityLog::record('roles.deleted','Deleted role '.$role->name,$role);
  $role->delete();
  return redirect()->route('admin.roles.index')->with('success','Role deleted.');
 }
 private function grouped() { return Permission::orderBy('name')->get()->groupBy(fn($p)=>strtok($p->name,'.')); }
 private function guardPermissions(array $permissions): array {
  if (auth()->user()->isSuperAdmin()) return $permissions;
  return array_values(array_intersect($permissions, auth()->user()->getAllPermissions()->pluck('name')->all()));
 }
}
