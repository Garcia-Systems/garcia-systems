@php
    $services = [
        ['name' => 'Free 30-minute consultation', 'rate' => 'Free'],
        ['name' => 'Custom development and fixes', 'rate' => '$75/hour'],
        ['name' => 'Small business website', 'rate' => 'from $1,500'],
        ['name' => 'Workflow automation (forms, spreadsheets, emails)', 'rate' => 'from $500'],
        ['name' => 'Monthly care plan (updates, backups, small changes)', 'rate' => '$100/month'],
    ];
@endphp

<x-layouts.app title="Work with me" page-description="Custom software, websites and workflow automation for Williamsburg-area businesses, from David Garcia of Garcia Systems LLC. Free 30-minute consultation.">
    <section class="mx-auto max-w-3xl px-6 py-16">
        <h1 class="text-4xl font-bold text-white md:text-6xl">Work with me</h1>
        <p class="mt-6 text-lg text-slate-300">For more than 10 years I built software for national and international headquarters, including federal health-research systems, public-health planning and eCommerce. Now I bring that same experience to Williamsburg-area businesses: custom software and automation built to the standards of large organizations, at a scale and price that fit a small one. Currently earning certifications in PyTorch and MCP (AI agents). <span lang="es">Se habla español.</span></p>

        <h2 class="mt-14 text-2xl font-bold text-white md:text-3xl">Services and rates</h2>
        <ul class="gs-panel mt-6 divide-y divide-cyan-100/10 px-6 text-lg">
            @foreach($services as $service)
                <li class="flex flex-col gap-1 py-4 sm:flex-row sm:items-baseline sm:justify-between sm:gap-6">
                    <span class="text-slate-100">{{ $service['name'] }}</span>
                    <span class="font-semibold text-cyan-200 sm:shrink-0 sm:text-right">{{ $service['rate'] }}</span>
                </li>
            @endforeach
        </ul>

        <h2 class="mt-14 text-2xl font-bold text-white md:text-3xl">Availability</h2>
        <p class="mt-6 text-lg text-slate-300">Weekday evenings and Saturdays, by appointment. Williamsburg area and remote.</p>

        <x-glow-button class="mt-10" :href="route('contact')">Book a free consultation <span aria-hidden="true">→</span></x-glow-button>
    </section>
</x-layouts.app>
