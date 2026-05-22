<?php

namespace App\Services\Reports;

use App\Models\Vehicle;

class VehicleReportService
{
    public function getReport($filters = [])
    {
        $query = Vehicle::query();

        if (!empty($filters['operational_number'])) {
            $query->where('operational_number', $filters['operational_number']);
        }

        if (!empty($filters['branch'])) {
            $query->where('branch', $filters['branch']);
        }

        if (!empty($filters['route_line'])) {
            $query->where('route_line', $filters['route_line']);
        }

        if (!empty($filters['driver_id'])) {
            $query->where('driver_id', $filters['driver_id']);
        }

        if (!empty($filters['document_status'])) {

            if ($filters['document_status'] === 'valid') {
                $query->whereDate('license_expiry_date', '>=', now())
                      ->whereDate('insurance_expiry', '>=', now())
                      ->whereDate('operation_card_expiry', '>=', now());
            }

            if ($filters['document_status'] === 'expired') {
                $query->where(function ($q) {
                    $q->whereDate('license_expiry_date', '<', now())
                      ->orWhereDate('insurance_expiry', '<', now())
                      ->orWhereDate('operation_card_expiry', '<', now());
                });
            }
        }

        $query->orderBy('operational_number', 'asc');

        return $query->get()->map(function ($v) {
            return [
                'id'                    => $v->id,
                'plate_number'          => $v->plate_number,
                'model'                 => $v->model,
                'year'                  => $v->year,
                'chassis_number'        => $v->chassis_number,
                'license_number'        => $v->license_number,
                'license_expiry_date'   => $v->license_expiry_date,
                'current_mileage'       => $v->current_mileage,
                'purchase_date'         => $v->purchase_date,
                'status'                => $v->status,
                'driver_id'             => $v->driver_id,
                'cost_center_id'        => $v->cost_center_id,
                'created_at'            => $v->created_at,
                'operational_number'    => $v->operational_number,
                'updated_at'            => $v->updated_at,
                'periodic_inspection'   => $v->periodic_inspection,
                'insurance_expiry'      => $v->insurance_expiry,
                'operation_card_expiry' => $v->operation_card_expiry,
                'branch'                => $v->branch,
                'route_line'            => $v->route_line,
            ];
        });
    }
}
