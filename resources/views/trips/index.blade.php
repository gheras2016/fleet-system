@extends('layout.layout')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>الرحلات</h3>
        <a href="{{ route('trips.create') }}" class="btn btn-primary">+ إنشاء رحلة جديدة</a>
    </div>

    <form method="GET" class="row mb-4">
        <div class="col-md-3">
            <label>الفرع</label>
            <select name="branch_id" class="form-control">
                <option value="">كل الفروع</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                        {{ $branch->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label>نوع الرحلة</label>
            <select name="type" class="form-control">
                <option value="">الكل</option>
                <option value="mission" {{ request('type')=='mission' ? 'selected' : '' }}>مشوار</option>
                <option value="school" {{ request('type')=='school' ? 'selected' : '' }}>رحلة مدرسية</option>
            </select>
        </div>

        <div class="col-md-3">
            <label>الحالة</label>
            <select name="status" class="form-control">
                <option value="">الكل</option>
                <option value="scheduled" {{ request('status')=='scheduled' ? 'selected' : '' }}>مجدولة</option>
                <option value="ongoing" {{ request('status')=='ongoing' ? 'selected' : '' }}>جارية</option>
                <option value="completed" {{ request('status')=='completed' ? 'selected' : '' }}>مكتملة</option>
            </select>
        </div>

        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-dark w-100">بحث</button>
        </div>
    </form>

    <table class="table table-bordered text-center align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>الفرع</th>
                <th>النوع</th>
                <th>العنوان</th>
                <th>الوجهة</th>
                <th>المركبة / السائق</th>
                <th>الحالة</th>
                <th>العمليات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($trips as $trip)
            <tr>
                <td>{{ $trip->id }}</td>
                <td>{{ $trip->branch->name ?? '-' }}</td>

                {{-- النوع + الجنس (مُدمجين بشكل هادئ) --}}
                <td class="text-start">
                    @if($trip->type == 'mission')
                        <span class="badge bg-light text-dark border">مشوار</span>
                    @else
                        <span class="badge bg-light text-dark border">رحلة مدرسية</span>

                        @if($trip->gender == 'boys')
                            <span class="badge bg-light text-dark border">بنين</span>
                        @elseif($trip->gender == 'girls')
                            <span class="badge bg-light text-dark border">بنات</span>
                        @endif
                    @endif
                </td>

                <td>{{ $trip->title }}</td>
                <td>{{ $trip->destination }}</td>

                {{-- المركبة والسائق --}}
                <td class="text-start">
                    @foreach($trip->vehicles as $v)
                        <div class="mb-1">

                            {{-- رقم المركبة --}}
                            <span class="badge bg-dark text-light" style="font-size: 12px;">
                                {{ $v->vehicle->operational_number ?? '—' }}
                            </span>

                            {{-- اسم السائق --}}
                            <span class="badge bg-light text-dark border" style="font-size: 12px;">
                                {{ $v->driver->name ?? '—' }}
                            </span>

                        </div>
                    @endforeach
                </td>

                {{-- الحالة --}}
                <td>
                    @if($trip->status == 'scheduled')
                        <span class="badge bg-secondary">مجدولة</span>
                    @elseif($trip->status == 'ongoing')
                        <span class="badge bg-info text-dark">جارية</span>
                    @else
                        <span class="badge bg-success">مكتملة</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('trips.show', $trip->id) }}" class="btn btn-sm btn-primary">عرض</a>
                    <a href="{{ route('trips.edit', $trip->id) }}" class="btn btn-sm btn-warning">تعديل</a>

                    <form action="{{ route('trips.destroy', $trip->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

</div>
@endsection
