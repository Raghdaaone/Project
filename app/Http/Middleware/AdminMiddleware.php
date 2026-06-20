<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
  public function handle(Request $request, Closure $next): Response
    {
     if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        // 2. التحقق من حالة الحساب (نشط أم موقوف) عبر حقل is_active
        if (isset(Auth::user()->is_active) && Auth::user()->is_active == false) {
            Auth::logout();
            return redirect('/')->withErrors([
                'email' => 'حسابك موقوف، يرجى مراجعة الإدارة.'
            ]);
        }

        return $next($request);
    }
}
