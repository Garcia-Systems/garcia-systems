<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->string('series')->nullable()->index()->after('slug');
        });

        // Place existing videos (drafts and archived ones too) where the title makes the series clear.
        // "Weekly Update" is checked first: those titles can also mention Laravel News.
        foreach (DB::table('videos')->get(['id', 'title']) as $video) {
            $series = match (true) {
                (bool) preg_match('/\bweekly update\b/i', $video->title) => 'weekly-updates',
                (bool) preg_match('/\bthe batch\b/i', $video->title) => 'the-batch',
                (bool) preg_match('/\bthis week in laravel\b|\blaravel news\b/i', $video->title) => 'laravel-updates',
                default => null,
            };

            if ($series) {
                DB::table('videos')->where('id', $video->id)->update(['series' => $series]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->dropIndex(['series']);
            $table->dropColumn('series');
        });
    }
};
