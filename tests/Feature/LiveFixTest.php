<?php
namespace Tests\Feature;
use App\Models\User;
use App\Providers\AppServiceProvider;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class LiveFixTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 private function admin(): User { return User::where('email','admin@innoparkit.com')->firstOrFail(); }

 public function test_session_path_covers_app_url_subpath(): void {
  $this->assertSame('/admin', AppServiceProvider::sessionPathForAppUrl('https://cbmacademybd.com/admin'));
  $this->assertSame('/', AppServiceProvider::sessionPathForAppUrl('http://localhost:8000'));
  $this->assertSame('/', AppServiceProvider::sessionPathForAppUrl(null));
 }
 public function test_deploy_version_clears_stale_compiled_views_once(): void {
  $view = storage_path('framework/views/stale-test-view.php');
  $stamp = storage_path('framework/.deploy-version');
  @mkdir(dirname($view), 0775, true);
  file_put_contents($view, 'stale'); file_put_contents($stamp, 'old-version');
  config(['app.deploy_version' => 'test-version-1']);
  app(AppServiceProvider::class, ['app' => app()])->clearStaleCachesOncePerDeploy();
  $this->assertFileDoesNotExist($view);
  $this->assertSame('test-version-1', trim(file_get_contents($stamp)));
  // second call same version: no-op, new compiled view survives
  file_put_contents($view, 'fresh');
  app(AppServiceProvider::class, ['app' => app()])->clearStaleCachesOncePerDeploy();
  $this->assertFileExists($view); @unlink($view);
 }
 public function test_dark_css_self_contained_and_cookie_persist(): void {
  $html = $this->actingAs($this->admin())->get(route('admin.dashboard'))->assertOk()->getContent();
  foreach (['html.dark body{background:#020617!important','html.dark .card','html.dark #sidebar',
            'html.dark .adm-topbar','html.dark .adm-input','document.cookie = \'theme=\' + theme' ] as $needle)
   $this->assertStringContainsString($needle, $html);
 }
 public function test_all_admin_create_pages_have_admin_css(): void {
  $routes = ['admin.posts.create','admin.sliders.create','admin.services.create','admin.faqs.create',
   'admin.pages.create','admin.polls.create','admin.portfolio.create','admin.testimonials.create',
   'admin.categories.create','admin.users.create','admin.roles.create','admin.permissions.create',
   'admin.settings.index','admin.navigation.index','admin.widgets.index','admin.homepage.index'];
  foreach ($routes as $r) {
   $html = $this->actingAs($this->admin())->get(route($r))->assertOk()->getContent();
   $this->assertStringContainsString('.adm-input{', $html, "$r missing adm-input CSS");
   $this->assertStringContainsString('.adm-label{', $html, "$r missing adm-label CSS");
   $this->assertStringContainsString('generic form safety', $html, "$r missing form safety CSS");
  }
 }
 public function test_homepage_shows_logged_in_user(): void {
  $this->actingAs($this->admin())->get('/')->assertOk()
   ->assertSee('data-user-status', false)->assertSee('Super Admin')->assertDontSee('Admin Login');
 }
}
