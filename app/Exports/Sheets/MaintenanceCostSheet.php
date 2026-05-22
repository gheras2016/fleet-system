<?php

namespace App\Exports\Sheets;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class MaintenanceCostSheet implements FromView
{
    protected $monthlyCosts;
    protected $totalCost;

    public function __construct($monthlyCosts, $totalCost)
    {
        $this->monthlyCosts = $monthlyCosts;
        $this->totalCost = $totalCost;
    }

    public function view(): View
    {
        return view('exports.maintenance_costs', [
            'monthlyCosts' => $this->monthlyCosts,
            'totalCost' => $this->totalCost
        ]);
    }
}
