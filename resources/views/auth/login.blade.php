<form method="POST" action="{{ route('login') }}" class="space-y-4">
    @csrf
    
    <div>
        <label class="block text-xs font-bold text-gray-700 mb-2">البريد الإلكتروني</label>
        <div class="relative">
            <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400"><i class="fa-solid fa-envelope"></i></span>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="example@domain.com" class="w-full pr-10 pl-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brandBlue transition">
        </div>
        @error('email')
            <p class="text-red-500 text-xs text-right mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-700 mb-2">كلمة المرور</label>
        <div class="relative">
            <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400"><i class="fa-solid fa-lock"></i></span>
            <input type="password" name="password" required placeholder="••••••••" class="w-full pr-10 pl-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brandBlue transition">
        </div>
        @error('password')
            <p class="text-red-500 text-xs text-right mt-1">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="w-full bg-brandBlue text-white py-3.5 rounded-xl font-bold hover:bg-blue-800 transition shadow-lg shadow-blue-200/50">
        دخول الآمن
    </button>
</form>

<div class="text-center pt-4 border-t border-gray-100">
    <p class="text-sm text-gray-600">ليس لديك حساب طبي؟ 
        <button onclick="switchView('register')" class="text-brandSky font-bold hover:underline focus:outline-none">إنشاء حساب جديد</button>
    </p>
</div>