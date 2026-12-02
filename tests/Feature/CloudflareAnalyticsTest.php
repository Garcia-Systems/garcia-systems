<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CloudflareAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private const BEACON = 'static.cloudflareinsights.com/beacon.min.js';

    private function inProduction(?string $token): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        config(['services.cloudflare.analytics_token' => $token]);
    }

    public function test_beacon_is_present_on_public_pages_in_production_with_a_token(): void
    {
        $this->inProduction('test-token');

        $script = '<script type=\'module\' src=\'https://static.cloudflareinsights.com/beacon.min.js\' data-cf-beacon=\'{"token": "test-token"}\'></script>';

        foreach (['/', '/about', '/privacy'] as $path) {
            $html = $this->get($path)->assertOk()->assertSee($script, false)->getContent();

            $this->assertMatchesRegularExpression('/'.preg_quote($script, '/').'\s*<\/body>/', $html, $path);
        }
    }

    public function test_beacon_is_absent_without_a_token(): void
    {
        $this->inProduction(null);

        $this->get('/')->assertOk()->assertDontSee(self::BEACON, false);
    }

    public function test_beacon_is_absent_outside_production(): void
    {
        config(['services.cloudflare.analytics_token' => 'test-token']);

        $this->get('/')->assertOk()->assertDontSee(self::BEACON, false);
    }

    public function test_beacon_is_absent_on_admin_and_login_pages(): void
    {
        $this->inProduction('test-token');

        $this->get('/login')->assertOk()->assertDontSee(self::BEACON, false);

        $this->actingAs(User::factory()->create());

        foreach ([route('admin.articles.index'), route('admin.about.edit')] as $url) {
            $this->get($url)->assertOk()->assertDontSee(self::BEACON, false);
        }
    }
}
