<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Comprimeert grote HTML-pagina's. De ingebouwde PHP-server (start.bat) kapt op Windows antwoorden
 * van rond een megabyte, zoals de tijdlijn, soms af; gecomprimeerd blijven ze daar ver onder.
 */
class CompressHtml
{
    private const MIN_BYTES = 50_000;

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $content = $response->getContent();

        if (! is_string($content)
            || strlen($content) < self::MIN_BYTES
            || ! str_contains((string) $response->headers->get('Content-Type', 'text/html'), 'text/html')
            || $response->headers->has('Content-Encoding')
            || ! in_array('gzip', $request->getEncodings(), true)
            || ! function_exists('gzencode')) {
            return $response;
        }

        $response->setContent(gzencode($content, 6));
        $response->headers->set('Content-Encoding', 'gzip');
        $response->headers->set('Content-Length', (string) strlen($response->getContent()));
        $response->setVary('Accept-Encoding', false);

        return $response;
    }
}
