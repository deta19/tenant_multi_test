<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckCredits
{
    public function handle(Request $request, Closure $next)
    {
        $tenant = $request->get('tenant');
        if (!$tenant) return response()->json(['message'=>'Tenant not resolved'], 401);

        $cost = $this->getCost($request);

        return DB::transaction(function() use ($tenant, $cost, $request, $next) {
            $tenant = \App\Models\Tenant::where('id', $tenant->id)
                        ->lockForUpdate()
                        ->first();

            if (($tenant->credits ?? 0) < $cost) {
                return response()->json(['message'=>'Not enough credits'], 402);
            }

            $tenant->credits -= $cost;
            $tenant->save();

            return $next($request);
        });
    }

    private function getCost(Request $request): int
    {
        return match (strtoupper($request->method())) {
            'GET' => 1,
            'POST' => 5,
            'PUT', 'PATCH' => 3,
            'DELETE' => 2,
            default => 1,
        };
    }
}
