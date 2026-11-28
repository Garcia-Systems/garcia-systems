{{-- The items come from config/garcia.php ('where_i_am_now'). Edit them there. --}}
@props(['stacked' => false])

<ul {{ $attributes->class(['grid gap-4', 'md:grid-cols-3' => ! $stacked]) }}>
    @foreach(config('garcia.where_i_am_now', []) as $item)
        <li class="gs-panel gs-card p-6">
            <h3 class="text-xl font-semibold text-slate-50">{{ $item['title'] }}@if(! empty($item['author'])) <span class="font-normal text-slate-400">({{ $item['author'] }})</span>@endif</h3>
            <p class="mt-3 text-cyan-200">{{ $item['status'] }}</p>
        </li>
    @endforeach
</ul>
