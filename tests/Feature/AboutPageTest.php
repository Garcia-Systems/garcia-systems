<?php

namespace Tests\Feature;

use App\Models\AboutPage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    private const INTRO = 'Documenting my move into AI engineering, and selling the software specifications I write along the way.';

    public function test_about_renders_the_seeded_record(): void
    {
        $this->assertSame(1, AboutPage::count());

        $response = $this->get('/about')->assertOk();

        $response
            ->assertSee('<title>About | Garcia Systems</title>', false)
            ->assertSee('<meta name="description" content="Garcia Systems is where David Garcia, a software engineer in Williamsburg, Virginia, documents the move from back-end development into AI engineering.">', false)
            ->assertSee('<h1 class="text-4xl font-bold text-white md:text-6xl">About</h1>', false)
            ->assertSee('<p class="mt-6 text-lg text-slate-300">'.self::INTRO.'</p>', false)
            ->assertDontSeeText('Garcia Systems is where I document my move into AI engineering.')
            ->assertSeeInOrder([
                'That interest has changed a lot with AI.',
                '<h2>What this site is for</h2>',
                '<strong>Documenting the transition:</strong> articles on what I\'m studying and building',
                '<strong>Weekly tech news:</strong>',
                '<strong>A record of the work:</strong>',
                '<h2>Where it\'s heading</h2>',
                'My goal is to sell software specifications: carefully written build documents',
                '<h2>Where I am now</h2>',
                config('garcia.where_i_am_now.0.title'),
                '<h2>What\'s next</h2>',
                '<p class="gs-about-note">Last updated: November 2026</p>',
                '<h2>My background</h2>',
                'eCommerce and fulfillment integrations at SellBackYourBook and World of Books',
                '<h2>Education</h2>',
                '<strong>BA in Public Policy</strong>, minor in Computer Science — William &amp; Mary',
                '<h2>Outside of software</h2>',
                'I\'m working toward selling my own piano arrangements, and the articles there build toward that goal.',
                '<h2>Say hello</h2>',
                'And if you\'re hiring for AI engineering, I\'d be glad to hear from you.',
                'LinkedIn',
            ], false);
    }

    public function test_about_body_keeps_its_links_and_the_where_i_am_now_cards(): void
    {
        $main = str($this->get('/about')->assertOk()->getContent())->between('<main', '</main>')->toString();

        // Links to other sites open in a new tab; the contact link stays in the same tab.
        foreach (['https://www.youtube.com/@GarciaSystems', 'https://dalgarsom.com', 'https://www.linkedin.com/in/netdavid/', 'https://github.com/Garcia-Systems'] as $url) {
            $this->assertMatchesRegularExpression('/<a rel="noopener noreferrer" target="_blank" href="'.preg_quote($url, '/').'">/', $main);
        }
        $this->assertStringContainsString('<a href="/contact">contact page</a>', $main);

        $this->assertStringContainsString('<ul class="grid gap-4 mt-6">', $main);
        $this->assertStringNotContainsString(AboutPage::WHERE_I_AM_NOW_TOKEN, $main);
    }

    public function test_guests_cannot_reach_or_save_the_about_editor(): void
    {
        $this->get('/admin/about')->assertRedirect('/login');

        $this->put('/admin/about', ['title' => 'Hacked', 'intro' => 'Hacked', 'body' => 'Hacked'])->assertRedirect('/login');

        $this->assertDatabaseMissing('about_pages', ['title' => 'Hacked']);
        $this->get('/about')->assertOk()->assertDontSee('Hacked');
    }

    public function test_admin_sees_the_editor_with_the_current_content_and_a_navigation_link(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/about')
            ->assertOk()
            ->assertSee('Edit About page')
            ->assertSee('href="'.route('admin.about.edit').'">About page</a>', false)
            ->assertSee('name="title" value="About"', false)
            ->assertSee(self::INTRO)
            ->assertSee('## What this site is for')
            ->assertSee('name="seo_title"', false)
            ->assertSee('name="seo_description"', false);

        $this->actingAs(User::factory()->create())
            ->get('/admin/articles')
            ->assertOk()
            ->assertSee('href="'.route('admin.about.edit').'">About page</a>', false);
    }

    public function test_admin_can_edit_and_save_the_about_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->put('/admin/about', [
                'title' => 'About David',
                'intro' => 'A new opening line.',
                'body' => "First paragraph.\n\n## New section\n\n- One **bold** item\n- [Elsewhere](https://example.com/page)\n\n[[where-i-am-now]]\n\nAfter the cards.",
                'seo_title' => 'About David Garcia',
                'seo_description' => 'A new search description.',
            ])
            ->assertRedirect(route('admin.about.edit'))
            ->assertSessionHas('status', 'About page updated.');

        $this->assertSame(1, AboutPage::count());

        $this->get('/about')
            ->assertOk()
            ->assertSee('<title>About David Garcia | Garcia Systems</title>', false)
            ->assertSee('<meta name="description" content="A new search description.">', false)
            ->assertSee('<h1 class="text-4xl font-bold text-white md:text-6xl">About David</h1>', false)
            ->assertSee('<p class="mt-6 text-lg text-slate-300">A new opening line.</p>', false)
            ->assertSeeInOrder([
                '<p>First paragraph.</p>',
                '<h2>New section</h2>',
                '<li>One <strong>bold</strong> item</li>',
                '<a rel="noopener noreferrer" target="_blank" href="https://example.com/page">Elsewhere</a>',
                config('garcia.where_i_am_now.0.title'),
                '<p>After the cards.</p>',
            ], false)
            ->assertDontSee('What this site is for')
            ->assertDontSee(self::INTRO);
    }

    public function test_body_saved_with_crlf_line_endings_still_shows_the_where_i_am_now_cards(): void
    {
        // Browsers submit textarea values with CRLF line endings.
        $this->actingAs(User::factory()->create())
            ->put('/admin/about', [
                'title' => 'About',
                'intro' => "Line one.\r\nLine two.",
                'body' => "First paragraph.\r\n\r\n## Where I am now\r\n\r\n  [[where-i-am-now]] \t\r\n\r\n## What's next\r\n\r\nAfter the cards.",
            ])
            ->assertRedirect(route('admin.about.edit'));

        $page = AboutPage::current();
        $this->assertStringNotContainsString("\r", $page->body);
        $this->assertStringNotContainsString("\r", $page->intro);

        $this->get('/about')
            ->assertOk()
            ->assertDontSee(AboutPage::WHERE_I_AM_NOW_TOKEN, false)
            ->assertSeeInOrder([
                '<h2>Where I am now</h2>',
                '<ul class="grid gap-4 mt-6">',
                config('garcia.where_i_am_now.0.title'),
                config('garcia.where_i_am_now.1.title'),
                config('garcia.where_i_am_now.2.title'),
                "<h2>What's next</h2>",
                '<p>After the cards.</p>',
            ], false);
    }

    public function test_content_already_stored_with_crlf_line_endings_renders_the_cards(): void
    {
        // Rows saved before line endings were normalized on save.
        \Illuminate\Support\Facades\DB::table('about_pages')->update([
            'body' => "Intro paragraph.\r\n\r\n## Where I am now\r\n\r\n[[where-i-am-now]]\r\n\r\nAfter the cards.\r\n",
        ]);

        $this->get('/about')
            ->assertOk()
            ->assertDontSee(AboutPage::WHERE_I_AM_NOW_TOKEN, false)
            ->assertSeeInOrder(['<h2>Where I am now</h2>', '<ul class="grid gap-4 mt-6">', config('garcia.where_i_am_now.0.title'), '<p>After the cards.</p>'], false);
    }

    public function test_seo_fields_fall_back_to_the_title_and_intro(): void
    {
        AboutPage::current()->update(['seo_title' => null, 'seo_description' => null]);

        $this->get('/about')
            ->assertOk()
            ->assertSee('<title>About | Garcia Systems</title>', false)
            ->assertSee('<meta name="description" content="'.self::INTRO.'">', false);
    }

    public function test_saving_requires_a_title_intro_and_body(): void
    {
        $this->actingAs(User::factory()->create())
            ->from('/admin/about')
            ->put('/admin/about', ['title' => '', 'intro' => '', 'body' => ''])
            ->assertRedirect('/admin/about')
            ->assertSessionHasErrors(['title', 'intro', 'body']);

        $this->assertDatabaseHas('about_pages', ['title' => 'About', 'intro' => self::INTRO]);
    }
}
