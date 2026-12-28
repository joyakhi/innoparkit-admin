<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Widget;
use Illuminate\Http\Request;
class WidgetController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('homepage.view'),403);
  Widget::ensureDefaults();
  return view('admin.widgets.index',['widgets'=>Widget::orderBy('sort_order')->get()]);
 }
 public function update(Request $request) {
  abort_unless(auth()->user()->can('homepage.edit'),403);
  foreach ((array)$request->input('widgets',[]) as $id=>$row) {
   $w=Widget::find((int)$id); if (!$w) continue;
   $w->update(['title'=>$row['title'] ?? $w->title,
    'sort_order'=>(int)($row['sort_order'] ?? $w->sort_order),
    'is_active'=>!empty($row['is_active'])]);
  }
  return back()->with('success','Widgets saved. Blog sidebar updated.');
 }
}
