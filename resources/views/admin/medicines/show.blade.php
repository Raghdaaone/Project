@extends('layouts.admin')

@section('content')
<div class="row justify-content-center text-right" dir="rtl">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <!-- رأس البطاقة -->
            <div class="card-header py-3 d-flex justify-content-between align-items-center flex-row-reverse">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-pills ml-2"></i>تفاصيل الدواء: {{ $medicine->name }}</h6>
                <a href="{{ route('admin.medicines.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-right ml-1"></i> العودة للقائمة
                </a>
            </div>
            
            <!-- محتوى تفاصيل الدواء -->
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-right">
                        <tbody>
                            <tr>
                                <th style="width: 30%;" class="bg-light font-weight-bold text-gray-800">اسم الدواء</th>
                                <td class="font-weight-bold text-primary" style="font-size: 1.1rem;">{{ $medicine->name }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light font-weight-bold text-gray-800">التصنيف</th>
                                <td>
                                    <span class="badge badge-info px-3 py-2" style="font-size: 0.9rem;">
                                        {{ $medicine->category }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light font-weight-bold text-gray-800">الشكل الدوائي</th>
                                <td>
                                    <span class="badge badge-dark px-3 py-2" style="font-size: 0.9rem;">
                                        {{ $medicine->dosage_form }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light font-weight-bold text-gray-800">التركيز</th>
                                <td class="text-danger font-weight-bold">{{ $medicine->strength }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light font-weight-bold text-gray-800">المادة الفعالة</th>
                                <td>
                                    @if($medicine->activeIngredient)
                                        <span class="text-success font-weight-bold" style="font-size: 1rem;">
                                            <i class="fas fa-flask ml-1"></i> {{ $medicine->activeIngredient->name }}
                                        </span>
                                    @else
                                        <span class="text-muted">غير محددة</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light font-weight-bold text-gray-800">دواعي الاستعمال</th>
                                <td class="text-gray-900" style="line-height: 1.6;">
                                    <i class="fas fa-notes-medical text-warning ml-1"></i> {{ $medicine->indication ?? 'لا توجد بيانات مسجلة' }}
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light font-weight-bold text-gray-800">تاريخ الإضافة</th>
                                <td class="text-muted small">{{ $medicine->created_at->format('Y-m-d H:i') }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light font-weight-bold text-gray-800">آخر تحديث</th>
                                <td class="text-muted small">{{ $medicine->updated_at->format('Y-m-d H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <hr>

                <!-- أزرار التحكم السريعة بالأسفل -->
                <div class="d-flex justify-content-between flex-row-reverse mt-3">
                    <a href="{{ route('admin.medicines.edit', $medicine->id) }}" class="btn btn-warning text-dark font-weight-bold px-4 shadow-sm">
                        <i class="fas fa-edit ml-1"></i> تعديل هذا الدواء
                    </a>
                    
                    <form action="{{ route('admin.medicines.destroy', $medicine->id) }}" method="POST" onsubmit="return confirm('هل أنتِ متأكدة تماماً من حذف هذا الدواء نهائياً من النظام؟')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger px-4 shadow-sm">
                            <i class="fas fa-trash-alt ml-1"></i> حذف الدواء
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection