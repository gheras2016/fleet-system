@extends('layouts.layout')

@section('content')
<div class="container">

    <h2 class="mb-4 fw-bold">إضافة طالب جديد</h2>

    <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- بيانات الطالب -->
        <div class="card mb-4">
            <div class="card-header fw-bold">بيانات الطالب</div>
            <div class="card-body row">

                {{-- اسم الطالب --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">اسم الطالب</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                {{-- ⭐ رقم الهوية (جديد) --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">رقم الهوية</label>
                    <input type="text" name="id_number" class="form-control" required>
                </div>

                {{-- النوع --}}
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">النوع</label>
                    <select name="gender" class="form-select">
                        <option value="male">ذكر</option>
                        <option value="female">أنثى</option>
                    </select>
                </div>

                {{-- الفرع --}}
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">الفرع</label>
                    <select name="branch_id" class="form-select" required>
                        <option value="">— اختر الفرع —</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- المرحلة --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">المرحلة</label>
                    <select name="stage" id="stageSelect" class="form-select" required>
                        <option value="">اختر المرحلة</option>
                        <option value="KG">التمهيدي</option>
                        <option value="KG-International">التمهيدي الدولي</option>
                        <option value="ابتدائي">المرحلة الابتدائية</option>
                        <option value="ابتدائي-دبلومة">مرحلة الابتدائي الدبلومة</option>
                        <option value="متوسط">المرحلة المتوسطة</option>
                        <option value="ثانوي">المرحلة الثانوية</option>
                    </select>
                </div>

                {{-- الصف --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">الصف</label>
                    <select name="grade" id="gradeSelect" class="form-select" required>
                        <option value="">اختر المرحلة أولاً</option>
                    </select>
                </div>

                {{-- الحي --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">الحي</label>
                    <input type="text" name="district" class="form-control">
                </div>

                {{-- رابط الموقع --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">رابط الموقع (Google Maps)</label>
                    <input type="text" name="location_url" class="form-control">
                </div>

                {{-- تاريخ الانضمام --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">تاريخ الانضمام للترحيل</label>
                    <input type="date" name="join_date" class="form-control" required>
                </div>

                {{-- حالة الطالب --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">حالة الطالب</label>
                    <select name="status" class="form-select" required>
                        <option value="active">نشط</option>
                        <option value="withdrawn">منسحب</option>
                    </select>
                </div>

            </div>
        </div>

        <!-- بيانات ولي الأمر -->
        <div class="card mb-4">
            <div class="card-header fw-bold">بيانات ولي الأمر</div>
            <div class="card-body row">

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">اسم ولي الأمر</label>
                    <input type="text" name="guardian_name" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">صلة القرابة</label>
                    <select name="relation" class="form-select" required>
                        <option value="">— اختر —</option>
                        <option value="أب">أب</option>
                        <option value="أم">أم</option>
                        <option value="ولي أمر آخر">ولي أمر آخر</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">رقم الأب</label>
                    <input type="text" name="father_phone" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">رقم الأم</label>
                    <input type="text" name="mother_phone" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">رقم إضافي</label>
                    <input type="text" name="extra_phone" class="form-control">
                </div>

            </div>
        </div>

        <!-- بيانات النقل -->
        <div class="card mb-4">
            <div class="card-header fw-bold">بيانات النقل</div>
            <div class="card-body row">

                {{-- نوع الرحلة --}}
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">نوع الرحلة</label>
                    <select name="trip_type" id="tripType" class="form-select">
                        <option value="normal" selected>رحلة عادية (ذهاب وعودة في نفس الباص)</option>
                        <option value="special">رحلة استثنائية (ذهاب في باص وعودة في باص آخر)</option>
                    </select>
                </div>

                {{-- باص واحد (عادي) --}}
                <div class="col-md-12 mb-3" id="singleBusBox">
                    <label class="form-label fw-bold">الباص</label>
                    <select name="vehicle_single_id" class="form-select">
                        <option value="">— بدون —</option>
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}">
                                {{ $vehicle->operational_number }}
                                — السعة: {{ $vehicle->capacity }}
                                — النشطين: {{ $vehicle->active_students_count }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- باص الذهاب (استثنائي) --}}
                <div class="col-md-6 mb-3 d-none" id="goBusBox">
                    <label class="form-label fw-bold">باص الذهاب</label>
                    <select name="vehicle_go_id" class="form-select">
                        <option value="">— بدون —</option>
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}">
                                {{ $vehicle->operational_number }}
                                — السعة: {{ $vehicle->capacity }}
                                — النشطين: {{ $vehicle->active_students_count }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- باص العودة (استثنائي) --}}
                <div class="col-md-6 mb-3 d-none" id="returnBusBox">
                    <label class="form-label fw-bold">باص العودة</label>
                    <select name="vehicle_return_id" class="form-select">
                        <option value="">— بدون —</option>
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}">
                                {{ $vehicle->operational_number }}
                                — السعة: {{ $vehicle->capacity }}
                                — النشطين: {{ $vehicle->active_students_count }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>
        </div>

        <!-- ملاحظات -->
        <div class="card mb-4">
            <div class="card-header fw-bold">ملاحظات</div>
            <div class="card-body">
                <textarea name="notes" class="form-control" rows="3"></textarea>
            </div>
        </div>

        <!-- مرفقات الطالب -->
        <div class="card mb-4">
            <div class="card-header fw-bold">مرفقات الطالب</div>
            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label fw-bold">رفع مرفقات</label>
                    <input type="file" name="attachments[]" class="form-control" multiple>
                    <small class="text-muted">يمكنك رفع أكثر من ملف (PDF / صور / مستندات)</small>
                </div>

            </div>
        </div>

        <button class="btn btn-primary px-5 fw-bold">حفظ الطالب</button>

    </form>
</div>

<script>
    // الصفوف حسب المرحلة
    const gradesByStage = {
        "KG": ["أول تمهيدي","ثاني تمهيدي","ثالث تمهيدي"],
        "KG-International": ["KG1 International","KG2 International","KG3 International"],
        "ابتدائي": ["أول ابتدائي","ثاني ابتدائي","ثالث ابتدائي","رابع ابتدائي","خامس ابتدائي","سادس ابتدائي"],
        "ابتدائي-دبلومة": [
            "دبلومة مستوى أول",
            "دبلومة مستوى ثاني",
            "دبلومة مستوى ثالث",
            "دبلومة مستوى رابع"
        ],
        "متوسط": ["أول متوسط","ثاني متوسط","ثالث متوسط"],
        "ثانوي": ["أول ثانوي","ثاني ثانوي","ثالث ثانوي"]
    };

    document.getElementById('stageSelect').addEventListener('change', function () {
        let stage = this.value;
        let gradeSelect = document.getElementById('gradeSelect');

        gradeSelect.innerHTML = '<option value="">اختر الصف</option>';

        if (gradesByStage[stage]) {
            gradesByStage[stage].forEach(g => {
                gradeSelect.innerHTML += `<option value="${g}">${g}</option>`;
            });
        }
    });

    // منطق نوع الرحلة
    const tripType = document.getElementById('tripType');
    const singleBusBox = document.getElementById('singleBusBox');
    const goBusBox = document.getElementById('goBusBox');
    const returnBusBox = document.getElementById('returnBusBox');

    tripType.addEventListener('change', function () {
        if (this.value === 'normal') {
            singleBusBox.classList.remove('d-none');
            goBusBox.classList.add('d-none');
            returnBusBox.classList.add('d-none');
        } else {
            singleBusBox.classList.add('d-none');
            goBusBox.classList.remove('d-none');
            returnBusBox.classList.remove('d-none');
        }
    });
</script>

@endsection
