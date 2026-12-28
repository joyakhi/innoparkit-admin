<?php
namespace App\Support;
use Spatie\Permission\Models\{Permission,Role};
use Spatie\Permission\PermissionRegistrar;
/** Single source of truth: every admin module + role matrix. */
class PermissionMatrix {
 public static array $modules=['dashboard','users','roles','permissions','settings','profile','reports','activity-logs','posts','categories','ads','messages','portfolio','testimonials','newsletter','seo','homepage','sliders','services','faqs','pages','navigation','widgets','polls','theme','comments','gallery','albums','writer','writers','rewards','system','gallery-categories','preferences','contact','rss','cache','storage','ai-image'];
 public static array $actions=['view','create','edit','delete','manage'];
 public static function all(): array { $o=[]; foreach(self::$modules as $m) foreach(self::$actions as $a) $o[]="$m.$a"; return $o; }
 private static function crud(array $mods,array $acts=['view','create','edit']): array { $o=[]; foreach($mods as $m) foreach($acts as $a) $o[]="$m.$a"; return $o; }
 public static function rolePermissions(string $role): array {
  return match($role){
   'Super Admin'=>self::all(),
   'Admin'=>array_values(array_filter(self::all(),fn($p)=>!str_starts_with($p,'permissions.'))),
   'Editor'=>array_values(array_unique(array_merge(
     ['dashboard.view','profile.view','profile.edit','reports.view','activity-logs.view','users.view','messages.view','newsletter.view','seo.view','homepage.view','homepage.edit','navigation.view','navigation.edit','widgets.view','widgets.edit','writers.view','rewards.view','comments.view','comments.edit','comments.delete','contact.view'],
     self::crud(['posts'],['view','create','edit','delete']),
     self::crud(['categories','portfolio','testimonials','sliders','services','faqs','pages','polls','gallery','albums','gallery-categories','ai-image'])))),
   'Writer'=>['dashboard.view','profile.view','profile.edit','posts.view','posts.create','posts.edit','posts.delete','categories.view','gallery.view','gallery.create','albums.view','albums.create','gallery-categories.view','ai-image.view','ai-image.create','writer.view','writer.create','writer.edit','rewards.view','comments.view'],
   'Viewer'=>['dashboard.view','profile.view','profile.edit','reports.view'],
   default=>[],
  };
 }
 /** Create missing permissions + sync seeded roles (live backfill). */
 public static function ensure(): void {
  foreach(self::all() as $name) Permission::firstOrCreate(['name'=>$name,'guard_name'=>'web']);
  foreach(['Super Admin','Admin','Editor','Writer','Viewer'] as $role){
   $r=Role::firstOrCreate(['name'=>$role,'guard_name'=>'web']);
   $r->syncPermissions(self::rolePermissions($role));
  }
  app(PermissionRegistrar::class)->forgetCachedPermissions();
 }
}
