<div class="top-header">

    <div class="user-box">
        <div class="user-icon">
            <i class="bi bi-person-fill"></i>
        </div>
        <span>{{ Auth::user()->name ?? 'مستخدم' }}</span>
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-delete">
            <i class="bi bi-box-arrow-right"></i> خروج
        </button>
    </form>

</div>
