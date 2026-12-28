<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Album,GalleryCategory,Media};
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class AlbumController extends Controller {
 public function index(){ abort_unless(auth()->user()->can('albums.view'),403);
  return view('admin.albums.index',['albums'=>Album::with('category')->withCount('media')->latest()->paginate(24),
   'categories'=>GalleryCategory::orderBy('name')->get()]); }
 public function store(Request $request){ abort_unless(auth()->user()->can('albums.create'),403);
  $d=$request->validate(['name'=>'required|string|max:120','description'=>'nullable|string|max:500','gallery_category_id'=>'nullable|exists:gallery_categories,id']);
  $d['slug']=Str::slug($d['name']).'-'.Str::lower(Str::random(5)); Album::create($d);
  return back()->with('success','Album created.'); }
 public function show(Album $album){ abort_unless(auth()->user()->can('albums.view'),403);
  return view('admin.albums.show',['album'=>$album->load('category'),'items'=>$album->media()->latest()->paginate(48),
   'unassigned'=>Media::whereNull('album_id')->latest()->take(60)->get()]); }
 public function update(Request $request,Album $album){ abort_unless(auth()->user()->can('albums.edit'),403);
  $d=$request->validate(['name'=>'required|string|max:120','description'=>'nullable|string|max:500','gallery_category_id'=>'nullable|exists:gallery_categories,id']);
  $album->update($d); return back()->with('success','Album updated.'); }
 public function destroy(Album $album){ abort_unless(auth()->user()->can('albums.delete'),403);
  $album->media()->update(['album_id'=>null]); $album->delete();
  return redirect()->route('admin.albums.index')->with('success','Album deleted, images kept in gallery.'); }
 public function attach(Request $request,Album $album){ abort_unless(auth()->user()->can('albums.edit'),403);
  $d=$request->validate(['media_id'=>'required|exists:media,id']);
  Media::whereKey($d['media_id'])->update(['album_id'=>$album->id]);
  return back()->with('success','Image added to album.'); }
}
