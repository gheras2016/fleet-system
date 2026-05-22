<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class VehiclesSheet implements FromArray, WithTitle, WithStyles
{
    protected $rows;

    public function __construct($rows)
    {
        $this->rows = $rows;
    }

    public function array(): array
    {
        $export = [];

        // العناوين
        $export[] = [
            'م',
            'رقم اللوحة',
            'الموديل',
            'سنة الصنع',
            'السائق',
            'الفرع',
            'خط السير',
            'الحالة',
            'الرقم التشغيلي',
            'الشاصي',
            'الرخصة',
            'انتهاء الرخصة',
            'الفحص',
            'التأمين',
            'بطاقة التشغيل',
            'العداد'
        ];

        // البيانات
        foreach ($this->rows as $i => $row) {
            $export[] = [
                $i + 1,
                $row['plate_number'],
                $row['model'],
                $row['year'],
                $row['driver_id'],
                $row['branch'],
                $row['route_line'],
                $row['status'],
                $row['operational_number'],
                $row['chassis_number'],
                $row['license_number'],
                $row['license_expiry_date'],
                $row['periodic_inspection'],
                $row['insurance_expiry'],
                $row['operation_card_expiry'],
                $row['current_mileage'],
            ];
        }

        return $export;
    }

    public function title(): string
    {
        return 'تقرير المركبات';
    }

    public function styles(Worksheet $sheet)
    {
        // جعل الإكسل من اليمين لليسار
        $sheet->setRightToLeft(true);

        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
