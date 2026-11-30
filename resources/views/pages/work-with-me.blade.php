<x-layouts.app title="Work with me" page-description="Websites, workflow automation and support for Williamsburg-area businesses and musicians, from David Garcia of Garcia Systems LLC. Free 30-minute consultation.">
    <section class="gs-shell py-16">
        <div class="max-w-3xl">
            <h1 class="text-4xl font-bold text-white md:text-6xl">Work with me</h1>
            <p class="mt-6 text-lg text-slate-300">For more than 10 years I built software for national and international headquarters, including federal health-research systems, public-health planning and eCommerce. Now I bring that same experience to Williamsburg-area businesses: custom software and automation built to the standards of large organizations, at a scale and price that fit a small one. Currently earning certifications in PyTorch and MCP (AI agents). <span lang="es">Se habla español.</span></p>

            <h2 class="mt-14 text-2xl font-bold text-white md:text-3xl">Services and rates</h2>
            <p class="mt-6 text-lg text-slate-300">Every website comes in English and Spanish at no extra cost.</p>
        </div>

        @foreach(config('garcia.services', []) as $group => $services)
            <h3 class="gs-eyebrow mt-10">{{ $group }}</h3>
            <ul class="mt-4 grid gap-4 sm:grid-cols-2 {{ count($services) === 4 ? 'lg:grid-cols-4' : 'lg:grid-cols-3' }}">
                @foreach($services as $slug => $service)
                    <li class="gs-panel gs-card flex h-full flex-col p-6">
                        <h4 class="text-xl font-semibold text-slate-50">{{ $service['name'] }}</h4>
                        <p class="mt-2 text-lg font-semibold text-cyan-200">{{ $service['price'] }}</p>
                        <p class="mt-3 mb-6 text-slate-300">{{ $service['description'] }}</p>
                        <x-glow-button class="mt-auto min-h-0 self-start px-4 py-2 text-sm" variant="secondary" :href="route('contact', ['service' => $slug])" aria-label="Request this: {{ $service['name'] }}">Request this <span aria-hidden="true">→</span></x-glow-button>
                    </li>
                @endforeach
            </ul>
        @endforeach

        <div class="max-w-3xl">
            <p class="mt-8 text-sm leading-6 text-slate-400">Prices are starting points for typical projects; your final quote is confirmed at the free consultation. 50% deposit to start, the rest on delivery. I take on a few musician projects each season.</p>

            <h2 class="mt-14 text-2xl font-bold text-white md:text-3xl">Availability</h2>
            <p class="mt-6 text-lg text-slate-300">Monday–Friday, 10 AM–3 PM, by appointment. Williamsburg area and remote.</p>

            <div class="mt-10 flex flex-wrap items-center gap-3">
                <x-glow-button :href="route('contact')">Book a free consultation <span aria-hidden="true">→</span></x-glow-button>
                <x-phone-buttons />
            </div>
        </div>
    </section>
</x-layouts.app>
