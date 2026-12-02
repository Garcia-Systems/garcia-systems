{{-- One of the three video series pages. Titles, intros and SEO text live in config/garcia.php ('video_series'). --}}
<x-layouts.app :title="$series['title']" :page-title="$series['seo_title']" :page-description="$series['seo_description']" :canonical-url="$videos->currentPage() > 1 ? route($slug, ['page' => $videos->currentPage()]) : route($slug)">
    <section class="mx-auto max-w-6xl px-6 py-16 md:py-20">
        <div class="max-w-3xl">
            <h1 class="text-3xl font-bold tracking-[-0.025em] text-slate-50 md:text-5xl">{{ $series['title'] }}</h1>
            <p class="mt-4 text-lg text-slate-300">{{ $series['intro'] }}</p>
        </div>

        @include('partials.video-grid')
    </section>
</x-layouts.app>
