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

    .student-photo {
        width: 140px;
        height: 140px;
        object-fit: cover;
        border-radius: 12px;
        border: 3px solid #ddd;
        margin-top: 10px;
    }
</style>

<div class="page-title mb-3">
    <i class="bi bi-person-fill" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تفاصيل الطالب</span>
</div>

@php
    $go    = $student->vehicles->where('pivot.type', 'go')->first();
    $ret   = $student->vehicles->where('pivot.type', 'return')->first();
    $both  = $student->vehicles->where('pivot.type', 'both')->first();
@endphp

<div class="part-header shadow-sm mb-4">

    <div class="status-ribbon 
        @if($both) bg-success
        @elseif($go && !$ret) bg-info
        @elseif($ret && !$go) bg-warning
        @else bg-secondary @endif">

        @if($both)
            ذهاب وعودة
        @elseif($go && !$ret)
            ذهاب فقط
        @elseif($ret && !$go)
            عودة فقط
        @else
            غير محدد
        @endif
    </div>

    <h2 class="fw-bold mb-1">{{ $student->name }}</h2>

    {{-- ⭐ رقم الهوية --}}
    <h5 class="mb-2">رقم الهوية: {{ $student->id_number ?? '—' }}</h5>

    <h5 class="mb-2">الفرع: {{ $student->branch?->name ?? '—' }}</h5>

    <div class="mt-2">
        <span class="badge bg-light text-dark px-3 py-2">
            {{ $student->stage }} — {{ $student->grade }}
        </span>
    </div>

    <div class="mt-2">
        @if($student->status == 'active')
            <span class="badge bg-success px-3 py-2">نشط</span>
        @else
            <span class="badge bg-danger px-3 py-2">منسحب</span>
        @endif
    </div>

</div>

<div class="row">

    {{-- بطاقة بيانات الطالب --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">

            <div class="info-title mb-2">
                <i class="bi bi-person-lines-fill"></i> بيانات الطالب
            </div>

            <p><strong>الاسم:</strong> {{ $student->name }}</p>

            {{-- ⭐ رقم الهوية --}}
            <p><strong>رقم الهوية:</strong> {{ $student->id_number ?? '—' }}</p>

            <p><strong>النوع:</strong> {{ $student->gender == 'male' ? 'ذكر' : 'أنثى' }}</p>
            <p><strong>الفرع:</strong> {{ $student->branch?->name ?? '—' }}</p>
            <p><strong>المرحلة:</strong> {{ $student->stage }}</p>
            <p><strong>الصف:</strong> {{ $student->grade }}</p>
            <p><strong>الحي:</strong> {{ $student->district ?? '—' }}</p>

            <p><strong>تاريخ الانضمام للترحيل:</strong> 
                {{ $student->join_date ?? '—' }}
            </p>

            <div class="mt-3 text-center">
                @if($student->photo && file_exists(public_path($student->photo)))
                    <img src="{{ asset($student->photo) }}" class="student-photo shadow-sm">
                @else
                    <span class="text-muted">لا توجد صورة</span>
                @endif
            </div>

        </div>
    </div>

    {{-- بطاقة بيانات ولي الأمر --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">

            <div class="info-title mb-2">
                <i class="bi bi-people-fill"></i> بيانات ولي الأمر
            </div>

            <p><strong>الاسم:</strong> {{ $student->guardian_name ?? '—' }}</p>
            <p><strong>صلة القرابة:</strong> {{ $student->relation ?? '—' }}</p>

            <p><strong>رقم الأب:</strong> {{ $student->father_phone ?? '—' }}</p>
            <p><strong>رقم الأم:</strong> {{ $student->mother_phone ?? '—' }}</p>
            <p><strong>رقم إضافي:</strong> {{ $student->extra_phone ?? '—' }}</p>

        </div>
    </div>

    {{-- بطاقة بيانات النقل --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">

            <div class="info-title mb-2">
                <i class="bi bi-bus-front-fill"></i> بيانات النقل
            </div>

            <p><strong>المركبة:</strong>
                @if($both)
                    {{ $both->operational_number }}
                @elseif($go || $ret)
                    {{ $go?->operational_number ?? '—' }} /
                    {{ $ret?->operational_number ?? '—' }}
                @else
                    —
                @endif
            </p>

            <p><strong>نوع الاشتراك:</strong>
                @if($both)
                    ذهاب وعودة
                @elseif($go && !$ret)
                    ذهاب فقط
                @elseif($ret && !$go)
                    عودة فقط
                @else
                    —
                @endif
            </p>

            <p><strong>رابط الموقع:</strong>
                @if($student->location_url)
                    <a href="{{ $student->location_url }}" target="_blank" class="text-primary fw-bold">
                        فتح الموقع
                    </a>
                @else
                    —
                @endif
            </p>

        </div>
    </div>

    {{-- بطاقة الملاحظات --}}
    <div class="col-md-4 mb-4">
        <div class="info-card shadow-sm">

            <div class="info-title mb-2">
                <i class="bi bi-info-circle-fill"></i> ملاحظات
            </div>

            <p>{{ $student->notes ?? '—' }}</p>

        </div>
    </div>

</div>

{{-- ===========================
        ⭐ قسم المرفقات
=========================== --}}
<h4 class="fw-bold mt-4 mb-3">
    <i class="bi bi-paperclip"></i> مرفقات الطالب
</h4>

<div class="card p-3 shadow-sm">

    <table class="table table-bordered text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>العنوان</th>
                <th>عرض</th>
                <th>تحميل</th>
                <th>تاريخ الإضافة</th>
                <th>إجراء</th>
            </tr>
        </thead>

        <tbody>
            @forelse($student->documents as $doc)
                <tr>
                    <td class="fw-bold">{{ $doc->title }}</td>

                    <td>
                        <a href="{{ asset('storage/'.$doc->file_path) }}" 
                           target="_blank" 
                           class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> عرض
                        </a>
                    </td>

                    <td>
                        <a href="{{ asset('storage/'.$doc->file_path) }}" 
                           download 
                           class="btn btn-sm btn-outline-success">
                            <i class="bi bi-download"></i> تحميل
                        </a>
                    </td>

                    <td>{{ $doc->created_at->format('Y-m-d') }}</td>

                    <td>
                        <form action="{{ route('documents.destroy', $doc->id) }}" 
                              method="POST"
                              onsubmit="return confirm('هل تريد حذف هذا المرفق؟');">
                            @csrf
                            @method('DELETE')

                            <input type="hidden" name="redirect_to" value="student_show">
                            <input type="hidden" name="student_id" value="{{ $student->id }}">

                            <button class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i> حذف
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">لا توجد مرفقات لهذا الطالب.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

<div class="d-flex gap-2 mt-3">

    <a href="{{ route('students.index') }}" class="btn btn-secondary fw-bold px-4">
        <i class="bi bi-arrow-right-circle"></i> رجوع
    </a>

    <a href="{{ route('students.edit', $student) }}" class="btn btn-primary fw-bold px-4">
        <i class="bi bi-pencil-square"></i> تعديل
    </a>

    <form action="{{ route('students.destroy', $student) }}" method="POST">
        @csrf @method('DELETE')
        <button class="btn btn-danger fw-bold px-4" onclick="return confirm('هل أنت متأكد من الحذف؟')">
            <i class="bi bi-trash"></i> حذف
        </button>
    </form>

</div>

@endsection
