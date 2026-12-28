<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\HomepageDefaults;
use Illuminate\Http\Request;
class ServiceController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('homepage.view'),403);
  HomepageDefaults::ensureSeeded();
  return view('admin.homepage.services',['services'=>Service::orderBy('sort_order')->get()]);
 }
 public function create() {
  abort_unless(auth()->user()->can('homepage.create'),403);
  return view('admin.homepage.service-form',['service'=>new Service(['icon'=>'code','is_active'=>true])]);
 }
 public function store(Request $request) {
  abort_unless(auth()->user()->can('homepage.create'),403);
  Service::create($this->validated($request));
  return redirect()->route('admin.services.index')->with('success','Service created.');
 }
 public function edit(Service $service) {
  abort_unless(auth()->user()->can('homepage.edit'),403);
  return view('admin.homepage.service-form',['service'=>$service]);
 }
 public function update(Request $request, Service $service) {
  abort_unless(auth()->user()->can('homepage.edit'),403);
  $service->update($this->validated($request));
  return redirect()->route('admin.services.index')->with('success','Service updated.');
 }
 public function destroy(Service $service) {
  abort_unless(auth()->user()->can('homepage.delete'),403);
  $service->delete();
  return back()->with('success','Service deleted.');
 }
 private function validated(Request $request): array {
  $data=$request->validate(['icon'=>'required|in:'.implode(',',array_keys(Service::$icons)),
   'title'=>'required|string|max:160','description'=>'nullable|string|max:600',
   'sort_order'=>'nullable|integer|min:0','is_active'=>'nullable|boolean']);
  $data['is_active']=$request->boolean('is_active');
  return $data;
 }
}
