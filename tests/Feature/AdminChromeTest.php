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
  foreach (['data-adm-action="sidebar-toggle"','data-adm-action="theme-toggle"',
   'data-adm-action="dropdown" data-adm-target="profileMenu"','id="themeToggle"','id="profileMenu"',
   'dropdown-menu.open','adm-icon-sun','adm-icon-moon','localStorage.setItem','aria-expanded',
   route('admin.profile'), route('logout')] as $needle)
   $this->assertStringContainsString($needle,$html,$needle);
  $this->assertStringNotContainsString('class="dropdown-menu hidden',$html);
  $this->assertStringNotContainsString('onclick="adm',$html);
  $this->assertStringNotContainsString('window.admToggle',$html);
  $this->assertSame(1,substr_count($html,"document.addEventListener('click', onAdmChromeClick)"));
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
