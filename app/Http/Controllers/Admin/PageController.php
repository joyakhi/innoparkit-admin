<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PageController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('homepage.view'),403);
  return view('admin.pages.index',['pages'=>Page::orderBy('sort_order')->paginate(20)]);
 }
 public function create() {
  abort_unless(auth()->user()->can('homepage.create'),403);
  return view('admin.pages.form',['page'=>new Page(['is_published'=>true])]);
 }
 public function store(Request $request) {
  abort_unless(auth()->user()->can('homepage.create'),403);
  Page::create($this->data($request,new Page));
  return redirect()->route('admin.pages.index')->with('success','Page created.');
 }
 public function edit(Page $page) {
  abort_unless(auth()->user()->can('homepage.edit'),403);
  return view('admin.pages.form',compact('page'));
 }
 public function update(Request $request, Page $page) {
  abort_unless(auth()->user()->can('homepage.edit'),403);
  $page->update($this->data($request,$page));
  return redirect()->route('admin.pages.index')->with('success','Page updated.');
 }
 public function destroy(Page $page) {
  abort_unless(auth()->user()->can('homepage.delete'),403);
  $page->delete();
  return back()->with('success','Page deleted.');
 }
 private function data(Request $request, Page $page): array {
  $d=$request->validate(['title'=>'required|string|max:190',
   'slug'=>['nullable','string','max:190',Rule::unique('pages','slug')->ignore($page->id)],
   'content'=>'nullable|string','sort_order'=>'nullable|integer']);
  $d['is_published']=$request->boolean('is_published');
  $d['show_in_footer']=$request->boolean('show_in_footer');
  $d['sort_order']=(int)($d['sort_order'] ?? 0);
  return $d;
 }
}
