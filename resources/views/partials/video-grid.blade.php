{{-- The video cards and pagination shared by /videos and the three series pages. --}}
<div class="mt-8 grid gap-5 md:grid-cols-3">
    @forelse($videos as $video)
        <x-card class="overflow-hidden p-0">
            @if($video->embed_url)
                <div class="video-embed rounded-b-none">
                    <iframe src="{{ $video->embed_url }}" title="{{ $video->title }} video player" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                </div>
            @elseif($video->display_thumbnail_url)
                <img class="h-40 w-full object-cover" src="{{ $video->display_thumbnail_url }}" alt="Thumbnail for {{ $video->title }}">
            @endif
            <div class="p-6">
                <p class="text-sm text-slate-400"><time datetime="{{ $video->display_date->toDateString() }}">{{ $video->display_date->format('M j, Y') }}</time></p>
                <h2 class="mt-2 text-xl font-semibold">{{ $video->title }}</h2>
                <p class="mt-3 text-slate-300">{{ $video->description }}</p>
                <a class="mt-5 inline-flex font-semibold text-cyan-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300" href="{{ $video->watch_url }}" target="_blank" rel="noopener noreferrer">Watch on YouTube →</a>
            </div>
        </x-card>
    @empty
        <x-card class="md:col-span-3">
            <h2 class="text-xl font-semibold">No videos yet.</h2>
            <p class="mt-3 text-slate-300">Videos will appear here as I publish them.</p>
        </x-card>
    @endforelse
</div>
@if($videos->hasPages())
    <div class="mt-8">{{ $videos->links() }}</div>
@endif
