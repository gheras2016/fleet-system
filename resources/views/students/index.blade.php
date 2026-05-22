@extends('layouts.layout')

@section('content')

<div class="page-title mb-3">
    <i class="bi bi-people-fill" style="font-size: 1.7rem; margin-left: 6px;"></i>
    <span style="font-size: 1.9rem; font-weight: 700;">الطلاب</span>
</div>

@if (session('success'))
    <div class="alert alert-success">{!! session('success') !!}</div>
@endif

@if (session('import_errors'))
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach (session('import_errors') as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<a href="{{ route('students.vehiclesReport') }}" class="btn btn-info fw-bold mb-3">
    <i class="bi bi-bus-front"></i> استعلام الباصات
</a>

{{-- زر الطباعة --}}
<a href="{{ route('students.print', request()->query()) }}" class="btn btn-secondary fw-bold mb-3">
    <i class="bi bi-printer"></i> طباعة
</a>

<form method="GET" class="card p-3 shadow-sm mb-4">
    <div class="row">

        {{-- الاسم --}}
        <div class="col-md-3 mb-2">
            <label class="fw-bold">الاسم</label>
            <select name="name" class="form-select">
                <option value="">الكل</option>
                @foreach($allNames as $name)
                    <option value="{{ $name }}" {{ request('name') == $name ? 'selected' : '' }}>
                        {{ $name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- الفرع --}}
        <div class="col-md-3 mb-2">
            <label class="fw-bold">الفرع</label>
            <select name="branch_id" class="form-select">
                <option value="">الكل</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                        {{ $branch->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- المرحلة --}}
        <div class="col-md-3 mb-2">
            <label class="fw-bold">المرحلة</label>
            <select name="stage" class="form-select">
                <option value="">الكل</option>

                <option value="ابتدائي-دبلومة" {{ request('stage') == 'ابتدائي-دبلومة' ? 'selected' : '' }}>
                    مرحلة الابتدائي الدبلومة
                </option>

                @foreach($allStages as $stage)
                    <option value="{{ $stage }}" {{ request('stage') == $stage ? 'selected' : '' }}>
                        {{ $stage }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- الصف --}}
        <div class="col-md-3 mb-2">
            <label class="fw-bold">الصف</label>
            <select name="grade" class="form-select">
                <option value="">الكل</option>

                <option value="دبلومة مستوى أول">دبلومة مستوى أول</option>
                <option value="دبلومة مستوى ثاني">دبلومة مستوى ثاني</option>
                <option value="دبلومة مستوى ثالث">دبلومة مستوى ثالث</option>
                <option value="دبلومة مستوى رابع">دبلومة مستوى رابع</option>

                @foreach($allGrades as $grade)
                    <option value="{{ $grade }}" {{ request('grade') == $grade ? 'selected' : '' }}>
                        {{ $grade }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- الحي --}}
        <div class="col-md-3 mb-2">
            <label class="fw-bold">الحي</label>
            <select name="district" class="form-select">
                <option value="">الكل</option>
                @foreach($allDistricts as $district)
                    <option value="{{ $district }}" {{ request('district') == $district ? 'selected' : '' }}>
                        {{ $district }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- المركبة --}}
        <div class="col-md-3 mb-2">
            <label class="fw-bold">المركبة</label>
            <select name="vehicle_id" class="form-select">
                <option value="">الكل</option>
                @foreach($allVehicles as $vehicle)
                    <option value="{{ $vehicle->id }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                        {{ $vehicle->operational_number }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- نوع الاشتراك --}}
        <div class="col-md-3 mb-2">
            <label class="fw-bold">نوع الاشتراك</label>
            <select name="subscription_type" class="form-select">
                <option value="">الكل</option>
                <option value="go" {{ request('subscription_type') == 'go' ? 'selected' : '' }}>ذهاب فقط</option>
                <option value="return" {{ request('subscription_type') == 'return' ? 'selected' : '' }}>عودة فقط</option>
                <option value="both" {{ request('subscription_type') == 'both' ? 'selected' : '' }}>ذهاب وعودة</option>
            </select>
        </div>

        {{-- حالة الطالب --}}
        <div class="col-md-3 mb-2">
            <label class="fw-bold">حالة الطالب</label>
            <select name="status" class="form-select">
                <option value="">الكل</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
                <option value="withdrawn" {{ request('status') == 'withdrawn' ? 'selected' : '' }}>منسحب</option>
            </select>
        </div>

    </div>

    <div class="mt-3 text-end">
        <button class="btn btn-primary fw-bold px-4">
            <i class="bi bi-search"></i> بحث
        </button>

        <a href="{{ route('students.index') }}" class="btn btn-secondary fw-bold px-4">
            <i class="bi bi-x-circle"></i> مسح
        </a>
    </div>

</form>

<div class="card p-4 shadow-sm">

    <div class="d-flex justify-content-between mb-3">
        <h5 class="fw-bold mb-0">قائمة الطلاب</h5>

        <div>
            <button class="btn btn-primary fw-bold me-2" data-bs-toggle="modal" data-bs-target="#importStudentsModal">
                <i class="bi bi-file-earmark-excel"></i> استيراد الطلاب
            </button>

            <a href="{{ route('students.create') }}" class="btn btn-success fw-bold">
                <i class="bi bi-plus-circle"></i> إضافة طالب جديد
            </a>
        </div>
    </div>

    <div style="max-height: 600px; overflow-y: auto; border: 1px solid #ddd;">

        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>الاسم</th>
                    <th>الفرع</th>
                    <th>المرحلة</th>
                    <th>الصف</th>
                    <th>الحي</th>
                    <th>المركبة</th>
                    <th>نوع الرحلة</th>
                    <th>الحالة</th>
                    <th>تاريخ الانضمام</th>
                    <th width="150">الإجراءات</th>
                </tr>
            </thead>

            <tbody>
                @foreach($students as $student)
                <tr>

                    <td>{{ $student->name }}</td>

                    <td>{{ $student->branch?->name ?? '—' }}</td>

                    <td>{{ $student->stage }}</td>
                    <td>{{ $student->grade }}</td>

                    <td>{{ $student->district }}</td>

                    {{-- المركبة --}}
                    <td>
                        @php
                            $go = $student->vehicles->where('pivot.type', 'go')->first();
                            $ret = $student->vehicles->where('pivot.type', 'return')->first();
                            $both = $student->vehicles->where('pivot.type', 'both')->first();
                        @endphp

                        @if($both)
                            {{ $both->operational_number }}
                        @elseif($go || $ret)
                            {{ $go?->operational_number ?? '—' }} /
                            {{ $ret?->operational_number ?? '—' }}
                        @else
                            —
                        @endif
                    </td>

                    {{-- نوع الرحلة --}}
                    <td>
                        @if($both)
                            رحلة عادية
                        @elseif($go && $ret)
                            رحلة استثنائية
                        @else
                            —
                        @endif
                    </td>

                    {{-- الحالة --}}
                    <td>
                        @if($student->status == 'active')
                            <span class="badge bg-success">نشط</span>
                        @else
                            <span class="badge bg-danger">منسحب</span>
                        @endif
                    </td>

                    <td>{{ $student->join_date ?? '—' }}</td>

                    <td>
                        <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-eye"></i>
                        </a>

                        <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>

    </div>

</div>

{{-- Modal استيراد الطلاب --}}
<div class="modal fade" id="importStudentsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">استيراد الطلاب من Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('students.import') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-bold">اختر ملف Excel</label>
                        <input type="file" name="file" class="form-control" required>
                        <small class="text-muted">الملفات المسموحة: xlsx, xls</small>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary fw-bold">
                        <i class="bi bi-upload"></i> استيراد
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
