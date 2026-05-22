@extends('layout.layout')

@section('content')

<div class="page-title mb-3">
    <i class="bi bi-tags-fill" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تصنيفات قطع الغيار</span>
</div>

{{-- زر الرجوع --}}
<a href="{{ route('spare_parts.index') }}" 
   class="btn btn-secondary fw-bold mb-3">
    <i class="bi bi-arrow-right-circle"></i> رجوع
</a>

<div class="row">

    {{-- ===========================
            إضافة / تعديل تصنيف
    ============================ --}}
    <div class="col-md-4">
        <div class="card p-4 shadow-sm" style="border-left: 6px solid #6f42c1;">

            <h5 class="fw-bold mb-3" id="formTitle">
                <i class="bi bi-plus-circle"></i> إضافة تصنيف جديد
            </h5>

            <form id="categoryForm" action="{{ route('categories.store') }}" method="POST">
                @csrf

                <input type="hidden" id="edit_id">

                <div class="mb-3">
                    <label class="form-label fw-bold">اسم التصنيف</label>
                    <input type="text" id="category_name" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="مثال: فلاتر، زيوت، سيور...">

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button id="saveBtn" class="btn btn-primary fw-bold px-4">
                    <i class="bi bi-check-circle"></i> حفظ
                </button>

                <button id="cancelEditBtn" type="button"
                        class="btn btn-secondary fw-bold px-4 d-none"
                        onclick="cancelEdit()">
                    إلغاء التعديل
                </button>
            </form>

        </div>
    </div>

    {{-- ===========================
            جدول التصنيفات
    ============================ --}}
    <div class="col-md-8">
        <div class="card p-4 shadow-sm">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-list-ul"></i> قائمة التصنيفات
            </h5>

            <table class="table table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>الاسم</th>
                        <th>تاريخ الإنشاء</th>
                        <th>آخر تحديث</th>
                        <th width="150">الإجراءات</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($categories as $cat)
                    <tr>
                        <td>{{ $cat->id }}</td>
                        <td class="fw-bold">{{ $cat->name }}</td>
                        <td>{{ $cat->created_at->format('Y-m-d') }}</td>
                        <td>{{ $cat->updated_at->format('Y-m-d') }}</td>

                        <td>

                            <button class="btn btn-sm btn-warning"
                                    onclick="editCategory({{ $cat->id }}, '{{ $cat->name }}')">
                                <i class="bi bi-pencil-square"></i>
                            </button>

                            <form action="{{ route('categories.destroy', $cat) }}"
                                  method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('هل أنت متأكد من الحذف؟')">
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

</div>

<script>

function editCategory(id, name) {

    document.getElementById('category_name').value = name;
    document.getElementById('edit_id').value = id;

    document.getElementById('formTitle').innerHTML =
        '<i class="bi bi-pencil-square"></i> تعديل التصنيف';

    document.getElementById('categoryForm').action = "/categories/" + id;

    let method = document.createElement('input');
    method.type = 'hidden';
    method.name = '_method';
    method.value = 'PUT';
    method.id = 'methodField';
    document.getElementById('categoryForm').appendChild(method);

    document.getElementById('saveBtn').innerHTML =
        '<i class="bi bi-check-circle"></i> تحديث';

    document.getElementById('cancelEditBtn').classList.remove('d-none');
}

function cancelEdit() {

    document.getElementById('category_name').value = '';
    document.getElementById('edit_id').value = '';

    document.getElementById('formTitle').innerHTML =
        '<i class="bi bi-plus-circle"></i> إضافة تصنيف جديد';

    document.getElementById('categoryForm').action = "{{ route('categories.store') }}";

    let methodField = document.getElementById('methodField');
    if (methodField) methodField.remove();

    document.getElementById('saveBtn').innerHTML =
        '<i class="bi bi-check-circle"></i> حفظ';

    document.getElementById('cancelEditBtn').classList.add('d-none');
}

</script>

@endsection
