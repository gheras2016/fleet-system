{{-- Dashboard Cards --}}
<div class="row mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm p-3 text-center">
            <h6 class="fw-bold text-secondary">إجمالي المخزون</h6>
            <h3 class="fw-bold text-primary">{{ number_format($cards['total_stock'], 2) }} لتر</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3 text-center">
            <h6 class="fw-bold text-secondary">إجمالي الاستهلاك</h6>
            <h3 class="fw-bold text-danger">{{ number_format($cards['total_used'], 2) }} لتر</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3 text-center">
            <h6 class="fw-bold text-secondary">المتبقي</h6>
            <h3 class="fw-bold text-success">{{ number_format($cards['available'], 2) }} لتر</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3 text-center">
            <h6 class="fw-bold text-secondary">أكثر نوع مستخدم</h6>
            <h5 class="fw-bold">
                {{ $cards['top_oil']?->oilType->name ?? '—' }}
            </h5>
        </div>
    </div>

</div>

{{-- Stock Table --}}
<div class="card shadow-sm p-4">

    <table class="table table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>نوع الزيت</th>
                <th>إجمالي المضاف</th>
                <th>إجمالي المستخدم</th>
                <th>المتبقي</th>
                <th>النسبة</th>
                <th>آخر عملية</th>
                <th>الحالة</th>
            </tr>
        </thead>

        <tbody>
            @foreach($stockData as $row)
            <tr>
                <td>{{ $row['type'] }}</td>
                <td>{{ $row['added'] }} لتر</td>
                <td>{{ $row['used'] }} لتر</td>
                <td>{{ $row['available'] }} لتر</td>

                <td style="width: 200px;">
                    <div class="progress" style="height: 18px;">
                        <div class="progress-bar bg-{{ $row['status']['color'] }}"
                            role="progressbar"
                            style="width: {{ $row['percent'] }}%;">
                            {{ $row['percent'] }}%
                        </div>
                    </div>
                </td>

                <td>{{ $row['last_date'] }}</td>

                <td>
                    <span class="badge bg-{{ $row['status']['color'] }}">
                        {{ $row['status']['label'] }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
