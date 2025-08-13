<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MonthlyRosterDataExport implements WithMultipleSheets
{
    protected $exportData;

    public function __construct($exportData)
    {
        $this->exportData = $exportData;
    }

    public function sheets(): array
    {
        $sheets = [];

        foreach ($this->exportData['monthData'] as $monthData) {
            $sheets[] = new RosterMonthSheet(
                $this->exportData['request'],
                $monthData,
                $this->exportData['leaveTypes']
            );
        }

       

        return $sheets;
    }
}
