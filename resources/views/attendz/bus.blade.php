@extends('layout.layout')

@section('content')

<h3 class="fw-bold mb-4 text-primary">تسجيل الغياب</h3>

<div class="mb-3">
    <a href="{{ route('attendance.dashboard') }}" class="btn btn-secondary fw-bold px-4">
        <i class="bi bi-arrow-right-circle"></i> رجوع
    </a>
</div>

<div class="card p-4 shadow-sm mb-4 border-primary">

    <div class="row g-3">

        {{-- الفرع (يظهر فقط للأدمن والمشرف) --}}
        @if(!isset($employeeMode))
        <div class="col-md-3">
            <label class="fw-bold text-primary">الفرع</label>
            <select id="branchSelect" class="form-select">
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" {{ $branch_id == $branch->id ? 'selected' : '' }}>
                        {{ $branch->name }}
                    </option>
                @endforeach
            </select>
        </div>
        @endif

        {{-- المرحلة --}}
        <div class="col-md-3">
            <label class="fw-bold text-primary">المرحلة</label>
            <select id="stageSelect" class="form-select">
                <option value="">اختر المرحلة</option>
                @foreach($stages as $stageItem)
                    <option value="{{ $stageItem }}" {{ $stage == $stageItem ? 'selected' : '' }}>
                        {{ $stageItem }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- الصف --}}
        <div class="col-md-3">
            <label class="fw-bold text-primary">الصف</label>
            <select id="gradeSelect" class="form-select">
                <option value="">اختر الصف</option>
                @foreach($grades as $gradeItem)
                    <option value="{{ $gradeItem }}" {{ $grade == $gradeItem ? 'selected' : '' }}>
                        {{ $gradeItem }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- الجنس --}}
        <div class="col-md-3">
            <label class="fw-bold text-primary">الجنس</label>
            <select id="genderFilter" class="form-select">

                @if(!isset($employeeMode))
                    <option value="">— الكل —</option>
                    <option value="male"   {{ request('gender')=='male' ? 'selected' : '' }}>بنين</option>
                    <option value="female" {{ request('gender')=='female' ? 'selected' : '' }}>بنات</option>

                @else
                    @php $scope = auth()->user()->gender_scope; @endphp

                    @if($scope === 'both')
                        <option value="">— الكل —</option>
                        <option value="male"   {{ request('gender')=='male' ? 'selected' : '' }}>بنين</option>
                        <option value="female" {{ request('gender')=='female' ? 'selected' : '' }}>بنات</option>

                    @elseif($scope === 'male')
                        <option value="male" selected>بنين</option>

                    @elseif($scope === 'female')
                        <option value="female" selected>بنات</option>
                    @endif
                @endif

            </select>
        </div>

        {{-- الحي --}}
        <div class="col-md-3">
            <label class="fw-bold text-primary">الحي</label>
            <input type="text" id="districtSelect" class="form-control" placeholder="اكتب الحي (اختياري)" value="{{ request('district') }}">
        </div>

        {{-- التاريخ --}}
        <div class="col-md-3">
            <label class="fw-bold text-primary">التاريخ</label>
            <input type="date" id="dateSelect" class="form-control" value="{{ $date }}">
        </div>

        {{-- الباص --}}
        <div class="col-md-3">
            <label class="fw-bold text-primary">الباص</label>
            <select id="busSelect" class="form-select">
                <option value="">— كل الباصات —</option>
                @foreach($buses as $bus)
                    <option value="{{ $bus->id }}" {{ $vehicle_id == $bus->id ? 'selected' : '' }}>
                        باص {{ $bus->operational_number }}
                    </option>
                @endforeach
            </select>
        </div>

    </div>

    <div class="text-end mt-3">
        <button id="applyFilters" class="btn btn-primary fw-bold px-4">
            <i class="bi bi-search"></i> تطبيق الفلاتر
        </button>
    </div>

</div>

@if($students->count() > 0)

    <div class="card p-3 shadow-sm mb-4">
        <input id="searchInput" type="text" class="form-control" placeholder="ابحث عن طالب...">
    </div>

    {{-- جدول الطلاب --}}
    <table class="table table-bordered text-center align-middle shadow-sm" id="studentsTable">
        <thead class="table-primary">
            <tr>
                <th style="width: 130px;">الحالة</th>
                <th>الطالب</th>
                <th>المرحلة</th>
                <th>الصف</th>
                <th>الفرع</th>
                <th>الحي</th>
                <th>ولي الأمر</th>
                <th>رقم الأب</th>
                <th>المركبة</th>
            </tr>
        </thead>

        <tbody>
            @foreach($students as $student)
            <tr>

                {{-- الحالة --}}
                <td>
                    <select class="form-select form-select-sm status-select fw-bold" data-id="{{ $student->id }}">
                        <option value="present">حاضر</option>
                        <option value="absent">غائب</option>
                        <option value="excused">مستأذن</option>
                    </select>
                </td>

                {{-- الطالب --}}
                <td class="fw-bold student-name">{{ $student->name }}</td>

                {{-- المرحلة --}}
                <td>{{ $student->stage }}</td>

                {{-- الصف --}}
                <td>{{ $student->grade }}</td>

                {{-- الفرع --}}
                <td>{{ $student->branch->name ?? '-' }}</td>

                {{-- الحي --}}
                <td>{{ $student->district ?? '-' }}</td>

                {{-- ولي الأمر --}}
                <td>{{ $student->guardian_name ?? '-' }}</td>

                {{-- رقم الأب --}}
                <td>{{ $student->father_phone ?? '-' }}</td>

                {{-- المركبة --}}
                <td>{{ $student->vehicle->operational_number ?? '-' }}</td>

            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="text-center mt-4">
        <button id="saveAbsence" class="btn btn-success fw-bold px-5 py-2">
            حفظ الغياب
        </button>
    </div>

@endif

@endsection

@section('styles')
<style>
    td select.status-select {
        min-width: 120px !important;
    }
</style>
@endsection

@section('scripts')
<script>

document.getElementById('applyFilters').addEventListener('click', function () {

    let branch = document.getElementById('branchSelect')?.value ?? "{{ $branch_id }}";
    let stage  = document.getElementById('stageSelect').value;
    let grade  = document.getElementById('gradeSelect').value;
    let gender = document.getElementById('genderFilter').value;
    let district = document.getElementById('districtSelect').value;
    let date   = document.getElementById('dateSelect').value;
    let bus    = document.getElementById('busSelect').value;

    let url = `/attendance/bus?branch_id=${branch}&stage=${stage}&grade=${grade}&gender=${gender}&district=${district}&vehicle_id=${bus}&date=${date}`;

    window.location.href = url;
});

document.getElementById('searchInput')?.addEventListener('keyup', function () {
    let value = this.value.toLowerCase();
    document.querySelectorAll('#studentsTable tbody tr').forEach(row => {
        let name = row.querySelector('.student-name').textContent.toLowerCase();
        row.style.display = name.includes(value) ? '' : 'none';
    });
});

$(document).on('click', '#saveAbsence', function () {

    let data = [];

    $('#studentsTable .status-select').each(function () {
        data.push({
            student_id: $(this).data('id'),
            status: $(this).val()
        });
    });

    $.post("{{ route('attendance.mark') }}", {
        _token: "{{ csrf_token() }}",
        date: $('#dateSelect').val(),
        records: data
    })
    .done(() => alert("تم حفظ الغياب بنجاح"))
    .fail((xhr) => {
        console.log("STATUS:", xhr.status);
        console.log("RESPONSE:", xhr.responseText);
        console.log("HEADERS:", xhr.getAllResponseHeaders());
        alert("حدث خطأ أثناء الحفظ");
    });
});

</script>
@endsection
