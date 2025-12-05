<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureAdminRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        $user = Auth::user();
        
        if ($user->role !== 'admin') {
            // Redirect based on user role
            switch ($user->role) {
                case 'manager':
                    return redirect('/manager/dashboard');
                case 'employee':
                    return redirect('/employee/dashboard');
                default:
                    Auth::logout();
                    return redirect('login');
            }
        }
        
        return $next($request);
    }
}