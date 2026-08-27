<?php

namespace App\Http\Middleware;

use App\Models\Guru;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckGuruOwnership
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        $userId = auth()->nip();
        $guru = Guru::where('nip', $userId)->first();

        if ($guru) {
            return $next($request);
        }

        return response()->json(['error' => 'Unauthorized'], 403);
    }
}
