<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class FrontendUserStatusTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(); }

 public function test_guest_sees_login_and_become_a_writer_in_headers(): void {
  foreach (['/','/blog'] as $url) {
   $this->get($url)->assertOk()
    ->assertSee('data-guest-links',false)
    ->assertSee('>Login</a>',false)
    ->assertSee('Become a Writer')
    ->assertDontSee('data-user-status',false)
    ->assertDontSee('>Logout</button>',false);
  }
 }

 public function test_admin_sees_name_role_and_dropdown_on_frontend(): void {
  $admin = User::where('email','admin@innoparkit.com')->firstOrFail();
  foreach (['/','/blog'] as $url) {
   $this->actingAs($admin)->get($url)->assertOk()
    ->assertSee('data-user-status',false)
    ->assertSee($admin->name)
    ->assertSee('Super Admin')            // role badge
    ->assertSee('Dashboard')
    ->assertSee('Profile')
    ->assertSee('Logout')
    ->assertDontSee('data-guest-links',false);
  }
 }

 public function test_writer_sees_my_posts_in_dropdown(): void {
  $writer = User::create(['name'=>'Wanda Writer','email'=>'wanda@example.com',
   'password'=>'password','is_active'=>true]);
  $writer->assignRole('Writer');
  $this->actingAs($writer)->get('/blog')->assertOk()
   ->assertSee('Wanda Writer')->assertSee('Writer')
   ->assertSee('My Posts')->assertSee('Write a Post')
   ->assertSee('Dashboard')->assertSee('Logout');
  // Company header too.
  $this->actingAs($writer)->get('/')->assertOk()
   ->assertSee('Wanda Writer')->assertSee('My Posts');
 }

 public function test_session_shared_frontend_and_admin(): void {
  $admin = User::where('email','admin@innoparkit.com')->firstOrFail();
  // Logged in once: frontend shows status and admin dashboard opens
  // without another login (same session/app).
  $this->actingAs($admin)->get('/')->assertOk()->assertSee('data-user-status',false);
  $this->actingAs($admin)->get('/admin')->assertOk();
  // Logout returns frontend to guest state.
  $this->actingAs($admin)->post('/logout')->assertRedirect();
  $this->get('/')->assertOk()->assertSee('data-guest-links',false);
 }
}
