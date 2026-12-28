<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
class NavigationController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('navigation.view'),403);
  Menu::ensureDefaults();
  return view('admin.navigation.index',[
   'main'=>Menu::where('location','main')->orderBy('sort_order')->get(),
   'blog'=>Menu::where('location','blog')->orderBy('sort_order')->get()]);
 }
 public function store(Request $request) {
  abort_unless(auth()->user()->can('navigation.edit'),403);
  $d=$request->validate(['location'=>'required|in:main,blog','label'=>'required|string|max:80',
   'url'=>'required|string|max:500','sort_order'=>'nullable|integer']);
  Menu::create($d+['is_active'=>true]);
  return back()->with('success','Menu item added.');
 }
 public function update(Request $request) {
  abort_unless(auth()->user()->can('navigation.edit'),403);
  foreach ((array)$request->input('items',[]) as $id=>$row) {
   $m=Menu::find((int)$id); if (!$m) continue;
   $m->update(['label'=>$row['label'] ?? $m->label,'url'=>$row['url'] ?? $m->url,
    'sort_order'=>(int)($row['sort_order'] ?? $m->sort_order),
    'is_active'=>!empty($row['is_active'])]);
  }
  return back()->with('success','Navigation saved.');
 }
 public function destroy(Menu $menu) {
  abort_unless(auth()->user()->can('navigation.edit'),403);
  $menu->delete();
  return back()->with('success','Menu item removed.');
 }
}
