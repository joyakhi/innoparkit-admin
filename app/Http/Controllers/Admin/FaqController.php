<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Support\HomepageDefaults;
use Illuminate\Http\Request;
class FaqController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('homepage.view'),403);
  HomepageDefaults::ensureSeeded();
  return view('admin.homepage.faqs',['faqs'=>Faq::orderBy('sort_order')->get()]);
 }
 public function create() {
  abort_unless(auth()->user()->can('homepage.create'),403);
  return view('admin.homepage.faq-form',['faq'=>new Faq(['is_active'=>true])]);
 }
 public function store(Request $request) {
  abort_unless(auth()->user()->can('homepage.create'),403);
  Faq::create($this->validated($request));
  return redirect()->route('admin.faqs.index')->with('success','FAQ created.');
 }
 public function edit(Faq $faq) {
  abort_unless(auth()->user()->can('homepage.edit'),403);
  return view('admin.homepage.faq-form',['faq'=>$faq]);
 }
 public function update(Request $request, Faq $faq) {
  abort_unless(auth()->user()->can('homepage.edit'),403);
  $faq->update($this->validated($request));
  return redirect()->route('admin.faqs.index')->with('success','FAQ updated.');
 }
 public function destroy(Faq $faq) {
  abort_unless(auth()->user()->can('homepage.delete'),403);
  $faq->delete();
  return back()->with('success','FAQ deleted.');
 }
 private function validated(Request $request): array {
  $data=$request->validate(['question'=>'required|string|max:300','answer'=>'required|string|max:2000',
   'sort_order'=>'nullable|integer|min:0','is_active'=>'nullable|boolean']);
  $data['is_active']=$request->boolean('is_active');
  return $data;
 }
}
