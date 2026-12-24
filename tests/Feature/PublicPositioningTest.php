<?php

namespace Tests\Feature;

use App\Models\{Article, Video};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPositioningTest extends TestCase
{
    use RefreshDatabase;

    public function test_core_pages_present_the_reliable_software_positioning(): void
    {
        config(['garcia.features.opportunity_atlas' => true]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Software engineering, applied AI, and specifications')
            ->assertSee('Building reliable software', false)
            ->assertSee('in the age of AI', false)
            ->assertSee('Exploring how software engineering, machine learning, and AI agents come together to design, build, and validate reliable software systems.')
            ->assertSee('Software engineering')
            ->assertSee('AI engineering')
            ->assertSee('Specifications and projects')
            ->assertSee('Technology news')
            ->assertSee('Weekly AI and software news recaps, plus technical explainers.')
            ->assertSee("What you'll find")
            ->assertSee('Where I am now')
            ->assertSee('Follow along')
            ->assertSee("If you're hiring for AI engineering, I'd be glad to hear from you.", false)
            ->assertSee('href="https://www.youtube.com/@GarciaSystems"', false)
            ->assertDontSee('Business-first systems consulting')
            ->assertDontSee('How Garcia Systems Works')
            ->assertDontSee('From Friction to System')
            ->assertDontSee('Build the right system');

        $this->get(route('about'))
            ->assertOk()
            ->assertDontSee("It isn't a consulting firm.", false)
            ->assertDontSee("It's a website I built to document what I'm learning and building.", false)
            ->assertSeeText('Building reliable software in the age of AI.')
            ->assertDontSeeText('a small number of projects for local businesses')
            ->assertSee('What this site is for')
            ->assertSee('How I approach software engineering')
            ->assertSee('Where I am now')
            ->assertSee('Where this site is going')
            ->assertSee('Last updated: December 2026')
            ->assertSee('My professional background')
            ->assertSee('Say hello')
            ->assertSee('William &amp; Mary', false)
            ->assertDontSee('independent technology consulting practice');

        $this->get(route('atlas'))
            ->assertOk()
            ->assertSee('Applied Systems Labs')
            ->assertSee('not claims of paid client experience');
    }

    public function test_where_i_am_now_list_is_driven_by_config_on_home_and_about(): void
    {
        $studies = config('garcia.where_i_am_now');

        foreach ([route('home'), route('about')] as $url) {
            $response = $this->get($url)->assertOk();

            foreach ($studies as $study) {
                $response->assertSee($study['title'])->assertSee($study['status']);

                if ($study['author'] !== null) {
                    $response->assertSee('('.$study['author'].')');
                }
            }
        }

        config(['garcia.where_i_am_now' => [['title' => 'Edited item', 'author' => null, 'status' => 'Edited status']]]);

        foreach ([route('home'), route('about')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('Edited item')
                ->assertSee('Edited status')
                ->assertDontSee($studies[0]['title']);
        }
    }

    public function test_assessment_and_published_content_routes_remain_available(): void
    {
        config(['garcia.features.ai_assessment' => true]);
        $article = Article::create(['title' => 'Historical article', 'slug' => 'historical-article', 'excerpt' => 'Historical excerpt', 'body' => 'Historical copy', 'is_published' => true, 'published_at' => now()]);
        Video::create(['title' => 'Existing video', 'slug' => 'existing-video', 'url' => 'https://example.com/video', 'description' => 'Existing video description', 'is_published' => true]);

        $this->get(route('assessment'))->assertOk();
        $this->get(route('articles.show', $article))->assertOk()->assertSee('Historical copy');
        $this->get(route('videos'))->assertOk()->assertSee('https://example.com/video', false);
    }
}
