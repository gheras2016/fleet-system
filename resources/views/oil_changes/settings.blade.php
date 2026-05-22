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


<div class="page-title mb-3">
    <i class="bi bi-gear"></i>
    <span style="font-size: 2rem; font-weight: 700;">إعدادات غيار الزيت</span>
</div>

<div class="card p-4 shadow-sm">

    {{-- ===========================
            Tabs Navigation
    ============================ --}}
    <ul class="nav nav-tabs mb-4" id="oilTabs" role="tablist">

        {{-- تبويب المخزون (الافتراضي) --}}
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold 
                {{ session('active_tab') == 'stock' || !session('active_tab') ? 'active' : '' }}"
                id="stock-tab"
                data-bs-toggle="tab"
                data-bs-target="#stockTab"
                type="button"
                role="tab">
                مخزون الزيت
            </button>
        </li>

        {{-- تبويب أنواع الزيوت --}}
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold 
                {{ session('active_tab') == 'types' ? 'active' : '' }}"
                id="types-tab"
                data-bs-toggle="tab"
                data-bs-target="#typesTab"
                type="button"
                role="tab">
                أنواع الزيوت
            </button>
        </li>

    </ul>

    <div class="tab-content">

        {{-- ===========================
                TAB 1: Oil Stock (DEFAULT)
        ============================ --}}
        <div class="tab-pane fade 
            {{ session('active_tab') == 'stock' || !session('active_tab') ? 'show active' : '' }}" 
            id="stockTab" role="tabpanel">

            <h5 class="fw-bold mb-3">إدارة مخزون الزيت</h5>

            {{-- ===========================
                    ADD STOCK FORM
            ============================ --}}
            <form action="{{ route('oil_stock.store') }}" method="POST">
                @csrf

                <div class="row mb-3">

                    <div class="col-md-4">
                        <label class="fw-bold">نوع الزيت</label>
                        <select name="oil_type_id" class="form-select" required>
                            @foreach($oil_types as $t)
                                <option value="{{ $t->id }}">{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="fw-bold">الكمية (لتر)</label>
                        <input type="number" name="quantity_liters" class="form-control" required min="1">
                    </div>

                    <div class="col-md-4">
                        <label class="fw-bold">تكلفة الشراء</label>
                        <input type="number" step="0.1" name="purchase_cost" class="form-control" placeholder="مثال: 350 (اختياري)">
                    </div>

                </div>

                <div class="mb-3">
                    <label class="fw-bold">المصدر</label>
                    <input type="text" name="source" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="fw-bold">ملاحظات</label>
                    <textarea name="notes" class="form-control"></textarea>
                </div>

                <button class="btn btn-success fw-bold px-4">
                    <i class="bi bi-plus-circle"></i> إضافة مخزون
                </button>
            </form>

            <hr class="my-4">

            {{-- ===========================
                    STOCK TABLE
            ============================ --}}
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>نوع الزيت</th>
                        <th>الكمية (لتر)</th>
                        <th>تكلفة الشراء</th>
                        <th>المصدر</th>
                        <th>التاريخ</th>
                        <th width="150">الإجراءات</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($stock as $s)
                    <tr>
                        <td>{{ $s->oilType?->name }}</td>

                        <td>{{ $s->quantity_liters < 0 ? 0 : $s->quantity_liters }}</td>

                        <td>{{ $s->purchase_cost ?? '—' }}</td>

                        <td>{{ $s->source }}</td>
                        <td>{{ $s->created_at->format('Y-m-d') }}</td>

                        <td>
                            <button class="btn btn-sm btn-warning editStockBtn"
                                data-id="{{ $s->id }}"
                                data-type="{{ $s->oil_type_id }}"
                                data-qty="{{ $s->quantity_liters }}"
                                data-cost="{{ $s->purchase_cost }}"
                                data-source="{{ $s->source }}"
                                data-notes="{{ $s->notes }}">
                                <i class="bi bi-pencil"></i>
                            </button>

                            <form action="{{ route('oil_stock.destroy', $s->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('حذف السجل؟')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- ===========================
                    EDIT STOCK MODAL
            ============================ --}}
            <div class="modal fade" id="editStockModal" tabindex="-1">
                <div class="modal-dialog">
                    <form class="modal-content" method="POST" id="editStockForm">
                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">تعديل المخزون</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <div class="mb-3">
                                <label class="fw-bold">نوع الزيت</label>
                                <select name="oil_type_id" id="edit_type" class="form-select" required>
                                    @foreach($oil_types as $t)
                                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold">الكمية (لتر)</label>
                                <input type="number" name="quantity_liters" id="edit_qty" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold">تكلفة الشراء</label>
                                <input type="number" step="0.1" name="purchase_cost" id="edit_cost" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold">المصدر</label>
                                <input type="text" name="source" id="edit_source" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold">ملاحظات</label>
                                <textarea name="notes" id="edit_notes" class="form-control"></textarea>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-primary fw-bold">تحديث</button>
                        </div>

                    </form>
                </div>
            </div>

        </div>

        {{-- ===========================
                TAB 2: Oil Types
        ============================ --}}
        <div class="tab-pane fade 
            {{ session('active_tab') == 'types' ? 'show active' : '' }}" 
            id="typesTab" role="tabpanel">

            <h5 class="fw-bold mb-3">إدارة أنواع الزيوت</h5>

            <form id="oilTypeForm" action="{{ route('oil_types.store') }}" method="POST">
                @csrf
                <div id="methodContainer"></div>
                <input type="hidden" id="type_id">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-bold">اسم الزيت</label>
                        <input type="text" name="name" id="type_name" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="fw-bold">اللتر/برميل</label>
                        <input type="number" name="liter_per_barrel" id="type_liters" class="form-control" required min="1">
                    </div>
                </div>

                <button class="btn btn-success fw-bold px-4" id="saveTypeBtn">
                    <i class="bi bi-save"></i> حفظ
                </button>

                <button type="button" class="btn btn-secondary fw-bold px-4 d-none" id="cancelEditType">
                    إلغاء التعديل
                </button>
            </form>

            <hr class="my-4">

            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>الاسم</th>
                        <th>اللتر/برميل</th>
                        <th width="150">الإجراءات</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($oil_types as $t)
                    <tr>
                        <td>{{ $t->name }}</td>
                        <td>{{ $t->liter_per_barrel }}</td>

                        <td>
                            <button class="btn btn-sm btn-warning editTypeBtn"
                                data-id="{{ $t->id }}"
                                data-name="{{ $t->name }}"
                                data-liters="{{ $t->liter_per_barrel }}">
                                <i class="bi bi-pencil"></i>
                            </button>

                            <form action="{{ route('oil_types.destroy', $t) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('حذف النوع؟')">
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
    // فتح نافذة تعديل المخزون
    document.querySelectorAll('.editStockBtn').forEach(btn => {
        btn.addEventListener('click', function () {

            document.getElementById('edit_type').value = this.dataset.type;
            document.getElementById('edit_qty').value = this.dataset.qty;
            document.getElementById('edit_cost').value = this.dataset.cost;
            document.getElementById('edit_source').value = this.dataset.source;
            document.getElementById('edit_notes').value = this.dataset.notes;

            document.getElementById('editStockForm').action = "/oil-stock/" + this.dataset.id;

            new bootstrap.Modal(document.getElementById('editStockModal')).show();
        });
    });

    // تعديل نوع الزيت
    document.querySelectorAll('.editTypeBtn').forEach(btn => {
        btn.addEventListener('click', function () {

            document.getElementById('type_id').value = this.dataset.id;
            document.getElementById('type_name').value = this.dataset.name;
            document.getElementById('type_liters').value = this.dataset.liters;

            document.getElementById('oilTypeForm').action = "/oil-types/" + this.dataset.id;

            document.getElementById('methodContainer').innerHTML =
                `<input type="hidden" name="_method" value="PUT">`;

            document.getElementById('saveTypeBtn').innerHTML =
                '<i class="bi bi-pencil"></i> تحديث';

            document.getElementById('cancelEditType').classList.remove('d-none');
        });
    });

    // إلغاء تعديل نوع الزيت
    document.getElementById('cancelEditType').addEventListener('click', function () {

        document.getElementById('oilTypeForm').reset();
        document.getElementById('type_id').value = "";
        document.getElementById('oilTypeForm').action = "{{ route('oil_types.store') }}";

        document.getElementById('methodContainer').innerHTML = "";

        document.getElementById('saveTypeBtn').innerHTML =
            '<i class="bi bi-save"></i> حفظ';

        this.classList.add('d-none');
    });
</script>

@endsection
