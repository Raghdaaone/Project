<x-guest-layout>
    <div class="mb-6 text-sm text-gray-600 text-right" dir="rtl">
        هل نسيت كلمة المرور؟ لا توجد مشكلة. فقط أخبرنا ببريدك الإلكتروني وسنرسل لك رابطاً لإعادة تعيينها واختيار كلمة جديدة.
    </div>

    @if (session('status'))
        <div class="mb-4 font-medium text-sm text-green-600 text-right" dir="rtl">
            تم إرسال رابط إعادة تعيين كلمة المرور إلى بريدك الإلكتروني بنجاح.
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-xs font-bold text-gray-700 mb-2 text-right">البريد الإلكتروني</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="example@domain.com" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brandBlue text-right transition">
            @error('email')
                <p class="text-red-500 text-xs text-right mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-brandBlue text-white py-3.5 rounded-xl font-bold hover:bg-blue-800 transition shadow-lg shadow-blue-200/50">
                إرسال رابط استعادة الحساب
            </button>
        </div>
    </form>
</x-guest-layout>