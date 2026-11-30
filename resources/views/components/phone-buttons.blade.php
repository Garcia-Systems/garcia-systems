@php($phone = config('garcia.phone'))

<x-glow-button variant="secondary" href="tel:{{ $phone['e164'] }}" aria-label="Call {{ $phone['display'] }}">Call</x-glow-button>
<x-glow-button variant="secondary" href="sms:{{ $phone['e164'] }}" aria-label="Text {{ $phone['display'] }}">Text</x-glow-button>
