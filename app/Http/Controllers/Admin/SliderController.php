<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Support\HomepageDefaults;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class SliderController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('homepage.view'),403);
  HomepageDefaults::ensureSeeded();
  return view('admin.homepage.sliders',['slides'=>Slider::orderBy('sort_order')->get()]);
 }
 public function create() {
  abort_unless(auth()->user()->can('homepage.create'),403);
  return view('admin.homepage.slider-form',['slide'=>new Slider(['theme'=>'navy','is_active'=>true,
   'cta1_text'=>'Start Your Project →','cta1_link'=>'/contact','cta2_text'=>'Explore Services','cta2_link'=>'/services'])]);
 }
 public function store(Request $request) {
  abort_unless(auth()->user()->can('homepage.create'),403);
  Slider::create($this->validated($request));
  return redirect()->route('admin.sliders.index')->with('success','Slide created.');
 }
 public function edit(Slider $slider) {
  abort_unless(auth()->user()->can('homepage.edit'),403);
  return view('admin.homepage.slider-form',['slide'=>$slider]);
 }
 public function update(Request $request, Slider $slider) {
  abort_unless(auth()->user()->can('homepage.edit'),403);
  $data=$this->validated($request);
  if ($request->boolean('remove_image')) {
   if ($slider->image && !str_starts_with($slider->image,'images/')) Storage::disk('public')->delete($slider->image);
   $data['image']=null;
  }
  $slider->update($data);
  return redirect()->route('admin.sliders.index')->with('success','Slide updated.');
 }
 public function destroy(Slider $slider) {
  abort_unless(auth()->user()->can('homepage.delete'),403);
  $slider->delete();
  return back()->with('success','Slide deleted.');
 }
 private function validated(Request $request): array {
  $data=$request->validate([
   'badge'=>'nullable|string|max:120','headline'=>'required|string|max:220',
   'description'=>'nullable|string|max:600',
   'cta1_text'=>'nullable|string|max:80','cta1_link'=>'nullable|string|max:500',
   'cta2_text'=>'nullable|string|max:80','cta2_link'=>'nullable|string|max:500',
   'theme'=>'required|in:'.implode(',',array_keys(Slider::$themes)),
   'sort_order'=>'nullable|integer|min:0','is_active'=>'nullable|boolean',
   'image'=>['nullable',new \App\Rules\AnyImage]]);
  $data['is_active']=$request->boolean('is_active');
  if ($request->hasFile('image')) $data['image']=\App\Services\ImageUpload::store($request->file('image'),'sliders');
  else unset($data['image']);
  return $data;
 }
}
