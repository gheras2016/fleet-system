@extends('layout.layout')

@section('content')

<div class="container">

    {{-- الهيدر الاحترافي --}}
    <div class="card shadow-sm mb-4" style="border-radius: 10px;">
        <div class="card-body d-flex justify-content-between align-items-center">

            <div>
                <h4 class="fw-bold mb-1">
                    <i class="bi bi-wrench-adjustable-circle" style="margin-left:6px;"></i>
                    تعديل سجل صيانة
                </h4>

                <div class="text-muted" style="font-size: 0.9rem;">
                    <span class="me-3">
                        <i class="bi bi-hash"></i> رقم التذكرة:
                        <strong>{{ $maintenance->id }}</strong>
                    </span>

                    <span class="me-3">
                        <i class="bi bi-calendar-event"></i>
                        آخر تحديث: {{ $maintenance->updated_at->format('Y-m-d') }}
                    </span>

                    <span>
                        <i class="bi bi-info-circle"></i>
                        الحالة: <strong>{{ $maintenance->status }}</strong>
                    </span>
                </div>
            </div>

            <div>
                <button form="maintenanceForm" class="btn btn-primary px-4 py-2 fw-bold">
                    <i class="bi bi-save"></i> حفظ التعديلات
                </button>
            </div>

        </div>
    </div>

    {{-- نموذج التعديل --}}
    <div class="card-system mb-3" style="padding:20px; background-color:#ffffff;">

        <form id="maintenanceForm" action="{{ route('maintenances.update', $maintenance) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">

                {{-- اليسار: المعلومات الأساسية --}}
                <div class="col-md-8">

                    <div class="card mb-3">
                        <div class="card-header fw-bold">المعلومات الأساسية</div>

                        <div class="card-body">

                            {{-- المركبة (الرقم التشغيلي فقط) --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">المركبة (الرقم التشغيلي)</label>
                                <select name="vehicle_id" class="form-select">
                                    @foreach($vehicles as $v)
                                        <option value="{{ $v->id }}" {{ $maintenance->vehicle_id == $v->id ? 'selected' : '' }}>
                                            {{ $v->operational_number }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- الحالة --}}
<div class="mb-3">
    <label class="form-label fw-bold">الحالة</label>
    <select name="status" class="form-select" id="statusSelect">
        <option value="open"        {{ $maintenance->status == 'open' ? 'selected' : '' }}>مفتوح</option>
        <option value="in_progress" {{ $maintenance->status == 'in_progress' ? 'selected' : '' }}>قيد التنفيذ</option>
        <option value="closed"      {{ $maintenance->status == 'closed' ? 'selected' : '' }}>مغلق</option>
    </select>
</div>

                            {{-- نوع الصيانة --}}
<div class="mb-3">
    <label class="form-label fw-bold">نوع الصيانة</label>
    <select name="type" id="maintenance_type" class="form-select" onchange="toggleLaborCost()">
        <option value="internal" {{ $maintenance->type == 'internal' ? 'selected' : '' }}>داخلية</option>
        <option value="external" {{ $maintenance->type == 'external' ? 'selected' : '' }}>خارجية</option>
    </select>
</div>

{{-- المصنعية --}}
<div class="mb-3" id="labor_cost_box" style="{{ $maintenance->type == 'external' ? '' : 'display:none;' }}">
    <label class="form-label fw-bold">تكلفة المصنعية</label>
    <input type="number" step="0.01" name="labor_cost" class="form-control"
           value="{{ $maintenance->labor_cost }}">
</div>

{{-- الوصف --}}
<div class="mb-3">
    <label class="form-label fw-bold">الوصف</label>
    <textarea name="problem_description" class="form-control" rows="4">{{ $maintenance->problem_description }}</textarea>
</div>


                            {{-- تاريخ الطلب --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">تاريخ الطلب</label>
                                <input type="datetime-local" name="requested_at" class="form-control"
                                       value="{{ $maintenance->requested_at }}">
                            </div>

                        </div>
                    </div>

                </div>

                {{-- اليمين: قطع الغيار + المرفقات --}}
                <div class="col-md-4">

                    {{-- قطع الغيار --}}
                    <div class="card mb-3" style="background:#fff; border-radius:10px;">
                        <div class="card-header fw-bold">قطع الغيار</div>

                        <div class="card-body" style="padding:12px 15px;">

                            {{-- من المخزون --}}
                            <label class="form-label fw-bold">من المخزون</label>
                            <div class="row g-2 mb-3">

                                <div class="col-6">
                                    <select id="stock_part" class="form-select form-select-sm" onchange="fillStockPrice()">
                                        <option value="">— اختر —</option>
                                        @foreach($spareParts as $part)
                                            <option value="{{ $part->id }}"
                                                    data-name="{{ $part->name }}"
                                                    data-price="{{ $part->unit_price }}">
                                                {{ $part->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-3">
                                    <input type="number" id="stock_qty" class="form-control form-control-sm" placeholder="كمية" oninput="fillStockPrice()">
                                </div>

                                <div class="col-2">
                                    <input type="number" id="stock_price" class="form-control form-control-sm text-end" placeholder="سعر" readonly>
                                </div>

                                <div class="col-1 text-center">
                                    <button type="button" class="btn btn-success btn-sm p-1" onclick="addStockPart()">
                                        <i class="bi bi-plus-circle"></i>
                                    </button>
                                </div>

                            </div>

                            {{-- شراء جديد --}}
                            <label class="form-label fw-bold">شراء جديد</label>
                            <div class="row g-2 mb-3">

                                <div class="col-6">
                                    <input type="text" id="new_name" class="form-control form-control-sm" placeholder="اسم">
                                </div>

                                <div class="col-3">
                                    <input type="number" id="new_qty" class="form-control form-control-sm" placeholder="كمية">
                                </div>

                                <div class="col-2">
                                    <input type="number" id="new_price" class="form-control form-control-sm" placeholder="سعر">
                                </div>

                                <div class="col-1 text-center">
                                    <button type="button" class="btn btn-primary btn-sm p-1" onclick="addNewPart()">
                                        <i class="bi bi-plus-circle-fill"></i>
                                    </button>
                                </div>

                            </div>

                            {{-- جدول القطع --}}
                            <div style="max-height: 260px; overflow-y:auto;">
                                <table class="table table-bordered table-sm" id="parts_table">
                                    <thead class="table-light">
                                        <tr>
                                            <th>القطعة</th>
                                            <th>كمية</th>
                                            <th>سعر</th>
                                            <th>إجمالي</th>
                                            <th>نوع</th>
                                            <th>حذف</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach($maintenance->spareParts as $i => $p)
                                            <tr>
                                                <td>{{ $p->sparePart?->name ?? $p->external_name }}</td>
                                                <td>{{ $p->quantity_used }}</td>
                                                <td>{{ $p->unit_price }}</td>
                                                <td>{{ $p->total_price }}</td>
                                                <td>{{ $p->source_type == 'stock' ? 'مخزون' : 'شراء' }}</td>
                                                <td>
                                                    <button type="button" class="btn btn-danger btn-sm p-1" onclick="this.parentElement.parentElement.remove()">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>

                                                <input type="hidden" name="spare_parts[{{ $i }}][spare_part_id]" value="{{ $p->spare_part_id }}">
                                                <input type="hidden" name="spare_parts[{{ $i }}][external_name]" value="{{ $p->external_name }}">
                                                <input type="hidden" name="spare_parts[{{ $i }}][quantity_used]" value="{{ $p->quantity_used }}">
                                                <input type="hidden" name="spare_parts[{{ $i }}][unit_price]" value="{{ $p->unit_price }}">
                                                <input type="hidden" name="spare_parts[{{ $i }}][source_type]" value="{{ $p->source_type }}">
                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>

                    {{-- المرفقات --}}
                    <div class="card mb-3" style="background:#fff; border-radius:10px;">
                        <div class="card-header fw-bold">المرفقات</div>

                        <div class="card-body" style="padding:12px 15px;">
                            <input type="file" name="attachments[]" class="form-control form-control-sm" multiple>
                        </div>
                    </div>

                </div>

            </div>

        </form>

    </div>

</div>

{{-- سكربت قطع الغيار + المصنعية --}}
<script>
function toggleLaborCost() {
    let type = document.getElementById('maintenance_type').value;
    let box = document.getElementById('labor_cost_box');
    box.style.display = type === 'External' ? 'block' : 'none';
}

let index = {{ count($maintenance->spareParts) }};

function fillStockPrice() {
    let part = document.getElementById('stock_part');
    let qty = parseFloat(document.getElementById('stock_qty').value) || 1;
    let unitPrice = parseFloat(part.options[part.selectedIndex].dataset.price) || 0;
    let total = unitPrice * qty;
    document.getElementById('stock_price').value = total.toFixed(2);
}

function addStockPart() {
    let part = document.getElementById('stock_part');
    let qty = document.getElementById('stock_qty').value;
    let totalPrice = document.getElementById('stock_price').value;

    if (!part.value || qty <= 0 || totalPrice <= 0) {
        alert("يرجى اختيار قطعة وتحديد الكمية");
        return;
    }

    let name = part.options[part.selectedIndex].dataset.name;
    let unitPrice = parseFloat(totalPrice) / parseFloat(qty);

    addRow({
        spare_part_id: part.value,
        external_name: '',
        quantity_used: qty,
        unit_price: unitPrice,
        source_type: 'stock',
        name: name
    });
}

function addNewPart() {
    let name = document.getElementById('new_name').value;
    let qty = document.getElementById('new_qty').value;
    let price = document.getElementById('new_price').value;

    if (!name || qty <= 0 || price <= 0) {
        alert("يرجى إدخال اسم القطعة والكمية والسعر");
        return;
    }

    addRow({
        spare_part_id: '',
        external_name: name,
        quantity_used: qty,
        unit_price: price,
        source_type: 'external',
        name: name
    });
}

function addRow(data) {
    let table = document.querySelector('#parts_table tbody');
    let total = data.quantity_used * data.unit_price;

    let row = `
        <tr>
            <td>${data.name}</td>
            <td>${data.quantity_used}</td>
            <td>${data.unit_price}</td>
            <td>${total}</td>
            <td>${data.source_type == 'stock' ? 'مخزون' : 'شراء'}</td>
            <td>
                <button type="button" class="btn btn-danger btn-sm p-1" onclick="this.parentElement.parentElement.remove()">
                    <i class="bi bi-trash"></i>
                </button>
            </td>

            <input type="hidden" name="spare_parts[${index}][spare_part_id]" value="${data.spare_part_id}">
            <input type="hidden" name="spare_parts[${index}][external_name]" value="${data.external_name}">
            <input type="hidden" name="spare_parts[${index}][quantity_used]" value="${data.quantity_used}">
            <input type="hidden" name="spare_parts[${index}][unit_price]" value="${data.unit_price}">
            <input type="hidden" name="spare_parts[${index}][source_type]" value="${data.source_type}">
        </tr>
    `;

    table.insertAdjacentHTML('beforeend', row);
    index++;
}
</script>

@endsection
