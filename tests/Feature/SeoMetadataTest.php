<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoMetadataTest extends TestCase
{
    use RefreshDatabase;

    public function test_article_pages_render_metadata_and_article_schema(): void
    {
        $article = Article::create([
            'title' => 'Workflow Modernization Checklist',
            'slug' => 'workflow-modernization-checklist',
            'seo_title' => 'Workflow Modernization SEO Title',
            'seo_description' => 'A practical SEO description for workflow modernization leaders.',
            'featured_image_url' => 'https://example.com/workflow.jpg',
            'excerpt' => 'A fallback excerpt.',
            'body' => 'A longer body for fallback descriptions.',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('<meta name="description" content="A practical SEO description for workflow modernization leaders.">', false)
            ->assertSee('<meta property="og:title" content="Workflow Modernization SEO Title">', false)
            ->assertSee('<link rel="canonical" href="'.route('articles.show', $article).'">', false)
            ->assertSee('"@type":"Article"', false)
            ->assertSee('"headline":"Workflow Modernization SEO Title"', false)
            ->assertDontSee('"@type":"Organization"', false);

        $schema = $this->articleSchema($this->get(route('articles.show', $article))->getContent());
        $person = [
            '@type' => 'Person',
            '@id' => url('/').'#david-garcia',
            'name' => 'David Garcia',
            'url' => url('/'),
            'jobTitle' => 'Software engineer moving into AI engineering',
            'sameAs' => [
                'https://www.youtube.com/@GarciaSystems',
                'https://substack.com/@garciasystems',
                'https://github.com/Garcia-Systems',
                'https://www.linkedin.com/in/netdavid/',
            ],
        ];

        $this->assertSame($person, $schema['author']);
        $this->assertSame($person, $schema['publisher']);
    }

    public function test_article_pages_show_the_david_garcia_byline(): void
    {
        $article = Article::create([
            'title' => 'Byline Article',
            'slug' => 'byline-article',
            'excerpt' => 'Excerpt.',
            'body' => 'Body.',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        $this->assertSame('David Garcia', $article->author_name);

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('By David Garcia')
            ->assertDontSee('By Garcia Systems');
    }

    public function test_byline_and_article_schema_follow_the_configured_author_name(): void
    {
        config(['garcia.author.name' => 'Configured Author']);
        $article = Article::create([
            'title' => 'Configured Byline Article',
            'slug' => 'configured-byline-article',
            'excerpt' => 'Excerpt.',
            'body' => 'Body.',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        $response = $this->get(route('articles.show', $article))->assertOk()->assertSee('By Configured Author');
        $schema = $this->articleSchema($response->getContent());

        $this->assertSame('Configured Author', $schema['author']['name']);
        $this->assertSame('Configured Author', $schema['publisher']['name']);
    }

    private function articleSchema(string $html): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $matches);

        $schemas = collect($matches[1])->map(fn (string $json) => json_decode($json, true, flags: JSON_THROW_ON_ERROR));
        $article = $schemas->firstWhere('@type', 'Article');
        $this->assertNotNull($article, 'Article JSON-LD was not rendered.');

        return $article;
    }

    public function test_article_pages_fall_back_to_excerpt_when_seo_description_is_missing(): void
    {
        $article = Article::create([
            'title' => 'Fallback Metadata Article',
            'slug' => 'fallback-metadata-article',
            'excerpt' => 'This excerpt becomes the metadata description.',
            'body' => 'The article body is available if the excerpt is missing.',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('<meta name="description" content="This excerpt becomes the metadata description.">', false);
    }

    public function test_homepage_contains_default_metadata(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<title>Garcia Systems</title>', false)
            ->assertSee('<meta name="description" content="Garcia Systems is David Garcia&#039;s personal site documenting a move from software engineering into AI engineering: study notes, projects, and weekly tech news.">', false)
            ->assertSee('<meta property="og:description" content="Garcia Systems is David Garcia&#039;s personal site documenting a move from software engineering into AI engineering: study notes, projects, and weekly tech news.">', false)
            ->assertSee('<meta property="og:title" content="Garcia Systems">', false)
            ->assertSee('<link rel="canonical" href="'.route('home').'">', false)
            ->assertDontSee('"@type":"Organization"', false)
            ->assertSee('"@type":"Person"', false)
            ->assertSee('"name":"David Garcia"', false)
            ->assertSee('"jobTitle":"Software engineer moving into AI engineering"', false)
            ->assertSee('"sameAs":["https://www.youtube.com/@GarciaSystems","https://substack.com/@garciasystems","https://github.com/Garcia-Systems","https://www.linkedin.com/in/netdavid/"]', false)
            ->assertSee('"@type":"WebSite"', false)
            ->assertSee('"author":{"@type":"Person","@id":"'.url('/').'#david-garcia","name":"David Garcia"}', false)
            ->assertSee('<meta property="og:image" content="'.asset('images/garcia-systems-og.png').'">', false);

        $this->assertFileExists(public_path('images/garcia-systems-og.png'));
        $this->assertSame([1200, 630], array_slice(getimagesize(public_path('images/garcia-systems-og.png')), 0, 2));
    }
}
