<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Category extends Model {
 protected $fillable = ['name','slug','parent_id','sort_order'];
 protected static function booted(): void {
  static::saving(fn ($c) => $c->slug = $c->slug ?: Str::slug($c->name));
 }
 public function parent() { return $this->belongsTo(Category::class,'parent_id'); }
 public function children() { return $this->hasMany(Category::class,'parent_id')->orderBy('sort_order')->orderBy('name'); }
 public function posts() { return $this->hasMany(Post::class); }
 public function scopeTopLevel($q) { return $q->whereNull('parent_id'); }
}
