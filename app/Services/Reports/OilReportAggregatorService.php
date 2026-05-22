<?php

namespace App\Services\Reports;

class OilReportAggregatorService
{
    public function getFullPrintableReport($filters = [])
    {
        return [
            'stock'          => app(OilStockReportService::class)->getStockSummary($filters),
            'consumption'    => app(OilConsumptionReportService::class)->getConsumptionReport($filters),
            'cost'           => app(OilCostReportService::class)->getCostReport($filters),
            'average_costs'  => app(OilAverageCostService::class)->getAverageCostPerLiter($filters),
            'cards'          => app(OilStockReportService::class)->getDashboardCards($filters),
        ];
    }

    public function getFullExportableReport($filters = [])
    {
        return $this->getFullPrintableReport($filters);
    }
}
