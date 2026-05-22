<?php

namespace App\Services\Reports;

use App\Models\OilStock;
use App\Models\OilChange;
use App\Models\OilType;

class OilCostReportService
{
    public function getCostReport($filters = [])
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

            // فلتر التاريخ
            if (!empty($filters['from'])) {
                $addedQuery->whereDate('created_at', '>=', $filters['from']);
                $usedQuery->whereDate('created_at', '>=', $filters['from']);
            }

            if (!empty($filters['to'])) {
                $addedQuery->whereDate('created_at', '<=', $filters['to']);
                $usedQuery->whereDate('created_at', '<=', $filters['to']);
            }

            $addedQty = $addedQuery->sum('quantity_liters');
            $addedCost = $addedQuery->sum('total_cost');

            $avgPrice = ($addedQty > 0)
                        ? round($addedCost / $addedQty, 3)
                        : 0;

            $usedQty = $usedQuery->sum('oil_quantity_liters');
            $usedCost = $usedQty * $avgPrice;

            $remainingQty = $addedQty - $usedQty;
            $remainingCost = $remainingQty * $avgPrice;

            $data[] = [
                'type'           => $type->name,
                'avg_price'      => $avgPrice,
                'added_qty'      => $addedQty,
                'added_cost'     => $addedCost,
                'used_qty'       => $usedQty,
                'used_cost'      => $usedCost,
                'remaining_qty'  => $remainingQty,
                'remaining_cost' => $remainingCost,
            ];
        }

        return $data;
    }

    public function getPrintableReport($filters = [])
    {
        return [
            'cost' => $this->getCostReport($filters),
        ];
    }

    public function getExportableReport($filters = [])
    {
        return $this->getPrintableReport($filters);
    }
}
