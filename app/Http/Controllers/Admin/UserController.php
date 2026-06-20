<?php

namespace App\Http\Controllers\Admin;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
      // عرض + بحث
    public function index(Request $request)
    {
        $query = User::query();

        // بحث
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', $request->search.'%')
                  ->orWhere('email', 'like',$request->search.'%')
                  ->orWhere('phone', 'like', $request->search.'%');
            });
        }

        // فلترة حسب الدور
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }
    public function create()
    {
        
      return view('admin.users.create');

     

    }

    // حفظ مستخدم جديد
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'phone'    => 'nullable|string|max:20',
            'role'     => 'required|in:admin,patient',
        ], [
            'name.required'      => 'الاسم مطلوب',
            'email.required'     => 'البريد الإلكتروني مطلوب',
            'email.unique'       => 'البريد مستخدم مسبقاً',
            'password.required'  => 'كلمة المرور مطلوبة',
            'password.confirmed' => 'كلمة المرور غير متطابقة',
            'role.required'      => 'الدور مطلوب',
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'phone'     => $request->phone,
            'role'      => $request->role,
            'is_active' => true,
        ]);

       return redirect()->route('admin.users.index')->with('success', 'تم إضافة الحساب بنجاح ✅');
       
    }

    // فورم التعديل
    public function edit(int $id)
    {
       $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    

    }

    // حفظ التعديل
    public function update(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'phone' => 'nullable|string|max:20',
            'role'  => 'required|in:admin,patient',
        ]);

        $user->update($request->only('name', 'email', 'phone', 'role'));

      return redirect()->route('admin.users.index')->with('success', 'تم تعديل بيانات الحساب بنجاح ✅');
    
    }

    // تفعيل
    public function activate(int $id)
    {
        User::findOrFail($id)->update(['is_active' => true]);

return redirect()->back()->with('success', 'تم تفعيل الحساب بنجاح وهو الآن نشط ✅');
    }

  

public function deactivate(int $id)
{
    $user = User::findOrFail($id);
    if ($user->id == Auth::id()) {
      return redirect()->back()->with('error', 'لا يمكنك تعطيل حسابك الحالي الذي تستخدمه!');
    }

    $user->update([
        'is_active' => false
    ]);

   return redirect()->back()->with('success', 'تم تعطيل الحساب بنجاح بنجاح 🚫');
}


    public function show(int $id)
{
    $user = User::findOrFail($id);
   return view('admin.users.show', compact('user'));
}
}
