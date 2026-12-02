@csrf
@php($inputClass = 'admin-control w-full')
<div class="grid gap-4">
    <label>Title<input class="{{ $inputClass }}" name="title" value="{{ old('title',$video->title) }}" required></label>
    <label>Slug<input class="{{ $inputClass }}" name="slug" value="{{ old('slug',$video->slug) }}"></label>
    <label>Series<select class="{{ $inputClass }}" name="series"><option value="">None (only on the All videos page)</option>@foreach($seriesOptions as $value => $label)<option value="{{ $value }}" @selected(old('series',$video->series)===$value)>{{ $label }}</option>@endforeach</select><span class="mt-1 block text-sm text-slate-400">Which of the three video pages this video appears on.</span></label>
    <label>YouTube URL<input class="{{ $inputClass }}" name="youtube_url" value="{{ old('youtube_url',$video->url) }}" required></label>
    <label>Published on<input class="{{ $inputClass }}" type="date" name="published_on" value="{{ old('published_on', $video->published_on?->toDateString()) }}"><span class="mt-1 block text-sm text-slate-400">The date the video went up on YouTube. Leave blank to show the date it was added here.</span></label>
    <label>Description<textarea class="{{ $inputClass }}" name="description" required>{{ old('description',$video->description) }}</textarea></label>
    <label>Transcript<textarea class="{{ $inputClass }} min-h-48" name="transcript">{{ old('transcript',$video->transcript) }}</textarea></label>
    <label>Related article<select class="{{ $inputClass }}" name="article_id"><option value="">None</option>@foreach($articles as $article)<option value="{{ $article->id }}" @selected(old('article_id',$video->article_id)==$article->id)>{{ $article->title }}</option>@endforeach</select></label>
    <label><input type="checkbox" name="is_published" value="1" @checked(old('is_published',$video->is_published))> Published</label>
    <button class="rounded bg-cyan-400 px-4 py-2 font-bold text-slate-950">Save video</button>
</div>
