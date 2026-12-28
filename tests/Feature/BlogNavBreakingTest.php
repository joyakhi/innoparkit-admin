<?php
namespace Tests\Feature;
use App\Models\{Category, Post, Setting};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class BlogNavBreakingTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(); }

 public function test_seeded_samples_flagged_breaking_featured_slider(): void {
  $flagged = Post::published()->where('is_breaking',true)
   ->where('is_featured',true)->where('is_slider',true)->count();
  $this->assertGreaterThanOrEqual(2,$flagged);
 }

 public function test_blog_shows_breaking_section_and_ticker(): void {
  $breaking = Post::published()->where('is_breaking',true)->firstOrFail();
  $this->get('/blog')->assertOk()
   ->assertSee('ipb-nav-ticker',false)
   ->assertSee('Breaking News')
   ->assertSee($breaking->title);
 }

 public function test_blog_nav_wraps_and_lists_all_categories(): void {
  $res = $this->get('/blog')->assertOk()
   ->assertSee('flex-wrap:wrap',false)
   ->assertSee('Become a Writer')->assertSee('Most Read');
  foreach (Category::topLevel()->pluck('name') as $name)
   $res->assertSee($name);
 }

 public function test_boot_ensure_flags_latest_posts_once(): void {
  // Simulate a live DB seeded before flags existed.
  Post::query()->update(['is_breaking'=>false,'is_featured'=>false,'is_slider'=>false]);
  Setting::where('key','breaking_seeded')->delete();
  $this->assertSame(2,Post::ensureBreakingSeeded());
  $this->assertSame(2,Post::published()->where('is_breaking',true)
   ->where('is_featured',true)->where('is_slider',true)->count());
  // Guarded: admin unflagging later is not overridden on next boot.
  Post::query()->update(['is_breaking'=>false]);
  $this->assertSame(0,Post::ensureBreakingSeeded());
  $this->assertSame(0,Post::published()->where('is_breaking',true)->count());
 }
}
