<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
class Post extends Model {
 use SoftDeletes;
 protected $fillable = ['title','slug','summary','content','category_id','subcategory_id','author_id',
  'featured_image','image_description','keywords','status','pageviews','published_at','is_slider','is_featured','is_breaking','is_recommended','scheduled_at'];
 protected function casts(): array { return ['published_at'=>'datetime','pageviews'=>'integer','is_slider'=>'boolean','is_featured'=>'boolean','is_breaking'=>'boolean','is_recommended'=>'boolean','scheduled_at'=>'datetime']; }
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
 public function comments() { return $this->hasMany(Comment::class)->orderBy('created_at'); }
 public function reactions() { return $this->hasMany(Reaction::class); }
 public function photos() { return $this->hasMany(PostPhoto::class)->orderBy('sort_order'); }
 public function scopePublished($q) { return $q->where('status','published'); }
 /** Auto-publish scheduled posts whose time has come. Returns count. */
 public static function publishDue(): int {
  try {
   if (!\Illuminate\Support\Facades\Schema::hasColumn('posts','scheduled_at')) return 0;
   return static::where('status','scheduled')->whereNotNull('scheduled_at')
    ->where('scheduled_at','<=',now())
    ->update(['status'=>'published','published_at'=>now()]);
  } catch (\Throwable) { return 0; }
 }
 public function imageUrl(): ?string {
  if (!$this->featured_image) return null;
  return str_starts_with($this->featured_image,'images/') || str_starts_with($this->featured_image,'http')
   ? (str_starts_with($this->featured_image,'http') ? $this->featured_image : asset($this->featured_image))
   : asset('storage/'.$this->featured_image);
 }
}
