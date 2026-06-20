<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();
        if ($user->role === 'admin') {
            $token = $user->createToken(
                'admin-token',
                ['*'],
                now()->addDay()
            )->plainTextToken;

            session(['admin_token' => $token]);
            return redirect()->route('admin.dashboard');   
        }
        if ($user->role === 'patient') {
            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'email' => 'هذا الحساب تم إيقافه مؤقتاً، يرجى مراجعة الإدارة'
                ])->withInput();
            }

            $token = $user->createToken(
                'patient-token',
                ['*'],
                now()->addDays(7)
            )->plainTextToken;

            session(['patient_token' => $token]);
            if (!$user->patient) {
                return redirect()->route('patient.complete-profile')
                                 ->with('success', 'تم تسجيل الدخول بنجاح! يرجى إكمال ملفك الطبي أولاً. 📋');
            }
            
            return redirect()->route('patient.medical-record.show')
                             ->with('success', 'أهلاً بك مجدداً.. تم تسجيل الدخول بنجاح ✅');
        }
        return redirect('/');
  }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user) {
            // 🔥 1. حذف التوكن الحالي للمستخدم من قاعدة البيانات (لحماية الـ API)
            // إذا كان مسجل دخول من متصفح، نقوم بحذف التوكن المرتبط بهذه الجلسة
            $user->tokens()->where('name', $user->role . '-token')->delete();
        }
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
