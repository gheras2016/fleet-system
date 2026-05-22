<?php

namespace App\Services\Reports;

use App\Models\Vehicle;

class OilConsumptionReportService
{
    public function getConsumptionReport($filters = [])
    {
        // بناء الاستعلام مع الفلاتر
        $query = Vehicle::with(['oilChanges' => function ($q) use ($filters) {

            // فلتر نوع الزيت
            if (!empty($filters['oil_type'])) {
                $q->where('oil_type_id', $filters['oil_type']);
            }

            // فلتر التاريخ الصحيح
            if (!empty($filters['from'])) {
                $q->whereDate('date', '>=', $filters['from']);
            }

            if (!empty($filters['to'])) {
                $q->whereDate('date', '<=', $filters['to']);
            }

        }]);

        // فلتر الرقم التشغيلي
        if (!empty($filters['operational_number'])) {
            $query->where('operational_number', $filters['operational_number']);
        }

        // جلب المركبات بعد الفلترة
        $vehicles = $query->get();

        $data = [];

        foreach ($vehicles as $v) {

            $records = $v->oilChanges;

            // إذا لا توجد بيانات كافية
            if ($records->count() < 2) {
                $data[] = $this->emptyRow($v);
                continue;
            }

            // إجمالي الزيت المستخدم
            $totalOil = $records->sum('oil_quantity_liters');

            // المسافة بين أول وآخر تغيير
            $distance = $records->last()->mileage_at_change - $records->first()->mileage_at_change;

            if ($distance <= 0) {
                $data[] = $this->emptyRow($v);
                continue;
            }

            // الاستهلاك لكل 1000 كم
            $consumption = round(($totalOil / $distance) * 1000, 2);

            $data[] = [
                'operational_number' => $v->operational_number,
                'vehicle'            => $v->operational_number ?? $v->plate_number,
                'changes'            => $records->count(),
                'total_oil'          => $totalOil,
                'distance'           => $distance,
                'consumption'        => $consumption,
                'status'             => $this->getStatus($consumption),
            ];
        }

        return $data;
    }

    private function emptyRow($v)
    {
        return [
            'operational_number' => $v->operational_number,
            'vehicle'            => $v->operational_number ?? $v->plate_number,
            'changes'            => 0,
            'total_oil'          => 0,
            'distance'           => '—',
            'consumption'        => '—',
            'status'             => ['label' => 'غير كافٍ', 'color' => 'secondary'],
        ];
    }

    private function getStatus($cons)
    {
        if ($cons === '—') {
            return ['label' => 'غير كافٍ', 'color' => 'secondary'];
        }

        if ($cons > 1) {
            return ['label' => 'استهلاك عالي', 'color' => 'danger'];
        }

        return ['label' => 'طبيعي', 'color' => 'success'];
    }
}
