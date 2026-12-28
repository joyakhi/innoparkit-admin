<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class FrontendPolishTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(); }

 public function test_smooth_scrolling_and_reduced_motion_everywhere(): void {
  foreach (['/','/services','/about','/contact','/blog'] as $url) {
   $this->get($url)->assertOk()
    ->assertSee('scroll-behavior:smooth',false)
    ->assertSee('scroll-padding-top',false)
    ->assertSee('prefers-reduced-motion',false)
    ->assertSee('scroll-margin-top',false);
  }
 }

 public function test_blog_header_hides_on_scroll_down_nav_stays(): void {
  $this->get('/blog')->assertOk()
   ->assertSee('has-blog-nav',false)
   ->assertSee('ip-header-hidden',false)
   ->assertSee('translateY(-100%)',false)
   ->assertSee('top:var(--ip-header-h,65px)',false)
   ->assertSee('html.ip-header-hidden .ipb-nav{top:0}',false)
   ->assertSee("addEventListener('scroll'",false)
   ->assertSee('requestAnimationFrame(onScroll)',false);
  // Non-blog page still ships the guard (no blog nav => no hiding).
  $this->get('/')->assertOk()->assertSee("if(!blogNav||!header)return",false);
 }

 public function test_footer_updated_structure_balanced_mobile_grid(): void {
  $this->get('/')->assertOk()
   ->assertSee('ip-footer-brand',false)->assertSee('ip-footer-services',false)
   ->assertSee('ip-footer-links',false)->assertSee('ip-footer-contact',false)
   ->assertSee('ip-footer-stay',false)->assertSee('Stay Updated')
   ->assertSee('"brand brand" "services links" "contact stay"',false)
   ->assertSee('"brand brand services" "links contact stay"',false)
   ->assertSee('Get a Free Quote');
 }

 public function test_admin_dark_toggle_instant_html_and_body(): void {
  $admin = User::where('email','admin@innoparkit.com')->firstOrFail();
  $html = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->getContent();
  foreach (['admApplyTheme','document.body.classList.toggle(\'dark\',dark)',
   "document.documentElement.classList.toggle('dark',dark)",
   'void document.body.offsetHeight','colorScheme',
   'body.dark .card','html.dark,body.dark'] as $n)
   $this->assertStringContainsString($n,$html,$n);
 }

 public function test_admin_sidebar_one_click_and_groups(): void {
  $admin = User::where('email','admin@innoparkit.com')->firstOrFail();
  $html = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->getContent();
  foreach (['admToggleSidebar(event)','ev.stopPropagation()','adm-sidebar-open',
   'id="sidebarOverlay" onclick="admCloseSidebar()"','admToggleGroup(this)',
   'adm-group-items','touch-action:manipulation','pointer-events:none',
   'aria-controls="sidebar"'] as $n)
   $this->assertStringContainsString($n,$html,$n);
  // Exactly one click handler on the hamburger (no duplicate touch+click).
  $this->assertSame(1,substr_count($html,'admToggleSidebar(event)'));
 }
}
