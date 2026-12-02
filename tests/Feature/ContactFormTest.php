<?php

namespace Tests\Feature;

use App\Models\ContactSubmission;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.turnstile.site_key' => 'test-site-key', 'services.turnstile.secret_key' => 'test-secret-key']);
        Http::fake(['challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true])]);
        Notification::fake();
    }

    private function payload(array $overrides = []): array
    {
        return $overrides + [
            'name' => 'Avery Garcia',
            'email' => 'avery@example.com',
            'message' => 'I have a question about one of your videos.',
            'cf-turnstile-response' => 'test-token',
        ];
    }

    public function test_main_navigation_ends_with_contact_after_about(): void
    {
        $expected = ['Laravel Updates', 'The Batch', 'Weekly Updates', 'Articles', 'About', 'Contact'];

        foreach (['/', '/about', '/contact'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();

            foreach (['<div class="hidden items-center gap-1 lg:flex">', 'aria-label="Mobile primary navigation"'] as $marker) {
                $nav = str($html)->after($marker)->before('</div>')->toString();
                preg_match_all('/<a\s+href="([^"]+)"\s+class="([^"]+)"[^>]*>\s*(.*?)\s*<\/a>/s', $nav, $links);

                $this->assertSame($expected, $links[3], "Navigation on {$path}");
                $this->assertSame(route('contact'), end($links[1]));

                // Contact is styled like the other items, not as a button.
                $this->assertStringNotContainsString('gs-button', implode(' ', $links[2]));
                if ($path === '/about') {
                    $this->assertSame($links[2][3], $links[2][5]);
                }
            }
        }

        $footer = str($this->get('/')->getContent())->after('aria-label="Footer navigation"')->before('</nav>')->toString();
        $this->assertStringContainsString('href="'.route('contact').'"', $footer);
    }

    public function test_contact_page_shows_the_fields_in_order_without_company(): void
    {
        $response = $this->get('/contact')->assertOk();
        $form = str($response->getContent())->after('<form class="mt-8 grid gap-4"')->before('</form>')->toString();

        $response
            ->assertSee('<h1 class="text-4xl font-bold">Contact</h1>', false)
            ->assertSee('Messages come straight to me.')
            ->assertSeeInOrder(['name="website"', 'name="name"', 'name="email"', 'name="subject"', 'name="message"', 'Send message', 'Your message is stored so it can be answered. See the <a class="gs-link gs-focus rounded-sm" href="'.route('privacy').'">privacy policy</a>.'], false)
            ->assertSee('Subject (optional)');

        $this->assertStringNotContainsString('name="company"', $form);
        $this->assertStringNotContainsString('Company', $form);
        $this->assertMatchesRegularExpression('/name="name"[^>]*required/', $form);
        $this->assertMatchesRegularExpression('/name="email"[^>]*required/', $form);
        $this->assertMatchesRegularExpression('/name="message"[^>]*required/', $form);
        $this->assertDoesNotMatchRegularExpression('/name="subject"[^>]*required/', $form);
    }

    public function test_form_submits_with_a_subject(): void
    {
        $this->from('/contact')->post('/contact', $this->payload(['subject' => 'Question about The Batch']))
            ->assertRedirect('/contact')
            ->assertSessionHas('status', 'Thanks — your message has been saved.');

        $this->assertDatabaseHas('contact_submissions', ['email' => 'avery@example.com', 'subject' => 'Question about The Batch', 'company' => null]);
        $this->assertDatabaseHas('leads', ['email' => 'avery@example.com', 'source' => 'contact_form']);
    }

    public function test_form_submits_without_a_subject(): void
    {
        foreach ([[], ['subject' => '']] as $index => $extra) {
            $this->from('/contact')->post('/contact', $this->payload($extra + ['email' => "avery{$index}@example.com"]))
                ->assertRedirect('/contact')
                ->assertSessionHasNoErrors()
                ->assertSessionHas('status', 'Thanks — your message has been saved.');

            $this->assertDatabaseHas('contact_submissions', ['email' => "avery{$index}@example.com", 'subject' => null]);
        }
    }

    public function test_a_posted_company_is_ignored(): void
    {
        $this->post('/contact', $this->payload(['company' => 'Sneaky Co']))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('contact_submissions', ['email' => 'avery@example.com', 'company' => null]);
    }

    public function test_required_fields_are_still_validated(): void
    {
        $this->from('/contact')->post('/contact', ['name' => '', 'email' => '', 'subject' => '', 'message' => ''])
            ->assertRedirect('/contact')
            ->assertSessionHasErrors(['name', 'email', 'message'])
            ->assertSessionDoesntHaveErrors(['subject']);

        $this->post('/contact', $this->payload(['email' => 'not-an-email']))->assertSessionHasErrors(['email']);
        $this->post('/contact', $this->payload(['subject' => str_repeat('a', 151)]))->assertSessionHasErrors(['subject']);

        $this->assertDatabaseCount('contact_submissions', 0);
    }

    public function test_hidden_anti_spam_field_and_rate_limit_are_unchanged(): void
    {
        $this->post('/contact', $this->payload(['website' => 'https://spam.example']))
            ->assertSessionHas('status', 'Thanks — your message has been saved.');
        $this->assertDatabaseCount('contact_submissions', 0);

        $this->assertContains('throttle:5,1', app('router')->getRoutes()->getByName('contact.submit')->gatherMiddleware());
    }

    public function test_existing_company_values_are_kept(): void
    {
        $this->assertTrue(Schema::hasColumn('contact_submissions', 'company'));

        $old = ContactSubmission::create(['name' => 'Old Sender', 'email' => 'old@example.com', 'company' => 'Old Co', 'message' => 'An earlier message.']);

        $this->assertSame('Old Co', $old->fresh()->company);
        $this->assertNull($old->fresh()->subject);
    }

    public function test_admin_lead_view_shows_the_subject_and_guests_cannot_see_it(): void
    {
        $this->post('/contact', $this->payload(['subject' => 'Question about The Batch']));
        $lead = Lead::sole();
        ContactSubmission::create(['lead_id' => $lead->id, 'name' => 'Avery Garcia', 'email' => 'avery@example.com', 'company' => 'Old Co', 'message' => 'An earlier message.']);

        $this->get(route('admin.leads.show', $lead))->assertRedirect('/login');

        $this->actingAs(User::factory()->create())->get(route('admin.leads.show', $lead))
            ->assertOk()
            ->assertSeeInOrder(['Subject:', 'Question about The Batch', 'I have a question about one of your videos.'], false)
            ->assertSee('No subject')
            ->assertSee('Old Co');
    }
}
