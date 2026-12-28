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
  foreach (['data-adm-toggle','function admToggleSidebar','data-adm-close','id="themeToggle"',
   route('admin.theme.toggle'),'id="profileMenu"','adm-profile-details',
   'body.adm-sidebar-open #sidebar','z-index:9999',route('admin.profile'),route('logout')] as $needle)
   $this->assertStringContainsString($needle,$html,$needle);
  $this->assertStringNotContainsString('data-adm-action',$html);
  $this->assertStringNotContainsString('onAdmChromeClick',$html);
  $this->assertStringNotContainsString('admin.sidebar.toggle',$html);
  $this->assertStringNotContainsString('admSidebarToggle',$html);
 }
 public function test_theme_toggle_instant_no_reload(): void {
  $this->seed();
  $admin = User::where('email','admin@innoparkit.com')->first();
  $html = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->getContent();
  foreach (['data-adm-theme','__admThemeBound','adm-icon-sun','adm-icon-moon',
   "document.documentElement.classList.toggle('dark',dark)",
   "document.body.classList.toggle('dark',dark)",
   "localStorage.setItem('theme',next)",'data-theme-url','keepalive:true',
   'e.stopImmediatePropagation()','now-__admThemeLast<400',
   "document.cookie.match"] as $needle)
   $this->assertStringContainsString($needle,$html,$needle);
  // Exactly one theme handler binding; sidebar handler untouched.
  $this->assertSame(1,substr_count($html,'__admThemeBound=true'));
  $this->assertSame(1,substr_count($html,'__admSidebarBound=true'));
 }
 public function test_sidebar_only_current_route_active(): void {
  $this->seed();
  $admin = User::where('email','admin@innoparkit.com')->first();
  foreach ([['admin.posts.bulk','Bulk Post Upload'],['admin.posts.create','Add Post'],
   ['admin.posts.index','Posts'],['admin.dashboard','Dashboard']] as [$route,$label]) {
   $html = $this->actingAs($admin)->get(route($route))->assertOk()->getContent();
   $sidebar = substr($html,0,strpos($html,'<div class="adm-main-wrap">'));
   $this->assertSame(1,substr_count($sidebar,'class="navlink active"'),$route);
   $this->assertMatchesRegularExpression('/class="navlink active">.*?<span>'.preg_quote($label,'/').'<\/span>/s',$sidebar,$route);
  }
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
