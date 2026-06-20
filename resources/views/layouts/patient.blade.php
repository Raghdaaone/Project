<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>بوابة المريض - لوحة التحكم </title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brandBlue: '#0a96d6ff', // الأزرق الملكي الداكن للزر الرئيسي
                        brandSky: '#38bdf8', // الأزرق السماوي للروابط والخطوط الخفيفة
                        bgGray: '#f7f7f7ff', // الخلفية الرمادية الفاتحة والمريحة جداً
                    }
                }
            }
        }
    </script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }
    </style>
    @stack('styles')
</head>

<body class="bg-bgGray text-gray-800 min-h-screen flex flex-col md:flex-row">

    <aside class="w-full md:w-64 bg-white border-l border-gray-100 shadow-sm flex flex-col justify-between p-5 min-h-screen">
        <div>
            <a href="{{ url('/') }}" class="flex items-center gap-3 px-2 py-4 border-b border-gray-50 mb-6 hover:opacity-90 transition">
                <div class="p-1 rounded-xl">
                    <img src="{{ asset('images/image copy.png') }}"
                        alt="شعار دوانا"
                        class="w-16 h-16 rounded-full mx-auto object-cover shadow-md border-2 border-brandSky/30 p-0.5">
                </div>
                <span class="font-bold text-gray-800 text-base">بوابة المريض</span>
            </a>

            <nav class="space-y-1.5" dir="rtl">
                @if(Auth::user()->patient)

                <div class="pt-2 pb-2 px-4 text-[10px] font-bold text-gray-400 uppercase tracking-wider text-right">الملف الطبي والخدمات</div>

                <a href="{{ route('patient.medical-record.show') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ Request::routeIs('patient.medical-record.show') ? 'bg-brandBlue text-white font-bold' : 'bg-blue-50/60 text-gray-600 hover:bg-blue-100 hover:text-brandBlue' }}">
                    <i class="fas fa-notes-medical text-base"></i>
                    <span>السجل الطبي</span>
                </a>

                <a href="{{ route('patient.reminders.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ Request::routeIs('patient.reminders.index') ? 'bg-brandBlue text-white font-bold' : 'bg-blue-50/60 text-gray-600 hover:bg-blue-100 hover:text-brandBlue' }}">
                    <i class="fas fa-clock text-base"></i>
                    <span>المنبهات الطبية</span>
                </a>

                <a href="{{ route('patient.medicines.search') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ Request::routeIs('patient.medicines.search') ? 'bg-brandBlue text-white font-bold' : 'bg-blue-50/60 text-gray-600 hover:bg-blue-100 hover:text-brandBlue' }}">
                    <i class="fas fa-search text-base"></i>
                    <span>البحث عن دواء</span>
                </a>

                <a href="{{ route('patient.healthcare-centers') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ Request::routeIs('patient.healthcare-centers') ? 'bg-brandBlue text-white font-bold' : 'bg-blue-50/60 text-gray-600 hover:bg-blue-100 hover:text-brandBlue' }}">
                    <i class="fas fa-hospital text-base"></i>
                    <span>المراكز الصحية</span>
                </a>
                @else
                <div class="flex items-center gap-3 px-4 py-3 bg-amber-50 text-amber-700 rounded-xl text-sm font-semibold mx-2">
                    <i class="fas fa-user-clock text-base"></i>
                    <span>إكمال الحساب أولاً</span>
                </div>
                @endif
            </nav>
        </div>

        <div class="border-t border-gray-50 pt-4 space-y-2">
            <a href="{{ route('patient.profile') }}"
                class="flex items-center justify-between w-full px-4 py-3 rounded-2xl transition-all duration-300 {{ Request::routeIs('patient.profile') ? 'bg-blue-50 text-brandSky font-bold' : 'bg-gray-50 text-gray-500 hover:bg-gray-100 hover:text-gray-800' }}">

                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-white shadow-sm flex items-center justify-center text-gray-400">
                        <i class="fas fa-user-cog text-sm {{ Request::routeIs('patient.profile') ? 'text-brandSky' : 'text-gray-400' }}"></i>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-bold leading-tight {{ Request::routeIs('patient.profile') ? 'text-brandSky' : 'text-gray-700' }}">الملف الشخصي</p>
                        <p class="text-[10px] text-gray-400 mt-0.5 font-medium">إعدادات الحساب الطبي</p>
                    </div>
                </div>

                <i class="fas fa-chevron-left text-[10px] opacity-40 {{ Request::routeIs('patient.profile') ? 'text-brandSky opacity-100' : '' }}"></i>
            </a>
            <button onclick="toggleLogoutModal(true)" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-red-500 hover:bg-red-50 transition text-right">
                <i class="fas fa-sign-out-alt"></i>
                <span>تسجيل الخروج</span>
            </button>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-h-screen overflow-x-hidden">
        <header class="h-16 bg-white border-b border-gray-100 flex items-center justify-between px-6 shadow-sm z-10">
            <div class="text-sm font-bold text-gray-700">
                مرحباً بك، <span class="text-brandSky">{{ Auth::user()->name }}</span>
            </div>

        </header>

        <main class="flex-1 p-6 md:px-8 md:pb-2 md:pt-2">

            @yield('content')
        </main>

        <footer class="bg-white border-t border-gray-100 py-4 text-center text-xs text-gray-400 font-medium">
            Copyright &copy; نظام الرعاية الطبية الذكية 2026
        </footer>
    </div>

    <div id="logoutModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4 z-50 animate-fade-in">
        <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl border border-gray-50 text-right">
            <h3 class="text-base font-bold text-gray-900 mb-2">تأكيد تسجيل الخروج</h3>
            <p class="text-xs text-gray-500 mb-6">هل أنتِ متأكدة من رغبتكِ في تسجيل الخروج والعودة للرئيسية؟</p>
            <div class="flex flex-row-reverse gap-3">
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="px-4 py-2 bg-red-500 text-white font-bold text-xs rounded-xl hover:bg-red-600 transition shadow-md shadow-red-100">
                    تسجيل الخروج
                </a>
                <button onclick="toggleLogoutModal(false)" class="px-4 py-2 bg-gray-50 text-gray-500 font-bold text-xs rounded-xl hover:bg-gray-100 transition">
                    إلغاء
                </button>
            </div>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
        </div>
    </div>

    <script>
        function toggleLogoutModal(show) {
            const modal = document.getElementById('logoutModal');
            if (show) modal.classList.remove('hidden');
            else modal.classList.add('hidden');
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- نضع شرط لارافيل بالخارج لكي لا يرتبك محرر الجافا سكريبت --}}
    @if(auth()->check() && auth()->user()->unreadNotifications->count() > 0)
    @php
    $notification = auth()->user()->unreadNotifications->first();
    @endphp

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: '{{ $notification->data["title"] ?? "تنبيه الدواء" }}',
                text: '{{ $notification->data["message"] ?? "" }}\nموعد الجرعة: {{ $notification->data["reminder_time"] ?? "" }}',
                icon: 'info',
                confirmButtonText: 'حسناً، تم تناول الجرعة ✔️',
                confirmButtonColor: '#0a96d6',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('/notifications/{{ $notification->id }}/mark-as-read', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    }).then(() => {
                        window.location.reload();
                    });
                }
            });
        });
    </script>
    @endif

    @stack('scripts')

</body>

</html>