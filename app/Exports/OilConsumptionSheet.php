<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OilConsumptionSheet implements FromArray, WithTitle, WithStyles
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
            'المركبة (الرقم التشغيلي)',
            'عدد عمليات التغيير',
            'إجمالي الزيت المستخدم (لتر)',
            'المسافة المقطوعة (كم)',
            'معدل الاستهلاك (لتر/1000كم)',
            'الحالة'
        ];

        foreach ($this->rows as $row) {

            $data[] = [
                // الرقم التشغيلي
                $row['operational_number'] ?? $row['vehicle'] ?? '',

                // عدد عمليات التغيير
                $row['changes'] ?? 0,

                // إجمالي الزيت المستخدم
                $row['total_oil'] ?? 0,

                // المسافة المقطوعة
                $row['distance'] ?? '—',

                // معدل الاستهلاك
                $row['consumption'] ?? '—',

                // الحالة
                $row['status']['label'] ?? '—',
            ];
        }

        return $data;
    }

    public function title(): string
    {
        return 'استهلاك الزيت';
    }

    public function styles(Worksheet $sheet)
    {
        // جعل الشيت من اليمين لليسار
        $sheet->setRightToLeft(true);

        // تنسيق العناوين
        $sheet->getStyle('A1:F1')->getFont()->setBold(true);

        return [];
    }
}
