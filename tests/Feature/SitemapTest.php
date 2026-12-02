<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    private function article(array $attributes): Article
    {
        return Article::create($attributes + ['excerpt' => 'Excerpt.', 'body' => 'Body.', 'is_published' => true, 'published_at' => now()->subDay()]);
    }

    public function test_sitemap_lists_public_pages_and_published_internal_articles(): void
    {
        $this->article(['title' => 'Published Note', 'slug' => 'published-note']);
        $this->article(['title' => 'Draft Note', 'slug' => 'draft-note', 'is_published' => false]);
        $this->article(['title' => 'Scheduled Note', 'slug' => 'scheduled-note', 'published_at' => now()->addWeek()]);
        $this->article(['title' => 'Substack Note', 'slug' => 'substack-note', 'external_url' => 'https://example.substack.com/p/note']);
        $this->article(['title' => 'Archived Note', 'slug' => 'archived-note'])->delete();
        Video::create(['title' => 'Recap', 'slug' => 'recap', 'url' => 'https://example.com/v', 'description' => 'Recap.', 'is_published' => true]);

        $response = $this->get('/sitemap.xml')->assertOk();

        $this->assertStringStartsWith('application/xml', $response->headers->get('Content-Type'));

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml);
        $locations = array_map(fn ($url) => (string) $url->loc, iterator_to_array($xml->url, false));

        $this->assertEqualsCanonicalizing([
            route('home'),
            route('about'),
            route('articles.index'),
            route('videos'),
            route('laravel-updates'),
            route('the-batch'),
            route('weekly-updates'),
            route('contact'),
            route('privacy'),
            url('/articles/published-note'),
        ], $locations);

        $response->assertSee('<lastmod>'.now()->toDateString().'</lastmod>', false);
    }

    public function test_sitemap_renders_with_no_content(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk();

        $this->assertNotFalse(simplexml_load_string($response->getContent()));
        $response->assertSee('<loc>'.route('home').'</loc>', false)->assertDontSee('<lastmod>', false);
    }

    public function test_feature_flagged_pages_appear_only_when_enabled(): void
    {
        $this->get('/sitemap.xml')
            ->assertDontSee(route('atlas'), false)
            ->assertDontSee(route('assessment'), false);

        config(['garcia.features.opportunity_atlas' => true, 'garcia.features.ai_assessment' => true]);

        $this->get('/sitemap.xml')
            ->assertSee('<loc>'.route('atlas').'</loc>', false)
            ->assertSee('<loc>'.route('assessment').'</loc>', false);
    }

    public function test_robots_txt_allows_crawling_and_references_the_sitemap(): void
    {
        $response = $this->get('/robots.txt')->assertOk();

        $this->assertStringStartsWith('text/plain', $response->headers->get('Content-Type'));
        $this->assertSame("User-agent: *\nDisallow:\n\nSitemap: ".url('/sitemap.xml')."\n", $response->getContent());
        $this->assertFileDoesNotExist(public_path('robots.txt'));
    }
}
