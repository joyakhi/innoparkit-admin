<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
class Widget extends Model {
 protected $fillable=['key','title','is_active','sort_order'];
 protected function casts(): array { return ['is_active'=>'boolean']; }
 public static array $defaults=[
  'categories'=>'Categories','popular'=>'Popular Posts','poll'=>'Poll',
  'newsletter'=>'Newsletter','tags'=>'Tags','writer_cta'=>'Become a Writer',
 ];
 public static function ensureDefaults(): void {
  try {
   if (!Schema::hasTable('widgets')) return;
   $i=0;
   foreach (self::$defaults as $k=>$t)
    static::firstOrCreate(['key'=>$k],['title'=>$t,'sort_order'=>$i++]);
  } catch (\Throwable) {}
 }
 public static function ordered() {
  static::ensureDefaults();
  try { return static::where('is_active',true)->orderBy('sort_order')->get(); }
  catch (\Throwable) { return collect(); }
 }
}
