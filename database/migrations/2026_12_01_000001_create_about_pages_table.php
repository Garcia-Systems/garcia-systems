<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('intro');
            $table->longText('body');
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->timestamps();
        });

        // The About page as it stood when it moved out of the Blade view.
        DB::table('about_pages')->insert([
            'title' => 'About',
            'intro' => "Garcia Systems is where I document my move into AI engineering. I'm David Garcia, a software engineer in Williamsburg, Virginia.",
            'body' => <<<'MARKDOWN'
That interest has changed a lot with AI. AI now does much of the work software engineers used to do, so I'm transitioning into AI engineering. I believe that's how engineers stay relevant: by learning to build with AI, not just next to it. This site documents that journey.

## What this site is for

1. **Documenting the transition:** articles on what I'm studying and building as I move from back-end development into AI.
2. **Weekly tech news:** each week I recap the AI and software news I follow, including The Batch and Laravel News, on my YouTube channel, [@GarciaSystems](https://www.youtube.com/@GarciaSystems).
3. **A record of the work:** projects and code I build along the way, so the progress is visible, not just described.

## Where it's heading

My goal is to sell software specifications: carefully written build documents you can hand to an AI coding agent to produce working software, the way a pianist uses sheet music to give a performance. I build each one myself first, show the working result, and include acceptance tests so you can confirm your version works. The articles here are steps toward that goal: how I write specifications, what I learn building from them, and the specifications themselves as they're ready.

## Where I am now

[[where-i-am-now]]

## What's next

I'm aiming to finish both certifications this winter. This site is where I spend most of my time, so expect it to change quickly.

<p class="gs-about-note">Last updated: November 2026</p>

## My background

I've spent more than ten years as a back-end engineer working with PHP, Laravel and SQL. I've built clinical-research information systems for NIH contractors, strategic-planning and HR reporting for the Pan American Health Organization, and eCommerce and fulfillment integrations at SellBackYourBook and World of Books. Most recently, I designed benchmark tasks to evaluate AI coding agents. Across all of it, the work has been the same: turning complex relational data into systems people can rely on. I'm bilingual in English and Spanish.

## Education

- **MS in Computer Science**, Christopher Newport University
- **BA in Public Policy**, minor in Computer Science — William & Mary
- Accepted to William & Mary's MS in Business Analytics program, with a scholarship

## Outside of software

I also run [dalgarsom.com](https://dalgarsom.com), a companion to my YouTube channel where I post the Sunday lectionary readings, piano performances of public-domain hymns, and Come, Follow Me lessons. It's the same idea in music: I'm working toward selling my own piano arrangements, and the articles there build toward that goal.

## Say hello

If you're on a similar path, or you'd like to talk about anything here, write to me through the [contact page](/contact). And if you're hiring for AI engineering, I'd be glad to hear from you.

You can also find me on [LinkedIn](https://www.linkedin.com/in/netdavid/) and [GitHub](https://github.com/Garcia-Systems).
MARKDOWN,
            'seo_title' => null,
            'seo_description' => 'Garcia Systems is where David Garcia, a software engineer in Williamsburg, Virginia, documents the move from back-end development into AI engineering.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('about_pages');
    }
};
