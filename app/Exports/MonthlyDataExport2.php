<?php

namespace App\Exports;


use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MonthlyDataExport2 implements WithMultipleSheets
{
    protected $data;

    public function __construct(Collection $data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        $sheets = [];

        // Group data by month
        $groupedByMonth = $this->data->groupBy(function ($item) {
            return \Carbon\Carbon::parse($item['flight_datetime'])->format('Y-m'); // Use array syntax for access

        });

        foreach ($groupedByMonth as $month => $data) {
            $sheets[] = new SingleMonthSheet2($month, $data);
        }

        return $sheets;
    }
}
