<?php
namespace Database\Seeders;
use App\Models\{ActivityLog, Setting, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\{Permission, Role};
use Spatie\Permission\PermissionRegistrar;
class DatabaseSeeder extends Seeder {
 public static array $modules = ['dashboard','users','roles','permissions','settings','profile','reports','activity-logs'];
 public static array $actions = ['view','create','edit','delete','manage'];
 public function run(): void {
  app(PermissionRegistrar::class)->forgetCachedPermissions();
  foreach (self::$modules as $m) foreach (self::$actions as $a)
   Permission::firstOrCreate(['name'=>"$m.$a",'guard_name'=>'web']);
  $all = Permission::all();
  $super = Role::firstOrCreate(['name'=>'Super Admin']);
  $super->syncPermissions($all);
  $admin = Role::firstOrCreate(['name'=>'Admin']);
  $admin->syncPermissions($all->reject(fn($p)=>str_starts_with($p->name,'permissions.')));
  $editor = Role::firstOrCreate(['name'=>'Editor']);
  $editor->syncPermissions(['dashboard.view','users.view','profile.view','profile.edit','reports.view','activity-logs.view']);
  $viewer = Role::firstOrCreate(['name'=>'Viewer']);
  $viewer->syncPermissions(['dashboard.view','profile.view']);
  $sa = User::updateOrCreate(['email'=>env('SUPER_ADMIN_EMAIL','admin@innoparkit.com')],[
   'name'=>env('SUPER_ADMIN_NAME','Super Admin'),
   'password'=>Hash::make(env('SUPER_ADMIN_PASSWORD','password')),'is_active'=>true]);
  $sa->syncRoles(['Super Admin']);
  $demo = [
   ['Joy Rahman','joy@innoparkit.com','Admin',true],['Nahid Hasan','nahid@innoparkit.com','Editor',true],
   ['Christine Lee','christine@innoparkit.com','Editor',true],['Neo Nil','neo@innoparkit.com','Viewer',true],
   ['Ron Trens','ron@innoparkit.com','Viewer',false],['Benet Duck','benet@innoparkit.com','Editor',true],
  ];
  foreach ($demo as [$name,$email,$role,$active]) {
   $u = User::updateOrCreate(['email'=>$email],['name'=>$name,'password'=>Hash::make('password'),'is_active'=>$active]);
   $u->syncRoles([$role]);
  }
  foreach (['app_name'=>'Innopark IT','app_description'=>'Technology news, reviews and guides for US, UK, Australia and Canada readers.',
   'contact_email'=>'admin@innoparkit.com','website_url'=>'https://www.innoparkit.com','logo'=>null,'favicon'=>null] as $k=>$v)
   Setting::set($k,$v);
  if (ActivityLog::count()===0) {
   ActivityLog::create(['user_id'=>$sa->id,'action'=>'system.seeded','description'=>'Innopark IT admin panel installed and seeded']);
   ActivityLog::create(['user_id'=>$sa->id,'action'=>'auth.login','description'=>'Super Admin signed in']);
  }
 }
}
