<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserType
{
    public function handle(Request $request, Closure $next, string $requiredType): Response
    {
        $userType = $request->header('X-User-Type');
        $userId = $request->header('X-User-Id');

        if (!$userType || !$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Missing authentication headers (X-User-Type and X-User-Id required)'
            ], 401);
        }

        if ($userType !== $requiredType) {
            return response()->json([
                'success' => false,
                'message' => "Access denied. This endpoint requires {$requiredType} access."
            ], 403);
        }

        return $next($request);
    }
}