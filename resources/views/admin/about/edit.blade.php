<x-admin.layout heading="Edit About page">
    <form method="post" action="{{ route('admin.about.update') }}">
        @csrf
        @method('put')
        @php($inputClass = 'admin-control w-full')
        <div class="grid gap-4">
            <label>Title<input class="{{ $inputClass }}" name="title" value="{{ old('title', $page->title) }}" required></label>
            <label>Intro<textarea class="{{ $inputClass }}" name="intro" rows="3" required>{{ old('intro', $page->intro) }}</textarea><span class="mt-1 block text-sm text-slate-300">One or two sentences, shown under the title. Plain text.</span></label>
            <label>Body<textarea class="{{ $inputClass }} min-h-[36rem] font-mono text-sm" name="body" required>{{ old('body', $page->body) }}</textarea><span class="mt-1 block text-sm text-slate-300">Markdown: <code>## Heading</code> starts a section, <code>**bold**</code>, <code>[text](https://example.com)</code>, and <code>1.</code> or <code>-</code> for lists. A line with only <code>{{ \App\Models\AboutPage::WHERE_I_AM_NOW_TOKEN }}</code> shows the "Where I am now" cards.</span></label>
            <label>SEO title<input class="{{ $inputClass }}" name="seo_title" value="{{ old('seo_title', $page->seo_title) }}"><span class="mt-1 block text-sm text-slate-300">Optional. The browser tab and search result title; defaults to the title.</span></label>
            <label>SEO description<textarea class="{{ $inputClass }}" name="seo_description">{{ old('seo_description', $page->seo_description) }}</textarea><span class="mt-1 block text-sm text-slate-300">Optional. Defaults to the intro.</span></label>
            <div class="flex flex-wrap items-center gap-4">
                <button class="rounded bg-cyan-400 px-4 py-2 font-bold text-slate-950">Save About page</button>
                <a class="text-cyan-300 underline" href="{{ route('about') }}" target="_blank" rel="noopener">View the public page</a>
            </div>
        </div>
    </form>
</x-admin.layout>
