<x-layouts.app title="Contact" page-description="Get in touch with David Garcia about software engineering, AI engineering, or anything on Garcia Systems.">
    <section class="mx-auto max-w-3xl px-6 py-16">
        <h1 class="text-4xl font-bold">Contact</h1>
        @if(config('garcia.services_enabled'))
            <p class="mt-4 text-slate-300"><strong class="font-semibold text-white">Business owner?</strong> Tell me a little about your project and I'll set up a free 30-minute consultation.</p>
        @endif
        <p class="mt-4 text-slate-300">If you're on a similar path into AI, have a question about one of the articles or videos, or are hiring for an AI engineering role, I'd be glad to hear from you. Messages come straight to me.</p>

        @if(config('garcia.services_enabled'))
            <div class="mt-6 flex flex-wrap items-center gap-3">
                <p class="text-slate-300">Prefer the phone? <span class="whitespace-nowrap font-semibold text-white">{{ config('garcia.phone.display') }}</span></p>
                <x-phone-buttons />
            </div>
        @endif

        @if(session('status'))
            <div class="mt-6 rounded border border-emerald-400/40 bg-emerald-500/20 p-4 text-emerald-100" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if(session('contact_error_summary') || $errors->any())
            <div class="mt-6 rounded border border-rose-400/40 bg-rose-500/20 p-4 text-rose-100" role="alert">
                <p class="font-semibold">{{ session('contact_error_summary', 'Please fix the highlighted fields and try again.') }}</p>
                @if($errors->any())
                    <ul class="mt-2 list-disc pl-5 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif

        @if($requestedService)
            <div class="mt-6 rounded border border-cyan-300/40 bg-cyan-400/10 p-4 text-cyan-50" data-requested-service>
                <p class="font-semibold">You're requesting: {{ $requestedService['name'] }} ({{ $requestedService['price'] }})</p>
                <p class="mt-1 text-sm text-slate-300">I've added it to your message below. Add anything else you'd like me to know.</p>
            </div>
        @endif

        <form class="mt-8 grid gap-4" method="post" action="{{ route('contact.submit') }}" novalidate>
            @csrf
            <div class="absolute -left-[10000px] top-auto h-px w-px overflow-hidden" aria-hidden="true">
                <label for="website">Website</label>
                <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
            </div>
            <label class="grid gap-2">Name
                <input class="rounded bg-white/10 p-3 @error('name') ring-2 ring-rose-400 @enderror" name="name" placeholder="Name" value="{{ old('name') }}" required>
                @error('name')<span class="text-sm text-rose-300">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2">Email
                <input class="rounded bg-white/10 p-3 @error('email') ring-2 ring-rose-400 @enderror" name="email" type="email" placeholder="Email" value="{{ old('email') }}" required>
                @error('email')<span class="text-sm text-rose-300">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2">Subject (optional)
                <input class="rounded bg-white/10 p-3 @error('subject') ring-2 ring-rose-400 @enderror" name="subject" placeholder="Subject" value="{{ old('subject') }}">
                @error('subject')<span class="text-sm text-rose-300">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2">Message
                <textarea class="rounded bg-white/10 p-3 @error('message') ring-2 ring-rose-400 @enderror" name="message" rows="6" placeholder="What would you like to talk about?" required>{{ old('message', $requestedService ? "I'd like to request: {$requestedService['name']} ({$requestedService['price']}).\n\n" : '') }}</textarea>
                @error('message')<span class="text-sm text-rose-300">{{ $message }}</span>@enderror
            </label>
            @if(config('services.turnstile.site_key'))
                <div
                    class="cf-turnstile"
                    data-sitekey="{{ config('services.turnstile.site_key') }}">
                </div>
            @else
                <div class="rounded border border-amber-400/40 bg-amber-500/20 p-4 text-amber-100" role="alert">
                    The contact form verification service is not configured. Please try again later.
                </div>
            @endif
            <button class="rounded bg-cyan-400 px-5 py-3 font-semibold text-slate-950">Send message</button>
            <p class="text-sm text-slate-400">Your message is stored so it can be answered. See the <a class="gs-link gs-focus rounded-sm" href="{{ route('privacy') }}">privacy policy</a>.</p>
        </form>
    </section>

    @if(config('services.turnstile.site_key'))
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
</x-layouts.app>
