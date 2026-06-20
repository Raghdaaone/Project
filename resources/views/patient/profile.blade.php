@extends('layouts.patient')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 text-right" dir="rtl">

    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <h1 class="text-xl font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-user-circle text-brandSky"></i>
            <span>إعدادات الحساب والملف الطبي</span>
        </h1>
        <p class="text-xs text-gray-400 mt-1">تعديل بياناتك الشخصية، الطبية وكلمة المرور الخاصة بك</p>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-100 rounded-xl text-emerald-700 text-xs font-semibold">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-100 rounded-xl text-red-600 text-xs space-y-1">
            @foreach($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
        <div class="md:col-span-2 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-gray-700 border-b border-gray-50 pb-2 mb-4">البيانات الأساسية والطبية</h3>
            <form action="{{ route('patient.profile.update') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">الاسم الكامل:</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-brandSky focus:bg-white transition" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">البريد الإلكتروني (ثابت):</label>
                    <input type="email" value="{{ $user->email }}" class="w-full px-3 py-2.5 bg-gray-100 border border-gray-200 rounded-xl text-xs text-gray-400 outline-none font-medium" readonly>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">رقم الهاتف:</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-brandSky focus:bg-white transition">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1.5">العمر (بالسنوات):</label>
                        <input type="number" name="age" value="{{ old('age', $patient?->age) }}" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-brandSky focus:bg-white transition" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1.5">الوزن (كجم):</label>
                        <input type="number" name="weight" step="0.1" value="{{ old('weight', $patient?->weight) }}" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-brandSky focus:bg-white transition" required>
                    </div>
                </div>
                <div class="pt-2">
                    <button type="submit" class="px-5 py-2.5 bg-brandBlue text-white font-bold text-xs rounded-xl hover:bg-blue-800 transition shadow-md shadow-blue-100">حفظ التغييرات</button>
                </div>
            </form>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-gray-700 border-b border-gray-50 pb-2 mb-4">أمان الحساب</h3>
            <form action="{{ route('patient.profile.password') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">كلمة المرور الحالية:</label>
                    <input type="password" name="current_password" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-brandSky focus:bg-white transition" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">كلمة المرور الجديدة:</label>
                    <input type="password" name="new_password" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-brandSky focus:bg-white transition" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">تأكيد كلمة المرور الجديدة:</label>
                    <input type="password" name="new_password_confirmation" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-brandSky focus:bg-white transition" required>
                </div>
                <div class="pt-2">
                    <button type="submit" class="w-full py-2.5 bg-amber-500 text-white font-bold text-xs rounded-xl hover:bg-amber-600 transition shadow-md shadow-amber-100">تحديث كلمة المرور</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection