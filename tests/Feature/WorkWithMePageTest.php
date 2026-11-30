<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkWithMePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_work_with_me_page_renders_the_offer_services_and_availability(): void
    {
        $this->get('/work-with-me')
            ->assertOk()
            ->assertSee('<title>Work with me | Garcia Systems</title>', false)
            ->assertSee('<link rel="canonical" href="'.route('work-with-me').'">', false)
            ->assertSeeText('For more than 10 years I built software for national and international headquarters, including federal health-research systems, public-health planning and eCommerce.')
            ->assertSeeText('Now I bring that same experience to Williamsburg-area businesses: custom software and automation built to the standards of large organizations, at a scale and price that fit a small one.')
            ->assertSeeText('Currently earning certifications in PyTorch and MCP (AI agents). Se habla español.')
            ->assertSeeInOrder([
                'Services and rates',
                'Free 30-minute consultation',
                'Custom development and fixes',
                '$75/hour',
                'Small business website',
                'from $1,500',
                'Workflow automation (forms, spreadsheets, emails)',
                'from $500',
                'Monthly care plan (updates, backups, small changes)',
                '$100/month',
                'Availability',
                'Weekday evenings and Saturdays, by appointment. Williamsburg area and remote.',
                'Book a free consultation',
            ]);
    }

    public function test_consultation_button_links_to_the_contact_form(): void
    {
        $html = $this->get(route('work-with-me'))->assertOk()->getContent();

        $this->assertMatchesRegularExpression(
            '/<a href="'.preg_quote(route('contact'), '/').'"[^>]*class="[^"]*gs-button-primary[^"]*"[^>]*>\s*Book a free consultation/',
            $html
        );
        $this->assertStringNotContainsString('mailto:', $html);
    }

    public function test_work_with_me_is_linked_from_the_navigation_and_the_homepage(): void
    {
        $link = 'href="'.route('work-with-me').'"';

        // Desktop nav, mobile nav, footer nav, plus the homepage's own link.
        $this->assertSame(4, substr_count($this->get('/')->assertOk()->assertSee('Need software for your business?')->getContent(), $link));
        $this->assertSame(3, substr_count($this->get('/about')->assertOk()->getContent(), $link));

        $this->get('/work-with-me')
            ->assertOk()
            ->assertSee('aria-current="page"', false);
    }

    public function test_footer_shows_the_business_line_and_profile_links_on_every_public_page(): void
    {
        foreach (['/', '/about', '/work-with-me', '/articles', '/videos', '/contact'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSeeText('Garcia Systems LLC · Williamsburg, VA · Se habla español')
                ->assertSee('lang="es">Se habla español</span>', false)
                ->assertSee('https://www.linkedin.com/in/netdavid', false)
                ->assertSee('https://github.com/Garcia-Systems', false)
                ->assertSee('© '.date('Y').' Garcia Systems');
        }
    }

    public function test_about_page_links_to_linkedin_and_github_in_its_body(): void
    {
        $main = str($this->get('/about')->assertOk()->getContent())->between('<main', '</main>')->toString();

        $this->assertStringContainsString('href="https://www.linkedin.com/in/netdavid/"', $main);
        $this->assertStringContainsString('href="https://github.com/Garcia-Systems"', $main);
    }
}
