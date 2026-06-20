@extends('layouts.admin')

@section('content')
<div class="container-fluid text-right" dir="rtl">

    <div class="d-sm-flex align-items-center justify-content-between mb-4 flex-row-reverse">
        <a href="{{ route('admin.users.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-user-plus fa-sm text-white-50 ml-1"></i> إضافة حساب جديد
        </a>
        <h1 class="h3 mb-0 text-gray-800"> إدارة المستخدمين</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show text-right" role="alert">
            {{ session('success') }}
            <button type="button" class="close mr-auto ml-0" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show text-right" role="alert">
            {{ session('error') }}
            <button type="button" class="close mr-auto ml-0" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body py-3">
            <form id="filterForm" method="GET" action="{{ route('admin.users.index') }}" class="row justify-content-start">
                <input type="hidden" name="search" id="hiddenSearchInput" value="{{ request('search') }}">
                
                <div class="col-md-4 my-1">
                    <label class="small font-weight-bold text-gray-600 mb-1">تصفية حسب نوع الحساب:</label>
                    <select name="role" id="roleSelect" class="form-control text-right">
                        <option value="">كل الأدوار </option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>مدير النظام </option>
                        <option value="patient" {{ request('role') == 'patient' ? 'selected' : '' }}>مريض </option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">قائمة الحسابات المسجلة</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered text-right" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th>الاسم الكامل</th>
                            <th>البريد الإلكتروني</th>
                            <th>رقم الهاتف</th>
                            <th>نوع الحساب</th>
                            <th>الحالة</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td><a href="{{ route('admin.users.show', $user->id) }}" class="text-primary font-weight-bold text-decoration-none" title="اضغطي لعرض التفاصيل الكاملة">
        {{ $user->name }}
    </a></td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?? '—' }}</td>
                                <td>
                                    <span class="badge {{ $user->role === 'admin' ? 'badge-warning' : 'badge-info' }} p-2">
                                        {{ $user->role === 'admin' ? 'مدير نظام' : 'مريض' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-{{ $user->is_active ? 'success' : 'danger' }} font-weight-bold">
                                        <i class="fas fa-circle sm ml-1" style="font-size: 9px"></i>
                                        {{ $user->is_active ? 'نشط' : 'معطل' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-outline-primary m-1" title="تعديل">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    @if($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="d-inline" onsubmit="return confirm('هل أنتِ متأكدة من حذف هذا الحساب نهائياً؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger m-1" title="حذف نهائي">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route($user->is_active ? 'admin.users.deactivate' : 'admin.users.activate', $user->id) }}" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-outline-warning' : 'btn-outline-success' }} m-1" title="{{ $user->is_active ? 'تعطيل الحساب' : 'تفعيل الحساب' }}">
                                                <i class="fas {{ $user->is_active ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="small text-muted font-italic">حسابك الحالي</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">لا توجد حسابات مطابقة للبحث.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        const topSearchInput = $('#topNavSearch');
        
        if (topSearchInput.length) {
            topSearchInput.attr('placeholder', 'بحث عن مستخدم...');
        }

        $('#roleSelect').on('change', function() {
            $('#hiddenSearchInput').val(topSearchInput.val());
            $('#filterForm').submit();
        });

        let typingTimer;
        const doneTypingInterval = 400; 

        topSearchInput.on('keyup', function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(doneTyping, doneTypingInterval);
        });

        topSearchInput.on('keydown', function() {
            clearTimeout(typingTimer);
        });

        function doneTyping() {
            $('#hiddenSearchInput').val(topSearchInput.val());
            $('#filterForm').submit();
        }
    });
</script>
@endpush