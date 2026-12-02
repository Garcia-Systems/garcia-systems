<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Video extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'series',
        'url',
        'thumbnail_url',
        'description',
        'transcript',
        'article_id',
        'is_published',
        'published_on',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_on' => 'date',
        ];
    }

    public function getYoutubeVideoIdAttribute(): ?string
    {
        return self::parseYoutubeVideoId($this->url);
    }

    public function getEmbedUrlAttribute(): ?string
    {
        return $this->youtube_video_id ? 'https://www.youtube-nocookie.com/embed/'.$this->youtube_video_id : null;
    }

    public function getWatchUrlAttribute(): string
    {
        return $this->youtube_video_id ? 'https://www.youtube.com/watch?v='.$this->youtube_video_id : $this->url;
    }

    public function getDisplayThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail_url ?: ($this->youtube_video_id ? 'https://i.ytimg.com/vi/'.$this->youtube_video_id.'/hqdefault.jpg' : null);
    }

    public static function parseYoutubeVideoId(?string $url): ?string
    {
        $parts = parse_url((string) $url);
        $host = strtolower($parts['host'] ?? '');
        $path = trim($parts['path'] ?? '', '/');
        $id = null;

        if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com'], true)) {
            if ($path === 'watch') {
                parse_str($parts['query'] ?? '', $query);
                $id = $query['v'] ?? null;
            } elseif (str_starts_with($path, 'embed/') || str_starts_with($path, 'shorts/')) {
                $id = explode('/', $path)[1] ?? null;
            }
        } elseif ($host === 'youtu.be') {
            $id = explode('/', $path)[0] ?? null;
        }

        return is_string($id) && preg_match('/^[A-Za-z0-9_-]{11}$/', $id) ? $id : null;
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    /** The date shown publicly: the entered publish date, or the date the video was added. */
    public function getDisplayDateAttribute(): ?\Illuminate\Support\Carbon
    {
        return $this->published_on ?? $this->created_at;
    }

    public function scopeNewestFirst(Builder $query): Builder
    {
        return $query
            ->orderByRaw('COALESCE(published_on, created_at) DESC')
            ->orderByDesc('id');
    }

    /** The series slugs and their titles, in navigation order (config/garcia.php). */
    public static function seriesOptions(): array
    {
        return collect(config('garcia.video_series', []))->map(fn (array $series) => $series['title'])->all();
    }

    public function getSeriesTitleAttribute(): ?string
    {
        return self::seriesOptions()[$this->series] ?? null;
    }

    public function scopeInSeries(Builder $query, string $series): Builder
    {
        return $query->where('series', $series);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
