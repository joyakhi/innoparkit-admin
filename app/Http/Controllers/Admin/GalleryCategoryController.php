<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class GalleryCategoryController extends Controller {
 public function index(){ abort_unless(auth()->user()->can('gallery-categories.view'),403);
  return view('admin.albums.categories',['categories'=>GalleryCategory::withCount('albums')->orderBy('name')->get()]); }
 public function store(Request $request){ abort_unless(auth()->user()->can('gallery-categories.create'),403);
  $d=$request->validate(['name'=>'required|string|max:120']);
  GalleryCategory::create(['name'=>$d['name'],'slug'=>Str::slug($d['name']).'-'.Str::lower(Str::random(5))]);
  return back()->with('success','Gallery category created.'); }
 public function update(Request $request,GalleryCategory $galleryCategory){ abort_unless(auth()->user()->can('gallery-categories.edit'),403);
  $d=$request->validate(['name'=>'required|string|max:120']); $galleryCategory->update($d);
  return back()->with('success','Gallery category updated.'); }
 public function destroy(GalleryCategory $galleryCategory){ abort_unless(auth()->user()->can('gallery-categories.delete'),403);
  $galleryCategory->delete(); return back()->with('success','Gallery category deleted.'); }
}
