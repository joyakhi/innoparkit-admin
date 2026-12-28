<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Post extends Model {
 protected $fillable = ['title','slug','summary','content','category_id','subcategory_id','author_id',
  'featured_image','image_description','keywords','status','pageviews','published_at'];
 protected function casts(): array { return ['published_at'=>'datetime','pageviews'=>'integer']; }
 protected static function booted(): void {
  static::saving(function ($p) {
   $p->slug = Str::slug($p->slug ?: $p->title);
   if ($p->status === 'published' && !$p->published_at) $p->published_at = now();
  });
 }
 public function category() { return $this->belongsTo(Category::class); }
 public function subcategory() { return $this->belongsTo(Category::class,'subcategory_id'); }
 public function author() { return $this->belongsTo(User::class,'author_id'); }
 public function tags() { return $this->belongsToMany(Tag::class); }
 public function scopePublished($q) { return $q->where('status','published'); }
 public function imageUrl(): ?string {
  if (!$this->featured_image) return null;
  return str_starts_with($this->featured_image,'images/') || str_starts_with($this->featured_image,'http')
   ? (str_starts_with($this->featured_image,'http') ? $this->featured_image : asset($this->featured_image))
   : asset('storage/'.$this->featured_image);
 }
}
