<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $userRole = Role::find(Auth::user()->role_id)?->role;

        $allowedRoles =Role::pluck('role')->toArray();

        if (!in_array($userRole, $allowedRoles)) {
            abort(403, 'Unauthorized');
        }
        return $next($request);
    }
}
