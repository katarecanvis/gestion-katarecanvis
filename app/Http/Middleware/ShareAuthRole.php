<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ShareAuthRole
{
    public function handle(Request $request, Closure $next)
    {
        Inertia::share('auth', [
            'user' => fn () => $request->user()?->only(['id','name','email','tipo_usuario']),
            'role' => fn () => $request->user()?->tipo_perfil, // 'admin' | 'user'
            // 'role' => fn () => $request->user()?->tipo_usuario === 'admin' ? 'admin' : 'user',
        ]);

        return $next($request);
    }
}
