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
}
