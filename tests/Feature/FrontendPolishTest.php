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
   ->assertSee('html.ip-header-hidden .ipb-nav{top:0!important;position:sticky!important;visibility:visible!important',false)
   ->assertSee('@supports (overflow:clip){html,body{overflow-x:clip}}',false)
   ->assertSee('position:sticky!important;top:var(--ip-header-h,65px)',false)
   ->assertSee("important(blogNav, 'visibility', 'visible')",false)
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
  foreach ([route('admin.theme.toggle'),'id="themeToggle"','html:not(.dark)','html.dark'] as $n)
   $this->assertStringContainsString($n,$html,$n);
 }

 public function test_admin_sidebar_one_click_and_groups(): void {
  $admin = User::where('email','admin@innoparkit.com')->firstOrFail();
  $html = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->getContent();
  foreach (['data-adm-toggle','body.adm-sidebar-open #sidebar',
   'adm-group-items','touch-action:manipulation','pointer-events:none'] as $n)
   $this->assertStringContainsString($n,$html,$n);
  $this->assertStringNotContainsString('data-adm-action',$html);
 }

 public function test_writer_cta_card_gradient_wins_over_card_guard_both_modes(): void {
  // Joy screenshot: light-mode card guard repainted the gradient writer
  // card white, leaving pale #dbeafe text invisible.
  $html = $this->get('/blog')->assertOk()->getContent();
  foreach (['ip-pcard ip-writer-cta',
   'html body .ip-side .ip-writer-cta,html body .ipb-writer,html body .ip-cta-band{',
   'background:linear-gradient(135deg,#1e3a8a,#7c3aed)!important;color:#ffffff!important',
   'html body .ip-side .ip-writer-cta h3{color:#ffffff!important}',
   'html body .ip-side .ip-writer-cta p{color:#dbeafe!important}',
   'background:#ffffff!important;color:#1e3a8a!important',
   'html.dark .ip-side .ip-pcard:not(.ip-writer-cta) p{color:#b6c4d6!important}',
   'html.dark .ip-author-card p{color:#b6c4d6!important}'] as $n)
   $this->assertStringContainsString($n,$html,$n);
  // Writer guard must come after the generic light card guard it beats.
  $this->assertGreaterThan(
   strpos($html,'html:not(.dark) .ip-card,html:not(.dark) .ip-pcard'),
   strpos($html,'html body .ip-side .ip-writer-cta'));
 }
}
