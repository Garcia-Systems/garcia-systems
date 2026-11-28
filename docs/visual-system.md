# Garcia Systems visual system

The Phase 1 foundation lives in `resources/css/app.css`. The `--gs-*` custom properties define the dark surfaces, text hierarchy, cyan/blue/violet accents, borders, radii, shadows, and transition timing. Shared `.gs-*` component classes provide shells, section rhythm, glass panels, cards, buttons, links, focus treatment, and reduced-motion-safe reveals. Blade components should use these patterns instead of introducing page-specific equivalents.

The homepage hero's `<x-journey-visual>` is a Three.js learning path from back-end skills to AI engineering (`resources/js/visualizations/hero-journey.js`, loaded lazily). The Blade component is the single source for the steps, the static SVG fallback shown without WebGL, the labels, and the accessible caption. The "You are here" marker follows the first `config('garcia.where_i_am_now')` item with a `stage`. With `prefers-reduced-motion` the scene renders one static frame.
