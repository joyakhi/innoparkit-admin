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
 public static function record(Post $post, ?string $ip, ?string $ua, ?string $visitorToken=null): bool {
  try {
   // Bots/crawlers are not real readers.
   if ($ua && preg_match('/bot|crawl|spider|slurp|bingpreview|facebookexternalhit|whatsapp|telegram|preview|headless|lighthouse|pingdom|uptimerobot/i',$ua)) return false;
   if (!Schema::hasTable('page_views')) { $post->increment('pageviews'); return true; }
   // Identity: the visitor cookie when present, so real readers sharing one
   // IP (mobile NAT, office, proxy) are not collapsed into a single view.
   // IP+UA is only the fallback for cookie-less first hits.
   $identity = $visitorToken ? 'token|'.$visitorToken : ($ip ?? '').'|'.($ua ?? '');
   $hash=hash('sha256',$identity);
   $inserted=DB::table('page_views')->insertOrIgnore([
    'post_id'=>$post->id,'visitor_hash'=>$hash,'viewed_on'=>now()->toDateString(),
    'created_at'=>now(),'updated_at'=>now()]);
   if ($inserted) {
    // Self-heal the cached counter from the real rows (a deploy that reset
    // posts.pageviews must not hide views that were really recorded).
    $real=static::where('post_id',$post->id)->count();
    DB::table('posts')->where('id',$post->id)
     ->update(['pageviews'=>max($real,(int)$post->pageviews+1)]);
    $post->refresh();
    return true;
   }
   return false;
  } catch (\Throwable) { return false; }
 }
 /** Reconcile every cached counter up to its recorded real views. */
 public static function reconcileCounters(): void {
  try {
   if (!Schema::hasTable('page_views') || !Schema::hasTable('posts')) return;
   DB::statement("UPDATE posts SET pageviews = (SELECT COUNT(*) FROM page_views WHERE page_views.post_id = posts.id) WHERE pageviews < (SELECT COUNT(*) FROM page_views WHERE page_views.post_id = posts.id)");
  } catch (\Throwable) {}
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
