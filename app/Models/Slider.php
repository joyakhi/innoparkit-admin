<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Slider extends Model {
 protected $fillable=['badge','headline','highlight','description','cta1_text','cta1_link','cta2_text','cta2_link','theme','image','sort_order','is_active'];
 protected function casts(): array { return ['is_active'=>'boolean']; }
 public static array $themes=[
  'navy'=>['Navy Blue','linear-gradient(135deg,#020617,#082f49 55%,#0c2a4d)'],
  'purple'=>['Purple','linear-gradient(135deg,#0b0620,#2e1065 55%,#082f49)'],
  'emerald'=>['Emerald','linear-gradient(135deg,#02141a,#064e3b 55%,#082f49)'],
  'sunset'=>['Sunset','linear-gradient(135deg,#170a02,#7c2d12 50%,#082f49)'],
  'indigo'=>['Indigo','linear-gradient(135deg,#0a0a2e,#3730a3 55%,#082f49)'],
  'rose'=>['Rose','linear-gradient(135deg,#1c0510,#881337 55%,#082f49)'],
 ];
 public function gradient(): string { return self::$themes[$this->theme][1] ?? self::$themes['navy'][1]; }
 public function imageUrl(): ?string {
  if (!$this->image) return null;
  return str_starts_with($this->image,'images/')||str_starts_with($this->image,'http')
   ? (str_starts_with($this->image,'http')?$this->image:asset($this->image)) : asset('storage/'.$this->image);
 }
}
