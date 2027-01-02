<?php

namespace App\Http\Middleware;

use App\Http\Controllers\AgentDiscoveryController;
use App\Support\AgentSite;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NegotiateAgentContent
{
    public function handle(Request $request, Closure $next): Response
    {
        if (AgentDiscoveryController::wantsMarkdown($request)) {
            $markdown = AgentSite::markdownForRequest($request);
            if ($markdown !== null) {
                $headers = [
                    'Content-Type' => 'text/markdown; charset=utf-8',
                    'Vary' => 'Accept',
                    'Cache-Control' => 'public, max-age=600',
                ];

                if ($request->routeIs('home')) {
                    $headers['Link'] = sprintf(
                        '<%s/llms.txt>; rel="alternate"; type="text/plain", <%s>; rel="alternate"; type="text/markdown"',
                        AgentSite::baseUrl(),
                        $request->url()
                    );
                }

                return response($markdown, 200, $headers);
            }
        }

        $response = $next($request);

        if ($request->routeIs('home') && $response->isSuccessful() && ! AgentDiscoveryController::wantsMarkdown($request)) {
            $response->headers->set(
                'Link',
                sprintf(
                    '<%s/llms.txt>; rel="alternate"; type="text/plain", <%s>; rel="alternate"; type="text/markdown"',
                    AgentSite::baseUrl(),
                    $request->url()
                ),
                false
            );
        }

        return $response;
    }
}