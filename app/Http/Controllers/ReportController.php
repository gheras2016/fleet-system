<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// Oil Reports Services
use App\Services\Reports\OilStockReportService;
use App\Services\Reports\OilConsumptionReportService;
use App\Services\Reports\OilCostReportService;
use App\Services\Reports\OilAverageCostService;
use App\Services\Reports\OilReportAggregatorService;

// Oil Export Sheets
use App\Exports\OilStockSheet;
use App\Exports\OilConsumptionSheet;
use App\Exports\OilCostSheet;

// Vehicle Reports
use App\Services\Reports\VehicleReportService;
use App\Exports\VehiclesSheet;

use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    /*--------------------------------------------------------------------------
    | صفحات التقارير العامة
    --------------------------------------------------------------------------*/
    public function vehicles()
    {
        return view('reports.vehicles.index');
    }

    public function drivers()
    {
        return view('reports.drivers');
    }

    public function spareParts()
    {
        return view('reports.spare_parts');
    }

    public function carWashes()
    {
        return view('reports.car_washes');
    }

    public function users()
    {
        return view('reports.users');
    }



    /*--------------------------------------------------------------------------
    | Oil Reports (Main – Print – Export)
    --------------------------------------------------------------------------*/
    public function oilChanges(
        OilStockReportService $stockService,
        OilConsumptionReportService $consumptionService,
        OilCostReportService $costService,
        OilAverageCostService $avgService
    ) {
        $filters = [
            'oil_type'           => request('oil_type'),
            'operational_number' => request('operational_number'),
            'from'               => request('from'),
            'to'                 => request('to'),
        ];

        return view('reports.oil.index', [
            'stockData'        => $stockService->getStockSummary($filters),
            'consumptionData'  => $consumptionService->getConsumptionReport($filters),
            'costData'         => $costService->getCostReport($filters),
            'averageCosts'     => $avgService->getAverageCostPerLiter($filters),
            'cards'            => $stockService->getDashboardCards($filters),
        ]);
    }

    public function printOilReport(OilReportAggregatorService $service)
    {
        $filters = [
            'oil_type'           => request('oil_type'),
            'operational_number' => request('operational_number'),
            'from'               => request('from'),
            'to'                 => request('to'),
        ];

        $data = $service->getFullPrintableReport($filters);
        $data['tab'] = request('tab');

        return view('reports.oil.print', $data);
    }

    public function exportOilReport(
        OilStockReportService $stockService,
        OilConsumptionReportService $consumptionService,
        OilCostReportService $costService
    ) {
        $filters = [
            'oil_type'           => request('oil_type'),
            'operational_number' => request('operational_number'),
            'from'               => request('from'),
            'to'                 => request('to'),
        ];

        $tab = request('tab', 'stock');

        if ($tab === 'stock') {
            return Excel::download(
                new OilStockSheet($stockService->getStockSummary($filters)),
                'stock_report.xlsx'
            );
        }

        if ($tab === 'consumption') {
            return Excel::download(
                new OilConsumptionSheet($consumptionService->getConsumptionReport($filters)),
                'consumption_report.xlsx'
            );
        }

        if ($tab === 'cost') {
            return Excel::download(
                new OilCostSheet($costService->getCostReport($filters)),
                'cost_report.xlsx'
            );
        }

        return back()->with('error', 'نوع التقرير غير معروف');
    }



    /*--------------------------------------------------------------------------
    | Vehicle Reports (Main – Print – Export)
    --------------------------------------------------------------------------*/
    public function vehiclesReport(VehicleReportService $service)
    {
        $filters = request()->only([
            'operational_number',
            'branch',
            'route_line',
            'driver_id',
            'document_status'
        ]);

        return view('reports.vehicles.index', [
            'rows' => $service->getReport($filters)
        ]);
    }

    public function printVehiclesReport(VehicleReportService $service)
    {
        $filters = request()->only([
            'operational_number',
            'branch',
            'route_line',
            'driver_id',
            'document_status'
        ]);

        return view('reports.vehicles.print', [
            'rows' => $service->getReport($filters)
        ]);
    }

    public function exportVehiclesReport(VehicleReportService $service)
    {
        $filters = request()->only([
            'operational_number',
            'branch',
            'route_line',
            'driver_id',
            'document_status'
        ]);

        $rows = $service->getReport($filters);

        return Excel::download(new VehiclesSheet($rows), 'vehicles_report.xlsx');
    }
}
