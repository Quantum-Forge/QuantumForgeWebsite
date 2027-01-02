<?php

namespace App\Support;

use Illuminate\Http\Request;

class AgentSite
{
    public static function baseUrl(): string
    {
        return rtrim(config('app.url'), '/');
    }

    /**
     * @return list<array{path: string, title: string, description: string}>
     */
    public static function keyPages(): array
    {
        return [
            ['path' => '/', 'title' => 'Beranda', 'description' => 'Layanan software house Makassar: web, mobile, UI/UX, dan konsultasi IT.'],
            ['path' => '/about', 'title' => 'Tentang Kami', 'description' => 'Profil Quantum Forge sebagai software house di Indonesia.'],
            ['path' => '/contact', 'title' => 'Kontak', 'description' => 'Alamat kantor, email, WhatsApp, dan formulir kontak.'],
            ['path' => '/articles', 'title' => 'Artikel', 'description' => 'Artikel dan wawasan teknologi dari Quantum Forge.'],
            ['path' => '/portfolio', 'title' => 'Portfolio', 'description' => 'Proyek web dan mobile yang telah dikerjakan.'],
            ['path' => '/mobile-app', 'title' => 'Mobile App', 'description' => 'Layanan pengembangan aplikasi mobile.'],
            ['path' => '/web-app', 'title' => 'Web App', 'description' => 'Layanan pengembangan aplikasi web.'],
            ['path' => '/terms', 'title' => 'Syarat & Ketentuan', 'description' => 'Ketentuan penggunaan situs dan layanan.'],
            ['path' => '/privacy', 'title' => 'Kebijakan Privasi', 'description' => 'Cara kami menangani data pengunjung dan klien.'],
        ];
    }

    public static function llmsTxt(): string
    {
        $org = config('agent.organization');
        $lines = [
            '# '.($org['name'] ?? 'Quantum Forge'),
            '',
            ($org['description'] ?? '').' Domain publik: '.self::baseUrl().'.',
            '',
            '## Halaman utama',
            '',
        ];

        foreach (self::keyPages() as $page) {
            $lines[] = '- ['.$page['title'].']('.self::baseUrl().$page['path'].'): '.$page['description'];
        }

        $lines[] = '';
        $lines[] = '## Sumber mesin';
        $lines[] = '';
        $lines[] = '- [Peta situs XML]('.self::baseUrl().'/sitemap.xml)';
        $lines[] = '- [robots.txt]('.self::baseUrl().'/robots.txt)';
        $lines[] = '- [MCP server card]('.self::baseUrl().'/.well-known/mcp/server-card.json)';
        $lines[] = '- [MCP endpoint]('.config('agent.mcp.endpoint').')';
        $lines[] = '';
        $lines[] = '## Kontak';
        $lines[] = '';
        $lines[] = '- Email: '.($org['email'] ?? 'support@quantumitco.com');
        $lines[] = '- WhatsApp: +62 851 636 19 381';
        $lines[] = '';

        return implode("\n", $lines);
    }

    public static function structuredDataGraph(Request $request): array
    {
        $org = config('agent.organization');
        $address = config('agent.address');
        $geo = config('agent.geo');
        $base = self::baseUrl();
        $pageUrl = $request->url();

        $organization = [
            '@type' => 'Organization',
            '@id' => $base.'/#organization',
            'name' => $org['name'],
            'alternateName' => $org['alternate_name'] ?? null,
            'url' => $org['url'],
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $org['logo'],
            ],
            'email' => $org['email'],
            'telephone' => $org['telephone'],
            'description' => $org['description'],
            'sameAs' => config('agent.same_as', []),
        ];

        $localBusiness = [
            '@type' => 'LocalBusiness',
            '@id' => $base.'/#localbusiness',
            'name' => $org['name'],
            'url' => $org['url'],
            'image' => $org['logo'],
            'telephone' => $org['telephone'],
            'email' => $org['email'],
            'description' => $org['description'],
            'sameAs' => config('agent.same_as', []),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $address['street'],
                'addressLocality' => $address['locality'],
                'addressRegion' => $address['region'],
                'postalCode' => $address['postal_code'],
                'addressCountry' => $address['country'],
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => $geo['latitude'],
                'longitude' => $geo['longitude'],
            ],
            'parentOrganization' => ['@id' => $base.'/#organization'],
        ];

        $website = [
            '@type' => 'WebSite',
            '@id' => $base.'/#website',
            'url' => $base.'/',
            'name' => $org['name'],
            'description' => $org['description'],
            'publisher' => ['@id' => $base.'/#organization'],
            'inLanguage' => 'id-ID',
        ];

        $webPage = [
            '@type' => 'WebPage',
            '@id' => $pageUrl.'#webpage',
            'url' => $pageUrl,
            'name' => self::pageTitle($request),
            'description' => $org['description'],
            'isPartOf' => ['@id' => $base.'/#website'],
            'about' => ['@id' => $base.'/#organization'],
            'inLanguage' => 'id-ID',
        ];

        return [
            '@context' => 'https://schema.org',
            '@graph' => array_values(array_filter([
                $organization,
                $localBusiness,
                $website,
                $webPage,
            ])),
        ];
    }

    public static function mcpServerCard(): array
    {
        $mcp = config('agent.mcp');

        return [
            '$schema' => 'https://static.modelcontextprotocol.io/schemas/v1/server-card.schema.json',
            'name' => $mcp['name'],
            'title' => $mcp['title'],
            'description' => $mcp['description'],
            'version' => $mcp['version'],
            'websiteUrl' => self::baseUrl().'/',
            'remotes' => [
                [
                    'type' => 'streamable-http',
                    'url' => $mcp['endpoint'],
                    'supportedProtocolVersions' => [
                        '2025-11-25',
                        '2025-06-18',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function mcpTools(): array
    {
        return [
            [
                'name' => 'get_site_summary',
                'description' => 'Summary of Quantum Forge services, contact, and key page URLs.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => (object) [],
                    'additionalProperties' => false,
                ],
            ],
            [
                'name' => 'list_key_pages',
                'description' => 'List canonical URLs for main pages on quantumitco.com.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => (object) [],
                    'additionalProperties' => false,
                ],
            ],
        ];
    }

    public static function markdownForRequest(Request $request): ?string
    {
        if (! in_array($request->method(), ['GET', 'HEAD'], true)) {
            return null;
        }

        $path = '/'.ltrim($request->path(), '/');
        if ($path === '/') {
            $path = '/';
        }

        foreach (self::keyPages() as $page) {
            if ($page['path'] === $path) {
                return self::markdownForPage($page);
            }
        }

        if ($request->routeIs('home')) {
            return self::markdownForPage(self::keyPages()[0]);
        }

        return null;
    }

    /**
     * @param  array{path: string, title: string, description: string}  $page
     */
    private static function markdownForPage(array $page): string
    {
        $org = config('agent.organization');
        $lines = [
            '# '.$page['title'],
            '',
            $page['description'],
            '',
            '**'.($org['name'] ?? 'Quantum Forge').'** — '.($org['description'] ?? ''),
            '',
            'URL: '.self::baseUrl().$page['path'],
            '',
            '## Kontak',
            '',
            '- Email: '.($org['email'] ?? ''),
            '- Telepon / WhatsApp: '.($org['telephone'] ?? ''),
            '',
            '## Halaman terkait',
            '',
        ];

        foreach (self::keyPages() as $related) {
            if ($related['path'] === $page['path']) {
                continue;
            }
            $lines[] = '- ['.$related['title'].']('.self::baseUrl().$related['path'].')';
        }

        $lines[] = '';
        $lines[] = 'Dokumen mesin: [llms.txt]('.self::baseUrl().'/llms.txt) · [sitemap]('.self::baseUrl().'/sitemap.xml)';
        $lines[] = '';

        return implode("\n", $lines);
    }

    private static function pageTitle(Request $request): string
    {
        if ($request->routeIs('home')) {
            return 'Quantum Forge — Software House Makassar';
        }

        $path = $request->path();
        foreach (self::keyPages() as $page) {
            if (ltrim($page['path'], '/') === $path || ($path === '/' && $page['path'] === '/')) {
                return $page['title'].' | Quantum Forge';
            }
        }

        return 'Quantum Forge';
    }
}