<?php

namespace Tests\Feature;

use App\Models\{Article, Video};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPositioningTest extends TestCase
{
    use RefreshDatabase;

    public function test_core_pages_present_the_personal_ai_transition_positioning(): void
    {
        config(['garcia.features.opportunity_atlas' => true]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('From software engineering to AI engineering')
            ->assertSee('Documenting my', false)
            ->assertSee('move into AI', false)
            ->assertSee("I'm David Garcia, a software engineer with more than ten years of back-end experience.", false)
            ->assertSee("What you'll find")
            ->assertSee('News recaps and explainers')
            ->assertSee("Weekly AI and software news recaps, plus short explainers on what I'm studying.")
            ->assertDontSee('Weekly tech news')
            ->assertSee('Study notes')
            ->assertSee('Projects')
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
            ->assertSeeText("Garcia Systems is where I share my interest in software engineering. It's where I document my move into AI engineering. I'm David Garcia, a software engineer in Williamsburg, Virginia.", false)
            ->assertDontSeeText('a small number of projects for local businesses')
            ->assertSee('What this site is for')
            ->assertSee('Where I am now')
            ->assertSee("What's next", false)
            ->assertSee("I'm aiming to finish both certifications this winter. This site is where I spend most of my time, so expect it to change quickly.", false)
            ->assertDontSee('Model Context Protocol')
            ->assertSee('Last updated: November 2026')
            ->assertSee('My background')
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
        foreach ([route('home'), route('about')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('Python Machine Learning')
                ->assertSee('(Sebastian Raschka)')
                ->assertSee('Chapter 9')
                ->assertSee('PyTorch certification')
                ->assertSee('Preparing')
                ->assertSee('AI Agents with MCP')
                ->assertSee('(Kyle Stratis)')
                ->assertSee('Reading, toward an MCP certification');
        }

        config(['garcia.where_i_am_now' => [['title' => 'Edited item', 'author' => null, 'status' => 'Edited status']]]);

        foreach ([route('home'), route('about')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('Edited item')
                ->assertSee('Edited status')
                ->assertDontSee('Python Machine Learning');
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
