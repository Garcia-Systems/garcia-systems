<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Five older articles were published from the admin on December 2, 2026 and took that
     * date. Each links to Substack; these are the dates Substack gives for those notes and
     * posts (UTC). Matched on the Substack note id or post slug in the article's link.
     */
    private const ORIGINAL_DATES = [
        'c-287460559' => '2026-07-03 15:21:31', // Friction and the Forecast
        'c-290859888' => '2026-07-08 22:53:55', // Software Engineering Is About Solving Real World Problems
        'c-294685528' => '2026-07-14 23:41:49', // Your Software Should Have an Organizational Chart
        '/p/the-great-messenger' => '2026-07-20 17:08:10', // The Great Messenger
        'c-322451799' => '2026-08-25 17:37:41', // Where Custom Software Deserves to Exist
    ];

    public function up(): void
    {
        foreach (self::ORIGINAL_DATES as $needle => $publishedAt) {
            DB::table('articles')
                ->where('external_url', 'like', '%'.$needle.'%')
                ->where('published_at', '>=', '2026-12-01 00:00:00')
                ->update(['published_at' => $publishedAt]);
        }
    }

    public function down(): void
    {
        // The dates this replaced were an accident of publishing; there is nothing to restore.
    }
};
