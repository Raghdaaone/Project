<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\HealthcareCenter;
use App\Models\Specialty; 
use Illuminate\Http\Request;

class PatientCenterApiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('q'); 
        $specialtyId = $request->input('specialty_id'); 

        // هنا نستخدم اسم العلاقة 'specialties' كما هي معرفة في الموديل الخاص بكِ
        $centers = HealthcareCenter::with('specialties')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'LIKE', "%{$search}%")
                             ->orWhere('address', 'LIKE', "%{$search}%");
            })
            ->when($specialtyId, function ($query, $specialtyId) {
                return $query->whereHas('specialties', function($q) use ($specialtyId) {
                    // التعديل السحري: اسم الجدول يبدأ بحرف كابيتال 'Specialty.id' ليطابق الموديل الخاص بكِ
                    $q->where('Specialty.id', $specialtyId); 
                });
            })
            ->get();

        $specialties = Specialty::all();

        return view('patient.healthcare-centers', compact('centers', 'specialties', 'search', 'specialtyId'));
    }
}