@extends('layout.layout')

@section('content')
<div class="container">

    <h3 class="mb-4">إنشاء رحلة جديدة</h3>

    <form action="{{ route('trips.store') }}" method="POST">
        @csrf

        <div class="row">

            {{-- الفرع --}}
            <div class="col-md-4 mb-3">
                <label>الفرع</label>
                <select name="branch_id" class="form-control" required>
                    <option value="">اختر الفرع</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- نوع الرحلة --}}
            <div class="col-md-4 mb-3">
                <label>نوع الرحلة</label>
                <select name="type" class="form-control" required onchange="toggleTripType()">
                    <option value="mission">مشوار</option>
                    <option value="school">رحلة مدرسية</option>
                </select>
            </div>

            {{-- عنوان الرحلة --}}
            <div class="col-md-4 mb-3">
                <label>عنوان الرحلة</label>
                <input type="text" name="title" class="form-control">
            </div>

            {{-- الوجهة --}}
            <div class="col-md-6 mb-3">
                <label>الوجهة</label>
                <input type="text" name="destination" class="form-control">
            </div>

            {{-- من --}}
            <div class="col-md-3 mb-3">
                <label>من</label>
                <input type="datetime-local" name="start_time" class="form-control">
            </div>

            {{-- إلى --}}
            <div class="col-md-3 mb-3">
                <label>إلى</label>
                <input type="datetime-local" name="end_time" class="form-control">
            </div>

            {{-- ملاحظات --}}
            <div class="col-md-12 mb-3">
                <label>ملاحظات</label>
                <textarea name="notes" class="form-control"></textarea>
            </div>

        </div>

        {{-- ===========================
                اختيار الجنس
        ============================ --}}
        <div id="gender-section" class="mt-4" style="display:none;">
            <h4 class="mb-3">تحديد الجنس</h4>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>الجنس</label>
                    <select name="gender" id="gender-select" class="form-control">
                        <option value="">اختر الجنس</option>
                        <option value="boys">بنين</option>
                        <option value="girls">بنات</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- ===========================
                المركبات والسائقين والمشرفين
        ============================ --}}
        <h4 class="mt-4">المركبات والسائقين</h4>

        <div id="vehicles-wrapper">

            <div class="vehicle-block border rounded p-3 mb-3">

                <div class="row">

                    {{-- المركبة --}}
                    <div class="col-md-4 mb-3">
                        <label>المركبة</label>
                        <select name="vehicles[0][vehicle_id]" class="form-control">
                            @foreach($vehicles as $v)
                                <option value="{{ $v->id }}">{{ $v->operational_number }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- السائق --}}
                    <div class="col-md-4 mb-3">
                        <label>السائق</label>
                        <select name="vehicles[0][driver_id]" class="form-control">
                            @foreach($drivers as $d)
                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- المشرف --}}
                    <div class="col-md-4 mb-3 supervisor-field" style="display:none;">
                        <label>المشرف</label>
                        <select name="vehicles[0][supervisor_id]" class="form-control">
                            @foreach($supervisors as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- المرحلة --}}
                    <div class="col-md-4 mb-3 supervisor-field" style="display:none;">
                        <label>المرحلة</label>
                        <select name="vehicles[0][stage]" class="form-control">
                            <option value="">اختر المرحلة</option>
                            <option value="ابتدائي">ابتدائي</option>
                            <option value="متوسط">متوسط</option>
                            <option value="ثانوي">ثانوي</option>
                        </select>
                    </div>

                    {{-- الصف --}}
                    <div class="col-md-4 mb-3 supervisor-field" style="display:none;">
                        <label>الصف</label>
                        <select name="vehicles[0][grade]" class="form-control">
                            <option value="">اختر الصف</option>
                            <option value="1">الأول</option>
                            <option value="2">الثاني</option>
                            <option value="3">الثالث</option>
                            <option value="4">الرابع</option>
                            <option value="5">الخامس</option>
                            <option value="6">السادس</option>
                        </select>
                    </div>

                    {{-- عدد الطلاب --}}
                    <div class="col-md-4 mb-3 supervisor-field" style="display:none;">
                        <label>عدد الطلاب</label>
                        <input type="number" name="vehicles[0][students_count]" class="form-control">
                    </div>

                </div>

            </div>

        </div>

        {{-- زر إضافة مركبة أخرى --}}
        <button type="button" id="add-vehicle-btn" class="btn btn-secondary mb-4" style="display:none;">
            + إضافة مركبة أخرى
        </button>

        <button class="btn btn-primary mt-3">حفظ الرحلة</button>

    </form>

</div>

<script>
let vehicleIndex = 1;

/* ============================
   إظهار/إخفاء الجنس حسب نوع الرحلة
============================ */
function toggleTripType() {
    let type = document.querySelector('select[name="type"]').value;
    let genderSection = document.getElementById('gender-section');

    // الجنس يظهر فقط في الرحلات المدرسية
    if (type === 'school') {
        genderSection.style.display = 'block';
    } else {
        genderSection.style.display = 'none';
    }

    // التحكم في حقول المشرف
    if (type === 'mission') {
        document.querySelectorAll('.supervisor-field').forEach(el => el.style.display = 'none');
        document.getElementById('add-vehicle-btn').style.display = 'none';
    } else {
        document.querySelectorAll('.supervisor-field').forEach(el => el.style.display = 'block');
        document.getElementById('add-vehicle-btn').style.display = 'inline-block';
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

                <div class="col-md-4 mb-3 supervisor-field">
                    <label>المرحلة</label>
                    <select name="vehicles[${vehicleIndex}][stage]" class="form-control">
                        <option value="">اختر المرحلة</option>
                        <option value="ابتدائي">ابتدائي</option>
                        <option value="متوسط">متوسط</option>
                        <option value="ثانوي">ثانوي</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3 supervisor-field">
                    <label>الصف</label>
                    <select name="vehicles[${vehicleIndex}][grade]" class="form-control">
                        <option value="">اختر الصف</option>
                        <option value="1">الأول</option>
                        <option value="2">الثاني</option>
                        <option value="3">الثالث</option>
                        <option value="4">الرابع</option>
                        <option value="5">الخامس</option>
                        <option value="6">السادس</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3 supervisor-field">
                    <label>عدد الطلاب</label>
                    <input type="number" name="vehicles[${vehicleIndex}][students_count]" class="form-control">
                </div>

            </div>
        </div>
    `;

    wrapper.insertAdjacentHTML('beforeend', block);
    vehicleIndex++;
});
</script>

@endsection
