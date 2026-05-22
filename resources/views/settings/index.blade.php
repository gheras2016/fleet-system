@extends('layout.layout')

@section('content')

<div class="container">

    {{-- زر الرجوع --}}
    <a href="{{ url()->previous() }}" class="btn btn-secondary mb-3 fw-bold">
        <i class="bi bi-arrow-right-circle"></i> رجوع
    </a>

    <div class="card shadow-sm mb-4" style="border-radius: 10px;">
        <div class="card-body">
            <h4 class="fw-bold mb-1">
                <i class="bi bi-gear-fill" style="margin-left:6px;"></i>
                إعدادات النظام
            </h4>
            <div class="text-muted" style="font-size: 0.9rem;">
                إدارة حسابك وإعدادات النظام
            </div>
        </div>
    </div>

    <div class="row">

        {{-- ⭐ تغيير كلمة المرور (للجميع) --}}
        <div class="col-md-6">
            <a href="{{ route('settings.password') }}" style="text-decoration:none;">
                <div class="card shadow-sm mb-4 setting-card">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-key-fill fs-2 text-primary me-3"></i>
                        <div>
                            <h5 class="fw-bold mb-1">تغيير كلمة المرور</h5>
                            <p class="text-muted mb-0">قم بتحديث كلمة المرور الخاصة بحسابك</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- ⭐ النسخ الاحتياطي (للأدمن فقط) --}}
        @if(Auth::user()->role === 'admin')
        <div class="col-md-6">
            <a href="{{ route('settings.backup.database') }}" style="text-decoration:none;">
                <div class="card shadow-sm mb-4 setting-card">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-hdd-stack fs-2 text-danger me-3"></i>
                        <div>
                            <h5 class="fw-bold mb-1">النسخ الاحتياطي</h5>
                            <p class="text-muted mb-0">تصدير نسخة كاملة من قاعدة البيانات</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endif

    </div>

</div>

@endsection
