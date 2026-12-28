<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Tag extends Model {
 protected $fillable = ['name','slug'];
 protected static function booted(): void {
  static::saving(fn ($t) => $t->slug = $t->slug ?: Str::slug($t->name));
 }
 public function posts() { return $this->belongsToMany(Post::class); }
}
