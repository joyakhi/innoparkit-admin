<?php
namespace App\Services;
use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
/**
 * Joy: any type of image upload allowed.
 * Accepts jpg/jpeg/png/gif/webp/svg/avif/bmp/tiff/heic/heif (+ico for favicon).
 * Validates by MIME sniffing (finfo), not extension. 20MB limit.
 * Converts bmp/tiff/heic to webp/jpg when GD/Imagick can decode them;
 * otherwise stores the original so it still displays where supported.
 */
class ImageUpload {
 public const MAX_KB = 20480; // 20MB
 public static array $mimes = [
  'image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp',
  'image/svg+xml'=>'svg','image/avif'=>'avif','image/bmp'=>'bmp','image/x-ms-bmp'=>'bmp',
  'image/tiff'=>'tiff','image/heic'=>'heic','image/heif'=>'heif',
  'image/x-icon'=>'ico','image/vnd.microsoft.icon'=>'ico',
 ];
 public static function sniffMime(UploadedFile $file): ?string {
  $path = $file->getRealPath();
  if (!$path || !is_file($path)) return null;
  $mime = null;
  if (function_exists('finfo_open')) {
   $f = finfo_open(FILEINFO_MIME_TYPE);
   if ($f) { $mime = finfo_file($f,$path) ?: null; finfo_close($f); }
  }
  if (!$mime) $mime = mime_content_type($path) ?: null;
  // SVG often sniffs as text/xml or text/plain — verify content.
  if (in_array($mime,['text/xml','application/xml','text/plain','image/svg'],true)) {
   $head = file_get_contents($path,false,null,0,4096) ?: '';
   if (str_contains($head,'<svg')) return 'image/svg+xml';
  }
  // Some servers sniff avif/heic as octet-stream — check ISO-BMFF brand.
  if ($mime === 'application/octet-stream') {
   $head = file_get_contents($path,false,null,0,32) ?: '';
   if (str_contains($head,'ftypavif') || str_contains($head,'ftypavis')) return 'image/avif';
   if (preg_match('/ftyp(heic|heix|hevc|mif1|msf1)/',$head)) return 'image/heic';
   if (str_contains($head,'ftyp')) return 'image/heif';
  }
  return $mime;
 }
 public static function isAccepted(UploadedFile $file): bool {
  if (!$file->isValid() || $file->getSize() > self::MAX_KB*1024) return false;
  $mime = self::sniffMime($file);
  return $mime !== null && isset(self::$mimes[$mime]);
 }
 /** Store file, convert when useful, register in media gallery. Returns stored path. */
 public static function store(UploadedFile $file, string $folder='uploads', ?string $caption=null): string {
  $mime = self::sniffMime($file);
  $ext = self::$mimes[$mime] ?? strtolower($file->getClientOriginalExtension() ?: 'jpg');
  $name = Str::slug(pathinfo($file->getClientOriginalName(),PATHINFO_FILENAME)) ?: 'image';
  $base = $folder.'/'.date('Y/m').'/'.$name.'-'.Str::random(8);
  $contents = file_get_contents($file->getRealPath());
  if ($mime === 'image/svg+xml') $contents = self::sanitizeSvg($contents);
  // Convert bmp/tiff/heic/heif to webp (or jpg) if a decoder is available.
  if (in_array($ext,['bmp','tiff','heic','heif'],true)) {
   $converted = self::convertToWebp($file->getRealPath(), $ext);
   if ($converted) { $contents = $converted; $ext = 'webp'; $mime = 'image/webp'; }
  }
  $path = $base.'.'.$ext;
  Storage::disk('public')->put($path,$contents);
  try {
   Media::firstOrCreate(['path'=>$path],[
    'name'=>$file->getClientOriginalName(),'mime'=>$mime,
    'size'=>strlen($contents),'caption'=>$caption]);
  } catch (\Throwable) {}
  return $path;
 }
 private static function convertToWebp(string $path, string $ext): ?string {
  // Imagick handles tiff/heic where the delegate exists.
  if (extension_loaded('imagick')) {
   try {
    $im = new \Imagick($path);
    $im->setImageFormat(function_exists('imagewebp') ? 'webp' : 'jpeg');
    $blob = $im->getImageBlob(); $im->clear();
    if ($blob) return $blob;
   } catch (\Throwable) {}
  }
  // GD handles bmp.
  if ($ext === 'bmp' && function_exists('imagecreatefrombmp')) {
   $img = @imagecreatefrombmp($path);
   if ($img) {
    ob_start();
    function_exists('imagewebp') ? imagewebp($img,null,88) : imagejpeg($img,null,88);
    $blob = ob_get_clean(); imagedestroy($img);
    if ($blob) return $blob;
   }
  }
  return null; // store original; browsers that support it will display it
 }
 private static function sanitizeSvg(string $svg): string {
  $svg = preg_replace('#<script\b[^>]*>.*?</script>#is','',$svg);
  $svg = preg_replace('#\son\w+\s*=\s*("[^"]*"|\'[^\']*\')#i','',$svg);
  $svg = preg_replace('#(href|xlink:href)\s*=\s*(["\'])\s*javascript:[^"\']*\2#i','$1=$2#$2',$svg);
  return $svg;
 }
}
