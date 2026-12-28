<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
class Media extends Model {
 protected $fillable=['path','name','mime','size','caption','album_id'];
 public function url(): string {
  return str_starts_with($this->path,'images/')||str_starts_with($this->path,'http')
   ? (str_starts_with($this->path,'http')?$this->path:asset($this->path))
   : asset('storage/'.$this->path);
 }
 /** Register previously used images (posts, portfolio, sliders, seeded) into gallery. */
 public static function syncExisting(): void {
  try {
   if (!Schema::hasTable('media')) return;
   $paths = collect();
   if (Schema::hasTable('posts')) $paths = $paths->merge(Post::whereNotNull('featured_image')->pluck('featured_image'));
   if (Schema::hasTable('post_photos')) $paths = $paths->merge(PostPhoto::pluck('path'));
   if (Schema::hasTable('portfolio_items')) $paths = $paths->merge(PortfolioItem::whereNotNull('image')->pluck('image'));
   if (Schema::hasTable('sliders')) $paths = $paths->merge(Slider::whereNotNull('image')->pluck('image'));
   foreach ($paths->filter()->unique() as $path)
    static::firstOrCreate(['path'=>$path],['name'=>basename($path)]);
  } catch (\Throwable) {}
 }
}
