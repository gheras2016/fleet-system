@extends('layout.layout')

@section('content')

<h3 class="mb-4">إضافة محضر جديد</h3>

<div class="card p-4 shadow-sm">

<form action="{{ route('memos.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row">

        {{-- اسم المحضر --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">اسم المحضر</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        {{-- تاريخ المحضر --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">تاريخ المحضر</label>
            <input type="date" name="memo_date" class="form-control" required>
        </div>

        {{-- اختيار نوع الجهة --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">نوع الجهة</label>
            <select id="entity_type" name="entity_type" class="form-select" required>
                <option value="">اختر النوع</option>
                <option value="driver">سائق</option>
                <option value="supervisor">مشرف</option>
            </select>
        </div>

        {{-- قائمة الأسماء حسب النوع --}}
        <div class="col-md-6 mb-3" id="entity_select_box" style="display:none;">
            <label class="fw-bold">اختر الشخص</label>
            <select name="employee_id" id="entity_select" class="form-select" required>
                <option value="">اختر</option>
            </select>
        </div>

        {{-- المرفقات --}}
        <div class="col-md-12 mb-3">
            <label class="fw-bold">المرفقات</label>
            <input type="file" name="attachments[]" class="form-control" multiple required>
        </div>

        {{-- ملاحظات --}}
        <div class="col-md-12 mb-3">
            <label class="fw-bold">ملاحظات</label>
            <textarea name="notes" class="form-control"></textarea>
        </div>

    </div>

    <button class="btn btn-success fw-bold mt-3">
        <i class="bi bi-check-circle"></i> حفظ المحضر
    </button>

</form>

</div>

{{-- سكربت تغيير القوائم --}}
<script>
document.getElementById('entity_type').addEventListener('change', function () {

    let type = this.value;
    let box = document.getElementById('entity_select_box');
    let select = document.getElementById('entity_select');

    // تفريغ القائمة
    select.innerHTML = '<option value="">اختر</option>';

    if (type === "") {
        box.style.display = "none";
        return;
    }

    box.style.display = "block";

    let data = [];

    // السائقين
    @json($drivers ?? []).forEach(function(item) {
        if (type === "driver") {
            data.push({id: item.id, name: item.name});
        }
    });

    // المشرفين
    @json($supervisors ?? []).forEach(function(item) {
        if (type === "supervisor") {
            data.push({id: item.id, name: item.name});
        }
    });

    // تعبئة القائمة
    data.forEach(function(item) {
        let option = document.createElement('option');
        option.value = item.id;
        option.text = item.name;
        select.appendChild(option);
    });

});
</script>

@endsection
