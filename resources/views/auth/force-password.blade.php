@extends('layout.layout')

@section('content')

<div class="page-title mb-3">
    <i class="bi bi-key-fill" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تغيير كلمة المرور</span>
</div>

<div class="card p-4 shadow-sm">

    <h5 class="fw-bold mb-4 text-danger">
        يجب تغيير كلمة المرور قبل الدخول للنظام
    </h5>

    <form action="{{ route('password.force.update') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-bold">كلمة المرور الجديدة</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">تأكيد كلمة المرور</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button class="btn btn-primary fw-bold px-4">
            <i class="bi bi-check-circle"></i> تحديث
        </button>

    </form>

</div>

@endsection
