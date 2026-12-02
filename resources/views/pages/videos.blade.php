<x-layouts.app title="Videos" :canonical-url="$videos->currentPage() > 1 ? route('videos', ['page' => $videos->currentPage()]) : route('videos')" page-description="Weekly AI and software news recaps, plus short explainers on what I'm studying: machine learning, distributed systems, and digital banking.">
    <section class="mx-auto max-w-6xl px-6 py-16 md:py-20">
        <x-section-heading eyebrow="Videos" title="Weekly news recaps and short explainers." description="Weekly AI and software news recaps (The Batch, This Week in Laravel, and the Garcia Systems Weekly Update), plus short explainers on what I'm studying: machine learning, distributed systems, and digital banking. New videos go up on my YouTube channel, @GarciaSystems." />

        @include('partials.video-grid')
    </section>
</x-layouts.app>
