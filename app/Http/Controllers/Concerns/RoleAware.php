<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

trait RoleAware
{
    protected function isAdmin(): bool
    {
        return Auth::check() &&  Auth::user()->tipo_perfil === 'admin';
    }

    protected function roleRoutePrefix(): string
    {
        return $this->isAdmin() ? 'admin.' : 'app.';
    }

    protected function redirectRole(string $name, array $params = [])
    {
        return redirect()->route($this->roleRoutePrefix() . $name, $params);
    }

    protected function view(string $component, array $props = []): Response
    {
        if ($this->isAdmin()) {
            $component = "Administrador/{$component}";
        }
        return Inertia::render($component, $props);
    }
}
