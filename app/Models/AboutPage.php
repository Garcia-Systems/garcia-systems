<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use League\CommonMark\Extension\ExternalLink\ExternalLinkExtension;

/**
 * The single editable record behind /about. Edit it at /admin/about.
 */
class AboutPage extends Model
{
    /** A line holding only this token is replaced by the "Where I am now" cards (config/garcia.php). */
    public const WHERE_I_AM_NOW_TOKEN = '[[where-i-am-now]]';

    protected $fillable = ['title', 'intro', 'body', 'seo_title', 'seo_description'];

    public static function current(): self
    {
        return static::query()->oldest('id')->first()
            ?? static::create(['title' => 'About', 'intro' => '', 'body' => '']);
    }

    /**
     * The body split into rendered Markdown and the places where the
     * "Where I am now" cards go.
     *
     * @return list<array{type: 'html'|'where-i-am-now', html?: string}>
     */
    public function bodySegments(): array
    {
        $parts = preg_split('/^[ \t]*'.preg_quote(self::WHERE_I_AM_NOW_TOKEN, '/').'[ \t]*$/m', (string) $this->body);
        $segments = [];

        foreach ($parts as $index => $markdown) {
            if ($index > 0) {
                $segments[] = ['type' => 'where-i-am-now'];
            }

            if (trim($markdown) !== '') {
                $segments[] = ['type' => 'html', 'html' => self::markdown($markdown)];
            }
        }

        return $segments;
    }

    /**
     * Only signed-in admins write this content, so inline HTML is allowed.
     * Links to other sites open in a new tab.
     */
    private static function markdown(string $markdown): string
    {
        return Str::markdown($markdown, [
            'html_input' => 'allow',
            'external_link' => [
                'internal_hosts' => array_values(array_filter([
                    parse_url((string) config('app.url'), PHP_URL_HOST),
                    request()->getHost(),
                ])),
                'open_in_new_window' => true,
                'nofollow' => '',
                'noopener' => 'external',
                'noreferrer' => 'external',
            ],
        ], [new ExternalLinkExtension]);
    }
}
