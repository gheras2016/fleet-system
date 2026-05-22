<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class SparePartsReportExport implements FromView
{
    public $viewType;
    public $parts;
    public $consumption;
    public $total_inventory_value;

    public function __construct($viewType, $parts, $consumption, $total_inventory_value)
    {
        $this->viewType = $viewType;
        $this->parts = $parts;
        $this->consumption = $consumption;
        $this->total_inventory_value = $total_inventory_value;
    }

    public function view(): View
    {
        return view('reports.spare_parts.excel', [
            'view' => $this->viewType,
            'parts' => $this->parts,
            'consumption' => $this->consumption,
            'total_inventory_value' => $this->total_inventory_value,
        ]);
    }
}
