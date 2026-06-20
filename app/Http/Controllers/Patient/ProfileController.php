<?php

namespace App\Http\Controllers\Patient;

use App\Models\Patient;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // ─── عرض الملف الشخصي ─────────────────────────────────────────────
    public function show(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->withErrors(['email' => 'يرجى تسجيل الدخول أولاً']);
        }

        // جلب البيانات الطبية للمريض الحالي
        $patient = Patient::where('user_id', $user->id)->first();

        // عرض صفحة الـ Blade فوراً
        return view('patient.profile', compact('user', 'patient'));
    }

    // ─── تعديل الملف الشخصي ───────────────────────────────────────────
    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name'  => 'sometimes|string|max:100',
            'phone'      => 'sometimes|string|max:150',
            'gender'     => 'sometimes|in:male,female',
            'weight'     => 'sometimes|numeric|min:1|max:500',
            'age'        => 'sometimes|date|before:today',
            'latitude'   => 'sometimes|nullable|numeric',
            'longitude'  => 'sometimes|nullable|numeric',
        ]);

        $user->update($request->only(['name', 'phone']));

        // عدّل البيانات الطبية لو أُرسلت
        $patient = Patient::where('user_id', $user->id)->first();

        if ($patient) {

            if ($request->has('age')) {
                $age = \Carbon\Carbon::parse($request->age)->age;
                if ($age < 19 || $age > 80) {
                    return redirect()->back()->withErrors(['age' => 'تعديل تاريخ الميلاد غير متاح لهذا السن لعدم مطابقة الشروط القانونية للنظام.']);
                }
            }

            $patient->update($request->only([
                'gender',
                'weight',
                'age',
                'latitude',
                'longitude',
            ]));
        }
        return redirect()->back()->with('success', 'تم تحديث ملفك الشخصي بنجاح! ✨');
    }

    // ─── تغيير كلمة المرور ────────────────────────────────────────────
    public function changePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password'          => 'required|string',
            'new_password'              => 'required|string|min:8|confirmed',
            'new_password_confirmation' => 'required|string',
        ]);

        // تحقق من كلمة المرور الحالية
        if (! Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'كلمة المرور الحالية غير صحيحة']);
        }

        // تحقق أن كلمة المرور الجديدة مختلفة عن القديمة
        if (Hash::check($request->new_password, $user->password)) {
            return redirect()->back()->withErrors(['new_password' => 'كلمة المرور الجديدة يجب أن تكون مختلفة عن القديمة']);
        }

        // حدّث كلمة المرور
        $user->fill([
            'password' => Hash::make($request->new_password),
        ])->save();

        // احذف كل التوكنات — يجبره على تسجيل دخول من جديد
        $user->tokens()->delete();

        return redirect()->back()->with('success', 'تم تغيير كلمة المرور بنجاح وحماية حسابك! 🔐');
    }
}
