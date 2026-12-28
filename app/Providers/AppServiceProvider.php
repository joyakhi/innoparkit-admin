<?php
namespace App\Providers;
use App\Models\User;
use App\Policies\{PermissionPolicy, RolePolicy, UserPolicy};
use Illuminate\Support\Facades\Gate;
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
 }
}
