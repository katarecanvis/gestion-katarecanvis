<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RoleAware;
use Inertia\Inertia;
use Inertia\Response;

abstract class BaseController extends Controller
{
    use RoleAware;

    // Helper para decidir el componente según el rol
    protected function inertia(string $component, array $props = [], bool $adminPrefix = false): Response
    {
        if ($adminPrefix && $this->isAdmin()) {
            $component = "Administrador/{$component}";
        }
        return Inertia::render($component, $props);
    }
}
