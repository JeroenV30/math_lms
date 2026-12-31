<?php

namespace Tests\Unit;

use App\Services\ContrastColor;
use PHPUnit\Framework\TestCase;

class ContrastColorTest extends TestCase
{
    public function test_domain_text_is_readable_in_both_themes(): void
    {
        $domains = json_decode(file_get_contents(__DIR__.'/../../content/domains.json'), true)['families'];
        foreach (array_column($domains, 'color') as $color) {
            preg_match_all('/#[0-9a-f]{6}/i', ContrastColor::variables($color), $matches);
            foreach (['#eaf1ec', '#17302a'] as $index => $base) {
                $background = '#';
                foreach ([1, 3, 5] as $i) {
                    $background .= sprintf('%02x', round((224 * hexdec(substr($base, $i, 2)) + 31 * hexdec(substr($color, $i, 2))) / 255));
                }
                $this->assertGreaterThanOrEqual(4.5, ContrastColor::contrast($matches[0][$index], $background));
            }
        }
        $this->assertSame('#123456', ContrastColor::readable('#123456', '#ffffff'));
    }
}
