@extends('layouts.admin')

@section('content')
<div class="container-fluid text-right" dir="rtl">
    <div class="d-sm-flex align-items-center justify-content-between mb-4 flex-row-reverse">
        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50 ml-1"></i> العودة لقائمة المستخدمين
        </a>
        <h1 class="h3 mb-0 text-gray-800">تعديل صلاحيات وبيانات الحساب</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger text-right">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="small font-weight-bold text-gray-700">الاسم الكامل</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-control">
                </div>
                
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label class="small font-weight-bold text-gray-700">البريد الإلكتروني</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-control text-left" dir="ltr">
                    </div>
                    <div class="form-group col-md-6">
                        <label class="small font-weight-bold text-gray-700">رقم الهاتف</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label class="small font-weight-bold text-gray-700">الصلاحية والدور</label>
                    <select name="role" required class="form-control">
                        <option value="patient" {{ old('role', $user->role) == 'patient' ? 'selected' : '' }}>مريض (Patient)</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>مدير نظام (Admin)</option>
                    </select>
                </div>

                <div class="border-top pt-3 mt-4">
                    <button type="submit" class="btn btn-success px-4">تحديث وتعديل الحساب</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary px-4 mr-2">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection