<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
class Poll extends Model {
 protected $fillable=['question','is_active','show_on'];
 protected function casts(): array { return ['is_active'=>'boolean']; }
 public function options() { return $this->hasMany(PollOption::class); }
 public function votes() { return $this->hasMany(PollVote::class); }
 public static function current(string $where): ?self {
  try {
   if (!Schema::hasTable('polls')) return null;
   return static::where('is_active',true)
    ->whereIn('show_on',[$where,'both'])->with('options')->latest()->first();
  } catch (\Throwable) { return null; }
 }
}
