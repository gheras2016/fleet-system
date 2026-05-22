<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\OilChange;
use App\Models\Maintenance;
use App\Models\SparePart;
use App\Models\CarWash;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | إحصائيات عامة
        |--------------------------------------------------------------------------
        */

        $vehicles_count    = Vehicle::count();
        $drivers_count     = Driver::count();
        $maintenance_count = Maintenance::count();
        $spareparts_count  = SparePart::count();
        $carwash_count     = CarWash::count();

        /*
        |--------------------------------------------------------------------------
        | إحصائيات غيار الزيت (منطق الحالات الجديد)
        |--------------------------------------------------------------------------
        */

        $oilChanges = OilChange::all();

        $must_change  = 0; // وجب التغيير
        $soon_change  = 0; // قرب موعد التغيير
        $valid_change = 0; // ساري

        foreach ($oilChanges as $change) {

            if ($change->expected_change_date) {

                $days = now()->diffInDays(Carbon::parse($change->expected_change_date), false);

                if ($days <= 0) {
                    $must_change++;
                } elseif ($days <= 7) {
                    $soon_change++;
                } else {
                    $valid_change++;
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | إرسال البيانات للواجهة dashboard.blade.php
        |--------------------------------------------------------------------------
        */

        return view('dashboard', [
            'vehicles_count'    => $vehicles_count,
            'drivers_count'     => $drivers_count,
            'maintenance_count' => $maintenance_count,
            'spareparts_count'  => $spareparts_count,
            'carwash_count'     => $carwash_count,
            'must_change'       => $must_change,
            'soon_change'       => $soon_change,
            'valid_change'      => $valid_change,
        ]);
    }
}
