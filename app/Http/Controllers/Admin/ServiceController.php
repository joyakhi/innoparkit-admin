<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\HomepageDefaults;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
class ServiceController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('services.view'),403);
  HomepageDefaults::ensureSeeded();
  return view('admin.homepage.services',['services'=>Service::orderBy('sort_order')->get()]);
 }
 public function create() {
  abort_unless(auth()->user()->can('services.create'),403);
  return view('admin.homepage.service-form',['service'=>new Service(['icon'=>'code','is_active'=>true])]);
 }
 public function store(Request $request) {
  abort_unless(auth()->user()->can('services.create'),403);
  Service::create($this->validated($request));
  return redirect()->route('admin.services.index')->with('success','Service created.');
 }
 public function edit(Service $service) {
  abort_unless(auth()->user()->can('services.edit'),403);
  return view('admin.homepage.service-form',['service'=>$service]);
 }
 public function update(Request $request, Service $service) {
  abort_unless(auth()->user()->can('services.edit'),403);
  $service->update($this->validated($request,$service));
  return redirect()->route('admin.services.index')->with('success','Service updated.');
 }
 public function destroy(Service $service) {
  abort_unless(auth()->user()->can('services.delete'),403);
  $service->delete();
  return back()->with('success','Service deleted.');
 }
 private function validated(Request $request, ?Service $service=null): array {
  $data=$request->validate(['icon'=>'required|in:'.implode(',',array_keys(Service::$icons)),
   'title'=>'required|string|max:160',
   'slug'=>['nullable','string','max:180','regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
    Rule::unique('services','slug')->ignore($service?->id)],
   'description'=>'nullable|string|max:600',
   'content'=>'nullable|string|max:60000',
   'features'=>'nullable|string|max:4000',
   'price_from'=>'nullable|string|max:80',
   'image'=>['nullable',new \App\Rules\AnyImage],
   'remove_image'=>'nullable|boolean',
   'cta_text'=>'nullable|string|max:80','cta_link'=>'nullable|string|max:300',
   'seo_title'=>'nullable|string|max:180','seo_description'=>'nullable|string|max:320',
   'sort_order'=>'nullable|integer|min:0','is_active'=>'nullable|boolean']);
  $data['is_active']=$request->boolean('is_active');
  $data['features']=array_values(array_filter(array_map('trim',
   preg_split('/\r?\n/', (string)($data['features'] ?? '')))));
  if ($request->hasFile('image'))
   $data['image']=\App\Services\ImageUpload::store($request->file('image'),'services');
  elseif ($request->boolean('remove_image')) {
   if ($service?->image) Storage::disk('public')->delete($service->image);
   $data['image']=null;
  } else unset($data['image']);
  unset($data['remove_image']);
  return $data;
 }
}
