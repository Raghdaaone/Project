<x-guest-layout>
    <div class="mb-6 text-sm text-gray-600 text-right" dir="rtl">
        شكرًا لتسجيلك في منصة دوانا! قبل البدء، هل يمكنك تفعيل بريدك الإلكتروني بالضغط على الرابط الذي أرسلناه إليك للتو؟ إذا لم يصلك، سنرسل لك رابطاً آخر بكل سرور.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 font-medium text-sm text-green-600 text-right" dir="rtl">
            تم إرسال رابط تفعيل جديد إلى البريد الإلكتروني الذي قدمته أثناء التسجيل.
        </div>
    @endif

    <div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
            @csrf
            <button type="submit" class="w-full bg-brandSky text-white px-6 py-3 rounded-xl font-bold hover:bg-sky-600 transition shadow-md shadow-sky-200/50">
                إعادة إرسال البريد
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto text-center">
            @csrf
            <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-950 font-medium">
                تسجيل الخروج
            </button>
        </form>
    </div>
</x-guest-layout>