<?php
namespace App\Providers;
use App\Models\User;
use App\Policies\{PermissionPolicy, RolePolicy, UserPolicy};
use Illuminate\Support\Facades\{Artisan, Gate, Schema};
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\{Permission, Role};
class AppServiceProvider extends ServiceProvider {
 public function register(): void {
  // Flattened deploy layout (public/ contents beside index.php, e.g.
  // cbmacademybd.com/admin): Vite manifest lives at base_path('build/...')
  // instead of public/build/... Rebind public path so @vite resolves the
  // manifest and asset URLs stay /build/assets/... under the APP_URL subpath.
  if (!is_file(public_path('build/manifest.json')) && is_file(base_path('build/manifest.json'))) {
   $this->app->usePublicPath(base_path());
  }
  if (!env('SESSION_PATH')) {
   config(['session.path' => self::sessionPathForAppUrl((string) config('app.url'))]);
  }
 }
 public function boot(): void {
  Gate::policy(User::class, UserPolicy::class);
  Gate::policy(Role::class, RolePolicy::class);
  Gate::policy(Permission::class, PermissionPolicy::class);
  // Super Admin automatically has every dotted permission; policy abilities
  // (delete/update/...) still run so Super Admin protection cannot be bypassed.
  Gate::before(fn ($user, $ability) => $user->hasRole('Super Admin') && str_contains($ability,'.') ? true : null);
  $this->clearStaleCachesOncePerDeploy();
  $this->ensureHomepageSchema();
 }
 /**
  * Extract-overwrite deploys keep old compiled Blade views whose mtime is
  * newer than the extracted .blade.php files, so stale views keep serving
  * (old header, old admin CSS). Clear view/config/route caches once per
  * deploy version stamp (APP_DEPLOY_VERSION written by deploy.sh).
  */
 public function clearStaleCachesOncePerDeploy(): void {
  try {
   $version = (string) config('app.deploy_version', 'dev');
   $stamp = storage_path('framework/.deploy-version');
   if (is_file($stamp) && trim((string) @file_get_contents($stamp)) === $version) return;
   foreach (['view:clear','config:clear','route:clear'] as $cmd) {
    try { Artisan::call($cmd); } catch (\Throwable) {}
   }
   @file_put_contents($stamp, $version);
  } catch (\Throwable) {}
 }
 /** Session cookie must cover the APP_URL subpath (e.g. /admin) so the
  *  frontend homepage and admin share one login. */
 public static function sessionPathForAppUrl(?string $appUrl): string {
  $path = $appUrl ? parse_url($appUrl, PHP_URL_PATH) : null;
  return ($path && $path !== '/') ? rtrim($path, '/') : '/';
 }
 /**
  * Shared hosting has no terminal and a deploy extract may not overwrite
  * database.sqlite — so if the app DB exists but newer tables/permissions
  * are missing, migrate + seed defaults once, safely.
  */
 private function ensureHomepageSchema(): void {
  try {
   // First install only: deploy zip ships database.seed.sqlite (never
   // database.sqlite, so deploys cannot wipe live views/settings/keys).
   if (!is_file(base_path('.env')) && is_file(base_path('.env.seed')))
    @copy(base_path('.env.seed'), base_path('.env'));
   $dbFile = database_path('database.sqlite');
   $seedFile = database_path('database.seed.sqlite');
   if ((!is_file($dbFile) || filesize($dbFile) === 0) && is_file($seedFile)) {
    @copy($seedFile, $dbFile);
    try { \Illuminate\Support\Facades\DB::purge(); } catch (\Throwable) {}
   }
   if (!Schema::hasTable('users')) return; // fresh/test DB: normal migrations handle it
   if (!Schema::hasTable('sliders') || !Schema::hasTable('comments') || !Schema::hasTable('reactions') || !Schema::hasTable('media') || !Schema::hasTable('post_photos') || !Schema::hasTable('writer_applications') || !Schema::hasColumn('posts','is_slider') || !Schema::hasTable('page_views') || !Schema::hasTable('menus') || !Schema::hasTable('polls') || !Schema::hasTable('albums') || !Schema::hasColumn('posts','deleted_at')
     || (Schema::hasTable('services') && (!Schema::hasColumn('services','slug') || !Schema::hasColumn('services','content'))))
    Artisan::call('migrate',['--force'=>true]);
   \App\Support\HomepageDefaults::ensureSeeded();
   \App\Models\Menu::ensureDefaults();
   \App\Models\Widget::ensureDefaults();
   \App\Models\Post::publishDue();
   \App\Models\Post::ensureBreakingSeeded();
   // One-time (Joy): remove seeded default categories, keep admin-added ones.
   if (Schema::hasTable('categories') && Schema::hasTable('settings')
       && \App\Models\Setting::get('default_categories_cleared') === null) {
    $seeded=['mobile-phones','mobile-phones-smartphones','mobile-phones-software','pc','pc-console','pc-hardware','pc-laptops','pc-linux','pc-mac','pc-software','pc-tablets','pc-windows','gadgets','gaming','automobiles','business','world-news','science-innovations','social','movie-tv-shows'];
    \Illuminate\Support\Facades\DB::table('categories')->whereIn('slug',$seeded)->delete();
    \App\Models\Setting::set('default_categories_cleared',now()->toDateTimeString());
   }
   // One-time: real photos for seeded sample posts/portfolio (Joy).
   if (Schema::hasTable('settings') && \App\Models\Setting::get('real_photos_seeded') === null) {
    $postPhotos=['samsung-galaxy-phones-get-a-big-software-update'=>'images/photos/phone-update.webp','how-to-fix-common-windows-11-problems'=>'images/photos/windows-fix.webp','best-free-ai-tools-for-students-in-2026'=>'images/photos/ai-tools.webp','best-gaming-phones-under-300-in-2026'=>'images/photos/gaming-phone.webp','why-good-web-design-wins-customers'=>'images/photos/web-design.webp','video-editing-tips-for-social-media-creators'=>'images/photos/video-editing.webp'];
    foreach($postPhotos as $slug=>$img) \Illuminate\Support\Facades\DB::table('posts')->where('slug',$slug)->update(['featured_image'=>$img]);
    $pf=['Brand Identity for a Local Restaurant'=>'images/photos/portfolio-restaurant.webp','YouTube Channel Editing Package'=>'images/photos/portfolio-youtube.webp','E-Commerce Website for Fashion Store'=>'images/photos/portfolio-ecommerce.webp','Delivery Tracking Mobile App'=>'images/photos/portfolio-delivery.webp','Social Media Campaign Creatives'=>'images/photos/portfolio-social.webp','Corporate Promo Film'=>'images/photos/portfolio-promo.webp'];
    if(Schema::hasTable('portfolio_items')) foreach($pf as $t=>$img) \Illuminate\Support\Facades\DB::table('portfolio_items')->where('title',$t)->update(['image'=>$img]);
    \App\Models\Setting::set('real_photos_seeded',now()->toDateTimeString());
   }
   // One-time: remove seeded demo pageview counts, start real counting from 0.
   if (Schema::hasTable('page_views') && Schema::hasTable('settings')
       && \App\Models\Setting::get('real_views_started') === null) {
    \Illuminate\Support\Facades\DB::table('posts')->update(['pageviews'=>0]);
    \App\Models\Setting::set('real_views_started',now()->toDateTimeString());
   }
   // Keep displayed counters at least the recorded real views.
   \App\Models\PageView::reconcileCounters();
   if (Schema::hasTable('permissions') && Schema::hasTable('settings')
       && \App\Models\Setting::get('permissions_matrix_v4') === null) {
    \App\Support\PermissionMatrix::ensure();
    \App\Models\Setting::set('permissions_matrix_v4',now()->toDateTimeString());
   }
  } catch (\Throwable) {}
 }
}
