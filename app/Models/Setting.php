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
 public static function allKeyed(): array {
  // Secrets never leave the server in a settings array (frontend included).
  return static::whereNotIn('key',['gemini_api_key','cloudflare_api_token','smtp_password','recaptcha_secret_key',
   'social_login_facebook_secret','social_login_google_secret'])->pluck('value','key')->all();
 }
}
