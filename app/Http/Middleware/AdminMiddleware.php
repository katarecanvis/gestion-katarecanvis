<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->tipo_perfil == 'admin') {
            return $next($request);
        }
        return redirect('/dashboard')->with('errorPermisos', 'No tienes permisos para acceder a esta sección.');
        // if (! $request->user() || (int) $request->user()->tipo_usuario !== 0) {
        //     abort(403); // o redirect()->route('app.dashboard')
        // }

        // return $next($request);
    }
}
