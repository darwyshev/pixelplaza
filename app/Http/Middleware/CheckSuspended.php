<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckSuspended
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Check apakah user sudah login
        if (auth()->check()) {
            $user = auth()->user();
            
            // Validasi user exists dan memiliki method isSuspended
            if ($user && method_exists($user, 'isSuspended') && $user->isSuspended()) {
                auth()->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                // Simpan user ID ke session jika ada
                if (isset($user->id)) {
                    $request->session()->put('suspended_user_id', $user->id);
                }
                
                return redirect()->route('user.suspended');
            }
        }
        
        return $next($request);
    }
}

