@extends('layout.layout')

@section('content')

<style>
    .vehicle-header {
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
    <i class="bi bi-truck" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تفاصيل المركبة</span>
</div>

{{-- ===========================
        بطاقة العنوان
=========================== --}}
@php
    $days = now()->diffInDays($vehicle->license_expiry_date, false);

    $licenseStatus =
        $days <= 0 ? 'منتهي' :
        ($days <= 30 ? 'قريب الانتهاء' : 'ساري');

    $licenseColor =
        $days <= 0 ? 'bg-danger' :
        ($days <= 30 ? 'bg-warning text-dark' : 'bg-success');
@endphp

<div class="vehicle-header shadow-sm mb-4">

    <div class="status-ribbon {{ $licenseColor }}">
        ترخيص: {{ $licenseStatus }}
    </div>

    <h2 class="fw-bold mb-1">{{ $vehicle->plate_number }}</h2>
    <h5 class="mb-2">{{ $vehicle->model }}</h5>

    <div class="mt-2">
        @if($vehicle->status == 'active')
            <span class="badge bg-success px-3 py-2">نشطة</span>
        @elseif($vehicle->status == 'maintenance')
            <span class="badge bg-warning text-dark px-3 py-2">تحت الصيانة</span>
        @else
            <span class="badge bg-secondary px-3 py-2">غير نشطة</span>
        @endif
    </div>

</div>

{{-- ===========================
        البطاقات
=========================== --}}
<div class="row">

    {{-- بطاقة البيانات الأساسية --}}
    <div class="col-md-3 mb-4">
        <div class="info-card shadow-sm">
            <div class="info-title">
                <i class="bi bi-info-circle"></i> البيانات الأساسية
            </div>

            <p><strong>سنة الصنع:</strong> {{ $vehicle->year }}</p>
            <p><strong>رقم الشاسيه:</strong> {{ $vehicle->chassis_number }}</p>
            <p><strong>رقم الرخصة:</strong> {{ $vehicle->license_number }}</p>
        </div>
    </div>

    {{-- بطاقة بيانات الترخيص --}}
    <div class="col-md-3 mb-4">
        <div class="info-card shadow-sm">
            <div class="info-title">
                <i class="bi bi-card-checklist"></i> بيانات الترخيص
            </div>

            <p><strong>تاريخ انتهاء الترخيص:</strong>
                <span class="{{ $licenseColor }} px-2 py-1 rounded text-white">
                    {{ $vehicle->license_expiry_date }}
                </span>
            </p>

            <p><strong>العداد الحالي:</strong> {{ number_format($vehicle->current_mileage) }} كم</p>
            <p><strong>تاريخ الشراء:</strong> {{ $vehicle->purchase_date }}</p>
        </div>
    </div>

    {{-- بطاقة السائق ومركز التكلفة --}}
    <div class="col-md-3 mb-4">
        <div class="info-card shadow-sm">
            <div class="info-title">
                <i class="bi bi-person-badge"></i> السائق ومركز التكلفة
            </div>

            <p><strong>السائق:</strong> {{ $vehicle->driver?->name ?? '—' }}</p>
            <p><strong>مركز التكلفة:</strong> {{ $vehicle->costCenter?->name ?? '—' }}</p>
        </div>
    </div>

    {{-- بطاقة البيانات التشغيلية --}}
    <div class="col-md-3 mb-4">
        <div class="info-card shadow-sm">
            <div class="info-title">
                <i class="bi bi-gear"></i> بيانات تشغيلية
            </div>

            <p><strong>الرقم التشغيلي:</strong> {{ $vehicle->operational_number ?? '—' }}</p>
            <p><strong>الفحص الدوري:</strong> {{ $vehicle->periodic_inspection ?? '—' }}</p>
            <p><strong>صلاحية التأمين:</strong> {{ $vehicle->insurance_expiry ?? '—' }}</p>
            <p><strong>بطاقة التشغيل:</strong> {{ $vehicle->operation_card_expiry ?? '—' }}</p>

            <p><strong>الفرع:</strong> {{ $vehicle->branch?->name ?? '—' }}</p>

        </div>
    </div>

</div>

{{-- ===========================
        الأزرار
=========================== --}}
<div class="d-flex gap-2 mt-3">

    <a href="{{ route('vehicles.index') }}" class="btn btn-secondary fw-bold px-4">
        <i class="bi bi-arrow-right-circle"></i> رجوع
    </a>

    <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-primary fw-bold px-4">
        <i class="bi bi-pencil-square"></i> تعديل
    </a>

    <a href="{{ route('vehicles.confirm-delete', $vehicle) }}" 
       class="btn btn-danger fw-bold px-4">
        <i class="bi bi-trash"></i> حذف
    </a>

</div>

{{-- ===========================
        ⭐ قسم المرفقات
=========================== --}}
<h4 class="fw-bold mt-5 mb-3">
    <i class="bi bi-paperclip"></i> مرفقات المركبة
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
            @forelse($vehicle->documents as $doc)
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

                            <input type="hidden" name="redirect_to" value="vehicle_edit">
                            <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">

                            <button class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">لا توجد مرفقات لهذه المركبة.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
