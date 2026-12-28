<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdSpace extends Model {
 protected $fillable = ['key','name','sort_order',
  'desktop_width','desktop_height','desktop_code','desktop_url','desktop_image',
  'mobile_width','mobile_height','mobile_code','mobile_url','mobile_image'];
 public static array $spaces = [
  'header'=>['Header',728,90,468,60],
  'index-top'=>['Index (Top)',728,90,320,100],
  'index-bottom'=>['Index (Bottom)',728,90,320,100],
  'post-details-top'=>['Post Details (Top)',728,90,320,100],
  'post-details-bottom'=>['Post Details (Bottom)',728,90,320,100],
  'posts-top'=>['Posts (Top)',728,90,320,100],
  'posts-bottom'=>['Posts (Bottom)',728,90,320,100],
  'sidebar-1'=>['Sidebar-1',300,250,300,250],
  'sidebar-2'=>['Sidebar-2',300,600,300,250],
  'in-article-1'=>['In-Article-1',728,90,320,100],
  'in-article-2'=>['In-Article-2',728,90,320,100],
 ];
 public static function byKey(string $key): ?self {
  return static::where('key',$key)->first();
 }
 /** URL for a stored ad image: seeded images/... are physical files,
  *  uploads (ads/...) are served by the public-storage route. */
 public static function imageUrl(?string $image): ?string {
  if (!$image) return null;
  if (preg_match('#^https?://#i',$image)) return $image;
  $image = ltrim($image,'/');
  if (str_starts_with($image,'images/')) return asset($image);
  if (str_starts_with($image,'storage/')) $image = substr($image,8);
  return asset('storage/'.$image);
 }
 public function bannerHtml(string $device): string {
  $code = trim((string) $this->{$device.'_code'});
  if ($code !== '') return $code;
  $image = $this->{$device.'_image'}; $url = $this->{$device.'_url'};
  if (!$image) return '';
  $src = static::imageUrl($image);
  $w = (int) $this->{$device.'_width'}; $h = (int) $this->{$device.'_height'};
  // Configured Ad Size is a maximum, never a forced crop: the image
  // scales down to fit the screen/container keeping its full aspect.
  $style = 'display:block;margin:0 auto;max-width:'.($w ? 'min(100%,'.$w.'px)' : '100%')
   .';width:auto;height:auto;object-fit:contain'
   .($h ? ';max-height:'.$h.'px' : '');
  $img = '<img src="'.e($src).'" alt="'.e($this->name).'" style="'.$style.'"'
   .($w ? ' width="'.$w.'"' : '').($h ? ' height="'.$h.'"' : '').' loading="lazy">';
  return $url ? '<a href="'.e($url).'" target="_blank" rel="sponsored nofollow noopener" style="display:inline-block;max-width:100%;line-height:0">'.$img.'</a>' : $img;
 }
 public function hasAd(): bool {
  return trim((string)$this->desktop_code) !== '' || trim((string)$this->mobile_code) !== ''
   || $this->desktop_image || $this->mobile_image;
 }
}
