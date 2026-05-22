@extends('layouts.layout')

@section('content')
<div class="container">

    <h2 class="fw-bold mb-4">استيراد الطلاب من Excel</h2>

    {{-- رسائل النجاح --}}
    @if(session('success'))
        <div class="alert alert-success fw-bold">
            {{ session('success') }}
        </div>
    @endif

    {{-- رسائل الأخطاء --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card p-4 shadow-sm">

        <form action="{{ route('students.import') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">اختر ملف Excel</label>
                <input type="file" name="file" class="form-control" required>
                <small class="text-muted">الملفات المسموحة: xlsx, xls</small>
            </div>

            <button class="btn btn-primary fw-bold px-4">
                <i class="bi bi-upload"></i> استيراد الآن
            </button>

            <a href="{{ route('students.index') }}" class="btn btn-secondary fw-bold px-4 ms-2">
                <i class="bi bi-arrow-right"></i> رجوع
            </a>

        </form>

    </div>

</div>
@endsection
