<x-guest-layout>
    <div class="mb-6 text-sm text-gray-600 text-right" dir="rtl">
        هذه منطقة آمنة من التطبيق. يرجى تأكيد كلمة المرور الخاصة بك قبل المتابعة.
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-xs font-bold text-gray-700 mb-2 text-right">كلمة المرور</label>
            <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brandBlue text-right transition">
            @error('password')
                <p class="text-red-500 text-xs text-right mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-brandBlue text-white py-3.5 rounded-xl font-bold hover:bg-blue-800 transition shadow-lg shadow-blue-200/50">
                تأكيد كلمة المرور
            </button>
        </div>
    </form>
</x-guest-layout>