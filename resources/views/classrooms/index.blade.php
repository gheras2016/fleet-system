@extends('layout.layout')

@section('content')

{{-- ===========================
        Toast Notifications
=========================== --}}
@if(session('success'))
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div class="toast show bg-success text-white">
        <div class="toast-body">
            {{ session('success') }}
        </div>
    </div>
</div>
@endif

@if(session('error'))
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div class="toast show bg-danger text-white">
        <div class="toast-body">
            {{ session('error') }}
        </div>
    </div>
</div>
@endif


{{-- ===========================
        Page Title
=========================== --}}
<div class="page-title mb-3">
    <i class="bi bi-building"></i>
    <span style="font-size: 2rem; font-weight: 700;">إدارة الفصول الدراسية</span>
</div>


<div class="card p-4 shadow-sm">

    {{-- ===========================
            FILTER FORM
    ============================ --}}
    <form method="GET" class="mb-4">

        <div class="row">

            <div class="col-md-3">
                <label class="fw-bold">الفرع</label>
                <select name="branch_id" class="form-select">
                    <option value="">— الكل —</option>
                    @foreach($branches as $b)
                        <option value="{{ $b->id }}" {{ request('branch_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="fw-bold">المرحلة</label>
                <select name="stage" class="form-select">
                    <option value="">— الكل —</option>
                    <option value="KG" {{ request('stage') == 'KG' ? 'selected' : '' }}>KG</option>
                    <option value="ابتدائي" {{ request('stage') == 'ابتدائي' ? 'selected' : '' }}>ابتدائي</option>
                    <option value="متوسط" {{ request('stage') == 'متوسط' ? 'selected' : '' }}>متوسط</option>
                    <option value="ثانوي" {{ request('stage') == 'ثانوي' ? 'selected' : '' }}>ثانوي</option>
                </select>
            </div>

            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-primary fw-bold px-4">
                    <i class="bi bi-search"></i> بحث
                </button>
            </div>

            <div class="col-md-3 d-flex align-items-end">
                <a href="{{ route('classrooms.index') }}" class="btn btn-secondary fw-bold px-4">
                    <i class="bi bi-x-circle"></i> إظهار الكل
                </a>
            </div>

        </div>

    </form>


    {{-- ===========================
            ADD / EDIT FORM
    ============================ --}}
    <form id="classroomForm" action="{{ route('classrooms.store') }}" method="POST">
        @csrf
        <div id="methodContainer"></div>
        <input type="hidden" id="classroom_id">

        <h5 class="fw-bold mb-3">إضافة / تعديل فصل</h5>

        <div class="row mb-3">

            {{-- الفرع --}}
            <div class="col-md-3">
                <label class="fw-bold">الفرع</label>
                <select name="branch_id" id="branch_id" class="form-select" required>
                    @foreach($branches as $b)
                        <option value="{{ $b->id }}">{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- المرحلة --}}
            <div class="col-md-3">
                <label class="fw-bold">المرحلة</label>
                <select name="stage" id="stage" class="form-select" required>
                    <option value="">— اختر المرحلة —</option>
                    <option value="KG">KG (التمهيدي)</option>
                    <option value="ابتدائي">ابتدائي</option>
                    <option value="متوسط">متوسط</option>
                    <option value="ثانوي">ثانوي</option>
                </select>
            </div>

            {{-- الصف --}}
            <div class="col-md-3">
                <label class="fw-bold">الصف</label>
                <select name="grade" id="grade" class="form-select" required>
                    <option value="">— اختر الصف —</option>
                </select>
            </div>

            {{-- اسم الفصل --}}
            <div class="col-md-3">
                <label class="fw-bold">اسم الفصل</label>
                <input type="text" name="name" id="name" class="form-control" required placeholder="مثال: 3/ب">
            </div>

        </div>

        <button class="btn btn-success fw-bold px-4" id="saveBtn">
            <i class="bi bi-save"></i> حفظ
        </button>

        <button type="button" class="btn btn-secondary fw-bold px-4 d-none" id="cancelEdit">
            إلغاء التعديل
        </button>
    </form>

    <hr class="my-4">

    {{-- ===========================
            CLASSROOMS TABLE
    ============================ --}}
    <table class="table table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>الفرع</th>
                <th>المرحلة</th>
                <th>الصف</th>
                <th>اسم الفصل</th>
                <th width="150">الإجراءات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($classrooms as $c)
            <tr>
                <td>{{ $c->branch->name ?? '—' }}</td>
                <td>{{ $c->stage }}</td>
                <td>{{ $c->grade }}</td>
                <td>{{ $c->name }}</td>

                <td>
                    <button class="btn btn-sm btn-warning editBtn"
                        data-id="{{ $c->id }}"
                        data-branch_id="{{ $c->branch_id }}"
                        data-stage="{{ $c->stage }}"
                        data-grade="{{ $c->grade }}"
                        data-name="{{ $c->name }}">
                        <i class="bi bi-pencil"></i>
                    </button>

                    <form action="{{ route('classrooms.destroy', $c->id) }}"
                          method="POST"
                          class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('حذف الفصل؟')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>

</div>


{{-- ===========================
        SCRIPT
=========================== --}}
<script>

    // المستويات حسب المرحلة
    const gradesByStage = {
        "KG": ["KG1", "KG2", "KG3"],
        "ابتدائي": ["الأول", "الثاني", "الثالث", "الرابع", "الخامس", "السادس"],
        "متوسط": ["الأول", "الثاني", "الثالث"],
        "ثانوي": ["الأول", "الثاني", "الثالث"]
    };

    // عند تغيير المرحلة → تحديث الصفوف
    document.getElementById('stage').addEventListener('change', function () {
        const stage = this.value;
        const gradeSelect = document.getElementById('grade');

        gradeSelect.innerHTML = '<option value="">— اختر الصف —</option>';

        if (gradesByStage[stage]) {
            gradesByStage[stage].forEach(g => {
                gradeSelect.innerHTML += `<option value="${g}">${g}</option>`;
            });
        }
    });


    // زر التعديل
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.addEventListener('click', function () {

            document.getElementById('classroom_id').value = this.dataset.id;
            document.getElementById('branch_id').value = this.dataset.branch_id;
            document.getElementById('stage').value = this.dataset.stage;

            // تحديث الصفوف حسب المرحلة
            const gradeSelect = document.getElementById('grade');
            gradeSelect.innerHTML = '<option value="">— اختر الصف —</option>';

            gradesByStage[this.dataset.stage].forEach(g => {
                gradeSelect.innerHTML += `<option value="${g}">${g}</option>`;
            });

            // تعبئة الصف
            document.getElementById('grade').value = this.dataset.grade;

            // تعبئة اسم الفصل
            document.getElementById('name').value = this.dataset.name;

            // تحديث الفورم
            document.getElementById('classroomForm').action =
                "/classrooms/" + this.dataset.id;

            document.getElementById('methodContainer').innerHTML =
                `<input type="hidden" name="_method" value="PUT">`;

            document.getElementById('saveBtn').innerHTML =
                '<i class="bi bi-pencil"></i> تحديث';

            document.getElementById('cancelEdit').classList.remove('d-none');
        });
    });


    // زر إلغاء التعديل
    document.getElementById('cancelEdit').addEventListener('click', function () {

        document.getElementById('classroomForm').reset();
        document.getElementById('classroom_id').value = "";
        document.getElementById('classroomForm').action = "{{ route('classrooms.store') }}";

        document.getElementById('methodContainer').innerHTML = "";

        document.getElementById('saveBtn').innerHTML =
            '<i class="bi bi-save"></i> حفظ';

        this.classList.add('d-none');
    });

</script>

@endsection
