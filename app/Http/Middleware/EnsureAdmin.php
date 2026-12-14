<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $roleName = strtolower((string) ($user->role?->role ?? $user->role?->role ?? ''));

        if ($roleName !== 'admin') {
            abort(403, 'Akses khusus admin.');
        }

        return $next($request);
    }
}