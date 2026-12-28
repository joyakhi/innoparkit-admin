<?php
namespace Tests\Feature;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageCardsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_homepage_blog_uses_compact_shared_cards(): void
    {
        Post::create([
            'title' => 'A Very Long Homepage Headline That Previously Stretched The Blog Card Far Taller Than Its Neighbours',
            'slug' => 'long-homepage-card-headline',
            'summary' => str_repeat('Long excerpt that must not stretch the homepage card. ', 4),
            'content' => '<p>Body</p>',
            'status' => 'published',
            'published_at' => now(),
            'is_featured' => true,
        ]);

        $html = $this->get('/')->assertOk()
            ->assertSee('ip-home-blog', false)
            ->assertSee('ip-pcard ip-pcard-post ip-reveal', false)
            ->assertSee('ip-card-media', false)
            ->assertSee('ip-card-placeholder', false)
            ->assertSee('ip-card-summary', false)
            ->getContent();

        foreach ([
            // Mobile/tablet 2-col, desktop balanced 3-col, equal height.
            '.ip-home-blog{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1.1rem;align-items:stretch}',
            '@media(min-width:1024px){.ip-home-blog{grid-template-columns:repeat(3,minmax(0,1fr))}}',
            ' .ip-home-blog{gap:.65rem}',
            ' .ip-home-blog{gap:.55rem}',
            // Shared compact card: 16/10 media, 2-line title, excerpt hidden mobile.
            '.ip-card-media{display:block;width:100%;aspect-ratio:16/10',
            '.ip-post-in2 h3{font-size:.86rem;line-height:1.32;min-height:2.64em}',
            '.ip-post-in2 .ip-card-summary{display:none}',
            // Other homepage cards audited: equal height + clamps.
            '.ip-grid>.ip-card,.ip-grid>.ip-glass{height:100%;box-sizing:border-box;min-width:0;display:flex;flex-direction:column}',
            '.ip-grid .ip-card p,.ip-grid .ip-glass p{display:-webkit-box;-webkit-line-clamp:3',
            '.ip-work img,.ip-work-ph{width:100%;aspect-ratio:16/10;object-fit:cover',
            '.ip-tcard .ip-quote-txt{display:-webkit-box;-webkit-line-clamp:4',
            'ip-tcard ip-reveal',
        ] as $css) {
            $this->assertStringContainsString($css, $html, $css);
        }

        // Old tall homepage-only card markup is gone.
        $this->assertStringNotContainsString('ip-card ip-post', $html);
        $this->assertStringNotContainsString('.ip-post-in{padding:1.4rem', $html);
    }
}
