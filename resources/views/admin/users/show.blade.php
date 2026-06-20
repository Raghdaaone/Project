@extends('layouts.admin')

@section('content')
<div class="container-fluid text-right" dir="rtl">
    
    <div class="d-sm-flex align-items-center justify-content-between mb-4 flex-row-reverse">
        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50 ml-1"></i> العودة لقائمة المستخدمين
        </a>
        <h1 class="h3 mb-0 text-gray-800">تفاصيل حساب المستخدم</h1>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card shadow mb-4 text-center py-4">
                <div class="card-body">
                    <div class="mb-3">
                        @if($user->role === 'admin')
                            <i class="fas fa-user-shield fa-4x text-warning"></i>
                        @else
                            <i class="fas fa-user-injured fa-4x text-info"></i>
                        @endif
                    </div>
                    <h5 class="font-weight-bold text-gray-800 mb-1">{{ $user->name }}</h5>
                    <p class="text-muted small mb-3">{{ $user->email }}</p>
                    
                    <span class="badge {{ $user->role === 'admin' ? 'badge-warning' : 'badge-info' }} p-2 px-3">
                        {{ $user->role === 'admin' ? 'مدير نظام' : 'مريض' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">المعلومات التفصيلية والسجل المعرفي</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered text-right">
                        <tbody>
                            <tr>
                                <th class="bg-light" style="width: 30%">الرقم المعرف الموحد (ID):</th>
                                <td>{{ $user->id }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">الاسم الكامل:</th>
                                <td>{{ $user->name }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">البريد الإلكتروني الحالي:</th>
                                <td class="text-left" dir="ltr">{{ $user->email }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">رقم الهاتف المصاحب:</th>
                                <td>{{ $user->phone ?? '— لا يوجد رقم هاتف مسجل —' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">حالة الحساب الحالية:</th>
                                <td>
                                    <span class="text-{{ $user->is_active ? 'success' : 'danger' }} font-weight-bold">
                                        <i class="fas fa-circle sm ml-1" style="font-size: 9px"></i>
                                        {{ $user->is_active ? 'حساب نشط ومفعل' : 'حساب معطل وموقوف' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">تاريخ تسجيل الحساب:</th>
                                <td>{{ $user->created_at ? $user->created_at->format('Y-m-d H:i') : 'غير متوفر' }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="mt-4 border-top pt-3 d-flex justify-content-start">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary px-4 ml-2">
                            <i class="fas fa-pen ml-1"></i> تعديل البيانات
                        </a>
                        
                        @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route($user->is_active ? 'admin.users.deactivate' : 'admin.users.activate', $user->id) }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn {{ $user->is_active ? 'btn-warning' : 'btn-success' }} px-4">
                                    <i class="fas {{ $user->is_active ? 'fa-user-slash' : 'fa-user-check' }} ml-1"></i>
                                    {{ $user->is_active ? 'تعطيل الحساب' : 'تفعيل الحساب' }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection