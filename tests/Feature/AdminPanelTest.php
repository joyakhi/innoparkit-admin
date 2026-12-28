<?php
namespace Tests\Feature;
use App\Models\{Setting, User};
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\{Permission, Role};
use Tests\TestCase;
class AdminPanelTest extends TestCase {
 use RefreshDatabase;
 protected User $super; protected User $admin; protected User $viewer;
 protected function setUp(): void {
  parent::setUp(); $this->seed(DatabaseSeeder::class);
  $this->super = User::where('email','admin@innoparkit.com')->first();
  $this->admin = User::where('email','joy@innoparkit.com')->first();
  $this->viewer = User::where('email','neo@innoparkit.com')->first();
 }
 public function test_guest_redirected_to_login(): void { $this->get('/admin')->assertRedirect('/login'); }
 public function test_login_and_dashboard(): void {
  $this->post('/login',['email'=>'admin@innoparkit.com','password'=>'password'])->assertRedirect('/admin');
  $this->actingAs($this->super)->get('/admin')->assertOk()->assertSee('Total Users');
 }
 public function test_wrong_password_rejected(): void {
  $this->post('/login',['email'=>'admin@innoparkit.com','password'=>'wrong'])->assertSessionHasErrors('email');
 }
 public function test_inactive_user_cannot_login(): void {
  $this->post('/login',['email'=>'ron@innoparkit.com','password'=>'password'])->assertSessionHasErrors('email');
 }
 public function test_user_crud(): void {
  $this->actingAs($this->super)->post('/admin/users',['name'=>'Test User','email'=>'test@example.com',
   'password'=>'password123','password_confirmation'=>'password123','roles'=>['Viewer'],'is_active'=>1])->assertRedirect();
  $u = User::where('email','test@example.com')->first(); $this->assertNotNull($u); $this->assertTrue($u->hasRole('Viewer'));
  $this->actingAs($this->super)->put("/admin/users/{$u->id}",['name'=>'Renamed','email'=>'test@example.com','roles'=>['Editor'],'is_active'=>1]);
  $this->assertSame('Renamed',$u->fresh()->name); $this->assertTrue($u->fresh()->hasRole('Editor'));
  $this->actingAs($this->super)->delete("/admin/users/{$u->id}");
  $this->assertNull(User::find($u->id));
 }
 public function test_viewer_cannot_manage_users(): void {
  $this->actingAs($this->viewer)->get('/admin/users')->assertForbidden();
  $this->actingAs($this->viewer)->post('/admin/users',['name'=>'X','email'=>'x@example.com','password'=>'password123','password_confirmation'=>'password123'])->assertForbidden();
 }
 public function test_super_admin_cannot_be_deleted(): void {
  $this->actingAs($this->admin)->delete("/admin/users/{$this->super->id}")->assertForbidden();
  $this->actingAs($this->super)->delete("/admin/users/{$this->super->id}")->assertForbidden();
  $this->assertNotNull(User::find($this->super->id));
 }
 public function test_super_admin_role_protected(): void {
  $role = Role::findByName('Super Admin');
  $this->actingAs($this->super)->delete("/admin/roles/{$role->id}")->assertForbidden();
  $this->actingAs($this->admin)->put("/admin/roles/{$role->id}",['name'=>'Hacked','permissions'=>[]])->assertForbidden();
  // Even Super Admin submitting empty permissions keeps all.
  $this->actingAs($this->super)->put("/admin/roles/{$role->id}",['name'=>'Super Admin','permissions'=>[]]);
  $this->assertSame(Permission::count(), $role->fresh()->permissions->count());
 }
 public function test_admin_cannot_grant_super_admin_or_extra_permissions(): void {
  $this->actingAs($this->admin)->post('/admin/users',['name'=>'Evil','email'=>'evil@example.com',
   'password'=>'password123','password_confirmation'=>'password123','roles'=>['Super Admin'],'is_active'=>1]);
  $this->assertFalse(User::where('email','evil@example.com')->first()->hasRole('Super Admin'));
  $this->actingAs($this->admin)->post('/admin/roles',['name'=>'Sneaky','permissions'=>['permissions.delete','users.view']]);
  $this->assertFalse(Role::findByName('Sneaky')->hasPermissionTo('permissions.delete'));
 }
 public function test_role_and_permission_crud(): void {
  $this->actingAs($this->super)->post('/admin/permissions',['name'=>'reports.export'])->assertRedirect();
  $this->assertTrue($this->super->fresh()->can('reports.export'));
  $this->actingAs($this->super)->post('/admin/roles',['name'=>'Reporter','permissions'=>['reports.view','reports.export']]);
  $this->assertTrue(Role::findByName('Reporter')->hasPermissionTo('reports.export'));
  $p = Permission::findByName('reports.export');
  $this->actingAs($this->super)->delete("/admin/permissions/{$p->id}");
  $this->assertNull(Permission::find($p->id));
 }
 public function test_logo_upload_and_settings(): void {
  Storage::fake('public');
  $this->actingAs($this->super)->put('/admin/settings',['app_name'=>'Innopark IT','contact_email'=>'a@b.com',
   'website_url'=>'https://www.innoparkit.com','logo'=>UploadedFile::fake()->image('logo.png',200,200)])->assertRedirect();
  $this->assertNotNull(Setting::get('logo'));
  Storage::disk('public')->assertExists(Setting::get('logo'));
 }
 public function test_theme_persists(): void {
  $this->actingAs($this->super)->postJson('/admin/theme',['theme'=>'dark'])->assertOk();
  $this->assertSame('dark',$this->super->fresh()->theme);
 }
 public function test_password_reset_flow_pages(): void {
  $this->get('/forgot-password')->assertOk();
  $this->post('/forgot-password',['email'=>'admin@innoparkit.com'])->assertSessionHas('status');
 }
}
