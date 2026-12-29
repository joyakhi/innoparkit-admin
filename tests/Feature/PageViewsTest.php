<?php
namespace Tests\Feature;
use App\Models\{PageView, Post, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class PageViewsTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(); }
 private function samplePost(): Post {
  $post = Post::published()->firstOrFail();
  $post->update(['pageviews'=>0]);
  PageView::where('post_id',$post->id)->delete();
  return $post->fresh();
 }
 public function test_guest_view_counts_once_per_day_and_sets_visitor_cookie(): void {
  $post = $this->samplePost();
  $this->withUnencryptedCookie('visitor_token','guest-token-1')->get('/blog/'.$post->slug)->assertOk()->assertCookie('visitor_token')
   ->assertSee('1 views');
  $this->assertSame(1,$post->fresh()->pageviews);
  // Same visitor again today: deduped.
  $this->withUnencryptedCookie('visitor_token','guest-token-1')
   ->get('/blog/'.$post->slug)->assertOk();
  $this->assertSame(1,$post->fresh()->pageviews);
  $this->assertSame(1,PageView::where('post_id',$post->id)->count());
 }
 public function test_different_visitors_on_same_ip_each_count(): void {
  $post = $this->samplePost();
  // Shared mobile NAT / proxy IP + same UA, different visitor cookies.
  PageView::record($post,'203.0.113.9','Mozilla/5.0','visitor-a');
  PageView::record($post,'203.0.113.9','Mozilla/5.0','visitor-b');
  PageView::record($post,'203.0.113.9','Mozilla/5.0','visitor-a');
  $this->assertSame(2,$post->fresh()->pageviews);
 }
 public function test_staff_excluded_but_writer_and_reader_count(): void {
  $post = $this->samplePost();
  $admin = User::where('email','admin@innoparkit.com')->firstOrFail();
  $this->actingAs($admin)->get('/blog/'.$post->slug)->assertOk();
  $this->assertSame(0,$post->fresh()->pageviews);
  $writer = User::create(['name'=>'Reader','email'=>'reader@example.com',
   'password'=>bcrypt('password'),'is_active'=>true]);
  $writer->assignRole('Writer');
  $this->actingAs($writer)->withUnencryptedCookie('visitor_token','writer-token')
   ->get('/blog/'.$post->slug)->assertOk();
  $this->assertSame(1,$post->fresh()->pageviews);
 }
 public function test_bots_do_not_count_and_counter_self_heals(): void {
  $post = $this->samplePost();
  $this->assertFalse(PageView::record($post,'198.51.100.4','Googlebot/2.1','bot-token'));
  $this->assertSame(0,$post->fresh()->pageviews);
  PageView::record($post,'198.51.100.5','Mozilla/5.0','real-1');
  PageView::record($post,'198.51.100.6','Mozilla/5.0','real-2');
  // Simulate a deploy resetting the cached counter while rows survive.
  $post->update(['pageviews'=>0]);
  PageView::reconcileCounters();
  $this->assertSame(2,$post->fresh()->pageviews);
 }
 public function test_views_display_on_blog_cards_and_admin(): void {
  $post = $this->samplePost();
  PageView::record($post,'192.0.2.1','Mozilla/5.0','display-1');
  $this->get('/blog')->assertOk()->assertSee('1 views');
  $admin = User::where('email','admin@innoparkit.com')->firstOrFail();
  $this->actingAs($admin)->get('/admin/posts')->assertOk()->assertSee('Views');
  $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Views Today');
 }
}
