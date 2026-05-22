@extends('layout.layout')

@section('content')

<div class="container">

    <div class="card shadow-sm mb-4" style="border-radius: 10px;">
        <div class="card-body">
            <h4 class="fw-bold mb-1">
                <i class="bi bi-key-fill" style="margin-left:6px;"></i>
                تغيير كلمة المرور
            </h4>
            <div class="text-muted" style="font-size: 0.9rem;">
                قم بتحديث كلمة المرور الخاصة بحسابك
            </div>
        </div>
    </div>

    <div class="card shadow-sm" style="border-radius: 10px;">
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success fw-bold">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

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
                    <i class="bi bi-check-circle"></i> تحديث كلمة المرور
                </button>
            </form>

        </div>
    </div>

</div>

@endsection
