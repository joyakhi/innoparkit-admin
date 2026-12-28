<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
/**
 * Flattened shared-hosting deploy (public/ beside index.php, app under
 * /admin) has no usable public/storage symlink: admin/storage is the app
 * storage dir itself. Uploaded files live in storage/app/public, so serve
 * them through Laravel at /storage/{path} (asset('storage/...') URLs).
 * This is what makes ad/banner uploads (and every other upload) display
 * live; seeded images/... files are physical and never hit this route.
 */
class PublicStorageController extends Controller {
 public function show(string $path) {
  $path = ltrim(str_replace('\\','/',$path),'/');
  if ($path === '' || str_contains($path,'..') || str_contains($path,"\0")) abort(404);
  $ext = strtolower(pathinfo($path,PATHINFO_EXTENSION));
  $types = ['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','gif'=>'image/gif',
   'webp'=>'image/webp','svg'=>'image/svg+xml','avif'=>'image/avif','bmp'=>'image/bmp',
   'tiff'=>'image/tiff','tif'=>'image/tiff','heic'=>'image/heic','heif'=>'image/heif',
   'ico'=>'image/x-icon'];
  if (!isset($types[$ext])) abort(404);
  $disk = Storage::disk('public');
  if (!$disk->exists($path)) abort(404);
  return response($disk->get($path),200,[
   'Content-Type'=>$types[$ext],
   'Cache-Control'=>'public, max-age=604800, immutable',
   'X-Content-Type-Options'=>'nosniff',
  ]);
 }
}
