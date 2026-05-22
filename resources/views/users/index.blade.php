@extends('layout.layout')

@section('content')

<div class="page-title mb-3">
    <i class="bi bi-person-badge" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">المستخدمين</span>
</div>

{{-- ===========================
        Dashboard Cards
=========================== --}}
<div class="row mb-4">

    {{-- إجمالي المستخدمين --}}
    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #0d6efd;">
            <h6 class="fw-bold text-primary">
                <i class="bi bi-people-fill"></i> إجمالي المستخدمين
            </h6>
            <div class="fs-4 fw-bold text-primary">
                {{ $users->count() }}
            </div>
        </div>
    </div>

    {{-- موثقين --}}
    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #198754;">
            <h6 class="fw-bold text-success">
                <i class="bi bi-check-circle-fill"></i> موثقين
            </h6>
            <div class="fs-4 fw-bold text-success">
                {{ $users->whereNotNull('email_verified_at')->count() }}
            </div>
        </div>
    </div>

    {{-- غير موثقين --}}
    <div class="col-md-3">
        <div class="card p-3 shadow-sm text-center" style="border-left: 6px solid #dc3545;">
            <h6 class="fw-bold text-danger">
                <i class="bi bi-x-circle-fill"></i> غير موثقين
            </h6>
            <div class="fs-4 fw-bold text-danger">
                {{ $users->whereNull('email_verified_at')->count() }}
            </div>
        </div>
    </div>

</div>

{{-- ===========================
        جدول المستخدمين
=========================== --}}
<div class="card p-4 shadow-sm">

    <div class="d-flex justify-content-between mb-3">
        <h5 class="fw-bold mb-0">قائمة المستخدمين</h5>

        {{-- زر إضافة مستخدم (للمدير فقط) --}}
        @if(Auth::user()->role === 'admin')
        <a href="{{ route('users.create') }}" class="btn btn-success fw-bold">
            <i class="bi bi-plus-circle"></i> إضافة مستخدم
        </a>
        @endif
    </div>

    <table class="table table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>الاسم</th>
                <th>البريد الإلكتروني</th>
                <th>الدور</th>
                <th>الفرع</th>
                <th>الجنس</th>
                <th>الصلاحيات (المراحل والصفوف)</th>
                <th>تاريخ الإنشاء</th>
                <th width="180">الإجراءات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($users as $user)

            <tr>
                <td>{{ $user->id }}</td>

                <td>{{ $user->name }}</td>

                <td>{{ $user->email }}</td>

                {{-- الدور --}}
                <td>
                    @if($user->role === 'admin')
                        <span class="badge bg-primary">مدير نظام</span>
                    @elseif($user->role === 'supervisor')
                        <span class="badge bg-warning text-dark">مشرف</span>
                    @else
                        <span class="badge bg-secondary">موظف</span>
                    @endif
                </td>

                {{-- 🔥 الفرع --}}
                <td>
                    @if($user->branch)
                        <span class="badge bg-info text-dark">{{ $user->branch->name }}</span>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>

                {{-- 🔥 الجنس --}}
                <td>
                    @if($user->gender_scope === 'male')
                        <span class="badge bg-primary">بنين</span>
                    @elseif($user->gender_scope === 'female')
                        <span class="badge bg-danger">بنات</span>
                    @else
                        <span class="badge bg-success">بنين + بنات</span>
                    @endif
                </td>

                {{-- 🔥 الصلاحيات الخاصة بالموظف --}}
                <td>
                    @if($user->role === 'employee')

                        {{-- المراحل --}}
                        <div>
                            <strong>المراحل:</strong>
                            @if($user->assigned_stages)
                                <span class="badge bg-info text-dark">
                                    {{ implode('، ', $user->assigned_stages) }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </div>

                        {{-- الصفوف --}}
                        <div class="mt-1">
                            <strong>الصفوف:</strong>
                            @if($user->assigned_grades)
                                <span class="badge bg-success">
                                    {{ implode('، ', $user->assigned_grades) }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </div>

                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>

                <td>{{ $user->created_at }}</td>

                <td>

                    {{-- زر العرض --}}
                    <a href="{{ route('users.show', $user) }}" 
                       class="btn btn-sm text-white"
                       style="background:#0d6efd;">
                        <i class="bi bi-eye"></i>
                    </a>

                    {{-- زر التعديل --}}
                    @if(Auth::user()->role === 'admin')
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>
                    @endif

                    {{-- زر الحذف --}}
                    @if(Auth::user()->role === 'admin' && $user->role !== 'admin')
                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                    @endif

                </td>

            </tr>

            @endforeach
        </tbody>

    </table>

</div>

@endsection
