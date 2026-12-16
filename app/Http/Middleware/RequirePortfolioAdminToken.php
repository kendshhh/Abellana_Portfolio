<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequirePortfolioAdminToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = (string) config('portfolio.admin_token');
        $provided = (string) $request->bearerToken();

        if (strlen($expected) < 32 || $provided === '' || ! hash_equals($expected, $provided)) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        $deployedRuntime = ! app()->environment('testing')
            && (app()->isProduction() || filled(env('VERCEL')));

        if ($deployedRuntime) {
            if (! config('portfolio.mutations_enabled')) {
                return response()->json(['message' => 'Portfolio editing is disabled.'], 503);
            }

            if (! in_array(config('database.default'), ['pgsql', 'mysql'], true)) {
                return response()->json([
                    'message' => 'Portfolio editing requires a persistent database connection.',
                ], 503);
            }
        }

        return $next($request);
    }
}
