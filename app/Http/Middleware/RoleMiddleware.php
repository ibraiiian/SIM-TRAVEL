<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  mixed  ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Middleware bisa menerima multiple parameter seperti: role:super_admin,admin_operasional
        // yang terkadang diterima sebagai argument terpisah atau satu string ber-koma.
        $parsedRoles = [];
        foreach ($roles as $roleGroup) {
            $parsedRoles = array_merge($parsedRoles, explode(',', $roleGroup));
        }

        $parsedRoles = array_map('trim', $parsedRoles);

        if (!$request->user()->hasAnyRole($parsedRoles)) {
            return redirect('/dashboard')->with('error', 'Akses tidak diizinkan.');
        }

        return $next($request);
    }
}
