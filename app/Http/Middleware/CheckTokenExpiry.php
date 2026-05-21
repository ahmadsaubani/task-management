<?php

namespace App\Http\Middleware;

use App\Helpers\ResponseHelper;
use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class CheckTokenExpiry
{
    public function handle(Request $request, Closure $next)
    {
        $bearerToken = $request->bearerToken();

        if (!$bearerToken) {
            return $next($request);
        }

        $token = PersonalAccessToken::findToken($bearerToken);
        
        if ($token && $token->expires_at?->isPast()) {
            return ResponseHelper::error('Token has expired.', [], 401);
        }

        return $next($request);
    }
}
