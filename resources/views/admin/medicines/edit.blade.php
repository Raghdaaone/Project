@extends('layouts.admin')

@section('content')
<div class="row justify-content-center text-right" dir="rtl">
    <div class="col-lg-8">
        <div class="card shadow mb-4 text-right">
            <div class="card-header py-3 d-flex justify-content-between align-items-center flex-row-reverse">
                <h6 class="m-0 font-weight-bold text-warning">✏️ تعديل بيانات الدواء: "{{ $medicine->name }}"</h6>
                <a href="{{ route('admin.medicines.index') }}" class="btn btn-secondary btn-sm">إلغاء والعودة</a>
            </div>
            <div class="card-body">

                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('admin.medicines.update', $medicine->id) }}" method="POST">
                    @csrf
                    @method('PUT') <!-- 🌟 تعليمة ضرورية جداً في لارافيل لإعلام السيرفر بأنها عملية تحديث (Update) -->

                    <div class="row">
                        <!-- اسم الدواء -->
                        <div class="col-md-6 form-group mb-3">
                            <label for="name" class="font-weight-bold text-gray-800">اسم الدواء</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $medicine->name) }}" required>
                        </div>

                        <!-- 🌟 قائمة التصنيف العلاجي مع اختيار القيمة المخزنة مسبقاً -->
                        <div class="col-md-6 form-group mb-3">
                            <label for="category" class="font-weight-bold text-gray-800">التصنيف (Category)</label>
                            <select class="form-control" id="category" name="category" required>
                                <option value="neurology" {{ old('category', $medicine->category) == 'neurology' ? 'selected' : '' }}>neurology</option>
                                <option value="psychiatry" {{ old('category', $medicine->category) == 'psychiatry' ? 'selected' : '' }}>psychiatry</option>
                                <option value="endocrinology" {{ old('category', $medicine->category) == 'endocrinology' ? 'selected' : '' }}>endocrinology</option>
                                <option value="cardiovascular" {{ old('category', $medicine->category) == 'cardiovascular' ? 'selected' : '' }}>cardiovascular</option>
                                <option value="bone" {{ old('category', $medicine->category) == 'bone' ? 'selected' : '' }}>bone</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <!-- 🌟 قائمة الشكل الدوائي بالخيارات المحددة مع اختيار القيمة المخزنة مسبقاً -->
                        <div class="col-md-6 form-group mb-3">
                            <label for="dosage_form" class="font-weight-bold text-gray-800">الشكل الدوائي </label>
                            <select class="form-control" id="dosage_form" name="dosage_form" required>
                                <option value="tablet" {{ old('dosage_form', $medicine->dosage_form) == 'tablet' ? 'selected' : '' }}>tablet</option>
                                <option value="capsule" {{ old('dosage_form', $medicine->dosage_form) == 'capsule' ? 'selected' : '' }}>capsule</option>
                                <option value="injection" {{ old('dosage_form', $medicine->dosage_form) == 'injection' ? 'selected' : '' }}>injection</option>
                                <option value="syrup" {{ old('dosage_form', $medicine->dosage_form) == 'syrup' ? 'selected' : '' }}>syrup</option>
                                <option value="patch" {{ old('dosage_form', $medicine->dosage_form) == 'patch' ? 'selected' : '' }}>patch</option>
                                <option value="spray" {{ old('dosage_form', $medicine->dosage_form) == 'spray' ? 'selected' : '' }}>spray</option>
                                <option value="effervescent tablet" {{ old('dosage_form', $medicine->dosage_form) == 'effervescent tablet' ? 'selected' : '' }}>effervescent tablet</option>
                                <option value="oral solution" {{ old('dosage_form', $medicine->dosage_form) == 'oral solution' ? 'selected' : '' }}>oral solution</option>
                                <option value="chewable tablet" {{ old('dosage_form', $medicine->dosage_form) == 'chewable tablet' ? 'selected' : '' }}>chewable tablet</option>
                                <option value="gel" {{ old('dosage_form', $medicine->dosage_form) == 'gel' ? 'selected' : '' }}>gel</option>
                            </select>
                        </div>

                        <!-- حقل التركيز -->
                        <div class="col-md-6 form-group mb-3">
                            <label for="strength" class="font-weight-bold text-gray-800">التركيز</label>
                            <input type="text" class="form-control" id="strength" name="strength" value="{{ old('strength', $medicine->strength) }}" required>
                        </div>
                    </div>

                    <!-- المادة الفعالة المرتبطة -->
                    <div class="form-group mb-3">
                        <label for="ingredient_id" class="font-weight-bold text-gray-800">المادة الفعالة </label>
                        <select class="form-control" id="ingredient_id" name="ingredient_id" required>
                            @foreach($activeIngredients as $ingredient)
                            <option value="{{ $ingredient->id }}" {{ old('ingredient_id', $medicine->ingredient_id) == $ingredient->id ? 'selected' : '' }}>
                                {{ $ingredient->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 🌟 حقل دواعي الاستعمال الذكي (يجلب القيمة الحالية ويسمح بالاختيار أو الكتابة الحرة) -->
                    <div class="form-group mb-4">
                        <label for="indication" class="font-weight-bold text-gray-800">دواعي الاستعمال (Indication) <span class="text-secondary small">(اختر للتعديل أو اكتب بحرية)</span></label>
                        <input list="indications-list" class="form-control" id="indication" name="indication" value="{{ old('indication', $medicine->indication) }}" placeholder="ابتدئي بالكتابة للتصفية أو عدلي يدوياً...">

                        <datalist id="indications-list">
                            <option value="alzheimer's disease">
                            <option value="anxiety">
                            <option value="bipolar disorder">
                            <option value="depression">
                            <option value="diabetes mellitus">
                            <option value="epilepsy">
                            <option value="hypercholesterolemia">
                            <option value="hypertension">
                            <option value="migraine">
                            <option value="migraine prophylaxis">
                            <option value="multiple sclerosis">
                            <option value="osteoarthritis">
                            <option value="parkinson's disease">
                            <option value="schizophrenia">
                            <option value="type 2 diabetes">
                            <option value="hypothyroidism">
                            <option value="hypertension/arrhythmia">
                            <option value="heart failure">
                            <option value="heart failure with CKD">
                            <option value="heart failure acute">
                            <option value="cardiovascular risk reduction">
                            <option value="osteoporosis">
                            <option value="angina pectoris">
                            <option value="osteoporosis/vitamin D deficiency">
                            <option value="osteoarthritis topical">
                            <option value="rheumatoid arthritis">
                            <option value="gout">
                            <option value="bipolar depression">
                        </datalist>
                    </div>

                    <hr>

                    <div class="text-left">
                        <button type="submit" class="btn btn-warning text-dark px-5 shadow-sm font-weight-bold">تحديث البيانات</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection