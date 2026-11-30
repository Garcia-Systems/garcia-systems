<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The side business is paused: garcia.services_enabled is off.
 * WorkWithMePageTest covers the same surfaces with the flag on.
 */
class ServicesPausedTest extends TestCase
{
    use RefreshDatabase;

    private const PUBLIC_PAGES = ['/', '/about', '/articles', '/videos', '/contact'];

    public function test_services_are_paused_by_default(): void
    {
        $this->assertFalse(config('garcia.services_enabled'));
    }

    public function test_work_with_me_page_returns_404(): void
    {
        $this->get('/work-with-me')->assertNotFound();
    }

    public function test_no_public_page_links_to_or_mentions_work_with_me(): void
    {
        foreach (self::PUBLIC_PAGES as $path) {
            $this->get($path)
                ->assertOk()
                ->assertDontSee('work-with-me', false)
                ->assertDontSee('Work with me');
        }

        $this->get('/')->assertDontSee('Need software for your business?');
    }

    public function test_sitemap_omits_the_work_with_me_page(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('<loc>'.route('contact').'</loc>', false)
            ->assertDontSee('work-with-me', false);
    }

    public function test_footer_keeps_the_business_line_without_the_phone_or_spanish_line(): void
    {
        foreach (self::PUBLIC_PAGES as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSeeText('Garcia Systems LLC · Williamsburg, VA')
                ->assertDontSeeText('Williamsburg, VA ·')
                ->assertDontSee('Se habla español')
                ->assertDontSee('508-0442')
                ->assertDontSee('tel:', false)
                ->assertDontSee('sms:', false);
        }
    }

    public function test_contact_page_drops_the_business_owner_line_and_phone_buttons(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertDontSee('Business owner?')
            ->assertDontSee('free 30-minute consultation')
            ->assertDontSee('Prefer the phone?')
            ->assertSeeText("If you're on a similar path into AI", false)
            ->assertSee('<form', false);
    }

    public function test_contact_form_ignores_a_requested_service(): void
    {
        $this->get('/contact?service=musician-website')
            ->assertOk()
            ->assertDontSee('data-requested-service', false)
            ->assertDontSee('like to request:');
    }

    public function test_about_page_uses_the_job_search_wording(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSeeText("Garcia Systems is where I document my move into AI engineering. I'm David Garcia, a software engineer in Williamsburg, Virginia.", false)
            ->assertDontSeeText('where I share my interest in software engineering')
            ->assertDontSeeText('a small number of projects for local businesses');
    }
}
