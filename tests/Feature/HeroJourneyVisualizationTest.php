<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeroJourneyVisualizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_provides_the_progressive_learning_path_visualization(): void
    {
        $study = config('garcia.where_i_am_now.0');

        $response = $this->get('/')
            ->assertOk()
            ->assertSee('data-hero-journey', false)
            ->assertSee('data-hero-journey-fallback', false)
            ->assertSee('data-hero-journey-canvas', false)
            ->assertSee('from back-end skills (PHP, SQL, Laravel) through machine learning (NumPy, scikit-learn) to PyTorch and AI agents (MCP)', false)
            ->assertSee('data-current="scikit-learn"', false)
            ->assertSee('You are here')
            ->assertSee("scikit-learn. {$study['title']} ({$study['author']}): {$study['status']}.", false);

        foreach (['php', 'sql', 'laravel', 'numpy', 'scikit-learn', 'pytorch', 'agents'] as $step) {
            $response->assertSee('data-journey-node="'.$step.'"', false);
        }

        $this->assertSame(4, substr_count($response->getContent(), 'data-state="done"') / 2);
        $this->assertSame(1, substr_count($response->getContent(), 'data-state="current"') / 2);
    }

    public function test_marker_follows_the_first_staged_item_in_the_where_i_am_now_list(): void
    {
        config(['garcia.where_i_am_now' => [
            ['title' => 'No stage here', 'author' => null, 'status' => 'Ignored by the path'],
            ['title' => 'PyTorch certification', 'author' => null, 'status' => 'Exam booked', 'stage' => 'pytorch'],
            ['title' => 'AI Agents with MCP', 'author' => 'Kyle Stratis', 'status' => 'Reading', 'stage' => 'agents'],
        ]]);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-current="pytorch"', false)
            ->assertDontSee('data-current="scikit-learn"', false)
            ->assertSee('PyTorch. PyTorch certification: Exam booked.', false);
    }

    public function test_path_renders_without_a_marker_when_no_item_has_a_known_stage(): void
    {
        config(['garcia.where_i_am_now' => [
            ['title' => 'Something else', 'author' => null, 'status' => 'Reading', 'stage' => 'not-a-step'],
        ]]);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-hero-journey', false)
            ->assertSee('data-journey-node="pytorch"', false)
            ->assertDontSee('data-current=', false)
            ->assertDontSee('You are here');
    }
}
