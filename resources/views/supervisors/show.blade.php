@extends('layouts.layout')

@section('content')

<style>
    .part-header {
        position: relative;
        padding: 25px;
        border-radius: 12px;
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        color: #fff;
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
</style>

{{-- ===========================
        عنوان الصفحة
=========================== --}}
<div class="page-title mb-3">
    <i class="bi bi-person-badge-fill" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تفاصيل المشرف</span>
</div>

{{-- ===========================
        بطاقة العنوان
=========================== --}}
<div class="part-header shadow-sm mb-4">

    <h2 class="fw-bold mb-1">{{ $supervisor->name }}</h2>

    {{-- الفرع --}}
    <h5 class="mb-2">الفرع: {{ $supervisor->branch?->name ?? '—' }}</h5>

    {{-- المركبة --}}
    <div class="mt-2">
        <span class="badge bg-light text-dark px-3 py-2">
            المركبة: {{ $supervisor->vehicle->plate_number ?? '—' }}
        </span>
    </div>

</div>

{{-- ===========================
        البطاقات
=========================== --}}
<div class="row">

    {{-- بطاقة بيانات المشرف --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">

            <div class="info-title mb-2">
                <i class="bi bi-person-lines-fill"></i> بيانات المشرف
            </div>

            <p><strong>الاسم:</strong> {{ $supervisor->name }}</p>
            <p><strong>رقم الهوية:</strong> {{ $supervisor->identity_number }}</p>
            <p><strong>الهاتف:</strong> {{ $supervisor->phone ?? '—' }}</p>
            <p><strong>الفرع:</strong> {{ $supervisor->branch?->name ?? '—' }}</p>
            <p><strong>المركبة:</strong> {{ $supervisor->vehicle->plate_number ?? '—' }}</p>

        </div>
    </div>

    {{-- بطاقة معلومات إضافية --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">

            <div class="info-title mb-2">
                <i class="bi bi-info-circle-fill"></i> معلومات إضافية
            </div>

            <p><strong>تاريخ الإضافة:</strong> {{ $supervisor->created_at->format('Y-m-d') }}</p>
            <p><strong>آخر تحديث:</strong> {{ $supervisor->updated_at->format('Y-m-d') }}</p>

        </div>
    </div>

</div>

{{-- ===========================
        ⭐ قسم المرفقات
=========================== --}}
<h4 class="fw-bold mt-4 mb-3">
    <i class="bi bi-paperclip"></i> مرفقات المشرف
</h4>

<div class="card p-3 shadow-sm">

    <table class="table table-bordered text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>العنوان</th>
                <th>عرض</th>
                <th>تحميل</th>
                <th>تاريخ الإضافة</th>
            </tr>
        </thead>

        <tbody>
            @forelse($documents as $doc)
                <tr>
                    <td class="fw-bold">{{ $doc->title }}</td>

                    {{-- زر العرض --}}
                    <td>
                        <a href="{{ asset('storage/'.$doc->file_path) }}" 
                           target="_blank" 
                           class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> عرض
                        </a>
                    </td>

                    {{-- زر التحميل --}}
                    <td>
                        <a href="{{ asset('storage/'.$doc->file_path) }}" 
                           download 
                           class="btn btn-sm btn-outline-success">
                            <i class="bi bi-download"></i> تحميل
                        </a>
                    </td>

                    <td>{{ $doc->created_at->format('Y-m-d') }}</td>

                </tr>
            @empty
                <tr>
                    <td colspan="4">لا توجد مرفقات لهذا المشرف.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

{{-- ===========================
        الأزرار
=========================== --}}
<div class="d-flex gap-2 mt-3">

    <a href="{{ route('supervisors.index') }}" class="btn btn-secondary fw-bold px-4">
        <i class="bi bi-arrow-right-circle"></i> رجوع
    </a>

    <a href="{{ route('supervisors.edit', $supervisor) }}" class="btn btn-primary fw-bold px-4">
        <i class="bi bi-pencil-square"></i> تعديل
    </a>

    <form action="{{ route('supervisors.destroy', $supervisor) }}" method="POST">
        @csrf @method('DELETE')
        <button class="btn btn-danger fw-bold px-4" onclick="return confirm('هل أنت متأكد من الحذف؟')">
            <i class="bi bi-trash"></i> حذف
        </button>
    </form>

</div>

@endsection
