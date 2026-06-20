<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\MedicationReminder;
use App\Models\PatientHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicationReminderController extends Controller
{
    public function index()
    {
        $patient = Auth::user()->patient;

        if (!$patient) {
            return redirect()->route('patient.complete-profile')
                ->with('error', 'يرجى إكمال ملفك الطبي أولاً ⚠️');
        }

        $reminders = MedicationReminder::whereHas('patientHistory', function ($query) use ($patient) {
            $query->where('patient_id', $patient->id);
        })
            ->with(['patientHistory.disease', 'patientHistory.medicine'])
            ->get();
        $patientHistories = PatientHistory::where('patient_id', $patient->id)
            ->with(['medicine', 'disease'])
            ->get();

        return view('patient.medicines.reminder', compact('reminders', 'patientHistories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'history_id'    => 'required|exists:patient_history,id',
            'reminder_time' => 'required|date_format:H:i',
            'frequency'     => 'required|string',
            'is_active'     => 'nullable|boolean'
        ]);

        $patient = Auth::user()->patient;

        $ownsHistory = PatientHistory::where('id', $request->history_id)
            ->where('patient_id', $patient->id)
            ->exists();

        if (!$ownsHistory) {
            return redirect()->back()->with('error', 'غير مصرح لك بإنشاء تنبيه لهذا السجل الطبي ⚠️');
        }

        $reminder = MedicationReminder::create([
            'history_id'    => $request->history_id,
            'reminder_time' => $request->reminder_time,
            'frequency'     => $request->frequency,
            'is_active'     => $request->is_active ?? true
        ]);

        return redirect()->back()->with('success', 'تم تفعيل منبه الجرعة بنجاح! ⏰✅');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'reminder_time' => 'nullable|date_format:H:i',
            'frequency'     => 'nullable|string',
            'is_active'     => 'nullable|boolean'
        ]);

        $patient = Auth::user()->patient;

        $reminder = MedicationReminder::where('id', $id)
            ->whereHas('patientHistory', function ($query) use ($patient) {
                $query->where('patient_id', $patient->id);
            })->firstOrFail();

        $reminder->update([
            'reminder_time' => $request->reminder_time ?? $reminder->reminder_time,
            'frequency'     => $request->frequency ?? $reminder->frequency,
            'is_active'     => $request->has('is_active') ? $request->is_active : $reminder->is_active
        ]);

        return redirect()->back()->with('success', 'تم تحديث تنبيه الجرعة بنجاح ✏️⏰');
    }

    public function destroy(int $id)
    {
        $patient = Auth::user()->patient;

        $reminder = MedicationReminder::where('id', $id)
            ->whereHas('patientHistory', function ($query) use ($patient) {
                $query->where('patient_id', $patient->id);
            })->firstOrFail();

        $reminder->delete();

        return redirect()->back()->with('success', 'تم حذف تنبيه الموعد بنجاح 🗑️');
    }
}
