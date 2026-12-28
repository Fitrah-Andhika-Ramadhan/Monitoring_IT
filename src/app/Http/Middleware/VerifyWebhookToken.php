<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Verifikasi token dari repo eksternal.
 * Header: X-RC3ID-Token: <token>
 * Atau query: ?token=<token>
 */
class VerifyWebhookToken
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->header('X-RC3ID-Token')
            ?? $request->query('token');

        if (!$token || $token !== config('app.webhook_token')) {
            return response()->json(['error' => 'Unauthorized — token tidak valid'], 401);
        }

        return $next($request);
    }
}
