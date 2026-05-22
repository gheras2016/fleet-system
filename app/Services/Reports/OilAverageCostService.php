<?php

namespace App\Services\Reports;

use App\Models\OilStock;
use App\Models\OilType;

class OilAverageCostService
{
    /**
     * حساب متوسط سعر اللتر لكل نوع زيت (يدعم الفلاتر)
     */
    public function getAverageCostPerLiter($filters = [])
    {
        $types = OilType::all();
        $data = [];

        foreach ($types as $type) {

            $stockQuery = OilStock::where('oil_type_id', $type->id);

            // فلتر التاريخ
            if (!empty($filters['from'])) {
                $stockQuery->whereDate('created_at', '>=', $filters['from']);
            }

            if (!empty($filters['to'])) {
                $stockQuery->whereDate('created_at', '<=', $filters['to']);
            }

            // إجمالي الكمية
            $totalQty = $stockQuery->sum('quantity_liters');

            // إجمالي التكلفة
            $totalCost = $stockQuery->sum('total_cost');

            // متوسط سعر اللتر
            $avg = ($totalQty > 0) ? round($totalCost / $totalQty, 3) : 0;

            $data[$type->id] = [
                'type'        => $type->name,
                'total_qty'   => $totalQty,
                'total_cost'  => $totalCost,
                'avg_price'   => $avg,
            ];
        }

        return $data;
    }

    /**
     * تقرير جاهز للطباعة
     */
    public function getPrintableReport($filters = [])
    {
        return [
            'average_costs' => $this->getAverageCostPerLiter($filters),
        ];
    }

    /**
     * تقرير جاهز للتصدير (Excel)
     */
    public function getExportableReport($filters = [])
    {
        return $this->getPrintableReport($filters);
    }
}
