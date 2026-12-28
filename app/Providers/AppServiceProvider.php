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
 }
 public function boot(): void {
  Gate::policy(User::class, UserPolicy::class);
  Gate::policy(Role::class, RolePolicy::class);
  Gate::policy(Permission::class, PermissionPolicy::class);
  // Super Admin automatically has every dotted permission; policy abilities
  // (delete/update/...) still run so Super Admin protection cannot be bypassed.
  Gate::before(fn ($user, $ability) => $user->hasRole('Super Admin') && str_contains($ability,'.') ? true : null);
  $this->ensureHomepageSchema();
 }
 /**
  * Shared hosting has no terminal and a deploy extract may not overwrite
  * database.sqlite — so if the app DB exists but newer tables/permissions
  * are missing, migrate + seed defaults once, safely.
  */
 private function ensureHomepageSchema(): void {
  try {
   if (!Schema::hasTable('users')) return; // fresh/test DB: normal migrations handle it
   if (!Schema::hasTable('sliders') || !Schema::hasTable('comments') || !Schema::hasTable('reactions') || !Schema::hasTable('media') || !Schema::hasTable('post_photos') || !Schema::hasTable('writer_applications') || !Schema::hasColumn('posts','is_slider') || !Schema::hasTable('menus') || !Schema::hasTable('polls') || !Schema::hasColumn('posts','deleted_at'))
    Artisan::call('migrate',['--force'=>true]);
   \App\Support\HomepageDefaults::ensureSeeded();
   \App\Models\Menu::ensureDefaults();
   \App\Models\Widget::ensureDefaults();
   \App\Models\Post::publishDue();
   \App\Models\Post::ensureBreakingSeeded();
   // One-time: remove seeded demo pageview counts, start real counting from 0.
   if (Schema::hasTable('page_views') && Schema::hasTable('settings')
       && \App\Models\Setting::get('real_views_started') === null) {
    \Illuminate\Support\Facades\DB::table('posts')->update(['pageviews'=>0]);
    \App\Models\Setting::set('real_views_started',now()->toDateTimeString());
   }
   if (Schema::hasTable('permissions') && (!Permission::where('name','homepage.view')->exists() || !Permission::where('name','gallery.view')->exists() || !Permission::where('name','writer.view')->exists())) {
    foreach (['homepage','comments','gallery','writer','writers'] as $m)
     foreach (['view','create','edit','delete','manage'] as $a)
      Permission::firstOrCreate(['name'=>"$m.$a",'guard_name'=>'web']);
    $super = Role::where('name','Super Admin')->first();
    if ($super) $super->syncPermissions(Permission::all());
    $admin = Role::where('name','Admin')->first();
    if ($admin) $admin->syncPermissions(Permission::all()->reject(fn($p)=>str_starts_with($p->name,'permissions.')));
    $writer = Role::firstOrCreate(['name'=>'Writer','guard_name'=>'web']);
    $writer->syncPermissions(['dashboard.view','profile.view','profile.edit','posts.view','posts.create','posts.edit','posts.delete','categories.view','gallery.view','gallery.create','writer.view','writer.create','writer.edit']);
   }
  } catch (\Throwable) {}
 }
}
