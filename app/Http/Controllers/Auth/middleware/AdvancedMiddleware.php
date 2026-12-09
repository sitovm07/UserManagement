<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if ($user == null) {
            return redirect()->route('login');
        }
        if ($user->rol != 'admin' || $user->rol != 'advanced') {
            //return redirect()->route();
            abort(403, 'acceso denegado');
        }
        return $next($request);
    }
}