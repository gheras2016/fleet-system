@extends('layout.layout')

@section('content')

{{-- 🔵 العنوان + زر إضافة محضر --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">قائمة المحاضر</h3>

    <a href="{{ route('memos.create') }}" class="btn btn-success fw-bold">
        <i class="bi bi-plus-circle"></i> إضافة محضر جديد
    </a>
</div>

{{-- 🔵 فلاتر البحث --}}
<form method="GET" action="{{ route('memos.index') }}" class="card p-3 mb-4 shadow-sm">

    <div class="row">

        {{-- اسم المحضر --}}
        <div class="col-md-3 mb-2">
            <label class="fw-bold">اسم المحضر</label>
            <input type="text" name="title" value="{{ request('title') }}" class="form-control">
        </div>

        {{-- نوع الجهة --}}
        <div class="col-md-3 mb-2">
            <label class="fw-bold">نوع الجهة</label>
            <select id="filter_type" name="filter_type" class="form-select">
                <option value="">الكل</option>
                <option value="driver" {{ request('filter_type')=='driver' ? 'selected' : '' }}>سائق</option>
                <option value="supervisor" {{ request('filter_type')=='supervisor' ? 'selected' : '' }}>مشرف</option>
            </select>
        </div>

        {{-- الشخص حسب النوع --}}
        <div class="col-md-3 mb-2" id="filter_employee_box" style="display:none;">
            <label class="fw-bold">الشخص</label>
            <select id="filter_employee" name="employee_id" class="form-select">
                <option value="">الكل</option>
            </select>
        </div>

        {{-- من تاريخ --}}
        <div class="col-md-3 mb-2">
            <label class="fw-bold">من تاريخ</label>
            <input type="date" name="from" value="{{ request('from') }}" class="form-control">
        </div>

        {{-- إلى تاريخ --}}
        <div class="col-md-3 mb-2">
            <label class="fw-bold">إلى تاريخ</label>
            <input type="date" name="to" value="{{ request('to') }}" class="form-control">
        </div>

    </div>

    <button class="btn btn-primary mt-2">
        <i class="bi bi-search"></i> بحث
    </button>

</form>

{{-- 🔵 جدول المحاضر --}}
<div class="card p-3 shadow-sm">

<table class="table table-bordered text-center align-middle">
    <thead class="table-dark">
        <tr>
            <th>اسم المحضر</th>
            <th>الجهة</th>
            <th>الملف</th>
            <th>تاريخ الإضافة</th>
            <th>الإجراءات</th>
        </tr>
    </thead>

    <tbody>
        @forelse($memos as $memo)
            <tr>
                <td>{{ $memo->title }}</td>

                {{-- عرض اسم الجهة + نوعها --}}
                <td>
                    @if($memo->related_type === 'driver')
                        {{ $memo->driver->name ?? '—' }} <span class="text-muted">(سائق)</span>

                    @elseif($memo->related_type === 'supervisor')
                        {{ $memo->supervisor->name ?? '—' }} <span class="text-muted">(مشرف)</span>

                    @elseif($memo->related_type === 'employee')
                        {{ $memo->employee->name ?? '—' }} <span class="text-muted">(موظف)</span>

                    @else
                        —
                    @endif
                </td>

                {{-- زر عرض + تحميل --}}
                <td class="d-flex justify-content-center gap-2">
                    <a href="{{ asset('storage/'.$memo->file_path) }}" 
                       target="_blank" 
                       class="btn btn-sm btn-primary">
                        عرض
                    </a>

                    <a href="{{ asset('storage/'.$memo->file_path) }}" 
                       download 
                       class="btn btn-sm btn-success">
                        تحميل
                    </a>
                </td>

                <td>{{ $memo->created_at->format('Y-m-d') }}</td>

                {{-- أزرار عرض + تعديل + حذف --}}
                <td class="d-flex justify-content-center gap-2">

                    {{-- عرض --}}
                    <a href="{{ route('memos.show', $memo->id) }}" 
                       class="btn btn-sm btn-info">
                        عرض
                    </a>

                    {{-- تعديل --}}
                    <a href="{{ route('memos.edit', $memo->id) }}" 
                       class="btn btn-sm btn-warning">
                        تعديل
                    </a>

                    {{-- حذف --}}
                    <form action="{{ route('memos.destroy', $memo->id) }}" method="POST"
                          onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">حذف</button>
                    </form>

                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-muted">لا توجد محاضر مسجلة</td>
            </tr>
        @endforelse
    </tbody>
</table>

</div>

{{-- 🔵 سكربت تعبئة قائمة الأشخاص حسب نوع الجهة --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    let typeSelect = document.getElementById('filter_type');
    let box = document.getElementById('filter_employee_box');
    let select = document.getElementById('filter_employee');
    let selectedEmployee = "{{ request('employee_id') }}";

    function loadEmployees() {
        let type = typeSelect.value;

        select.innerHTML = '<option value="">الكل</option>';

        if (type === "") {
            box.style.display = "none";
            return;
        }

        box.style.display = "block";

        let data = [];

        @json($drivers ?? []).forEach(function(item) {
            if (type === "driver") {
                data.push({id: item.id, name: item.name});
            }
        });

        @json($supervisors ?? []).forEach(function(item) {
            if (type === "supervisor") {
                data.push({id: item.id, name: item.name});
            }
        });

        data.forEach(function(item) {
            let option = document.createElement('option');
            option.value = item.id;
            option.text = item.name;

            if (selectedEmployee == item.id) {
                option.selected = true;
            }

            select.appendChild(option);
        });
    }

    loadEmployees();
    typeSelect.addEventListener('change', loadEmployees);

});
</script>

@endsection
