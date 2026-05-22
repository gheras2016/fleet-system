@extends('layout.layout')

@section('content')

<div class="container">

    <div class="card shadow-sm mb-4" style="border-radius: 10px;">
        <div class="card-body">
            <h4 class="fw-bold mb-1">
                <i class="bi bi-gear-fill" style="margin-left:6px;"></i>
                إعدادات النظام
            </h4>
            <div class="text-muted" style="font-size: 0.9rem;">
                إدارة الحساب والنسخ الاحتياطي
            </div>
        </div>
    </div>

    <div class="row">

        {{-- تغيير كلمة المرور --}}
        <div class="col-md-6">
            <div class="card mb-4 shadow-sm">
                <div class="card-header fw-bold">
                    <i class="bi bi-key-fill"></i> تغيير كلمة المرور
                </div>
                <div class="card-body">

                    <form action="{{ route('settings.password.update') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">كلمة المرور الحالية</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">كلمة المرور الجديدة</label>
                            <input type="password" name="new_password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">تأكيد كلمة المرور</label>
                            <input type="password" name="new_password_confirmation" class="form-control" required>
                        </div>

                        <button class="btn btn-primary fw-bold px-4">
                            <i class="bi bi-check-circle"></i> تحديث
                        </button>
                    </form>

                </div>
            </div>
        </div>

        {{-- النسخ الاحتياطي --}}
        <div class="col-md-6">
            <div class="card mb-4 shadow-sm">
                <div class="card-header fw-bold">
                    <i class="bi bi-hdd-stack"></i> النسخ الاحتياطي
                </div>
                <div class="card-body">

                    <p class="text-muted">
                        يمكنك تصدير نسخة كاملة من قاعدة البيانات بضغطة زر.
                    </p>

                    <a href="{{ route('backup.database') }}" class="btn btn-danger fw-bold px-4">
                        <i class="bi bi-download"></i> تصدير قاعدة البيانات
                    </a>

                </div>
            </div>
        </div>

    </div>

</div>

@endsection
