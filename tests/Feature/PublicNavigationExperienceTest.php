<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicNavigationExperienceTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_navigation_renders_expected_links_and_active_state(): void
    {
        config(['garcia.features.ai_assessment' => true]);

        config(['garcia.features.opportunity_atlas' => true]);

        $this->get('/about')
            ->assertOk()
            ->assertSee('aria-label="Primary navigation"', false)
            ->assertSee('Home')
            ->assertSee('About')
            ->assertDontSee('Services')
            ->assertSee('Atlas')
            ->assertSee('Assessment')
            ->assertSee('Articles')
            ->assertSee('Videos')
            ->assertSee('Contact')
            ->assertSee('href="'.route('about').'"', false)
            ->assertDontSee('/services', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('text-cyan-200 after:absolute', false)
            ->assertDontSee('href="'.route('admin.index').'"', false);
    }

    public function test_authenticated_navigation_includes_admin_link(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertOk()
            ->assertSee('href="'.route('admin.index').'"', false)
            ->assertSee('Admin')
            ->assertSee('aria-current="page"', false);
    }

    public function test_mobile_menu_markup_is_available_without_javascript_frameworks(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<details class="group relative lg:hidden">', false)
            ->assertSee('<summary', false)
            ->assertSee('aria-label="Open primary navigation menu"', false)
            ->assertSee('aria-label="Mobile primary navigation"', false)
            ->assertSee('Menu');
    }

    public function test_expanded_footer_renders_expected_links_and_content(): void
    {
        config(['garcia.features.ai_assessment' => true]);

        config(['garcia.features.opportunity_atlas' => true]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Garcia Systems')
            ->assertSee("Garcia Systems: a software engineer's move into AI, documented.", false)
            ->assertSee('Footer navigation')
            ->assertDontSee('Footer services navigation')
            ->assertDontSee('Consulting services')
            ->assertDontSee('/services', false)
            ->assertSee('Opportunity Atlas')
            ->assertSee('AI Readiness Assessment')
            ->assertSee('Articles')
            ->assertSee('Contact')
            ->assertDontSee('Newsletter')
            ->assertDontSee('Field notes on Solutions Engineering')
            ->assertSee('https://www.linkedin.com/in/netdavid/', false)
            ->assertDontSee('linkedin.com/company', false)
            ->assertSee('LinkedIn')
            ->assertSee('https://www.youtube.com/@GarciaSystems', false)
            ->assertSee('YouTube')
            ->assertSee('https://substack.com/@garciasystems', false)
            ->assertSee('Substack')
            ->assertSee('https://github.com/Garcia-Systems', false)
            ->assertSee('GitHub')
            ->assertSee('target="_blank"', false)
            ->assertSee('rel="noopener noreferrer"', false)
            ->assertDontSee('href="#"', false)
            ->assertSee('© '.date('Y').' Garcia Systems');
    }

    public function test_homepage_still_renders_successfully(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('From software engineering to AI engineering')
            ->assertSee('Read the articles')
            ->assertSee('Watch the videos')
            ->assertDontSee('Explore services');
    }

    public function test_services_url_permanently_redirects_to_the_homepage(): void
    {
        $this->get('/services')
            ->assertStatus(301)
            ->assertRedirect('/');
    }
}
