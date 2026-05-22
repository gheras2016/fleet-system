@extends('layout.layout')

@section('content')

<div class="page-title mb-4">
    <i class="bi bi-droplet-half" style="font-size: 1.8rem; margin-left: 6px;"></i>
    <span style="font-size: 2rem; font-weight: 700;">تقرير تغيير الزيت</span>
</div>

{{-- Tabs --}}
<ul class="nav nav-tabs mb-4">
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

    {{-- تقرير المخزون --}}
    <div class="tab-pane fade show active" id="stock">
        @include('reports.oil.stock', [
            'stockData' => $stockData,
            'cards'     => $cards
        ])
    </div>

    {{-- تقرير الاستهلاك --}}
    <div class="tab-pane fade" id="consumption">
        @include('reports.oil.consumption', [
            'consumptionData' => $consumptionData
        ])
    </div>

    {{-- تقرير التكاليف --}}
    <div class="tab-pane fade" id="cost">
        @include('reports.oil.cost', [
            'costData' => $costData
        ])
    </div>

</div>

@endsection
