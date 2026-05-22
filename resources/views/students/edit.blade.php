@extends('layouts.layout')

@section('content')
<div class="container">

    <h2 class="mb-4 fw-bold">تعديل بيانات الطالب</h2>

    <form action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- بيانات الطالب -->
        <div class="card mb-4">
            <div class="card-header fw-bold">بيانات الطالب</div>
            <div class="card-body row">

                {{-- اسم الطالب --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">اسم الطالب</label>
                    <input type="text" name="name" class="form-control" value="{{ $student->name }}" required>
                </div>

                {{-- رقم الهوية --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">رقم الهوية</label>
                    <input type="text" name="id_number" class="form-control" value="{{ $student->id_number }}" required>
                </div>

                {{-- النوع --}}
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">النوع</label>
                    <select name="gender" class="form-select">
                        <option value="male" {{ $student->gender == 'male' ? 'selected' : '' }}>ذكر</option>
                        <option value="female" {{ $student->gender == 'female' ? 'selected' : '' }}>أنثى</option>
                    </select>
                </div>

                {{-- الفرع --}}
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">الفرع</label>
                    <select name="branch_id" class="form-select" required>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" 
                                {{ $student->branch_id == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- المرحلة --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">المرحلة</label>
                    <select name="stage" id="stageSelect" class="form-select" required>
                        <option value="">اختر المرحلة</option>

                        <option value="KG" {{ $student->stage == 'KG' ? 'selected' : '' }}>التمهيدي</option>
                        <option value="KG-International" {{ $student->stage == 'KG-International' ? 'selected' : '' }}>التمهيدي الدولي</option>
                        <option value="ابتدائي" {{ $student->stage == 'ابتدائي' ? 'selected' : '' }}>المرحلة الابتدائية</option>
                        <option value="ابتدائي-دبلومة" {{ $student->stage == 'ابتدائي-دبلومة' ? 'selected' : '' }}>مرحلة الابتدائي الدبلومة</option>
                        <option value="متوسط" {{ $student->stage == 'متوسط' ? 'selected' : '' }}>المرحلة المتوسطة</option>
                        <option value="ثانوي" {{ $student->stage == 'ثانوي' ? 'selected' : '' }}>المرحلة الثانوية</option>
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
                    <input type="text" name="district" class="form-control" value="{{ $student->district }}">
                </div>

                {{-- رابط الموقع --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">رابط الموقع (Google Maps)</label>
                    <input type="text" name="location_url" class="form-control" value="{{ $student->location_url }}">
                </div>

                {{-- تاريخ الانضمام --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">تاريخ الانضمام للترحيل</label>
                    <input type="date" name="join_date" class="form-control" value="{{ $student->join_date }}">
                </div>

                {{-- حالة الطالب --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">حالة الطالب</label>
                    <select name="status" class="form-select" required>
                        <option value="active" {{ $student->status == 'active' ? 'selected' : '' }}>نشط</option>
                        <option value="withdrawn" {{ $student->status == 'withdrawn' ? 'selected' : '' }}>منسحب</option>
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
                    <input type="text" name="guardian_name" class="form-control" value="{{ $student->guardian_name }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">صلة القرابة</label>
                    <input type="text" name="relation" class="form-control" value="{{ $student->relation }}">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">رقم الأب</label>
                    <input type="text" name="father_phone" class="form-control" value="{{ $student->father_phone }}">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">رقم الأم</label>
                    <input type="text" name="mother_phone" class="form-control" value="{{ $student->mother_phone }}">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">رقم إضافي</label>
                    <input type="text" name="extra_phone" class="form-control" value="{{ $student->extra_phone }}">
                </div>

            </div>
        </div>

        <!-- بيانات النقل -->
        <div class="card mb-4">
            <div class="card-header fw-bold">بيانات النقل</div>
            <div class="card-body row">

                @php
                    $goBus = $student->vehicles->where('pivot.type', 'go')->first();
                    $returnBus = $student->vehicles->where('pivot.type', 'return')->first();
                    $bothBus = $student->vehicles->where('pivot.type', 'both')->first();

                    $tripType = $bothBus ? 'normal' : 'special';
                @endphp

                {{-- نوع الرحلة --}}
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">نوع الرحلة</label>
                    <select name="trip_type" id="tripType" class="form-select">
                        <option value="normal" {{ $tripType == 'normal' ? 'selected' : '' }}>
                            رحلة عادية (ذهاب وعودة في نفس الباص)
                        </option>
                        <option value="special" {{ $tripType == 'special' ? 'selected' : '' }}>
                            رحلة استثنائية (ذهاب في باص وعودة في باص آخر)
                        </option>
                    </select>
                </div>

                {{-- باص واحد --}}
                <div class="col-md-12 mb-3 {{ $tripType == 'special' ? 'd-none' : '' }}" id="singleBusBox">
                    <label class="form-label fw-bold">الباص</label>
                    <select name="vehicle_single_id" class="form-select">
                        <option value="">— بدون —</option>
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}"
                                {{ $bothBus && $bothBus->id == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->operational_number }}
                                — السعة: {{ $vehicle->capacity }}
                                — النشطين: {{ $vehicle->active_students_count }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- باص الذهاب --}}
                <div class="col-md-6 mb-3 {{ $tripType == 'normal' ? 'd-none' : '' }}" id="goBusBox">
                    <label class="form-label fw-bold">باص الذهاب</label>
                    <select name="vehicle_go_id" class="form-select">
                        <option value="">— بدون —</option>
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}"
                                {{ $goBus && $goBus->id == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->operational_number }}
                                — السعة: {{ $vehicle->capacity }}
                                — النشطين: {{ $vehicle->active_students_count }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- باص العودة --}}
                <div class="col-md-6 mb-3 {{ $tripType == 'normal' ? 'd-none' : '' }}" id="returnBusBox">
                    <label class="form-label fw-bold">باص العودة</label>
                    <select name="vehicle_return_id" class="form-select">
                        <option value="">— بدون —</option>
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}"
                                {{ $returnBus && $returnBus->id == $vehicle->id ? 'selected' : '' }}>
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
                <textarea name="notes" class="form-control" rows="3">{{ $student->notes }}</textarea>
            </div>
        </div>

        <!-- مرفقات -->
        <div class="card mb-4">
            <div class="card-header fw-bold">مرفقات الطالب</div>
            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label fw-bold">إضافة مرفقات جديدة</label>
                    <input type="file" name="attachments[]" class="form-control" multiple>
                </div>

                <h5 class="fw-bold mt-4 mb-3">المرفقات الحالية</h5>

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

                                        <input type="hidden" name="redirect_to" value="student_edit">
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
        </div>

        <button class="btn btn-primary px-5 fw-bold">تحديث البيانات</button>

    </form>
</div>

<script>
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

    // ⭐ الصف الحالي للطالب
    const currentGrade = @json($student->grade);

    // ⭐ تعبئة الصف عند فتح الصفحة
    window.onload = function () {
        let stage = document.getElementById('stageSelect').value;
        let gradeSelect = document.getElementById('gradeSelect');

        gradeSelect.innerHTML = '<option value="">اختر الصف</option>';

        if (gradesByStage[stage]) {
            gradesByStage[stage].forEach(g => {
                let selected = (g === currentGrade) ? 'selected' : '';
                gradeSelect.innerHTML += `<option value="${g}" ${selected}>${g}</option>`;
            });
        }
    };

    // ⭐ تغيير المرحلة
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

    // ⭐ منطق نوع الرحلة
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
