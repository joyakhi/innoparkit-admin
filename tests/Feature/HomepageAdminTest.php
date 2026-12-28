<?php
namespace Tests\Feature;
use App\Models\{AdSpace, Comment, Faq, Media, Post, Reaction, Service, Setting, Slider, User, WriterApplication, Page, Poll, Menu, PageView};
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class HomepageAdminTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(); }
 private function admin(): User { return User::where('email','admin@innoparkit.com')->firstOrFail(); }

 public function test_slider_crud_and_homepage_renders_db_slides(): void {
  $this->assertSame(4, Slider::count());
  $this->actingAs($this->admin())->post('/admin/sliders',[
   'badge'=>'New Offer','headline'=>'Big {Sale} Today','description'=>'Limited time offer',
   'cta1_text'=>'Shop Now','cta1_link'=>'/contact','theme'=>'rose','sort_order'=>0,'is_active'=>1,
  ])->assertRedirect(route('admin.sliders.index'));
  $this->get('/')->assertOk()->assertSee('Big')->assertSee('Sale')->assertSee('Shop Now');
  $slide = Slider::where('badge','New Offer')->firstOrFail();
  $this->actingAs($this->admin())->put('/admin/sliders/'.$slide->id,[
   'badge'=>'New Offer','headline'=>'Hidden Headline','theme'=>'navy','sort_order'=>9,'is_active'=>0,
  ])->assertRedirect();
  $this->get('/')->assertOk()->assertDontSee('Hidden Headline');
  $this->actingAs($this->admin())->delete('/admin/sliders/'.$slide->id)->assertRedirect();
  $this->assertDatabaseMissing('sliders',['id'=>$slide->id]);
 }
 public function test_services_and_faq_crud_reflect_on_homepage(): void {
  $this->actingAs($this->admin())->post('/admin/services',[
   'icon'=>'shield','title'=>'Cyber Security Audit','description'=>'We audit your site security.',
   'sort_order'=>0,'is_active'=>1])->assertRedirect(route('admin.services.index'));
  $this->actingAs($this->admin())->post('/admin/faqs',[
   'question'=>'Do you offer refunds?','answer'=>'Yes, within 7 days.','sort_order'=>0,'is_active'=>1,
  ])->assertRedirect(route('admin.faqs.index'));
  $this->get('/')->assertOk()->assertSee('Cyber Security Audit')->assertSee('Do you offer refunds?');
  $this->get('/services')->assertOk()->assertSee('Cyber Security Audit');
 }
 public function test_section_toggle_hides_section_and_heading_editable(): void {
  $this->actingAs($this->admin())->put('/admin/homepage',[
   'home_services_enabled'=>0,'home_services_heading'=>'Hidden Services Heading',
   'home_faq_enabled'=>1,'home_faq_heading'=>'Questions? Answered!',
  ])->assertRedirect();
  $this->get('/')->assertOk()
   ->assertDontSee('Hidden Services Heading')
   ->assertSee('Questions? Answered!');
 }
 public function test_ad_mode_code_clears_image_and_url_and_vice_versa(): void {
  $space = AdSpace::byKey('header');
  $this->assertNotNull($space->desktop_image); // seeded house promo
  // Option A: code only -> image + URL cleared
  $this->actingAs($this->admin())->put('/admin/ad-spaces/'.$space->id,[
   'desktop_mode'=>'code','desktop_code'=>'<div>CODE AD</div>',
   'desktop_url'=>'https://example.com','mobile_mode'=>'none',
  ])->assertRedirect();
  $space->refresh();
  $this->assertSame('<div>CODE AD</div>',$space->desktop_code);
  $this->assertNull($space->desktop_image);
  $this->assertNull($space->desktop_url);
  $this->assertNull($space->mobile_image);
  // Option B: image+URL -> code cleared
  $this->actingAs($this->admin())->put('/admin/ad-spaces/'.$space->id,[
   'desktop_mode'=>'image','desktop_code'=>'<div>OLD CODE</div>',
   'desktop_url'=>'https://example.org',
   'desktop_image'=>\Illuminate\Http\UploadedFile::fake()->image('ad.jpg',728,90),
   'mobile_mode'=>'none',
  ])->assertRedirect();
  $space->refresh();
  $this->assertNull($space->desktop_code);
  $this->assertNotNull($space->desktop_image);
  $this->assertSame('https://example.org',$space->desktop_url);
  // Remove image button behaviour
  $this->actingAs($this->admin())->put('/admin/ad-spaces/'.$space->id,[
   'desktop_mode'=>'image','desktop_remove_image'=>1,'mobile_mode'=>'none',
  ])->assertRedirect();
  $this->assertNull($space->refresh()->desktop_image);
  // UI shows mode radios + remove image
  $space->update(['desktop_image'=>'images/ads/house-header.svg','desktop_url'=>'/services']);
  $this->actingAs($this->admin())->get('/admin/ad-spaces?space=header')->assertOk()
   ->assertSee('Option A — Only Ad Code')->assertSee('Option B — Only Image + URL')
   ->assertSee('Remove image')->assertSee('None — show no ad');
 }
 public function test_comment_submit_moderation_and_reply(): void {
  $post = Post::published()->firstOrFail();
  // pending by default
  $this->post('/blog/'.$post->slug.'/comments',[
   'name'=>'Reader One','email'=>'r@example.com','body'=>'Great article, thanks!',
  ])->assertRedirect();
  $comment = Comment::firstOrFail();
  $this->assertSame('pending',$comment->status);
  $this->get('/blog/'.$post->slug)->assertOk()->assertDontSee('Great article, thanks!');
  // honeypot saves nothing
  $this->post('/blog/'.$post->slug.'/comments',[
   'name'=>'Bot','body'=>'spam spam','website'=>'http://spam.example',
  ])->assertRedirect();
  $this->assertSame(1,Comment::count());
  // admin approves
  $this->actingAs($this->admin())->get('/admin/comments?status=pending')->assertOk()->assertSee('Great article');
  $this->actingAs($this->admin())->post('/admin/comments/'.$comment->id.'/approve')->assertRedirect();
  $this->get('/blog/'.$post->slug)->assertOk()->assertSee('Great article, thanks!');
  // reply (auto-approve on)
  Setting::set('comments_auto_approve','1');
  $this->post('/blog/'.$post->slug.'/comments',[
   'name'=>'Reader Two','body'=>'Totally agree!','parent_id'=>$comment->id,
  ])->assertRedirect();
  $this->get('/blog/'.$post->slug)->assertOk()->assertSee('Totally agree!');
  // admin delete
  $this->actingAs($this->admin())->delete('/admin/comments/'.$comment->id)->assertRedirect();
  $this->assertSame(0,Comment::count()); // reply cascades
 }
 public function test_reaction_toggle_change_and_count(): void {
  $post = Post::published()->firstOrFail();
  $this->postJson('/blog/'.$post->slug.'/react',['type'=>'love'])
   ->assertOk()->assertJsonPath('mine','love')->assertJsonPath('counts.love',1);
  $token = Reaction::firstOrFail()->visitor_token;
  $this->assertNotEmpty($token);
  // change reaction with same visitor token
  $this->withUnencryptedCookie('visitor_token',$token)->postJson('/blog/'.$post->slug.'/react',['type'=>'wow'])
   ->assertOk()->assertJsonPath('mine','wow');
  $this->assertSame(1,Reaction::count());
  $this->assertSame('wow',Reaction::first()->type);
  // toggle off
  $this->withUnencryptedCookie('visitor_token',$token)->postJson('/blog/'.$post->slug.'/react',['type'=>'wow'])
   ->assertOk()->assertJsonPath('mine',null);
  $this->assertSame(0,Reaction::count());
  // invalid type rejected
  $this->postJson('/blog/'.$post->slug.'/react',['type'=>'nope'])->assertUnprocessable();
 }
 public function test_admin_sidebar_organized_groups_and_pages_load(): void {
  foreach (['/admin','/admin/homepage','/admin/sliders','/admin/services','/admin/faqs',
            '/admin/comments','/admin/posts','/admin/categories','/admin/ad-spaces',
            '/admin/seo-tools','/admin/settings','/admin/users','/admin/roles',
            '/admin/permissions','/admin/portfolio','/admin/testimonials',
            '/admin/newsletter','/admin/messages','/admin/activity-logs','/admin/profile'] as $url) {
   $this->actingAs($this->admin())->get($url)->assertOk();
  }
  $this->actingAs($this->admin())->get('/admin')->assertOk()
   ->assertSee('Content')->assertSee('Engagement')->assertSee('Monetization')->assertSee('System')
   ->assertSee('Hero Slider')->assertSee('Homepage Sections')->assertSee('Comments');
 }

 public function test_gallery_picker_and_extra_photos_render(): void {
  Storage::fake('public');
  $admin=$this->admin();
  // upload to gallery (webp via GD)
  $img=imagecreatetruecolor(20,10); $tmp=tempnam(sys_get_temp_dir(),'w').'.webp';
  imagewebp($img,$tmp); imagedestroy($img);
  $this->actingAs($admin)->postJson('/admin/gallery',[
   'image'=>new UploadedFile($tmp,'pic.webp','image/webp',null,true),'caption'=>'Gallery Pic',
  ])->assertOk();
  $media=Media::where('caption','Gallery Pic')->firstOrFail();
  // picker search finds it
  $this->actingAs($admin)->getJson('/admin/gallery-picker?search=Gallery')
   ->assertOk()->assertJsonPath('items.0.id',$media->id);
  // post with gallery featured + extra photo from gallery + uploaded photo
  $img2=imagecreatetruecolor(20,10); $tmp2=tempnam(sys_get_temp_dir(),'p').'.png';
  imagepng($img2,$tmp2); imagedestroy($img2);
  $this->actingAs($admin)->post('/admin/posts',[
   'title'=>'Gallery Post','status'=>'published','content'=>'<p>Hello</p>',
   'featured_media_id'=>$media->id,
   'gallery_photo_ids'=>[$media->id],'gallery_photo_captions'=>['Extra caption'],
   'new_photo_files'=>[new UploadedFile($tmp2,'extra.png','image/png',null,true)],
   'new_photo_captions'=>['Uploaded caption'],
  ])->assertRedirect(route('admin.posts.index'));
  $post=Post::where('title','Gallery Post')->firstOrFail();
  $this->assertSame($media->path,$post->featured_image);
  $this->assertSame(2,$post->photos()->count());
  $this->get('/blog/'.$post->slug)->assertOk()
   ->assertSee('Extra caption')->assertSee('Uploaded caption')->assertSee('ip-thumbs',false);
  $this->actingAs($admin)->get('/admin/posts/'.$post->id)->assertOk()->assertSee('Gallery Post');
  $this->actingAs($admin)->get('/admin/gallery')->assertOk()->assertSee('Gallery Pic');
 }
 public function test_any_image_types_webp_svg_avif_and_reject_corrupt(): void {
  Storage::fake('public');
  $admin=$this->admin();
  $svg=tempnam(sys_get_temp_dir(),'s').'.svg';
  file_put_contents($svg,'<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><script>alert(1)</script><rect width="10" height="10" fill="red"/></svg>');
  $this->actingAs($admin)->postJson('/admin/gallery',[
   'image'=>new UploadedFile($svg,'icon.svg','image/svg+xml',null,true),'caption'=>'SVG Icon',
  ])->assertOk();
  $m=Media::where('caption','SVG Icon')->firstOrFail();
  $this->assertStringNotContainsString('<script',Storage::disk('public')->get($m->path));
  // minimal AVIF ftyp box
  $avif=tempnam(sys_get_temp_dir(),'a').'.avif';
  file_put_contents($avif,hex2bin('00000020667479706176696600000000617669666d6966316d696166'));
  $this->actingAs($admin)->postJson('/admin/gallery',[
   'image'=>new UploadedFile($avif,'photo.avif','image/avif',null,true),'caption'=>'AVIF Photo',
  ])->assertOk();
  $this->assertDatabaseHas('media',['caption'=>'AVIF Photo']);
  // corrupt / not an image rejected
  $bad=tempnam(sys_get_temp_dir(),'b').'.jpg';
  file_put_contents($bad,'this is not an image at all');
  $this->actingAs($admin)->postJson('/admin/gallery',[
   'image'=>new UploadedFile($bad,'fake.jpg','image/jpeg',null,true),
  ])->assertUnprocessable();
 }
 public function test_writer_application_approve_and_pending_post_flow(): void {
  $this->post('/become-a-writer',[
   'name'=>'New Writer','email'=>'writer@example.com','bio'=>'I write tech.',
   'expertise'=>'Mobile Phones','sample_text'=>'Sample article text here.',
  ])->assertRedirect();
  $app=WriterApplication::where('email','writer@example.com')->firstOrFail();
  $this->assertSame('pending',$app->status);
  $this->actingAs($this->admin())
   ->post('/admin/writer-applications/'.$app->id.'/approve')->assertRedirect();
  $writer=User::where('email','writer@example.com')->firstOrFail();
  $this->assertTrue($writer->hasRole('Writer'));
  $this->assertSame('approved',$app->fresh()->status);
  // writer submits post as published -> forced pending, author=self, flags cleared
  $this->actingAs($writer)->post('/admin/posts',[
   'title'=>'Writer Story','status'=>'published','content'=>'<p>Hi</p>',
   'is_featured'=>1,'is_breaking'=>1,
  ])->assertRedirect();
  $post=Post::where('title','Writer Story')->firstOrFail();
  $this->assertSame('pending',$post->status);
  $this->assertSame($writer->id,$post->author_id);
  $this->assertFalse((bool)$post->is_featured);
  $this->get('/blog/'.$post->slug)->assertNotFound();
  // writer cannot edit someone else's post
  $other=Post::where('author_id','!=',$writer->id)->firstOrFail();
  $this->actingAs($writer)->get('/admin/posts/'.$other->id.'/edit')->assertForbidden();
  // admin approves -> published + author page lists it
  $this->actingAs($this->admin())->post('/admin/posts/'.$post->id.'/approve')->assertRedirect();
  $this->assertSame('published',$post->fresh()->status);
  $this->get('/blog/author/'.$writer->id)->assertOk()
   ->assertSee('New Writer')->assertSee('Writer Story');
 }
 public function test_blog_slider_flags_breaking_featured_most_read_and_nav(): void {
  $admin=$this->admin();
  $mk=function($title,$views,$flags) use ($admin){
   return Post::create(['title'=>$title,'slug'=>\Illuminate\Support\Str::slug($title),
    'status'=>'published','published_at'=>now(),'pageviews'=>$views,
    'author_id'=>$admin->id,'content'=>'<p>x</p>']+$flags);
  };
  $mk('Slider Story Alpha',10,['is_slider'=>true]);
  $mk('Breaking Story Beta',20,['is_breaking'=>true]);
  $mk('Featured Story Gamma',30,['is_featured'=>true]);
  $mk('Most Read Story Delta',9999,[]);
  $res=$this->get('/blog')->assertOk()
   ->assertSee('ipbSlider',false)->assertSee('Slider Story Alpha')
   ->assertDontSee('🔴 Breaking News')->assertSee('Breaking Story Beta')
   ->assertSee('Featured Posts')->assertSee('Featured Story Gamma')
   ->assertSee('Most Read')->assertSee('Become a Writer')
   ->assertSee('InnoPark')->assertSee('News');
  // most-read ordering: Delta (9999) before Gamma (30) in all-time list
  $html=$res->getContent();
  $mr=strpos($html,'id="most-read"');
  $this->assertLessThan(strpos($html,'Featured Story Gamma',$mr),
   strpos($html,'Most Read Story Delta',$mr));
  // admin list flag filter
  $this->actingAs($admin)->get('/admin/posts?flag=breaking')->assertOk()
   ->assertSee('Breaking Story Beta')->assertDontSee('Slider Story Alpha');
  // homepage shows featured
  $this->get('/')->assertOk()->assertSee('Featured Story Gamma');
 }

 public function test_scheduled_post_auto_publishes_when_due(): void {
  $admin=$this->admin();
  $this->actingAs($admin)->post('/admin/posts',[
   'title'=>'Future Story','status'=>'scheduled',
   'scheduled_at'=>now()->addHour()->format('Y-m-d H:i:s'),'content'=>'<p>x</p>',
  ])->assertRedirect();
  $post=Post::where('title','Future Story')->firstOrFail();
  $this->assertSame('scheduled',$post->status);
  $this->get('/blog/'.$post->slug)->assertNotFound();
  $post->update(['scheduled_at'=>now()->subMinute()]);
  $this->get('/cron/publish-scheduled')->assertOk()->assertJsonPath('published',1);
  $this->assertSame('published',$post->fresh()->status);
  $this->get('/blog/'.$post->slug)->assertOk();
 }
 public function test_soft_delete_restore_and_force_delete(): void {
  $admin=$this->admin();
  $post=Post::firstOrFail();
  $this->actingAs($admin)->delete('/admin/posts/'.$post->id)->assertRedirect();
  $this->assertSoftDeleted('posts',['id'=>$post->id]);
  $this->actingAs($admin)->get('/admin/deleted-posts')->assertOk()->assertSee($post->title);
  $this->actingAs($admin)->post('/admin/deleted-posts/'.$post->id.'/restore')->assertRedirect();
  $this->assertNotSoftDeleted('posts',['id'=>$post->id]);
  $this->actingAs($admin)->delete('/admin/posts/'.$post->id);
  $this->actingAs($admin)->delete('/admin/deleted-posts/'.$post->id)->assertRedirect();
  $this->assertDatabaseMissing('posts',['id'=>$post->id]);
 }
 public function test_poll_vote_once_and_results(): void {
  $admin=$this->admin();
  $this->actingAs($admin)->post('/admin/polls',[
   'question'=>'Best phone brand?','show_on'=>'both','is_active'=>1,
   'options'=>['Samsung','Apple','Xiaomi'],
  ])->assertRedirect(route('admin.polls.index'));
  $poll=Poll::firstOrFail();
  $opt=$poll->options->first();
  $this->withUnencryptedCookie('visitor_token','voter-1')
   ->postJson('/poll/'.$poll->id.'/vote',['option_id'=>$opt->id])
   ->assertOk()->assertJsonPath('voted',true)->assertJsonPath('options.0.votes',1);
  // same visitor again: no double count
  $this->withUnencryptedCookie('visitor_token','voter-1')
   ->postJson('/poll/'.$poll->id.'/vote',['option_id'=>$opt->id])
   ->assertOk()->assertJsonPath('already',true)->assertJsonPath('options.0.votes',1);
  $this->get('/blog')->assertOk()->assertSee('Best phone brand?');
 }
 public function test_pages_and_navigation_render(): void {
  $admin=$this->admin();
  $this->actingAs($admin)->post('/admin/pages',[
   'title'=>'Privacy Policy','content'=>'<p>We respect privacy.</p>',
   'is_published'=>1,'show_in_footer'=>1,
  ])->assertRedirect(route('admin.pages.index'));
  $this->get('/page/privacy-policy')->assertOk()->assertSee('We respect privacy.');
  $this->get('/')->assertOk()->assertSee('Privacy Policy');
  Menu::ensureDefaults();
  $this->actingAs($admin)->post('/admin/navigation',[
   'location'=>'main','label'=>'Deals','url'=>'/blog','sort_order'=>2,
  ])->assertRedirect();
  $this->get('/')->assertOk()->assertSee('Deals')->assertSee('Services');
  $this->actingAs($admin)->get('/admin/navigation')->assertOk()->assertSee('Blog Menu');
  $this->actingAs($admin)->get('/admin/widgets')->assertOk()->assertSee('popular');
  $this->get('/rss')->assertOk()->assertSee('<rss',false);
  $this->get('/news-sitemap.xml')->assertOk()->assertSee('urlset',false);
 }
 public function test_backup_permission(): void {
  // writer cannot download backup
  $writer=User::create(['name'=>'W','email'=>'w2@example.com',
   'password'=>bcrypt('password'),'is_active'=>true]);
  $writer->assignRole('Writer');
  $this->actingAs($writer)->get('/admin/backup/download')->assertForbidden();
  $this->actingAs($writer)->get('/admin/rewards')->assertOk()->assertSee('Reward System');
  // super admin can (file may not exist in test DB -> 404 acceptable, not 403)
  $res=$this->actingAs($this->admin())->get('/admin/backup/download');
  $this->assertContains($res->getStatusCode(),[200,404]);
  foreach (['/admin/cache-system','/admin/storage','/admin/rss-feeds',
            '/admin/google-news','/admin/polls','/admin/pages','/admin/rewards',
            '/admin/deleted-posts','/admin/bulk-upload','/admin/writer-applications'] as $url)
   $this->actingAs($this->admin())->get($url)->assertOk();
 }
 public function test_real_pageviews_increment_dedupe_and_admin_excluded(): void {
  $post=Post::published()->firstOrFail();
  $post->update(['pageviews'=>0]);
  $this->get('/blog/'.$post->slug)->assertOk();
  $this->assertSame(1,$post->fresh()->pageviews);
  // refresh same visitor/day: no inflation
  $this->get('/blog/'.$post->slug)->assertOk();
  $this->assertSame(1,$post->fresh()->pageviews);
  $this->assertSame(1,PageView::where('post_id',$post->id)->count());
  // different visitor counts
  \App\Models\PageView::record($post,'9.9.9.9','OtherBrowser');
  $this->assertSame(2,$post->fresh()->pageviews);
  // signed-in admin view excluded
  $this->actingAs($this->admin())->get('/blog/'.$post->slug)->assertOk();
  $this->assertSame(2,$post->fresh()->pageviews);
  // dashboard real stats + most read today
  $this->actingAs($this->admin())->get('/admin')->assertOk()
   ->assertSee('Views Today')->assertSee('Top Posts');
  $this->get('/blog')->assertOk()->assertSee('Most Read');
  // seeded sample posts start at 0 real views (except the ones just viewed)
  $this->assertSame(0,Post::published()->where('id','!=',$post->id)->sum('pageviews'));
 }
}
