<?php

namespace Tests\Unit;

use App\Http\Middleware\CompressHtml;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;

class CompressHtmlTest extends TestCase
{
    public static function encodings(): array
    {
        return [
            ['gzip', true],
            ['br, GZIP;Q=0.5', true],
            ['*', true],
            ['gzip;q=0, *;q=1', false],
            ['gzip;q=0.3, identity;q=1', false],
            ['br, identity', false],
            ['', false],
        ];
    }

    #[DataProvider('encodings')]
    public function test_encoding_respects_browser_preferences(string $accept, bool $compressed): void
    {
        $body = str_repeat('Tijdlijn ', 8000);
        $response = new Response($body, 200, ['Content-Type' => 'text/html; charset=UTF-8', 'Vary' => 'Origin']);
        $request = Request::create('/', server: ['HTTP_ACCEPT_ENCODING' => $accept]);
        $response = (new CompressHtml)->handle($request, fn () => $response);

        $this->assertSame(['Origin', 'Accept-Encoding'], $response->getVary());
        $this->assertSame((string) strlen($response->getContent()), $response->headers->get('Content-Length'));
        $this->assertSame($compressed ? 'gzip' : null, $response->headers->get('Content-Encoding'));
        $this->assertSame($body, $compressed ? gzdecode($response->getContent()) : $response->getContent());
    }

    public function test_only_large_unencoded_html_is_eligible(): void
    {
        $body = str_repeat('x', 50000);
        $request = Request::create('/', server: ['HTTP_ACCEPT_ENCODING' => 'gzip']);
        foreach ([
            new Response('kort', 200, ['Content-Type' => 'text/html']),
            new Response($body, 200, ['Content-Type' => 'application/json']),
            new Response($body, 200, ['Content-Type' => 'text/html', 'Content-Encoding' => 'br']),
            new Response($body, 206, ['Content-Type' => 'text/html', 'Content-Range' => 'bytes 0-49999/70000']),
        ] as $response) {
            $before = clone $response;
            $result = (new CompressHtml)->handle($request, fn () => $response);
            $this->assertEquals($before, $result);
        }
    }
}
