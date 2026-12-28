<?php

namespace App\Http\Controllers;

use App\Services\PortfolioRagService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class PortfolioAssistantController extends Controller
{
    public function __invoke(Request $request, PortfolioRagService $assistant): JsonResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        if (! filled(config('services.rag.api_key'))) {
            return response()->json([
                'message' => 'The portfolio assistant is not configured yet.',
            ], 503);
        }

        try {
            return response()->json($assistant->answer($validated['question']));
        } catch (Throwable) {
            return response()->json([
                'message' => 'The assistant is temporarily unavailable. Please try again later.',
            ], 503);
        }
    }
}
