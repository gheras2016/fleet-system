<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Reports\DriverReportService;
use App\Exports\DriversReportExport;
use Maatwebsite\Excel\Facades\Excel;

class DriverReportController extends Controller
{
    public function index(Request $request, DriverReportService $service)
    {
        $filters = $request->only(['name', 'doc_status', 'from', 'to']);

        $drivers = $service->getFilteredDrivers($filters);

        return view('reports.drivers.index', [
            'drivers' => $drivers,
            'allNames' => $service->allNames(),
            'expired_count' => $service->expiredLicensesCount(),
            'soon_count' => $service->soonLicensesCount(),
            'valid_count' => $service->validLicensesCount(),
            'expired_id' => $service->expiredIdCount(),
            'soon_id' => $service->soonIdCount(),
        ]);
    }

    public function print(Request $request, DriverReportService $service)
    {
        $filters = $request->only(['name', 'doc_status', 'from', 'to']);
        $drivers = $service->getFilteredDrivers($filters);

        return view('reports.drivers.print', compact('drivers'));
    }

    public function export(Request $request)
    {
        $filters = $request->only(['name', 'doc_status', 'from', 'to']);
        return Excel::download(new DriversReportExport($filters), 'drivers_report.xlsx');
    }
}
