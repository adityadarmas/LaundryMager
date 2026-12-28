<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        if (!$user || !$user->is_active) {
            abort(403, 'Akses ditolak.');
        }

        $allowed = false;

        foreach ($roles as $role) {
            if ($user->hasGlobalRole($role)) {
                $allowed = true;
                break;
            }

            if ($user->branchRoles()
                ->whereHas('role', function ($query) use ($role) {
                    $query->where('name', $role);
                })
                ->exists()) {
                $allowed = true;
                break;
            }
        }

        if (!$allowed) {
            abort(403, 'Anda tidak memiliki hak akses.');
        }

        return $next($request);
    }
}
