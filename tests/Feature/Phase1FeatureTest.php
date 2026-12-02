<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Capability;
use App\Models\CompanyType;
use App\Models\Assessment;
use App\Models\AssessmentQuestion;
use App\Models\AssessmentResponse;
use App\Models\Category;
use App\Models\ContactSubmission;
use App\Models\FrictionPoint;
use App\Models\Industry;
use App\Models\Department;
use App\Models\SolutionPattern;
use App\Models\Video;
use App\Models\Workflow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class Phase1FeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.turnstile.secret_key' => 'test-secret']);
        Http::fake([
            'challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true]),
        ]);
    }

    public function test_homepage_returns_successfully_and_contains_positioning_text(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('From software engineering to AI engineering')
            ->assertSee('Documenting my', false)
            ->assertSee("AI is changing what engineers do, so I'm learning to build with it, and sharing the journey here: what I study, what I build, and the news I follow each week.", false)
            ->assertSee('News recaps and explainers')
            ->assertSee("Weekly AI and software news recaps, plus short explainers on what I'm studying.")
            ->assertDontSee('Weekly tech news')
            ->assertSee('Study notes')
            ->assertSee('Projects');
    }



    public function test_about_page_returns_successfully(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSee('Documenting my move into AI engineering, and selling the software specifications I write along the way.')
            ->assertSee("I've spent more than ten years as a back-end engineer working with PHP, Laravel and SQL. I've built clinical-research information systems for NIH contractors, strategic-planning and HR reporting for the Pan American Health Organization, and eCommerce and fulfillment integrations at SellBackYourBook and World of Books. Most recently, I designed benchmark tasks to evaluate AI coding agents. Across all of it, the work has been the same: turning complex relational data into systems people can rely on.", false)
            ->assertSeeInOrder(['My background', 'Education', 'Outside of software', 'Say hello'])
            ->assertDontSeeText('I have a BA in Public Policy')
            ->assertSeeTextInOrder([
                'My background',
                "turning complex relational data into systems people can rely on. I'm bilingual in English and Spanish.",
                'Education',
                'MS in Computer Science, Christopher Newport University',
                'BA in Public Policy, minor in Computer Science — William & Mary',
                "Accepted to William & Mary's MS in Business Analytics program, with a scholarship",
                'Outside of software',
            ])
            ->assertSee('I also run <a rel="noopener noreferrer" target="_blank" href="https://dalgarsom.com">dalgarsom.com</a>, a companion to my YouTube channel where I post the Sunday lectionary readings, piano performances of public-domain hymns, and Come, Follow Me lessons. It\'s the same idea in music: I\'m working toward selling my own piano arrangements, and the articles there build toward that goal.', false)
            ->assertSeeInOrder(['What this site is for', "Where it's heading", 'Where I am now'], false)
            ->assertSee("My goal is to sell software specifications: carefully written build documents you can hand to an AI coding agent to produce working software, the way a pianist uses sheet music to give a performance. I build each one myself first, show the working result, and include acceptance tests so you can confirm your version works. The articles here are steps toward that goal: how I write specifications, what I learn building from them, and the specifications themselves as they're ready.", false)
            ->assertSee("And if you're hiring for AI engineering, I'd be glad to hear from you.", false)
            ->assertSee('Documenting the transition:')
            ->assertSee('A record of the work:')
            ->assertSee('href="'.route('contact').'"', false);
    }

    public function test_tools_url_permanently_redirects_to_the_homepage(): void
    {
        $this->get('/tools')
            ->assertStatus(301)
            ->assertRedirect('/');
    }

    public function test_homepage_keeps_featured_content_and_drops_service_blocks(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('Services summary')
            ->assertDontSee('Technical Liaison Services')
            ->assertDontSee('Product Execution Support')
            ->assertSee('Latest articles')
            ->assertSee('Latest videos');
    }

    public function test_articles_index_returns_successfully_and_displays_sample_articles(): void
    {
        $category = Category::create([
            'name' => 'Strategy',
            'slug' => 'strategy',
            'description' => 'Practical AI and automation planning.',
        ]);

        Article::create([
            'category_id' => $category->id,
            'title' => 'Finding Practical Automation Opportunities',
            'slug' => 'finding-practical-automation-opportunities',
            'excerpt' => 'Start with recurring friction and measurable delays.',
            'body' => 'Meaningful automation work begins with operational pain that can be observed and measured.',
            'published_at' => now(),
        ]);

        Article::create([
            'category_id' => $category->id,
            'title' => 'AI Readiness for Growing Teams',
            'slug' => 'ai-readiness-for-growing-teams',
            'excerpt' => 'Clarify ownership, data quality, workflow stability, and risk tolerance.',
            'body' => 'Readiness is created through better workflows, cleaner data, and clear success metrics.',
            'published_at' => now()->subDay(),
        ]);

        $this->get('/articles')
            ->assertOk()
            ->assertSee('Finding Practical Automation Opportunities')
            ->assertSee('AI Readiness for Growing Teams')
            ->assertSee('Strategy');
    }


    public function test_articles_only_show_published_and_current_content(): void
    {
        $category = Category::create([
            'name' => 'Strategy',
            'slug' => 'strategy',
            'description' => 'Practical AI and automation planning.',
        ]);

        $published = Article::create([
            'category_id' => $category->id,
            'title' => 'Published Article',
            'slug' => 'published-article',
            'excerpt' => 'Visible article excerpt.',
            'body' => 'Visible article body.',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        $draft = Article::create([
            'category_id' => $category->id,
            'title' => 'Draft Article',
            'slug' => 'draft-article',
            'excerpt' => 'Hidden draft excerpt.',
            'body' => 'Hidden draft body.',
            'is_published' => false,
            'published_at' => now()->subDay(),
        ]);

        $future = Article::create([
            'category_id' => $category->id,
            'title' => 'Future Article',
            'slug' => 'future-article',
            'excerpt' => 'Hidden future excerpt.',
            'body' => 'Hidden future body.',
            'is_published' => true,
            'published_at' => now()->addDay(),
        ]);

        $this->get('/articles')
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title)
            ->assertDontSee($future->title);

        $this->get(route('articles.show', $published))->assertOk()->assertSee($published->title);
        $this->get(route('articles.show', $draft))->assertNotFound();
        $this->get(route('articles.show', $future))->assertNotFound();
    }

    public function test_homepage_only_previews_published_current_articles_and_published_videos(): void
    {
        Article::create([
            'title' => 'Homepage Published Article',
            'slug' => 'homepage-published-article',
            'excerpt' => 'Visible homepage article.',
            'body' => 'Visible homepage article body.',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        Article::create([
            'title' => 'Homepage Draft Article',
            'slug' => 'homepage-draft-article',
            'excerpt' => 'Hidden homepage draft.',
            'body' => 'Hidden homepage draft body.',
            'is_published' => false,
            'published_at' => now()->subDay(),
        ]);

        Video::create([
            'title' => 'Homepage Published Video',
            'slug' => 'homepage-published-video',
            'url' => 'https://example.com/videos/published',
            'description' => 'Visible homepage video.',
            'is_published' => true,
        ]);

        Video::create([
            'title' => 'Homepage Draft Video',
            'slug' => 'homepage-draft-video',
            'url' => 'https://example.com/videos/draft',
            'description' => 'Hidden homepage video.',
            'is_published' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Homepage Published Article')
            ->assertDontSee('Homepage Draft Article')
            ->assertSee('Homepage Published Video')
            ->assertDontSee('Homepage Draft Video');
    }

    public function test_videos_page_only_shows_published_videos(): void
    {
        Video::create([
            'title' => 'Published Video',
            'slug' => 'published-video',
            'url' => 'https://example.com/videos/published',
            'description' => 'Visible video.',
            'is_published' => true,
        ]);

        Video::create([
            'title' => 'Draft Video',
            'slug' => 'draft-video',
            'url' => 'https://example.com/videos/draft',
            'description' => 'Hidden video.',
            'is_published' => false,
        ]);

        $this->get('/videos')
            ->assertOk()
            ->assertSee('Published Video')
            ->assertDontSee('Draft Video');
    }

    public function test_opportunity_atlas_returns_successfully_and_displays_seeded_content(): void
    {
        config(['garcia.features.opportunity_atlas' => true]);

        $industry = Industry::create([
            'name' => 'Professional services',
            'slug' => 'professional-services',
            'description' => 'Sample industry for opportunity mapping.',
        ]);

        $workflow = Workflow::create([
            'industry_id' => $industry->id,
            'name' => 'Client intake and follow-up',
            'slug' => 'client-intake-follow-up',
            'description' => 'Capture requests, qualify needs, route work, and follow up consistently.',
        ]);

        FrictionPoint::create([
            'workflow_id' => $workflow->id,
            'name' => 'Manual status chasing',
            'slug' => 'manual-status-chasing',
            'description' => 'Team members spend time asking where requests stand instead of moving work forward.',
            'impact' => 'Slower response times and lower visibility.',
        ]);

        $this->get('/opportunity-atlas')
            ->assertOk()
            ->assertSee('Professional services')
            ->assertSee('Client intake and follow-up')
            ->assertSee('Manual status chasing');
    }


    public function test_opportunity_atlas_filters_by_query_parameters(): void
    {
        config(['garcia.features.opportunity_atlas' => true]);

        $this->createAtlasExample('Healthcare', 'Growing mid-market team', 'Operations', 'Inventory visibility', 'Manual Reporting', 'Automation', 'Operational dashboard');
        $this->createAtlasExample('Education', 'Public agency', 'Compliance', 'Grant documentation', 'Knowledge Silos', 'Knowledge Management', 'Shared knowledge base');

        $this->get('/opportunity-atlas?industry=healthcare')
            ->assertOk()
            ->assertSee('Healthcare')
            ->assertSee('Inventory visibility')
            ->assertDontSee('Grant documentation');

        $this->get('/opportunity-atlas?department=operations')
            ->assertOk()
            ->assertSee('Inventory visibility')
            ->assertDontSee('Grant documentation');

        $this->get('/opportunity-atlas?workflow=inventory-visibility')
            ->assertOk()
            ->assertSee('Manual Reporting')
            ->assertDontSee('Knowledge Silos');

        $this->get('/opportunity-atlas?capability=automation')
            ->assertOk()
            ->assertSee('Operational dashboard')
            ->assertDontSee('Shared knowledge base');
    }

    public function test_opportunity_atlas_filters_by_keyword_search(): void
    {
        config(['garcia.features.opportunity_atlas' => true]);

        $this->createAtlasExample('Healthcare', 'Growing mid-market team', 'Operations', 'Inventory visibility', 'Manual Reporting', 'Automation', 'Operational dashboard');
        $this->createAtlasExample('Education', 'Public agency', 'Compliance', 'Grant documentation', 'Knowledge Silos', 'Knowledge Management', 'Shared knowledge base');

        $this->get('/opportunity-atlas?q=inventory')
            ->assertOk()
            ->assertSee('Inventory visibility')
            ->assertDontSee('Grant documentation');
    }

    public function test_opportunity_atlas_combines_filters(): void
    {
        config(['garcia.features.opportunity_atlas' => true]);

        $this->createAtlasExample('Healthcare', 'Growing mid-market team', 'Operations', 'Inventory visibility', 'Manual Reporting', 'Automation', 'Operational dashboard');
        $this->createAtlasExample('Healthcare', 'Public agency', 'Compliance', 'Records reconciliation', 'Data Quality', 'Reporting', 'Data cleanup workflow');

        $this->get('/opportunity-atlas?industry=healthcare&department=operations&capability=automation')
            ->assertOk()
            ->assertSee('Inventory visibility')
            ->assertDontSee('Records reconciliation');
    }

    public function test_opportunity_atlas_empty_filters_return_all_results(): void
    {
        config(['garcia.features.opportunity_atlas' => true]);

        $this->createAtlasExample('Healthcare', 'Growing mid-market team', 'Operations', 'Inventory visibility', 'Manual Reporting', 'Automation', 'Operational dashboard');
        $this->createAtlasExample('Retail', 'Small business', 'Procurement', 'Supplier replenishment', 'Vendor Coordination', 'Vendor Coordination', 'Vendor coordination hub');

        $this->get('/opportunity-atlas?industry=&department=&workflow=')
            ->assertOk()
            ->assertSee('Inventory visibility')
            ->assertSee('Supplier replenishment')
            ->assertSee('No filters active');
    }

    public function test_opportunity_atlas_invalid_filters_fail_gracefully(): void
    {
        config(['garcia.features.opportunity_atlas' => true]);

        $this->createAtlasExample('Healthcare', 'Growing mid-market team', 'Operations', 'Inventory visibility', 'Manual Reporting', 'Automation', 'Operational dashboard');

        $this->get('/opportunity-atlas?industry=does-not-exist&capability=unknown')
            ->assertOk()
            ->assertSee('No atlas results yet')
            ->assertDontSee('Inventory visibility');
    }

    private function createAtlasExample(string $industryName, string $companyTypeName, string $departmentName, string $workflowName, string $frictionName, string $capabilityName, string $patternName): void
    {
        $industry = Industry::firstOrCreate(['slug' => str($industryName)->slug()], ['name' => $industryName, 'description' => 'Test industry.']);
        $companyType = CompanyType::firstOrCreate(['slug' => str($companyTypeName)->slug()], ['name' => $companyTypeName, 'description' => 'Test company type.']);
        $department = Department::firstOrCreate(['slug' => str($departmentName)->slug()], ['name' => $departmentName, 'description' => 'Test department.']);
        $capability = Capability::firstOrCreate(['slug' => str($capabilityName)->slug()], ['name' => $capabilityName, 'description' => 'Test capability.']);
        $pattern = SolutionPattern::firstOrCreate(['slug' => str($patternName)->slug()], ['name' => $patternName, 'description' => 'Test pattern.']);
        $pattern->capabilities()->attach($capability);
        $workflow = Workflow::create([
            'industry_id' => $industry->id,
            'company_type_id' => $companyType->id,
            'department_id' => $department->id,
            'name' => $workflowName,
            'slug' => str($workflowName)->slug(),
            'description' => 'Test workflow.',
        ]);
        $friction = FrictionPoint::create([
            'workflow_id' => $workflow->id,
            'name' => $frictionName,
            'slug' => str($frictionName)->slug(),
            'description' => 'Test friction.',
            'impact' => 'Test impact.',
        ]);
        $friction->solutionPatterns()->attach($pattern);
    }

    public function test_contact_page_returns_successfully(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('Contact')
            ->assertSee('Send message');
    }

    public function test_contact_form_stores_a_contact_submission(): void
    {
        $payload = [
            'name' => 'Avery Garcia',
            'email' => 'avery@example.com',
            'subject' => 'Intake question',
            'message' => 'We want to reduce manual intake and status chasing.',
            'cf-turnstile-response' => 'test-token',
        ];

        $this->from('/contact')->post('/contact', $payload)
            ->assertRedirect('/contact')
            ->assertSessionHas('status', 'Thanks — your message has been saved.');

        $this->assertDatabaseHas(ContactSubmission::class, collect($payload)->except('cf-turnstile-response')->all());
    }


    public function test_contact_form_validation_errors_are_rendered_and_do_not_persist(): void
    {
        $this->from('/contact')->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'message' => '',
        ])
            ->assertRedirect('/contact')
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount(ContactSubmission::class, 0);

        $this->get('/contact')
            ->assertOk()
            ->assertSee('Please fix the highlighted fields and try again.');
    }

    public function test_ai_readiness_assessment_page_returns_successfully(): void
    {
        config(['garcia.features.ai_assessment' => true]);

        AssessmentQuestion::create([
            'question' => 'Do you have clearly documented workflows?',
            'help_text' => 'Use your current operating reality, not an ideal future state.',
            'sort_order' => 1,
        ]);

        $this->get('/ai-readiness-assessment')
            ->assertOk()
            ->assertSee('AI Readiness Assessment')
            ->assertSee('Do you have clearly documented workflows?');
    }


    public function test_assessment_rejects_unknown_question_keys_out_of_range_values_and_malformed_payloads(): void
    {
        config(['garcia.features.ai_assessment' => true]);

        $question = AssessmentQuestion::create([
            'question' => 'Do you have clearly documented workflows?',
            'help_text' => 'Use your current operating reality, not an ideal future state.',
            'sort_order' => 1,
        ]);

        $this->from('/ai-readiness-assessment')->post('/ai-readiness-assessment', [
            'responses' => [
                $question->id => 6,
                9999 => 3,
            ],
        ])
            ->assertRedirect('/ai-readiness-assessment')
            ->assertSessionHasErrors(['responses', 'responses.'.$question->id]);

        $this->from('/ai-readiness-assessment')->post('/ai-readiness-assessment', [
            'responses' => 'malformed',
        ])
            ->assertRedirect('/ai-readiness-assessment')
            ->assertSessionHasErrors(['responses']);

        $this->assertDatabaseCount(Assessment::class, 0);
        $this->assertDatabaseCount(AssessmentResponse::class, 0);
    }

    public function test_assessment_submission_stores_assessment_responses_score_and_shows_result_page(): void
    {
        config(['garcia.features.ai_assessment' => true]);

        $questions = collect([
            'Do you have clearly documented workflows?',
            'Is your operational data organized and accessible?',
            'Can your team define measurable success for an AI or automation pilot?',
            'Do process owners have time to support implementation?',
        ])->map(fn (string $question, int $index) => AssessmentQuestion::create([
            'question' => $question,
            'help_text' => 'Use your current operating reality, not an ideal future state.',
            'sort_order' => $index + 1,
        ]));

        $responses = [
            $questions[0]->id => 5,
            $questions[1]->id => 4,
            $questions[2]->id => 4,
            $questions[3]->id => 3,
        ];

        $response = $this->post('/ai-readiness-assessment', [
            'name' => 'Morgan Lee',
            'email' => 'morgan@example.com',
            'company' => 'Readiness Co',
            'responses' => $responses,
        ]);

        $assessment = Assessment::query()->sole();

        $response->assertRedirect(route('assessment.result', $assessment));

        $this->assertSame(16, $assessment->score);
        $this->assertSame('Ready', $assessment->result_tier);
        $this->assertSame('Workflow documentation', $assessment->category_scores[0]['label']);
        $this->assertDatabaseCount(AssessmentResponse::class, 4);

        foreach ($responses as $questionId => $score) {
            $this->assertDatabaseHas(AssessmentResponse::class, [
                'assessment_id' => $assessment->id,
                'assessment_question_id' => $questionId,
                'score' => $score,
            ]);
        }

        $this->get(route('assessment.result', $assessment))
            ->assertOk()
            ->assertSee('Your readiness result')
            ->assertSee('Overall score: 16')
            ->assertSee('Ready')
            ->assertSee('Category breakdown')
            ->assertSee('Workflow documentation')
            ->assertSee('Data readiness')
            ->assertSee('Recommendations')
            ->assertSee('Recommended next steps');
    }


    public function test_low_scoring_assessment_shows_early_recommendations(): void
    {
        config(['garcia.features.ai_assessment' => true]);

        $questions = collect([
            ['Workflow documentation', 'Do you have clearly documented workflows?'],
            ['Data readiness', 'Is your operational data organized and accessible?'],
            ['Pilot selection', 'Can your team define measurable success for an AI or automation pilot?'],
            ['Stakeholder alignment', 'Do process owners have time to support implementation?'],
        ])->map(fn (array $question, int $index) => AssessmentQuestion::create([
            'category' => $question[0],
            'question' => $question[1],
            'help_text' => 'Use your current operating reality, not an ideal future state.',
            'sort_order' => $index + 1,
        ]));

        $this->post('/ai-readiness-assessment', [
            'responses' => [
                $questions[0]->id => 1,
                $questions[1]->id => 1,
                $questions[2]->id => 2,
                $questions[3]->id => 2,
            ],
        ])->assertRedirect();

        $assessment = Assessment::query()->sole();

        $this->assertSame(6, $assessment->score);
        $this->assertSame('Early', $assessment->result_tier);
        $this->assertCount(4, $assessment->category_scores);

        $this->get(route('assessment.result', $assessment))
            ->assertOk()
            ->assertSee('Overall score: 6')
            ->assertSee('Early')
            ->assertSee('Category breakdown')
            ->assertSee('Create a simple workflow map')
            ->assertSee('Inventory the data sources')
            ->assertSee('Choose one automation candidate')
            ->assertSee('Confirm the process owner');
    }

    public function test_database_seeder_populates_content_library_and_atlas_examples(): void
    {
        config(['garcia.features.opportunity_atlas' => true]);

        $this->seed();

        $this->assertDatabaseCount(Article::class, 16);
        $this->assertDatabaseCount(Video::class, 8);
        $this->assertDatabaseCount(Industry::class, 12);
        $this->assertEqualsCanonicalizing([
            'Public Health',
            'E-commerce',
            'Restaurants',
            'Hospitality & Tourism',
            'Construction & Trades',
            'Retail',
            'Professional Services',
            'Healthcare',
            'Education',
            'Logistics',
            'Manufacturing',
            'Government',
        ], Industry::query()->pluck('name')->all());
        $this->assertDatabaseCount(Department::class, 12);
        $this->assertDatabaseCount(Workflow::class, 19);
        $this->assertDatabaseCount(FrictionPoint::class, 19);
        $this->assertDatabaseCount(SolutionPattern::class, 8);
        $this->assertDatabaseCount(Capability::class, 12);

        $this->get('/articles')
            ->assertOk()
            ->assertSee('Turning Business Problems Into Intelligent Workflows')
            ->assertSee('Duplicate Work Is a Signal, Not Just a Nuisance')
            ->assertSee('AI Readiness');

        $this->get('/videos')
            ->assertOk()
            ->assertSee('Mapping Workflow Friction')
            ->assertSee('Customer Intake Bottleneck Map');

        $this->get('/opportunity-atlas')
            ->assertOk()
            ->assertSee('Professional Services')
            ->assertSee('Inventory coordination')
            ->assertSee('Legacy system dependency');
    }
}
