<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class AirlineDataExport1 implements WithMultipleSheets
{
    protected $data;

    public function __construct(Collection $data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        $sheets = [];

        // Group data by airline
        $groupedByAirline = $this->data->groupBy(function ($item) {
            return $item['airline_name'] ?? 'Unknown Airline'; // Use airline_name or default to 'Unknown Airline'
        });

        foreach ($groupedByAirline as $airlineName => $data) {
            $sheets[] = new SingleAirlineSheet1($airlineName, $data);
        }

        return $sheets;
    }
}
