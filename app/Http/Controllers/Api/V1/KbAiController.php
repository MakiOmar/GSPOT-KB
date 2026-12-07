<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\KbAiAssistantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;
use Throwable;

class KbAiController extends Controller
{
    public function ask(Request $request, KbAiAssistantService $assistant): JsonResponse
    {
        if (! $assistant->isEnabled()) {
            return response()->json([
                'message' => 'KB AI is disabled. Set OPENAI_API_KEY and KB_AI_ENABLED=true.',
            ], 503);
        }

        $validated = $request->validate([
            'question' => ['required', 'string', 'max:2000'],
            'audience' => ['nullable', 'in:staff,customer'],
            'conversation_id' => ['nullable', 'integer'],
            'history' => ['nullable', 'array', 'max:16'],
            'history.*.role' => ['required_with:history', 'in:user,assistant'],
            'history.*.content' => ['required_with:history', 'string', 'max:4000'],
        ]);

        try {
            $result = $assistant->ask(
                question: $validated['question'],
                audience: $validated['audience'] ?? 'customer',
                conversationId: $validated['conversation_id'] ?? null,
                history: $validated['history'] ?? [],
            );
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (Throwable $e) {
            report($e);

            return response()->json(['message' => 'AI request failed.'], 500);
        }

        return response()->json(['data' => $result]);
    }
}
