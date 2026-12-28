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
   ->assertSee('html.ip-header-hidden .ipb-nav{top:0!important}',false)
   ->assertSee("important(blogNav, 'top', hidden ? '0px' : headerHeight + 'px')",false)
   ->assertSee("important(header, 'transform', hidden ? 'translateY(-100%)' : 'translateY(0)')",false)
   ->assertSee("addEventListener('scroll'",false)
   ->assertSee('requestAnimationFrame(onScroll)',false);
  // Non-blog page still ships the guard (no blog nav => no hiding).
  $this->get('/')->assertOk()->assertSee('if (!blogNav || !header) return;',false);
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
  foreach (['function applyTheme(dark, persist)','el.classList.toggle(\'dark\', dark)',
   'void body.offsetHeight','colorScheme',
   "important(body, 'background-color', dark ? '#020617' : '#f1f5f9')",
   'body.dark .card','html.dark,body.dark'] as $n)
   $this->assertStringContainsString($n,$html,$n);
 }

 public function test_admin_sidebar_one_click_and_groups(): void {
  $admin = User::where('email','admin@innoparkit.com')->firstOrFail();
  $html = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->getContent();
  foreach (['data-adm-action="sidebar-toggle"','event.stopPropagation()','adm-sidebar-open',
   'id="sidebarOverlay" data-adm-action="sidebar-close"','data-adm-action="group-toggle"',
   'adm-group-items','touch-action:manipulation','pointer-events:none',
   'aria-controls="sidebar"',
   "important(sidebar, 'transform', sidebarOpen ? 'translateX(0)' : 'translateX(-105%)')"] as $n)
   $this->assertStringContainsString($n,$html,$n);
  // One delegated document click listener; no inline chrome handlers.
  $this->assertSame(1,substr_count($html,"document.addEventListener('click', onAdmChromeClick)"));
  $this->assertStringNotContainsString('onclick="adm',$html);
 }
}
