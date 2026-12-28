<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class AdminChromeTest extends TestCase {
 use RefreshDatabase;
 public function test_topbar_toggle_dropdown_sidebar_wired(): void {
  $this->seed();
  $admin = User::where('email','admin@innoparkit.com')->first();
  $html = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->getContent();
  foreach (['id="admSidebarToggle"','for="admSidebarToggle"','id="themeToggle"',
   route('admin.theme.toggle'),'id="profileMenu"','adm-profile-details',
   '#admSidebarToggle:checked ~ #sidebar',route('admin.profile'),route('logout')] as $needle)
   $this->assertStringContainsString($needle,$html,$needle);
  $this->assertStringNotContainsString('data-adm-action',$html);
  $this->assertStringNotContainsString('onAdmChromeClick',$html);
 }
 public function test_theme_persists_to_db(): void {
  $this->seed();
  $admin = User::where('email','admin@innoparkit.com')->first();
  $this->actingAs($admin)->postJson(route('admin.theme'),['theme'=>'dark'])->assertOk();
  $this->assertSame('dark',$admin->fresh()->theme);
  $this->actingAs($admin)->postJson(route('admin.theme'),['theme'=>'light'])->assertOk();
  $this->assertSame('light',$admin->fresh()->theme);
 }
}
