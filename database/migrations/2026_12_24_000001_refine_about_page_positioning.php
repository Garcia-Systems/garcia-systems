<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const LEGACY_BODY_SHA256 = '0ba1b382ddebe3a0a469e334374827fecd2609d3c5b3923db7ab13b245b9864c';

    private const LEGACY_INTROS = [
        "Garcia Systems is where I document my move into AI engineering. I'm David Garcia, a software engineer in Williamsburg, Virginia.",
        'Documenting my move into AI engineering, and selling the software specifications I write along the way.',
    ];

    private const LEGACY_DESCRIPTION = 'Garcia Systems is where David Garcia, a software engineer in Williamsburg, Virginia, documents the move from back-end development into AI engineering.';

    public function up(): void
    {
        DB::transaction(function (): void {
            $page = DB::table('about_pages')->oldest('id')->lockForUpdate()->first();

            // Only change the exact original repository-managed record. Any
            // admin-authored page (including the already updated production
            // page) is left alone, even when only its SEO fields differ.
            if ($page === null
                || $page->title !== 'About'
                || ! in_array($page->intro, self::LEGACY_INTROS, true)
                || hash('sha256', $page->body) !== self::LEGACY_BODY_SHA256
                || $page->seo_title !== null
                || $page->seo_description !== self::LEGACY_DESCRIPTION) {
                return;
            }

            DB::table('about_pages')->where('id', $page->id)->update([
                'intro' => 'Building reliable software in the age of AI.',
                'body' => <<<'MARKDOWN'
I'm David Garcia, a software engineer in Williamsburg, Virginia, with more than ten years of back-end engineering experience and a background in computer science, public policy and business administration.

Garcia Systems explores how software engineering and artificial intelligence can be combined to build reliable, useful software. Through technical articles, executable experiments and software specifications, I share ways to understand systems, design their behavior, implement them and verify that they work as intended.

## What this site is for

- **Software engineering:** Practical approaches to databases, application architecture, integration, testing and production reliability.
- **Applied AI:** Learning and applying machine learning, PyTorch and AI agents, including how AI can support the software development process.
- **Specifications and projects:** Developing executable experiments, working implementations and acceptance tests that make engineering decisions easier to evaluate.
- **Technology news:** Weekly recaps of the AI and software developments I follow, including The Batch and Laravel News, on my YouTube channel, [@GarciaSystems](https://www.youtube.com/@GarciaSystems).

## My professional background

My professional experience spans clinical research, public-health planning, commercial eCommerce and warehouse fulfillment. Across these industries, much of my work has involved PHP, Laravel, relational databases and the challenge of turning complex data into dependable systems.

I began my career in 2013 at Net eSolutions (NETE), developing web information systems supporting clinical research at the National Institutes of Health. In 2014, I joined Social & Scientific Systems, working with established research information systems, PHP frameworks, JavaScript and automated testing.

In 2017, I joined Indigo IT, supporting the Pan American Health Organization through strategic-planning systems, organizational reporting, data reconciliation and production support. I was fortunate to use my Spanish regularly in a role that combined my interests in public policy and computer science.

In 2021, I joined SellBackYourBook, which later became part of World of Books. This introduced me to the operational realities of commercial eCommerce. My responsibilities expanded to inventory management, warehouse fulfillment, marketplace integrations, database performance, cloud infrastructure and production reliability.

I'm bilingual in English and Spanish, I'm learning German, and I know some Quranic Arabic.

[Download my résumé (PDF)](/files/david-garcia-resume.pdf)

## My academic background

My interest in business eventually led me to study public policy and computer science. I earned an associate degree in business administration at Virginia Peninsula Community College, completed my undergraduate studies at William & Mary in 2011, and earned my master's degree in computer science at Christopher Newport University in 2012.

My master's thesis, supervised by Dr. Anton Riedl, applied Markov decision processes to dynamic social choice, combining my interests in computing and public policy. I presented a shorter version of that research at the IEEE International Conference on Tools with Artificial Intelligence (ICTAI) in 2013.

### Education

- **MS in Computer Science** — Christopher Newport University
- **BA in Public Policy, minor in Computer Science** — William & Mary
- **Associate degree in Business Administration** — Virginia Peninsula Community College
- Accepted to William & Mary's MS in Business Analytics program, with a scholarship

## How I approach software engineering

One of the most valuable lessons of my career came from working on inventory systems at World of Books. I had spent months addressing database lock timeouts and improving inventory allocation. When my role ended in 2025, I reflected on whether the architecture itself deserved more attention.

Instead of relying primarily on direct updates to an inventory table, an alternative design might represent inventory as a projection derived from an inventory ledger. This would need to be modeled, tested and evaluated against the operational requirements before deciding whether it was the better design.

I had written tests, but tests alone cannot compensate for an architecture you don't fully understand.

That experience changed how I approach engineering. I believe it is important to understand the problem and model the system's data and behavior before implementation, simulate important scenarios, compare design alternatives and establish how correctness can be verified. A working implementation and meaningful acceptance tests should provide evidence that the design achieves what it is intended to do.

This approach is particularly relevant when working with AI coding agents. AI can accelerate implementation, but engineers still need to make sound architectural decisions, define requirements and evaluate the resulting software.

## Applied AI and lifelong learning

In November 2025, I began focusing on Garcia Systems, building applications with AI coding agents while expanding my understanding of machine learning and artificial intelligence.

In 2026, I worked on a contract with Mercor, designing software engineering tasks and evaluation benchmarks for AI coding agents. This involved researching existing codebases, defining technical requirements and success criteria, and evaluating AI-generated implementations for correctness and maintainability.

That experience reinforced my interest in specification-driven development. I continue to learn through textbooks, courses, documentation and practical experiments, revisiting concepts from graduate school while working with newer tools.

## Where I am now

My current studies focus on machine learning, PyTorch and AI agents.

[[where-i-am-now]]

I'm preparing for both Linux Foundation certifications and sharing what I learn through articles, videos and experiments.

## Where this site is going

My long-term goal is to develop and sell software specifications: carefully written build documents that an AI coding agent can use to produce working software, much the way a pianist uses sheet music to give a performance.

A useful specification should describe what a system needs to do, how its behavior can be understood and how a working implementation can be verified. My approach is to implement each specification myself first, demonstrate the working result, and include acceptance tests so others can verify their implementations.

The articles and experiments here contribute to that goal while offering useful engineering knowledge in their own right. For me, this brings together business, computer science, education and the process of turning ideas into something useful.

## Outside of software

I also run [dalgarsom.com](https://dalgarsom.com/), a personal website sharing my own American perspective on culture, faith, and music, shaped by my upbringing, family, and cultural heritage. I share scripture studies, piano performances, and personal writing. I'm also working toward creating my own piano arrangements, much as I develop software specifications through Garcia Systems.

Outside of work, I stay active, read up on aviation, and brush up on mathematics. Throughout my engineering career, my wife and I have built a life together. Nearly a decade into our marriage, we are raising two wonderful daughters.

## Say hello

If you're interested in software engineering, AI or specification-driven development, I'd love to hear from you through the [contact page](/contact).

I'm also open to employment opportunities in back-end engineering, AI engineering and systems integration.

You can find me on [LinkedIn](https://www.linkedin.com/in/netdavid/) and [GitHub](https://github.com/Garcia-Systems).

*Last updated: December 2026*
MARKDOWN,
                'seo_description' => 'Garcia Systems explores reliable software engineering, applied AI, machine learning, and specification-driven development through articles and projects by David Garcia.',
                'updated_at' => now(),
            ]);
        });
    }

    public function down(): void
    {
        // Forward-only editorial migration. Rolling back the code must not
        // undo the owner's published content or subsequent admin edits.
    }
};
