<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OilStockSheet implements FromArray, WithTitle, WithStyles
{
    protected $rows;

    public function __construct($rows)
    {
        $this->rows = $rows;
    }

    public function array(): array
    {
        $data = [];

        // العناوين
        $data[] = [
            'نوع الزيت',
            'المضاف',
            'المستخدم',
            'المتبقي',
            'النسبة',
            'آخر إضافة',
            'الحالة'
        ];

        foreach ($this->rows as $row) {
            $data[] = [
                $row['type']        ?? '',
                $row['added']       ?? '',
                $row['used']        ?? '',
                $row['available']   ?? '',
                ($row['percent'] ?? '') . '%',
                $row['last_date']   ?? '',
                $row['status']['label'] ?? '',
            ];
        }

        return $data;
    }

    public function title(): string
    {
        return 'المخزون';
    }

    public function styles(Worksheet $sheet)
    {
        // جعل الشيت من اليمين لليسار
        $sheet->setRightToLeft(true);

        // تنسيق العناوين
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);

        return [];
    }
}
