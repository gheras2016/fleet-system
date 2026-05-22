<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OilCostSheet implements FromArray, WithTitle, WithStyles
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
            'متوسط السعر',
            'المضاف',
            'تكلفة المضاف',
            'المستخدم',
            'تكلفة المستخدم',
            'المتبقي',
            'تكلفة المتبقي'
        ];

        // البيانات
        foreach ($this->rows as $row) {
            $data[] = [
                $row['type']            ?? '',
                $row['avg_price']       ?? '',
                $row['added_qty']       ?? '',
                $row['added_cost']      ?? '',
                $row['used_qty']        ?? '',
                $row['used_cost']       ?? '',
                $row['remaining_qty']   ?? '',
                $row['remaining_cost']  ?? '',
            ];
        }

        return $data;
    }

    public function title(): string
    {
        return 'التكلفة';
    }

    public function styles(Worksheet $sheet)
    {
        // جعل الشيت من اليمين لليسار
        $sheet->setRightToLeft(true);

        // تنسيق العناوين
        $sheet->getStyle('A1:H1')->getFont()->setBold(true);

        return [];
    }
}
