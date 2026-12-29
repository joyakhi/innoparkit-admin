<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Every admin page must render visible content; settings panels and the
 *  light/dark theme must never be hidden by CSS again. */
class AdminRenderAuditTest extends TestCase {
 use RefreshDatabase;

 private function admin(): User {
  $this->seed();
  return User::where('email','admin@innoparkit.com')->firstOrFail();
 }

 public function test_every_admin_page_renders_content(): void {
  $admin = $this->admin();
  $pages = [
   'admin.dashboard' => 'Welcome back',
   'admin.posts.index' => 'Posts',
   'admin.posts.create' => 'Title',
   'admin.categories.index' => 'Categories',
   'admin.settings.index' => 'General Settings',
   'admin.seo-tools.index' => 'SEO Tools',
   'admin.ad-spaces.index' => 'Ad Space',
   'admin.users.index' => 'Users',
   'admin.roles.index' => 'Roles',
   'admin.permissions.index' => 'Permissions',
   'admin.gallery.index' => 'Gallery',
   'admin.albums.index' => 'Gallery Albums',
   'admin.gallery-categories.index' => 'Gallery Categories',
   'admin.homepage.index' => 'Homepage',
   'admin.sliders.index' => 'Slider',
   'admin.services.index' => 'Services',
   'admin.faqs.index' => 'FAQ',
   'admin.pages.index' => 'Pages',
   'admin.navigation.index' => 'Navigation',
   'admin.widgets.index' => 'Widgets',
   'admin.polls.index' => 'Polls',
   'admin.portfolio.index' => 'Portfolio',
   'admin.testimonials.index' => 'Testimonials',
   'admin.comments.index' => 'Comments',
   'admin.messages.index' => 'Messages',
   'admin.newsletter.index' => 'Newsletter',
   'admin.writer-applications.index' => 'Writer',
   'admin.activity.index' => 'Activity',
   'admin.profile' => 'Profile',
  ];
  foreach ($pages as $route => $needle) {
   $html = $this->actingAs($admin)->get(route($route))->assertOk()->getContent();
   $this->assertStringContainsString($needle, $html, "$route missing '$needle'");
   $this->assertStringContainsString('id="sidebar"', $html, "$route missing sidebar");
   // Uncompiled Blade directives must never reach the browser (the
   // '@endforelse@endsection' adjacency bug printed '@endsection' and
   // rendered the page above the admin header).
   $this->assertStringNotContainsString('@endsection', $html, "$route leaks @endsection");
   $this->assertStringNotContainsString('@endforelse', $html, "$route leaks @endforelse");
  }
 }

 public function test_settings_first_panel_visible_and_tabs_wired(): void {
  $admin = $this->admin();
  $html = $this->actingAs($admin)->get(route('admin.settings.index'))->assertOk()->getContent();
  // First panel active + not hidden; no CSS rule hides all panels.
  $this->assertStringContainsString('data-panel="general" class="settings-panel active', $html);
  $this->assertStringContainsString('.settings-panel{display:block}', $html);
  $this->assertStringContainsString('.settings-panel.hidden{display:none!important}', $html);
  $this->assertStringNotContainsString('.settings-panel{display:none}', $html);
  foreach (['general','logo','contact','social','codes','ads','email','font','maintenance','integrations'] as $tab) {
   $this->assertStringContainsString('data-tab="'.$tab.'"', $html, "tab $tab");
   $this->assertStringContainsString('tab='.$tab, $html, "tab link $tab");
  }
  // Only the selected panel is rendered server-side (no JS hiding).
  $this->assertStringNotContainsString('data-panel="logo"', $html);
  $logo = $this->actingAs($admin)->get(route('admin.settings.index',['tab'=>'logo']))->assertOk()->getContent();
  $this->assertStringContainsString('data-panel="logo"', $logo);
  $this->assertStringContainsString('Footer Logo', $logo);
  $this->assertStringContainsString('Application Name', $html);
 }

 public function test_light_mode_forced_light_and_cookie_is_single_source(): void {
  $admin = $this->admin();
  $admin->update(['theme' => 'dark']);
  // Cookie light must beat DB dark on the server render itself.
  $html = $this->actingAs($admin)->withCookie('theme','light')
   ->get(route('admin.dashboard'))->assertOk()->getContent();
  $this->assertStringContainsString('<html lang="en" class="" data-theme="light">', $html);
  $this->assertStringContainsString('<body class="" data-theme="light"', $html);
  // Light overrides present for cards/tables/inputs; dark equivalents too.
  foreach ([
   'html:not(.dark) .card','html:not(.dark) #sidebar','html:not(.dark) .adm-topbar',
   'html:not(.dark) .adm-main input','html:not(.dark) table th','html:not(.dark) table td',
   'html:not(.dark) .btn-ghost','background:#ffffff!important',
   'html.dark .card','html.dark .adm-main',
   // no-JS: server toggle link + checkbox sidebar
   'data-adm-toggle','body.adm-sidebar-open #sidebar',
  ] as $needle) $this->assertStringContainsString($needle, $html, $needle);
  // Cookie dark renders dark even if DB says light.
  $admin->update(['theme' => 'light']);
  $html = $this->actingAs($admin)->withCookie('theme','dark')
   ->get(route('admin.dashboard'))->assertOk()->getContent();
  $this->assertStringContainsString('<html lang="en" class="dark" data-theme="dark">', $html);
 }
}
