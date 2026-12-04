<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CekRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!session()->has('login')) {
            return redirect('/');
        }

        if (!in_array(session('role'), $roles)) {
            abort(403, 'Akses ditolak');
        }

        return $next($request);
    }
}