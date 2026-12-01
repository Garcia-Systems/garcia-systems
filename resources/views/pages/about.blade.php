<x-layouts.app title="About" page-description="Garcia Systems is where David Garcia, a software engineer in Williamsburg, Virginia, documents the move from back-end development into AI engineering.">
    <section class="mx-auto max-w-3xl px-6 py-16">
        <h1 class="text-4xl font-bold text-white md:text-6xl">About</h1>
        <p class="mt-6 text-lg text-slate-300">Garcia Systems is where @if(config('garcia.services_enabled'))I share my interest in software engineering. It's mainly where I document my AI journey, and I also take on a small number of projects for local businesses; see <a class="gs-link gs-focus rounded-sm" href="{{ route('work-with-me') }}">Work with me</a>.@else()I document my move into AI engineering.@endif I'm David Garcia, a software engineer in Williamsburg, Virginia.</p>
        <p class="mt-4 text-lg text-slate-300">That interest has changed a lot with AI. AI now does much of the work software engineers used to do, so I'm transitioning into AI engineering. I believe that's how engineers stay relevant: by learning to build with AI, not just next to it. This site documents that journey.</p>

        <h2 class="mt-14 text-2xl font-bold text-white md:text-3xl">What this site is for</h2>
        <ol class="mt-6 list-decimal space-y-4 pl-6 text-lg text-slate-300 marker:font-semibold marker:text-cyan-300">
            <li><strong class="font-semibold text-white">Documenting the transition:</strong> articles on what I'm studying and building as I move from back-end development into AI.</li>
            <li><strong class="font-semibold text-white">Weekly tech news:</strong> each week I recap the AI and software news I follow, including The Batch and Laravel News, on my YouTube channel, <a class="gs-link gs-focus rounded-sm" href="https://www.youtube.com/@GarciaSystems" target="_blank" rel="noopener noreferrer">@GarciaSystems</a>.</li>
            <li><strong class="font-semibold text-white">A record of the work:</strong> projects and code I build along the way, so the progress is visible, not just described.</li>
        </ol>

        <h2 class="mt-14 text-2xl font-bold text-white md:text-3xl">Where it's heading</h2>
        <p class="mt-6 text-lg text-slate-300">My goal is to sell software specifications: carefully written build documents you can hand to an AI coding agent to produce working software, the way a pianist uses sheet music to give a performance. I build each one myself first, show the working result, and include acceptance tests so you can confirm your version works. The articles here are steps toward that goal: how I write specifications, what I learn building from them, and the specifications themselves as they're ready.</p>

        <h2 class="mt-14 text-2xl font-bold text-white md:text-3xl">Where I am now</h2>
        <x-where-i-am-now class="mt-6" stacked />

        <h2 class="mt-14 text-2xl font-bold text-white md:text-3xl">What's next</h2>
        <p class="mt-6 text-lg text-slate-300">I'm aiming to finish both certifications this winter. This site is where I spend most of my time, so expect it to change quickly.</p>
        <p class="mt-4 text-sm text-slate-400">Last updated: November 2026</p>

        <h2 class="mt-14 text-2xl font-bold text-white md:text-3xl">My background</h2>
        <p class="mt-6 text-lg text-slate-300">I've spent more than ten years as a back-end engineer working with PHP, Laravel and SQL. I've built clinical-research information systems for NIH contractors, strategic-planning and HR reporting for the Pan American Health Organization, and eCommerce and fulfillment integrations at SellBackYourBook and World of Books. Most recently, I designed benchmark tasks to evaluate AI coding agents. Across all of it, the work has been the same: turning complex relational data into systems people can rely on. I'm bilingual in English and Spanish.</p>

        <h2 class="mt-14 text-2xl font-bold text-white md:text-3xl">Education</h2>
        <ul class="mt-6 list-disc space-y-4 pl-6 text-lg text-slate-300 marker:text-cyan-300">
            <li><strong class="font-semibold text-white">MS in Computer Science</strong>, Christopher Newport University</li>
            <li><strong class="font-semibold text-white">BA in Public Policy</strong>, minor in Computer Science — William &amp; Mary</li>
            <li>Accepted to William &amp; Mary's MS in Business Analytics program, with a scholarship</li>
        </ul>

        <h2 class="mt-14 text-2xl font-bold text-white md:text-3xl">Outside of software</h2>
        <p class="mt-6 text-lg text-slate-300">I also run <a class="gs-link gs-focus rounded-sm" href="https://dalgarsom.com" target="_blank" rel="noopener noreferrer">dalgarsom.com</a>, a companion to my YouTube channel where I post the Sunday lectionary readings, piano performances of public-domain hymns, and Come, Follow Me lessons. It's the same idea in music: I'm working toward selling my own piano arrangements, and the articles there build toward that goal.</p>

        <h2 class="mt-14 text-2xl font-bold text-white md:text-3xl">Say hello</h2>
        <p class="mt-6 text-lg text-slate-300">If you're on a similar path, or you'd like to talk about anything here, write to me through the <a class="gs-link gs-focus rounded-sm" href="{{ route('contact') }}">contact page</a>. And if you're hiring for AI engineering, I'd be glad to hear from you.</p>
        <p class="mt-4 text-lg text-slate-300">You can also find me on <a class="gs-link gs-focus rounded-sm" href="https://www.linkedin.com/in/netdavid/" target="_blank" rel="noopener noreferrer">LinkedIn</a> and <a class="gs-link gs-focus rounded-sm" href="https://github.com/Garcia-Systems" target="_blank" rel="noopener noreferrer">GitHub</a>.</p>
    </section>
</x-layouts.app>
