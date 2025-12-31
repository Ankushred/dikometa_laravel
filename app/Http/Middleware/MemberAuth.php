<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MemberAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the user has the 'member' role in their session
        if (session('role') !== 'member') {
            return redirect()->route('login')->with('error', 'Silakan login sebagai Anggota untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}