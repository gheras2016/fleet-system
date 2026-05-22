@extends('layout.layout')

@section('content')

<style>
    .memo-header {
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
    <i class="bi bi-file-earmark-text" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تفاصيل المحضر</span>
</div>

{{-- ===========================
        بطاقة العنوان
=========================== --}}
<div class="memo-header shadow-sm mb-4">

    <div class="status-ribbon bg-info text-dark">
        محضر رسمي
    </div>

    <h2 class="fw-bold mb-1">{{ $memo->title }}</h2>

    <h5 class="mb-2">
        @if($memo->related_type === 'driver')
            {{ $memo->driver->name ?? '—' }} <span class="text-warning">(سائق)</span>

        @elseif($memo->related_type === 'supervisor')
            {{ $memo->supervisor->name ?? '—' }} <span class="text-warning">(مشرف)</span>

        @elseif($memo->related_type === 'employee')
            {{ $memo->employee->name ?? '—' }} <span class="text-warning">(موظف)</span>
        @endif
    </h5>

    <div class="mt-2">
        <span class="badge bg-light text-dark px-3 py-2">
            تاريخ المحضر: {{ $memo->memo_date }}
        </span>
    </div>

</div>

{{-- ===========================
        البطاقات
=========================== --}}
<div class="row">

    {{-- بطاقة بيانات الجهة --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">
            <div class="info-title">
                <i class="bi bi-person-badge"></i> بيانات الجهة
            </div>

            <p><strong>نوع الجهة:</strong>
                @if($memo->related_type === 'driver')
                    سائق
                @elseif($memo->related_type === 'supervisor')
                    مشرف
                @else
                    موظف
                @endif
            </p>

            <p><strong>الاسم:</strong>
                @if($memo->related_type === 'driver')
                    {{ $memo->driver->name ?? '—' }}
                @elseif($memo->related_type === 'supervisor')
                    {{ $memo->supervisor->name ?? '—' }}
                @else
                    {{ $memo->employee->name ?? '—' }}
                @endif
            </p>
        </div>
    </div>

    {{-- بطاقة بيانات المحضر --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">
            <div class="info-title">
                <i class="bi bi-info-circle"></i> بيانات المحضر
            </div>

            <p><strong>اسم المحضر:</strong> {{ $memo->title }}</p>
            <p><strong>تاريخ المحضر:</strong> {{ $memo->memo_date }}</p>
            <p><strong>تاريخ الإضافة:</strong> {{ $memo->created_at->format('Y-m-d') }}</p>
        </div>
    </div>

    {{-- بطاقة الملاحظات --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">
            <div class="info-title">
                <i class="bi bi-chat-left-text"></i> الملاحظات
            </div>

            <p>{{ $memo->notes ?: '—' }}</p>
        </div>
    </div>

</div>

{{-- ===========================
        ⭐ قسم المرفقات
=========================== --}}
<h4 class="fw-bold mt-4 mb-3">
    <i class="bi bi-paperclip"></i> المرفقات
</h4>

<div class="card p-3 shadow-sm">

    <div class="d-flex gap-3">

        <a href="{{ asset('storage/'.$memo->file_path) }}" 
           target="_blank" 
           class="btn btn-primary px-4">
            <i class="bi bi-eye"></i> عرض الملف
        </a>

        <a href="{{ asset('storage/'.$memo->file_path) }}" 
           download 
           class="btn btn-success px-4">
            <i class="bi bi-download"></i> تحميل الملف
        </a>

    </div>

</div>

{{-- ===========================
        الأزرار
=========================== --}}
<div class="d-flex gap-2 mt-4">

    <a href="{{ route('memos.index') }}" class="btn btn-secondary fw-bold px-4">
        <i class="bi bi-arrow-right-circle"></i> رجوع
    </a>

    <a href="{{ route('memos.edit', $memo->id) }}" class="btn btn-primary fw-bold px-4">
        <i class="bi bi-pencil-square"></i> تعديل
    </a>

    <form action="{{ route('memos.destroy', $memo->id) }}" method="POST"
          onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger fw-bold px-4">
            <i class="bi bi-trash"></i> حذف
        </button>
    </form>

</div>

@endsection
