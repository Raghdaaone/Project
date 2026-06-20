@extends('layouts.patient')

@section('content')
<div class="max-w-6xl mx-auto py-2 px-2" dir="rtl">
    
    <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm text-center mb-8">
       
        <h1 class="text-2xl font-bold text-brandSky mb-2">المراكز والمستشفيات القريبة منك</h1>
        <p class="text-xs text-gray-400 font-medium mb-6">ابحث عن المركز الصحي المناسب بالاسم أو العنوان، وصنّف النتائج حسب التخصص الطبي</p>
        
        <form action="{{ route('patient.healthcare-centers') }}" method="GET" class="flex flex-col sm:flex-row justify-center gap-3 max-w-3xl mx-auto">
            
            <div class="relative flex-1">
                <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-brandSky">
                    <i class="fas fa-search text-brandSky"></i>
                </span>
                <input type="text" name="q" value="{{ $search ?? '' }}" 
                       class="w-full pl-4 pr-10 py-3 bg-bgGray rounded-xl text-xs font-medium border border-transparent focus:border-brandSky/40 focus:bg-white focus:outline-none transition-all duration-200" 
                       placeholder="ابحث باسم المركز أو العنوان...">
            </div>

            <div class="relative min-w-[180px]">
                <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 pointer-events-none">
                    <i class="fas fa-filter text-brandSky"></i>
                </span>
                <select name="specialty_id" class="w-full pl-4 pr-10 py-3 bg-bgGray rounded-xl text-xs font-bold border border-transparent focus:border-brandSky/40 focus:bg-white focus:outline-none appearance-none cursor-pointer transition-all duration-200">
                    <option value="">كل التخصصات</option>
                    @foreach($specialties as $specialty)
                        <option value="{{ $specialty->id }}" {{ (isset($specialtyId) && $specialtyId == $specialty->id) ? 'selected' : '' }}>
                            {{ $specialty->name }}
                        </option>
                    @endforeach
                </select>
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 pointer-events-none">
                    <i class="fas fa-chevron-down text-[10px]"></i>
                </span>
            </div>

            <button type="submit" class="px-6 py-3 bg-brandBlue hover:bg-brandBlue/90 text-white font-bold text-xs rounded-xl transition shadow-md shadow-blue-100 flex items-center justify-center gap-2">
                <span>بحث وتصفية</span>
            </button>
        </form>
    </div>

    <div class="mb-5 px-1">
        <p class="text-xs font-bold text-gray-500">
            تم العثور على <span class="text-brandBlue text-sm font-black">{{ $centers->count() }}</span> مؤسسة صحية
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($centers as $center)
            <div class="bg-white rounded-3xl p-6 border border-gray-50 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between relative overflow-hidden group">
                
                <div class="absolute top-0 right-0 left-0 h-[4px] bg-brandSky/10 group-hover:bg-brandSky transition-all duration-300"></div>
                
                <div>
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-brandBlue text-lg">
                                <i class="fas fa-clinic-medical"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 text-sm group-hover:text-brandBlue transition-colors">{{ $center->name }}</h3>
                                <p class="text-[11px] text-gray-400 font-medium mt-0.5">
                                    <i class="fas fa-map-marker-alt text-red-400 ml-1"></i> {{ $center->address }}
                                </p>
                            </div>
                        </div>
                        
                        <span class="text-[10px] font-bold px-2.5 py-1 rounded-lg bg-gray-50 text-gray-500 border border-gray-100 uppercase">
                            {{ $center->type == 'hospital' ? 'مستشفى' : 'مركز طبي' }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 gap-2 bg-bgGray/50 p-3.5 rounded-2xl text-[11px] font-semibold text-gray-600 mb-4">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-phone-alt text-green-500 w-4"></i>
                            <span dir="ltr" class="text-right w-full">{{ $center->phone }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-envelope text-amber-500 w-4"></i>
                            <span>{{ $center->email }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-clock text-brandSky w-4"></i>
                            <span>{{ $center->working_hours }}</span>
                        </div>
                    </div>

                    <div class="mb-5">
                        <p class="text-[10px] font-bold text-gray-400 mb-2"><i class="fas fa-hand-holding-medical"></i> التخصصات المتاحة:</p>
                        <div class="flex flex-wrap gap-1.5">
                            @forelse($center->specialties as $specialty)
                                <span class="text-[10px] font-bold px-2.5 py-1 bg-blue-50/40 text-gray-600 rounded-lg border border-blue-100/30">
                                    {{ $specialty->name }}
                                </span>
                            @empty
                                <span class="text-[10px] font-medium px-2.5 py-1 bg-gray-50 text-gray-400 rounded-lg">عيادة عامة</span>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2 border-t border-gray-50 pt-4 mt-auto">
                  
                    
                   <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($center->name . ' ' . $center->address) }}&query_place_id=&center={{ $center->latitude }},{{ $center->longitude }}" 
   target="_blank" 
   class="px-3 py-2.5 bg-white border border-gray-200 text-gray-600 font-bold text-[11px] rounded-xl text-center hover:bg-gray-50 hover:text-gray-800 transition flex items-center justify-center gap-1.5">
    <i class="fas fa-map-marked-alt text-brandSky"></i>
    <span>الموقع على الخريطة</span>
</a>
                </div>

            </div>
        @empty
            <div class="col-span-full bg-white rounded-3xl p-12 text-center border border-gray-100 shadow-sm">
                <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center mx-auto text-2xl mb-4">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h3 class="text-sm font-bold text-gray-800 mb-1">عذراً، لا توجد منشآت صحية مطابقة</h3>
                <p class="text-xs text-gray-400 font-medium">يرجى تعديل نص البحث أو اختيار تصنيف تخصصات آخر.</p>
            </div>
        @endforelse
    </div>

</div>
@endsection