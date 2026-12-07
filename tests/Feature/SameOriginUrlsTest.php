<?php

namespace Tests\Feature;

use App\Http\Middleware\SameOriginUrls;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Tests\TestCase;

class SameOriginUrlsTest extends TestCase
{
    public function test_doubled_base_path_is_collapsed_before_routing(): void
    {
        $request = Request::create(
            'http://localhost:8080/gamesspot-kb/public/gamesspot-kb/public/livewire-91dbdee5/update',
            'POST',
            server: [
                'SCRIPT_NAME' => '/gamesspot-kb/public/index.php',
                'SCRIPT_FILENAME' => public_path('index.php'),
                'REQUEST_URI' => '/gamesspot-kb/public/gamesspot-kb/public/livewire-91dbdee5/update',
            ],
        );

        $seen = null;

        (new SameOriginUrls)->handle($request, function (Request $fixed) use (&$seen) {
            $seen = $fixed->getPathInfo();

            return new Response('ok');
        });

        $this->assertSame('/livewire-91dbdee5/update', $seen);
    }

    public function test_html_asset_urls_stay_on_the_page_origin(): void
    {
        $request = Request::create(
            'http://127.0.0.1:8080/gamesspot-kb/public/agent/login',
            'GET',
            server: [
                'SCRIPT_NAME' => '/gamesspot-kb/public/index.php',
                'SCRIPT_FILENAME' => public_path('index.php'),
                'REQUEST_URI' => '/gamesspot-kb/public/agent/login',
            ],
        );

        $html = <<<'HTML'
            <link href="http://localhost:8080/gamesspot-kb/public/fonts/filament/filament/inter\index.css?v=1" rel="stylesheet" />
            <script src="http://localhost:8080/gamesspot-kb/public/livewire.js" data-update-uri="http://localhost:8080/gamesspot-kb/public/livewire/update" data-module-url="http://localhost:8080/gamesspot-kb/public/livewire"></script>
            HTML;

        $response = new Response($html, 200, ['Content-Type' => 'text/html; charset=utf-8']);
        (new SameOriginUrls)->rewriteResponse($request, $response);

        $body = $response->getContent();

        $this->assertStringContainsString('href="/gamesspot-kb/public/fonts/filament/filament/inter/index.css?v=1"', $body);
        $this->assertStringContainsString('data-update-uri="/gamesspot-kb/public/livewire/update"', $body);
        $this->assertStringNotContainsString('\\', $body);
        $this->assertStringNotContainsString('http://localhost:8080/gamesspot-kb/public', $body);
    }
}
