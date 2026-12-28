<?php
namespace Tests\Feature;
use App\Models\User;
use App\Support\PermissionMatrix;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;
class PermissionMatrixTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 private function user(string $email): User { return User::where('email',$email)->first(); }
 public function test_matrix_counts_and_roles(): void {
  $this->assertCount(39,PermissionMatrix::$modules);
  $this->assertCount(195,PermissionMatrix::all());
  $this->assertSame(195,Role::where('name','Super Admin')->first()->permissions()->count());
  $this->assertSame(190,Role::where('name','Admin')->first()->permissions()->count());
  $this->assertFalse(Role::where('name','Admin')->first()->hasPermissionTo('permissions.view'));
  foreach(['sliders.view','services.edit','faqs.view','pages.edit','navigation.edit','widgets.edit','polls.edit','theme.edit','albums.create','rewards.view','system.edit','writers.edit'] as $p)
   $this->assertTrue($this->user('joy@innoparkit.com')->can($p),$p);
 }
 public function test_editor_writer_viewer_boundaries(): void {
  $editor=$this->user('nahid@innoparkit.com');
  $this->actingAs($editor)->get('/admin/sliders')->assertOk();
  $this->actingAs($editor)->get('/admin/services')->assertOk();
  $this->actingAs($editor)->get('/admin/ad-spaces')->assertForbidden();
  $this->actingAs($editor)->get('/admin/settings')->assertForbidden();
  $this->actingAs($editor)->get('/admin/theme-control')->assertForbidden();
  $viewer=$this->user('neo@innoparkit.com');
  $this->actingAs($viewer)->get('/admin')->assertOk()->assertDontSee('Ad Spaces')->assertDontSee('Writer Applications');
  $this->actingAs($viewer)->get('/admin/writer-applications')->assertForbidden();
  $this->actingAs($viewer)->get('/admin/settings')->assertForbidden();
  $this->actingAs($viewer)->get('/admin/posts')->assertForbidden();
  $writer=User::create(['name'=>'W','email'=>'w@test.com','password'=>bcrypt('password'),'is_active'=>true]);
  $writer->assignRole('Writer');
  $this->actingAs($writer)->get('/admin/rewards')->assertOk();
  $this->actingAs($writer)->get('/admin/settings')->assertForbidden();
  $this->actingAs($writer)->get('/admin/writer-applications')->assertForbidden();
 }
 public function test_missing_modules_work(): void {
  $super=$this->user('admin@innoparkit.com');
  foreach(['/admin/albums','/admin/gallery-categories','/admin/preferences',
    '/admin/settings?tab=language','/admin/settings?tab=social-login','/admin/settings?tab=route',
    '/admin/posts?flag=breaking','/admin/posts?status=scheduled'] as $url)
   $this->actingAs($super)->get($url)->assertOk($url);
  $this->actingAs($super)->post('/admin/gallery-categories',['name'=>'Events'])->assertRedirect();
  $this->actingAs($super)->post('/admin/albums',['name'=>'Launch'])->assertRedirect();
  $this->assertDatabaseHas('albums',['name'=>'Launch']);
  $this->actingAs($super)->put('/admin/preferences',['pref_breaking_ticker'=>'1'])->assertRedirect();
  $this->assertSame('1',\App\Models\Setting::get('pref_breaking_ticker'));
  $this->actingAs($super)->put('/admin/settings',['_tab'=>'language','app_name'=>'InnoPark IT','language_name'=>'English','language_code'=>'en-US','language_direction'=>'ltr'])->assertRedirect();
  $this->assertSame('en-US',\App\Models\Setting::get('language_code'));
 }
 public function test_role_form_grouped(): void {
  $super=$this->user('admin@innoparkit.com');
  $this->actingAs($super)->get('/admin/roles/create')->assertOk()
   ->assertSee('Permissions by module')->assertSee('sliders.view')->assertSee('theme.edit');
 }
}
