<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class PageView extends Model {
 protected $fillable=['post_id','visitor_hash','viewed_on'];
 protected function casts(): array { return ['viewed_on'=>'date']; }
 public function post() { return $this->belongsTo(Post::class); }
 /**
  * Record a real view: one count per visitor (IP+UA hash) per post per day.
  * Returns true when this was a new counted view.
  */
 public static function record(Post $post, ?string $ip, ?string $ua): bool {
  try {
   if (!Schema::hasTable('page_views')) { $post->increment('pageviews'); return true; }
   $hash=hash('sha256',($ip ?? '').'|'.($ua ?? ''));
   $inserted=DB::table('page_views')->insertOrIgnore([
    'post_id'=>$post->id,'visitor_hash'=>$hash,'viewed_on'=>now()->toDateString(),
    'created_at'=>now(),'updated_at'=>now()]);
   if ($inserted) { $post->increment('pageviews'); return true; }
   return false;
  } catch (\Throwable) { return false; }
 }
 public static function countSince($from): int {
  try {
   if (!Schema::hasTable('page_views')) return 0;
   return static::where('viewed_on','>=',$from)->count();
  } catch (\Throwable) { return 0; }
 }
 /** Most-read post ids with real view counts since a date. */
 public static function topSince($from, int $limit=5) {
  try {
   if (!Schema::hasTable('page_views')) return collect();
   return static::where('viewed_on','>=',$from)
    ->selectRaw('post_id, count(*) as real_views')
    ->groupBy('post_id')->orderByDesc('real_views')->take($limit)->get();
  } catch (\Throwable) { return collect(); }
 }
}
