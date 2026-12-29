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
 public const PROVIDERS = ['pollinations','cloudflare','gemini'];
 public static function provider(): string {
  $p = Setting::get('ai_image_provider','pollinations');
  return in_array($p,self::PROVIDERS,true) ? $p : 'pollinations';
 }
 public static function providerLabel(): string {
  return ['pollinations'=>'Pollinations (free, no key)','cloudflare'=>'Cloudflare Workers AI FLUX (free daily)','gemini'=>'Gemini'][static::provider()];
 }
 public static function cloudflareAccount(): ?string {
  $a=trim((string) Setting::get('cloudflare_account_id',''));
  return preg_match('/^[A-Za-z0-9_-]+$/',$a) ? $a : null;
 }
 public static function cloudflareToken(): ?string {
  $stored=Setting::get('cloudflare_api_token');
  if($stored){ try{return Crypt::decryptString($stored);}catch(\Throwable){return null;} }
  return null;
 }
 public static function hasCloudflare(): bool { return (bool)(static::cloudflareAccount() && static::cloudflareToken()); }
 public static function saveCloudflareToken(string $t): void { Setting::set('cloudflare_api_token',Crypt::encryptString(trim($t))); }
 public static function clearCloudflareToken(): void { Setting::where('key','cloudflare_api_token')->delete(); Cache::forget('setting.cloudflare_api_token'); }
 /** Ready to generate with the selected provider? Pollinations needs nothing. */
 public static function ready(): bool {
  return match(static::provider()){ 'pollinations'=>true, 'cloudflare'=>static::hasCloudflare(), default=>static::hasKey() };
 }
 public static function setupMessage(): string {
  return match(static::provider()){
   'cloudflare'=>'Cloudflare is selected but Account ID / API token is missing. Add them in Settings → AI (free, no card: dash.cloudflare.com → Workers AI → Use REST API), or switch provider to Pollinations (free, no key).',
   'gemini'=>'No Gemini API key saved yet. Gemini image has no free quota — switch provider to Pollinations (free, no key) in Settings → AI, or enable Gemini billing.',
   default=>'',
  };
 }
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

 private static function saveBinary(string $prompt,string $binary,string $mime): Media {
  $ext=['image/png'=>'png','image/jpeg'=>'jpg','image/webp'=>'webp'][$mime]??'jpg';
  $name=(Str::slug(Str::limit($prompt,60,''))?:'ai-image').'-'.Str::random(8);
  $path='ai-images/'.date('Y/m').'/'.$name.'.'.$ext;
  Storage::disk('public')->put($path,$binary);
  return Media::create(['path'=>$path,'name'=>$name.'.'.$ext,'mime'=>$mime,'size'=>strlen($binary),'caption'=>Str::limit($prompt,250)]);
 }
 /** Pollinations Classic: free, no key/account. ~1 image/45s per server IP, max 768x768 area, small logo. */
 private static function generatePollinations(string $prompt,string $aspect): Media {
  [$w,$h]=['16:9'=>[1024,576],'1:1'=>[768,768],'4:3'=>[768,576],'3:4'=>[576,768],'3:2'=>[768,512],'2:3'=>[512,768],'9:16'=>[432,768],'21:9'=>[1024,439],'5:4'=>[768,614],'4:5'=>[614,768]][$aspect]??[1024,576];
  $url='https://image.pollinations.ai/prompt/'.rawurlencode($prompt).'?width='.$w.'&height='.$h.'&seed='.random_int(1,999999).'&nologo=true';
  try{ $r=Http::timeout(120)->get($url); }
  catch(\Throwable){ throw new \RuntimeException('Could not reach Pollinations. Try again in a moment.'); }
  if(in_array($r->status(),[402,429],true))
   throw new \RuntimeException('Free Pollinations slot busy — one image every ~45 seconds. Wait a little and try again.');
  $mime=strtolower((string)$r->header('Content-Type'));
  $mime=trim(explode(';',$mime)[0]);
  if(!$r->successful() || !str_starts_with($mime,'image/') || strlen($r->body())<1000)
   throw new \RuntimeException('Pollinations could not generate that image ('.$r->status().'). Try rewording the prompt or wait a moment.');
  return static::saveBinary($prompt,$r->body(),$mime);
 }
 /** Cloudflare Workers AI FLUX.1 schnell: 10,000 free neurons/day, no card. Square output. */
 private static function generateCloudflare(string $prompt): Media {
  if(!static::hasCloudflare()) throw new \RuntimeException(static::setupMessage());
  $url='https://api.cloudflare.com/client/v4/accounts/'.static::cloudflareAccount().'/ai/run/@cf/black-forest-labs/flux-1-schnell';
  try{ $r=Http::withToken(static::cloudflareToken())->timeout(120)->acceptJson()->post($url,['prompt'=>$prompt,'steps'=>4]); }
  catch(\Throwable){ throw new \RuntimeException('Could not reach Cloudflare Workers AI. Try again in a moment.'); }
  if(!$r->successful()){
   $msg=(string)data_get($r->json(),'errors.0.message','');
   throw new \RuntimeException(match(true){
    in_array($r->status(),[401,403],true)=>'Cloudflare rejected the Account ID / API token. Check them in Settings → AI.',
    $r->status()===429=>'Cloudflare free daily neurons used up. It resets at 00:00 UTC — or switch to Pollinations in Settings → AI.',
    default=>'Cloudflare API error ('.$r->status().')'.($msg?": $msg":'. Try again in a moment.'),
   });
  }
  $binary=base64_decode((string)data_get($r->json(),'result.image',''),true);
  if(!$binary) throw new \RuntimeException('Cloudflare returned no image. Try a different prompt.');
  return static::saveBinary($prompt,$binary,'image/jpeg');
 }
 /** Generate one image with the selected provider, save to gallery, return Media. */
 public static function generate(string $prompt, string $aspect = '16:9', string $size = '1K'): Media {
  $aspect=in_array($aspect,self::ASPECTS,true)?$aspect:'16:9';
  return match(static::provider()){
   'pollinations'=>static::generatePollinations($prompt,$aspect),
   'cloudflare'=>static::generateCloudflare($prompt),
   default=>static::generateGemini($prompt,$aspect,$size),
  };
 }
 private static function generateGemini(string $prompt, string $aspect = '16:9', string $size = '1K'): Media {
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
