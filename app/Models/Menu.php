<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
class Menu extends Model {
 protected $fillable=['location','label','url','sort_order','is_active'];
 protected function casts(): array { return ['is_active'=>'boolean']; }
 public static function items(string $location) {
  try {
   if (!Schema::hasTable('menus')) return collect();
   return static::where('location',$location)->where('is_active',true)
    ->orderBy('sort_order')->get();
  } catch (\Throwable) { return collect(); }
 }
 public static function ensureDefaults(): void {
  try {
   if (!Schema::hasTable('menus') || static::count()>0) return;
   $main=[['Home','/'],['Services','/services'],['Blog','/blog'],['About','/about'],['Contact','/contact']];
   foreach ($main as $i=>[$l,$u]) static::create(['location'=>'main','label'=>$l,'url'=>$u,'sort_order'=>$i]);
   $blog=[['Featured','/blog#featured'],['Breaking','/blog#breaking'],['Most Read','/blog#most-read'],['Become a Writer','/become-a-writer']];
   foreach ($blog as $i=>[$l,$u]) static::create(['location'=>'blog','label'=>$l,'url'=>$u,'sort_order'=>$i]);
  } catch (\Throwable) {}
 }
}
