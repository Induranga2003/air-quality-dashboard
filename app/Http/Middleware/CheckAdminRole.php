<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $role = 'admin')
    {
        if (! Auth::check()) {
            return redirect('login');
        }

        if (Auth::user()->role !== $role) {
            abort(403, 'Unauthorized action. You must be an administrator to access this area.');
        }

        return $next($request);
    }
} 