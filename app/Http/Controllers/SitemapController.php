<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Video;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function sitemap(): Response
    {
        $articles = Article::published()
            ->where(fn ($query) => $query->whereNull('external_url')->orWhere('external_url', ''))
            ->latest('published_at')
            ->get(['slug', 'published_at', 'updated_at']);

        $latestArticle = Article::published()->max('updated_at');
        $latestVideo = Video::published()->max('updated_at');

        $urls = collect([
            ['loc' => route('home'), 'lastmod' => max($latestArticle, $latestVideo)],
            ['loc' => route('about'), 'lastmod' => null],
            ['loc' => route('articles.index'), 'lastmod' => $latestArticle],
            ['loc' => route('videos'), 'lastmod' => $latestVideo],
            ...collect(config('garcia.video_series', []))->keys()->map(fn (string $slug) => [
                'loc' => route($slug),
                'lastmod' => Video::published()->inSeries($slug)->max('updated_at'),
            ])->all(),
            ['loc' => route('contact'), 'lastmod' => null],
            ['loc' => route('privacy'), 'lastmod' => null],
        ]);

        if (config('garcia.services_enabled')) {
            $urls->push(['loc' => route('work-with-me'), 'lastmod' => null]);
        }

        if (config('garcia.features.opportunity_atlas')) {
            $urls->push(['loc' => route('atlas'), 'lastmod' => null]);
        }

        if (config('garcia.features.ai_assessment')) {
            $urls->push(['loc' => route('assessment'), 'lastmod' => null]);
        }

        foreach ($articles as $article) {
            $urls->push(['loc' => route('articles.show', $article), 'lastmod' => $article->updated_at ?? $article->published_at]);
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($urls as $url) {
            $xml .= '  <url><loc>'.e($url['loc']).'</loc>';

            if ($url['lastmod']) {
                $xml .= '<lastmod>'.\Illuminate\Support\Carbon::parse($url['lastmod'])->toDateString().'</lastmod>';
            }

            $xml .= '</url>'."\n";
        }

        return response($xml.'</urlset>'."\n", 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        return response("User-agent: *\nDisallow:\n\nSitemap: ".route('sitemap')."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
