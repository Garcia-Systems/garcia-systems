<?php

namespace Tests\Feature;

use App\Models\Assessment;
use App\Models\AssessmentQuestion;
use App\Models\AssessmentResponse;
use App\Models\ContactSubmission;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLeadDeleteTest extends TestCase
{
    use RefreshDatabase;

    private function lead(string $email): Lead
    {
        $lead = Lead::create(['name' => 'Lead '.$email, 'email' => $email, 'source' => 'contact_form', 'status' => 'new']);
        ContactSubmission::create(['lead_id' => $lead->id, 'name' => $lead->name, 'email' => $email, 'subject' => 'Hello', 'message' => 'Message from '.$email]);
        ContactSubmission::create(['lead_id' => $lead->id, 'name' => $lead->name, 'email' => $email, 'message' => 'Second message from '.$email]);

        return $lead;
    }

    public function test_lead_page_shows_a_delete_button(): void
    {
        $lead = $this->lead('avery@example.com');

        $this->actingAs(User::factory()->create())->get(route('admin.leads.show', $lead))
            ->assertOk()
            ->assertSee('action="'.route('admin.leads.destroy', $lead).'"', false)
            ->assertSee('name="_method" value="delete"', false)
            ->assertSee('Delete lead and messages')
            ->assertSee('This cannot be undone.');
    }

    public function test_admin_can_delete_a_lead_with_its_messages_and_assessments(): void
    {
        $lead = $this->lead('avery@example.com');
        $other = $this->lead('other@example.com');

        $question = AssessmentQuestion::create(['question' => 'Q?', 'sort_order' => 1]);
        $assessment = Assessment::create(['lead_id' => $lead->id, 'email' => 'avery@example.com', 'score' => 3, 'result_tier' => 'Emerging', 'summary' => 'S']);
        AssessmentResponse::create(['assessment_id' => $assessment->id, 'assessment_question_id' => $question->id, 'score' => 3]);
        $otherAssessment = Assessment::create(['lead_id' => $other->id, 'email' => 'other@example.com', 'score' => 4, 'result_tier' => 'Emerging', 'summary' => 'S']);

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.leads.destroy', $lead))
            ->assertRedirect(route('admin.leads.index'))
            ->assertSessionHas('status', 'Lead deleted, with its messages and assessments.');

        $this->assertDatabaseMissing('leads', ['id' => $lead->id]);
        $this->assertDatabaseMissing('contact_submissions', ['email' => 'avery@example.com']);
        $this->assertDatabaseMissing('assessments', ['id' => $assessment->id]);
        $this->assertDatabaseCount('assessment_responses', 0);

        // Nothing else is touched.
        $this->assertDatabaseHas('leads', ['id' => $other->id]);
        $this->assertSame(2, ContactSubmission::where('lead_id', $other->id)->count());
        $this->assertDatabaseHas('assessments', ['id' => $otherAssessment->id]);
        $this->assertDatabaseHas('assessment_questions', ['id' => $question->id]);

        $this->get(route('admin.leads.show', $lead))->assertNotFound();
        $this->get(route('admin.leads.index'))->assertOk()->assertDontSee('avery@example.com')->assertSee('other@example.com');
    }

    public function test_guests_cannot_delete_a_lead(): void
    {
        $lead = $this->lead('avery@example.com');

        $this->delete(route('admin.leads.destroy', $lead))->assertRedirect('/login');

        $this->assertDatabaseHas('leads', ['id' => $lead->id]);
        $this->assertDatabaseCount('contact_submissions', 2);
    }
}
