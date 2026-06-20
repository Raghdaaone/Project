<?php

namespace App\Http\Controllers\Admin;

use App\Models\Medicine;
use App\Models\ActiveIngredient;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    // 1. عرض جدول الأدوية مع الفلترة والبحث الكامل
    public function index(Request $request)
    {
        $query = Medicine::with('activeIngredient');

        // 1. البحث التقليدي: يبحث عن الأدوية التي تبدأ بالحروف المدخلة (مثال: تكتب at يظهر Atorvastatin)
        if ($request->filled('search')) {
            $query->where('name', 'like', $request->search . '%');
        }

        // 2. الفلترة بالتصنيف العلاجي المنسدل (طابق دقيق)
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // 3. الفلترة بالشكل الدوائي المنسدل (طابق دقيق)
        if ($request->filled('dosage_form')) {
            $query->where('dosage_form', $request->dosage_form);
        }

        // 4. الفلترة بالمادة الفعالة المنسدلة (باستخدام المعرّف ID لضمان عملها 100%)
        if ($request->filled('ingredient_id')) {
            $query->where('ingredient_id', $request->ingredient_id);
        }

        $medicines = $query->latest()->paginate(10)->withQueryString();

        // جلب المواد الفعالة لعرضها في قائمة الخيارات المنسدلة للبحث
        $activeIngredients = \App\Models\ActiveIngredient::select('id', 'name')->get();

        return view('admin.medicines.index', compact('medicines', 'activeIngredients'));
    }
    // 2. واجهة إضافة دواء جديد
    public function create()
    {
        // جلب المواد الفعالة بشكل منظم ونظيف عبر الموديل الخاص بها
        $activeIngredients = ActiveIngredient::select('id', 'name')->get();

        return view('admin.medicines.create', compact('activeIngredients'));
    }

    // 3. استقبال وتخزين دواء جديد في قاعدة البيانات
    public function store(Request $request)
    {
        // إضافة الـ Validation لحماية قاعدة البيانات من أي قيم خاطئة أو فارغة
        $request->validate([
            'name'          => 'required|string|max:255',
            'category'      => 'required',
            'dosage_form'   => 'required',
            'strength'      => 'required|string',
            'indication'    => 'required|string',
            'ingredient_id' => 'required|exists:active_ingredient,id',
        ]);

        // طريقة تخزين آمنة ومباشرة عبر الموديل Eloquent
        $medicine = new Medicine();
        $medicine->name          = $request->input('name');
        $medicine->category      = $request->input('category');
        $medicine->dosage_form   = $request->input('dosage_form');
        $medicine->strength      = $request->input('strength');
        $medicine->indication    = $request->input('indication');
        $medicine->ingredient_id = $request->input('ingredient_id');
        $medicine->save();

        return redirect()->route('admin.medicines.index')
            ->with('success', 'تم حفظ الدواء الجديد بنجاح! 🎉');
    }

    // 4. عرض تفاصيل دواء معين (صفحة البطاقة الطبية)
    public function show(int $id)
    {
        // جلب الدواء مع المادة الفعالة الخاصة به، وإذا لم يجده يعطي صفحة 404 تلقائياً وبأمان
        $medicine = Medicine::with('activeIngredient')->findOrFail($id);

        return view('admin.medicines.show', compact('medicine'));
    }

    // 5. واجهة تعديل بيانات دواء حالي
    public function edit(int $id)
    {
        $medicine = Medicine::findOrFail($id);
        $activeIngredients = ActiveIngredient::select('id', 'name')->get();

        return view('admin.medicines.edit', compact('medicine', 'activeIngredients'));
    }

    // 6. حفظ التحديثات والتعديلات الجديدة
    public function update(Request $request, int $id)
    {
        $medicine = Medicine::findOrFail($id);

        $request->validate([
            'name'          => 'required|string|max:255',
            'category'      => 'required',
            'dosage_form'   => 'required',
            'strength'      => 'required|string',
            'indication'    => 'nullable|string',
            'ingredient_id' => 'required|exists:active_ingredient,id',
        ]);

        $medicine->name          = $request->input('name');
        $medicine->category      = $request->input('category');
        $medicine->dosage_form   = $request->input('dosage_form');
        $medicine->strength      = $request->input('strength');
        $medicine->indication    = $request->input('indication');
        $medicine->ingredient_id = $request->input('ingredient_id');
        $medicine->save();

        return redirect()->route('admin.medicines.index')
            ->with('success', 'تم تحديث بيانات الدواء بنجاح! ✏️');
    }

    // 7. حذف دواء نهائياً من النظام
    public function destroy(int $id)
    {
        $medicine = Medicine::findOrFail($id);
        $medicine->delete();

        return redirect()->route('admin.medicines.index')
            ->with('success', 'تم حذف الدواء من النظام بنجاح! 🗑️');
    }
}
