<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
class Setting extends Model {
 protected $fillable = ['key','value'];
 public static function get(string $key, $default = null) {
  try {
   return Cache::rememberForever("setting.$key", fn () => static::where('key',$key)->value('value') ?? $default);
  } catch (\Throwable) { return $default; }
 }
 public static function set(string $key, $value): void {
  static::updateOrCreate(['key'=>$key], ['value'=>$value]);
  Cache::forget("setting.$key");
 }
 public static function allKeyed(): array { return static::pluck('value','key')->all(); }
}
