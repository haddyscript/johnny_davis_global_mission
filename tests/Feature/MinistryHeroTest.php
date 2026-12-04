<?php

namespace Tests\Feature;

use Database\Seeders\NavItemSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MinistryHeroTest extends TestCase
{
    use RefreshDatabase;

    private const PHOTO = 'images/johnny-davis-ministry/johnny-davis-hero-chair.webp';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(NavItemSeeder::class);
    }

    private function hero(): string
    {
        $html = $this->get('https://johnnydavisministries.org/')->assertOk()->getContent();

        preg_match('/<section id="hero".*?<\/section>/s', $html, $matches);
        $this->assertNotEmpty($matches, 'Ministry hero is missing.');

        return $matches[0];
    }

    public function test_hero_uses_johnnys_new_photo_on_the_right(): void
    {
        $hero = $this->hero();

        $this->assertMatchesRegularExpression(
            '/class="hero-content">.*?<\/div>\s*<figure class="hero-portrait">\s*<img class="hero-photo"\s+src="'.preg_quote(asset(self::PHOTO), '/').'"\s+alt="Johnny Davis"\s+width="971" height="1620"/s',
            $hero
        );
        $this->assertFileExists(public_path(self::PHOTO));
    }

    public function test_old_baked_in_hero_graphics_are_no_longer_used(): void
    {
        $hero = $this->hero();

        foreach (['hero-remove-2-buttons.png', 'background-pic-behind.jpeg', 'slide-bg', 'hero-dome-veil'] as $old) {
            $this->assertStringNotContainsString($old, $hero);
        }
        $this->assertStringNotContainsString('hero-section-mobile-view.png', file_get_contents(public_path('css/for_ministry.css')));
    }

    public function test_tagline_is_exactly_as_requested(): void
    {
        $hero = $this->hero();

        $this->assertStringContainsString('<p class="hero-script">Transforming Lives | Empowering Communities.</p>', $hero);
        $this->assertStringNotContainsString('sr-only', $hero);
    }

    public function test_text_and_buttons_read_in_order_with_the_intro_line_before_the_buttons(): void
    {
        $this->assertMatchesRegularExpression(
            '/Empowering to Lead.*?Maximizing Vision.*?<h1 class="hero-headline">.*?Johnny Davis.*?Ministries.*?Transforming Lives \| Empowering Communities\..*?<p class="hero-explore">\s*Explore ministry updates, videos, podcast, and upcoming events\.\s*<\/p>\s*<div class="hero-ctas">.*?Watch Daily Push.*?Support the Mission/s',
            $this->hero()
        );
    }

    public function test_focus_areas_are_listed_under_the_hero(): void
    {
        $this->assertMatchesRegularExpression(
            '/<ul class="hero-focus" aria-label="Ministry focus areas">\s*<li>Teaching<\/li>\s*<li>Prophetic Word<\/li>\s*<li>Prayer<\/li>\s*<li>Healing<\/li>/',
            $this->hero()
        );
    }
}
