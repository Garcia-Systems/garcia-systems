<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // The contact form now asks for a subject instead of a company. The company
    // column stays, with the values earlier submissions gave.
    public function up(): void
    {
        Schema::table('contact_submissions', function (Blueprint $table) {
            $table->string('subject')->nullable()->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('contact_submissions', function (Blueprint $table) {
            $table->dropColumn('subject');
        });
    }
};
