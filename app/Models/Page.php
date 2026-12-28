<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Page extends Model {
 protected $fillable=['title','slug','content','is_published','show_in_footer','sort_order'];
 protected function casts(): array { return ['is_published'=>'boolean','show_in_footer'=>'boolean']; }
 protected static function booted(): void {
  static::saving(fn($p)=>$p->slug=Str::slug($p->slug ?: $p->title));
 }
}
