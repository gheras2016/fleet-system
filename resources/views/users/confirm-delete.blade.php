@extends('layout.layout')

@section('content')

<div class="page-title mb-3">
    <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.8rem; margin-left: 6px; color:#dc3545;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تأكيد حذف المستخدم</span>
</div>

<div class="card p-4 shadow-sm">

    <h5 class="fw-bold text-danger mb-4">هل أنت متأكد من حذف هذا المستخدم؟</h5>

    <div class="mb-3">
        <strong>ID:</strong> {{ $user->id }}
    </div>

    <div class="mb-3">
        <strong>الاسم:</strong> {{ $user->name }}
    </div>

    <div class="mb-3">
        <strong>البريد الإلكتروني:</strong> {{ $user->email }}
    </div>

    <div class="alert alert-danger mt-4">
        <i class="bi bi-x-octagon-fill"></i>
        هذا الإجراء لا يمكن التراجع عنه.
    </div>

    <div class="d-flex gap-2">

        <form action="{{ route('users.destroy', $user) }}" method="POST">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger fw-bold px-4">
                <i class="bi bi-trash"></i> حذف نهائي
            </button>
        </form>

        <a href="{{ route('users.index') }}" class="btn btn-secondary fw-bold px-4">
            <i class="bi bi-arrow-right"></i> إلغاء
        </a>

    </div>

</div>

@endsection
