@extends('layouts.admin')

@section('content')
<div class="container-fluid text-right" dir="rtl">

    <div class="d-sm-flex align-items-center justify-content-between mb-4 flex-row-reverse">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">الإحصائيات العامة للمنظومة</h1>
        <p class="text-muted small">مرحباً بكِ مجدداً في لوحة تحكم الإدارة</p>
    </div>

    <div class="row">

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center flex-row-reverse">
                        <div class="col-auto">
                            <i class="fas fa-pills fa-2x text-primary"></i>
                        </div>
                        <div class="col mr-2 text-right">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">إجمالي الأدوية المسجلة</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $data['total_medicines'] }} دواء</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center flex-row-reverse">
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-dark"></i>
                        </div>
                        <div class="col mr-2 text-right">
                            <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">إجمالي المستخدمين بالمنظومة</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $data['total_users'] }} مستخدم</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center flex-row-reverse">
                        <div class="col-auto">
                            <i class="fas fa-user-injured fa-2x text-info"></i>
                        </div>
                        <div class="col mr-2 text-right">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">عدد المرضى (Patients)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $data['total_patients'] }} مريض</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center flex-row-reverse">
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-success"></i>
                        </div>
                        <div class="col mr-2 text-right">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">حالة الحسابات الحالية</div>
                            <div class="small mb-0 font-weight-bold text-gray-800">
                                <span class="text-success">{{ $data['active_users'] }} نشط</span> 
                                | 
                                <span class="text-danger">{{ $data['inactive_users'] }} معطل</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row mt-3">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-light">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-tachometer-alt ml-2"></i>روابط الإدارة السريعة</h6>
                </div>
                <div class="card-body text-center py-4">
                    <p class="text-muted mb-4 font-weight-bold">يمكنكِ الانتقال والبدء الفوري في إدارة الأقسام والعمليات عبر الأزرار التوجيهية التالية:</p>
                    <div class="d-flex justify-content-center flex-wrap">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-dark btn-lg m-2 px-4 shadow-sm">
                            <i class="fas fa-user-cog ml-2 text-primary"></i> لوحة إدارة الحسابات
                        </a>
                        <a href="/admin/medicines" class="btn btn-outline-dark btn-lg m-2 px-4 shadow-sm">
                            <i class="fas fa-capsules ml-2 text-success"></i> لوحة إدارة الأدوية
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection