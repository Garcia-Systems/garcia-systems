<x-layouts.app title="Garcia Systems">
    <section class="gs-shell gs-section relative pt-16 md:pt-24">
        <div class="grid items-center gap-12 lg:grid-cols-[1.05fr_.95fr] lg:gap-16">
            <div>
                <p class="gs-eyebrow">Software engineering, applied AI, and specifications</p>
                <h1 class="mt-5 text-4xl font-bold leading-[1.04] tracking-[-0.045em] text-slate-50 sm:text-5xl md:text-6xl xl:text-7xl">Building reliable software <span class="gs-gradient-text">in the age of AI</span></h1>
                <p class="mt-7 max-w-2xl text-lg leading-8 text-slate-300">Exploring how software engineering, machine learning, and AI agents come together to design, build, and validate reliable software systems.</p>
                <div class="mt-9 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                    <x-glow-button :href="route('articles.index')">Read the articles <span aria-hidden="true">→</span></x-glow-button>
                    <x-glow-button :href="route('videos')" variant="secondary">Watch the videos</x-glow-button>
                </div>
                @if(config('garcia.services_enabled'))
                    <p class="mt-6 text-slate-300">Need software for your business? <a class="gs-link gs-focus whitespace-nowrap rounded-sm" href="{{ route('work-with-me') }}">Work with me <span aria-hidden="true">→</span></a></p>
                @endif
            </div>
            <x-journey-visual />
        </div>
    </section>

    <section class="gs-shell gs-section">
        <x-section-heading title="What you'll find" />
        <div class="mt-10 grid gap-4 md:grid-cols-2 xl:grid-cols-4" data-reveal>
            <x-feature-card title="Software engineering" description="Practical approaches to architecture, databases, integration, and testing." :href="route('articles.index')" linkText="Read articles" />
            <x-feature-card title="AI engineering" description="Machine learning, PyTorch, AI coding agents, and practical applications." :href="route('articles.index')" linkText="Read articles" />
            <x-feature-card title="Specifications and projects" description="Executable labs, working implementations, and acceptance tests." href="https://github.com/Garcia-Systems" linkText="GitHub" />
            <x-feature-card title="Technology news" description="Weekly AI and software news recaps, plus technical explainers." :href="route('videos')" linkText="Watch" />
        </div>
    </section>

    <section class="gs-shell gs-section">
        <x-section-heading title="Where I am now" />
        <x-where-i-am-now class="mt-10" />
    </section>

    @if(config('garcia.features.opportunity_atlas'))
        <section class="gs-shell gs-section">
            <div class="gs-panel overflow-hidden p-7 md:p-10">
                <div class="absolute inset-0 opacity-30 [background-image:radial-gradient(circle_at_70%_45%,rgb(34_211_238/.16),transparent_30%)]" aria-hidden="true"></div>
                <div class="relative">
                    <div class="max-w-3xl"><x-section-heading eyebrow="Applied Systems Labs" title="Trace the work before choosing the technology." description="The Opportunity Atlas uses executable case studies to follow operating context, workflow, friction, and business questions toward solution patterns and implementation decisions." /></div>
                    <div class="mt-10"><x-opportunity-atlas-map :chains="$atlasChains" /></div>
                    <a class="gs-link gs-focus mt-8 inline-block rounded-sm" href="{{ route('atlas') }}">Explore the Opportunity Atlas <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>
    @endif

    @if(config('garcia.features.ai_assessment'))
        <section class="gs-shell gs-section">
            <div class="gs-panel grid gap-10 overflow-hidden border-cyan-300/30 p-8 md:grid-cols-[1fr_auto] md:items-center md:p-12">
                <div><p class="gs-eyebrow">Specialized assessment tool</p><h2 class="mt-3 text-3xl font-bold tracking-tight md:text-5xl">Evaluate AI Readiness</h2><p class="mt-4 max-w-3xl text-lg text-slate-300">When AI is a plausible option, use this focused tool to examine workflow clarity, data, ownership, economics, and risk before selecting a pilot.</p><x-glow-button class="mt-7" :href="route('assessment')">Take the assessment</x-glow-button></div>
                <div class="relative mx-auto flex h-48 w-48 items-center justify-center rounded-full bg-[conic-gradient(from_220deg,#5ee7f7_0_62%,rgb(94_231_247/.08)_62%)] p-2 shadow-[0_0_55px_rgb(34_211_238/.12)]" role="img" aria-label="Readiness assessment gauge illustration"><div class="flex h-full w-full flex-col items-center justify-center rounded-full bg-[#06101e]"><span class="text-4xl font-bold text-cyan-200">4</span><span class="mt-1 text-xs uppercase tracking-[.2em] text-slate-400">dimensions</span></div></div>
            </div>
        </section>
    @endif

    @foreach([['Engineering insights','Latest articles','Practical writing on software systems, applied AI, and specification-driven development.','articles'], ['News recaps and explainers','Latest videos',"Weekly AI and software news recaps, plus short explainers on what I'm studying.",'videos']] as [$eyebrow,$heading,$description,$type])
        <section class="gs-shell py-14 md:py-20">
            <x-section-heading :eyebrow="$eyebrow" :title="$heading" :description="$description" />
            <div class="mt-8 grid gap-5 md:grid-cols-3">
                @if($type === 'articles')
                    @forelse($articles as $article)<x-feature-card :title="$article->title" :description="$article->excerpt" :href="route('articles.show',$article)" linkText="Read" />@empty<x-card><h3 class="text-xl font-semibold">No articles yet.</h3><p class="mt-2 text-slate-300">Engineering articles will appear here as I publish them.</p></x-card>@endforelse
                @else
                    @forelse($videos as $video)<x-card><p class="gs-eyebrow">Video · <time datetime="{{ $video->display_date->toDateString() }}">{{ $video->display_date->format('M j, Y') }}</time></p><h3 class="mt-3 text-xl font-semibold">{{ $video->title }}</h3><p class="mt-2 text-slate-300">{{ $video->description }}</p><a class="gs-link gs-focus mt-5 inline-block rounded-sm" href="{{ $video->url }}">Watch <span aria-hidden="true">→</span></a></x-card>@empty<x-card><h3 class="text-xl font-semibold">No videos yet.</h3><p class="mt-2 text-slate-300">Videos will appear here as I publish them.</p></x-card>@endforelse
                @endif
            </div>
        </section>
    @endforeach

    <section class="gs-shell gs-section pb-8">
        <div class="gs-panel overflow-hidden border-cyan-300/30 px-7 py-14 text-center md:px-12 md:py-20">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_100%,rgb(34_211_238/.16),transparent_46%)]" aria-hidden="true"></div>
            <div class="relative">
                <h2 class="mx-auto max-w-3xl text-3xl font-bold tracking-tight md:text-5xl">Follow along</h2>
                <p class="mx-auto mt-5 max-w-2xl text-lg text-slate-300">New videos every week on YouTube, and articles as I go. If you're hiring for AI engineering, I'd be glad to hear from you.</p>
                <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                    <x-glow-button href="https://www.youtube.com/@GarciaSystems" target="_blank" rel="noopener noreferrer">YouTube</x-glow-button>
                    <x-glow-button :href="route('contact')" variant="secondary">Contact</x-glow-button>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
