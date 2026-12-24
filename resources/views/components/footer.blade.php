<footer class="relative mt-20 border-t border-cyan-100/10 bg-[#020711]/90 before:absolute before:left-1/2 before:top-0 before:h-px before:w-1/3 before:-translate-x-1/2 before:bg-cyan-300/40 before:shadow-[0_0_24px_rgb(34_211_238/.35)]">
    <div class="mx-auto grid max-w-6xl gap-10 px-6 py-12 md:grid-cols-[1.4fr_1fr_1fr]">
        <section>
            <h2 class="text-lg font-bold text-white">Garcia Systems</h2>
            <p class="mt-4 max-w-sm text-sm leading-6 text-slate-300">
                Software engineering, applied AI, and specification-driven development.
            </p>
        </section>

        <nav aria-label="Footer navigation">
            <h2 class="text-sm font-semibold uppercase tracking-[0.22em] text-slate-200">Navigate</h2>
            <ul class="mt-4 space-y-3 text-sm text-slate-400">
                <li><a class="hover:text-cyan-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300" href="{{ route('home') }}">Home</a></li>
                @foreach(config('garcia.video_series', []) as $slug => $series)
                    <li><a class="hover:text-cyan-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300" href="{{ route($slug) }}">{{ $series['title'] }}</a></li>
                @endforeach
                <li><a class="hover:text-cyan-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300" href="{{ route('articles.index') }}">Articles</a></li>
                <li><a class="hover:text-cyan-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300" href="{{ route('about') }}">About</a></li>
                <li><a class="hover:text-cyan-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300" href="{{ route('videos') }}">All videos</a></li>
                @if(config('garcia.features.opportunity_atlas'))
                    <li><a class="hover:text-cyan-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300" href="{{ route('atlas') }}">Opportunity Atlas</a></li>
                @endif
                @if(config('garcia.features.ai_assessment'))
                    <li><a class="hover:text-cyan-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300" href="{{ route('assessment') }}">AI Readiness Assessment</a></li>
                @endif
                @if(config('garcia.services_enabled'))
                    <li><a class="hover:text-cyan-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300" href="{{ route('work-with-me') }}">Work with me</a></li>
                @endif
                <li><a class="hover:text-cyan-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300" href="{{ route('contact') }}">Contact</a></li>
                <li><a class="hover:text-cyan-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300" href="{{ route('privacy') }}">Privacy policy</a></li>
            </ul>
        </nav>

        <section>
            <h2 class="text-sm font-semibold uppercase tracking-[0.22em] text-slate-200">Social</h2>
            <ul class="mt-4 space-y-3 text-sm text-slate-400">
                <li><a class="inline-flex items-center gap-3 hover:text-cyan-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300" href="https://www.linkedin.com/in/netdavid/" target="_blank" rel="noopener noreferrer"><span class="inline-flex h-5 w-5 items-center justify-center text-sm font-bold" aria-hidden="true">in</span>LinkedIn</a></li>
                <li><a class="inline-flex items-center gap-3 hover:text-cyan-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300" href="https://www.youtube.com/@GarciaSystems" target="_blank" rel="noopener noreferrer">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M21.58 7.19a2.73 2.73 0 0 0-1.92-1.93C17.96 4.8 12 4.8 12 4.8s-5.96 0-7.66.46a2.73 2.73 0 0 0-1.92 1.93A28.55 28.55 0 0 0 2 12a28.55 28.55 0 0 0 .42 4.81 2.73 2.73 0 0 0 1.92 1.93c1.7.46 7.66.46 7.66.46s5.96 0 7.66-.46a2.73 2.73 0 0 0 1.92-1.93A28.55 28.55 0 0 0 22 12a28.55 28.55 0 0 0-.42-4.81ZM10 15.27V8.73L15.45 12 10 15.27Z" />
                    </svg>
                    YouTube
                </a></li>
                <li><a class="inline-flex items-center gap-3 hover:text-cyan-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300" href="https://substack.com/@garciasystems" target="_blank" rel="noopener noreferrer">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M5 4h14v2H5V4Zm0 4h14v2H5V8Zm0 4h14v8l-7-3.5L5 20v-8Z" />
                    </svg>
                    Substack
                </a></li>
                <li><a class="inline-flex items-center gap-3 hover:text-cyan-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300" href="https://github.com/Garcia-Systems" target="_blank" rel="noopener noreferrer">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 2C6.48 2 2 6.59 2 12.26c0 4.53 2.87 8.37 6.84 9.73.5.09.68-.22.68-.49 0-.24-.01-1.05-.01-1.91-2.78.62-3.37-1.21-3.37-1.21-.45-1.19-1.11-1.5-1.11-1.5-.91-.64.07-.62.07-.62 1 .07 1.53 1.06 1.53 1.06.89 1.57 2.34 1.12 2.91.85.09-.66.35-1.12.63-1.37-2.22-.26-4.56-1.14-4.56-5.07 0-1.12.39-2.03 1.03-2.75-.1-.26-.45-1.3.1-2.71 0 0 .84-.28 2.75 1.05A9.3 9.3 0 0 1 12 7.02a9.3 9.3 0 0 1 2.5.35c1.91-1.33 2.75-1.05 2.75-1.05.55 1.41.2 2.45.1 2.71.64.72 1.03 1.63 1.03 2.75 0 3.94-2.34 4.8-4.57 5.06.36.32.68.94.68 1.9 0 1.37-.01 2.47-.01 2.81 0 .27.18.59.69.49A10.27 10.27 0 0 0 22 12.26C22 6.59 17.52 2 12 2Z" />
                    </svg>
                    GitHub
                </a></li>
            </ul>
        </section>
    </div>

    <div class="border-t border-cyan-100/10">
        <div class="mx-auto flex max-w-6xl flex-col gap-2 px-6 py-6 text-sm md:flex-row md:items-center md:justify-between">
            <p class="text-slate-300">Garcia Systems LLC · Williamsburg, VA @if(config('garcia.services_enabled'))· <span class="whitespace-nowrap">{{ config('garcia.phone.display') }}</span> · <span class="whitespace-nowrap" lang="es">Se habla español</span>@endif</p>
            <p class="text-slate-500">© {{ date('Y') }} Garcia Systems. All rights reserved.</p>
        </div>
    </div>
</footer>
