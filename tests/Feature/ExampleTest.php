<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_home_page_contains_three_carousel_slides(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('aria-label="Canobs travel highlights"', false)
            ->assertSee('data-hero-next', false)
            ->assertSee('Explore by journey')
            ->assertSee('alt="A lakeside Balinese temple surrounded by mountains and flowers"', false)
            ->assertSee('class="footer-social-strip"', false)
            ->assertSee('aria-label="WhatsApp is not configured. Open the contact form."', false);

        $content = $response->getContent();

        $this->assertSame(3, substr_count($content, 'data-hero-image'));
        $this->assertSame(3, substr_count($content, 'class="home-journey-card reveal"'));
        $this->assertSame(5, substr_count($content, 'class="social-icon-link is-unconfigured"'));
    }
}
