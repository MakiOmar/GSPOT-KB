<?php

namespace App\Http\Controllers;

use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuideController extends Controller
{
    public function show(Request $request, ?string $page = null): View
    {
        abort_unless($request->user()?->canAccessPanel(Filament::getPanel('agent')), 403);

        $pages = config('guide.pages');
        $slug = $page ?? config('guide.default');

        abort_unless(array_key_exists($slug, $pages), 404);

        $slugs = array_keys($pages);
        $index = array_search($slug, $slugs, true);

        return view('guide.pages.'.$slug, [
            'slug' => $slug,
            'meta' => $pages[$slug],
            'pages' => $pages,
            'previous' => $index > 0 ? $slugs[$index - 1] : null,
            'next' => $slugs[$index + 1] ?? null,
        ]);
    }
}
