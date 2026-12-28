<?php
namespace Tests\Feature;
use App\Models\{Setting,User};
use App\Support\ContactMap;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class ContactMapTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 private function user(string $email): User { return User::where('email',$email)->first(); }

 public function test_contact_page_shows_address_map_no_api_key(): void {
  $this->get('/contact')->assertOk()
   ->assertSee('Find Us')->assertSee('Kishoreganj, Dhaka, Bangladesh')
   ->assertSee('https://www.google.com/maps?q=Kishoreganj%2C%20Dhaka%2C%20Bangladesh&amp;output=embed',false)
   ->assertSee('Get Directions')->assertSee('ip-map',false)
   ->assertDontSee('maps/api',false);
 }
 public function test_map_follows_admin_address_and_can_hide(): void {
  Setting::set('contact_address','Eidgah Road, Kishoreganj 2300');
  $this->get('/contact')->assertOk()
   ->assertSee('Eidgah%20Road%2C%20Kishoreganj%202300',false);
  Setting::set('show_contact_map','0');
  $this->get('/contact')->assertOk()->assertDontSee('Find Us');
 }
 public function test_custom_embed_iframe_accepted_evil_rejected(): void {
  $embed='https://www.google.com/maps/embed?pb=!1m18!1m12!3d24.43!2d90.78';
  Setting::set('contact_map_embed','<iframe src="'.$embed.'" width="600"></iframe>');
  $this->assertSame($embed,ContactMap::embedUrl());
  $this->get('/contact')->assertOk()->assertSee($embed,false);
  Setting::set('contact_map_embed','<iframe src="https://evil.example/maps/embed"></iframe><script>alert(1)</script>');
  $this->assertStringContainsString('output=embed',ContactMap::embedUrl());
  $this->get('/contact')->assertOk()->assertDontSee('evil.example')->assertDontSee('alert(1)',false);
 }
 public function test_admin_edits_map_in_settings_contact(): void {
  $super=$this->user('admin@innoparkit.com');
  $this->actingAs($super)->get('/admin/settings?tab=contact')->assertOk()
   ->assertSee('Contact Page Map')->assertSee('Show Map on Contact Page')
   ->assertSee('contact_map_embed',false)->assertSee('Contact &amp; Map',false);
  $this->actingAs($super)->put('/admin/settings',['_tab'=>'contact',
   'contact_address'=>'Kishoreganj, Dhaka, Bangladesh','contact_email'=>'info@innoparkit.com',
   'show_contact_map'=>'1','show_contact_in_footer'=>'1',
   'contact_map_embed'=>'https://www.google.com/maps/embed?pb=abc'])->assertRedirect();
  $this->assertSame('https://www.google.com/maps/embed?pb=abc',Setting::get('contact_map_embed'));
  $this->assertSame('1',Setting::get('show_contact_map'));
 }
 public function test_contact_permission_guards(): void {
  $editor=$this->user('nahid@innoparkit.com'); // contact.view, no settings/contact.edit
  $this->actingAs($editor)->get('/admin/settings?tab=contact')->assertOk();
  $this->actingAs($editor)->get('/admin/settings?tab=general')->assertForbidden();
  $this->actingAs($editor)->put('/admin/settings',['_tab'=>'contact','contact_map_embed'=>'x'])->assertForbidden();
  $viewer=$this->user('neo@innoparkit.com');
  $this->actingAs($viewer)->get('/admin/settings?tab=contact')->assertForbidden();
  $this->actingAs($viewer)->get('/admin')->assertOk()->assertDontSee('Contact &amp; Map',false);
 }
 public function test_new_modules_guarded_and_super_has_all(): void {
  $super=$this->user('admin@innoparkit.com');
  foreach(['gallery-categories.view','preferences.edit','contact.edit','rss.edit','cache.edit','storage.manage'] as $p)
   $this->assertTrue($super->can($p),$p);
  $viewer=$this->user('neo@innoparkit.com');
  foreach(['/admin/gallery-categories','/admin/preferences','/admin/rss-feeds','/admin/cache-system','/admin/storage'] as $url)
   $this->actingAs($viewer)->get($url)->assertForbidden($url);
  $this->actingAs($viewer)->get('/admin/profile')->assertOk();
  $editor=$this->user('nahid@innoparkit.com');
  $this->actingAs($editor)->get('/admin/gallery-categories')->assertOk();
  $this->actingAs($editor)->get('/admin/preferences')->assertForbidden();
  $this->actingAs($editor)->get('/admin/cache-system')->assertForbidden();
 }
}
