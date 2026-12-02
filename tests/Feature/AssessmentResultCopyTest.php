<?php

namespace Tests\Feature;

use App\Models\Assessment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssessmentResultCopyTest extends TestCase
{
    use RefreshDatabase;

    public function test_result_page_invites_contact_without_a_services_pitch(): void
    {
        config(['garcia.features.ai_assessment' => true]);

        // A result saved before the copy change still carries the old pitch.
        $assessment = Assessment::create([
            'score' => 15,
            'result_tier' => 'Ready',
            'service_cta' => 'Bring in Garcia Systems product discovery to shape and validate the pilot.',
        ]);

        $this->get(route('assessment.result', $assessment))
            ->assertOk()
            ->assertSee('Questions about your result?')
            ->assertSee('href="'.route('contact').'">Contact →</a>', false)
            ->assertDontSee('Suggested Garcia Systems support')
            ->assertDontSee('Garcia Systems product discovery')
            ->assertDontSee('Contact Garcia Systems');
    }
}
