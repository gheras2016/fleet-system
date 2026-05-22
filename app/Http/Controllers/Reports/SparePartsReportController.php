<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\SparePart;
use App\Models\SparePartCategory;
use App\Services\Reports\SparePartsReportService;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SparePartsReportExport;

class SparePartsReportController extends Controller
{
    public function index(Request $request, SparePartsReportService $service)
    {
        $view = $request->get('view', 'consumption');

        $filters = [
            'part_id'     => $request->part_id,
            'category_id' => $request->category_id,
            'source_type' => $request->source_type,
            'vehicle_id'  => $request->vehicle_id,
            'from'        => $request->from,
            'to'          => $request->to,
        ];

        $parts        = $service->filterInventory($filters);
        $consumption  = $service->getConsumption($filters);

        $total_inventory_value = $parts->sum('total_value');

        $partsList      = SparePart::select('id', 'name')->orderBy('name')->get();
        $categoriesList = SparePartCategory::select('id', 'name')->orderBy('name')->get();
        $vehicles       = Vehicle::select('id', 'plate_number')->orderBy('plate_number')->get();

        return view('reports.spare_parts.index', compact(
            'parts',
            'consumption',
            'filters',
            'partsList',
            'categoriesList',
            'vehicles',
            'view',
            'total_inventory_value'
        ));
    }

    public function print(Request $request, SparePartsReportService $service)
    {
        $filters = $request->all();
        $view = $request->get('view', 'consumption');

        $parts        = $service->filterInventory($filters);
        $consumption  = $service->getConsumption($filters);
        $total_inventory_value = $parts->sum('total_value');

        return view('reports.spare_parts.print', compact(
            'parts',
            'consumption',
            'filters',
            'view',
            'total_inventory_value'
        ));
    }

    public function excel(Request $request, SparePartsReportService $service)
    {
        $filters = $request->all();
        $view = $request->get('view', 'consumption');

        $parts        = $service->filterInventory($filters);
        $consumption  = $service->getConsumption($filters);
        $total_inventory_value = $parts->sum('total_value');

        return Excel::download(
            new SparePartsReportExport($view, $parts, $consumption, $total_inventory_value),
            'spare_parts_report.xlsx'
        );
    }
}
