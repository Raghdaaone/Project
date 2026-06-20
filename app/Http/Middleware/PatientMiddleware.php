<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PatientMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
     if (!Auth::check() || Auth::user()->role !== 'patient') {
            return redirect()->route('login')->withErrors([
                'email' => 'يجب تسجيل الدخول كحساب مريض أولاً.'
            ]);
        }

        if (!Auth::user()->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'الحساب غير مفعّل، يرجى مراجعة الإدارة.'
            ]);
        }

        return $next($request);
    }
}
