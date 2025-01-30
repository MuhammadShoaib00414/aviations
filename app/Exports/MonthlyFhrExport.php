<?php

namespace App\Exports;


use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MonthlyFhrExport implements WithMultipleSheets
{
    protected $data;

    public function __construct(Collection $data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        $sheets = [];

        $groupedByMonth = $this->data->groupBy(function ($item) {
            return \Carbon\Carbon::parse($item['flight_datetime'])->format('Y-m'); 

        });

        foreach ($groupedByMonth as $month => $data) {
            $sheets[] = new SingleMonthFhrSheet($month, $data);
        }

        return $sheets;
    }
}
