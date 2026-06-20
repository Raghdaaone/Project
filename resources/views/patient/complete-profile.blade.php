@extends('layouts.patient')

@section('content')
<div class="flex items-center justify-center min-h-[calc(100vh-12rem)] py-6" dir="rtl">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl shadow-gray-100/70 border border-gray-100 p-8 text-right">

        <div class="text-center mb-8">
            <h1 class="text-xl font-bold text-gray-800 mb-2">إكمال البيانات الطبية</h1>
            <p class="text-xs text-gray-400">يرجى تعبئة الحقول الأساسية أدناه لفتح لوحة التحكم بالكامل</p>
        </div>

        @if($errors->any())
        <div class="mb-5 p-4 bg-red-50 border border-red-100 rounded-xl text-red-600 text-xs leading-relaxed">
            <ul class="list-disc list-inside mb-0 px-1">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('patient.complete-profile.submit') }}" method="POST" class="space-y-5">
            @csrf

            <input type="hidden" name="email" value="{{ Auth::user()->email }}">

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-2">الجنس</label>
                <div class="grid grid-cols-2 gap-4">
                    <div id="maleBox" onclick="selectGender('male')" class="btn-gender-box flex flex-col items-center justify-center p-4 bg-gray-50/50 border border-gray-200/60 rounded-xl cursor-pointer transition-all hover:bg-gray-100/50">
                        <i class="fas fa-mars text-lg text-blue-500 mb-1.5"></i>
                        <span class="text-xs font-bold text-gray-600">ذكر</span>
                        <input type="radio" name="gender" id="genderMale" value="male" class="hidden" required>
                    </div>
                    <div id="femaleBox" onclick="selectGender('female')" class="btn-gender-box flex flex-col items-center justify-center p-4 bg-gray-50/50 border border-gray-200/60 rounded-xl cursor-pointer transition-all hover:bg-gray-100/50">
                        <i class="fas fa-venus text-lg text-pink-500 mb-1.5"></i>
                        <span class="text-xs font-bold text-gray-600">أنثى</span>
                        <input type="radio" name="gender" id="genderFemale" value="female" class="hidden" required>
                    </div>
                </div>
                @error('gender')
                <p class="text-red-500 text-xs text-right mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-2">تاريخ الميلاد</label>
                <div class="relative">
                    <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 pointer-events-none">
                        <i class="fa-solid fa-calendar-days text-sm"></i>
                    </span>
                    <input type="date" id="age" name="age" value="{{ old('age') }}" required
                        onchange="validateAgeLive()"
                        class="w-full pr-10 pl-4 py-3 bg-gray-50/50 border border-gray-200/70 rounded-xl text-sm focus:outline-none focus:border-brandSky focus:bg-white transition text-right font-medium">
                </div>
                <div id="ageWarningBox" class="hidden mt-3 p-3 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl text-xs leading-relaxed">
                    ⚠️ <strong>تنويه المسؤولية الطبية:</strong> السن المدخل أقل من 19 سنة. لا يجوز المتابعة إلا بموافقة واستشارة ولي الأمر وتحت إشرافه المباشر.
                </div>
                @error('age')
                <p class="text-red-500 text-sm text-right mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-2">الوزن (كجم)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 pointer-events-none">
                        <i class="fa-solid fa-weight-scale text-sm"></i>
                    </span>
                    <input type="number" id="weight" name="weight" value="{{ old('weight') }}" required min="35" max="250" step="0.1" placeholder="مثال: 70 (المسموح من 35 إلى 250)"
                        class="w-full pr-10 pl-4 py-3 bg-gray-50/50 border border-gray-200/70 rounded-xl text-sm focus:outline-none focus:border-brandSky focus:bg-white transition text-right font-medium placeholder-gray-300">
                </div>
                @error('weight')
                <p class="text-red-500 text-xs text-right mt-1">{{ $message }}</p>
                @enderror
            </div>
            <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude', '32.8872') }}">
            <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude', '13.1913') }}">

            <div class="pt-3">
                <button type="submit" class="w-full bg-brandBlue text-white py-3.5 rounded-xl font-bold text-sm hover:bg-blue-800 transition shadow-lg shadow-blue-200/50">
                    حفظ البيانات والانتقال للسجل الطبي
                </button>
            </div>
        </form>

    </div>
</div>
@endsection

@push('styles')
<style>
    /* كلاسات تفاعلية مخصصة لتغيير مظهر صناديق اختيار الجنس بسلاسة عند الضغط */
    .btn-gender-box.selected-male {
        background-color: #eff6ff !important;
        border-color: #3b82f6 !important;
    }

    .btn-gender-box.selected-male span {
        color: #1e40af !important;
    }

    .btn-gender-box.selected-female {
        background-color: #fdf2f8 !important;
        border-color: #ec4899 !important;
    }

    .btn-gender-box.selected-female span {
        color: #be185d !important;
    }
</style>
@endpush

@push('scripts')
<script>
    // دالة التحكم في تبديل وتحديد الجنس برمجياً وضمان تفعيل القيمة بشكل حقيقي
    function selectGender(gender) {
        document.getElementById('maleBox').classList.remove('selected-male');
        document.getElementById('femaleBox').classList.remove('selected-female');

        if (gender === 'male') {
            document.getElementById('maleBox').classList.add('selected-male');
            document.getElementById('genderMale').checked = true;
        } else if (gender === 'female') {
            document.getElementById('femaleBox').classList.add('selected-female');
            document.getElementById('genderFemale').checked = true;
        }
    }

    // قراءة واستعادة حالة المدخلات القديمة بأمان تام لتفادي الأخطاء
    document.addEventListener("DOMContentLoaded", function() {
        const oldGender = "{{ old('gender') }}";
        if (oldGender === 'male') {
            selectGender('male');
        } else if (oldGender === 'female') {
            selectGender('female');
        }
    });

    // استقطاب إحداثيات الـ GPS الجغرافية للمريض تلقائياً وتخزينها في الحقول المخفية
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            if (document.getElementById('latitude')) {
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
            }
        });
    }

    function validateAgeLive() {
        const birthDateInput = document.getElementById('age').value;
        const warningBox = document.getElementById('ageWarningBox');

        if (!birthDateInput) return;

        const birthDate = new Date(birthDateInput);
        const today = new Date();

        // حساب الفارق بالسنوات
        let age = today.getFullYear() - birthDate.getFullYear();
        const monthDiff = today.getMonth() - birthDate.getMonth();

        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }

        // إظهار أو إخفاء صندوق إخلاء المسؤولية لولي الأمر ديناميكياً
        if (age < 19 && age >= 0) {
            warningBox.classList.remove('hidden');
        } else {
            warningBox.classList.add('hidden');
        }
    }

    // تشغيل التحقق تلقائياً عند تحميل الصفحة إذا كانت هناك قيم قديمة
    document.addEventListener("DOMContentLoaded", function() {
        validateAgeLive();
    });
</script>
@endpush