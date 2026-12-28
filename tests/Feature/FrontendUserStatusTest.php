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

 public function test_blog_nav_user_dropdown_trigger_contained(): void {
  $admin = User::where('email','admin@innoparkit.com')->firstOrFail();
  $html = $this->actingAs($admin)->get('/blog')->assertOk()->getContent();
  // Search blue style scoped to search button only — never user trigger/menu.
  $this->assertStringContainsString('.ipb-nav .ipb-search-btn{background:#2563eb', $html);
  $this->assertStringNotContainsString('.ipb-nav button{background:#2563eb', $html);
  $this->assertStringContainsString('class="ipb-search-btn"', $html);
  // Trigger fixed inside bar, hover contained, menu below.
  $this->assertStringContainsString(
   '.ipb-nav .ip-user-btn{border-color:#334155;color:#fff;background:transparent!important;height:40px;max-height:40px', $html);
  $this->assertStringContainsString(
   '.ipb-nav .ip-user-btn:hover,.ipb-nav .ip-user.open .ip-user-btn{background:#1e293b!important}', $html);
  $this->assertStringContainsString(
   '.ipb-nav .ip-user-menu{top:calc(100% + .45rem);right:0;max-width:calc(100vw - 2rem)', $html);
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
