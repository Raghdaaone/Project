@extends('layouts.patient')

@section('content')
<div class="max-w-3xl mx-auto space-y-6 animate-fade-in" dir="rtl">

    <div class="flex justify-start">
        <a href="{{ route('patient.medicines.search') }}" class="flex items-center gap-2 text-brandSky font-bold text-gray-500 hover:text-brandBlue transition">
            <i class="fas fa-arrow-right"></i>
            <span>العودة إلى دليل البحث</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="p-6 bg-gradient-to-l from-blue-50/50 via-white to-white border-b border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-brandSky text-brandSky shadow-sm">
                <img src="{{ asset('images/image copy.png') }}"
                    alt="شعار دوانا"
                    class="w-16 h-16 rounded-full mx-auto object-cover shadow-md border-2 border-brandSky/30 p-0.5">

            </div>
            <div class="text-right space-y-0.5">
                <h2 class="text-lg font-bold text-gray-900">{{ $medicine->name }}</h2>
                <p class="text-gray-400">ملف الإرشادات الطبية المعتمد للدواء</p>
            </div>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4 border-b border-gray-50 text-right">

            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                <div class="text-brandSky text-sm"><i class="fas fa-layer-group"></i></div>
                <div>
                    <p class="text-[10px] text-gray-400 font-bold">التصنيف العلاجي</p>
                    <p class="font-bold text-gray-800">{{ $medicine->category }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                <div class="text-brandSky"><i class="fas fa-tablets"></i></div>
                <div>
                    <p class="text-[10px] text-gray-400 font-bold">الشكل الصيدلاني</p>
                    <p class=" font-bold text-gray-800">{{ $medicine->dosage_form }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                <div class="text-brandSky"><i class="fas fa-weight-hanging"></i></div>
                <div>
                    <p class="text-[10px] text-gray-400 font-bold">التركيز / القوة</p>
                    <p class=" font-mono font-bold text-gray-800">{{ $medicine->strength }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                <div class="text-brandSky"><i class="fas fa-flask"></i></div>
                <div>
                    <p class="text-[10px] text-gray-400 font-bold">المادة الفعالة (العلمية)</p>
                    <p class="font-bold text-brandBlue">{{ $medicine->activeIngredient->name ?? 'عامة / غير محددة' }}</p>
                </div>
            </div>

        </div>

        <div class="p-6 space-y-3 text-right">
            <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-notes-medical  text-brandSky "></i>
                <span>دواعي الاستعمال والإرشادات الطبية:</span>
            </h3>

            <div class="p-4 bg-blue-50/40 border border-blue-100/50 rounded-2xl">
                <p class="font-bold text-brandBlue">
                    {{ $medicine->indication ?? 'لا توجد تفاصيل أو إرشادات إضافية مسجلة لهذا الدواء حالياً في قاعدة البيانات.' }}
                </p>
            </div>
        </div>

        <div class="px-6 py-4 bg-amber-50/50 border-t border-amber-100/50 flex items-start gap-2.5 text-right">
            <i class="fas fa-exclamation-triangle text-amber-600 text-xs mt-0.5"></i>
            <p class="text-[10px] text-amber-700 font-medium leading-relaxed">
                * تنبيه طبي: هذه المعلومات استرشادية فقط ومأخوذة من ملفات الدواء الرسمية. لا تقم بتناول الدواء أو تغيير جرعته دون استشارة طبيبك المعالج أو الصيدلاني المختص.
            </p>
        </div>

    </div>
</div>
@endsection