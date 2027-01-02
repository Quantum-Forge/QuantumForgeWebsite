<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Portfolio;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = array_merge(
            $this->staticUrls(),
            $this->articleUrls(),
            $this->portfolioUrls(),
        );

        $xml = $this->buildXml($urls);

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function robots(): Response
    {
        $base = rtrim(config('app.url'), '/');
        $signal = config('agent.content_signal', 'search=yes, ai-train=no');

        $body = implode("\n", [
            '# As a condition of accessing this website, you agree to abide by the following content signals:',
            '# (a) If a content-signal = yes, you may collect content for the corresponding use.',
            '# (b) If a content-signal = no, you may not collect content for the corresponding use.',
            '# search: search indexing; ai-input: RAG/grounding; ai-train: model training.',
            '',
            'User-agent: *',
            'Content-Signal: '.$signal,
            'Disallow:',
            '',
            'Sitemap: '.$base.'/sitemap.xml',
            '',
        ]);

        return response($body, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    /**
     * @return list<array{loc: string, lastmod: ?Carbon, changefreq: string, priority: string}>
     */
    private function staticUrls(): array
    {
        $now = now();

        return [
            $this->entry(route('home'), $now, 'weekly', '1.0'),
            $this->entry(route('articles'), $now, 'daily', '0.9'),
            $this->entry(route('portfolio'), $now, 'weekly', '0.9'),
            $this->entry(route('about'), $now, 'monthly', '0.6'),
            $this->entry(route('contact'), $now, 'monthly', '0.6'),
            $this->entry(route('section.blog.mobile_app'), $now, 'monthly', '0.6'),
            $this->entry(route('section.blog.web_app'), $now, 'monthly', '0.6'),
            $this->entry(route('terms'), $now, 'yearly', '0.3'),
            $this->entry(route('privacy'), $now, 'yearly', '0.3'),
        ];
    }

    /**
     * @return list<array{loc: string, lastmod: ?Carbon, changefreq: string, priority: string}>
     */
    private function articleUrls(): array
    {
        return Article::query()
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->get(['slug', 'updated_at', 'published_at'])
            ->map(fn (Article $article) => $this->entry(
                route('articles.details', $article->slug),
                $article->updated_at ?? $article->published_at,
                'monthly',
                '0.7',
            ))
            ->all();
    }

    /**
     * @return list<array{loc: string, lastmod: ?Carbon, changefreq: string, priority: string}>
     */
    private function portfolioUrls(): array
    {
        return Portfolio::query()
            ->active()
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get(['slug', 'updated_at', 'date'])
            ->map(fn (Portfolio $portfolio) => $this->entry(
                route('portfolio.details', $portfolio->slug),
                $portfolio->updated_at ?? Carbon::parse($portfolio->date),
                'monthly',
                '0.7',
            ))
            ->all();
    }

    /**
     * @return array{loc: string, lastmod: ?Carbon, changefreq: string, priority: string}
     */
    private function entry(string $loc, ?Carbon $lastmod, string $changefreq, string $priority): array
    {
        return [
            'loc' => $loc,
            'lastmod' => $lastmod,
            'changefreq' => $changefreq,
            'priority' => $priority,
        ];
    }

    /**
     * @param  list<array{loc: string, lastmod: ?Carbon, changefreq: string, priority: string}>  $urls
     */
    private function buildXml(array $urls): string
    {
        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($urls as $url) {
            $lines[] = '  <url>';
            $lines[] = '    <loc>'.e($url['loc']).'</loc>';
            if ($url['lastmod'] instanceof Carbon) {
                $lines[] = '    <lastmod>'.$url['lastmod']->utc()->toAtomString().'</lastmod>';
            }
            $lines[] = '    <changefreq>'.e($url['changefreq']).'</changefreq>';
            $lines[] = '    <priority>'.e($url['priority']).'</priority>';
            $lines[] = '  </url>';
        }

        $lines[] = '</urlset>';

        return implode("\n", $lines)."\n";
    }
}