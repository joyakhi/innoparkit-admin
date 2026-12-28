<?php
namespace Tests\Feature;
use App\Models\{Setting, User};
use App\Support\Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThemeControlTest extends TestCase {
 use RefreshDatabase;

 private function admin(): User {
  $this->seed();
  return User::where('email','admin@innoparkit.com')->firstOrFail();
 }

 private function payload(array $over = []): array {
  return array_merge(Theme::defaults(), $over);
 }

 public function test_theme_page_renders_with_preview_and_menu_link(): void {
  $html = $this->actingAs($this->admin())->get(route('admin.theme-control.index'))
   ->assertOk()->getContent();
  foreach (['Theme Control','Primary colour','Accent colour','Background (light)',
   'Background (dark)','Text colour','Heading font','Body font','Border radius',
   'Button style','Header style','Footer style','Logo size','Live preview',
   'theme-preset','Save theme'] as $needle) {
   $this->assertStringContainsString($needle, $html, "missing $needle");
  }
  // Menu link + sidebar/dark chrome untouched
  $this->assertStringContainsString('theme-control', $html);
  $this->assertStringContainsString('data-adm-toggle', $html);
  $this->assertStringContainsString('theme/toggle', $html);
 }

 public function test_guest_cannot_open_theme_control(): void {
  $this->get(route('admin.theme-control.index'))->assertRedirect(route('login'));
 }

 public function test_saving_theme_applies_to_frontend_and_admin(): void {
  $admin = $this->admin();
  $this->actingAs($admin)->put(route('admin.theme-control.update'), $this->payload([
   'primary_color' => '#059669', 'accent_color' => '#0d9488',
   'bg_light' => '#f7fdf9', 'bg_dark' => '#022c22', 'text_color' => '#111827',
   'heading_font' => 'Poppins', 'body_font' => 'Hind Siliguri',
   'border_radius' => 20, 'button_style' => 'outline',
   'header_style' => 'dark', 'footer_style' => 'primary', 'logo_size' => 48,
  ]))->assertRedirect(route('admin.theme-control.index'))->assertSessionHas('success');

  $this->assertSame('#059669', Setting::get('theme_primary_color'));
  $this->assertSame('Poppins', Theme::get()['heading_font']);

  $home = $this->get('/')->assertOk()->getContent();
  foreach (['--theme-primary:#059669','--theme-accent:#0d9488','--theme-bg-dark:#022c22',
   '--theme-radius:20px','--theme-logo-size:48px',"'Poppins'",'Hind+Siliguri',
   'fonts.googleapis.com'] as $needle) {
   $this->assertStringContainsString($needle, $home, "frontend missing $needle");
  }
  $dash = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->getContent();
  $this->assertStringContainsString('--theme-primary:#059669', $dash);
  $this->assertStringContainsString('--adm-sky:#059669', $dash);
 }

 public function test_defaults_are_navy_sky_and_reset_restores_them(): void {
  $admin = $this->admin();
  $this->assertSame('#0284c7', Theme::get()['primary_color']);
  $this->actingAs($admin)->put(route('admin.theme-control.update'),
   $this->payload(['primary_color' => '#e11d48']));
  $this->assertSame('#e11d48', Theme::get()['primary_color']);
  $this->actingAs($admin)->post(route('admin.theme-control.reset'))
   ->assertRedirect(route('admin.theme-control.index'));
  $this->assertSame(Theme::defaults(), Theme::get());
 }

 public function test_invalid_values_are_rejected_and_bad_db_value_falls_back(): void {
  $admin = $this->admin();
  $this->actingAs($admin)->put(route('admin.theme-control.update'), $this->payload([
   'primary_color' => 'red;}</style><script>alert(1)</script>',
   'heading_font' => 'Comic Sans MS', 'border_radius' => 99, 'button_style' => 'blink',
  ]))->assertSessionHasErrors(['primary_color','heading_font','border_radius','button_style']);
  $this->assertSame('#0284c7', Theme::get()['primary_color']);

  Setting::set('theme_primary_color', 'not-a-colour');
  $this->assertSame('#0284c7', Theme::get()['primary_color']);
  $this->get('/')->assertOk()->assertDontSee('not-a-colour');
 }

 public function test_expanded_theme_controls_presets_and_preview(): void {
  $this->assertGreaterThanOrEqual(12, count(Theme::PRESETS));
  foreach (Theme::PRESETS as $preset) {
   foreach (Theme::COLOR_KEYS as $key) {
    $this->assertArrayHasKey($key, $preset['colors'], $preset['name']." missing $key");
    $this->assertTrue(Theme::valid($key, $preset['colors'][$key]));
   }
  }
  $admin = $this->admin();
  $html = $this->actingAs($admin)->get(route('admin.theme-control.index'))
   ->assertOk()->getContent();
  foreach (['Preset palettes','Gradient start','Gradient end','Muted text','Card background',
   'Border colour','Alternate section bg','Link colour','Link hover','Badge background',
   'Badge text','Sidebar background','Sidebar text','Topbar background','Topbar text',
   'Hero gradient start','Hero gradient end','Shadow intensity','Spacing density',
   'Container width','Animation','pvHero','pvSidebar','pvTopbar','pvAlt','Ocean Teal',
   'Charcoal Red','Lavender Soft'] as $needle) {
   $this->assertStringContainsString($needle, $html, "missing $needle");
  }

  $this->actingAs($admin)->put(route('admin.theme-control.update'), $this->payload([
   'gradient_start' => '#111111', 'gradient_end' => '#222222',
   'card_bg' => '#fefefe', 'border_color' => '#dddddd', 'muted_text' => '#555555',
   'link_color' => '#aa0000', 'link_hover' => '#880000',
   'badge_bg' => '#ffeecc', 'badge_text' => '#664400',
   'sidebar_bg' => '#101828', 'sidebar_text' => '#f8fafc',
   'topbar_bg' => '#202938', 'topbar_text' => '#ffffff',
   'hero_gradient_start' => '#030712', 'hero_gradient_end' => '#1e3a8a',
   'section_alt_bg' => '#eef6ff', 'shadow_intensity' => 'strong',
   'spacing_density' => 'spacious', 'container_width' => 1440, 'animation' => 'off',
  ]))->assertRedirect(route('admin.theme-control.index'))->assertSessionHas('success');

  $home = $this->get('/')->assertOk()->getContent();
  foreach (['--theme-gradient-start:#111111','--theme-card:#fefefe','--theme-border:#dddddd',
   '--theme-muted:#555555','--theme-link:#aa0000','--theme-link-hover:#880000',
   '--theme-badge-bg:#ffeecc','--theme-sidebar-bg:#101828','--theme-topbar-bg:#202938',
   '--theme-hero-start:#030712','--theme-hero-end:#1e3a8a','--theme-section-alt:#eef6ff',
   '--theme-container:1440px','--theme-section-pad:6rem',
   'animation:none!important'] as $needle) {
   $this->assertStringContainsString($needle, $home, "frontend missing $needle");
  }
  $dash = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->getContent();
  $this->assertStringContainsString('#sidebar{background:var(--theme-sidebar-bg)', $dash);
  $this->assertStringContainsString('data-adm-toggle', $dash);

  // Invalid expanded values rejected.
  $this->actingAs($admin)->put(route('admin.theme-control.update'), $this->payload([
   'sidebar_bg' => 'blue', 'shadow_intensity' => 'huge',
   'spacing_density' => 'wide', 'container_width' => 5000, 'animation' => 'blink',
  ]))->assertSessionHasErrors(['sidebar_bg','shadow_intensity','spacing_density',
   'container_width','animation']);
 }

 public function test_dark_mode_cards_stay_readable_despite_light_theme_palette(): void {
  $this->seed();
  // Light palette like every preset: white cards, dark text.
  Setting::set('theme_card_bg', '#ffffff');
  Setting::set('theme_text_color', '#0f172a');
  Setting::set('theme_muted_text', '#475569');
  Setting::set('theme_badge_bg', '#e0f2fe');
  Setting::set('theme_link_color', '#334155');

  foreach (['/', '/blog', '/services'] as $url) {
   $html = $this->get($url)->assertOk()->getContent();
   // Root cause regression: dark class is on <html>, never gate on body.
   $this->assertStringNotContainsString('body:not(.dark) .ip-home', $html, $url);
   $this->assertStringContainsString('html:not(.dark) .ip-home', $html, $url);
   // Final-word dark card guard: dark bg + light heading/muted/link.
   foreach (['FINAL card contrast guard',
    'html.dark .ip-home,html.dark .ip-page{--ink:#f1f5f9!important',
    '--card:#0f172a!important',
    'html.dark .ip-card,html.dark .ip-pcard',
    'background:#0f172a!important;color:#f1f5f9!important',
    'html.dark .ip-card h3', 'html.dark .ip-faq summary',
    'html.dark .ip-tcard .ip-quote-txt', 'html.dark .ip-work-in>div',
    'html.dark .ip-more', 'color:#7dd3fc!important',
    'html.dark .ip-eyebrow', 'html.dark [data-poll-opt]',
    'html.dark .ip-input', 'ip-glass{background:rgba(255,255,255,.07)!important',
    // Light mode keeps the paired theme colours.
    'html:not(.dark) .ip-card,html:not(.dark) .ip-pcard',
    'background:var(--theme-card)!important;color:var(--theme-text)!important',
   ] as $needle) {
    $this->assertStringContainsString($needle, $html, "$url missing $needle");
   }
  }
  // No inline dark-on-dark heading left on the blog index.
  $this->assertStringNotContainsString('color:#0f172a">Latest Posts',
   $this->get('/blog')->assertOk()->getContent());
 }

 public function test_light_mode_dark_sections_and_filled_buttons_stay_readable(): void {
  $this->seed();
  // Joy (light mode): AI Services heading dark-on-dark, hero primary button
  // blue-on-blue. Root cause: html:not(.dark) .ip-h2 (0,2,1 !important) and
  // html:not(.dark) a link colour (0,1,2) beat the old .ip-dark .ip-h2
  // (0,2,0) and .ip-btn-p (0,1,0). Guard selectors must out-specify both.
  foreach (['/', '/blog', '/services'] as $url) {
   $html = $this->get($url)->assertOk()->getContent();
   foreach ([
    'html body .ip-home .ip-dark .ip-h2',
    'html body .ip-home .ip-dark .ip-sub',
    'html body .ip-hero .ip-slide h1',
    'html body .ip-cta-band h2',
    'html body a.ip-btn-p,html body button.ip-btn-p,html body a.ip-btn-g',
    'html body a.ip-btn2-p',
    'html body .ipb-nav-ticker a',
    'html body .ipb-slide h2 a',
    'html body .ip-footer a,html body .ip-footer-contact li',
    'html body .ip-cookies a',
    'color:#ffffff!important',
   ] as $needle) {
    $this->assertStringContainsString($needle, $html, "$url missing $needle");
   }
   // The losing low-specificity forms must not come back as the only guard.
   $this->assertStringNotContainsString(
    '.ip-dark .ip-h2,.ip-glass h3,.ip-cta-band h2,.ip-slide h1,.ip-slide h2{color:#ffffff!important}',
    $html, $url);
  }
  // Outline button style: themed buttons keep primary text (transparent bg),
  // homepage gradient primary stays white.
  Setting::set('theme_button_style', 'outline');
  $html = $this->get('/')->assertOk()->getContent();
  $this->assertStringNotContainsString('html body a.ip-btn2-p', $html);
  $this->assertStringContainsString('html body a.ip-btn-p', $html);
 }

 public function test_admin_dark_sidebar_topbar_text_stays_visible(): void {
  // Joy screenshot: admin dark sidebar menu labels dark-on-dark, only the
  // active FAQ item visible. Theme sidebar_text is a light-palette colour
  // applied via #sidebar .navlink, beating admin-css dark rules.
  $admin = $this->admin();
  foreach (['admin.dashboard','admin.faqs.index','admin.settings.index'] as $route) {
   $html = $this->actingAs($admin)->withCookie('theme','dark')
    ->get(route($route))->assertOk()->getContent();
   foreach (['FINAL admin dark chrome guard',
    'html.dark body #sidebar,html body.dark #sidebar{background:#0f172a!important;color:#e2e8f0!important',
    'html.dark body #sidebar .adm-group,html body.dark #sidebar .adm-group{color:#94a3b8!important}',
    'html.dark body #sidebar .navlink,html body.dark #sidebar .navlink{color:#cbd5e1!important',
    'html.dark body #sidebar .navlink:hover',
    'html.dark body #sidebar .navlink.active',
    'html.dark body .adm-topbar,html body.dark .adm-topbar{background:#0f172a!important;color:#f1f5f9!important',
    'html.dark body .dropdown-menu .navlink',
    'html.dark body .adm-main h1',
    'html.dark body .adm-main table td',
    'data-adm-toggle', 'data-adm-close',
    'html body .adm-main .btn-primary,html body .adm-topbar .btn-primary',
    'html body .adm-main .btn-danger',
   ] as $needle) {
    $this->assertStringContainsString($needle, $html, "$route missing $needle");
   }
   // Guard must come after the unconditional theme sidebar colour rule.
   $this->assertGreaterThan(
    strpos($html, '#sidebar .navlink,#sidebar .adm-group{color:var(--theme-sidebar-text)}'),
    strpos($html, 'FINAL admin dark chrome guard'), $route);
  }
 }
}
