<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\PatientHistory;
use App\Models\MedicationReminder;
use App\Models\Disease;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TreatmentProtocol;

class MedicalRecordController extends Controller
{
    public function showRecord()
    {
        $patient = Auth::user()->patient;

        if (!$patient) {
            return redirect()->route('patient.complete-profile')
                ->with('error', 'يرجى إكمال ملفك الطبي أولاً');
        }

        $history = PatientHistory::where('patient_id', $patient->id)
            ->with(['disease', 'medicine'])
            ->get();

        $activeDiseaseIds = TreatmentProtocol::distinct()->pluck('disease_id');
        $diseases = Disease::whereIn('Id', $activeDiseaseIds)
            ->select('Id', 'Name')
            ->get();
        $medicines = Medicine::select('id', 'name')->get();

        return view('patient.medical-record', compact('history', 'diseases', 'medicines'));
    }
    public function getMedicinesByDisease($diseaseId)
    {
        $protocols = \App\Models\TreatmentProtocol::where('disease_id', $diseaseId)
            ->with('medicine')
            ->get();

        $medicines = $protocols->map(function ($protocol) {
            return [
                'id' => $protocol->medicine->id ?? '',
                'name' => $protocol->medicine->name ?? 'دواء غير معروف'
            ];
        })->filter(function ($med) {
            return $med['id'] != '';
        });

        return response()->json($medicines->values());
    }

    public function addMedicalEntry(Request $request)
    {
        $request->validate([
            'disease_id'  => 'required|exists:diseases,Id',
            'medicine_id' => 'required|exists:medicines,id',
        ]);

        $patient = Auth::user()->patient;

        $exists = PatientHistory::where('patient_id', $patient->id)
            ->where('disease_id', $request->disease_id)
            ->where('medicine_id', $request->medicine_id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'هذه الحالة المرضية والدواء مضافان بالفعل في سجلك! ⚠️');
        }

        $entry = PatientHistory::create([
            'patient_id'  => $patient->id,
            'disease_id'  => $request->disease_id,
            'medicine_id' => $request->medicine_id,
        ]);


        return redirect()->back()->with('success', 'تم إضافة المرض والدواء بنجاح إلى سجلك الطبي! 🎉');
    }
    public function updateMedicalEntry(Request $request, int $id)
    {
        $request->validate([
            'disease_id'  => 'required|exists:diseases,Id',
            'medicine_id' => 'required|exists:medicines,id',
        ]);

        $patient = Auth::user()->patient;
        $entry = PatientHistory::where('id', $id)->where('patient_id', $patient->id)->firstOrFail();

        if ($request->filled('medicine_id') && $request->medicine_id != $entry->medicine_id) {
            MedicationReminder::where('history_id', $entry->id)->delete();
        }

        $entry->update([
            'disease_id'  => $request->disease_id,
            'medicine_id' => $request->medicine_id,
        ]);

        return redirect()->back()->with('success', 'تم تحديث الدواء للحالة بنجاح ✏️✅');
    }

    public function destroyMedicalEntry(int $id)
    {
        $patient = Auth::user()->patient;
        $entry = PatientHistory::where('id', $id)->where('patient_id', $patient->id)->firstOrFail();

        MedicationReminder::where('history_id', $entry->id)->delete();

        $entry->delete();

        return redirect()->back()->with('success', 'تم حذف الحالة الطبية وتنبيهاتها بالكامل بنجاح! 🗑️');
    }
}
