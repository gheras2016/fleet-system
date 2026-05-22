@extends('layout.layout')

@section('content')

<div class="page-title mb-4">
    <i class="bi bi-droplet-half" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تقرير تغيير الزيت</span>
</div>

<ul class="nav nav-tabs mb-4" id="oilTabs">

    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#stock">
            مخزون الزيت
        </button>
    </li>

    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#consumption">
            استهلاك الزيت
        </button>
    </li>

    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#cost">
            تكاليف الزيت
        </button>
    </li>

</ul>

<div class="tab-content">

    <div class="tab-pane fade show active" id="stock">
        @include('reports.oil.stock')
    </div>

    <div class="tab-pane fade" id="consumption">
        @include('reports.oil.consumption')
    </div>

    <div class="tab-pane fade" id="cost">
        @include('reports.oil.cost')
    </div>

</div>

<style>
    #oilTabs .nav-link {
        font-size: 1.2rem !important;
        font-weight: 800 !important;
        padding: 14px 30px !important;
        border-radius: 10px 10px 0 0 !important;
        background: #f8f9fa !important;
        color: #444 !important;
        border: 1px solid #dee2e6 !important;
        transition: all 0.25s ease-in-out !important;
    }

    #oilTabs .nav-link:hover {
        background: #e9ecef !important;
        color: #000 !important;
    }

    #oilTabs .nav-link.active {
        background: var(--bs-primary) !important;
        color: #fff !important;
        border-color: var(--bs-primary) !important;
        box-shadow: 0 -3px 12px rgba(0,0,0,0.12) !important;
    }
</style>

@endsection
