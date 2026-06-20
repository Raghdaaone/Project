@extends('layouts.patient')

@section('content')
<div class="max-w-6xl mx-auto space-y-4 animate-fade-in">

    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
        
        <div class="text-center space-y-0.5">
            <div class="flex justify-center items-center gap-2 text-brandSky font-bold text-2xl">
                <img src="{{ asset('images/close-up-of-pills-therapeutic-drugs-thumbnail-74872.webp.png') }}" alt="Pills" class="w-20 h-20 object-contain">
                <h2 class="text-brandSky">دليل الأدوية الطبية</h2>
            </div>
            <p class="text-xs text-gray-400">ابحث باسم الدواء أو استخدم خيارات التصفية الذكية للوصول السريع</p>
        </div>

        <form action="{{ route('patient.medicines.search') }}" method="GET" class="space-y-3">
            
            <div class="max-w-2xl mx-auto relative">
                <input 
                    type="text" 
                    name="q" 
                    value="{{ request('q') }}"
                    placeholder="اكتب اسم الدواء..." 
                    class="w-full pl-12 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brandSky focus:bg-white transition-all text-right shadow-inner"
                >
                <div class="absolute left-4 top-3 text-brandSky">
                    <i class="fas fa-search"></i>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 pt-1" dir="rtl">
                
                <div class="text-right">
                    <label class="block text-xs font-bold text-gray-400 mb-1 mr-1">المادة الفعالة:</label>
                    <select name="ingredient_id" onchange="this.form.submit()" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:border-brandSky text-right">
                        <option value="">-- اختر المادة الفعالة --</option>
                        @foreach($activeIngredients as $ingredient)
                            <option value="{{ $ingredient->id }}" {{ request('ingredient_id') == $ingredient->id ? 'selected' : '' }}>
                                {{ $ingredient->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="text-right">
                    <label class="block text-xs font-bold text-gray-400 mb-1 mr-1">التصنيف العلاجي:</label>
                    <select name="category" onchange="this.form.submit()" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:border-brandSky text-right">
                        <option value="">كل التصنيفات</option>
                        <option value="neurology" {{ request('category') == 'neurology' ? 'selected' : '' }}>أعصاب</option>
                        <option value="psychiatry" {{ request('category') == 'psychiatry' ? 'selected' : '' }}>الطب النفسي </option>
                        <option value="endocrinology" {{ request('category') == 'endocrinology' ? 'selected' : '' }}>الغدد الصماء </option>
                        <option value="cardiovascular" {{ request('category') == 'cardiovascular' ? 'selected' : '' }}>القلب والأوعية الدموية</option>
                        <option value="bone" {{ request('category') == 'bone' ? 'selected' : '' }}>العظام</option>
                    </select>
                </div>

                <div class="text-right">
                    <label class="block text-xs font-bold text-gray-400 mb-1 mr-1">الشكل الدوائي:</label>
                    <select name="dosage_form" onchange="this.form.submit()" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:outline-none focus:border-brandSky text-right">
                        <option value="">-- اختر الشكل الدوائي --</option>
                       <option value="">كل الأشكال</option>
        <option value="tablet" {{ request('dosage_form') == 'tablet' ? 'selected' : '' }}>حبوب / أقراص </option>
        <option value="capsule" {{ request('dosage_form') == 'capsule' ? 'selected' : '' }}>كبسولات </option>
        <option value="injection" {{ request('dosage_form') == 'injection' ? 'selected' : '' }}>حقن </option>
        <option value="syrup" {{ request('dosage_form') == 'syrup' ? 'selected' : '' }}>شراب</option>
        <option value="patch" {{ request('dosage_form') == 'patch' ? 'selected' : '' }}>لصقة طبية</option>
        <option value="spray" {{ request('dosage_form') == 'spray' ? 'selected' : '' }}>بخاخ</option>
        <option value="effervescent tablet" {{ request('dosage_form') == 'effervescent tablet' ? 'selected' : '' }}>أقراص فوارة </option>
        <option value="oral solution" {{ request('dosage_form') == 'oral solution' ? 'selected' : '' }}>محلول للفم </option>
        <option value="chewable tablet" {{ request('dosage_form') == 'chewable tablet' ? 'selected' : '' }}>أقراص للمضغ </option>
        <option value="gel" {{ request('dosage_form') == 'gel' ? 'selected' : '' }}>جل </option>
                    </select>
                </div>

            </div>

            @if(request()->hasAny(['q', 'ingredient_id', 'category', 'dosage_form']))
                <div class="text-center pt-1">
                    <a href="{{ route('patient.medicines.search') }}" class="inline-block text-xs font-bold text-red-500 hover:underline">
                        <i class="fas fa-undo-alt ml-1"></i> إعادة تعيين الفلاتر وإظهار الكل
                    </a>
                </div>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border-2 border-brandBlue overflow-hidden ">
        
        <div class="px-6 py-3.5 border-b border-gray-50 flex justify-between items-center bg-gray-50/50" dir="rtl">
            <h3 class="font-bold text-sm text-gray-700">نتائج البحث المتاحة</h3>
            <span class="text-xs font-semibold bg-blue-50 text-brandBlue px-2.5 py-1 rounded-lg">
                عدد الأدوية: {{ $medicines->count() }}
            </span>
        </div>

        <div class="max-h-[420px] overflow-y-auto overflow-x-auto scrollbar-thin scrollbar-thumb-gray-200">
            <table class="w-full text-right border-collapse text-sm relative" dir="rtl">
                <thead class="sticky top-0 bg-gray-50 z-10 shadow-sm">
                    <tr class="text-gray-500 font-bold text-xs border-b border-gray-100">
                        <th class="p-4">إسم الدواء التجاري</th>
                        <th class="p-4">التصنيف الدوائي</th>
                        <th class="p-4">الشكل الصيدلاني</th>
                        <th class="p-4">التركيز</th>
                        <th class="p-4">المادة الفعالة</th>
                        <th class="p-4 text-center">التفاصيل الكاملة</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-gray-700 font-medium">
                    @forelse($medicines as $medicine)
                        <tr class="hover:bg-brandSky/10 transition-colors duration-150 border-b border-gray-100/50">
                            <td class="p-4 font-bold text-gray-900">{{ $medicine->name }}</td>
                            <td class="p-4">
                                <span class=" text-brandSky px-2.5 py-0.5 rounded-full text-xs">
                                    {{ $medicine->category }}
                                </span>
                            </td>
                            <td class="p-4 text-gray-500">{{ $medicine->dosage_form }}</td>
                            <td class="p-4 font-mono text-xs text-brandSky">
                                <span class="bg-blue-50 px-2 py-1 rounded-md">{{ $medicine->strength }}</span>
                            </td>
                            <td class="p-4 text-brandSky font-semibold">
                                <i class="fas fa-flask text-brandSky ml-1 opacity-70"></i>
                                {{ $medicine->activeIngredient->name ?? 'عامة / غير محددة' }}
                            </td>
                            <td class="p-4 text-center">
                                <a href="{{ route('patient.medicines.show', $medicine->id) }}" 
                                   class="inline-block px-2 py-1  text-brandBlue rounded-lg font-bold hover:bg-opacity-90 transition-all shadow-sm shadow-blue-150">
                                      <img src="{{ asset('images/image copy.png') }}"  alt="شعار دوانا" 
                                      class="w-8 h-8 rounded-full mx-auto object-cover shadow-md border-2 border-brandSky/30 p-0.5">
                                      عرض التفاصيل
                                </a>
                            </td>
                        </tr>
                    @empty
                    
                        <tr>
                            <td colspan="6" class="text-center p-12 text-gray-400">
                                <div class="space-y-2">
                                    <i class="fas fa-pills text-3xl text-gray-200"></i>
                                    <p class="text-xs">لا توجد أدوية تطابق خيارات التصفية الحالية.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection