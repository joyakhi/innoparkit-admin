<?php
namespace Tests\Feature;
use App\Models\{AdSpace, Setting, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
class SeoAndAdTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(); }
 private function admin(): User { return User::where('email','admin@innoparkit.com')->firstOrFail(); }

 public function test_ad_code_alone_saves_without_url_or_image(): void {
  $space = AdSpace::byKey('header');
  $this->actingAs($this->admin())->put('/admin/ad-spaces/'.$space->id,[
   'desktop_code'=>'<div>ONLY-CODE-AD</div>','desktop_url'=>'','mobile_code'=>'<div>M-CODE</div>','mobile_url'=>'',
  ])->assertRedirect()->assertSessionHasNoErrors();
  $space->refresh();
  $this->assertSame('<div>ONLY-CODE-AD</div>',$space->desktop_code);
  $this->assertNull($space->desktop_url);
  $this->get('/')->assertOk()->assertSee('ONLY-CODE-AD',false);
 }
 public function test_create_ad_code_with_image_and_url_saves_without_code(): void {
  Storage::fake('public');
  $space = AdSpace::byKey('sidebar-1');
  $this->actingAs($this->admin())->put('/admin/ad-spaces/'.$space->id,[
   'desktop_code'=>'','desktop_url'=>'example.com/landing',
   'desktop_image'=>UploadedFile::fake()->image('ad.jpg',300,250),
  ])->assertRedirect()->assertSessionHasNoErrors();
  $space->refresh();
  $this->assertSame('https://example.com/landing',$space->desktop_url);
  $this->assertNotNull($space->desktop_image);
 }
 public function test_ad_image_cropped_to_exact_configured_size(): void {
  Storage::fake('public');
  $space = AdSpace::byKey('header'); // 728x90 desktop, 468x60 mobile
  $this->actingAs($this->admin())->put('/admin/ad-spaces/'.$space->id,[
   'desktop_code'=>'','desktop_url'=>'example.com','desktop_width'=>728,'desktop_height'=>90,
   'desktop_fit'=>'crop','desktop_image'=>UploadedFile::fake()->image('big.jpg',1600,1200),
   'mobile_code'=>'','mobile_url'=>'example.com','mobile_width'=>468,'mobile_height'=>60,
   'mobile_fit'=>'crop','mobile_crop_x'=>0.1,'mobile_crop_y'=>0.2,'mobile_crop_w'=>0.8,'mobile_crop_h'=>0.1026,
   'mobile_image'=>UploadedFile::fake()->image('big2.png',1200,900),
  ])->assertRedirect()->assertSessionHasNoErrors();
  $space->refresh();
  foreach ([['desktop_image',728,90],['mobile_image',468,60]] as [$f,$w,$h]) {
   $info = getimagesizefromstring(Storage::disk('public')->get($space->$f));
   $this->assertSame([$w,$h],[$info[0],$info[1]],$f);
  }
 }
 public function test_ad_image_contain_exact_size_and_ui_options(): void {
  Storage::fake('public');
  $space = AdSpace::byKey('sidebar-1'); // 300x250
  $this->actingAs($this->admin())->get('/admin/ad-spaces?space=header')->assertOk()
   ->assertSee('Option A')->assertSee('Option B')->assertSee('Final banner preview')
   ->assertSee('Crop to fill')->assertSee('Contain whole image');
  $this->actingAs($this->admin())->put('/admin/ad-spaces/'.$space->id,[
   'desktop_code'=>'','desktop_url'=>'example.com','desktop_width'=>300,'desktop_height'=>250,
   'desktop_fit'=>'contain','desktop_image'=>UploadedFile::fake()->image('wide.jpg',1200,300),
  ])->assertRedirect()->assertSessionHasNoErrors();
  $space->refresh();
  $info = getimagesizefromstring(Storage::disk('public')->get($space->desktop_image));
  $this->assertSame([300,250],[$info[0],$info[1]]);
 }
 public function test_seo_tools_page_and_settings_wire_into_head(): void {
  $this->actingAs($this->admin())->get('/admin/seo-tools')->assertOk()
   ->assertSee('SEO Tools')->assertSee('Site Title')->assertSee('Home Title')
   ->assertSee('Google Indexing API')->assertSee('Read the documentation before enabling')
   ->assertSee('Google Analytics')->assertSee('Generated Sitemaps')
   ->assertSee('49,000')->assertSee('/cron/update-sitemap');
  // Indexing API defaults OFF
  $this->assertSame('0',Setting::get('seo_indexing_api_status','0'));
  $this->actingAs($this->admin())->put('/admin/seo-tools/settings',[
   'seo_site_title'=>'InnoPark IT','seo_home_title'=>'InnoPark IT — Digital Agency',
   'seo_site_description'=>'SEO description test','seo_keywords'=>'web, design, ai',
   'seo_gsc_verification'=>'gsc-token-123',
  ])->assertRedirect();
  $this->actingAs($this->admin())->put('/admin/seo-tools/analytics',[
   'seo_ga_code'=>'<!--GA-TEST-CODE-->'])->assertRedirect();
  $this->get('/')->assertOk()->assertSee('InnoPark IT — Digital Agency')
   ->assertSee('SEO description test')->assertSee('web, design, ai')
   ->assertSee('gsc-token-123')->assertSee('GA-TEST-CODE',false)
   ->assertSee('og:title',false);
 }
 public function test_sitemap_generation_refresh_download_delete_and_cron(): void {
  $this->get('/sitemap.xml')->assertOk()->assertSee('<urlset',false)->assertSee('/blog/',false);
  $this->actingAs($this->admin())->post('/admin/seo-tools/sitemap-refresh')->assertRedirect();
  $this->assertFileExists(public_path('sitemap.xml'));
  $this->actingAs($this->admin())->get('/admin/seo-tools/sitemap-download')->assertOk();
  $this->actingAs($this->admin())->delete('/admin/seo-tools/sitemap-delete')->assertRedirect();
  $this->assertFileDoesNotExist(public_path('sitemap.xml'));
  $this->get('/cron/update-sitemap')->assertOk();
  $this->assertFileExists(public_path('sitemap.xml'));
  @unlink(public_path('sitemap.xml'));
 }
 public function test_frontend_titles_render_not_raw_blade(): void {
  foreach (['/','/services','/about','/contact','/blog'] as $url) {
   $html=$this->get($url)->assertOk()->getContent();
   $this->assertStringNotContainsString("@yield('title'",$html,$url);
   $this->assertMatchesRegularExpression('/<title>[^<]*InnoPark IT<\/title>/',$html,$url);
  }
  $this->get('/')->assertSee('<title>Tech Solutions, Graphics, Video, Web &amp; App Development · InnoPark IT</title>',false);
  $this->get('/services')->assertSee('<title>Our Services · InnoPark IT</title>',false);
 }
 public function test_ad_image_never_cropped_css(): void {
  $space = AdSpace::byKey('header');
  $space->update(['desktop_code'=>null,'mobile_code'=>null,
   'desktop_image'=>'images/logo.svg','desktop_url'=>'https://example.com',
   'mobile_image'=>'images/logo.svg','mobile_url'=>'https://example.com']);
  $html = $this->get('/')->assertOk()->getContent();
  // Self-contained ad CSS: no utility dependence, no clipping
  $this->assertStringContainsString('.ip-ad img{max-width:100%!important;height:auto!important;object-fit:contain',$html);
  $this->assertStringContainsString('@media (min-width:993px)',$html);
  $this->assertStringContainsString('ip-ad-desktop',$html);
  $this->assertStringContainsString('ip-ad-mobile',$html);
  // Configured size is a max, not a forced crop
  $this->assertStringContainsString('max-width:min(100%,728px)',$html);
  $this->assertStringContainsString('max-width:min(100%,468px)',$html);
  $this->assertStringContainsString('object-fit:contain',$html);
 }
 public function test_homepage_premium_slider_present(): void {
  $this->get('/')->assertOk()->assertSee('ip-hero',false)->assertSee('ip-slide',false)
   ->assertSee('AI Solutions')->assertSee('Our Services')->assertSee('Instant Quote Calculator')
   ->assertSee('What Clients Say')->assertSee('Frequently Asked Questions');
 }
 public function test_header_footer_whatsapp_chrome(): void {
  $html=$this->get('/')->assertOk()->getContent();
  $this->assertStringContainsString('class="ip-header"',$html);
  $this->assertStringContainsString('ip-mobile-menu',$html);
  $this->assertStringContainsString('Get a Quote',$html);
  $this->assertStringContainsString('class="ip-footer"',$html);
  $this->assertStringContainsString('Quick Links',$html);
  $this->assertStringContainsString('ip-footer-bottom',$html);
  // WhatsApp floating bottom-right, self-contained CSS, wa.me link
  $this->assertStringContainsString('class="ip-wa"',$html);
  $this->assertStringContainsString('.ip-wa{position:fixed;right:18px;bottom:18px;z-index:999',$html);
  $this->assertStringContainsString('https://wa.me/8801712916848',$html);
  // WhatsApp not inside header
  $header=substr($html,strpos($html,'<header'),strpos($html,'</header>')-strpos($html,'<header'));
  $this->assertStringNotContainsString('wa.me',$header);
 }

 public function test_header_code_saves_despite_seeded_relative_image_url(): void {
  // Regression: seeded house image URL '/services' sat in Option B box;
  // choosing Option A code used to fail url validation silently.
  $space = AdSpace::byKey('header');
  $this->assertSame('/services',$space->desktop_url);
  $this->actingAs($this->admin())->put('/admin/ad-spaces/'.$space->id,[
   'desktop_mode'=>'code','desktop_code'=>'<div>HEADER-CODE-AD</div>','desktop_url'=>'/services',
   'mobile_mode'=>'code','mobile_code'=>'<div>HEADER-M-CODE</div>','mobile_url'=>'/services',
  ])->assertRedirect()->assertSessionHasNoErrors();
  $space->refresh();
  $this->assertSame('<div>HEADER-CODE-AD</div>',$space->desktop_code);
  $this->assertNull($space->desktop_url); $this->assertNull($space->desktop_image);
  $this->get('/')->assertOk()->assertSee('HEADER-CODE-AD',false)
   ->assertSee('ip-header-ad',false)->assertSee('FINAL dark cards',false)
   ->assertSee('body.dark .ip-card',false);
  // Relative URL still valid in image mode; None clears everything.
  $this->actingAs($this->admin())->put('/admin/ad-spaces/'.$space->id,[
   'desktop_mode'=>'image','desktop_url'=>'/services',
   'desktop_image'=>\Illuminate\Http\UploadedFile::fake()->image('h.jpg',728,90),
   'mobile_mode'=>'none',
  ])->assertRedirect()->assertSessionHasNoErrors();
  $space->refresh();
  $this->assertSame('/services',$space->desktop_url);
  $this->assertNull($space->desktop_code); $this->assertNotNull($space->desktop_image);
  $this->assertNull($space->mobile_code); $this->assertNull($space->mobile_image);
  // Empty chosen option errors loudly instead of silent empty save.
  $this->actingAs($this->admin())->put('/admin/ad-spaces/'.$space->id,[
   'desktop_mode'=>'code','desktop_code'=>'','mobile_mode'=>'none',
  ])->assertSessionHasErrors('desktop_code');
 }
}
