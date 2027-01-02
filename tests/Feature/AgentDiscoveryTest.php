<?php

namespace Tests\Feature;

use Tests\TestCase;

class AgentDiscoveryTest extends TestCase
{
    public function test_llms_txt_is_served(): void
    {
        $response = $this->get('/llms.txt');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->assertSee('# Quantum Forge', false);
        $response->assertSee('/sitemap.xml', false);
    }

    public function test_mcp_server_card_is_served(): void
    {
        $response = $this->get('/.well-known/mcp/server-card.json');

        $response->assertOk();
        $response->assertJsonStructure([
            'name',
            'version',
            'remotes' => [
                ['url', 'type'],
            ],
        ]);
    }

    public function test_homepage_markdown_negotiation(): void
    {
        $response = $this->call('GET', '/', [], [], [], [
            'HTTP_ACCEPT' => 'text/markdown',
        ]);

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/markdown; charset=utf-8');
        $this->assertStringContainsString('# Beranda', $response->getContent());
    }

    public function test_structured_data_graph_includes_organization_and_same_as(): void
    {
        $graph = \App\Support\AgentSite::structuredDataGraph(request());
        $encoded = json_encode($graph);

        $this->assertStringContainsString('Organization', $encoded);
        $this->assertStringContainsString('LocalBusiness', $encoded);
        $this->assertStringContainsString('WebSite', $encoded);
        $this->assertStringContainsString('quantumitco', $encoded);
    }

    public function test_robots_has_content_signal(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk();
        $response->assertSee('Content-Signal:', false);
    }
}