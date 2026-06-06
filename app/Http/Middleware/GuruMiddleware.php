<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GuruMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->role !== 'guru') {
            abort(403, 'Akses hanya untuk guru.');
        }

        if (empty($user->guru_id)) {
            abort(403, 'Akun guru belum terhubung ke data guru.');
        }

        return $next($request);
    }
}