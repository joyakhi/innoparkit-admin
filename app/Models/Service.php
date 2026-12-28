<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Service extends Model {
 protected $fillable=['icon','title','slug','description','content','features','price_from','image','cta_text','cta_link','seo_title','seo_description','sort_order','is_active'];
 protected function casts(): array { return ['is_active'=>'boolean','features'=>'array']; }
 public static array $icons=[
  'pen'=>['Pen / Design','M12 19l7-7 3 3-7 7-3-3zM18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z'],
  'video'=>['Video','M23 7l-7 5 7 5V7zM14 5H3a2 2 0 00-2 2v10a2 2 0 002 2h11a2 2 0 002-2V7a2 2 0 00-2-2z'],
  'code'=>['Code / Web','M16 18l6-6-6-6M8 6l-6 6 6 6'],
  'mobile'=>['Mobile App','M5 2h14a2 2 0 012 2v16a2 2 0 01-2 2H5a2 2 0 01-2-2V4a2 2 0 012-2zM12 18h.01'],
  'software'=>['Software','M4 17l6-6-6-6M12 19h8'],
  'cart'=>['E-Commerce','M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4zM3 6h18M16 10a4 4 0 01-8 0'],
  'globe'=>['Globe / WordPress','M12 2a10 10 0 100 20 10 10 0 000-20zM2 12h20M12 2a15 15 0 010 20 15 15 0 010-20z'],
  'ai'=>['AI / Spark','M12 2v4M12 18v4M4.9 4.9l2.8 2.8M16.3 16.3l2.8 2.8M2 12h4M18 12h4M4.9 19.1l2.8-2.8M16.3 7.7l2.8-2.8'],
  'chat'=>['Chat / Consulting','M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z'],
  'shield'=>['Shield / Security','M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z'],
  'chart'=>['Chart / Marketing','M3 3v18h18M8 17V9M13 17V5M18 17v-7'],
  'camera'=>['Camera / Photo','M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2zM12 17a4 4 0 100-8 4 4 0 000 8z'],
 ];
 protected static function booted(): void {
  static::saving(function (Service $svc) {
   if (empty($svc->slug) && $svc->title) $svc->slug = Str::slug($svc->title);
   if ($svc->slug) $svc->slug = Str::slug($svc->slug);
  });
 }
 public function detailUrl(): string { return url('/services/'.($this->slug ?: Str::slug($this->title))); }
 public function imageUrl(): ?string {
  if (!$this->image) return null;
  return str_starts_with($this->image,'http') ? $this->image : asset('storage/'.$this->image);
 }
 public function featureList(): array {
  $f = $this->features;
  if (is_string($f)) $f = json_decode($f,true) ?: preg_split('/\r?\n/', $f);
  return array_values(array_filter(array_map(fn($x)=>trim((string)$x), (array)$f)));
 }
 public function iconPath(): string { return self::$icons[$this->icon][1] ?? self::$icons['code'][1]; }
}
