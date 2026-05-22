<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MaintenanceReportExport implements WithMultipleSheets
{
    protected $filtered;
    protected $stats;
    protected $monthlyCosts;
    protected $totalCost;
    protected $mode;

    public function __construct($filtered, $stats, $monthlyCosts, $totalCost, $mode)
    {
        $this->filtered = $filtered;
        $this->stats = $stats;
        $this->monthlyCosts = $monthlyCosts;
        $this->totalCost = $totalCost;
        $this->mode = $mode;
    }

    public function sheets(): array
    {
        return [
            new \App\Exports\Sheets\MaintenanceStatusSheet(
                $this->filtered,
                $this->stats
            ),

            new \App\Exports\Sheets\MaintenanceCostSheet(
                $this->monthlyCosts,
                $this->totalCost
            ),
        ];
    }
}
