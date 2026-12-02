<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrivacyPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_privacy_page_renders_the_policy(): void
    {
        $this->get('/privacy')
            ->assertOk()
            ->assertSee('<title>Privacy policy | Garcia Systems</title>', false)
            ->assertSee('<link rel="canonical" href="'.route('privacy').'">', false)
            ->assertSee('Privacy policy</h1>', false)
            ->assertSeeText('Effective December 2, 2026')
            ->assertSeeText('garciasystems.org is run by Garcia Systems LLC, Williamsburg, Virginia, USA.')
            ->assertSeeInOrder([
                '<h2>What the site collects</h2>',
                '<h2>How it is used</h2>',
                '<h2>Cookies</h2>',
                '<h2>Services that process data for the site</h2>',
                '<h2>How long it is kept</h2>',
                '<h2>Your choices</h2>',
                '<h2>Children</h2>',
                '<h2>Changes</h2>',
            ], false)
            ->assertSeeText('your name, your email address, the subject if you give one, your message')
            ->assertSeeText('Cloudflare')
            ->assertSeeText('YouTube (Google)')
            ->assertSeeText('Substack')
            ->assertSeeText('Laravel Cloud hosts the site and its database in its US East (Virginia) region, so the data is stored in the United States.')
            ->assertSeeText('Google Workspace (Gmail) sends the two emails described above.')
            ->assertDontSeeText('Resend')
            ->assertDontSeeText('An email delivery service')
            ->assertSeeText('There are no visitor accounts')
            ->assertSeeText('does not use advertising trackers, and I do not sell or rent your information')
            ->assertSeeText('The site uses Cloudflare Web Analytics to count visits. It sets no cookies and collects no personal data.')
            ->assertSeeText('To have a message deleted');
    }

    public function test_deletion_requests_point_to_the_contact_form(): void
    {
        $main = str($this->get('/privacy')->getContent())->between('<main', '</main>')->toString();
        $choices = str($main)->after('<h2>Your choices</h2>')->before('<h2>')->toString();

        $this->assertStringContainsString('href="'.route('contact').'"', $choices);
        $this->assertStringNotContainsString('mailto:', $main);
    }

    public function test_policy_only_mentions_the_assessment_when_it_is_enabled(): void
    {
        $this->get('/privacy')->assertDontSeeText('Assessment answers');

        config(['garcia.features.ai_assessment' => true]);

        $this->get('/privacy')->assertSeeText('Assessment answers');
    }

    public function test_contact_form_sentence_links_to_the_privacy_policy(): void
    {
        $form = str($this->get('/contact')->assertOk()->getContent())->after('<form class="mt-8 grid gap-4"')->before('</form>')->toString();

        $this->assertMatchesRegularExpression('/Your message is stored so it can be answered\. See the <a [^>]*href="'.preg_quote(route('privacy'), '/').'"[^>]*>privacy policy<\/a>\./', $form);
    }

    public function test_footer_links_to_the_privacy_policy_on_every_public_page(): void
    {
        foreach (['/', '/about', '/articles', '/videos', '/laravel-updates', '/the-batch', '/weekly-updates', '/contact', '/privacy'] as $path) {
            $footer = str($this->get($path)->assertOk()->getContent())->after('aria-label="Footer navigation"')->before('</nav>')->toString();

            $this->assertStringContainsString('href="'.route('privacy').'">Privacy policy</a>', $footer, $path);
        }
    }

    public function test_privacy_page_is_in_the_sitemap_but_not_the_main_navigation(): void
    {
        $this->get('/sitemap.xml')->assertSee('<loc>'.route('privacy').'</loc>', false);

        $nav = str($this->get('/')->getContent())->after('<div class="hidden items-center gap-1 lg:flex">')->before('</div>')->toString();
        $this->assertStringNotContainsString('Privacy', $nav);
    }
}
