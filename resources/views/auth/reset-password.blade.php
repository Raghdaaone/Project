<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label class="block text-xs font-bold text-gray-700 mb-2 text-right">البريد الإلكتروني</label>
            <input type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus placeholder="example@domain.com" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brandBlue text-right transition">
            @error('email')
                <p class="text-red-500 text-xs text-right mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-700 mb-2 text-right">كلمة المرور الجديدة</label>
            <input type="password" name="password" required placeholder="••••••••" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brandBlue text-right transition">
            @error('password')
                <p class="text-red-500 text-xs text-right mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-700 mb-2 text-right">تأكيد كلمة المرور الجديدة</label>
            <input type="password" name="password_confirmation" required placeholder="••••••••" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brandBlue text-right transition">
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-brandSky text-white py-3.5 rounded-xl font-bold hover:bg-sky-600 transition shadow-lg shadow-sky-500/20">
                إعادة تعيين كلمة المرور
            </button>
        </div>
    </form>
</x-guest-layout>