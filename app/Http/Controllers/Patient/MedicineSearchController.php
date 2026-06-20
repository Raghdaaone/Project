<?php

namespace App\Http\Controllers\Patient;

use App\Models\Medicine;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ActiveIngredient;
class MedicineSearchController extends Controller
{
   
   public function search(Request $request)
    {
        $query = Medicine::with('activeIngredient');

        if ($request->filled('q')) {
            $query->where('name', 'LIKE', $request->input('q') . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('dosage_form')) {
            $query->where('dosage_form', $request->input('dosage_form'));
        }

        if ($request->filled('ingredient_id')) {
            $query->where('ingredient_id', $request->input('ingredient_id'));
        }

        $medicines = $query->latest()->get();
        
        $activeIngredients = ActiveIngredient::select('id', 'name')->get();

        return view('patient.medicines.search', compact('medicines', 'activeIngredients'));
    }
    public function show(int $id)
    {
        $medicine = Medicine::with('activeIngredient')->findOrFail($id);

        return view('patient.medicines.show', compact('medicine'));
    }
}