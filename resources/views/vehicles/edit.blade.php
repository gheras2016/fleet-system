@extends('layout.layout')

@section('content')

<div class="page-title mb-3">
    <i class="bi bi-pencil-square" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تعديل بيانات المركبة</span>
</div>

<div class="card p-4 shadow-sm">

    {{-- ⭐ فورم تعديل المركبة فقط --}}
    <form action="{{ route('vehicles.update', $vehicle) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- ===========================
                البيانات الأساسية
        ============================ --}}
        <h5 class="fw-bold mb-3">البيانات الأساسية</h5>

        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">رقم اللوحة</label>
                <input type="text" name="plate_number" value="{{ $vehicle->plate_number }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">النوع</label>
                <input type="text" name="model" value="{{ $vehicle->model }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">سنة الصنع</label>
                <input type="number" name="year" value="{{ $vehicle->year }}" class="form-control">
            </div>
        </div>

        {{-- ===========================
                بيانات الترخيص
        ============================ --}}
        <h5 class="fw-bold mb-3 mt-4">بيانات الترخيص</h5>

        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">رقم الشاسيه</label>
                <input type="text" name="chassis_number" value="{{ $vehicle->chassis_number }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">رقم الرخصة</label>
                <input type="text" name="license_number" value="{{ $vehicle->license_number }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">تاريخ انتهاء الترخيص</label>
                <input type="date" name="license_expiry_date" value="{{ $vehicle->license_expiry_date }}" class="form-control">
            </div>
        </div>

        {{-- ===========================
                بيانات تشغيلية
        ============================ --}}
        <h5 class="fw-bold mb-3 mt-4">بيانات تشغيلية</h5>

        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">الرقم التشغيلي</label>
                <input type="text" name="operational_number" value="{{ $vehicle->operational_number }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">الفحص الدوري</label>
                <input type="date" name="periodic_inspection" value="{{ $vehicle->periodic_inspection }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">صلاحية التأمين</label>
                <input type="date" name="insurance_expiry" value="{{ $vehicle->insurance_expiry }}" class="form-control">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">بطاقة التشغيل</label>
                <input type="date" name="operation_card_expiry" value="{{ $vehicle->operation_card_expiry }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">عدد المقاعد</label>
                <select name="capacity" class="form-select" required>
                    @for($i = 4; $i <= 30; $i++)
                        <option value="{{ $i }}" {{ $vehicle->capacity == $i ? 'selected' : '' }}>
                            {{ $i }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">الفرع</label>
                <select name="branch_id" class="form-select" required>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ $vehicle->branch_id == $branch->id ? 'selected' : '' }}>
                            {{ $branch->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- ===========================
                بيانات إضافية
        ============================ --}}
        <h5 class="fw-bold mb-3 mt-4">بيانات إضافية</h5>

        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">العداد الحالي</label>
                <input type="number" name="current_mileage" value="{{ $vehicle->current_mileage }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">تاريخ الشراء</label>
                <input type="date" name="purchase_date" value="{{ $vehicle->purchase_date }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">حالة المركبة</label>
                <select name="status" class="form-select">
                    <option value="active" {{ $vehicle->status=='active'?'selected':'' }}>نشطة</option>
                    <option value="maintenance" {{ $vehicle->status=='maintenance'?'selected':'' }}>تحت الصيانة</option>
                    <option value="inactive" {{ $vehicle->status=='inactive'?'selected':'' }}>غير نشطة</option>
                </select>
            </div>
        </div>

        {{-- ===========================
                السائق
        ============================ --}}
        <h5 class="fw-bold mb-3 mt-4">السائق</h5>

        <div class="row mb-4">
            <div class="col-md-6">
                <label class="form-label fw-bold">السائق</label>
                <select name="driver_id" class="form-select">
                    <option value="">— اختر السائق —</option>
                    @foreach($drivers as $driver)
                        <option value="{{ $driver->id }}" {{ $vehicle->driver_id==$driver->id?'selected':'' }}>
                            {{ $driver->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- ===========================
                ⭐ رفع مرفقات جديدة
        ============================ --}}
        <h5 class="fw-bold mb-3 mt-4">إضافة مرفقات جديدة</h5>

        <div class="mb-4">
            <label class="form-label fw-bold">رفع مرفقات (يمكن اختيار أكثر من ملف)</label>
            <input type="file" name="attachments[]" class="form-control" multiple>
            <small class="text-muted">يدعم: PDF, JPG, PNG, DOCX — الحد الأقصى 10MB لكل ملف</small>
        </div>

        {{-- ===========================
                الأزرار
        ============================ --}}
        <div class="d-flex gap-2">
            <button class="btn btn-primary fw-bold px-4">
                <i class="bi bi-check2-circle"></i> تحديث
            </button>

            <a href="{{ route('vehicles.index') }}" class="btn btn-secondary fw-bold px-4">
                <i class="bi bi-x-circle"></i> إلغاء
            </a>
        </div>

    </form>

</div>

{{-- ⭐⭐⭐ جدول المرفقات خارج الفورم الأساسي ⭐⭐⭐ --}}
<div class="card p-3 shadow-sm mt-4">
    <h5 class="fw-bold mb-3">المرفقات الحالية</h5>

    <table class="table table-bordered text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>العنوان</th>
                <th>الملف</th>
                <th>تاريخ الإضافة</th>
                <th>إجراء</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vehicle->documents as $doc)
                <tr>
                    <td class="fw-bold">{{ $doc->title }}</td>
                    <td>
                        <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            عرض / تحميل
                        </a>
                    </td>
                    <td>{{ $doc->created_at->format('Y-m-d') }}</td>
                    <td>
                        <form action="{{ route('documents.destroy', $doc->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('هل تريد حذف هذا المرفق؟');">

                            @csrf
                            @method('DELETE')

                            <input type="hidden" name="redirect_to" value="vehicle_edit">
                            <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">

                            <button class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">لا توجد مرفقات لهذه المركبة.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
