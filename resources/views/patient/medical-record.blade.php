@extends('layouts.patient')

@section('content')
<div class="max-w-6xl mx-auto space-y-6" dir="rtl">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <div class="text-right">
            <h1 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                <img src="{{ asset('images/k.png') }}" alt="شعار دوانا" class="w-16 h-16 rounded-full mx-auto object-cover shadow-md border-2 border-brandSky/30 p-0.5">
                <span>سجلي الطبي</span>
            </h1>
            <p class="text-xs text-gray-400 mt-1">تابع حالاتك الصحية، الأدوية الموصوفة والمواعيد بدقة</p>
        </div>

        <button onclick="openModal('addEntryModal')" class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-brandBlue text-white font-bold text-xs rounded-xl hover:bg-blue-800 transition shadow-lg shadow-blue-200/50 text-right">
            <i class="fas fa-plus"></i>
            <span>إضافة حالة جديدة</span>
        </button>
    </div>

    @if(session('success'))
    <div class="p-4 bg-blue-50 border border-blue-100 rounded-xl text-blue-700 text-xs font-semibold flex items-center justify-between">
        <span class="flex items-center gap-2">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </span>
    </div>
    @endif

    @if($errors->any())
    <div class="p-4 bg-red-50 border border-red-100 rounded-xl text-red-600 text-xs">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif


    <div class="space-y-4">
        @php

        $groupedHistory = $history->groupBy('disease_id');
        @endphp

        @forelse($groupedHistory as $diseaseId => $entries)
        @php
        // جلب بيانات المرض من أول سجل في المجموعة
        $firstEntry = $entries->first();
        $diseaseName = ($firstEntry->disease && trim($firstEntry->disease->Name) !== '') ? $firstEntry->disease->Name : 'مرض غير محدد';
        $realDiseaseId = $firstEntry->disease && $firstEntry->disease->Id ? $firstEntry->disease->Id : $diseaseId;
        @endphp

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 transition-all duration-200 hover:bg-slate-50/80 hover:shadow-md hover:border-blue-100">

            <div class="flex flex-col sm:items-start justify-center gap-3 text-right w-full sm:w-auto">
                <!-- اسم المرض -->
                <span class="inline-flex items-center gap-1 px-4 py-1.5 bg-blue-50 text-brandBlue rounded-full text-[14px] font-bold border border-blue-100">
                    <span class="text-brandBlue font-medium ml-0.5">المرض:</span>
                    {{ $diseaseName }}
                </span>

                <!-- مجموعة الأدوية التابعة لهذا المرض داخل نفس الكرت -->
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs text-gray-500 font-bold">الأدوية الموصوفة:</span>
                    @foreach($entries as $entry)
                    @php
                    $medicineName = ($entry->medicine && trim($entry->medicine->name) !== '') ? $entry->medicine->name : 'دواء غير محدد';
                    $medicineId = $entry->medicine_id ?? '';
                    @endphp
                    <div class="inline-flex items-center gap-1 bg-blue-50 text-brandBlue px-3 py-1 rounded-xl text-[14px] font-bold border border-blue-100 group relative">
                        <span>{{ $medicineName }}</span>

                        <!-- أزرار التحكم الخاصة بكل دواء على حدة (تعديل وحذف الدواء الفرعي) -->
                        <div class="flex items-center gap-1 mr-2 border-r border-blue-100 pr-1.5">
                            <button onclick="openEditModal('{{ $entry->id }}', '{{ $diseaseName }}', '{{ $medicineId }}', '{{ $realDiseaseId }}')" class="text-amber-500 hover:text-amber-700 transition p-0.5" title="تعديل هذا الدواء">
                                <i class="fas fa-pen text-[10px]"></i>
                            </button>
                            <form action="{{ route('patient.medical-record.destroy', $entry->id) }}" method="POST" onsubmit="return confirm('هل أنتِ متأكدة من حذف هذا الدواء من المجموعة؟ 🗑️');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 transition p-0.5" title="حذف الدواء">
                                    <i class="fas fa-times text-[11px]"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>

                <p class="text-[11px] text-gray-400 font-medium px-1">
                    تاريخ أول إضافة: {{ $firstEntry->created_at ? $firstEntry->created_at->format('Y-m-d') : 'غير محدد' }}
                </p>
            </div>

            <!-- شريط العمليات الأيسر بدون زر التنبيهات -->
            <div class="flex items-center gap-2 justify-end sm:justify-start">
                <!-- زر إضافة دواء جديد للمجموعة الحالية -->
                <button onclick="openAddAnotherMedicineModal('{{ $realDiseaseId }}', '{{ $diseaseName }}')" class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-brandBlue text-white font-bold text-xs rounded-xl hover:bg-blue-800 transition shadow-lg shadow-blue-200/50 text-right" title="إضافة دواء آخر لهذا المرض">
                    <i class="fas fa-plus text-sm"></i>
                </button>
            </div>

        </div>
        @empty
        <div class="col-span-full bg-white rounded-2xl border border-gray-100 py-12 flex flex-col items-center justify-center text-center shadow-sm">
            <img src="{{ asset('admin_assets/img/undraw_posting_photo.svg') }}" class="w-44 h-44 object-contain mb-4 opacity-70">
            <p class="text-sm font-medium text-gray-400">سجلكِ الطبي فارغ حالياً، يمكنك إضافة حالات جديدة بالزر بالأعلى.</p>
        </div>
        @endforelse
    </div>

    <!-- Modal 1: إضافة حالة طبية كاملة وجديدة لأول مرة -->
    <div id="addEntryModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-50 text-right animate-fade-in">
            <div class="flex items-center justify-between border-b border-gray-50 pb-3 mb-4">
                <h5 class="text-base font-bold text-gray-800">إضافة حالة طبية جديدة</h5>
                <button onclick="closeModal('addEntryModal')" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
            </div>
            <form action="{{ route('patient.medical-record.add') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-2">اختر المرض:</label>
                    <select id="diseaseSelect" onchange="fetchMedicines(this.value, 'medicineSelect')" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-brandSky focus:bg-white transition" name="disease_id" required>
                        <option value="" disabled selected>-- اختر المرض من القائمة --</option>
                        @foreach($diseases as $disease)
                        <option value="{{ $disease->Id }}">{{ $disease->Name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-2">اختر الدواء المصاحب:</label>
                    <select id="medicineSelect" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-brandSky focus:bg-white transition" name="medicine_id" required>
                        <option value="" disabled selected>-- يرجى اختيار المرض أولاً --</option>
                    </select>
                </div>
                <div class="flex justify-start gap-2 pt-3 border-t border-gray-50">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-brandBlue text-white font-bold text-xs rounded-xl hover:bg-blue-800 transition shadow-lg shadow-blue-200/50 text-right">حفظ السجل</button>
                    <button type="button" onclick="closeModal('addEntryModal')" class="px-4 py-2 bg-gray-100 text-gray-500 font-bold text-xs rounded-xl hover:bg-gray-200 transition">إلغاء</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 2: إضافة دواء إضافي لمرض محدد من داخل المجموعة -->
    <div id="addAnotherMedicineModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-50 text-right animate-fade-in">
            <div class="flex items-center justify-between border-b border-gray-50 pb-3 mb-4">
                <h5 class="text-base font-bold text-gray-800 flex items-center gap-1"><i class="fas fa-plus text-brandSky"></i> إضافة دواء آخر للمجموعة</h5>
                <button onclick="closeModal('addAnotherMedicineModal')" class="text-brandSky-400 hover:text-brandSky-600 ">&times;</button>
            </div>
            <form action="{{ route('patient.medical-record.add') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" id="anotherDiseaseId" name="disease_id">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-2">المرض المختار:</label>
                    <input type="text" id="anotherDiseaseName" class="w-full px-3 py-2.5 bg-gray-100 border border-gray-200 rounded-xl text-xs text-gray-500 outline-none font-bold" readonly>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-2">اختر الدواء الإضافي:</label>
                    <select id="anotherMedicineSelect" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-brandSky focus:bg-white transition" name="medicine_id" required>
                        <option value="" disabled selected> جاري تحميل الأدوية ...</option>
                    </select>
                </div>
                <div class="flex justify-start gap-2 pt-3 border-t border-gray-50">
                    <button type="submit" class="px-5 py-2.5 bg-brandSky text-white font-bold text-xs rounded-xl hover:bg-blue-800 transition shadow-lg shadow-blue-200/50">حفظ الدواء</button>
                    <button type="button" onclick="closeModal('addAnotherMedicineModal')" class="px-4 py-2 bg-gray-100 text-gray-500 font-bold text-xs rounded-xl hover:bg-gray-200 transition">إلغاء</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 3: تعديل دواء لحالة محددة -->
    <div id="editEntryModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-50 text-right animate-fade-in">
            <div class="flex items-center justify-between border-b border-gray-50 pb-3 mb-4">
                <h5 class="text-base font-bold text-gray-800">تعديل الدواء للحالة</h5>
                <button onclick="closeModal('editEntryModal')" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
            </div>
            <form id="editEntryForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-2">المرض:</label>
                    <input type="text" id="editDiseaseName" class="w-full px-3 py-2.5 bg-gray-100 border border-gray-200 rounded-xl text-xs text-gray-500 outline-none font-medium" readonly>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-2">اختر الدواء الجديد:</label>
                    <select class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-brandSky focus:bg-white transition" id="editMedicineSelect" name="medicine_id" required>
                        @foreach($medicines as $medicine)
                        <option value="{{ $medicine->id }}">{{ $medicine->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-start gap-2 pt-3 border-t border-gray-50">
                    <button type="submit" class="px-4 py-2 bg-amber-500 text-white font-bold text-xs rounded-xl hover:bg-amber-600 transition">تحديث الدواء</button>
                    <button type="button" onclick="closeModal('editEntryModal')" class="px-4 py-2 bg-gray-100 text-gray-500 font-bold text-xs rounded-xl hover:bg-gray-200 transition">إلغاء</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    }

    function fetchMedicines(diseaseId, targetSelectId) {
        const medicineSelect = document.getElementById(targetSelectId);
        medicineSelect.innerHTML = '<option value="" disabled selected>⏳ جاري البحث عن الأدوية المرتبطة...</option>';

        fetch(`/patient/medical-record/get-medicines/${diseaseId}`)
            .then(response => response.json())
            .then(data => {
                medicineSelect.innerHTML = '';
                if (data.length === 0) {
                    medicineSelect.innerHTML = '<option value="" disabled selected>⚠️ لا توجد أدوية مسجلة لهذا المرض</option>';
                } else {
                    medicineSelect.innerHTML = '<option value="" disabled selected>-- اختر الدواء --</option>';
                    data.forEach(med => {
                        medicineSelect.innerHTML += `<option value="${med.id}">${med.name}</option>`;
                    });
                }
            })
            .catch(error => {
                console.error('Error fetching medicines:', error);
                medicineSelect.innerHTML = '<option value="" disabled selected>❌ حدث خطأ في جلب الأدوية</option>';
            });
    }

    function openAddAnotherMedicineModal(diseaseId, diseaseName) {
        document.getElementById('anotherDiseaseId').value = diseaseId;
        document.getElementById('anotherDiseaseName').value = diseaseName;
        openModal('addAnotherMedicineModal');
        fetchMedicines(diseaseId, 'anotherMedicineSelect');
    }

    function openEditModal(id, diseaseName, currentMedicineId, currentDiseaseId) {
        document.getElementById('editEntryForm').action = `/patient/medical-record/update/${id}`;
        document.getElementById('editDiseaseName').value = diseaseName;
        document.getElementById('editMedicineSelect').value = currentMedicineId;

        let diseaseInput = document.getElementById('editDiseaseIdInput');
        if (!diseaseInput) {
            diseaseInput = document.createElement('input');
            diseaseInput.type = 'hidden';
            diseaseInput.id = 'editDiseaseIdInput';
            diseaseInput.name = 'disease_id';
            document.getElementById('editEntryForm').appendChild(diseaseInput);
        }
        diseaseInput.value = currentDiseaseId;

        openModal('editEntryModal');
    }

    window.onclick = function(event) {
        const modals = ['addEntryModal', 'addAnotherMedicineModal', 'editEntryModal'];
        modals.forEach(modalId => {
            const modal = document.getElementById(modalId);
            if (event.target === modal) {
                closeModal(modalId);
            }
        });
    }
</script>
@endpush