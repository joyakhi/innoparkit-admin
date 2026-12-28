<?php
namespace Database\Seeders;
use App\Models\{ActivityLog, AdSpace, Category, PortfolioItem, Post, Setting, Tag, Testimonial, User};
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\{Permission, Role};
use Spatie\Permission\PermissionRegistrar;
class DatabaseSeeder extends Seeder {
 public static array $modules = ['dashboard','users','roles','permissions','settings','profile','reports','activity-logs','posts','categories','ads','messages','portfolio','testimonials','newsletter','seo','homepage','comments','gallery','writer','writers'];
 public static array $actions = ['view','create','edit','delete','manage'];
 public function run(): void {
  app(PermissionRegistrar::class)->forgetCachedPermissions();
  foreach (self::$modules as $m) foreach (self::$actions as $a)
   Permission::firstOrCreate(['name'=>"$m.$a",'guard_name'=>'web']);
  $all = Permission::all();
  $super = Role::firstOrCreate(['name'=>'Super Admin']);
  $super->syncPermissions($all);
  $admin = Role::firstOrCreate(['name'=>'Admin']);
  $admin->syncPermissions($all->reject(fn($p)=>str_starts_with($p->name,'permissions.'))); // Admin: all except permission management
  $editor = Role::firstOrCreate(['name'=>'Editor']);
  $editor->syncPermissions(['dashboard.view','users.view','profile.view','profile.edit','reports.view','activity-logs.view','posts.view','posts.create','posts.edit','posts.delete','categories.view','messages.view','homepage.view','homepage.create','homepage.edit','comments.view','comments.edit','gallery.view','gallery.create','gallery.edit']);
  $writer = Role::firstOrCreate(['name'=>'Writer']);
  $writer->syncPermissions(['dashboard.view','profile.view','profile.edit','posts.view','posts.create','posts.edit','posts.delete','categories.view','gallery.view','gallery.create','writer.view','writer.create','writer.edit']);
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
  foreach (['app_name'=>'InnoPark IT','app_description'=>'Transforming your digital dreams into reality — graphics design, video editing, web & app development, custom software and IT consulting.',
   'contact_email'=>'info@innoparkit.com','website_url'=>'https://www.innoparkit.com','logo'=>null,'favicon'=>null,
   'timezone'=>'Asia/Dhaka','footer_about'=>'Transforming your digital dreams into reality since 2023.',
   'copyright'=>'© '.date('Y').' InnoPark IT. All rights reserved.',
   'maintenance_mode'=>'0','maintenance_title'=>'We will be back soon','maintenance_description'=>'Our site is undergoing scheduled maintenance. Please check back shortly.',
   'contact_address'=>'Kishoreganj, Dhaka, Bangladesh','contact_phone'=>'+8801712-916848','contact_phone_2'=>'',
   'contact_short_description'=>'Graphics design, video editing, web & app development from Kishoreganj, Bangladesh.',
   'show_contact_in_footer'=>'1','footer_logo'=>null,
   'social_facebook'=>'','social_x'=>'','social_instagram'=>'','social_linkedin'=>'','social_youtube'=>'',
   'social_pinterest'=>'','social_telegram'=>'','social_whatsapp'=>'','social_reddit'=>'','social_discord'=>'',
   'social_tiktok'=>'','social_github'=>'',
   'custom_code_before_head'=>'','custom_code_header'=>'','custom_code_footer'=>'','adsense_activation_code'=>'',
   'smtp_host'=>'','smtp_port'=>'587','smtp_username'=>'','smtp_password'=>'','mail_title'=>'InnoPark IT','mail_from'=>'info@innoparkit.com',
   'font_primary'=>'Inter','font_size'=>'16','whatsapp_number'=>'+8801712916848','recaptcha_site_key'=>'','recaptcha_secret_key'=>'',
   'facebook_comments_enabled'=>'0','facebook_app_id'=>'','cookies_warning_enabled'=>'0',
   'cookies_text'=>'We use cookies to improve your experience on our site.','cookies_button_text'=>'Accept','cookies_button_url'=>''] as $k=>$v)
   if (Setting::get($k) === null) Setting::set($k,$v);
  \App\Support\HomepageDefaults::ensureSeeded();
  $this->seedBlog($sa);
  $this->seedAdSpaces();
  $this->seedPortfolioTestimonials();
  if (ActivityLog::count()===0) {
   ActivityLog::create(['user_id'=>$sa->id,'action'=>'system.seeded','description'=>'Innopark IT admin panel installed and seeded']);
   ActivityLog::create(['user_id'=>$sa->id,'action'=>'auth.login','description'=>'Super Admin signed in']);
  }
 }

 private function seedBlog(User $sa): void {
  $tree = [
   'Mobile Phones'=>['Smartphones','Software'],
   'Pc'=>['Console','Hardware','Laptops','Linux','Mac','Software','Tablets','Windows'],
   'Gadgets'=>[],'Gaming'=>[],'Automobiles'=>[],'Business'=>[],
   'World News'=>[],'Science & Innovations'=>[],'Social'=>[],'Movie & Tv Shows'=>[],
  ];
  $cats = []; $sort = 0;
  foreach ($tree as $name=>$subs) {
   $cat = Category::firstOrCreate(['slug'=>Str::slug($name)],['name'=>$name,'sort_order'=>$sort++]);
   $cats[$name] = $cat;
   foreach ($subs as $i=>$sub)
    $cats["$name/$sub"] = Category::firstOrCreate(['slug'=>Str::slug("$name $sub")],
     ['name'=>$sub,'parent_id'=>$cat->id,'sort_order'=>$i]);
  }
  if (Post::count() > 0) return;
  $authors = User::whereIn('email',['joy@innoparkit.com','nahid@innoparkit.com','christine@innoparkit.com','benet@innoparkit.com'])
   ->get()->keyBy('email');
  $body = fn($topic) => "<p>$topic matters to everyday users because it changes what your device can do, how safe it is, and how much time you save. In this guide we explain what is new, who it affects, and what you should do next — in plain language, without the hype.</p>"
   ."<h2>What changed</h2><p>The update brings a fresh wave of features, performance improvements and security fixes. Early users report smoother animations, better battery management and fewer random restarts.</p>"
   ."<p>Before you install anything, back up your photos and important files, charge your device above 50 percent, and connect to a stable Wi-Fi network.</p>"
   ."<h2>Who should update</h2><p>If your device is on the eligible list, we recommend updating within the first week so you get the security patches. If you rely on a specific work app, wait a few days and check for compatibility reports first.</p>"
   ."<p>Our team at InnoPark IT tests these updates on real devices and shares honest results — no sponsored scores, no copied press releases.</p>"
   ."<h2>What happens next</h2><p>Rollouts usually reach everyone within two to four weeks. Keep an eye on our blog for the full eligibility list, known issues and step-by-step fixes if something goes wrong.</p>";
  $samples = [
   ['Samsung Galaxy Phones Get a Big Software Update','Mobile Phones','Mobile Phones/Software','nahid@innoparkit.com','images/posts/phone-update.svg','Smartphone showing a software update screen','Samsung update, One UI, Android update','421'],
   ['How to Fix Common Windows 11 Problems','Pc','Pc/Windows','benet@innoparkit.com','images/posts/windows-fix.svg','Windows laptop on a desk','Windows 11 fix, PC problems, how to','356'],
   ['Best Free AI Tools for Students in 2026','Science & Innovations',null,'christine@innoparkit.com','images/posts/ai-tools.svg','Student using AI tools on a laptop','AI tools, students, free AI','351'],
   ['Best Gaming Phones Under $300 in 2026','Gadgets',null,'nahid@innoparkit.com','images/posts/gaming-phone.svg','Gaming phone with controller','gaming phones, budget phones','330'],
   ['Why Good Web Design Wins Customers','Business',null,'joy@innoparkit.com','images/posts/web-design.svg','Web designer working on a website layout','web design, business website','120'],
   ['Video Editing Tips for Social Media Creators','Social',null,'christine@innoparkit.com','images/posts/video-editing.svg','Video editing timeline on a monitor','video editing, social media, creators','98'],
  ];
  foreach ($samples as $i=>[$title,$cat,$sub,$email,$img,$imgDesc,$keywords,$views]) {
   $post = Post::create(['title'=>$title,'slug'=>Str::slug($title),
    'summary'=>Str::limit(strip_tags($body($title)),155,''),
    'content'=>$body($title),'category_id'=>$cats[$cat]->id,
    'subcategory_id'=>$sub ? $cats[$sub]->id : null,
    'author_id'=>($authors[$email] ?? $sa)->id,
    'featured_image'=>$img,'image_description'=>$imgDesc,'keywords'=>$keywords,
    'status'=>'published','pageviews'=>0,'published_at'=>now()->subDays($i+1),
    // First two samples power Breaking section/ticker; first four the slider.
    'is_breaking'=>$i<2,'is_featured'=>$i<4,'is_slider'=>$i<4,'is_recommended'=>$i<3]);
   foreach (array_slice(array_map('trim',explode(',',$keywords)),0,3) as $tagName)
    $post->tags()->attach(Tag::firstOrCreate(['slug'=>Str::slug($tagName)],['name'=>$tagName])->id);
  }
 }
 private function seedAdSpaces(): void {
  $sort = 0;
  foreach (AdSpace::$spaces as $key=>[$name,$dw,$dh,$mw,$mh]) {
   AdSpace::firstOrCreate(['key'=>$key],['name'=>$name,'sort_order'=>$sort++,
    'desktop_width'=>$dw,'desktop_height'=>$dh,'mobile_width'=>$mw,'mobile_height'=>$mh]);
  }
  $header = AdSpace::byKey('header');
  if ($header && !$header->hasAd()) $header->update(['desktop_image'=>'images/ads/house-header.svg',
   'desktop_url'=>'/services','mobile_image'=>'images/ads/house-header.svg','mobile_url'=>'/services']);
  $sidebar = AdSpace::byKey('sidebar-1');
  if ($sidebar && !$sidebar->hasAd()) $sidebar->update(['desktop_image'=>'images/ads/house-sidebar.svg',
   'desktop_url'=>'/contact','mobile_image'=>'images/ads/house-sidebar.svg','mobile_url'=>'/contact']);
 }

 private function seedPortfolioTestimonials(): void {
  if (PortfolioItem::count() === 0) {
   $items = [
    ['Brand Identity for a Local Restaurant','Graphics','Logo, menu and social media kit for a Kishoreganj restaurant.','images/posts/web-design.svg'],
    ['YouTube Channel Editing Package','Video','Weekly edited videos with captions, thumbnails and shorts.','images/posts/video-editing.svg'],
    ['E-Commerce Website for Fashion Store','Web','Online store with payments, inventory and order tracking.','images/posts/ai-tools.svg'],
    ['Delivery Tracking Mobile App','App','Android app with live order tracking and push notifications.','images/posts/gaming-phone.svg'],
    ['Social Media Campaign Creatives','Graphics','30-day Facebook and Instagram creative pack.','images/posts/phone-update.svg'],
    ['Corporate Promo Film','Video','60-second brand film shot and edited for a tech startup.','images/posts/windows-fix.svg'],
   ];
   foreach ($items as $i=>[$title,$cat,$desc,$img])
    PortfolioItem::create(['title'=>$title,'category'=>$cat,'description'=>$desc,'image'=>$img,'sort_order'=>$i]);
  }
  if (Testimonial::count() === 0) {
   $items = [
    ['Rahim Uddin','Owner, Fashion Store','InnoPark IT built our online store and sales doubled in three months. Honest pricing, fast support.'],
    ['Sarah Mitchell','Marketing Manager, UK','Their video editing team turned our raw footage into content our audience actually watches.'],
    ['Tanvir Hasan','Startup Founder, Dhaka','From logo to mobile app, one team handled everything. Communication was clear at every step.'],
   ];
   foreach ($items as $i=>[$name,$role,$quote])
    Testimonial::create(['name'=>$name,'role'=>$role,'quote'=>$quote,'rating'=>5,'sort_order'=>$i]);
  }
 }
}
