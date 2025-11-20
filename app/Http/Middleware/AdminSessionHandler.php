<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminSessionHandler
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
        // Perpanjang session lifetime setiap kali ada request dari admin
        if (Auth::guard('admin')->check()) {
            // Set session to expire far in the future (999 days)
            session(['_session_expires' => now()->addDays(999)]);
            
            // Update session lifetime
            $request->session()->put('last_activity', time());
        }
        
        return $next($request);
    }
}
