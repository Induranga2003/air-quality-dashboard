<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $role)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            Log::debug('User not authenticated in CheckRole middleware');
            return redirect()->route('login')
                ->with('error', 'Please log in to continue.');
        }

        // Get user
        $user = Auth::user();
        
        Log::debug('User in CheckRole middleware', [
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $user->role,
            'required_role' => $role
        ]);

        // Check if user has the required role
        if ($user->role !== $role) {
            Log::debug('User denied access due to insufficient role', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role,
                'required_role' => $role
            ]);
            
            return redirect()->route('map')
                ->with('error', 'You do not have permission to access that page.');
        }

        // Allow access for users with the required role
        Log::debug('Role-based access granted', [
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $role
        ]);
        
        return $next($request);
    }
} 