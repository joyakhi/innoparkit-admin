<?php
namespace Tests\Feature;
use App\Models\{AdSpace, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
/** Joy: ad image upload showed nowhere except Header (seeded images/...).
 *  Uploads live in storage/app/public; flattened deploy has no symlink,
 *  so /storage/{path} must serve them for every space, desktop+mobile. */
class AdImageServingTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(); }
 private function admin(): User { return User::where('email','admin@innoparkit.com')->firstOrFail(); }

 public function test_uploaded_ad_image_served_for_all_11_spaces_desktop_and_mobile(): void {
  Storage::fake('public');
  $this->assertSame(11,AdSpace::count());
  foreach (AdSpace::orderBy('sort_order')->get() as $space) {
   $this->actingAs($this->admin())->put('/admin/ad-spaces/'.$space->id,[
    'desktop_mode'=>'image','desktop_url'=>'example.com',
    'desktop_image'=>UploadedFile::fake()->image('d.jpg',800,400),
    'mobile_mode'=>'image','mobile_url'=>'example.com',
    'mobile_image'=>UploadedFile::fake()->image('m.jpg',800,400),
   ])->assertRedirect()->assertSessionHasNoErrors();
   $space->refresh();
   foreach (['desktop','mobile'] as $d) {
    $path = $space->{"{$d}_image"};
    $this->assertNotNull($path,"{$space->key} $d image saved");
    Storage::disk('public')->assertExists($path);
    $url = AdSpace::imageUrl($path);
    $this->assertStringContainsString('/storage/'.$path,$url);
    // Frontend banner + admin preview use that URL, and it actually serves.
    $this->assertStringContainsString($url,$space->bannerHtml($d));
    $this->get('/storage/'.$path)->assertOk()
     ->assertHeader('Content-Type','image/jpeg');
   }
   // Admin preview (Current ad image) points at the served URL.
   $this->actingAs($this->admin())->get('/admin/ad-spaces?space='.$space->key)
    ->assertOk()->assertSee(AdSpace::imageUrl($space->desktop_image),false)
    ->assertSee(AdSpace::imageUrl($space->mobile_image),false);
  }
 }
 public function test_public_storage_route_blocks_traversal_and_non_images(): void {
  Storage::fake('public');
  Storage::disk('public')->put('ads/ok.jpg','x');
  $this->get('/storage/ads/ok.jpg')->assertOk();
  $this->get('/storage/ads/missing.jpg')->assertNotFound();
  $this->get('/storage/ads/evil.php')->assertNotFound();
  $this->get('/storage/..%2F.env')->assertNotFound();
 }
 public function test_seeded_header_image_url_unchanged(): void {
  $this->assertStringEndsWith('/images/house-ad.svg',
   AdSpace::imageUrl('images/house-ad.svg'));
 }
}
