<?php
namespace Tests\Feature;
use App\Models\{Category,Post};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogMobileCardsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_blog_sections_use_compact_equal_mobile_cards(): void
    {
        // A no-image, long-title post proves the fixed media box and clamps
        // keep it the same shape as imaged cards in every section.
        Post::create([
            'title' => 'A Very Long Mobile News Headline That Would Previously Make This Card Much Taller Than Its Neighbours',
            'slug' => 'long-mobile-card-headline',
            'summary' => str_repeat('Long excerpt text that should not stretch the mobile card. ', 4),
            'content' => '<p>Body</p>',
            'status' => 'published',
            'published_at' => now(),
            'is_breaking' => true,
            'is_featured' => true,
            'is_recommended' => true,
        ]);

        $html = $this->get('/blog')->assertOk()
            ->assertSee('Latest Posts')
            ->assertDontSee('🔴 Breaking News')
            ->assertSee('Featured Posts')
            ->assertSee('Most Read')
            ->assertSee('ip-card-media', false)
            ->assertSee('ip-card-placeholder', false)
            ->assertSee('ip-card-summary', false)
            ->assertSee('ip-meta-author', false)
            ->getContent();

        foreach ([
            // Fixed 16/10 media, cover-cropped, equal-height cards.
            '.ip-card-media{display:block;width:100%;aspect-ratio:16/10',
            '.ip-pcard-post .ip-card-media img{width:100%;height:100%;aspect-ratio:16/10;object-fit:cover',
            '.ip-pcard-post{overflow:hidden;padding:0;display:flex;flex-direction:column;height:100%',
            // Two-line title and excerpt clamps.
            '-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden',
            '.ip-post-in2 .ip-card-summary{display:-webkit-box;-webkit-line-clamp:2',
            // 360-430px audit: Latest/related and Breaking/Featured/category
            // all become compact 2-column grids with consistent gaps.
            '.ip-posts,.ip-posts-3{grid-template-columns:repeat(2,minmax(0,1fr));gap:.65rem}',
            '.ipb-grid4,.ipb-grid3{grid-template-columns:repeat(2,minmax(0,1fr));gap:.65rem}',
            '.ip-post-in2{padding:.65rem .65rem .7rem;gap:.38rem}',
            '.ip-post-in2 h3{font-size:.86rem;line-height:1.32;min-height:2.64em}',
            '.ip-post-in2 .ip-card-summary{display:none}',
            '.ip-meta2{padding-top:.35rem;font-size:.68rem;line-height:1.35;min-height:2.7em}',
            '.ip-meta-author{display:none}',
            '@media(max-width:380px)',
            '.ip-posts,.ip-posts-3{gap:.55rem}',
            // Most Read becomes matched compact rank cards, not long rows.
            '.ipb-mr{gap:.6rem}.ipb-rank{gap:.5rem;padding:.6rem',
            '.ipb-rank a{font-size:.8rem;line-height:1.3;min-height:2.6em}',
            '.ipb-rank small{font-size:.67rem;line-height:1.35',
        ] as $css) {
            $this->assertStringContainsString($css, $html, $css);
        }
    }

    public function test_category_and_related_cards_share_mobile_grid(): void
    {
        $cat=Category::create(['name'=>'Test Cat','slug'=>'test-cat']); Post::published()->first()->update(['category_id'=>$cat->id]); $this->get('/blog/category/test-cat')->assertOk()
            ->assertSee('ip-card-media', false)
            ->assertSee('.ip-posts,.ip-posts-3{grid-template-columns:repeat(2,minmax(0,1fr));gap:.65rem}', false);

        $post = Post::published()->firstOrFail();
        $this->get('/blog/'.$post->slug)->assertOk()
            ->assertSee('ip-posts ip-posts-3', false)
            ->assertDontSee('minmax(min(100%,19rem),1fr)', false);
    }
}
