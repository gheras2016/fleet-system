@extends('layout.layout')

@section('content')

@php
    $user = auth()->user();
    $isEmployee = ($user->role === 'employee');

    // صلاحيات الموظف
    $allowedStages = $user->assigned_stages ?? [];
    $allowedGrades = $user->assigned_grades ?? [];
    $genderScope   = $user->gender_scope ?? 'both';

    // هل الموظف عنده أكثر من صف؟
    $hasMultipleGrades = is_array($allowedGrades) && count($allowedGrades) > 1;
@endphp

<div class="page-title mb-3 d-flex align-items-center justify-content-between">

    <div>
        <i class="bi bi-printer"></i>
        <span style="font-size: 2rem; font-weight: 700;">خيارات الطباعة</span>
    </div>

    <a href="{{ route('attendance.dashboard') }}" class="btn btn-secondary fw-bold px-4">
        <i class="bi bi-arrow-right"></i> رجوع
    </a>

</div>

<div class="card p-4 shadow-sm">

<form method="GET" action="{{ route('attendance.print.view') }}" class="row g-3">

    {{-- الفرع --}}
    <div class="col-md-4">
        <label class="fw-bold">الفرع</label>
        <select name="branch_id" id="branchFilter" class="form-select">

            @if(!$isEmployee)
                <option value="">— كل الفروع —</option>
                @foreach(\App\Models\Branch::all() as $branch)
                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                @endforeach
            @else
                {{-- الموظف يرى فرعه فقط --}}
                <option value="{{ $user->branch_id }}" selected>
                    {{ \App\Models\Branch::find($user->branch_id)->name }}
                </option>
            @endif

        </select>
    </div>

    {{-- التاريخ --}}
    <div class="col-md-4">
        <label class="fw-bold">التاريخ</label>
        <input type="date" name="date" value="{{ today()->toDateString() }}" class="form-control">
    </div>

    {{-- نوع التقرير --}}
    <div class="col-md-4">
        <label class="fw-bold">نوع التقرير</label>
        <select name="order_by" id="order_by" class="form-select">

            {{-- الأدمن فقط --}}
            @if(!$isEmployee)
                <option value="stage">كل المراحل</option>
            @endif

            {{-- الجميع --}}
            <option value="stage_single">مرحلة معيّنة</option>

            {{-- ❌ تمت إزالة خيار كل الصفوف للموظف --}}
            {{-- كان هنا خيار grade_all وتم حذفه بالكامل --}}

            <option value="bus">باص معيّن</option>
            <option value="all_buses">كل الباصات</option>

        </select>
    </div>

    {{-- المرحلة --}}
    <div class="col-md-4 d-none" id="stage_select">
        <label class="fw-bold">اختر المرحلة</label>
        <select name="stage" id="stageFilter" class="form-select">

            @if(!$isEmployee)
                <option value="">— اختر المرحلة —</option>
                @foreach(\App\Models\Student::select('stage')->distinct()->pluck('stage') as $stage)
                    <option value="{{ $stage }}">{{ $stage }}</option>
                @endforeach
            @else
                {{-- الموظف يرى مرحلته فقط --}}
                @foreach($allowedStages as $stage)
                    <option value="{{ $stage }}">{{ $stage }}</option>
                @endforeach
            @endif

        </select>
    </div>

    {{-- الصف --}}
    <div class="col-md-4 d-none" id="grade_select">
        <label class="fw-bold">اختر الصف</label>
        <select name="grade" id="gradeFilter" class="form-select">
            <option value="">— اختر الصف —</option>

            @if($isEmployee)
                @foreach($allowedGrades as $grade)
                    <option value="{{ $grade }}">{{ $grade }}</option>
                @endforeach
            @endif
        </select>
    </div>

    {{-- الجنس --}}
    <div class="col-md-4 d-none" id="gender_select">
        <label class="fw-bold">الجنس</label>
        <select name="gender" class="form-select">

            @if(!$isEmployee)
                <option value="">— الكل —</option>
                <option value="male">بنين</option>
                <option value="female">بنات</option>
            @else
                @if($genderScope === 'both')
                    <option value="">— الكل —</option>
                    <option value="male">بنين</option>
                    <option value="female">بنات</option>
                @elseif($genderScope === 'male')
                    <option value="male" selected>بنين</option>
                @elseif($genderScope === 'female')
                    <option value="female" selected>بنات</option>
                @endif
            @endif

        </select>
    </div>

    {{-- الباص --}}
    <div class="col-md-4 d-none" id="bus_select">
        <label class="fw-bold">اختر الباص</label>
        <select name="vehicle_id" class="form-select">

            @php
                $buses = $isEmployee
                    ? \App\Models\Vehicle::whereIn('id',
                        \App\Models\Student::whereIn('grade', $allowedGrades)
                            ->whereIn('stage', $allowedStages)
                            ->pluck('vehicle_id')
                    )->get()
                    : \App\Models\Vehicle::all();
            @endphp

            @foreach($buses as $bus)
                <option value="{{ $bus->id }}">{{ $bus->operational_number }}</option>
            @endforeach

        </select>
    </div>

    <div class="col-md-12 d-flex justify-content-end mt-3">
        <button class="btn btn-primary fw-bold px-4">
            <i class="bi bi-eye"></i> عرض التقرير
        </button>
    </div>

</form>

</div>

{{-- ===========================
    سكربت الفلاتر
=========================== --}}
<script>

// 🔥 إظهار/إخفاء الفلاتر حسب نوع التقرير
document.getElementById('order_by').addEventListener('change', function() {

    let isStage = this.value === 'stage_single';
    let isBus   = this.value === 'bus';

    document.getElementById('stage_select').classList.toggle('d-none', !isStage);
    document.getElementById('grade_select').classList.toggle('d-none', !isStage);
    document.getElementById('gender_select').classList.toggle('d-none', !isStage);

    document.getElementById('bus_select').classList.toggle('d-none', !isBus);
});


// 🔥 الصفوف حسب المرحلة
const gradesByStage = {
    "KG": ["أول تمهيدي","ثاني تمهيدي","ثالث تمهيدي"],
    "KG-International": ["KG1 International","KG2 International","KG3 International"],
    "ابتدائي": ["أول ابتدائي","ثاني ابتدائي","ثالث ابتدائي","رابع ابتدائي","خامس ابتدائي","سادس ابتدائي"],
    "ابتدائي-دبلومة": ["دبلومة مستوى أول","دبلومة مستوى ثاني","دبلومة مستوى ثالث","دبلومة مستوى رابع"],
    "متوسط": ["أول متوسط","ثاني متوسط","ثالث متوسط"],
    "ثانوي": ["أول ثانوي","ثاني ثانوي","ثالث ثانوي"]
};


// 🔥 عند اختيار المرحلة → عرض الصفوف الخاصة بها
document.getElementById('stageFilter')?.addEventListener('change', function () {

    let stage = this.value;
    let gradeSelect = document.getElementById('gradeFilter');

    gradeSelect.innerHTML = '<option value="">— اختر الصف —</option>';

    if (gradesByStage[stage]) {
        gradesByStage[stage].forEach(g => {
            gradeSelect.innerHTML += `<option value="${g}">${g}</option>`;
        });
    }
});

</script>

@endsection
