<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\Branch;
use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class TripReportController extends Controller
{
    private $shiftMinutes = 8 * 60; // 8 ساعات
    private $shiftEndHour = 14;     // 2 ظهرًا

    private function applyFilters($query, Request $request)
    {
        if ($request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->driver_id) {
            $query->whereHas('vehicles', function($q) use ($request) {
                $q->where('driver_id', $request->driver_id);
            });
        }

        if ($request->vehicle_id) {
            $query->whereHas('vehicles', function($q) use ($request) {
                $q->where('vehicle_id', $request->vehicle_id);
            });
        }

        if ($request->from_date) {
            $query->whereDate('start_time', '>=', $request->from_date);
        }

        if ($request->to_date) {
            $query->whereDate('end_time', '<=', $request->to_date);
        }

        return $query;
    }

    private function overtimeFilter($trips)
    {
        return $trips->filter(function($trip) {

            $start = $trip->start_time;
            $end   = $trip->end_time;

            if (!$start || !$end) return false;

            $duration = $start->diffInMinutes($end);
            $shiftEnd = $start->copy()->setTime($this->shiftEndHour, 0);

            $afterShift = $end->greaterThan($shiftEnd);
            $longerThanShift = $duration > $this->shiftMinutes;

            return $afterShift || $longerThanShift;
        });
    }

    /*
    |--------------------------------------------------------------------------
    | تقارير العرض (بدون طباعة)
    |--------------------------------------------------------------------------
    */

    public function overtime(Request $request)
    {
        $query = Trip::with(['vehicles.driver', 'vehicles.vehicle']);
        $query = $this->applyFilters($query, $request);

        $trips = $this->overtimeFilter($query->get());

        return view('trips.reports.overtime', [
            'trips' => $trips,
            'shiftMinutes' => $this->shiftMinutes,
            'branches' => Branch::all(),
            'drivers' => Driver::all(),
            'vehicles' => Vehicle::all(),
        ]);
    }

    public function daily(Request $request)
    {
        $query = Trip::with(['vehicles.driver']);
        $query = $this->applyFilters($query, $request);

        $trips = $query->whereDate('start_time', now()->toDateString())->get();

        return view('trips.reports.daily', [
            'trips' => $trips,
            'branches' => Branch::all(),
            'drivers' => Driver::all(),
            'vehicles' => Vehicle::all(),
        ]);
    }

    public function weekly(Request $request)
    {
        $query = Trip::with(['vehicles.driver']);
        $query = $this->applyFilters($query, $request);

        $trips = $query->whereBetween('start_time', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ])->get();

        return view('trips.reports.weekly', [
            'trips' => $trips,
            'branches' => Branch::all(),
            'drivers' => Driver::all(),
            'vehicles' => Vehicle::all(),
        ]);
    }

    public function monthly(Request $request)
    {
        $query = Trip::with(['vehicles.driver']);
        $query = $this->applyFilters($query, $request);

        $trips = $query->whereBetween('start_time', [
            now()->startOfMonth(),
            now()->endOfMonth()
        ])->get();

        return view('trips.reports.monthly', [
            'trips' => $trips,
            'branches' => Branch::all(),
            'drivers' => Driver::all(),
            'vehicles' => Vehicle::all(),
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | دوال حساب الزمن الإضافي
    |--------------------------------------------------------------------------
    */

    private function calculateOvertime($trip)
    {
        $shiftEnd = $trip->start_time->copy()->setTime(14, 0);

        if ($trip->end_time->greaterThan($shiftEnd)) {
            return $shiftEnd->diffInMinutes($trip->end_time);
        }

        return 0;
    }

    private function calculateTotalOvertime($trips)
    {
        $total = 0;

        foreach ($trips as $trip) {
            $total += $this->calculateOvertime($trip);
        }

        return round($total / 60, 2);
    }


    /*
    |--------------------------------------------------------------------------
    | تقرير الزمن الإضافي الشهري للسائق (عرض)
    |--------------------------------------------------------------------------
    */

    public function driverMonthlyOvertime(Request $request)
    {
        $driverId = $request->driver_id;
        $month = $request->month ?? now()->format('Y-m');

        $start = \Carbon\Carbon::parse($month)->startOfMonth();
        $end   = now()->format('Y-m') === $month
                    ? now()
                    : \Carbon\Carbon::parse($month)->endOfMonth();

        $trips = Trip::whereHas('vehicles', function($q) use ($driverId) {
                if ($driverId) {
                    $q->where('driver_id', $driverId);
                }
            })
            ->whereBetween('start_time', [$start, $end])
            ->with(['vehicles.driver', 'vehicles.vehicle'])
            ->orderBy('start_time', 'asc')
            ->get();

        foreach ($trips as $trip) {
            $trip->overtime_minutes = $this->calculateOvertime($trip);
            $trip->overtime_hours = round($trip->overtime_minutes / 60, 2);
        }

        $totalOvertimeHours = $this->calculateTotalOvertime($trips);

        return view('trips.reports.driver_overtime', [
            'trips' => $trips,
            'drivers' => Driver::all(),
            'selectedDriver' => $driverId,
            'selectedMonth' => $month,
            'totalOvertimeHours' => $totalOvertimeHours,
            'totalTrips' => $trips->count(),
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | دوال الطباعة لكل التقارير
    |--------------------------------------------------------------------------
    */

    // طباعة تقرير الرحلات المتجاوزة
    public function printOvertime(Request $request)
    {
        $query = Trip::with(['vehicles.driver', 'vehicles.vehicle']);
        $query = $this->applyFilters($query, $request);

        $trips = $this->overtimeFilter($query->get());

        return view('trips.print-overtime', [
            'trips' => $trips,
            'shiftMinutes' => $this->shiftMinutes,
        ]);
    }

    // طباعة التقرير اليومي
    public function printDaily(Request $request)
    {
        $query = Trip::with(['vehicles.driver', 'vehicles.vehicle']);
        $query = $this->applyFilters($query, $request);

        $trips = $query->whereDate('start_time', now()->toDateString())->get();

        return view('trips.print-daily', [
            'trips' => $trips,
        ]);
    }

    // طباعة التقرير الأسبوعي
    public function printWeekly(Request $request)
    {
        $query = Trip::with(['vehicles.driver', 'vehicles.vehicle']);
        $query = $this->applyFilters($query, $request);

        $trips = $query->whereBetween('start_time', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ])->get();

        return view('trips.print-weekly', [
            'trips' => $trips,
        ]);
    }

    // طباعة التقرير الشهري
    public function printMonthly(Request $request)
    {
        $query = Trip::with(['vehicles.driver', 'vehicles.vehicle']);
        $query = $this->applyFilters($query, $request);

        $trips = $query->whereBetween('start_time', [
            now()->startOfMonth(),
            now()->endOfMonth()
        ])->get();

        return view('trips.print-monthly', [
            'trips' => $trips,
        ]);
    }

    // طباعة تقرير الزمن الإضافي الشهري للسائق
    public function printDriverMonthlyOvertime(Request $request)
    {
        $driverId = $request->driver_id;
        $month = $request->month ?? now()->format('Y-m');

        $start = \Carbon\Carbon::parse($month)->startOfMonth();
        $end   = now()->format('Y-m') === $month
                    ? now()
                    : \Carbon\Carbon::parse($month)->endOfMonth();

        $trips = Trip::whereHas('vehicles', function($q) use ($driverId) {
                if ($driverId) {
                    $q->where('driver_id', $driverId);
                }
            })
            ->whereBetween('start_time', [$start, $end])
            ->with(['vehicles.driver', 'vehicles.vehicle'])
            ->orderBy('start_time', 'asc')
            ->get();

        foreach ($trips as $trip) {
            $trip->overtime_minutes = $this->calculateOvertime($trip);
            $trip->overtime_hours = round($trip->overtime_minutes / 60, 2);
        }

        $totalOvertimeHours = $this->calculateTotalOvertime($trips);

        return view('trips.print-driver-overtime', [
            'trips' => $trips,
            'totalOvertimeHours' => $totalOvertimeHours,
            'selectedDriver' => $driverId,
            'selectedMonth' => $month,
        ]);
    }
}
