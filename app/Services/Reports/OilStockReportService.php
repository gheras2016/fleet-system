<?php

namespace App\Services\Reports;

use App\Models\OilStock;
use App\Models\OilChange;
use App\Models\OilType;

class OilStockReportService
{
    /**
     * ملخص المخزون لكل نوع زيت (يدعم الفلاتر)
     */
    public function getStockSummary($filters = [])
    {
        $types = OilType::all();
        $data = [];

        foreach ($types as $type) {

            // فلتر نوع الزيت
            if (!empty($filters['oil_type']) && $filters['oil_type'] != $type->id) {
                continue;
            }

            $addedQuery = OilStock::where('oil_type_id', $type->id);
            $usedQuery  = OilChange::where('oil_type_id', $type->id);

            // فلتر الرقم التشغيلي
            if (!empty($filters['operational_number'])) {
                $usedQuery->whereHas('vehicle', function ($q) use ($filters) {
                    $q->where('operational_number', $filters['operational_number']);
                });
            }

            // فلتر التاريخ (استخدام date بدل change_date)
            if (!empty($filters['from'])) {
                $addedQuery->whereDate('created_at', '>=', $filters['from']);
                $usedQuery->whereDate('date', '>=', $filters['from']);
            }

            if (!empty($filters['to'])) {
                $addedQuery->whereDate('created_at', '<=', $filters['to']);
                $usedQuery->whereDate('date', '<=', $filters['to']);
            }

            $added = $addedQuery->sum('quantity_liters');
            $used  = $usedQuery->sum('oil_quantity_liters');

            $available = $added - $used;
            $percent = $added > 0 ? round(($available / $added) * 100, 1) : 0;

            $last = OilStock::where('oil_type_id', $type->id)->latest()->first();

            $data[] = [
                'type'       => $type->name,
                'added'      => $added,
                'used'       => $used,
                'available'  => $available,
                'percent'    => $percent,
                'last_date'  => $last?->created_at?->format('Y-m-d') ?? '—',
                'status'     => $this->getStatus($available, $percent),
            ];
        }

        return $data;
    }

    /**
     * كروت الداشبورد (يدعم الفلاتر)
     */
    public function getDashboardCards($filters = [])
    {
        $stockQuery = OilStock::query();
        $usedQuery  = OilChange::query();

        // فلتر الرقم التشغيلي
        if (!empty($filters['operational_number'])) {
            $usedQuery->whereHas('vehicle', function ($q) use ($filters) {
                $q->where('operational_number', $filters['operational_number']);
            });
        }

        // فلتر التاريخ
        if (!empty($filters['from'])) {
            $stockQuery->whereDate('created_at', '>=', $filters['from']);
            $usedQuery->whereDate('date', '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $stockQuery->whereDate('created_at', '<=', $filters['to']);
            $usedQuery->whereDate('date', '<=', $filters['to']);
        }

        $totalStock = $stockQuery->sum('quantity_liters');
        $totalUsed  = $usedQuery->sum('oil_quantity_liters');

        return [
            'total_stock' => $totalStock,
            'total_used'  => $totalUsed,
            'available'   => $totalStock - $totalUsed,
            'top_oil'     => OilChange::selectRaw('oil_type_id, SUM(oil_quantity_liters) as total')
                                ->groupBy('oil_type_id')
                                ->orderByDesc('total')
                                ->first(),
        ];
    }

    public function getPrintableReport($filters = [])
    {
        return [
            'stock' => $this->getStockSummary($filters),
            'cards' => $this->getDashboardCards($filters),
        ];
    }

    public function getExportableReport($filters = [])
    {
        return $this->getPrintableReport($filters);
    }

    private function getStatus($available, $percent)
    {
        if ($available <= 0) {
            return ['label' => 'نفد المخزون', 'color' => 'danger'];
        }

        if ($percent < 30) {
            return ['label' => 'قارب على النفاد', 'color' => 'warning'];
        }

        return ['label' => 'متوفر', 'color' => 'success'];
    }
}
