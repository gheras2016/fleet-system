@extends('layout.layout')

@section('content')

<div class="page-title mb-3">
    <i class="bi bi-truck" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">إضافة مركبة جديدة</span>
</div>

<div class="card p-4 shadow-sm">

    <form action="{{ route('vehicles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- ===========================
                البيانات الأساسية
        ============================ --}}
        <h5 class="fw-bold mb-3">البيانات الأساسية</h5>

        <div class="row mb-3">

            <div class="col-md-4">
                <label class="form-label fw-bold">رقم اللوحة</label>
                <input type="text" name="plate_number" class="form-control" placeholder="أدخل رقم اللوحة">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">النوع</label>
                <input type="text" name="model" class="form-control" placeholder="مثال: Toyota Coaster">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">سنة الصنع</label>
                <input type="number" name="year" class="form-control" placeholder="مثال: 2020">
            </div>

        </div>

        {{-- ===========================
                بيانات الترخيص
        ============================ --}}
        <h5 class="fw-bold mb-3 mt-4">بيانات الترخيص</h5>

        <div class="row mb-3">

            <div class="col-md-4">
                <label class="form-label fw-bold">رقم الشاسيه</label>
                <input type="text" name="chassis_number" class="form-control" placeholder="أدخل رقم الشاسيه">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">رقم الرخصة</label>
                <input type="text" name="license_number" class="form-control" placeholder="أدخل رقم الرخصة">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">تاريخ انتهاء الترخيص</label>
                <input type="date" name="license_expiry_date" class="form-control">
            </div>

        </div>

        {{-- ===========================
                بيانات تشغيلية
        ============================ --}}
        <h5 class="fw-bold mb-3 mt-4">بيانات تشغيلية</h5>

        <div class="row mb-3">

            <div class="col-md-4">
                <label class="form-label fw-bold">الرقم التشغيلي</label>
                <input type="text" name="operational_number" class="form-control" placeholder="أدخل الرقم التشغيلي">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">الفحص الدوري</label>
                <input type="date" name="periodic_inspection" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">صلاحية التأمين</label>
                <input type="date" name="insurance_expiry" class="form-control">
            </div>

        </div>

        <div class="row mb-3">

            <div class="col-md-4">
                <label class="form-label fw-bold">بطاقة التشغيل</label>
                <input type="date" name="operation_card_expiry" class="form-control">
            </div>

            {{-- ⭐ عدد المقاعد --}}
            <div class="col-md-4">
                <label class="form-label fw-bold">عدد المقاعد</label>
                <select name="capacity" class="form-select" required>
                    <option value="">— اختر عدد المقاعد —</option>
                    @for($i = 4; $i <= 30; $i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
            </div>

            {{-- الفرع --}}
            <div class="col-md-4">
                <label class="form-label fw-bold">الفرع</label>
                <select name="branch_id" class="form-select" required>
                    <option value="">— اختر الفرع —</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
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
                <input type="number" name="current_mileage" class="form-control" placeholder="أدخل قراءة العداد">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">تاريخ الشراء</label>
                <input type="date" name="purchase_date" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">حالة المركبة</label>
                <select name="status" class="form-select">
                    <option value="active">نشطة</option>
                    <option value="maintenance">تحت الصيانة</option>
                    <option value="inactive">غير نشطة</option>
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
                        <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                    @endforeach
                </select>
            </div>

        </div>

        {{-- ===========================
                ⭐ مرفقات المركبة
        ============================ --}}
        <h5 class="fw-bold mb-3 mt-4">مرفقات المركبة</h5>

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
                <i class="bi bi-check2-circle"></i> حفظ
            </button>

            <a href="{{ route('vehicles.index') }}" class="btn btn-secondary fw-bold px-4">
                <i class="bi bi-x-circle"></i> إلغاء
            </a>
        </div>

    </form>

</div>

@endsection
