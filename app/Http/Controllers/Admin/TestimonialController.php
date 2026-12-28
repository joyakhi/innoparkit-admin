<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
class TestimonialController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('testimonials.view'),403);
  return view('admin.testimonials.index',['items'=>Testimonial::orderBy('sort_order')->get()]);
 }
 public function create() {
  abort_unless(auth()->user()->can('testimonials.create'),403);
  return view('admin.testimonials.form',['item'=>new Testimonial(['rating'=>5])]);
 }
 public function store(Request $request) {
  abort_unless(auth()->user()->can('testimonials.create'),403);
  Testimonial::create($this->validated($request));
  return redirect()->route('admin.testimonials.index')->with('success','Testimonial created.');
 }
 public function edit(Testimonial $testimonial) {
  abort_unless(auth()->user()->can('testimonials.edit'),403);
  return view('admin.testimonials.form',['item'=>$testimonial]);
 }
 public function update(Request $request, Testimonial $testimonial) {
  abort_unless(auth()->user()->can('testimonials.edit'),403);
  $testimonial->update($this->validated($request));
  return redirect()->route('admin.testimonials.index')->with('success','Testimonial updated.');
 }
 public function destroy(Testimonial $testimonial) {
  abort_unless(auth()->user()->can('testimonials.delete'),403);
  $testimonial->delete();
  return back()->with('success','Testimonial deleted.');
 }
 private function validated(Request $request): array {
  return $request->validate(['name'=>'required|string|max:120','role'=>'nullable|string|max:160',
   'quote'=>'required|string|max:1000','rating'=>'nullable|integer|min:1|max:5',
   'sort_order'=>'nullable|integer|min:0']);
 }
}
