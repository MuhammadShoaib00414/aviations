<?php

namespace App\Exports;


use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class WeeklyFhrExport implements WithMultipleSheets
{
    protected $data;

    public function __construct(Collection $data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        $sheets = [];
    
        // Group data by Week (Year-Week format like "2025-W05")
        $groupedByWeek = $this->data->groupBy(function ($item) {
            return \Carbon\Carbon::parse($item['flight_datetime'])->format('Y-\WW'); // "2025-W05"
        });
    
        foreach ($groupedByWeek as $week => $data) {

            $firstDayOfWeek = \Carbon\Carbon::parse($data->first()['flight_datetime'])->startOfWeek()->format('M d');
            $lastDayOfWeek = \Carbon\Carbon::parse($data->first()['flight_datetime'])->endOfWeek()->format('M d');
    
            //  sheet name like "2025-W05 Jan 05/12"
            $sheetName = "{$week} {$firstDayOfWeek}/{$lastDayOfWeek}";
    
         
            $sheets[] = new SingleWeeklyFhrSheet($sheetName, $data);
        }
    
        return $sheets;
    }

    // public function sheets(): array
    // {
    //     $sheets = [];

    //     // Group data by month first
    //     $groupedByMonth = $this->data->groupBy(function ($item) {
    //         return Carbon::parse($item['flight_datetime'])->format('Y-m'); // Format: "2024-01"
    //     });

    //     foreach ($groupedByMonth as $month => $monthData) {
    //         // Now group the month's data into weeks (01-07, 08-14, etc.)
    //         $groupedByWeek = $monthData->groupBy(function ($item) {
    //             $date = Carbon::parse($item['flight_datetime']);
    //             $weekNumber = ceil($date->day / 7); // Convert days into 1st, 2nd, 3rd, 4th week
    //             return "{$date->format('Y-m')} W{$weekNumber}"; // Example: "2025-01 W1"
    //         });

    //         foreach ($groupedByWeek as $week => $weekData) {
    //             $sheets[] = new SingleWeeklyFhrSheet($week, $weekData);
    //         }
    //     }
    //     return $sheets;
    // }
}