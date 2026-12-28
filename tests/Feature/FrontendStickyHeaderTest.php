<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendStickyHeaderTest extends TestCase
{
    use RefreshDatabase;

    public function test_main_header_is_fixed_sticky_on_non_blog_pages(): void
    {
        foreach (['/', '/services', '/about', '/contact'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('.ip-header{position:fixed;top:0;left:0;right:0;z-index:60', false)
                ->assertSee('padding-top:64px', false)
                ->assertSee('.ip-header.ip-scrolled{box-shadow:', false)
                ->assertSee('ip-scrolled', false)
                ->assertSee('.ip-mobile-menu{display:none;position:absolute;top:100%', false)
                ->assertSee('@supports (overflow:clip){html,body{overflow-x:clip}}', false);
        }
    }

    public function test_blog_header_hide_behaviour_kept_with_fixed_header(): void
    {
        $this->get('/blog')->assertOk()
            ->assertSee("important(header, 'position', 'fixed')", false)
            ->assertSee('ip-header-hidden', false)
            ->assertSee("important(blogNav, 'position', 'sticky')", false);
    }
}
