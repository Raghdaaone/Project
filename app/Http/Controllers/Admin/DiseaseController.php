<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Disease;
use Illuminate\Http\Request;

class DiseaseController extends Controller
{
    // ===================================
    // عرض كل الأمراض + بحث
    // GET /api/admin/diseases
    // ===================================
    // public function index(Request $request)
    // {
    //     $query = Disease::query();

    //     // بحث في اسم المرض أو العلاج
    //     if ($request->filled('search')) {
    //         $search = $request->search;
    //         $query->where(function($q) use ($search) {
    //             // استخدام الأسماء المطابقة لقاعدة البيانات
    //             $q->where('name', 'like', '%'.$search.'%')
    //               ->orWhere('Treatments', 'like', '%'.$search.'%');
    //         });
    //     }

    //     // جلب النتائج مع Pagination
    //     $diseases = $query->paginate(10);
    //     return response()->json($diseases);
    // }

    // // ===================================
    // // عرض مرض واحد بالتفصيل
    // // GET /api/admin/diseases/{id}
    // // ===================================
    // public function show(int $id)
    // {
    //     // يجيب المرض مع أعراضه وبروتوكولات علاجه
    //     $disease = Disease::with([
    //         'symptoms',                    // أعراض المرض
    //         'treatmentProtocols.medicine'  // أدوية المرض
    //     ])->findOrFail($id);

    //     return response()->json($disease);
    // }

    // // ===================================
    // // إضافة مرض جديد
    // // POST /api/admin/diseases
    // // ===================================
    // public function store(Request $request)
    // {
    //     // التحقق من البيانات المدخلة (الأسماء مطابقة للداتابيز)
    //     $request->validate([
    //         'name'       => 'required|string|max:255',
    //         'Treatments' => 'nullable|string',
    //     ], [
    //         'name.required' => 'اسم المرض مطلوب',
    //     ]);

    //     // حفظ المرض في قاعدة البيانات
    //     $disease = Disease::create([
    //         'name'       => $request->name,
    //         'Treatments' => $request->Treatments,
    //     ]);

    //     return response()->json([
    //         'message' => 'تم إضافة المرض بنجاح ✅',
    //         'disease' => $disease,
    //     ], 201);
    // }

    // // ===================================
    // // تعديل مرض موجود
    // // PUT /api/admin/diseases/{id}
    // // ===================================
    // public function update(Request $request, int $id)
    // {
    //     // إيجاد المرض أو إرجاع 404
    //     $disease = Disease::findOrFail($id);

    //     // التحقق من البيانات
    //     $request->validate([
    //         'name'       => 'required|string|max:255',
    //         'Treatments' => 'nullable|string',
    //     ]);

    //     // تحديث البيانات
    //     $disease->update([
    //         'name'       => $request->Name,
    //         'Treatments' => $request->Treatments,
    //     ]);

    //     return response()->json([
    //         'message' => 'تم تعديل المرض بنجاح ✅',
    //         'disease' => $disease,
    //     ]);
    // }

    // // ===================================
    // // حذف مرض
    // // DELETE /api/admin/diseases/{id}
    // // ===================================
    // public function destroy(int $id)
    // {
    //     // إيجاد المرض أو إرجاع 404
    //     $disease = Disease::findOrFail($id);
        
    //     // حذف المرض
    //     $disease->delete();

    //     return response()->json([
    //         'message' => 'تم حذف المرض بنجاح ✅'
    //     ]);
    // }


public function index(Request $request)
{
    $query = Disease::query();

    if ($request->filled('search')) {
        $query->where(
            'Name',
            'like',
            '%'.$request->search.'%'
        );
    }

    return response()->json(
        $query->paginate(10)
    );
}
public function store(Request $request)
{
    $request->validate([
        'Name' => 'required|string|max:255',
        'Treatments' => 'nullable|string',
    ]);

    $disease = Disease::create([
        'Name' => $request->Name,
        'Treatments' => $request->Treatments,
    ]);

    return response()->json([
        'message' => 'تم إضافة المرض',
        'data' => $disease,
    ]);
}

public function update(Request $request,int $id)
{
    $disease = Disease::findOrFail($id);

    $request->validate([
        'Name' => 'required|string|max:255',
        'Treatments' => 'nullable|string',
    ]);

    $disease->update($request->all());

    return response()->json([
        'message' => 'تم تعديل المرض',
    ]);
}
public function destroy(int $id)
{
    Disease::findOrFail($id)->delete();

    return response()->json([
        'message' => 'تم حذف المرض',
    ]);
}
}