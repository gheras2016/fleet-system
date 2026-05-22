<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OilAverageCostSheet implements FromArray, WithTitle, WithStyles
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
            'إجمالي الكمية',
            'إجمالي التكلفة',
            'متوسط السعر'
        ];

        // البيانات
        foreach ($this->rows as $row) {
            $data[] = [
                $row['type']        ?? '',
                $row['total_qty']   ?? '',
                $row['total_cost']  ?? '',
                $row['avg_price']   ?? '',
            ];
        }

        return $data;
    }

    public function title(): string
    {
        return 'متوسط السعر';
    }

    public function styles(Worksheet $sheet)
    {
        // جعل الشيت من اليمين لليسار
        $sheet->setRightToLeft(true);

        // تنسيق العناوين
        $sheet->getStyle('A1:D1')->getFont()->setBold(true);

        return [];
    }
}
