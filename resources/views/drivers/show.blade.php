@extends('layout.layout')

@section('content')

<style>
    .part-header {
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

    .driver-photo {
        width: 140px;
        height: 140px;
        object-fit: cover;
        border-radius: 12px;
        border: 3px solid #ddd;
        margin-top: 10px;
    }
</style>

<div class="page-title mb-3">
    <i class="bi bi-person-badge" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تفاصيل السائق</span>
</div>

{{-- ===========================
        حساب حالة الرخصة
=========================== --}}
@php
    $days_left = now()->diffInDays($driver->license_expiry_date, false);

    if ($days_left < 0) {
        $status = 'منتهية';
        $color = 'bg-danger';
    } elseif ($days_left <= 30) {
        $status = 'قريبة من الانتهاء';
        $color = 'bg-warning text-dark';
    } else {
        $status = 'سارية';
        $color = 'bg-success';
    }
@endphp

{{-- ===========================
        حساب حالة الهوية
=========================== --}}
@php
    if ($driver->id_expiry_date) {
        $id_days = now()->diffInDays($driver->id_expiry_date, false);

        if ($id_days < 0) {
            $id_status = 'منتهية';
            $id_color = 'bg-danger';
        } elseif ($id_days <= 30) {
            $id_status = 'قريبة من الانتهاء';
            $id_color = 'bg-warning text-dark';
        } else {
            $id_status = 'سارية';
            $id_color = 'bg-success';
        }
    } else {
        $id_status = 'غير محدد';
        $id_color = 'bg-secondary';
        $id_days = null;
    }
@endphp

{{-- ===========================
        حساب حالة بطاقة التشغيل
=========================== --}}
@php
    if ($driver->operation_card_expiry) {
        $op_days = now()->diffInDays($driver->operation_card_expiry, false);

        if ($op_days < 0) {
            $op_status = 'منتهية';
            $op_color = 'bg-danger';
        } elseif ($op_days <= 30) {
            $op_status = 'قريبة من الانتهاء';
            $op_color = 'bg-warning text-dark';
        } else {
            $op_status = 'سارية';
            $op_color = 'bg-success';
        }
    } else {
        $op_status = 'غير محدد';
        $op_color = 'bg-secondary';
        $op_days = null;
    }
@endphp

{{-- ===========================
        بطاقة العنوان
=========================== --}}
<div class="part-header shadow-sm mb-4">

    <div class="status-ribbon {{ $color }}">
        حالة الرخصة: {{ $status }}
    </div>

    <h2 class="fw-bold mb-1">{{ $driver->name }}</h2>
    <h5 class="mb-2">رقم الهوية: {{ $driver->id_number }}</h5>

    <div class="mt-2">
        <span class="badge {{ $color }} px-3 py-2">{{ $status }}</span>
    </div>

</div>

{{-- ===========================
        البطاقات
=========================== --}}
<div class="row">

    {{-- بطاقة بيانات السائق + الصورة --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">

            <div class="info-title">
                <i class="bi bi-person-lines-fill"></i> بيانات السائق
            </div>

            <p><strong>الاسم:</strong> {{ $driver->name }}</p>
            <p><strong>رقم الجوال:</strong> {{ $driver->phone ?? '—' }}</p>
            <p><strong>تاريخ الميلاد:</strong> {{ $driver->birth_date ?? '—' }}</p>

            <div class="mt-3 text-center">
                @if($driver->driver_image && file_exists(public_path($driver->driver_image)))
                    <img src="{{ asset($driver->driver_image) }}" class="driver-photo shadow-sm">
                @else
                    <span class="text-muted">لا توجد صورة</span>
                @endif
            </div>

        </div>
    </div>

    {{-- بطاقة بيانات الرخصة --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">

            <div class="info-title">
                <i class="bi bi-card-checklist"></i> بيانات الرخصة
            </div>

            <p><strong>رقم الرخصة:</strong> {{ $driver->license_number ?? '—' }}</p>
            <p><strong>تاريخ الانتهاء:</strong> {{ $driver->license_expiry_date ?? '—' }}</p>

            <p><strong>الحالة:</strong>
                <span class="badge {{ $color }} px-2 py-1">{{ $status }}</span>
            </p>

            <p><strong>المتبقي:</strong>
                @if($days_left < 0)
                    منتهية منذ {{ abs($days_left) }} يوم
                @else
                    {{ $days_left }} يوم
                @endif
            </p>

        </div>
    </div>

    {{-- بطاقة بيانات الهوية --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">

            <div class="info-title">
                <i class="bi bi-person-vcard-fill"></i> بيانات الهوية
            </div>

            <p><strong>تاريخ انتهاء الهوية:</strong> {{ $driver->id_expiry_date ?? '—' }}</p>

            <p><strong>الحالة:</strong>
                <span class="badge {{ $id_color }} px-2 py-1">{{ $id_status }}</span>
            </p>

            <p><strong>المتبقي:</strong>
                @if($id_days === null)
                    —
                @elseif($id_days < 0)
                    منتهية منذ {{ abs($id_days) }} يوم
                @else
                    {{ $id_days }} يوم
                @endif
            </p>

        </div>
    </div>

    {{-- بطاقة بيانات بطاقة التشغيل --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">

            <div class="info-title">
                <i class="bi bi-gear-wide-connected"></i> بطاقة التشغيل
            </div>

            <p><strong>تاريخ انتهاء البطاقة:</strong> {{ $driver->operation_card_expiry ?? '—' }}</p>

            <p><strong>الحالة:</strong>
                <span class="badge {{ $op_color }} px-2 py-1">{{ $op_status }}</span>
            </p>

            <p><strong>المتبقي:</strong>
                @if($op_days === null)
                    —
                @elseif($op_days < 0)
                    منتهية منذ {{ abs($op_days) }} يوم
                @else
                    {{ $op_days }} يوم
                @endif
            </p>

        </div>
    </div>

    {{-- بطاقة بيانات إضافية --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">

            <div class="info-title">
                <i class="bi bi-info-circle-fill"></i> بيانات إضافية
            </div>

            <p><strong>الجنسية:</strong> {{ $driver->nationality ?? '—' }}</p>
            <p><strong>تاريخ الانضمام:</strong> {{ $driver->join_date ?? '—' }}</p>

            <p><strong>الحالة:</strong>
                @if($driver->status == 'active')
                    <span class="badge bg-success">نشط</span>
                @elseif($driver->status == 'suspended')
                    <span class="badge bg-warning text-dark">موقوف</span>
                @else
                    <span class="badge bg-secondary">منسحب</span>
                @endif
            </p>

            <p><strong>ملاحظات:</strong> {{ $driver->notes ?? '—' }}</p>

        </div>
    </div>

</div>

{{-- ===========================
        الأزرار
=========================== --}}
<div class="d-flex gap-2 mt-3">

    <a href="{{ route('drivers.index') }}" class="btn btn-secondary fw-bold px-4">
        <i class="bi bi-arrow-right-circle"></i> رجوع
    </a>

    <a href="{{ route('drivers.edit', $driver) }}" class="btn btn-primary fw-bold px-4">
        <i class="bi bi-pencil-square"></i> تعديل
    </a>

    <a href="{{ route('drivers.confirm-delete', $driver) }}"
       class="btn btn-danger fw-bold px-4">
        <i class="bi bi-trash"></i> حذف
    </a>

</div>

{{-- ===========================
        ⭐ قسم المرفقات
=========================== --}}
<h4 class="fw-bold mt-5 mb-3">
    <i class="bi bi-paperclip"></i> مرفقات السائق
</h4>

<div class="card p-3 shadow-sm">

    <table class="table table-bordered text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>العنوان</th>
                <th>الملف</th>
                <th>تاريخ الإضافة</th>
                <th>إجراء</th>
            </tr>
        </thead>

        <tbody>
            @forelse($driver->documents as $doc)
                <tr>
                    <td class="fw-bold">{{ $doc->title }}</td>

                    <td>
                        <a href="{{ asset('storage/'.$doc->file_path) }}" 
                           target="_blank" 
                           class="btn btn-sm btn-outline-primary">
                            عرض / تحميل
                        </a>
                    </td>

                    <td>{{ $doc->created_at->format('Y-m-d') }}</td>

                    <td>
                        <form action="{{ route('documents.destroy', $doc->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('هل تريد حذف هذا المرفق؟');">
                            @csrf
                            @method('DELETE')

                            <input type="hidden" name="redirect_to" value="driver_edit">
                            <input type="hidden" name="driver_id" value="{{ $driver->id }}">

                            <button class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">لا توجد مرفقات لهذا السائق.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
