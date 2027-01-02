<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Portfolio;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_returns_xml_with_core_urls(): void
    {
        Article::query()->create([
            'title' => 'Artikel Sitemap',
            'slug' => 'artikel-sitemap-test',
            'content' => 'Isi artikel.',
            'published_at' => now()->subDay(),
        ]);

        Portfolio::query()->create([
            'title' => 'Proyek Sitemap',
            'slug' => 'proyek-sitemap-test',
            'date' => now()->toDateString(),
            'clients' => 'Klien Test',
            'kota' => 'Makassar',
            'description_proyek' => 'Deskripsi.',
            'heading' => 'Heading',
            'description2' => 'Detail.',
            'is_active' => true,
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $body = $response->getContent();
        $this->assertStringContainsString('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', $body);
        $this->assertStringContainsString(route('home'), $body);
        $this->assertStringContainsString(route('articles'), $body);
        $this->assertStringContainsString(route('portfolio'), $body);
        $this->assertStringContainsString(route('articles.details', 'artikel-sitemap-test'), $body);
        $this->assertStringContainsString(route('portfolio.details', 'proyek-sitemap-test'), $body);
    }
}