{{-- Content comes from the About page record. Edit it at /admin/about. --}}
<x-layouts.app :title="$page->title" :page-title="$page->seo_title ?: null" :page-description="$page->seo_description ?: $page->intro">
    <section class="mx-auto max-w-3xl px-6 py-16">
        <h1 class="text-4xl font-bold text-white md:text-6xl">{{ $page->title }}</h1>
        <p class="mt-6 text-lg text-slate-300">{{ $page->intro }}</p>
        @foreach($page->bodySegments() as $segment)
            @if($segment['type'] === 'where-i-am-now')
                <x-where-i-am-now class="mt-6" stacked />
            @else
                <div class="gs-about-body">{!! $segment['html'] !!}</div>
            @endif
        @endforeach
    </section>
</x-layouts.app>
