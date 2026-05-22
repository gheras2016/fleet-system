<?php

namespace App\Http\Controllers;

use App\Services\Reports\OilStockReportService;
use App\Services\Reports\OilConsumptionReportService;
use App\Models\OilStock;
use App\Models\OilChange;

class OilReportController extends Controller
{
    public function index(
        OilStockReportService $stockService,
        OilConsumptionReportService $consumptionService
    ) {
        // تقرير المخزون
        $stockData = $stockService->getStockSummary();

        // تقرير الاستهلاك
        $consumptionData = $consumptionService->getConsumptionReport();

        // كروت الداشبورد
        $cards = [
            'total_stock' => OilStock::sum('quantity_liters'),
            'total_used'  => OilChange::sum('oil_quantity_liters'),
            'available'   => OilStock::sum('quantity_liters') - OilChange::sum('oil_quantity_liters'),
            'top_oil'     => OilChange::selectRaw('oil_type_id, SUM(oil_quantity_liters) as total')
                                ->groupBy('oil_type_id')
                                ->orderByDesc('total')
                                ->first(),
        ];

        return view('reports.oil_changes', compact(
            'stockData',
            'consumptionData',
            'cards'
        ));
    }
}
