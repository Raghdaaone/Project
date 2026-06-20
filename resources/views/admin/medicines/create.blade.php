@extends('layouts.admin')

@section('content')
<div class="row justify-content-center text-right" dir="rtl">
    <div class="col-lg-8">
        <div class="card shadow mb-4 text-right">
            <div class="card-header py-3 d-flex justify-content-between align-items-center flex-row-reverse">
                <h6 class="m-0 font-weight-bold text-primary">➕ إضافة دواء جديد </h6>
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

                <form action="{{ route('admin.medicines.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label for="name" class="font-weight-bold text-gray-800">اسم الدواء</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                        </div>

                        <div class="col-md-6 form-group mb-3">
                            <label for="category" class="font-weight-bold text-gray-800">التصنيف</label>
                            <select class="form-control" id="category" name="category" required>
                                <option value=""> </option>
                                <option value="neurology" {{ old('category') == 'neurology' ? 'selected' : '' }}>neurology</option>
                                <option value="psychiatry" {{ old('category') == 'psychiatry' ? 'selected' : '' }}>psychiatry</option>
                                <option value="endocrinology" {{ old('category') == 'endocrinology' ? 'selected' : '' }}>endocrinology</option>
                                <option value="cardiovascular" {{ old('category') == 'cardiovascular' ? 'selected' : '' }}>cardiovascular</option>
                                <option value="bone" {{ old('category') == 'bone' ? 'selected' : '' }}>bone</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label for="dosage_form" class="font-weight-bold text-gray-800">الشكل الدوائي </label>
                            <select class="form-control" id="dosage_form" name="dosage_form" required>
                                <option value=""> </option>
                                <option value="tablet" {{ old('dosage_form') == 'tablet' ? 'selected' : '' }}>tablet</option>
                                <option value="capsule" {{ old('dosage_form') == 'capsule' ? 'selected' : '' }}>capsule</option>
                                <option value="injection" {{ old('dosage_form') == 'injection' ? 'selected' : '' }}>injection</option>
                                <option value="syrup" {{ old('dosage_form') == 'syrup' ? 'selected' : '' }}>syrup</option>
                                <option value="patch" {{ old('dosage_form') == 'patch' ? 'selected' : '' }}>patch</option>
                                <option value="spray" {{ old('dosage_form') == 'spray' ? 'selected' : '' }}>spray</option>
                                <option value="effervescent tablet" {{ old('dosage_form') == 'effervescent tablet' ? 'selected' : '' }}>effervescent tablet</option>
                                <option value="oral solution" {{ old('dosage_form') == 'oral solution' ? 'selected' : '' }}>oral solution</option>
                                <option value="chewable tablet" {{ old('dosage_form') == 'chewable tablet' ? 'selected' : '' }}>chewable tablet</option>
                                <option value="gel" {{ old('dosage_form') == 'gel' ? 'selected' : '' }}>gel</option>
                            </select>
                        </div>

                        <div class="col-md-6 form-group mb-3">
                            <label for="strength" class="font-weight-bold text-gray-800">التركيز</label>
                            <input type="text" class="form-control" id="strength" name="strength" value="{{ old('strength') }}" required>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="ingredient_id" class="font-weight-bold text-gray-800">المادة الفعالة </label>
                        <select class="form-control" id="ingredient_id" name="ingredient_id" required>
                            <option value=""> </option>
                            @foreach($activeIngredients as $ingredient)
                            <option value="{{ $ingredient->id }}" {{ old('ingredient_id') == $ingredient->id ? 'selected' : '' }}>
                                {{ $ingredient->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-4">
                        <label for="indication" class="font-weight-bold text-gray-800">دواعي الاستعمال <span class="text-secondary small"></span> </label>
                        <input list="indications-list" class="form-control" id="indication" name="indication" value="{{ old('indication') }}" required>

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
                        <button type="submit" class="btn btn-primary px-5 shadow-sm">حفظ الدواء</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection