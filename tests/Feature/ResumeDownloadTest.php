<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ResumeDownloadTest extends TestCase
{
    /**
     * The résumé is a static file under public/, so the web server answers
     * /files/david-garcia-resume.pdf itself (as application/pdf) and the
     * request never reaches Laravel or its middleware.
     */
    public function test_the_resume_pdf_is_in_the_public_directory(): void
    {
        $path = public_path('files/david-garcia-resume.pdf');

        $this->assertFileExists($path);
        $this->assertSame('%PDF-', file_get_contents($path, false, null, 0, 5));
    }

    public function test_no_application_route_shadows_the_files_directory(): void
    {
        foreach (Route::getRoutes() as $route) {
            $this->assertStringStartsNotWith('files', ltrim($route->uri(), '/'));
        }
    }
}
