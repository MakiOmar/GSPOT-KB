<?php

namespace Tests\Unit;

use App\Support\KbMarkdown;
use PHPUnit\Framework\TestCase;

class KbMarkdownTest extends TestCase
{
    public function test_it_renders_tables_and_bold(): void
    {
        $html = KbMarkdown::toHtml("**مهم**\n\n| أ | ب |\n|---|---|\n| 1 | 2 |");

        $this->assertStringContainsString('<strong>مهم</strong>', $html);
        $this->assertStringContainsString('<table>', $html);
        $this->assertStringContainsString('<td>1</td>', $html);
    }

    public function test_it_escapes_raw_html(): void
    {
        $html = KbMarkdown::toHtml('<script>alert(1)</script> نص');

        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
    }

    public function test_it_blocks_unsafe_links(): void
    {
        $html = KbMarkdown::toHtml('[click](javascript:alert(1))');

        $this->assertStringNotContainsString('javascript:', $html);
    }

    public function test_blank_input_returns_empty_string(): void
    {
        $this->assertSame('', KbMarkdown::toHtml(null));
        $this->assertSame('', KbMarkdown::toHtml('   '));
    }
}
