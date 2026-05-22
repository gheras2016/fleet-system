<?php

namespace App\Exports;

use App\Services\Reports\DriverReportService;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DriversReportExport implements FromArray, WithHeadings, WithStyles
{
    protected $filters;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    public function array(): array
    {
        $service = new DriverReportService();
        $drivers = $service->getFilteredDrivers($this->filters);

        $rows = [];

        foreach ($drivers as $driver) {
            $rows[] = [
                $driver->name,
                $driver->id_number,
                $driver->id_expiry_date,
                $driver->license_number,
                $driver->license_expiry_date,
                $driver->operation_card_expiry,
            ];
        }

        return $rows;
    }

    public function headings(): array
    {
        return [
            'الاسم',
            'رقم الهوية',
            'انتهاء الهوية',
            'رقم الرخصة',
            'انتهاء الرخصة',
            'انتهاء بطاقة التشغيل',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // اتجاه من اليمين لليسار
        $sheet->setRightToLeft(true);

        // تنسيق العناوين
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
