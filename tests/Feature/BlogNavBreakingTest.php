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

 public function test_blog_shows_single_breaking_ticker_only(): void {
  $breaking = Post::published()->where('is_breaking',true)->firstOrFail();
  $html = $this->get('/blog')->assertOk()
   ->assertSee('ipb-nav-ticker',false)
   ->assertSee('id="breaking"',false)
   ->assertDontSee('🔴 Breaking News')
   ->assertDontSee('class="ipb-ticker"',false)
   ->assertSee($breaking->title)->getContent();
  // Exactly one breaking ticker on the page (under the nav).
  $this->assertSame(1, substr_count($html, 'aria-label="Breaking news"'));
 }

 public function test_breaking_ticker_is_single_line_moving_marquee(): void {
  $html = $this->get('/blog')->assertOk()->getContent();
  foreach ([
   // Single nav ticker: nowrap track, seamless -50% loop, pause states.
   '.ipb-nav-ticker .track{display:flex;flex-wrap:nowrap;width:max-content;animation:ipTickerMove',
   '@keyframes ipTickerMove{from{transform:translateX(0)}to{transform:translateX(-50%)}}',
   '.ipb-nav-ticker:hover .track,.ipb-nav-ticker:focus-within .track,',
   '.ipb-nav-ticker:active .track{animation-play-state:paused}',
   '.ipb-nav-ticker a{color:#fff;text-decoration:none;font-weight:600;font-size:.88rem;white-space:nowrap;flex:none',
   'animation-duration:',
   'aria-hidden="true"',
  ] as $needle) {
   $this->assertStringContainsString($needle, $html, "missing $needle");
  }
  // Old static scroll track (stacked/clipped on mobile) is gone.
  $this->assertStringNotContainsString('.ipb-nav-ticker .track{display:flex;gap:2.2rem;overflow-x:auto', $html);
  $this->assertStringNotContainsString('class="ipb-ticker"', $html);
  $this->assertStringNotContainsString('🔴 Breaking News', $html);
  $this->assertSame(1, substr_count($html, 'aria-label="Breaking news"'));
  // Breaking title appears in the single ticker, duplicated once for the loop.
  $breaking = Post::published()->where('is_breaking',true)->firstOrFail();
  $this->assertGreaterThanOrEqual(2, substr_count($html, $breaking->title));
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
