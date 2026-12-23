<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\AcceptHeader;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
            || strtolower(trim(explode(';', (string) $response->headers->get('Content-Type'), 2)[0])) !== 'text/html'
            || $response->headers->has('Content-Range')
            || $response->headers->has('Content-Encoding')) {
            return $response;
        }

        if (function_exists('gzencode')) {
            $content = $this->compress($request, $response, $content);
        }
        $response->headers->set('Content-Length', (string) strlen($content));

        // De Windows-ontwikkelserver kan het einde van één grote schrijfactie
        // verliezen. Verstuur ook zonder gzip de hele pagina in kleine blokken.
        if (PHP_SAPI === 'cli-server' && PHP_OS_FAMILY === 'Windows' && strlen($content) >= self::MIN_BYTES) {
            $stream = new StreamedResponse(str_split($content, 16_384), $response->getStatusCode());
            $stream->headers = $response->headers;

            return $stream;
        }

        // setContent vervangt in Laravel ook de oorspronkelijke Blade-view.
        if ($content !== $response->getContent()) {
            $response->setContent($content);
        }

        return $response;
    }

    private function compress(Request $request, Response $response, string $content): string
    {
        // Ook de ongecomprimeerde variant hangt af van Accept-Encoding.
        $vary = array_map('strtolower', $response->getVary());
        if (! in_array('accept-encoding', $vary, true) && ! in_array('*', $vary, true)) {
            $response->setVary('Accept-Encoding', false);
        }

        $encodings = AcceptHeader::fromString(strtolower($request->headers->get('Accept-Encoding', '')))->all();
        $gzip = ($encodings['gzip'] ?? $encodings['*'] ?? null)?->getQuality() ?? 0;
        if ($gzip <= 0 || (isset($encodings['identity']) && $encodings['identity']->getQuality() > $gzip)) {
            return $content;
        }

        $packed = gzencode($content, 6);
        if ($packed === false || strlen($packed) >= strlen($content)) {
            return $content;
        }

        $response->headers->set('Content-Encoding', 'gzip');

        return $packed;
    }
}
