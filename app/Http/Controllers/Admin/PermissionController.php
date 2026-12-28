<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionRequest;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\{Permission, Role};
class PermissionController extends Controller {
 public function index(Request $request) {
  $this->authorize('viewAny', Permission::class);
  $permissions = Permission::withCount('roles')
   ->when($request->search, fn($q,$s)=>$q->where('name','like',"%$s%"))
   ->when($request->module, fn($q,$m)=>$q->where('name','like',"$m.%"))
   ->orderBy('name')->paginate(20)->withQueryString();
  $modules = Permission::all()->map(fn($p)=>strtok($p->name,'.'))->unique()->sort()->values();
  return view('admin.permissions.index', compact('permissions','modules'));
 }
 public function create() { $this->authorize('create',Permission::class); return view('admin.permissions.form',['permission'=>new Permission]); }
 public function store(PermissionRequest $request) {
  $this->authorize('create',Permission::class);
  $p = DB::transaction(function () use ($request) {
   $p = Permission::create(['name'=>$request->name]);
   Role::findByName('Super Admin')->givePermissionTo($p); return $p;
  });
  ActivityLog::record('permissions.created','Created permission '.$p->name,$p);
  return redirect()->route('admin.permissions.index')->with('success','Permission created and granted to Super Admin.');
 }
 public function edit(Permission $permission) { $this->authorize('update',$permission); return view('admin.permissions.form',compact('permission')); }
 public function update(PermissionRequest $request, Permission $permission) {
  $this->authorize('update',$permission);
  $permission->update(['name'=>$request->name]);
  ActivityLog::record('permissions.updated','Updated permission '.$permission->name,$permission);
  return redirect()->route('admin.permissions.index')->with('success','Permission updated.');
 }
 public function destroy(Permission $permission) {
  $this->authorize('delete',$permission);
  ActivityLog::record('permissions.deleted','Deleted permission '.$permission->name,$permission);
  $permission->delete();
  return redirect()->route('admin.permissions.index')->with('success','Permission deleted.');
 }
}
