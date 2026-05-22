@extends('layout.layout')

@section('content')
<div class="container">

    <h3 class="mb-4">تعديل الرحلة</h3>

    <form action="{{ route('trips.update', $trip->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">

            {{-- الفرع --}}
            <div class="col-md-4 mb-3">
                <label>الفرع</label>
                <select name="branch_id" class="form-control" required>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ $trip->branch_id == $branch->id ? 'selected' : '' }}>
                            {{ $branch->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- نوع الرحلة --}}
            <div class="col-md-4 mb-3">
                <label>نوع الرحلة</label>
                <select name="type" class="form-control" required onchange="toggleTripType()">
                    <option value="mission" {{ $trip->type=='mission' ? 'selected' : '' }}>مشوار</option>
                    <option value="school" {{ $trip->type=='school' ? 'selected' : '' }}>رحلة مدرسية</option>
                </select>
            </div>

            {{-- عنوان الرحلة --}}
            <div class="col-md-4 mb-3">
                <label>عنوان الرحلة</label>
                <input type="text" name="title" class="form-control" value="{{ $trip->title }}">
            </div>

            {{-- الوجهة --}}
            <div class="col-md-6 mb-3">
                <label>الوجهة</label>
                <input type="text" name="destination" class="form-control" value="{{ $trip->destination }}">
            </div>

            {{-- من --}}
            <div class="col-md-3 mb-3">
                <label>من</label>
                <input type="datetime-local" name="start_time" class="form-control" value="{{ $trip->start_time }}">
            </div>

            {{-- إلى --}}
            <div class="col-md-3 mb-3">
                <label>إلى</label>
                <input type="datetime-local" name="end_time" class="form-control" value="{{ $trip->end_time }}">
            </div>

            {{-- ملاحظات --}}
            <div class="col-md-12 mb-3">
                <label>ملاحظات</label>
                <textarea name="notes" class="form-control">{{ $trip->notes }}</textarea>
            </div>

        </div>

        {{-- ===========================
                اختيار الجنس
        ============================ --}}
        <div id="gender-section" class="mt-4" style="{{ $trip->type=='school' ? 'display:block;' : 'display:none;' }}">
            <h4 class="mb-3">تحديد الجنس</h4>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>الجنس</label>
                    <select name="gender" id="gender-select" class="form-control">
                        <option value="">اختر الجنس</option>
                        <option value="boys" {{ $trip->gender=='boys' ? 'selected' : '' }}>بنين</option>
                        <option value="girls" {{ $trip->gender=='girls' ? 'selected' : '' }}>بنات</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- ===========================
                المركبات والسائقين
        ============================ --}}
        <h4 class="mt-4">المركبات والسائقين</h4>

        <div id="vehicles-wrapper">

            @foreach($trip->vehicles as $index => $v)
            <div class="vehicle-block border rounded p-3 mb-3">

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label>المركبة</label>
                        <select name="vehicles[{{ $index }}][vehicle_id]" class="form-control">
                            @foreach($vehicles as $veh)
                                <option value="{{ $veh->id }}" {{ $v->vehicle_id == $veh->id ? 'selected' : '' }}>
                                    {{ $veh->operational_number }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>السائق</label>
                        <select name="vehicles[{{ $index }}][driver_id]" class="form-control">
                            @foreach($drivers as $d)
                                <option value="{{ $d->id }}" {{ $v->driver_id == $d->id ? 'selected' : '' }}>
                                    {{ $d->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- المشرف --}}
                    <div class="col-md-4 mb-3 supervisor-field" style="{{ $trip->type=='school' ? 'display:block;' : 'display:none;' }}">
                        <label>المشرف</label>
                        <select name="vehicles[{{ $index }}][supervisor_id]" class="form-control">
                            @foreach($supervisors as $s)
                                <option value="{{ $s->id }}" {{ $v->supervisor_id == $s->id ? 'selected' : '' }}>
                                    {{ $s->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

            </div>
            @endforeach

        </div>

        {{-- زر إضافة مركبة جديدة --}}
        <button type="button" id="add-vehicle-btn" class="btn btn-secondary mb-4" style="{{ $trip->type=='school' ? 'display:inline-block;' : 'display:none;' }}">
            + إضافة مركبة أخرى
        </button>

        {{-- ===========================
                بيانات الرحلة المدرسية
        ============================ --}}
        <div id="school-section" class="mt-4" style="{{ $trip->type=='school' ? 'display:block;' : 'display:none;' }}">

            <h4 class="mb-3">بيانات الرحلة المدرسية</h4>

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label>المرحلة</label>
                    <select name="stage" class="form-control">
                        <option value="">اختر المرحلة</option>
                        <option value="ابتدائي" {{ $trip->stage=='ابتدائي' ? 'selected' : '' }}>ابتدائي</option>
                        <option value="متوسط" {{ $trip->stage=='متوسط' ? 'selected' : '' }}>متوسط</option>
                        <option value="ثانوي" {{ $trip->stage=='ثانوي' ? 'selected' : '' }}>ثانوي</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>الصف</label>
                    <select name="grade" class="form-control">
                        <option value="">اختر الصف</option>
                        @for($i=1; $i<=6; $i++)
                            <option value="{{ $i }}" {{ $trip->grade == $i ? 'selected' : '' }}>
                                {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>عدد الطلاب</label>
                    <input type="number" name="students_count" class="form-control" value="{{ $trip->students_count }}">
                </div>

            </div>

        </div>

        <button class="btn btn-primary mt-3">تحديث الرحلة</button>

    </form>

</div>

<script>
let vehicleIndex = {{ count($trip->vehicles) }};

/* ============================
   إظهار/إخفاء الجنس حسب نوع الرحلة
============================ */
function toggleTripType() {
    let type = document.querySelector('select[name="type"]').value;
    let genderSection = document.getElementById('gender-section');

    // الجنس يظهر فقط في الرحلة المدرسية
    if (type === 'school') {
        genderSection.style.display = 'block';
    } else {
        genderSection.style.display = 'none';
    }

    // التحكم في حقول المشرف
    if (type === 'mission') {
        document.getElementById('school-section').style.display = 'none';
        document.getElementById('add-vehicle-btn').style.display = 'none';
        document.querySelectorAll('.supervisor-field').forEach(el => el.style.display = 'none');
    } else {
        document.getElementById('school-section').style.display = 'block';
        document.getElementById('add-vehicle-btn').style.display = 'inline-block';
        document.querySelectorAll('.supervisor-field').forEach(el => el.style.display = 'block');
    }
}

/* ============================
   إضافة مركبة جديدة
============================ */
document.getElementById('add-vehicle-btn').addEventListener('click', function() {

    let wrapper = document.getElementById('vehicles-wrapper');

    let block = `
        <div class="vehicle-block border rounded p-3 mb-3">
            <div class="row">

                <div class="col-md-4 mb-3">
                    <label>المركبة</label>
                    <select name="vehicles[${vehicleIndex}][vehicle_id]" class="form-control">
                        @foreach($vehicles as $v)
                            <option value="{{ $v->id }}">{{ $v->operational_number }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>السائق</label>
                    <select name="vehicles[${vehicleIndex}][driver_id]" class="form-control">
                        @foreach($drivers as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 mb-3 supervisor-field">
                    <label>المشرف</label>
                    <select name="vehicles[${vehicleIndex}][supervisor_id]" class="form-control">
                        @foreach($supervisors as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>

            </div>
        </div>
    `;

    wrapper.insertAdjacentHTML('beforeend', block);
    vehicleIndex++;
});
</script>

@endsection
