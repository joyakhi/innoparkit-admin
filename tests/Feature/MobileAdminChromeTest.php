<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class MobileAdminChromeTest extends TestCase {
 use RefreshDatabase;
 public function test_mobile_chrome_targets_debounce_and_offcanvas(): void {
  $this->seed();
  $admin = User::where('email','admin@innoparkit.com')->first();
  $html = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->getContent();
  foreach ([
   // 48px tap targets, top stacking, icon never intercepts the tap
   'min-width:48px!important','min-height:48px!important','z-index:90',
   '#sidebarToggle svg,#themeToggle svg','pointer-events:none',
   // double-fire debounce: one press = one toggle
   'lastActionAt','if (now - (lastActionAt[key] || 0) < 350) return false',
   'data-adm-action="sidebar-toggle"','data-adm-action="theme-toggle"',
   // no innerWidth branch that can no-op on phones reporting large width
   "matchMedia('(min-width:1024px)')",
   // off-canvas open wins over any stale rule at phone width
   'body.adm-sidebar-open #sidebar,#sidebar.open','transform:none!important',
   'translateX(-105%)!important','width:min(300px,86vw)!important',
   // explicit close button inside the sidebar
   'id="sidebarClose"','adm-sidebar-close',
   // uncrowded phone topbar
   '.adm-topbar nav,.adm-topbar form{display:none!important}',
   'name="viewport" content="width=device-width, initial-scale=1"',
  ] as $needle) $this->assertStringContainsString($needle,$html,$needle);
  $this->assertStringNotContainsString('window.innerWidth>=1024',$html);
 }
 public function test_blog_header_hide_accumulates_scroll_distance(): void {
  $this->seed();
  $html = $this->get(route('blog.index'))->assertOk()->getContent();
  foreach (['downDistance','upDistance','downDistance >= 24','upDistance >= 16','ip-header-hidden',
   'transform:translateY(-100%)!important',
   // mobile footer: balanced 2-col, no orphan contact, no overflow
   'grid-template-areas:"brand brand" "services links" "contact stay"',
   'grid-template-columns:minmax(0,1fr) minmax(0,1fr)',
   '.ip-footer-in>*{min-width:0}','overflow-wrap:anywhere',
   'ip-footer-bottom-in'] as $needle)
   $this->assertStringContainsString($needle,$html,$needle);
 }
}
