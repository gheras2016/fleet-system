@extends('layouts.layout')

@section('content')
<div class="container">

    <h3 class="mb-4">إدارة المشرفين</h3>

    {{-- الفلاتر --}}
    <form method="GET" action="{{ route('supervisors.index') }}" class="row g-3 mb-4">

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
            <label>المركبة</label>
            <select name="vehicle_id" class="form-control">
                <option value="">كل المركبات</option>
                @foreach($vehicles as $vehicle)
                    <option value="{{ $vehicle->id }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                        {{ $vehicle->plate_number }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label>اسم المرافق</label>
            <input type="text" name="name" value="{{ request('name') }}" class="form-control">
        </div>

        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-primary w-100">بحث</button>
        </div>

    </form>

    <div class="mb-3">
        <a href="{{ route('supervisors.create') }}" class="btn btn-success">إضافة مشرف جديد</a>
    </div>

    {{-- جدول المشرفين --}}
    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>الاسم</th>
                <th>الهوية</th>
                <th>الهاتف</th>
                <th>الفرع</th>
                <th>المركبة</th>
                <th>المرفقات</th>
                <th>إجراء</th>
            </tr>
        </thead>

        <tbody>
            @forelse($supervisors as $s)
                <tr>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->identity_number }}</td>
                    <td>{{ $s->phone }}</td>
                    <td>{{ $s->branch->name ?? '-' }}</td>
                    <td>{{ $s->vehicle->plate_number ?? '-' }}</td>

                    <td>
                        {{ $s->documents->count() }} ملف
                    </td>

                    <td>
                        <a href="{{ route('supervisors.show', $s->id) }}" class="btn btn-info btn-sm">عرض</a>
                        <a href="{{ route('supervisors.edit', $s->id) }}" class="btn btn-warning btn-sm">تعديل</a>

                        <form action="{{ route('supervisors.destroy', $s->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">لا توجد بيانات</td></tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
