<?php

namespace App\Exports;


use Carbon\Carbon;
use InvalidArgumentException;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class DailyFhrExport implements WithMultipleSheets
{
    protected $data;

    public function __construct(Collection $data)
    {
        $this->validateDateRange($data);
        $this->data = $data;
    }

    public function sheets(): array
    {
        $sheets = [];

        // Group the data by day
        $groupedByDay = $this->data->groupBy(function ($item) {
            return \Carbon\Carbon::parse($item['flight_datetime'])->format('Y-m-d'); // Group by day
        });

        // Create a sheet for each day
        foreach ($groupedByDay as $day => $data) {
            $sheets[] = new singleDailyFhrSheet($day, $data);
        }

        return $sheets;
    }

    protected function validateDateRange(Collection $data)
    {
        if ($data->isEmpty()) {
            return;
        }

        // Extract all flight datetimes
        $flightDates = $data->pluck('flight_datetime')->map(function ($date) {
            return Carbon::parse($date);
        });

        // Find the earliest and latest dates
        $minDate = $flightDates->min();
        $maxDate = $flightDates->max();

        // Calculate the difference in days
        $dateDifference = $minDate->diffInDays($maxDate);

        // Check if the difference exceeds 31 days
        if ($dateDifference > 31) {
            throw new InvalidArgumentException('The date range cannot exceed 31 days.');
        }
    }
}