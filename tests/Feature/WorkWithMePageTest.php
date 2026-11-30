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
            ->assertSeeText('Availability')
            ->assertSeeText('Monday–Friday, 10 AM–3 PM, by appointment. Williamsburg area and remote.')
            ->assertDontSeeText('Weekday evenings and Saturdays');
    }

    public function test_service_catalog_lists_every_card_under_its_heading_in_order(): void
    {
        $response = $this->get('/work-with-me')->assertOk();

        $response->assertSeeInOrder([
            'Services and rates',
            'Every website comes in English and Spanish at no extra cost.',
            'Websites',
            'Musician website', '$750', 'Bio, music and video embeds, gig list, contact form, up to 4 pages. For local musicians, bands and music teachers.',
            'Small business website', '$1,500', 'Up to 5 pages, mobile-friendly, contact form, basic SEO.',
            'Booking or quote form', '$75', 'Online requests sent to your email.',
            'Automation',
            'Form-to-spreadsheet automation', '$500', 'Web form to Google Sheet, plus email alerts.',
            'Custom report or dashboard', '$900', 'Your data on one page, updated automatically.',
            'Data cleanup or migration', 'from $400', 'Moving or fixing spreadsheet or database records.',
            'Support',
            'Free consultation', '$0', '30 minutes to scope your project.',
            'Quick fix', '$75', 'Up to 1 hour of fixes or changes.',
            'Domain and email setup', '$75', 'Domain, business email and DNS.',
            'Monthly care plan', '$100/month', 'Updates, backups and small changes.',
            'Prices are starting points for typical projects; your final quote is confirmed at the free consultation. 50% deposit to start, the rest on delivery. I take on a few musician projects each season.',
            'Availability',
            'Book a free consultation',
        ]);

        $html = $response->getContent();
        $this->assertSame(10, substr_count($html, 'Request this <span'));
        $this->assertStringNotContainsString('<form', $html);
    }

    public function test_every_card_has_a_request_link_that_prefills_the_contact_form(): void
    {
        $html = $this->get('/work-with-me')->assertOk()->getContent();
        $services = collect(config('garcia.services'))->collapse();

        $this->assertCount(10, $services);

        foreach ($services as $slug => $service) {
            $this->assertStringContainsString('href="'.route('contact', ['service' => $slug]).'"', $html);

            $this->get('/contact?service='.$slug)
                ->assertOk()
                ->assertSeeText("You're requesting: {$service['name']} ({$service['price']})", false)
                ->assertSee(e("I'd like to request: {$service['name']} ({$service['price']})."), false);
        }
    }

    public function test_contact_form_ignores_a_missing_or_unknown_service(): void
    {
        foreach (['/contact', '/contact?service=not-a-service', '/contact?service[]=musician-website'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertDontSee('data-requested-service', false)
                ->assertDontSee('like to request:');
        }
    }

    public function test_contact_page_opens_with_the_business_owner_line(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSeeInOrder([
                'Business owner?',
                "Tell me a little about your project and I'll set up a free 30-minute consultation.",
                'on a similar path into AI',
            ], false);
    }

    public function test_about_page_links_work_with_me_in_its_intro(): void
    {
        $main = str($this->get('/about')->assertOk()->getContent())->between('<main', '</main>')->toString();

        $this->assertStringContainsString('see <a class="gs-link gs-focus rounded-sm" href="'.route('work-with-me').'">Work with me</a>.', $main);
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

        // Desktop nav, mobile nav, footer nav, plus each page's own link.
        $this->assertSame(4, substr_count($this->get('/')->assertOk()->assertSee('Need software for your business?')->getContent(), $link));
        $this->assertSame(4, substr_count($this->get('/about')->assertOk()->getContent(), $link));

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
