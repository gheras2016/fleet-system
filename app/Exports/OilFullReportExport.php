<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class OilFullReportExport implements WithMultipleSheets
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        return [
            new OilStockSheet($this->data['stock']),
            new OilConsumptionSheet($this->data['consumption']),
            new OilCostSheet($this->data['cost']),
            new OilAverageCostSheet($this->data['average_costs']),
        ];
    }
}
