<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\PortfolioItem;
use Illuminate\Http\Request;
class PortfolioController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('portfolio.view'),403);
  return view('admin.portfolio.index',['items'=>PortfolioItem::orderBy('sort_order')->get()]);
 }
 public function create() {
  abort_unless(auth()->user()->can('portfolio.create'),403);
  return view('admin.portfolio.form',['item'=>new PortfolioItem]);
 }
 public function store(Request $request) {
  abort_unless(auth()->user()->can('portfolio.create'),403);
  PortfolioItem::create($this->validated($request));
  return redirect()->route('admin.portfolio.index')->with('success','Portfolio item created.');
 }
 public function edit(PortfolioItem $portfolio) {
  abort_unless(auth()->user()->can('portfolio.edit'),403);
  return view('admin.portfolio.form',['item'=>$portfolio]);
 }
 public function update(Request $request, PortfolioItem $portfolio) {
  abort_unless(auth()->user()->can('portfolio.edit'),403);
  $portfolio->update($this->validated($request));
  return redirect()->route('admin.portfolio.index')->with('success','Portfolio item updated.');
 }
 public function destroy(PortfolioItem $portfolio) {
  abort_unless(auth()->user()->can('portfolio.delete'),403);
  $portfolio->delete();
  return back()->with('success','Portfolio item deleted.');
 }
 private function validated(Request $request): array {
  $data = $request->validate(['title'=>'required|string|max:200',
   'category'=>'required|in:Graphics,Video,Web,App','description'=>'nullable|string|max:1000',
   'url'=>'nullable|url|max:500','sort_order'=>'nullable|integer|min:0',
   'image'=>['nullable',new \App\Rules\AnyImage]]);
  if ($request->hasFile('image')) $data['image'] = \App\Services\ImageUpload::store($request->file('image'),'portfolio');
  else unset($data['image']);
  return $data;
 }
}
