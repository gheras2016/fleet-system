<?php

namespace App\Exports\Sheets;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class MaintenanceStatusSheet implements FromView
{
    protected $filtered;
    protected $stats;

    public function __construct($filtered, $stats)
    {
        $this->filtered = $filtered;
        $this->stats = $stats;
    }

    public function view(): View
    {
        return view('exports.maintenance_status', [
            'filtered' => $this->filtered,
            'stats' => $this->stats
        ]);
    }
}
