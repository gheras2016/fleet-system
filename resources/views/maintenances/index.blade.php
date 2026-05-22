@extends('layout.layout')

@section('content')

<div class="page-title mb-3">
    <i class="bi bi-tools" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">الصيانة</span>
</div>

{{-- ===========================
        Dashboard Cards
=========================== --}}
<div class="row mb-4">

    {{-- إجمالي الصيانة --}}
    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #0d6efd;">
            <h6 class="fw-bold text-primary"><i class="bi bi-tools"></i> إجمالي الصيانة</h6>
            <div class="fs-4 fw-bold text-primary">{{ $total_count }}</div>
        </div>
    </div>

    {{-- صيانة مفتوحة --}}
    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #dc3545;">
            <h6 class="fw-bold text-danger"><i class="bi bi-folder2-open"></i> صيانة مفتوحة</h6>
            <div class="fs-4 fw-bold text-danger">{{ $open_count }}</div>
        </div>
    </div>

    {{-- قيد التنفيذ --}}
    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #fd7e14;">
            <h6 class="fw-bold text-warning"><i class="bi bi-hourglass-split"></i> قيد التنفيذ</h6>
            <div class="fs-4 fw-bold text-warning">{{ $in_progress_count }}</div>
        </div>
    </div>

    {{-- صيانة مغلقة --}}
    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #198754;">
            <h6 class="fw-bold text-success"><i class="bi bi-check-circle-fill"></i> صيانة مغلقة</h6>
            <div class="fs-4 fw-bold text-success">{{ $closed_count }}</div>
        </div>
    </div>

    {{-- داخلي --}}
    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #6f42c1;">
            <h6 class="fw-bold" style="color:#6f42c1;"><i class="bi bi-building"></i> صيانة داخلية</h6>
            <div class="fs-4 fw-bold" style="color:#6f42c1;">{{ $internal_count }}</div>
        </div>
    </div>

    {{-- خارجي --}}
    <div class="col-md-2">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #6c757d;">
            <h6 class="fw-bold text-secondary"><i class="bi bi-truck"></i> صيانة خارجية</h6>
            <div class="fs-4 fw-bold text-secondary">{{ $external_count }}</div>
        </div>
    </div>

</div>

{{-- ===========================
        الفلاتر
=========================== --}}
<div class="card p-3 shadow-sm mb-4">

    <form method="GET" action="{{ route('maintenances.index') }}">

        <div class="row g-2">

            {{-- الرقم التشغيلي --}}
            <div class="col-md-3">
                <label class="form-label fw-bold">الرقم التشغيلي</label>
                <select name="operational_number" class="form-select">
                    <option value="">— الكل —</option>
                    @foreach($operationalNumbers as $op)
                        <option value="{{ $op }}" {{ request('operational_number') == $op ? 'selected' : '' }}>
                            {{ $op }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- حالة الصيانة --}}
            <div class="col-md-3">
                <label class="form-label fw-bold">حالة الصيانة</label>
                <select name="status" class="form-select">
                    <option value="">— الكل —</option>
                    <option value="open"        {{ request('status')=='open'?'selected':'' }}>مفتوح</option>
                    <option value="in_progress" {{ request('status')=='in_progress'?'selected':'' }}>قيد التنفيذ</option>
                    <option value="closed"      {{ request('status')=='closed'?'selected':'' }}>مغلق</option>
                </select>
            </div>

            {{-- التاريخ من --}}
            <div class="col-md-3">
                <label class="form-label fw-bold">من تاريخ</label>
                <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control">
            </div>

            {{-- التاريخ إلى --}}
            <div class="col-md-3">
                <label class="form-label fw-bold">إلى تاريخ</label>
                <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control">
            </div>

        </div>

        <div class="mt-3 d-flex gap-2">
            <button class="btn btn-primary fw-bold px-4">
                <i class="bi bi-search"></i> بحث
            </button>

            <a href="{{ route('maintenances.index') }}" class="btn btn-secondary fw-bold px-4">
                <i class="bi bi-x-circle"></i> مسح
            </a>
        </div>

    </form>

</div>

{{-- ===========================
        جدول الصيانة
=========================== --}}
<div class="card p-4 shadow-sm">

    <div class="d-flex justify-content-between mb-3">
        <h5 class="fw-bold mb-0">قائمة الصيانة</h5>

        <a href="{{ route('maintenances.create') }}" class="btn btn-success fw-bold">
            <i class="bi bi-plus-circle"></i> إضافة صيانة
        </a>
    </div>

    <table class="table table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>الرقم التشغيلي</th>
                <th>الحالة</th>
                <th>النوع</th>
                <th>تاريخ الطلب</th>
                <th>تاريخ الإغلاق</th>
                <th>المرفقات</th>
                <th width="180">الإجراءات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($maintenances as $m)
            @php
                $status = strtolower($m->status);

                $bgColor = match($status) {
                    'open'        => '#dc3545',
                    'in_progress' => '#fd7e14',
                    'closed'      => '#198754',
                    default       => '#6c757d',
                };

                $statusText = [
                    'open'        => 'مفتوح',
                    'in_progress' => 'قيد التنفيذ',
                    'closed'      => 'مغلق',
                ][$status] ?? 'غير معروف';
            @endphp

            <tr>
                <td><strong>{{ $m->vehicle?->operational_number ?? '—' }}</strong></td>

                <td>
                    <span class="px-2 py-1 fw-bold"
                          style="background: {{ $bgColor }}; color:#fff; border-radius:4px; font-size:0.85rem;">
                        {{ $statusText }}
                    </span>
                </td>

                <td>{{ strtolower($m->type) === 'internal' ? 'داخلي' : 'خارجي' }}</td>

                <td>{{ $m->requested_at?->format('Y-m-d H:i') ?? '—' }}</td>

                <td>{{ $m->completed_at?->format('Y-m-d H:i') ?? '—' }}</td>

                {{-- المرفقات --}}
                <td>
                    @forelse($m->attachments as $file)
                        <a href="{{ asset('storage/' . $file->file_path) }}"
                           download="{{ $file->file_name }}"
                           class="text-primary d-flex align-items-center gap-1">
                            <i class="bi bi-paperclip" style="font-size: 1rem;"></i>
                            <span>مرفقات</span>
                        </a>
                    @empty
                        —
                    @endforelse
                </td>

                <td>
                    <a href="{{ route('maintenances.show', $m) }}" 
                       class="btn btn-sm text-white" style="background:#0d6efd;">
                        <i class="bi bi-eye"></i>
                    </a>

                    <a href="{{ route('maintenances.edit', $m) }}" 
                       class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <form action="{{ route('maintenances.destroy', $m) }}" 
                          method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('هل أنت متأكد من الحذف؟')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>

    </table>

</div>


@endsection
