<style>
    @page {
        size: A4 landscape;
        margin: 8mm;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
    }

    th, td {
        border: 1px solid #ccc;
        padding: 4px 6px;
        text-align: center;
        word-wrap: break-word;
        white-space: normal;
    }

    th {
        background: #e9f1ff;
        font-weight: bold;
    }

    .present  { color: #198754; font-weight: bold; }
    .absent   { color: #dc3545; font-weight: bold; }
    .excused  { color: #ffc107; font-weight: bold; }
</style>

<table class="table">
    <thead>
        <tr>
            <th>الطالب</th>
            <th>الفرع</th>
            <th>المرحلة</th>
            <th>الصف</th>
            <th>ولي الأمر</th>
            <th>أرقام التواصل</th>
            <th>الحي</th>
            <th>الباص</th>
            <th>الاشتراك</th>
            <th>الحالة</th>
        </tr>
    </thead>

    <tbody>
        @foreach($students as $s)
            <tr>
                <td>{{ $s->name }}</td>

                {{-- الفرع --}}
                <td>{{ $s->branch->name ?? '-' }}</td>

                {{-- المرحلة والصف --}}
                <td>{{ $s->stage }}</td>
                <td>{{ $s->grade }}</td>

                {{-- ولي الأمر --}}
                <td>{{ $s->guardian_name ?? '-' }}</td>

                {{-- دمج أرقام التواصل في عمود واحد --}}
                <td style="text-align:right">
                    أب: {{ $s->father_phone ?? '-' }}<br>
                    أم: {{ $s->mother_phone ?? '-' }}<br>
                    إضافي: {{ $s->extra_phone ?? '-' }}
                </td>

                {{-- الحي --}}
                <td>{{ $s->district ?? '-' }}</td>

                {{-- الباص --}}
                <td>{{ $s->vehicle->operational_number ?? '-' }}</td>

                {{-- الاشتراك --}}
                <td>
                    @if($s->subscription_type == 'go') ذهاب فقط
                    @elseif($s->subscription_type == 'return') عودة فقط
                    @else ذهاب وعودة @endif
                </td>

                {{-- الحالة --}}
                <td class="{{ $s->status_class }}">{{ $s->status_text }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
