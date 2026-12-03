<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ArticlePublishedDateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-12-02 15:30:00');
        Http::fake(['*' => Http::response('', 404)]);
    }

    private function payload(array $overrides = []): array
    {
        return $overrides + ['title' => 'Dated Article', 'slug' => 'dated-article', 'excerpt' => 'Excerpt', 'body' => 'Body text for the article.'];
    }

    public function test_admin_form_has_a_published_date_field_showing_the_current_date(): void
    {
        $article = Article::create($this->payload(['is_published' => true, 'published_at' => '2026-07-20 17:08:10']));
        $user = User::factory()->create();

        $this->get(route('admin.articles.edit', $article))->assertRedirect('/login');

        $this->actingAs($user)->get(route('admin.articles.edit', $article))
            ->assertOk()
            ->assertSee('Published date')
            ->assertSee('type="date" name="published_on" value="2026-07-20"', false);

        $this->actingAs($user)->get(route('admin.articles.create'))
            ->assertOk()
            ->assertSee('type="date" name="published_on" value=""', false);
    }

    public function test_publishing_without_a_date_defaults_to_now(): void
    {
        $this->actingAs(User::factory()->create())->post('/admin/articles', $this->payload(['is_published' => '1']))->assertRedirect();

        $this->assertSame('2026-12-02 15:30:00', Article::sole()->published_at->toDateTimeString());
    }

    public function test_a_draft_has_no_date_until_it_is_published_or_given_one(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/admin/articles', $this->payload())->assertRedirect();
        $article = Article::sole();
        $this->assertNull($article->published_at);

        $this->actingAs($user)->put(route('admin.articles.update', $article), $this->payload(['published_on' => '2026-07-03']))->assertRedirect();
        $this->assertSame('2026-07-03 00:00:00', $article->fresh()->published_at->toDateTimeString());
        $this->assertFalse($article->fresh()->is_published);
        $this->get('/articles')->assertDontSee('Dated Article');
    }

    public function test_admin_can_set_and_change_the_published_date(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/admin/articles', $this->payload(['is_published' => '1', 'published_on' => '2026-07-03']))->assertRedirect();
        $article = Article::sole();
        $this->assertSame('2026-07-03 00:00:00', $article->published_at->toDateTimeString());

        $this->actingAs($user)->put(route('admin.articles.update', $article), $this->payload(['is_published' => '1', 'published_on' => '2026-08-25']))->assertRedirect();
        $this->assertSame('2026-08-25 00:00:00', $article->fresh()->published_at->toDateTimeString());

        $this->get('/articles')->assertOk()->assertSee('datetime="2026-08-25"', false)->assertSee('Aug 25, 2026');
    }

    public function test_saving_with_an_unchanged_date_keeps_the_time_of_day(): void
    {
        $article = Article::create($this->payload(['is_published' => true, 'published_at' => '2026-07-20 17:08:10']));

        $this->actingAs(User::factory()->create())
            ->put(route('admin.articles.update', $article), $this->payload(['title' => 'Retitled', 'is_published' => '1', 'published_on' => '2026-07-20']))
            ->assertRedirect();

        $this->assertSame('2026-07-20 17:08:10', $article->fresh()->published_at->toDateTimeString());
    }

    public function test_entering_todays_date_uses_the_current_time(): void
    {
        $user = User::factory()->create();

        // A new article dated today in the form.
        $this->actingAs($user)->post('/admin/articles', $this->payload(['is_published' => '1', 'published_on' => '2026-12-02']))->assertRedirect();
        $article = Article::sole();
        $this->assertSame('2026-12-02 15:30:00', $article->published_at->toDateTimeString());

        // Saving again later the same day leaves the time alone.
        Carbon::setTestNow('2026-12-02 18:00:00');
        $this->actingAs($user)->put(route('admin.articles.update', $article), $this->payload(['is_published' => '1', 'published_on' => '2026-12-02']))->assertRedirect();
        $this->assertSame('2026-12-02 15:30:00', $article->fresh()->published_at->toDateTimeString());

        // An existing article moved from another date to today.
        $moved = Article::create($this->payload(['title' => 'Moved', 'slug' => 'moved', 'is_published' => true, 'published_at' => '2026-07-20 17:08:10']));
        $this->actingAs($user)->put(route('admin.articles.update', $moved), $this->payload(['title' => 'Moved', 'slug' => 'moved', 'is_published' => '1', 'published_on' => '2026-12-02']))->assertRedirect();
        $this->assertSame('2026-12-02 18:00:00', $moved->fresh()->published_at->toDateTimeString());
    }

    public function test_several_articles_published_on_the_same_day_list_the_newest_first(): void
    {
        $user = User::factory()->create();

        // Published through the admin form over one day, with and without an entered date.
        foreach (['09:00:00' => ['First', null], '11:00:00' => ['Second', '2026-12-02'], '13:00:00' => ['Third', null], '15:00:00' => ['Fourth', '2026-12-02']] as $time => [$name, $date]) {
            Carbon::setTestNow("2026-12-02 {$time}");
            $this->actingAs($user)->post('/admin/articles', $this->payload(['title' => "{$name} Today", 'slug' => strtolower($name), 'is_published' => '1', 'published_on' => $date]))->assertRedirect();
        }

        Carbon::setTestNow('2026-12-02 16:00:00');
        $order = ['Fourth Today', 'Third Today', 'Second Today', 'First Today'];

        $this->get('/articles')->assertOk()->assertSeeInOrder($order);
        $this->get('/')->assertOk()->assertSeeInOrder(array_slice($order, 0, 3));
        $this->assertSame($order, Article::published()->newestFirst()->pluck('title')->all());
    }

    public function test_articles_with_the_same_published_time_list_the_most_recently_created_first(): void
    {
        // Created out of title order, so the result cannot come from sorting by name.
        foreach (['Tie Bravo', 'Tie Delta', 'Tie Alpha', 'Tie Charlie'] as $title) {
            Article::create(['title' => $title, 'slug' => str($title)->slug()->toString(), 'excerpt' => 'E', 'body' => 'B', 'is_published' => true, 'published_at' => '2026-12-02 00:00:00']);
        }
        $order = ['Tie Charlie', 'Tie Alpha', 'Tie Delta', 'Tie Bravo'];

        $this->get('/articles')->assertOk()->assertSeeInOrder($order);
        $this->get('/')->assertOk()->assertSeeInOrder(array_slice($order, 0, 3));
        $this->get('/articles/tie-bravo')->assertOk()->assertSeeInOrder(['Tie Charlie', 'Tie Alpha', 'Tie Delta']);

        $sitemap = $this->get('/sitemap.xml')->assertOk()->getContent();
        $positions = array_map(fn ($title) => strpos($sitemap, '/articles/'.str($title)->slug()), $order);
        $this->assertNotContains(false, $positions);
        $sorted = $positions;
        sort($sorted);
        $this->assertSame($sorted, $positions);
    }

    public function test_an_invalid_published_date_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/admin/articles', $this->payload(['is_published' => '1', 'published_on' => 'last tuesday']))
            ->assertSessionHasErrors('published_on');

        $this->assertDatabaseCount('articles', 0);
    }

    public function test_unpublishing_and_republishing_keeps_the_original_date(): void
    {
        $article = Article::create($this->payload(['is_published' => true, 'published_at' => '2026-07-20 17:08:10']));
        $user = User::factory()->create();

        // The publish toggle in the article list.
        $this->actingAs($user)->patch(route('admin.articles.publish', $article))->assertRedirect();
        $this->assertFalse($article->fresh()->is_published);
        $this->get('/articles')->assertDontSee('Dated Article');
        $this->actingAs($user)->patch(route('admin.articles.publish', $article))->assertRedirect();
        $this->assertTrue($article->fresh()->is_published);
        $this->assertSame('2026-07-20 17:08:10', $article->fresh()->published_at->toDateTimeString());

        // The Published checkbox on the edit form, with the date field left as it was shown.
        $this->actingAs($user)->put(route('admin.articles.update', $article), $this->payload(['published_on' => '2026-07-20']))->assertRedirect();
        $this->assertFalse($article->fresh()->is_published);
        $this->actingAs($user)->put(route('admin.articles.update', $article), $this->payload(['is_published' => '1', 'published_on' => '2026-07-20']))->assertRedirect();
        $this->assertSame('2026-07-20 17:08:10', $article->fresh()->published_at->toDateTimeString());
    }

    public function test_publishing_a_never_published_article_from_the_list_uses_now(): void
    {
        $article = Article::create($this->payload(['is_published' => false]));

        $this->actingAs(User::factory()->create())->patch(route('admin.articles.publish', $article))->assertRedirect();

        $this->assertSame('2026-12-02 15:30:00', $article->fresh()->published_at->toDateTimeString());
    }

    public function test_an_older_article_published_today_with_its_original_date_sorts_below_the_newest(): void
    {
        Article::create(['title' => 'Newest Article', 'slug' => 'newest', 'excerpt' => 'E', 'body' => 'B', 'is_published' => true, 'published_at' => '2026-12-01 20:46:32']);
        $older = Article::create(['title' => 'Older Article', 'slug' => 'older', 'excerpt' => 'E', 'body' => 'B', 'is_published' => false, 'published_at' => '2026-07-20 17:08:10']);

        $this->actingAs(User::factory()->create())->patch(route('admin.articles.publish', $older))->assertRedirect();

        $this->get('/articles')->assertOk()->assertSeeInOrder(['Newest Article', 'Older Article']);
    }

    public function test_migration_restores_the_five_original_dates_and_leaves_other_articles_alone(): void
    {
        $articles = [
            'Friction and the Forecast' => ['https://substack.com/@garciasystems/note/c-287460559?utm_source=notes-share-action&r=x', '2026-07-03 15:21:31'],
            'Software Engineering Is About Solving Real World Problems' => ['https://substack.com/@garciasystems/note/c-290859888?utm_source=notes-share-action&r=x', '2026-07-08 22:53:55'],
            'Your Software Should Have an Organizational Chart' => ['https://substack.com/@garciasystems/note/c-294685528?r=x&utm_medium=ios', '2026-07-14 23:41:49'],
            'The Great Messenger' => ['https://open.substack.com/pub/garciasystems/p/the-great-messenger?r=x&utm_medium=ios', '2026-07-20 17:08:10'],
            'Where Custom Software Deserves to Exist' => ['https://substack.com/@garciasystems/note/c-322451799?r=x&utm_medium=ios', '2026-08-25 17:37:41'],
            "Why I'm Writing Software Like Sheet Music" => ['https://garciasystems.substack.com/p/why-im-writing-software-like-sheet', '2026-12-01 20:46:32'],
            'Who Gets Access to AI Computing Power?' => ['https://substack.com/@garciasystems/note/c-383189360?r=x', '2026-11-09 21:20:43'],
        ];

        foreach ($articles as $title => [$url, $original]) {
            $accidental = in_array($title, array_slice(array_keys($articles), 0, 5), true);
            Article::create(['title' => $title, 'slug' => str($title)->slug()->toString(), 'excerpt' => 'E', 'external_url' => $url, 'is_published' => true, 'published_at' => $accidental ? '2026-12-02 03:10:00' : $original]);
        }

        // Before the fix the five sort above the newest article.
        $before = $this->get('/articles')->assertOk()->getContent();
        $this->assertLessThan(strpos($before, 'Sheet Music'), strpos($before, 'Where Custom Software Deserves to Exist'));

        (require database_path('migrations/2026_12_04_000001_restore_original_article_published_dates.php'))->up();

        foreach ($articles as $title => [$url, $original]) {
            $this->assertSame($original, DB::table('articles')->where('title', $title)->value('published_at'), $title);
        }

        $this->get('/articles')->assertOk()->assertSeeInOrder([
            'Sheet Music',
            'Who Gets Access to AI Computing Power?',
            'Where Custom Software Deserves to Exist',
            'The Great Messenger',
            'Your Software Should Have an Organizational Chart',
            'Software Engineering Is About Solving Real World Problems',
            'Friction and the Forecast',
        ]);
    }

    public function test_publishing_a_video_from_the_admin_does_not_change_its_date(): void
    {
        $dated = Video::create(['title' => 'Dated Video', 'slug' => 'dated-video', 'url' => 'https://youtu.be/dQw4w9WgXcQ', 'description' => 'D', 'is_published' => false, 'published_on' => '2026-07-21']);
        $undated = Video::create(['title' => 'Undated Video', 'slug' => 'undated-video', 'url' => 'https://youtu.be/dQw4w9WgXcQ', 'description' => 'D', 'is_published' => false]);
        $undated->forceFill(['created_at' => '2026-07-12 10:00:00'])->save();
        $user = User::factory()->create();

        foreach ([$dated, $undated] as $video) {
            $this->actingAs($user)->patch(route('admin.videos.publish', $video))->assertRedirect();
            $this->assertTrue($video->fresh()->is_published);
        }

        $this->assertSame('2026-07-21', $dated->fresh()->display_date->toDateString());
        $this->assertSame('2026-07-12', $undated->fresh()->display_date->toDateString());
        $this->assertNull($undated->fresh()->published_on);
    }
}
