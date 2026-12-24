<?php

namespace Tests\Feature;

use App\Models\AboutPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AboutPositioningMigrationTest extends TestCase
{
    use RefreshDatabase;

    private function migration(): object
    {
        return require database_path('migrations/2026_12_24_000001_refine_about_page_positioning.php');
    }

    private function legacyPage(array $overrides = []): AboutPage
    {
        $page = AboutPage::current();
        $page->update(array_replace([
            'title' => 'About',
            'intro' => 'Documenting my move into AI engineering, and selling the software specifications I write along the way.',
            'body' => rtrim(file_get_contents(base_path('tests/Fixtures/legacy-about-page.md')), "\n"),
            'seo_title' => null,
            'seo_description' => 'Garcia Systems is where David Garcia, a software engineer in Williamsburg, Virginia, documents the move from back-end development into AI engineering.',
        ], $overrides));

        return $page->fresh();
    }

    public function test_migration_updates_exact_legacy_content_only_and_is_repeatable(): void
    {
        $page = $this->legacyPage();
        $this->migration()->up();

        $updated = $page->fresh();
        $this->assertSame('Building reliable software in the age of AI.', $updated->intro);
        $this->assertStringContainsString('## How I approach software engineering', $updated->body);
        $this->assertSame(1, substr_count($updated->body, AboutPage::WHERE_I_AM_NOW_TOKEN));

        $snapshot = $updated->getRawOriginal();
        $this->migration()->up();
        $this->migration()->down();
        $this->assertSame($snapshot, $page->fresh()->getRawOriginal());
    }

    public function test_migration_leaves_any_admin_edit_untouched(): void
    {
        foreach ([
            ['title' => 'Edited title'],
            ['intro' => 'Edited introduction'],
            ['body' => 'Edited body'],
            ['seo_title' => 'Edited SEO title'],
            ['seo_description' => 'Edited SEO description'],
        ] as $overrides) {
            $page = $this->legacyPage($overrides);
            $snapshot = $page->getRawOriginal();

            $this->migration()->up();

            $this->assertSame($snapshot, $page->fresh()->getRawOriginal());
        }
    }

    public function test_migration_leaves_missing_record_missing(): void
    {
        DB::table('about_pages')->delete();

        $this->migration()->up();

        $this->assertDatabaseCount('about_pages', 0);
    }
}
