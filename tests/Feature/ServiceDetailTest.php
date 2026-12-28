<?php
namespace Tests\Feature;
use App\Models\{Service, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class ServiceDetailTest extends TestCase {
 use RefreshDatabase;
 public function test_seeded_services_have_detail_pages(): void {
  $this->get('/')->assertOk(); // triggers ensureSeeded
  $this->assertSame(9, Service::count());
  foreach (Service::all() as $svc) {
   $this->assertNotEmpty($svc->slug);
   $this->assertNotEmpty($svc->content);
   $this->assertNotEmpty($svc->featureList());
   $this->get('/services/'.$svc->slug)->assertOk()
    ->assertSee($svc->title)->assertSee('Related Services')
    ->assertSee("What's included", false);
  }
 }
 public function test_homepage_and_services_learn_more_link_to_detail(): void {
  $this->get('/')->assertOk()->assertSee('/services/graphics-design', false)
   ->assertSee('Learn more');
  $this->get('/services')->assertOk()->assertSee('/services/video-editing', false)
   ->assertSee('Learn More');
 }
 public function test_unknown_service_404_and_inactive_hidden(): void {
  $this->get('/services/nope-nope')->assertNotFound();
  $this->get('/'); $svc = Service::first(); $svc->update(['is_active'=>false]);
  $this->get('/services/'.$svc->slug)->assertNotFound();
 }
 public function test_admin_can_edit_detail_fields(): void {
  $admin = User::where('email','admin@innoparkit.com')->firstOrFail();
  $this->get('/'); $svc = Service::where('slug','graphics-design')->firstOrFail();
  $this->actingAs($admin)->get('/admin/services/'.$svc->id.'/edit')->assertOk()
   ->assertSee('Detail page content')->assertSee('Features (one per line)')
   ->assertSee('SEO title');
  $this->actingAs($admin)->put('/admin/services/'.$svc->id, [
   'icon'=>'pen','title'=>'Graphics Design','slug'=>'graphics-design',
   'description'=>'New desc','content'=>'<h2>Custom heading</h2><p>Custom body</p>',
   'features'=>"Logo design\nBrand kit",'price_from'=>'From $99',
   'cta_text'=>'Start Now','cta_link'=>'/contact?subject=Graphics',
   'seo_title'=>'Graphics Design Services','seo_description'=>'Best graphics design.',
   'sort_order'=>0,'is_active'=>1,
  ])->assertRedirect(route('admin.services.index'));
  $this->get('/services/graphics-design')->assertOk()
   ->assertSee('Custom heading')->assertSee('Logo design')
   ->assertSee('From $99')->assertSee('Start Now')
   ->assertSee('Graphics Design Services');
 }
 public function test_slug_auto_generated_and_unique_validated(): void {
  $admin = User::factory()->create(); $admin->assignRole('Super Admin');
  $this->actingAs($admin)->post('/admin/services', [
   'icon'=>'code','title'=>'New Cool Service','is_active'=>1,
  ])->assertRedirect(route('admin.services.index'));
  $this->assertSame('new-cool-service', Service::where('title','New Cool Service')->value('slug'));
  $this->get('/services/new-cool-service')->assertOk()->assertSee('New Cool Service');
  $this->actingAs($admin)->post('/admin/services', [
   'icon'=>'code','title'=>'Copy','slug'=>'new-cool-service','is_active'=>1,
  ])->assertSessionHasErrors('slug');
 }
 protected function setUp(): void {
  parent::setUp();
  $this->seed();
 }

 public function test_detail_works_when_live_db_has_no_slug_yet(): void {
  $this->get('/')->assertOk();
  // Simulate live DB before detail migration/backfill: no slug values.
  \Illuminate\Support\Facades\DB::table('services')->update(['slug'=>null]);
  $this->get('/')->assertOk()->assertSee('/services/graphics-design', false);
  $this->get('/services/graphics-design')->assertOk()->assertSee('Graphics Design');
  $this->get('/services/web-design-development')->assertOk();
  // Even with the slug column entirely missing (pre-migration live DB).
  \Illuminate\Support\Facades\Schema::table('services', fn($t)=>$t->dropUnique(['slug']));
  \Illuminate\Support\Facades\Schema::table('services', fn($t)=>$t->dropColumn('slug'));
  $this->get('/services/graphics-design')->assertOk()->assertSee('Graphics Design');
  // Boot must auto-migrate the detail columns on such a live DB.
  $provider = file_get_contents(base_path('app/Providers/AppServiceProvider.php'));
  $this->assertStringContainsString("hasColumn('services','slug')", $provider);
 }

 public function test_services_page_cards_stacked_responsive(): void {
  $this->get('/services')->assertOk()
   ->assertSee('ip-svcs', false)->assertSee('ip-svc-card', false)
   ->assertSee('grid-template-columns:1fr', false)
   ->assertSee('overflow-wrap:anywhere', false)
   ->assertDontSee('ip-svc-row', false);
 }
}
