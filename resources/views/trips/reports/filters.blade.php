<div>
    <!-- The best way to take care of the future is to take care of the present moment. - Thich Nhat Hanh -->
</div>
<form method="GET" class="row mb-4">

    <div class="col-md-3">
        <label>الفرع</label>
        <select name="branch_id" class="form-control">
            <option value="">الكل</option>
            @foreach($branches as $b)
                <option value="{{ $b->id }}" {{ request('branch_id') == $b->id ? 'selected' : '' }}>
                    {{ $b->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label>نوع الرحلة</label>
        <select name="type" class="form-control">
            <option value="">الكل</option>
            <option value="mission" {{ request('type')=='mission' ? 'selected' : '' }}>مشوار</option>
            <option value="school" {{ request('type')=='school' ? 'selected' : '' }}>مدرسية</option>
        </select>
    </div>

    <div class="col-md-3">
        <label>السائق</label>
        <select name="driver_id" class="form-control">
            <option value="">الكل</option>
            @foreach($drivers as $d)
                <option value="{{ $d->id }}" {{ request('driver_id') == $d->id ? 'selected' : '' }}>
                    {{ $d->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label>المركبة</label>
        <select name="vehicle_id" class="form-control">
            <option value="">الكل</option>
            @foreach($vehicles as $v)
                <option value="{{ $v->id }}" {{ request('vehicle_id') == $v->id ? 'selected' : '' }}>
                    {{ $v->operational_number }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3 mt-3">
        <label>من تاريخ</label>
        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
    </div>

    <div class="col-md-3 mt-3">
        <label>إلى تاريخ</label>
        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
    </div>

    <div class="col-md-3 mt-4 d-flex align-items-end">
        <button class="btn btn-dark w-100">بحث</button>
    </div>

</form>
