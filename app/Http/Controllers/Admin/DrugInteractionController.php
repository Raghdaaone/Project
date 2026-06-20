<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DrugInteraction;
use Illuminate\Http\Request;

class DrugInteractionController extends Controller
{
    // // ===================================
    // // عرض كل التعارضات
    // // GET /api/admin/interactions
    // // ===================================
    // public function index(Request $request)
    // {
    //     // يجيب التعارضات مع أسماء الأدوية
    //     $interactions = DrugInteraction::with([
    //         'medicine1', // اسم الدواء الأول
    //         'medicine2'  // اسم الدواء الثاني
    //     ])->latest()->paginate(10);

    //     return response()->json($interactions);
    // }

    // // ===================================
    // // عرض تعارض واحد
    // // GET /api/admin/interactions/{id}
    // // ===================================
    // public function show($id)
    // {
    //     $interaction = DrugInteraction::with([
    //         'medicine1',
    //         'medicine2'
    //     ])->findOrFail($id);

    //     return response()->json($interaction);
    // }

    // // ===================================
    // // إضافة تعارض جديد بين دواءين
    // // POST /api/admin/interactions
    // // ===================================
    // public function store(Request $request)
    // {
    //     // التحقق من البيانات
    //     $request->validate([
    //         'medicine_id_1'    => 'required|exists:medicines,id',
    //         'medicine_id_2'    => 'required|exists:medicines,id',
    //         'interaction_type' => 'nullable|string',
    //         'description'      => 'nullable|string',
    //         'severity'         => 'nullable|in:low,moderate,high,critical',
    //     ], [
    //         'medicine_id_1.required' => 'الدواء الأول مطلوب',
    //         'medicine_id_2.required' => 'الدواء الثاني مطلوب',
    //         'medicine_id_1.exists'   => 'الدواء الأول غير موجود في النظام',
    //         'medicine_id_2.exists'   => 'الدواء الثاني غير موجود في النظام',
    //     ]);

    //     // التأكد أن الدواءين مختلفان
    //     if ($request->medicine_id_1 === $request->medicine_id_2) {
    //         return response()->json([
    //             'message' => 'لا يمكن إضافة تعارض بين نفس الدواء'
    //         ], 422);
    //     }

    //     // حفظ التعارض
    //     $interaction = DrugInteraction::create([
    //         'medicine_id_1'    => $request->medicine_id_1,
    //         'medicine_id_2'    => $request->medicine_id_2,
    //         'interaction_type' => $request->interaction_type,
    //         'description'      => $request->description,
    //         'severity'         => $request->severity,
    //     ]);

    //     return response()->json([
    //         'message'     => 'تم إضافة التعارض بنجاح ✅',
    //         'interaction' => $interaction,
    //     ], 201);
    // }

    // // ===================================
    // // حذف تعارض
    // // DELETE /api/admin/interactions/{id}
    // // ===================================
    // public function destroy($id)
    // {
    //     $interaction = DrugInteraction::findOrFail($id);
    //     $interaction->delete();

    //     return response()->json([
    //         'message' => 'تم حذف التعارض بنجاح ✅'
    //     ]);
    // }
public function index()
{
    return response()->json(
        DrugInteraction::with([
            'ingredientOne',
            'ingredientTwo'
        ])->paginate(10)
    );
}
public function store(Request $request)
{
    $request->validate([
        'ingredient_id_1' => 'required|exists:active_ingredient,id',
        'ingredient_id_2' => 'required|exists:active_ingredient,id',
        'reason' => 'required|string',
        'side_effects' => 'required|string',
    ]);

    $interaction = DrugInteraction::create(
        $request->all()
    );

    return response()->json([
        'message' => 'تم إضافة التعارض',
        'data' => $interaction,
    ]);
}
public function destroy($id)
{
    DrugInteraction::findOrFail($id)->delete();

    return response()->json([
        'message' => 'تم حذف التعارض',
    ]);
}


}