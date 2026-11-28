{{--
    Homepage hero: a 3D learning path from back-end skills to AI engineering.

    The steps below are the single source for the Three.js scene, the non-WebGL
    fallback, and the labels. The "You are here" marker is placed by the first
    config('garcia.where_i_am_now') item whose "stage" matches a step key.
--}}
@php
    // position: [x, y, z] in scene units. label: direction the label sits from its node.
    $steps = [
        ['key' => 'php', 'label' => 'PHP', 'group' => 'backend', 'position' => [-3.0, -3.0, 0.9], 'direction' => [0, 1]],
        ['key' => 'sql', 'label' => 'SQL', 'group' => 'backend', 'position' => [-0.3, -2.5, 0.2], 'direction' => [0, 1]],
        ['key' => 'laravel', 'label' => 'Laravel', 'group' => 'backend', 'position' => [2.7, -1.9, -0.5], 'direction' => [0, 1]],
        ['key' => 'numpy', 'label' => 'NumPy', 'group' => 'ml', 'position' => [1.5, -0.1, -1.0], 'direction' => [1, 0]],
        ['key' => 'scikit-learn', 'label' => 'scikit-learn', 'group' => 'ml', 'position' => [-2.2, 0.6, -0.3], 'direction' => [0, 1]],
        ['key' => 'pytorch', 'label' => 'PyTorch', 'group' => 'ai', 'position' => [0.2, 2.2, 0.2], 'direction' => [0, -1]],
        ['key' => 'agents', 'label' => 'AI agents (MCP)', 'group' => 'ai', 'position' => [2.9, 3.2, -0.6], 'direction' => [0, -1]],
    ];

    $keys = array_column($steps, 'key');
    $staged = collect(config('garcia.where_i_am_now', []))
        ->filter(fn ($item) => in_array($item['stage'] ?? null, $keys, true))
        ->values();
    $here = $staged->first();
    $hereIndex = $here ? array_search($here['stage'], $keys, true) : null;
    $alsoStudying = $staged->skip(1)->pluck('stage')->all();

    // Flat projection of the scene (camera at z = 12.8, 38° field of view) for the static fallback.
    $steps = collect($steps)->map(function ($step, $index) use ($hereIndex, $alsoStudying) {
        [$x, $y, $z] = $step['position'];
        $scale = 12.8 / (12.8 - $z) / 4.4 * 50;

        return $step + [
            'x' => round(50 + $x * $scale, 2),
            'y' => round(50 - $y * $scale, 2),
            'state' => match (true) {
                $hereIndex === null => 'done',
                $index < $hereIndex => 'done',
                $index === $hereIndex => 'current',
                in_array($step['key'], $alsoStudying, true) => 'active',
                default => 'next',
            },
        ];
    });

    // Catmull-Rom spline through the steps, as SVG cubic Béziers, split at the marker.
    $segment = function (int $from) use ($steps) {
        $point = fn (int $i) => $steps[max(0, min($steps->count() - 1, $i))];
        [$p0, $p1, $p2, $p3] = [$point($from - 1), $point($from), $point($from + 1), $point($from + 2)];

        return sprintf(
            'M%.2f %.2f C%.2f %.2f %.2f %.2f %.2f %.2f',
            $p1['x'], $p1['y'],
            $p1['x'] + ($p2['x'] - $p0['x']) / 6, $p1['y'] + ($p2['y'] - $p0['y']) / 6,
            $p2['x'] - ($p3['x'] - $p1['x']) / 6, $p2['y'] - ($p3['y'] - $p1['y']) / 6,
            $p2['x'], $p2['y'],
        );
    };
    $segments = collect(range(0, $steps->count() - 2));
    $travelled = $segments->filter(fn ($i) => $hereIndex === null || $i < $hereIndex)->map($segment)->implode(' ');
    $ahead = $segments->filter(fn ($i) => $hereIndex !== null && $i >= $hereIndex)->map($segment)->implode(' ');

    $hereStep = $hereIndex === null ? null : $steps[$hereIndex];
    $hereDetail = $here ? $here['title'].(! empty($here['author']) ? ' ('.$here['author'].')' : '').': '.$here['status'] : null;
@endphp

<figure class="gs-journey">
    <div class="gs-journey-stage" data-hero-journey @if($hereStep) data-current="{{ $hereStep['key'] }}" @endif aria-hidden="true">
        <svg class="gs-journey-fallback" data-hero-journey-fallback viewBox="0 0 100 100" focusable="false">
            @if($ahead)<path class="gs-journey-fallback-ahead" d="{{ $ahead }}" />@endif
            @if($travelled)<path class="gs-journey-fallback-travelled" d="{{ $travelled }}" />@endif
            @foreach($steps as $step)
                @if($step['state'] === 'current')
                    <circle class="gs-journey-fallback-ring" cx="{{ $step['x'] }}" cy="{{ $step['y'] }}" r="5.4" />
                @endif
                <circle class="gs-journey-fallback-node" data-group="{{ $step['group'] }}" data-state="{{ $step['state'] }}" cx="{{ $step['x'] }}" cy="{{ $step['y'] }}" r="{{ $step['state'] === 'current' ? 2.4 : 1.6 }}" />
            @endforeach
        </svg>

        <div class="gs-journey-canvas" data-hero-journey-canvas></div>

        <div class="gs-journey-labels">
            @foreach($steps as $step)
                <span
                    class="gs-journey-label"
                    data-journey-node="{{ $step['key'] }}"
                    data-group="{{ $step['group'] }}"
                    data-state="{{ $step['state'] }}"
                    data-position="{{ implode(',', $step['position']) }}"
                    data-direction="{{ implode(',', $step['direction']) }}"
                    style="--x: {{ $step['x'] }}%; --y: {{ $step['y'] }}%; --dx: {{ $step['direction'][0] }}; --dy: {{ $step['direction'][1] }};"
                >
                    @if($step['state'] === 'current')
                        <em>You are here</em>
                    @endif
                    <strong>{{ $step['label'] }}</strong>
                    @if($step['state'] === 'current')
                        <small>{{ $here['title'] }} · {{ $here['status'] }}</small>
                    @endif
                </span>
            @endforeach
        </div>
    </div>

    <figcaption class="gs-journey-caption">
        <span class="sr-only">A learning path of {{ $steps->count() }} steps, from back-end skills (PHP, SQL, Laravel) through machine learning (NumPy, scikit-learn) to PyTorch and AI agents (MCP).</span>
        @if($hereStep)
            <span class="gs-journey-caption-here">You are here:</span> {{ $hereStep['label'] }}. {{ $hereDetail }}.
        @endif
    </figcaption>
</figure>
