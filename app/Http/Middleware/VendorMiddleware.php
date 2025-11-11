<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VendorMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || auth()->user()->role !== 'vendor') {
            return redirect('/')->with('error', 'Access denied.');
        }

        // Check if vendor is approved
        if (auth()->user()->vendor && auth()->user()->vendor->status !== 'approved') {
            return redirect()->route('vendor.dashboard')->with('warning', 'Your vendor account is pending approval. Please contact the administrator.');
        }

        return $next($request);
    }
}
