<?php

namespace Tests\Feature;

use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicVideosPaginationTest extends TestCase
{
    use RefreshDatabase;

    /** Creates published videos numbered 01..$count, where a higher number is newer. */
    private function createVideos(int $count): void
    {
        foreach (range(1, $count) as $number) {
            $label = str_pad((string) $number, 2, '0', STR_PAD_LEFT);

            Video::create([
                'title' => "Weekly Recap {$label}",
                'slug' => "weekly-recap-{$label}",
                'url' => "https://example.com/videos/{$label}",
                'description' => 'Recap.',
                'is_published' => true,
            ])->forceFill(['created_at' => now()->subDays($count - $number)])->save();
        }
    }

    public function test_first_page_shows_the_nine_newest_videos_and_pagination_links(): void
    {
        $this->createVideos(11);

        $response = $this->get('/videos')->assertOk();

        $response->assertSeeInOrder(['Weekly Recap 11', 'Weekly Recap 10', 'Weekly Recap 03']);
        foreach (range(3, 11) as $number) {
            $response->assertSee('Weekly Recap '.str_pad((string) $number, 2, '0', STR_PAD_LEFT));
        }
        $response->assertDontSee('Weekly Recap 02')
            ->assertDontSee('Weekly Recap 01')
            ->assertSee('aria-label="Pagination Navigation"', false)
            ->assertSee(route('videos', ['page' => 2]), false)
            ->assertSee('<link rel="canonical" href="'.route('videos').'">', false);

        $this->assertSame(9, substr_count($response->getContent(), 'Watch on YouTube'));
    }

    public function test_second_page_shows_the_remaining_videos_with_a_self_referencing_canonical(): void
    {
        $this->createVideos(11);

        $response = $this->get('/videos?page=2')->assertOk();

        $response->assertSeeInOrder(['Weekly Recap 02', 'Weekly Recap 01'])
            ->assertDontSee('Weekly Recap 03')
            ->assertDontSee('Weekly Recap 11')
            ->assertSee('aria-label="Pagination Navigation"', false)
            ->assertSee('<link rel="canonical" href="'.route('videos', ['page' => 2]).'">', false);

        $this->assertSame(2, substr_count($response->getContent(), 'Watch on YouTube'));
    }

    public function test_pagination_links_preserve_other_query_parameters(): void
    {
        $this->createVideos(11);

        $this->get('/videos?ref=newsletter')
            ->assertOk()
            ->assertSee('ref=newsletter', false)
            ->assertSee('page=2', false);
    }

    public function test_out_of_range_page_returns_not_found(): void
    {
        $this->createVideos(11);

        $this->get('/videos?page=3')->assertNotFound();
    }

    public function test_no_pagination_links_when_videos_fit_on_one_page(): void
    {
        $this->createVideos(9);

        $this->get('/videos')
            ->assertOk()
            ->assertSee('Weekly Recap 01')
            ->assertDontSee('aria-label="Pagination Navigation"', false);

        $this->get('/videos?page=2')->assertNotFound();
    }

    public function test_published_on_date_is_shown_and_drives_the_order_with_fallback_to_added_date(): void
    {
        $this->travelTo('2026-10-15 12:00:00');
        $this->createVideos(3); // added Oct 13 (01), Oct 14 (02), Oct 15 (03)

        Video::where('slug', 'weekly-recap-01')->first()->update(['published_on' => '2026-11-20']);
        Video::where('slug', 'weekly-recap-03')->first()->update(['published_on' => '2026-01-05']);

        $expected = [
            '<time datetime="2026-11-20">Nov 20, 2026</time>', 'Weekly Recap 01',
            '<time datetime="2026-10-14">Oct 14, 2026</time>', 'Weekly Recap 02',
            '<time datetime="2026-01-05">Jan 5, 2026</time>', 'Weekly Recap 03',
        ];

        $this->get('/videos')->assertOk()->assertSeeInOrder($expected, false);
        $this->get('/')->assertOk()->assertSeeInOrder($expected, false);
    }

    public function test_admin_can_set_and_clear_the_published_on_date(): void
    {
        $user = \App\Models\User::factory()->create();
        $payload = ['title' => 'Dated Video', 'slug' => 'dated-video', 'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'description' => 'Dated.', 'is_published' => '1'];

        $this->actingAs($user)->post(route('admin.videos.store'), $payload + ['published_on' => '2026-09-01'])->assertSessionHasNoErrors();
        $video = Video::where('slug', 'dated-video')->firstOrFail();
        $this->assertSame('2026-09-01', $video->published_on->toDateString());

        $this->actingAs($user)->get(route('admin.videos.edit', $video))
            ->assertOk()
            ->assertSee('name="published_on" value="2026-09-01"', false);

        $this->actingAs($user)->put(route('admin.videos.update', $video), $payload + ['published_on' => 'not-a-date'])->assertSessionHasErrors('published_on');

        $this->actingAs($user)->put(route('admin.videos.update', $video), $payload + ['published_on' => ''])->assertSessionHasNoErrors();
        $this->assertNull($video->fresh()->published_on);
        $this->assertSame($video->created_at->toDateString(), $video->fresh()->display_date->toDateString());
    }

    public function test_empty_videos_page_still_renders(): void
    {
        $this->get('/videos')->assertOk()->assertSee('No videos yet.');
    }

    public function test_videos_page_describes_both_kinds_of_video_and_shows_each_video_date(): void
    {
        $this->travelTo('2026-10-15 12:00:00');
        $this->createVideos(2);

        $this->get('/videos')
            ->assertOk()
            ->assertSee('Weekly news recaps and short explainers.')
            ->assertSee("Weekly AI and software news recaps (The Batch, This Week in Laravel, and the Garcia Systems Weekly Update), plus short explainers on what I'm studying: machine learning, distributed systems, and digital banking.")
            ->assertDontSee('recaps are coming')
            ->assertSeeInOrder(['<time datetime="2026-10-15">Oct 15, 2026</time>', 'Weekly Recap 02', '<time datetime="2026-10-14">Oct 14, 2026</time>', 'Weekly Recap 01'], false);

        $this->get('/')
            ->assertOk()
            ->assertSee('<time datetime="2026-10-15">Oct 15, 2026</time>', false);
    }
}
