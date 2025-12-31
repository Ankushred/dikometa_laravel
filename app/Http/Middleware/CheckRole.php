<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role)
    {
        // 1. Check if user is logged in (equivalent to checkLogin)
        if (!Auth::check()) {
            return redirect('/login');
        }

        // 2. Check if user has the required role (equivalent to checkAdmin)
        // We assume your users table has a 'role' column
        if (Auth::user()->role !== $role) {
            
            // If they are a member trying to access admin, send them to member panel
            if (Auth::user()->role == 'member') {
                return redirect()->route('member.panel');
            }

            // Default fallback
            return redirect('/');
        }

        return $next($request);
    }
}