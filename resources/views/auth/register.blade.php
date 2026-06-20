<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf <div>
        <label class="block text-xs font-bold text-gray-700 mb-2 text-right">الاسم الكامل</label>
        <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="الاسم رباعي" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brandBlue text-right transition">
        @error('name')
            <p class="text-red-500 text-xs text-right mt-1" dir="rtl">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-700 mb-2 text-right">البريد الإلكتروني</label>
        <input type="email" name="email" value="{{ old('email') }}" required placeholder="name@example.com" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brandBlue text-right transition">
        @error('email')
            <p class="text-red-500 text-xs text-right mt-1" dir="rtl">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-700 mb-2 text-right">كلمة المرور</label>
        <input type="password" name="password" required placeholder="كلمة مرور قوية" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brandBlue text-right transition">
        @error('password')
            <p class="text-red-500 text-xs text-right mt-1" dir="rtl">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-700 mb-2 text-right">تأكيد كلمة المرور</label>
        <input type="password" name="password_confirmation" required placeholder="أعد كتابة كلمة المرور" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brandBlue text-right transition">
    </div>

    <button type="submit" class="w-full bg-brandSky text-white py-3.5 rounded-xl font-bold hover:bg-sky-600 transition shadow-lg shadow-sky-200/50">
        تأكيد إنشاء الحساب
    </button>
</form>

<div class="text-center pt-4 border-t border-gray-100">
    <p class="text-sm text-gray-600">لديك حساب بالفعل؟ 
        <button type="button" onclick="switchView('login')" class="text-brandBlue font-bold hover:underline focus:outline-none">تسجيل الدخول</button>
    </p>
</div>