@extends('layout.layout')

@section('content')

<h3 class="mb-4">تعديل المحضر</h3>

<div class="card p-4 shadow-sm">

<form action="{{ route('memos.update', $memo->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row">

        {{-- اسم المحضر --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">اسم المحضر</label>
            <input type="text" name="title" class="form-control" 
                   value="{{ $memo->title }}" required>
        </div>

        {{-- تاريخ المحضر --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">تاريخ المحضر</label>
            <input type="date" name="memo_date" class="form-control" 
                   value="{{ $memo->memo_date }}" required>
        </div>

        {{-- اختيار نوع الجهة --}}
        <div class="col-md-6 mb-3">
            <label class="fw-bold">نوع الجهة</label>
            <select id="entity_type" name="entity_type" class="form-select" required>
                <option value="">اختر النوع</option>
                <option value="driver" {{ $memo->related_type == 'driver' ? 'selected' : '' }}>سائق</option>
                <option value="supervisor" {{ $memo->related_type == 'supervisor' ? 'selected' : '' }}>مشرف</option>
            </select>
        </div>

        {{-- قائمة الأسماء حسب النوع --}}
        <div class="col-md-6 mb-3" id="entity_select_box">
            <label class="fw-bold">اختر الشخص</label>
            <select name="employee_id" id="entity_select" class="form-select" required>
                <option value="">اختر</option>

                {{-- في حالة كان النوع سائق --}}
                @if($memo->related_type == 'driver')
                    @foreach($drivers as $d)
                        <option value="{{ $d->id }}" 
                            {{ $memo->related_id == $d->id ? 'selected' : '' }}>
                            {{ $d->name }}
                        </option>
                    @endforeach
                @endif

                {{-- في حالة كان النوع مشرف --}}
                @if($memo->related_type == 'supervisor')
                    @foreach($supervisors as $s)
                        <option value="{{ $s->id }}" 
                            {{ $memo->related_id == $s->id ? 'selected' : '' }}>
                            {{ $s->name }}
                        </option>
                    @endforeach
                @endif

            </select>
        </div>

        {{-- المرفقات (اختياري) --}}
        <div class="col-md-12 mb-3">
            <label class="fw-bold">استبدال المرفقات (اختياري)</label>
            <input type="file" name="attachments[]" class="form-control" multiple>
            <small class="text-muted">اتركه فارغًا إذا لا تريد تغيير الملفات.</small>
        </div>

        {{-- ملاحظات --}}
        <div class="col-md-12 mb-3">
            <label class="fw-bold">ملاحظات</label>
            <textarea name="notes" class="form-control">{{ $memo->notes }}</textarea>
        </div>

    </div>

    <button class="btn btn-warning fw-bold mt-3">
        <i class="bi bi-pencil-square"></i> تحديث المحضر
    </button>

</form>

</div>

{{-- سكربت تغيير القوائم --}}
<script>
document.getElementById('entity_type').addEventListener('change', function () {

    let type = this.value;
    let box = document.getElementById('entity_select_box');
    let select = document.getElementById('entity_select');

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
