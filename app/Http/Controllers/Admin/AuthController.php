<?php

namespace App\Http\Controllers\Admin;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
     public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

$user = User::whereEmail( $request->email)
            ->where('role', 'admin')
            ->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'البريد أو كلمة المرور غير صحيحة'
            ], 401);
        }

        $token = $user->createToken('api-token',['*'],now()->addDay())->plainTextToken;

        return response()->json([
            'message' => 'تم تسجيل الدخول بنجاح',
            'token'   => $token,
            'user'    => $user,
            'role'    => $user->role,
        ]);
    }

    public function logout(Request $request)
    {
   if ($request->user()) {
        // حذف التوكن الحالي للمستخدم عبر الـ ID الخاص به
        $request->user()->tokens()->where('id', $request->user()->currentAccessToken()->id)->delete();
    }

    return response()->json([
        'message' => 'تم تسجيل الخروج بنجاح'
    ], 200);
    }

}
