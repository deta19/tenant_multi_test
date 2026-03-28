<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Tenant;

class IdentifyTenant
{
    public function handle(Request $request, Closure $next)
    {
        $apiKey = $request->header('X-API-KEY');

        if (!$apiKey) {
            return response()->json(['message' => 'API key missing'], 401);
        }

        $tenant = Tenant::where('api_key', $apiKey)->first();

        if (!$tenant) {
            return response()->json(['message' => 'Invalid API key'], 403);
        }

        // atașăm tenantul în request
        $request->merge(['tenant' => $tenant]);

        return $next($request);
    }
}
