<?php
namespace App\Services;
use App\Models\{Media, Setting};
use Illuminate\Support\Facades\{Cache, Crypt, Http, Storage};
use Illuminate\Support\Str;
/**
 * Gemini image generation (Nano Banana), server-side only.
 * The API key lives encrypted in settings (Settings -> AI tab) and is
 * never sent to the browser. Free key: https://aistudio.google.com/apikey
 */
class GeminiImage {
 public const DEFAULT_MODEL = 'gemini-2.5-flash-image';
 public const ASPECTS = ['16:9','1:1','4:3','3:4','3:2','2:3','9:16','21:9','5:4','4:5'];
 public const SIZES = ['1K','2K','4K'];

 public static function apiKey(): ?string {
  $stored = Setting::get('gemini_api_key');
  if ($stored) {
   try { $key = Crypt::decryptString($stored); }
   catch (\Throwable) { $key = null; } // APP_KEY changed: treat as no key
   if ($key) return $key;
  }
  return env('GEMINI_API_KEY') ?: null;
 }
 public static function hasKey(): bool { return (bool) static::apiKey(); }
 public static function model(): string {
  $m = trim((string) Setting::get('gemini_image_model', ''));
  return preg_match('/^[A-Za-z0-9._-]+$/', $m) ? $m : self::DEFAULT_MODEL;
 }
 public static function saveKey(string $key): void {
  Setting::set('gemini_api_key', Crypt::encryptString(trim($key)));
 }
 public static function clearKey(): void {
  Setting::where('key','gemini_api_key')->delete();
  \Illuminate\Support\Facades\Cache::forget('setting.gemini_api_key');
 }

 public static function enabled(): bool { return Setting::get('ai_image_enabled','1') !== '0'; }
 public static function guestAllowed(): bool { return static::enabled() && Setting::get('ai_image_guest_allowed','0') === '1'; }
 public static function dailyLimit(): int { return max(0,(int) Setting::get('ai_image_daily_limit','20')); } // 0 = unlimited
 public static function usedToday(string $who): int {
  return (int) Cache::get('ai-image-used:'.date('Y-m-d').':'.$who, 0);
 }
 public static function limitReached(string $who): bool {
  $limit = static::dailyLimit();
  return $limit > 0 && static::usedToday($who) >= $limit;
 }
 public static function recordUse(string $who): void {
  $k = 'ai-image-used:'.date('Y-m-d').':'.$who;
  Cache::put($k, static::usedToday($who) + 1, now()->endOfDay());
 }

 /** Generate one image, save to gallery storage, return the Media row. */
 public static function generate(string $prompt, string $aspect = '16:9', string $size = '1K'): Media {
  $key = static::apiKey();
  if (!$key) throw new \RuntimeException('No Gemini API key saved yet. Add your free key in Settings → AI, then try again.');
  $aspect = in_array($aspect, self::ASPECTS, true) ? $aspect : '16:9';
  $size = in_array($size, self::SIZES, true) ? $size : '1K';
  $url = 'https://generativelanguage.googleapis.com/v1beta/models/'.static::model().':generateContent';
  $payload = fn (bool $withSize) => [
   'contents' => [['parts' => [['text' => $prompt]]]],
   'generationConfig' => [
    'responseModalities' => ['IMAGE'],
    'imageConfig' => array_filter([
     'aspectRatio' => $aspect,
     'imageSize' => $withSize ? $size : null,
    ]),
   ],
  ];
  try {
   $response = Http::withHeaders(['x-goog-api-key' => $key])
    ->timeout(120)->acceptJson()->post($url, $payload(true));
   // Older image models reject imageSize; retry once without it.
   if ($response->status() === 400 && str_contains(strtolower($response->body()), 'imagesize'))
    $response = Http::withHeaders(['x-goog-api-key' => $key])
     ->timeout(120)->acceptJson()->post($url, $payload(false));
  } catch (\Throwable) {
   throw new \RuntimeException('Could not reach the Gemini API. Check the server internet connection and try again.');
  }
  if (!$response->successful()) {
   $msg = (string) data_get($response->json(), 'error.message', '');
   $msg = str_replace($key, '•••', $msg);
   throw new \RuntimeException(match (true) {
    in_array($response->status(), [401,403], true) => 'Gemini rejected the API key. Check the key in Settings → AI (free key: aistudio.google.com/apikey).',
    $response->status() === 429 => 'Gemini free quota reached for now. Wait a little and try again.',
    $response->status() === 400 => 'Gemini could not generate from that prompt'.($msg ? ": $msg" : '. Try rewording it.'),
    default => 'Gemini API error ('.$response->status().')'.($msg ? ": $msg" : '. Try again in a moment.'),
   });
  }
  $part = collect(data_get($response->json(), 'candidates.0.content.parts', []))
   ->first(fn ($p) => isset($p['inlineData']['data']) || isset($p['inline_data']['data']));
  $inline = $part['inlineData'] ?? $part['inline_data'] ?? null;
  $binary = $inline ? base64_decode($inline['data'], true) : false;
  if (!$binary) {
   $text = collect(data_get($response->json(), 'candidates.0.content.parts', []))
    ->pluck('text')->filter()->implode(' ');
   throw new \RuntimeException('Gemini returned no image'.($text ? ": $text" : '. Try a different prompt.'));
  }
  $mime = $inline['mimeType'] ?? $inline['mime_type'] ?? 'image/png';
  $ext = ['image/png'=>'png','image/jpeg'=>'jpg','image/webp'=>'webp'][$mime] ?? 'png';
  $name = (Str::slug(Str::limit($prompt, 60, '')) ?: 'ai-image').'-'.Str::random(8);
  $path = 'ai-images/'.date('Y/m').'/'.$name.'.'.$ext;
  Storage::disk('public')->put($path, $binary);
  return Media::create([
   'path' => $path, 'name' => $name.'.'.$ext, 'mime' => $mime,
   'size' => strlen($binary), 'caption' => Str::limit($prompt, 250),
  ]);
 }
}
