<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class VideoSeriesTest extends TestCase
{
    use RefreshDatabase;

    private const PAGES = [
        'laravel-updates' => ['title' => 'Laravel Updates', 'intro' => 'Each week I recap the Laravel news I follow.'],
        'the-batch' => ['title' => 'The Batch', 'intro' => "Each week I recap The Batch, DeepLearning.AI's newsletter on AI news."],
        'weekly-updates' => ['title' => 'Weekly Updates', 'intro' => "What I studied this week on my way to AI certifications, and the software I'd build with it."],
    ];

    private function video(string $title, ?string $series, array $attributes = []): Video
    {
        return Video::create($attributes + [
            'title' => $title,
            'slug' => str($title)->slug()->toString(),
            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'description' => "Description of {$title}.",
            'series' => $series,
            'is_published' => true,
        ]);
    }

    public function test_each_series_page_shows_its_title_intro_and_only_its_own_videos(): void
    {
        $this->video('Laravel Episode', 'laravel-updates');
        $this->video('Batch Episode', 'the-batch');
        $this->video('Personal Episode', 'weekly-updates');
        $this->video('Standalone Explainer', null);
        $this->video('Draft Laravel Episode', 'laravel-updates', ['is_published' => false]);
        $this->video('Archived Batch Episode', 'the-batch')->delete();

        $own = ['laravel-updates' => 'Laravel Episode', 'the-batch' => 'Batch Episode', 'weekly-updates' => 'Personal Episode'];

        foreach (self::PAGES as $slug => $page) {
            $response = $this->get('/'.$slug)->assertOk();
            $main = str($response->getContent())->between('<main', '</main>')->toString();

            $response
                ->assertSee('<link rel="canonical" href="'.url($slug).'">', false)
                ->assertSee('>'.$page['title'].'</h1>', false)
                ->assertSee($page['intro']);

            $this->assertStringContainsString($own[$slug], $main);
            $this->assertSame(1, substr_count($main, 'Watch on YouTube'));

            foreach (array_diff($own, [$own[$slug]]) + ['Standalone Explainer', 'Draft Laravel Episode', 'Archived Batch Episode'] as $other) {
                $this->assertStringNotContainsString($other, $main);
            }
        }
    }

    public function test_each_series_page_has_its_own_seo_title_and_description(): void
    {
        $seen = [];

        foreach (array_keys(self::PAGES) as $slug) {
            $html = $this->get('/'.$slug)->assertOk()->getContent();

            preg_match('/<title>(.*?)<\/title>/', $html, $title);
            preg_match('/<meta name="description" content="(.*?)">/', $html, $description);

            $this->assertStringEndsWith(' | Garcia Systems', $title[1]);
            $this->assertNotSame('', $description[1]);
            $seen[] = $title[1].'|'.$description[1];
        }

        $this->assertCount(3, array_unique($seen));

        $this->get('/the-batch')
            ->assertSee('<title>The Batch: weekly AI news recaps | Garcia Systems</title>', false);
    }

    public function test_series_pages_list_newest_first_and_paginate_like_the_videos_page(): void
    {
        foreach (range(1, 11) as $number) {
            $label = str_pad((string) $number, 2, '0', STR_PAD_LEFT);
            $this->video("Batch Recap {$label}", 'the-batch', ['published_on' => now()->subDays(20 - $number)->toDateString()]);
        }

        $first = $this->get('/the-batch')->assertOk()
            ->assertSeeInOrder(['Batch Recap 11', 'Batch Recap 10', 'Batch Recap 03'])
            ->assertDontSee('Batch Recap 02')
            ->assertSee(route('the-batch', ['page' => 2]), false);
        $this->assertSame(9, substr_count($first->getContent(), 'Watch on YouTube'));

        $this->get('/the-batch?page=2')->assertOk()
            ->assertSeeInOrder(['Batch Recap 02', 'Batch Recap 01'])
            ->assertSee('<link rel="canonical" href="'.route('the-batch', ['page' => 2]).'">', false);

        $this->get('/the-batch?page=3')->assertNotFound();
    }

    public function test_an_empty_series_page_says_there_are_no_videos_yet(): void
    {
        $this->get('/weekly-updates')->assertOk()->assertSee('No videos yet.');
    }

    public function test_main_navigation_lists_the_sections_in_order(): void
    {
        $expected = ['Laravel Updates', 'The Batch', 'Weekly Updates', 'Articles', 'About', 'Contact'];
        $hrefs = [url('laravel-updates'), url('the-batch'), url('weekly-updates'), route('articles.index'), route('about'), route('contact')];

        foreach (['/', '/the-batch', '/about', '/contact'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();

            foreach (['<div class="hidden items-center gap-1 lg:flex">', 'aria-label="Mobile primary navigation"'] as $marker) {
                $nav = str($html)->after($marker)->before('</div>')->toString();

                preg_match_all('/<a\s+href="([^"]+)"[^>]*>\s*(.*?)\s*<\/a>/s', $nav, $links);

                $this->assertSame($expected, $links[2], "Navigation labels on {$path}");
                $this->assertSame($hrefs, $links[1], "Navigation links on {$path}");
            }
        }

        $this->get('/the-batch')->assertSee('aria-current="page"', false);
    }

    public function test_old_videos_url_still_works_as_the_all_videos_page(): void
    {
        $this->video('Laravel Episode', 'laravel-updates');
        $this->video('Standalone Explainer', null);

        $this->get('/videos')
            ->assertOk()
            ->assertSee('<title>Videos | Garcia Systems</title>', false)
            ->assertSee('Laravel Episode')
            ->assertSee('Standalone Explainer');
    }

    public function test_other_pages_stay_reachable_from_the_footer(): void
    {
        $footer = str($this->get('/')->assertOk()->getContent())->after('aria-label="Footer navigation"')->before('</nav>')->toString();

        foreach ([route('home'), url('laravel-updates'), url('the-batch'), url('weekly-updates'), route('articles.index'), route('about'), route('videos'), route('contact')] as $href) {
            $this->assertStringContainsString('href="'.$href.'"', $footer);
        }
    }

    public function test_sitemap_lists_the_series_pages(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk();

        foreach (array_keys(self::PAGES) as $slug) {
            $response->assertSee('<loc>'.url($slug).'</loc>', false);
        }
    }

    public function test_admin_can_set_and_clear_a_videos_series(): void
    {
        $user = User::factory()->create();
        $payload = ['title' => 'Series Video', 'slug' => 'series-video', 'youtube_url' => 'https://youtu.be/dQw4w9WgXcQ', 'description' => 'Description', 'is_published' => '1'];

        $this->actingAs($user)->post('/admin/videos', $payload + ['series' => 'the-batch'])->assertRedirect();
        $video = Video::where('slug', 'series-video')->firstOrFail();
        $this->assertSame('the-batch', $video->series);

        $this->actingAs($user)->get(route('admin.videos.edit', $video))
            ->assertOk()
            ->assertSee('name="series"', false)
            ->assertSee('<option value="the-batch" selected>The Batch</option>', false)
            ->assertSee('<option value="laravel-updates" >Laravel Updates</option>', false)
            ->assertSee('<option value="weekly-updates" >Weekly Updates</option>', false);

        $this->get('/the-batch')->assertSee('Series Video');
        $this->get('/weekly-updates')->assertDontSee('Series Video');

        $this->actingAs($user)->put(route('admin.videos.update', $video), $payload + ['series' => 'weekly-updates'])->assertRedirect();
        $this->assertSame('weekly-updates', $video->fresh()->series);
        $this->get('/the-batch')->assertDontSee('Series Video');
        $this->get('/weekly-updates')->assertSee('Series Video');

        $this->actingAs($user)->put(route('admin.videos.update', $video), $payload + ['series' => ''])->assertRedirect();
        $this->assertNull($video->fresh()->series);
    }

    public function test_admin_cannot_save_an_unknown_series(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/admin/videos', ['title' => 'Bad', 'youtube_url' => 'https://youtu.be/dQw4w9WgXcQ', 'description' => 'D', 'series' => 'cooking'])
            ->assertSessionHasErrors('series');

        $this->assertDatabaseMissing('videos', ['title' => 'Bad']);
    }

    public function test_admin_video_list_can_be_filtered_by_series(): void
    {
        $this->video('Laravel Episode', 'laravel-updates');
        $this->video('Batch Episode', 'the-batch');
        $this->video('Standalone Explainer', null);
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/videos')
            ->assertOk()
            ->assertSee('name="series"', false)
            ->assertSee('Laravel Episode')->assertSee('Batch Episode')->assertSee('Standalone Explainer')
            ->assertSee('No series · standalone-explainer', false);

        $this->actingAs($user)->get('/admin/videos?series=the-batch')
            ->assertOk()
            ->assertSee('Batch Episode')->assertDontSee('Laravel Episode')->assertDontSee('Standalone Explainer');

        $this->actingAs($user)->get('/admin/videos?series=none')
            ->assertOk()
            ->assertSee('Standalone Explainer')->assertDontSee('Laravel Episode')->assertDontSee('Batch Episode');
    }

    public function test_guests_cannot_reach_the_admin_video_screens(): void
    {
        $video = $this->video('Batch Episode', 'the-batch');

        $this->get('/admin/videos')->assertRedirect('/login');
        $this->get('/admin/videos?series=the-batch')->assertRedirect('/login');
        $this->get(route('admin.videos.edit', $video))->assertRedirect('/login');
        $this->put(route('admin.videos.update', $video), ['title' => 'X', 'youtube_url' => 'https://youtu.be/dQw4w9WgXcQ', 'description' => 'D', 'series' => 'weekly-updates'])->assertRedirect('/login');

        $this->assertSame('the-batch', $video->fresh()->series);
    }

    public function test_migration_places_existing_videos_by_title(): void
    {
        $migration = require database_path('migrations/2026_12_02_000001_add_series_to_videos.php');
        $migration->down();
        $this->assertFalse(Schema::hasColumn('videos', 'series'));

        $titles = [
            'Garcia Systems | Weekly Update | AI Engineering, Solutions Engineering, Laravel News' => 'weekly-updates',
            'Garcia Systems | Weekly Update | November 9–13, 2026' => 'weekly-updates',
            'This Week in Laravel #641: Laravel 13.42, AI SDK 1.4 & Rest Api 3.0 (via Laravel News)' => 'laravel-updates',
            'GPT-6 Cyber Patches 948 Linux Flaws, LLMs Edit Neural Weights | The Batch #379' => 'the-batch',
            'Understanding Adaline' => null,
            'Inside Digital Banking Systems' => null,
        ];

        $number = 0;
        foreach (array_keys($titles) as $title) {
            $number++;
            DB::table('videos')->insert(['title' => $title, 'slug' => "video-{$number}", 'url' => 'https://youtu.be/dQw4w9WgXcQ', 'description' => 'D', 'is_published' => $number !== 2, 'created_at' => now(), 'updated_at' => now()]);
        }

        $migration->up();

        foreach ($titles as $title => $series) {
            $this->assertSame($series, DB::table('videos')->where('title', $title)->value('series'), $title);
        }
    }
}
