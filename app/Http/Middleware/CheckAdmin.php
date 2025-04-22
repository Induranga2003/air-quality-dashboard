<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            Log::debug('User not authenticated in CheckAdmin middleware');
            return redirect()->route('login')
                ->with('error', 'Please log in to continue.');
        }

        // Get user
        $user = Auth::user();
        Log::debug('User in CheckAdmin middleware', [
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $user->role,
            'is_admin' => $user->role === 'admin'
        ]);

        // Check if user has admin role
        if ($user->role !== 'admin') {
            Log::debug('User denied admin access', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role
            ]);
            
            return redirect()->route('map')
                ->with('error', 'You do not have permission to access that page. This area is for administrators only.');
        }

        // Allow access for admin users
        Log::debug('Admin access granted', [
            'user_id' => $user->id,
            'email' => $user->email
        ]);
        
        return $next($request);
    }
} 