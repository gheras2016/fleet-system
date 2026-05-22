<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceSparePart;
use App\Models\Maintenance;
use App\Models\SparePart;
use Illuminate\Http\Request;

class MaintenanceSparePartController extends Controller
{
    public function store(Request $request)
    {
        MaintenanceSparePart::create($request->all());
        return back();
    }

    public function destroy(MaintenanceSparePart $maintenanceSparePart)
    {
        $maintenanceSparePart->delete();
        return back();
    }
}
