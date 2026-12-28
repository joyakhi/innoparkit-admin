<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class NoJsAdminTest extends TestCase {
 use RefreshDatabase;
 public function test_theme_toggle_get_flips_cookie_db_and_redirects(): void {
  $this->seed();
  $admin = User::where('email','admin@innoparkit.com')->firstOrFail();
  $admin->update(['theme'=>'light']);
  $r = $this->actingAs($admin)->from(route('admin.dashboard'))
   ->get(route('admin.theme.toggle'));
  $r->assertRedirect(route('admin.dashboard'));
  $r->assertCookie('theme','dark');
  $this->assertSame('dark',$admin->fresh()->theme);
  // Server renders dark from cookie alone.
  $html = $this->actingAs($admin)->withCookie('theme','dark')
   ->get(route('admin.dashboard'))->assertOk()->getContent();
  $this->assertStringContainsString('<html lang="en" class="dark" data-theme="dark">',$html);
  $this->assertStringContainsString('adm-icon-sun',$html);
  // Toggle back.
  $r = $this->actingAs($admin)->withCookie('theme','dark')->from(route('admin.dashboard'))
   ->get(route('admin.theme.toggle'));
  $r->assertCookie('theme','light');
  $this->assertSame('light',$admin->fresh()->theme);
  $html = $this->actingAs($admin)->withCookie('theme','light')
   ->get(route('admin.dashboard'))->assertOk()->getContent();
  $this->assertStringContainsString('<html lang="en" class="" data-theme="light">',$html);
  $this->assertStringContainsString('adm-icon-moon',$html);
 }
 public function test_sidebar_instant_js_and_settings_server_tabs(): void {
  $this->seed();
  $admin = User::where('email','admin@innoparkit.com')->firstOrFail();
  $html = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->getContent();
  foreach (['onclick="admToggleSidebar()"','function admToggleSidebar','onclick="admCloseSidebar()"',
   'id="sidebarToggle"','id="sidebarOverlay"','id="sidebarClose"',
   'body.adm-sidebar-open #sidebar','<details class="relative adm-profile-details">'] as $n)
   $this->assertStringContainsString($n,$html,$n);
  $this->assertStringNotContainsString('admSidebarToggle',$html);
  $this->assertStringNotContainsString('<label for=',$html);
  $this->assertStringNotContainsString('data-adm-action',$html);
  $this->assertStringNotContainsString('sidebar/toggle',$html);
  // Settings: ?tab= renders only that panel's fields, no JS needed.
  $html = $this->actingAs($admin)->get(route('admin.settings.index',['tab'=>'contact']))
   ->assertOk()->getContent();
  $this->assertStringContainsString('data-panel="contact"',$html);
  $this->assertStringContainsString('WhatsApp Number',$html);
  $this->assertStringContainsString('name="_tab" value="contact"',$html);
  $this->assertStringNotContainsString('data-panel="general"',$html);
  $this->assertStringContainsString('tab=general',$html);
  // Invalid tab falls back to general.
  $html = $this->actingAs($admin)->get(route('admin.settings.index',['tab'=>'bogus']))
   ->assertOk()->getContent();
  $this->assertStringContainsString('Application Name',$html);
 }
 public function test_topbar_tap_targets_nothing_covers_them(): void {
  $this->seed();
  $admin = User::where('email','admin@innoparkit.com')->firstOrFail();
  $html = $this->actingAs($admin)->withCookie('theme','dark')
   ->get(route('admin.dashboard'))->assertOk()->getContent();
  // Visible text labels make big, unambiguous targets.
  $this->assertStringContainsString('>Menu</span>',$html);
  $this->assertStringContainsString('>Light</span>',$html);
  foreach (['.adm-topbar{position:sticky!important;top:0;z-index:9999!important',
   '#sidebar{z-index:9000!important}',
   '#sidebarOverlay{pointer-events:none!important;z-index:8999!important}',
   'body.adm-sidebar-open #sidebarOverlay{display:block!important;pointer-events:auto!important}',
   'min-width:52px!important;min-height:52px!important',
   'touch-action:manipulation!important;-webkit-tap-highlight-color:transparent!important',
   '#sidebarToggle svg,#themeToggle svg'] as $n)
   $this->assertStringContainsString($n,$html,$n);
  $html = $this->actingAs($admin)->withCookie('theme','light')
   ->get(route('admin.dashboard'))->assertOk()->getContent();
  $this->assertStringContainsString('>Dark</span>',$html);
 }
}
