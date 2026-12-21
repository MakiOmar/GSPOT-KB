<?php

namespace App\Providers;

use App\Http\Middleware\SameOriginUrls;
use App\Models\User;
use App\Services\PosEscalationClient;
use Illuminate\Auth\Events\Logout;
use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Livewire\Mechanisms\FrontendAssets\FrontendAssets;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // WAMP serves this app from a subdirectory. Asset and Livewire URLs must
        // use the host, port, and base path of the page the browser opened.
        // APP_URL alone is wrong when IIS holds port 80 and Apache is on 8080:
        // CSS then 404s and the panel renders unstyled.
        $root = rtrim((string) config('app.url'), '/');

        if (! $this->app->runningInConsole()) {
            $request = request();
            $fromRequest = rtrim($request->getSchemeAndHttpHost().$request->getBasePath(), '/');
            if ($request->getBasePath() !== '') {
                $root = $fromRequest;
            }
        }

        if ($root !== '') {
            URL::forceRootUrl($root);
            URL::useAssetOrigin($root);
        }

        if (str_starts_with($root, 'https://')) {
            URL::forceScheme('https');
        }

        // Browsers cached a truncated livewire.js (max-age one year) from when
        // UTF-8 BOMs in bootstrap/app.php and routes/api.php were prepended to
        // the file response. A new query string forces a fresh download.
        $scriptRoute = app(FrontendAssets::class)->javaScriptRoute ?? null;
        if ($scriptRoute) {
            config([
                'livewire.asset_url' => url($scriptRoute->uri).'?v=2',
            ]);
        }

        // Livewire injects its script tag on RequestHandled, after middleware.
        // Rewrite that final HTML so asset URLs stay on the page origin.
        Event::listen(RequestHandled::class, function (RequestHandled $handled): void {
            if ($handled->response instanceof \Symfony\Component\HttpFoundation\Response) {
                app(SameOriginUrls::class)->rewriteResponse($handled->request, $handled->response);
            }
        });

        Event::listen(Logout::class, function (Logout $event): void {
            $user = $event->user;
            if ($user instanceof User) {
                app(PosEscalationClient::class)->revokeAndClear($user);
            }
        });
    }
}
