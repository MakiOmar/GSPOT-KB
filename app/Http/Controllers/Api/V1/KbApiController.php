<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\KbArticle;
use App\Services\KbSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KbApiController extends Controller
{
    public function search(Request $request, KbSearchService $search): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:200'],
        ]);

        $results = $search->search(
            query: (string) ($validated['q'] ?? ''),
            publishedOnly: true,
            customerSafeOnly: true,
        );

        return response()->json([
            'data' => $results->map(fn (KbArticle $article) => $article->customerSafePayload())->values(),
        ]);
    }

    public function show(string $code): JsonResponse
    {
        $article = KbArticle::query()
            ->with('category')
            ->published()
            ->where('customer_safe', true)
            ->where('code', $code)
            ->firstOrFail();

        return response()->json([
            'data' => $article->customerSafePayload(),
        ]);
    }
}
