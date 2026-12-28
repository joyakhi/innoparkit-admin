<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class CategoryController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('categories.view'),403);
  $categories = Category::topLevel()->with(['children'=>fn($q)=>$q->withCount('posts')])
   ->withCount('posts')->orderBy('sort_order')->get();
  return view('admin.categories.index',compact('categories'));
 }
 public function create() {
  abort_unless(auth()->user()->can('categories.create'),403);
  return view('admin.categories.form',['category'=>new Category,
   'parents'=>Category::topLevel()->orderBy('sort_order')->get()]);
 }
 public function store(Request $request) {
  abort_unless(auth()->user()->can('categories.create'),403);
  Category::create($this->validated($request,new Category));
  return redirect()->route('admin.categories.index')->with('success','Category created.');
 }
 public function edit(Category $category) {
  abort_unless(auth()->user()->can('categories.edit'),403);
  return view('admin.categories.form',['category'=>$category,
   'parents'=>Category::topLevel()->where('id','!=',$category->id)->orderBy('sort_order')->get()]);
 }
 public function update(Request $request, Category $category) {
  abort_unless(auth()->user()->can('categories.edit'),403);
  $category->update($this->validated($request,$category));
  return redirect()->route('admin.categories.index')->with('success','Category updated.');
 }
 public function destroy(Category $category) {
  abort_unless(auth()->user()->can('categories.delete'),403);
  $category->delete();
  return back()->with('success','Category deleted.');
 }
 private function validated(Request $request, Category $category): array {
  return $request->validate([
   'name'=>'required|string|max:120',
   'slug'=>['nullable','string','max:120',Rule::unique('categories','slug')->ignore($category->id)],
   'parent_id'=>'nullable|exists:categories,id',
   'sort_order'=>'nullable|integer|min:0',
  ]);
 }
}
