<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TreatmentProtocol;
use Illuminate\Http\Request;

class TreatmentProtocolController extends Controller
{
//     // ===================================
//     // عرض كل البروتوكولات
//     // GET /api/admin/protocols
//     // GET /api/admin/protocols?disease_id=1
//     // ===================================
//     public function index(Request $request)
//     {
//         $query = TreatmentProtocol::with([
//             'disease', // اسم المرض
//             'medicine' // اسم الدواء
//         ]);

//         // فلترة حسب المرض
//         // مفيدة لما تبي تشوف أدوية مرض معين
//         if ($request->filled('disease_id')) {
//             $query->where('disease_id', $request->disease_id);
//         }

//         $protocols = $query->latest()->paginate(10);
//         return response()->json($protocols);
//     }

//     // ===================================
//     // عرض بروتوكول واحد
//     // GET /api/admin/protocols/{id}
//     // ===================================
//     public function show($id)
//     {
//         $protocol = TreatmentProtocol::with([
//             'disease',
//             'medicine'
//         ])->findOrFail($id);

//         return response()->json($protocol);
//     }

//     // ===================================
//     // إضافة بروتوكول = ربط مرض بدواء
//     // POST /api/admin/protocols
//     // ===================================
//     public function store(Request $request)
//     {
//         // التحقق من البيانات
//         $request->validate([
//             'disease_id'     => 'required|exists:diseases,id',
//             'medicine_id'    => 'required|exists:medicines,id',
//             'priority_level' => 'nullable|integer|min:1',
//             'notes'          => 'nullable|string',
//         ], [
//             'disease_id.required'  => 'المرض مطلوب',
//             'medicine_id.required' => 'الدواء مطلوب',
//             'disease_id.exists'    => 'المرض غير موجود في النظام',
//             'medicine_id.exists'   => 'الدواء غير موجود في النظام',
//         ]);

//         // التأكد أن هذا الربط مش موجود مسبقاً
  
// $exists = TreatmentProtocol::where('disease_id', $request->disease_id)
//                                    ->where('medicine_id', $request->medicine_id)
//                                    ->exists();

//         if ($exists) {
//             return response()->json([
//                 'message' => 'هذا الدواء مرتبط بهذا المرض مسبقاً'
//             ], 422);
//         }

//         // حفظ البروتوكول
//         $protocol = TreatmentProtocol::create([
//             'disease_id'     => $request->disease_id,
//             'medicine_id'    => $request->medicine_id,
//             'priority_level' => $request->priority_level ?? 1,
//             'notes'          => $request->notes,
//         ]);

//         return response()->json([
//             'message'  => 'تم ربط المرض بالدواء بنجاح ✅',
//             'protocol' => $protocol->load('disease', 'medicine'),
//         ], 201);
//     }

//     // ===================================
//     // تعديل بروتوكول
//     // PUT /api/admin/protocols/{id}
//     // ===================================
//     public function update(Request $request, $id)
//     {
//         $protocol = TreatmentProtocol::findOrFail($id);

//         $request->validate([
//             'disease_id'     => 'required|exists:diseases,id',
//             'medicine_id'    => 'required|exists:medicines,id',
//             'priority_level' => 'nullable|integer|min:1',
//             'notes'          => 'nullable|string',
//         ]);

//         $protocol->update([
//             'disease_id'     => $request->disease_id,
//             'medicine_id'    => $request->medicine_id,
//             'priority_level' => $request->priority_level,
//             'notes'          => $request->notes,
//         ]);

//         return response()->json([
//             'message'  => 'تم تعديل البروتوكول بنجاح ✅',
//             'protocol' => $protocol->load('disease', 'medicine'),
//         ]);
//     }

//     // ===================================
//     // حذف بروتوكول
//     // DELETE /api/admin/protocols/{id}
//     // ===================================
//     public function destroy($id)
//     {
//         $protocol = TreatmentProtocol::findOrFail($id);
//         $protocol->delete();

//         return response()->json([
//             'message' => 'تم حذف البروتوكول بنجاح ✅'
//         ]);
//     }

public function index()
{
    return response()->json(
        TreatmentProtocol::with([
            'disease',
            'medicine'
        ])->paginate(10)
    );
}

public function store(Request $request)
{
    $request->validate([
        'disease_id' => 'required|exists:diseases,id',
        'medicine_id' => 'required|exists:medicines,id',
        'priority_level' => 'required|integer',
    ]);

    $protocol = TreatmentProtocol::create(
        $request->all()
    );

    return response()->json([
        'message' => 'تم إضافة البروتوكول',
        'data' => $protocol,
    ]);
}
public function update(Request $request, int $id)
{
    $protocol = TreatmentProtocol::findOrFail($id);

    $request->validate([
        'disease_id' => 'required|exists:diseases,id',
        'medicine_id' => 'required|exists:medicines,id',
        'priority_level' => 'required|integer',
    ]);

    $protocol->update($request->all());

    return response()->json([
        'message' => 'تم تعديل البروتوكول',
    ]);
}

public function destroy(int $id)
{
    TreatmentProtocol::findOrFail($id)->delete();

    return response()->json([
        'message' => 'تم حذف البروتوكول',
    ]);
}
}