<?php

namespace App\Services\Reports;

use App\Models\Driver;
use Carbon\Carbon;

class DriverReportService
{
    /**
     * جلب السائقين حسب الفلاتر
     */
    public function getFilteredDrivers($filters)
    {
        $q = Driver::query();

        // فلتر الاسم
        if (!empty($filters['name'])) {
            $q->where('name', $filters['name']);
        }

        // فلتر حالة الوثائق (حسب تاريخ انتهاء الرخصة)
        if (!empty($filters['doc_status'])) {

            $today = Carbon::today();
            $soon = Carbon::today()->addDays(30);

            $q->where(function ($q2) use ($filters, $today, $soon) {

                if ($filters['doc_status'] === 'منتهية') {
                    $q2->whereDate('license_expiry_date', '<', $today);
                }

                if ($filters['doc_status'] === 'أوشكت') {
                    $q2->whereBetween('license_expiry_date', [$today, $soon]);
                }

                if ($filters['doc_status'] === 'سارية') {
                    $q2->whereDate('license_expiry_date', '>', $soon);
                }
            });
        }

        // من تاريخ
        if (!empty($filters['from'])) {
            $q->whereDate('license_expiry_date', '>=', $filters['from']);
        }

        // إلى تاريخ
        if (!empty($filters['to'])) {
            $q->whereDate('license_expiry_date', '<=', $filters['to']);
        }

        return $q->get();
    }

    /**
     * جميع الأسماء للفلاتر
     */
    public function allNames()
    {
        return Driver::pluck('name')->unique();
    }

    /**
     * إحصائيات الرخص
     */
    public function expiredLicensesCount()
    {
        return Driver::whereDate('license_expiry_date', '<', Carbon::today())->count();
    }

    public function soonLicensesCount()
    {
        return Driver::whereBetween('license_expiry_date', [
            Carbon::today(),
            Carbon::today()->addDays(30)
        ])->count();
    }

    public function validLicensesCount()
    {
        return Driver::whereDate('license_expiry_date', '>', Carbon::today()->addDays(30))->count();
    }

    /**
     * إحصائيات الهويات
     */
    public function expiredIdCount()
    {
        return Driver::whereDate('id_expiry_date', '<', Carbon::today())->count();
    }

    public function soonIdCount()
    {
        return Driver::whereBetween('id_expiry_date', [
            Carbon::today(),
            Carbon::today()->addDays(30)
        ])->count();
    }
}
