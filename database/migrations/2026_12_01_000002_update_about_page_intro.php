<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const OLD = "Garcia Systems is where I document my move into AI engineering. I'm David Garcia, a software engineer in Williamsburg, Virginia.";

    private const NEW = 'Documenting my move into AI engineering, and selling the software specifications I write along the way.';

    public function up(): void
    {
        DB::table('about_pages')->where('intro', self::OLD)->update(['intro' => self::NEW, 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('about_pages')->where('intro', self::NEW)->update(['intro' => self::OLD, 'updated_at' => now()]);
    }
};
