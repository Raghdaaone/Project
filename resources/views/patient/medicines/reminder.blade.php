@extends('layouts.patient')

@section('content')
<div class="p-6 max-w-5xl mx-auto space-y-6" dir="rtl">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <div class="text-right flex items-center gap-4">
            <div>
                <img src="{{ asset('images/image copy 3.png') }}"
                    alt="شعار دوانا"
                    class="w-16 h-16 rounded-full mx-auto object-cover shadow-md border-2 border-brandSky/30 p-0.5">
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800">المنبهات الطبية ومواعيد الجرعات</h2>
                <p class="text-xs text-gray-400 mt-1">أضف وتابع مواعيد جرعات أدويتكِ المسجلة في السجل الطبي لضمان الالتزام بها</p>
            </div>
        </div>

        <button onclick="openAddReminderModal()" class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-brandBlue text-white font-bold text-xs rounded-xl hover:bg-blue-800 transition shadow-lg shadow-blue-200/50 text-right">
            <i class="fas fa-plus"></i>
            <span>إضافة تنبيه</span>
        </button>
    </div>

    @if(session('success'))
    <div class="p-4 bg-blue-50 border border-blue-100 rounded-xl text-blue-700 text-xs font-semibold flex items-center gap-2">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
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

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($reminders as $reminder)
        {{-- التحقق من أن الدواء الموصوف ما زال موجوداً ولم يُحذف --}}
        @if($reminder->patientHistory && $reminder->patientHistory->medicine)
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between gap-4 transition-all duration-200 hover:shadow-md hover:border-blue-100 relative overflow-hidden group">

            <div class="absolute inset-0 bg-gradient-to-l from-slate-50/0 to-blue-50/30 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>

            <div class="relative z-10 space-y-3 text-right">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1.5 bg-blue-50 text-brandBlue border border-blue-100 rounded-xl text-xs font-bold flex items-center gap-1.5 shadow-sm">
                        <img src="{{ asset('images/image copy 2.png') }}" alt="شعار دوانا" class="w-5 h-5 rounded-full ">
                        {{ $reminder->patientHistory->medicine->name }}
                    </span>
                    <span class="px-3 py-1.5 bg-blue-50 text-brandBlue border border-blue-100 rounded-xl text-xs font-bold flex items-center gap-1.5 shadow-sm">
                        المرض: {{ $reminder->patientHistory->disease->Name ?? 'غير محدد' }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-2 bg-slate-50 p-3 rounded-xl border border-slate-100/80">
                    <div class="text-xs text-gray-500 flex items-center gap-1.5">
                        <span class="text-slate-400">الوقت:</span>
                        <strong class="text-gray-800 font-bold text-sm">
                            {{ \Carbon\Carbon::parse($reminder->reminder_time)->format('h:i A') }}
                        </strong>
                    </div>
                    <div class="text-xs text-gray-500 flex items-center gap-1.5">
                        <span class="text-slate-400">التكرار:</span>
                        <span class="px-2 py-0.5 bg-white text-gray-700 rounded-md font-bold text-[11px] border border-gray-100">
                            @if($reminder->frequency == 'Daily') يومياً
                            @elseif($reminder->frequency == 'Weekly') أسبوعياً
                            @elseif($reminder->frequency == 'Monthly') شهرياً
                            @else {{ $reminder->frequency }} @endif
                        </span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 flex items-center justify-end gap-2 pt-2 border-t border-slate-50">
                <button onclick="openEditModal('{{ $reminder->id }}', '{{ \Carbon\Carbon::parse($reminder->reminder_time)->format('H:i') }}' , '{{ $reminder->frequency }}', '{{ $reminder->history_id }}', '{{ $reminder->patientHistory->medicine->name }}')"
                    class="px-4 py-2 bg-blue-50 text-brandSky border border-brandSky hover:bg-brandSky hover:text-white rounded-xl transition text-xs font-bold flex items-center gap-1">
                    <i class="fas fa-pen text-[10px]"></i> تعديل الموعد
                </button>

                <form action="{{ route('patient.reminders.destroy', $reminder->id) }}" method="POST" onsubmit="return confirm('هل أنتِ متأكدة من حذف هذا التنبيه؟');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-50 text-red-500 border border-red-100 hover:bg-red-500 hover:text-white rounded-xl transition text-xs font-bold flex items-center gap-1">
                        <i class="fas fa-trash-alt text-[10px]"></i> حذف التنبيه
                    </button>
                </form>
            </div>
        </div>
        @endif
        @empty
        <div class="col-span-full bg-white rounded-2xl border border-gray-100 py-16 flex flex-col items-center justify-center text-center shadow-sm">
            <p class="text-sm font-bold text-gray-400">لا توجد منبهات مضافة حالياً لجرعاتك الطبية.</p>
            <p class="text-xs text-gray-400 mt-1">اضغط على زر "إضافة تنبيه" بالأعلى لجدولة مواعيد أدويتك.</p>
        </div>
        @endforelse
    </div>
</div>

{{-- نافذة إضافة منبه جديد --}}
<div id="addReminderModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4 z-50 transition-all duration-200">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-50 text-right mx-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                إضافة منبه جديد
            </h3>
            <button onclick="closeModal('addReminderModal')" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
        </div>

        <form action="{{ route('patient.reminders.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-2">اختر الدواء (من سجلك الطبي):</label>
                <select name="history_id" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-brandSky focus:bg-white transition font-medium">
                    <option value="" disabled selected>-- حدد الدواء المراد تذكيرك به --</option>
                    @foreach($patientHistories as $historyItem)
                    @if($historyItem->medicine)
                    <option value="{{ $historyItem->id }}">
                        دواء: {{ $historyItem->medicine->name }} (مرض: {{ $historyItem->disease->Name ?? 'غير محدد' }})
                    </option>
                    @endif
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-2">وقت التذكير:</label>
                    <input type="time" name="reminder_time" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-brandSky focus:bg-white transition text-center font-bold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-2">معدل التكرار:</label>
                    <select name="frequency" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-brandSky focus:bg-white transition font-medium">
                        <option value="Daily">يومياً </option>
                        <option value="Weekly">أسبوعياً </option>
                        <option value="Monthly">شهرياً </option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-2 pt-4 border-t border-slate-100 mt-6">
                <button type="submit" class="flex-1 py-2.5 bg-brandSky text-white rounded-xl text-xs font-bold hover:bg-opacity-90 transition">
                    تفعيل المنبه
                </button>
                <button type="button" onclick="closeModal('addReminderModal')" class="px-4 py-2.5 bg-gray-100 text-gray-500 rounded-xl text-xs font-bold hover:bg-gray-200 transition">
                    إلغاء
                </button>
            </div>
        </form>
    </div>
</div>

{{-- نافذة تعديل التنبيه --}}
<div id="editReminderModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4 z-50 transition-all duration-200">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-50 text-right mx-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="text-sm font-bold text-gray-800 flex items-center gap-1.5">
                تعديل التنبيه
            </h3>
            <button onclick="closeModal('editReminderModal')" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
        </div>

        <form id="editReminderForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-2">الدواء المرتبط بالتنبيه:</label>
                {{-- حقل مخفي لإرسال المعرّف للـ Controller لمنع أخطاء الـ validation --}}
                <input type="hidden" id="modal_edit_history_id" name="history_id">
                {{-- مربع نصي لعرض اسم الدواء للمريض بشكل مقروء --}}
                <div id="modal_medicine_name_display" class="w-full px-3 py-2.5 bg-gray-100 border border-gray-200 rounded-xl text-xs font-medium text-gray-700">
                    جاري تحميل اسم الدواء...
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-2">وقت التذكير الجديد:</label>
                    <input type="time" id="modal_reminder_time" name="reminder_time" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs text-center font-bold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-2">معدل التكرار:</label>
                    <select id="modal_frequency" name="frequency" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs">
                        <option value="Daily">يومياً </option>
                        <option value="Weekly">أسبوعياً </option>
                        <option value="Monthly">شهرياً </option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-2 mt-6 pt-4 border-t border-slate-100">
                <button type="submit" class="flex-1 py-2.5 bg-amber-500 text-white rounded-xl text-xs font-bold hover:bg-amber-600 transition">
                    حفظ التحديثات
                </button>
                <button type="button" onclick="closeModal('editReminderModal')" class="px-4 py-2.5 bg-gray-100 text-gray-500 rounded-xl text-xs font-bold hover:bg-gray-200 transition">
                    إلغاء
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddReminderModal() {
        const modal = document.getElementById('addReminderModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function openEditModal(id, currentTime, currentFrequency, historyId, medicineName) {
        const modal = document.getElementById('editReminderModal');
        const form = document.getElementById('editReminderForm');

        document.getElementById('modal_reminder_time').value = currentTime;
        document.getElementById('modal_frequency').value = currentFrequency;
        document.getElementById('modal_edit_history_id').value = historyId;
        document.getElementById('modal_medicine_name_display').innerText = medicineName;

        form.action = `/patient/reminders/${id}`;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    }

    window.onclick = function(event) {
        const modals = ['addReminderModal', 'editReminderModal'];
        modals.forEach(modalId => {
            const modal = document.getElementById(modalId);
            if (event.target === modal) {
                closeModal(modalId);
            }
        });
    }
</script>
@endsection