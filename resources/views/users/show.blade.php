@extends('layout.layout')

@section('content')

<style>
    .user-header {
        position: relative;
        padding: 25px;
        border-radius: 12px;
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        color: #fff;
    }

    .status-ribbon {
        position: absolute;
        top: -10px;
        left: -10px;
        background: #ffc107;
        color: #000;
        padding: 6px 14px;
        font-weight: bold;
        border-radius: 6px;
        font-size: 0.9rem;
    }

    .info-card {
        border-radius: 12px;
        padding: 20px;
        background: #fff;
        border: 1px solid #e5e5e5;
        transition: 0.2s;
    }

    .info-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .info-title {
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-title i {
        font-size: 1.3rem;
        color: #0d6efd;
    }
</style>

<div class="page-title mb-3">
    <i class="bi bi-person-badge" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تفاصيل المستخدم</span>
</div>

{{-- ===========================
        بطاقة العنوان
=========================== --}}
<div class="user-header shadow-sm mb-4">

    <div class="status-ribbon bg-warning text-dark">
        مستخدم نظام
    </div>

    <h2 class="fw-bold mb-1">{{ $user->name }}</h2>
    <h5 class="mb-2">{{ $user->email }}</h5>

</div>

{{-- ===========================
        البطاقات
=========================== --}}
<div class="row">

    {{-- بطاقة البيانات الأساسية --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">
            <div class="info-title">
                <i class="bi bi-info-circle"></i> البيانات الأساسية
            </div>

            <p><strong>ID:</strong> {{ $user->id }}</p>
            <p><strong>الاسم:</strong> {{ $user->name }}</p>
            <p><strong>البريد الإلكتروني:</strong> {{ $user->email }}</p>
        </div>
    </div>

    {{-- بطاقة الدور / الصلاحية --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">
            <div class="info-title">
                <i class="bi bi-person-gear"></i> الدور / الصلاحية
            </div>

            <p>
                <strong>الدور:</strong>
                @if($user->role === 'admin')
                    <span class="badge bg-primary px-3 py-2">مدير نظام</span>
                @elseif($user->role === 'supervisor')
                    <span class="badge bg-warning text-dark px-3 py-2">مشرف</span>
                @else
                    <span class="badge bg-secondary px-3 py-2">موظف (مراقب غياب)</span>
                @endif
            </p>
        </div>
    </div>

    {{-- بطاقة الفرع --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">
            <div class="info-title">
                <i class="bi bi-building"></i> الفرع
            </div>

            <p>
                <strong>الفرع:</strong>
                @if($user->branch)
                    <span class="badge bg-info text-dark px-3 py-2">
                        {{ $user->branch->name }}
                    </span>
                @else
                    <span class="text-muted">— لا يوجد فرع محدد —</span>
                @endif
            </p>
        </div>
    </div>

</div>

{{-- ===========================
        بطاقة الصلاحيات (المراحل والصفوف)
=========================== --}}
@if($user->role === 'employee')
<div class="row">

    <div class="col-md-12 mb-4">
        <div class="info-card shadow-sm">

            <div class="info-title">
                <i class="bi bi-layers"></i> الصلاحيات المخصصة (المراحل والصفوف)
            </div>

            {{-- المراحل --}}
            <p>
                <strong>المراحل:</strong>
                @if($user->assigned_stages)
                    <span class="badge bg-info text-dark px-3 py-2">
                        {{ implode('، ', $user->assigned_stages) }}
                    </span>
                @else
                    <span class="text-muted">— لا توجد مراحل محددة —</span>
                @endif
            </p>

            {{-- الصفوف --}}
            <p class="mt-2">
                <strong>الصفوف:</strong>
                @if($user->assigned_grades)
                    <span class="badge bg-success px-3 py-2">
                        {{ implode('، ', $user->assigned_grades) }}
                    </span>
                @else
                    <span class="text-muted">— لا توجد صفوف محددة —</span>
                @endif
            </p>

        </div>
    </div>

</div>
@endif

{{-- ===========================
        الأزرار
=========================== --}}
<div class="d-flex gap-2 mt-3">

    <a href="{{ route('users.index') }}" class="btn btn-secondary fw-bold px-4">
        <i class="bi bi-arrow-right-circle"></i> رجوع
    </a>

    {{-- زر التعديل للمدير فقط --}}
    @if(Auth::user()->role === 'admin')
    <a href="{{ route('users.edit', $user) }}" class="btn btn-primary fw-bold px-4">
        <i class="bi bi-pencil-square"></i> تعديل
    </a>
    @endif

    {{-- زر الحذف للمدير فقط --}}
    @if(Auth::user()->role === 'admin' && $user->role !== 'admin')
    <a href="{{ route('users.confirm-delete', $user) }}" class="btn btn-danger fw-bold px-4">
        <i class="bi bi-trash"></i> حذف
    </a>
    @endif

</div>

@endsection
