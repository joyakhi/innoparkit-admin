<?php
namespace Tests\Feature;
use App\Models\{AdSpace, Category, ContactMessage, Post, Setting, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;
class MergedSiteTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(); }
 private function user(string $email): User { return User::where('email',$email)->firstOrFail(); }

 public function test_homepage_services_about_contact_load(): void {
  $this->get('/')->assertOk()->assertSee('Transforming your')->assertSee('Graphics Design')
   ->assertSee('Latest from the Blog')->assertSee('info@innoparkit.com');
  $this->get('/services')->assertOk()->assertSee('Video Editing')->assertSee('Mobile App Development');
  $this->get('/about')->assertOk()->assertSee('2023')->assertSee('Kishoreganj');
  $this->get('/contact')->assertOk()->assertSee('Send Message');
 }
 public function test_blog_listing_article_category_tag_and_pageviews(): void {
  $post = Post::published()->firstOrFail(); $cat=Category::create(['name'=>'Test Cat','slug'=>'test-cat']); $post->update(['category_id'=>$cat->id]); $post->refresh();
  $views = $post->pageviews;
  $this->get('/blog')->assertOk()->assertSee($post->title);
  $this->get('/blog?search='.urlencode(Str::words($post->title,1,'')))->assertOk();
  $this->get('/blog/'.$post->slug)->assertOk()->assertSee($post->title)
   ->assertSee($post->author->name)->assertSee('Related Posts');
  $this->assertSame($views+1,$post->fresh()->pageviews);
  $this->get('/blog/category/'.$post->category->slug)->assertOk()->assertSee($post->title);
  $tag = $post->tags()->first();
  if ($tag) $this->get('/blog/tag/'.$tag->slug)->assertOk();
 }
 public function test_admin_post_crud_and_permissions(): void {
  $editor = $this->user('nahid@innoparkit.com');
  $viewer = $this->user('neo@innoparkit.com');
  $cat = Category::create(['name'=>'Test Cat','slug'=>'test-cat']);
  $this->actingAs($viewer)->get('/admin/posts')->assertForbidden();
  $this->actingAs($editor)->get('/admin/posts')->assertOk();
  $this->actingAs($editor)->post('/admin/posts',[
   'title'=>'Test Article From Editor','summary'=>str_repeat('Summary text. ',10),
   'content'=>'<p>First paragraph.</p><p>Second.</p><p>Third.</p>',
   'category_id'=>$cat->id,'author_id'=>$editor->id,'status'=>'published',
   'tags'=>'Testing, Laravel','keywords'=>'test, laravel',
  ])->assertRedirect(route('admin.posts.index'));
  $post = Post::where('slug','test-article-from-editor')->firstOrFail();
  $this->assertCount(2,$post->tags);
  $this->get('/blog/'.$post->slug)->assertOk()->assertSee('First paragraph');
  $this->actingAs($editor)->put('/admin/posts/'.$post->id,[
   'title'=>'Test Article Updated','content'=>'<p>Updated.</p>','category_id'=>$cat->id,
   'author_id'=>$editor->id,'status'=>'draft','tags'=>'Testing',
  ])->assertRedirect(route('admin.posts.index'));
  $this->get('/blog/'.$post->slug)->assertNotFound();
  $this->actingAs($editor)->delete('/admin/posts/'.$post->id)->assertRedirect();
  $this->assertSoftDeleted('posts',['id'=>$post->id]);
 }
 public function test_ad_spaces_admin_and_frontend_rendering(): void {
  $this->assertSame(11,AdSpace::count());
  $admin = $this->user('admin@innoparkit.com');
  $viewer = $this->user('neo@innoparkit.com');
  $this->actingAs($viewer)->get('/admin/ad-spaces')->assertForbidden();
  $this->actingAs($admin)->get('/admin/ad-spaces')->assertOk()
   ->assertSee('Select Ad Space')->assertSee('In-Article-2')
   ->assertSee('Desktop Banner (displayed on screens larger than 992px)')
   ->assertSee('AdSense Activation Code');
  $space = AdSpace::byKey('index-top');
  $this->actingAs($admin)->put('/admin/ad-spaces/'.$space->id,[
   'desktop_width'=>728,'desktop_height'=>90,'mobile_width'=>320,'mobile_height'=>100,
   'desktop_code'=>'<div>DESKTOP-AD-TEST</div>','mobile_code'=>'<div>MOBILE-AD-TEST</div>',
  ])->assertRedirect();
  $this->get('/blog')->assertOk()->assertSee('DESKTOP-AD-TEST',false)->assertSee('MOBILE-AD-TEST',false);
  // in-article ad inserted inside content
  $inArticle = AdSpace::byKey('in-article-1');
  $inArticle->update(['desktop_code'=>'<div>IN-ARTICLE-AD</div>','mobile_code'=>'<div>IN-ARTICLE-AD</div>']);
  $post = Post::published()->firstOrFail();
  $this->get('/blog/'.$post->slug)->assertOk()->assertSee('IN-ARTICLE-AD',false);
  // adsense footer code
  $this->actingAs($admin)->put('/admin/ad-spaces/adsense',['adsense_activation_code'=>'<!--ADSENSE-TEST-->'])
   ->assertRedirect();
  $this->get('/')->assertOk()->assertSee('ADSENSE-TEST',false);
 }
 public function test_contact_form_and_admin_messages(): void {
  $this->post('/contact',['name'=>'Test Visitor','email'=>'visitor@example.com',
   'subject'=>'Website quote','message'=>'I need a website for my shop.'])
   ->assertRedirect()->assertSessionHas('success');
  $this->assertDatabaseHas('contact_messages',['email'=>'visitor@example.com']);
  $admin = $this->user('admin@innoparkit.com');
  $message = ContactMessage::firstOrFail();
  $this->actingAs($admin)->get('/admin/messages')->assertOk()->assertSee('Website quote');
  $this->actingAs($admin)->get('/admin/messages/'.$message->id)->assertOk()->assertSee('I need a website');
  $this->assertTrue($message->fresh()->is_read);
 }
 public function test_settings_custom_code_maintenance_and_social(): void {
  $admin = $this->user('admin@innoparkit.com');
  $this->actingAs($admin)->get('/admin/settings?tab=codes')->assertOk()
   ->assertSee('Custom Code Before')->assertSee('Header Code')->assertSee('Footer Code');
  $this->actingAs($admin)->get('/admin/settings?tab=maintenance')->assertOk()->assertSee('Maintenance Mode');
  $this->actingAs($admin)->get('/admin/settings?tab=social')->assertOk()->assertSee('Social Media Settings');
  $this->actingAs($admin)->put('/admin/settings',[
   'app_name'=>'InnoPark IT','timezone'=>'Asia/Dhaka',
   'footer_about'=>'Footer about test text','copyright'=>'Copyright test 2026',
   'custom_code_before_head'=>'<!--HEAD-CODE-TEST-->',
   'custom_code_header'=>'<!--HEADER-CODE-TEST-->',
   'custom_code_footer'=>'<!--FOOTER-CODE-TEST-->',
   'social_facebook'=>'https://facebook.com/innoparkit',
   'contact_address'=>'Kishoreganj, Dhaka, Bangladesh','contact_email'=>'info@innoparkit.com',
   'contact_phone'=>'+8801712-916848','show_contact_in_footer'=>'1',
   'smtp_host'=>'mail.example.com','smtp_port'=>587,'smtp_username'=>'u','smtp_password'=>'secret-pass',
   'font_primary'=>'Inter','font_size'=>16,
  ])->assertRedirect();
  $this->get('/')->assertOk()->assertSee('HEAD-CODE-TEST',false)
   ->assertSee('HEADER-CODE-TEST',false)->assertSee('FOOTER-CODE-TEST',false)
   ->assertSee('Footer about test text')->assertSee('Copyright test 2026')
   ->assertSee('https://facebook.com/innoparkit',false);
  // SMTP password stored but never rendered back in settings page
  $this->assertSame('secret-pass',Setting::get('smtp_password'));
  $this->actingAs($admin)->get('/admin/settings')->assertOk()->assertDontSee('secret-pass');
  // maintenance mode blocks guests, admin still reaches panel
  Setting::set('maintenance_mode','1');
  auth()->logout();
  $this->get('/')->assertStatus(503)->assertSee('back soon',false);
  $this->actingAs($admin)->get('/admin')->assertOk();
  Setting::set('maintenance_mode','0');
  auth()->logout();
  $this->get('/')->assertOk();
 }

 public function test_homepage_ai_quote_portfolio_testimonials_faq_newsletter_whatsapp(): void {
  $this->get('/')->assertOk()->assertSee('AI Services')->assertSee('AI Chatbot Development')
   ->assertSee('Instant Quote Calculator')->assertSee('Our Portfolio')
   ->assertSee('What Clients Say')->assertSee('Frequently Asked Questions')
   ->assertSee('Join Our Newsletter')->assertSee('wa.me/8801712916848',false);
  $this->post('/newsletter',['email'=>'reader@example.com'])->assertRedirect();
  $this->assertDatabaseHas('newsletter_subscribers',['email'=>'reader@example.com']);
  $admin = $this->user('admin@innoparkit.com');
  $this->actingAs($admin)->get('/admin/portfolio')->assertOk();
  $this->actingAs($admin)->get('/admin/testimonials')->assertOk();
  $this->actingAs($admin)->get('/admin/newsletter')->assertOk()->assertSee('reader@example.com');
  $this->actingAs($admin)->post('/admin/portfolio',['title'=>'New Work','category'=>'Web',
   'description'=>'A project'])->assertRedirect(route('admin.portfolio.index'));
  $this->get('/')->assertOk()->assertSee('New Work');
 }
 public function test_login_page_contrast_classes(): void {
  $this->get('/login')->assertOk()->assertSee('Welcome back')
   ->assertSee('text-slate-900 dark:text-white',false)
   ->assertSee('text-slate-700 dark:text-slate-200',false);
 }

 public function test_settings_priority_tabs_and_integrations(): void {
  $admin = $this->user('admin@innoparkit.com');
  $this->actingAs($admin)->get('/admin/settings')->assertOk()
   ->assertSee('1. General')->assertSee('2. Logo & Branding')->assertSee('6. Ads / AdSense')
   ->assertSee('9. Maintenance Mode')->assertSee('10. Integrations');
  $this->actingAs($admin)->get('/admin/settings?tab=integrations')->assertOk()
   ->assertSee('Google reCAPTCHA')->assertSee('Facebook Comments')->assertSee('Cookies Warning');
  $this->actingAs($admin)->put('/admin/settings',[
   'app_name'=>'InnoPark IT','cookies_warning_enabled'=>'1',
   'cookies_text'=>'Cookie test text','cookies_button_text'=>'Got it',
   'facebook_comments_enabled'=>'1','facebook_app_id'=>'123456',
   'recaptcha_site_key'=>'site-key-test','recaptcha_secret_key'=>'secret-key-test',
  ])->assertRedirect();
  $this->get('/')->assertOk()->assertSee('Cookie test text')->assertSee('Got it');
  $post = Post::published()->firstOrFail();
  $this->get('/blog/'.$post->slug)->assertOk()->assertSee('fb-comments',false);
  $this->actingAs($admin)->get('/admin/settings')->assertOk()->assertDontSee('secret-key-test');
 }

 public function test_frontend_responsive_self_contained_css(): void {
  // Homepage: compact mobile hero, 2-col service cards, compact footer
  $this->get('/')->assertOk()
   ->assertSee('ip-slide-in{padding:2rem 1.25rem 3.6rem}',false)
   ->assertSee('.ip-grid-3{grid-template-columns:repeat(2,1fr)}',false)
   ->assertSee('.ip-footer-in{grid-template-columns:1fr 1fr',false)
   ->assertSee('ip-wa',false)->assertDontSee('class="max-w-7xl',false);
  foreach (['/services','/about','/contact','/blog'] as $url) {
   $this->get($url)->assertOk()->assertSee('ip-page',false)
    ->assertSee('.ip-page-wrap{padding:1.6rem .9rem 2.2rem}',false)
    ->assertDontSee('class="card ',false)->assertDontSee('btn btn-primary',false);
  }
  $post = Post::published()->firstOrFail();
  $this->get('/blog/'.$post->slug)->assertOk()->assertSee('ip-article',false)
   ->assertSee('ip-byline',false)->assertDontSee('class="card ',false);
 }
}
