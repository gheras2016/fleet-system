<?php

namespace App\Services\Reports;

use Illuminate\Support\Facades\DB;
use App\Models\SparePart;

class SparePartsReportService
{
    /**
     * حساب قيم المخزون العامة
     */
    public function getInventoryValue()
    {
        $parts = SparePart::all();

        return [
            'total_value'      => $parts->sum('total_value'),
            'low_stock_value'  => $parts->where('quantity', '<=', 'min_quantity')->sum('total_value'),
            'zero_stock_value' => $parts->where('quantity', 0)->sum('total_value'),
        ];
    }

    /**
     * فلترة المخزون حسب الفلاتر
     */
    public function filterInventory($filters)
    {
        $query = SparePart::with('category');

        if (!empty($filters['part_id'])) {
            $query->where('id', $filters['part_id']);
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        return $query->orderBy('name')->get();
    }

    /**
     * جلب بيانات الاستهلاك مع اسم القطعة + اسم التصنيف
     */
    public function getConsumption($filters)
    {
        $query = DB::table('maintenance_spare_parts')
            ->leftJoin('spare_parts', 'spare_parts.id', '=', 'maintenance_spare_parts.spare_part_id')
            ->leftJoin('spare_part_categories', 'spare_part_categories.id', '=', 'spare_parts.category_id')
            ->leftJoin('maintenances', 'maintenances.id', '=', 'maintenance_spare_parts.maintenance_id')
            ->leftJoin('vehicles', 'vehicles.id', '=', 'maintenances.vehicle_id')
            ->select(
                'spare_parts.*',   // ← يجلب اسم القطعة الصحيح مهما كان اسم العمود
                'spare_part_categories.name as category_name',
                'maintenance_spare_parts.quantity_used',
                'maintenance_spare_parts.unit_price',
                'maintenance_spare_parts.total_price',
                'maintenance_spare_parts.source_type',
                'vehicles.plate_number',
                DB::raw("DATE(maintenances.created_at) as maintenance_date")
            );

        // فلترة حسب القطعة
        if (!empty($filters['part_id'])) {
            $query->where('maintenance_spare_parts.spare_part_id', $filters['part_id']);
        }

        // فلترة حسب التصنيف
        if (!empty($filters['category_id'])) {
            $query->where('spare_parts.category_id', $filters['category_id']);
        }

        // فلترة حسب المصدر
        if (!empty($filters['source_type'])) {
            $query->where('maintenance_spare_parts.source_type', $filters['source_type']);
        }

        // فلترة حسب المركبة
        if (!empty($filters['vehicle_id'])) {
            $query->where('maintenances.vehicle_id', $filters['vehicle_id']);
        }

        // فلترة حسب التاريخ
        if (!empty($filters['from'])) {
            $query->whereDate('maintenances.created_at', '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->whereDate('maintenances.created_at', '<=', $filters['to']);
        }

        $rows = $query->get();

        return [
            'total_consumption' => $rows->sum('total_price'),
            'items'             => $rows
        ];
    }
}
