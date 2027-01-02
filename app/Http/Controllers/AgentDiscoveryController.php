<?php

namespace App\Http\Controllers;

use App\Support\AgentSite;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class AgentDiscoveryController extends Controller
{
    public function llmsTxt(): Response
    {
        return response(AgentSite::llmsTxt(), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function mcpServerCard(): JsonResponse
    {
        return response()->json(AgentSite::mcpServerCard(), 200, [
            'Cache-Control' => 'public, max-age=3600',
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    public function mcp(Request $request): JsonResponse
    {
        if ($request->isMethod('get')) {
            return response()->json([
                'name' => config('agent.mcp.name'),
                'version' => config('agent.mcp.version'),
                'transport' => 'streamable-http',
                'tools' => AgentSite::mcpTools(),
            ]);
        }

        $payload = $request->json()->all();
        $id = $payload['id'] ?? null;
        $method = $payload['method'] ?? '';

        return match ($method) {
            'initialize' => $this->jsonRpcResult($id, [
                'protocolVersion' => '2025-06-18',
                'capabilities' => [
                    'tools' => (object) [],
                ],
                'serverInfo' => [
                    'name' => config('agent.mcp.name'),
                    'version' => config('agent.mcp.version'),
                ],
            ]),
            'tools/list' => $this->jsonRpcResult($id, [
                'tools' => AgentSite::mcpTools(),
            ]),
            'tools/call' => $this->handleToolCall($id, $payload['params'] ?? []),
            default => $this->jsonRpcError($id, -32601, 'Method not found'),
        };
    }

    /**
     * @param  array<string, mixed>  $params
     */
    private function handleToolCall(mixed $id, array $params): JsonResponse
    {
        $name = $params['name'] ?? '';

        $content = match ($name) {
            'get_site_summary' => [
                'type' => 'text',
                'text' => json_encode([
                    'organization' => config('agent.organization'),
                    'address' => config('agent.address'),
                    'key_pages' => AgentSite::keyPages(),
                    'llms_txt' => AgentSite::baseUrl().'/llms.txt',
                ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT),
            ],
            'list_key_pages' => [
                'type' => 'text',
                'text' => json_encode(AgentSite::keyPages(), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT),
            ],
            default => null,
        };

        if ($content === null) {
            return $this->jsonRpcError($id, -32602, 'Unknown tool');
        }

        return $this->jsonRpcResult($id, [
            'content' => [$content],
            'isError' => false,
        ]);
    }

    private function jsonRpcResult(mixed $id, array $result): JsonResponse
    {
        return response()->json([
            'jsonrpc' => '2.0',
            'id' => $id,
            'result' => $result,
        ]);
    }

    private function jsonRpcError(mixed $id, int $code, string $message): JsonResponse
    {
        return response()->json([
            'jsonrpc' => '2.0',
            'id' => $id,
            'error' => [
                'code' => $code,
                'message' => $message,
            ],
        ]);
    }

    public static function wantsMarkdown(Request $request): bool
    {
        $accept = $request->header('Accept', '');
        if ($accept === '') {
            return false;
        }

        foreach (explode(',', $accept) as $part) {
            $part = trim(Str::before($part, ';'));
            if (strcasecmp($part, 'text/markdown') === 0 || strcasecmp($part, 'text/x-markdown') === 0) {
                return true;
            }
        }

        return false;
    }
}