<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Services\Reports\MaintenanceReportService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MaintenanceReportExport;

class MaintenanceReportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | تقرير الصيانة (عرض)
    |--------------------------------------------------------------------------
    */
    public function index(Request $request, MaintenanceReportService $service)
    {
        $vehicles = Vehicle::orderBy('plate_number')->get();
        $mode = $request->mode ?? 'status';

        $filtered = $service->filter($request);

        if ($mode === 'status') {
            $stats = $service->getStatusStats($filtered);
            [$chartMonths, $chartValues] = $service->getMonthlyCounts($filtered);
            $monthlyCosts = [];
            $totalCost = 0;
        } else {
            $stats = $service->getCostStats($filtered);
            $monthlyCosts = $service->getMonthlyCosts($filtered);
            $totalCost = $stats['total'];
            $chartMonths = array_column($monthlyCosts, 'month');
            $chartValues = array_column($monthlyCosts, 'total');
        }

        return view('reports.maintenance', compact(
            'vehicles',
            'filtered',
            'stats',
            'chartMonths',
            'chartValues',
            'monthlyCosts',
            'totalCost',
            'mode'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | تقرير الصيانة (طباعة)
    |--------------------------------------------------------------------------
    */
    public function print(Request $request, MaintenanceReportService $service)
    {
        $mode = $request->mode ?? 'status';

        $filtered = $service->filter($request);

        if ($mode === 'status') {
            $stats = $service->getStatusStats($filtered);
            [$chartMonths, $chartValues] = $service->getMonthlyCounts($filtered);
            $monthlyCosts = [];
            $totalCost = 0;
        } else {
            $stats = $service->getCostStats($filtered);
            $monthlyCosts = $service->getMonthlyCosts($filtered);
            $totalCost = $stats['total'];
            $chartMonths = array_column($monthlyCosts, 'month');
            $chartValues = array_column($monthlyCosts, 'total');
        }

        return view('reports.maintenance_print', compact(
            'filtered',
            'stats',
            'chartMonths',
            'chartValues',
            'monthlyCosts',
            'totalCost',
            'mode'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | تقرير الصيانة (تصدير Excel)
    |--------------------------------------------------------------------------
    */
    public function exportExcel(Request $request, MaintenanceReportService $service)
    {
        $mode = $request->mode ?? 'status';

        $filtered = $service->filter($request);

        if ($mode === 'status') {
            $stats = $service->getStatusStats($filtered);
            $monthlyCosts = [];
            $totalCost = 0;
        } else {
            $stats = $service->getCostStats($filtered);
            $monthlyCosts = $service->getMonthlyCosts($filtered);
            $totalCost = $stats['total'];
        }

        return Excel::download(
            new MaintenanceReportExport(
                $filtered,
                $stats,
                $monthlyCosts,
                $totalCost,
                $mode
            ),
            'maintenance_report.xlsx'
        );
    }
}
