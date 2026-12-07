<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * WAMP serves this app from /gamesspot-kb/public. Absolute asset URLs on the
 * wrong host (localhost vs 127.0.0.1, port 80 vs 8080) make Firefox block
 * fonts and module scripts. A doubled base path 404s Livewire.
 */
class SameOriginUrls
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($this->collapseDoubledBasePath($request));
    }

    public function rewriteResponse(Request $request, Response $response): void
    {
        $rewritten = $this->rewriteHtmlUrls($request, $response);

        if ($rewritten !== $response) {
            $response->setContent($rewritten->getContent());
        }
    }

    private function collapseDoubledBasePath(Request $request): Request
    {
        $base = $request->getBasePath();

        if ($base === '' || $base === '/') {
            return $request;
        }

        $path = $request->getPathInfo();

        if (! str_starts_with($path, $base.'/')) {
            return $request;
        }

        $trimmed = substr($path, strlen($base)) ?: '/';
        $query = $request->getQueryString();
        $server = $request->server->all();
        $server['REQUEST_URI'] = $base.$trimmed.($query ? '?'.$query : '');

        $fixed = $request->duplicate(server: $server);
        app()->instance('request', $fixed);

        return $fixed;
    }

    private function rewriteHtmlUrls(Request $request, Response $response): Response
    {
        $content = $response->getContent();
        $type = (string) $response->headers->get('Content-Type', '');

        if (! is_string($content) || ! str_contains($type, 'text/html')) {
            return $response;
        }

        $base = $request->getBasePath();

        $content = preg_replace_callback(
            '/\b(href|src|x-load-src|data-update-uri|data-module-url)="([^"]*)"/',
            function (array $match) use ($base): string {
                $value = str_replace('\\', '/', $match[2]);

                if ($base !== '' && $base !== '/') {
                    $value = preg_replace(
                        '#^https?://[^/]+'.preg_quote($base, '#').'#',
                        $base,
                        $value
                    ) ?? $value;
                }

                return $match[1].'="'.$value.'"';
            },
            $content
        );

        if (is_string($content)) {
            $response->setContent($content);
        }

        return $response;
    }
}
