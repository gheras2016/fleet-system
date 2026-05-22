<?php

namespace App\Services\Reports;

use App\Models\Maintenance;
use Carbon\Carbon;

class MaintenanceReportService
{
    public function filter($request)
    {
        $query = Maintenance::query();

        if ($request->status) $query->where('status', $request->status);
        if ($request->type) $query->where('type', $request->type);
        if ($request->vehicle_id) $query->where('vehicle_id', $request->vehicle_id);
        if ($request->from) $query->whereDate('requested_at', '>=', $request->from);
        if ($request->to) $query->whereDate('requested_at', '<=', $request->to);

        return $query->with('vehicle')->get();
    }

    public function getStatusStats($filtered)
    {
        return [
            'total'       => $filtered->count(),
            'open'        => $filtered->where('status', 'open')->count(),
            'in_progress' => $filtered->where('status', 'in_progress')->count(),
            'closed'      => $filtered->where('status', 'closed')->count(),
        ];
    }

    public function getCostStats($filtered)
    {
        return [
            'total'       => $filtered->sum('total_cost'),
            'open'        => $filtered->where('status', 'open')->sum('total_cost'),
            'in_progress' => $filtered->where('status', 'in_progress')->sum('total_cost'),
            'closed'      => $filtered->where('status', 'closed')->sum('total_cost'),
        ];
    }

    public function getMonthlyCounts($filtered)
    {
        $months = [];
        $values = [];

        foreach ($filtered->groupBy(fn($i) => Carbon::parse($i->requested_at)->format('Y-m')) as $month => $items) {
            $months[] = $month;
            $values[] = $items->count();
        }

        return [$months, $values];
    }

    public function getMonthlyCosts($filtered)
    {
        $monthly = [];

        foreach ($filtered->groupBy(fn($i) => Carbon::parse($i->requested_at)->format('Y-m')) as $month => $items) {
            $monthly[] = [
                'month' => $month,
                'total' => $items->sum('total_cost')
            ];
        }

        return $monthly;
    }
}
