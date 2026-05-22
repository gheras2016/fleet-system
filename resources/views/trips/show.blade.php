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

    .section-title {
        font-size: 1.4rem;
        font-weight: bold;
        margin-bottom: 15px;
        color: #1e3c72;
    }
</style>

{{-- ===========================
        عنوان الصفحة
=========================== --}}
<div class="page-title mb-3">
    <i class="bi bi-bus-front" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تفاصيل الرحلة</span>
</div>

{{-- ===========================
        حالة الرحلة
=========================== --}}
@php
    $status = $trip->status;
    $color = match($status) {
        'scheduled' => 'bg-secondary',
        'ongoing'   => 'bg-info',
        'completed' => 'bg-success',
        default     => 'bg-dark'
    };
@endphp

{{-- ===========================
        بطاقة العنوان
=========================== --}}
<div class="part-header shadow-sm mb-4">

    <div class="status-ribbon {{ $color }}">
        حالة الرحلة: 
        @if($trip->status == 'scheduled') مجدولة
        @elseif($trip->status == 'ongoing') جارية
        @else مكتملة
        @endif
    </div>

    <h2 class="fw-bold mb-1">{{ $trip->title ?? '—' }}</h2>
    <h5 class="mb-2">الوجهة: {{ $trip->destination ?? '—' }}</h5>

    <div class="mt-2">
        <span class="badge {{ $color }} px-3 py-2">
            @if($trip->type == 'mission') مشوار
            @else رحلة مدرسية
            @endif
        </span>
    </div>

</div>

{{-- ===========================
        تفاصيل الرحلة
=========================== --}}
<div class="row">

    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">
            <div class="section-title"><i class="bi bi-info-circle"></i> معلومات أساسية</div>

            <p><strong>الفرع:</strong> {{ $trip->branch->name ?? '—' }}</p>

            <p><strong>النوع:</strong> 
                {{ $trip->type == 'mission' ? 'مشوار' : 'رحلة مدرسية' }}
            </p>

            {{-- الجنس --}}
            <p><strong>الجنس:</strong>
                @if($trip->gender == 'boys')
                    <span class="badge bg-primary">بنين</span>
                @elseif($trip->gender == 'girls')
                    <span class="badge" style="background:#e83e8c;">بنات</span>
                @else
                    —
                @endif
            </p>

            <p><strong>من:</strong> {{ $trip->start_time ?? '—' }}</p>
            <p><strong>إلى:</strong> {{ $trip->end_time ?? '—' }}</p>
            <p><strong>ملاحظات:</strong> {{ $trip->notes ?? '—' }}</p>
        </div>
    </div>

    {{-- ===========================
            المركبات
    ============================ --}}
    <div class="col-md-8 mb-4">
        <div class="info-card shadow-sm">
            <div class="section-title"><i class="bi bi-truck"></i> المركبات المشاركة</div>

            @forelse($trip->vehicles as $v)
                <div class="border rounded p-3 mb-3">

                    <p><strong>المركبة:</strong> {{ $v->vehicle->operational_number ?? '—' }}</p>
                    <p><strong>السائق:</strong> {{ $v->driver->name ?? '—' }}</p>

                    @if($trip->type == 'school')
                        <p><strong>المشرف:</strong> {{ $v->supervisor->name ?? '—' }}</p>
                        <p><strong>عدد الطلاب:</strong> {{ $v->students_count ?? '—' }}</p>
                        <p><strong>المرحلة:</strong> {{ $v->stage ?? '—' }}</p>
                        <p><strong>الصف:</strong> {{ $v->grade ?? '—' }}</p>
                    @endif

                    <p><strong>ملاحظات:</strong> {{ $v->notes ?? '—' }}</p>

                </div>
            @empty
                <p class="text-muted">لا توجد مركبات مضافة</p>
            @endforelse

        </div>
    </div>

</div>

{{-- ===========================
        الأزرار
=========================== --}}
<div class="d-flex gap-2 mt-3">

    <a href="{{ route('trips.index') }}" class="btn btn-secondary fw-bold px-4">
        <i class="bi bi-arrow-right-circle"></i> رجوع
    </a>

    @if($trip->status != 'completed')
        <form action="{{ route('trips.complete', $trip->id) }}" method="POST">
            @csrf
            <button class="btn btn-success fw-bold px-4">
                <i class="bi bi-check-circle"></i> إنهاء الرحلة
            </button>
        </form>
    @endif

</div>

@endsection
