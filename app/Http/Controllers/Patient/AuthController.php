<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function completeProfile(Request $request)
    {


        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->withErrors(['email' => 'يرجى تسجيل الدخول أولاً']);
        }
        $request->validate([
            'email'     => 'required|email|exists:users,email',
            'gender'    => 'required|in:male,female',
            'weight'    => 'required|numeric|min:1|max:500',
            'age'       => 'required|date|before:today',
            'latitude'  => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ], [
            'weight.min' => 'الحد الأدنى المسموح به للوزن في النظام هو 35 كجم.',
            'weight.max' => 'الحد الأقصى المسموح به للوزن في النظام هو 250 كجم.',
            'age.required' => 'يرجى تحديد تاريخ ميلادك الموّثق.',
        ]);
        $birthDate = \Carbon\Carbon::parse($request->age);
        $age = $birthDate->age;

        if ($age < 19) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['age' => '⚠️ تنبيه قانوني: هذا النظام مخصص للبالغين فقط (19 سنة فما فوق). لا يسمح باستخدام التطبيق لمن هم دون السن القانوني إلا تحت إشراف واستشارة ولي الأمر وبمسؤوليته الكاملة.']);
        }

        if ($age > 80) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['age' => 'يرجى مراجعة الطبيب المختص مباشرة، النظام لا يدعم الحالات فوق 80 سنة لحمايتهم الصحية.']);
        }

        if (Patient::where('user_id', $user->id)->exists()) {
            return redirect()->route('patient.medical-record.show')->with('info', 'البيانات الطبية موجودة مسبقاً');
        }

        if (Patient::where('user_id', $user->id)->exists()) {
            return redirect()->route('patient.medical-record.show')->with('info', 'البيانات الطبية موجودة مسبقاً');
        }


        // إنشاء السجل الطبي للمريض وربطه بالحساب
        Patient::create([
            'user_id'   => $user->id,
            'gender'    => $request->gender,
            'weight'    => $request->weight,
            'age'       => $request->age,
            'latitude'  => $request->latitude  ?? null,
            'longitude' => $request->longitude ?? null,
        ]);

        return redirect()->route('patient.medical-record.show')
            ->with('success', 'تم تسجيل الدخول بنجاح للمريض ✅');
    }
}
