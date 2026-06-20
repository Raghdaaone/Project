@extends('layouts.admin')

@section('content')
<div class="container-fluid text-right" dir="rtl">

    <div class="d-sm-flex align-items-center justify-content-between mb-4 flex-row-reverse">
        <a href="{{ route('admin.medicines.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-user-plus fa-sm text-white-50 ml-1"></i> إضافة دواء جديد
        </a>
        <h1 class="h3 mb-0 text-gray-800"> إدارة الأدوية</h1>
    </div>






    @if(session('success'))
    <div class="alert alert-success text-right shadow-sm border-right-success" style="border-right: 5px solid;">
        {{ session('success') }}
    </div>
    @endif

    <div class="card shadow mb-4 text-right">
        <div class="card-header py-3 bg-light">
            <h6 class="m-0 font-weight-bold text-secondary"><i class="fas fa-search ml-2"></i>البحث المتقدم وتصفية الأدوية</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.medicines.index') }}" method="GET">
                @if(request()->filled('search'))
                <input type="hidden" name="search" value="{{ request('search') }}">
                @endif

                <div class="row flex-row-reverse">

                    <div class="col-md-4 mb-3">
                        <label class="small font-weight-bold text-dark">التصنيف:</label>
                        <select name="category" class="form-control">
                            <option value="">كل التصنيفات</option>
                            <option value="neurology" {{ request('category') == 'neurology' ? 'selected' : '' }}>neurology</option>
                            <option value="psychiatry" {{ request('category') == 'psychiatry' ? 'selected' : '' }}>psychiatry</option>
                            <option value="endocrinology" {{ request('category') == 'endocrinology' ? 'selected' : '' }}>endocrinology</option>
                            <option value="cardiovascular" {{ request('category') == 'cardiovascular' ? 'selected' : '' }}>cardiovascular</option>
                            <option value="bone" {{ request('category') == 'bone' ? 'selected' : '' }}>bone</option>
                        </select>
                    </div>

                    <div class="col-md-2 mb-3">
                        <label class="small font-weight-bold text-dark">الشكل الدوائي:</label>
                        <select name="dosage_form" class="form-control">
                            <option value="">كل الأشكال</option>
                            <option value="tablet" {{ request('dosage_form') == 'tablet' ? 'selected' : '' }}>tablet</option>
                            <option value="capsule" {{ request('dosage_form') == 'capsule' ? 'selected' : '' }}>capsule</option>
                            <option value="injection" {{ request('dosage_form') == 'injection' ? 'selected' : '' }}>injection</option>
                            <option value="syrup" {{ request('dosage_form') == 'syrup' ? 'selected' : '' }}>syrup</option>
                            <option value="patch" {{ request('dosage_form') == 'patch' ? 'selected' : '' }}>patch</option>
                            <option value="spray" {{ request('dosage_form') == 'spray' ? 'selected' : '' }}>spray</option>
                            <option value="effervescent tablet" {{ request('dosage_form') == 'effervescent tablet' ? 'selected' : '' }}>effervescent tablet</option>
                            <option value="oral solution" {{ request('dosage_form') == 'oral solution' ? 'selected' : '' }}>oral solution</option>
                            <option value="chewable tablet" {{ request('dosage_form') == 'chewable tablet' ? 'selected' : '' }}>chewable tablet</option>
                            <option value="gel" {{ request('dosage_form') == 'gel' ? 'selected' : '' }}>gel</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="small font-weight-bold text-dark">المادة الفعالة:</label>
                        <select name="ingredient_id" class="form-control">
                            <option value="">كل المواد</option>
                            @foreach($activeIngredients as $ingredient)
                            <option value="{{ $ingredient->id }}" {{ request('ingredient_id') == $ingredient->id ? 'selected' : '' }}>
                                {{ $ingredient->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 mb-3 d-flex align-items-end justify-content-start">
                        <button type="submit" class="btn btn-primary btn-block shadow-sm">تصفية <i class="fas fa-filter mr-1"></i></button>
                        @if(request()->hasAny(['search', 'category', 'dosage_form', 'ingredient_id']))
                        <a href="{{ route('admin.medicines.index') }}" class="btn btn-secondary mr-2" title="إعادة تعيين"><i class="fas fa-undo"></i></a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4 text-right">
        <div class="card-header py-3 bg-gradient-primary text-white">
            <h6 class="m-0 font-weight-bold">قائمة الأدوية</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered text-center" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-light text-dark">
                        <tr>
                            <th>اسم الدواء</th>
                            <th>التصنيف</th>
                            <th>الشكل الدوائي</th>
                            <th>التركيز</th>
                            <th>المادة الفعالة</th>
                            <th>العمليات الإدارية</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($medicines as $medicine)
                        <tr>
                            <td><strong>{{ $medicine->name }}</strong></td>
                            <td><span class="text-secondary small font-weight-bold">{{ $medicine->category }}</span></td>
                            <td><span class="badge badge-info p-2">{{ $medicine->dosage_form }}</span></td>
                            <td>{{ $medicine->strength }}</td>
                            <td>
                                <span class="text-primary font-weight-bold">
                                    {{ $medicine->activeIngredient->name ?? 'غير مرتبط بمادة' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.medicines.show', $medicine->id) }}" class="btn btn-info btn-sm btn-circle ml-1" title="عرض تفاصيل الدواء">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.medicines.edit', $medicine->id) }}" class="btn btn-warning btn-sm btn-circle text-dark ml-1" title="تعديل البيانات">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    <form action="{{ route('admin.medicines.destroy', $medicine->id) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنتِ متأكدة تماماً من حذف هذا الدواء نهائياً؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-circle" title="حذف الدواء من النظام">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-pills fa-2x mb-2 d-block text-gray-300"></i>
                                لم يتم العثور على أي أدوية تطابق معايير البحث والفلترة المحددة.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="d-flex justify-content-center mt-3">
                    {{ $medicines->links() }}
                </div>

            </div>
        </div>
    </div>
    @endsection