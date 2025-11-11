<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApprovalMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $role
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== $role) {
            abort(403, 'Unauthorized');
        }

        // Check approval status
        if ($role === 'vendor' && Auth::user()->vendor && Auth::user()->vendor->status !== 'approved') {
            return redirect()->route('vendor.dashboard')->with('error', 'Your vendor account is pending approval. Please contact the administrator to approve your account before you can perform any vendor operations.');
        }

        if ($role === 'rider' && Auth::user()->rider && Auth::user()->rider->status !== 'approved') {
            return redirect()->route('rider.dashboard')->with('error', 'Your rider account is pending approval. Please contact the administrator to approve your account before you can perform any delivery operations.');
        }

        return $next($request);
    }
}
