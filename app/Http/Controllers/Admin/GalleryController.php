<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Rules\AnyImage;
use App\Services\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class GalleryController extends Controller {
 public function index(Request $request) {
  abort_unless(auth()->user()->can('gallery.view'),403);
  Media::syncExisting();
  $items = Media::when($request->search,fn($q,$s)=>$q->where('name','like',"%$s%")->orWhere('path','like',"%$s%")->orWhere('caption','like',"%$s%"))
   ->latest()->paginate(48)->withQueryString();
  return view('admin.gallery.index',compact('items'));
 }
 /** JSON for the media picker modal in post write. */
 public function picker(Request $request) {
  abort_unless(auth()->user()->can('gallery.view'),403);
  Media::syncExisting();
  $items = Media::when($request->search,fn($q,$s)=>$q->where('name','like',"%$s%")->orWhere('path','like',"%$s%")->orWhere('caption','like',"%$s%"))
   ->latest()->take(120)->get()
   ->map(fn($m)=>['id'=>$m->id,'path'=>$m->path,'url'=>$m->url(),'name'=>$m->name,'caption'=>$m->caption]);
  return response()->json(['items'=>$items]);
 }
 public function store(Request $request) {
  abort_unless(auth()->user()->can('gallery.create'),403);
  $request->validate(['image'=>['required',new AnyImage],'caption'=>'nullable|string|max:255']);
  $path = ImageUpload::store($request->file('image'),'gallery',$request->caption);
  $media = Media::where('path',$path)->first();
  if ($request->expectsJson())
   return response()->json(['item'=>['id'=>$media?->id,'path'=>$path,
    'url'=>$media?->url() ?? asset('storage/'.$path),'name'=>$media?->name,'caption'=>$media?->caption]]);
  return back()->with('success','Image uploaded to gallery.');
 }
 public function destroy(Media $media) {
  abort_unless(auth()->user()->can('gallery.delete'),403);
  if ($media->path && !str_starts_with($media->path,'images/')) Storage::disk('public')->delete($media->path);
  $media->delete();
  return back()->with('success','Image deleted from gallery.');
 }
}
