<?php

namespace App\Exports;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class SingleAirlineSheet1 implements FromCollection, WithTitle, WithHeadings
{
    protected $airlineName;
    protected $data;

    public function __construct($airlineName, $data)
    {
        $this->airlineName = $airlineName;
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data->map(function ($item) {
            return [
                'Date' => $item['flight_datetime'], // Use array syntax
                'Station' => $item['departure_airport_code'],
                'Flight' => $item['flight_info'],
                'ACR' => $item['ACR'],
                'Aircraft Type' => $item['aircraft_type'],
                'I/B Flight No' => $item['fo'],
                'Origin' => $item['arrival_airport_code'],
                'STA' => $item['statime'],
                'ATA' => $item['atatime'],
                'Late ARR MINs' => $item['late_arrival_minutes'],
                'Destination' => $item['arrival_airport_code'],
                'STD' => $item['std'],
                'ATD' => $item['atd'],
                'Delay Type/Code' => $item['delay_code_type'],
                'Total Delay Time' => $item['delay_time_combined'],
                'total_delay_in_min' => $item['total_delay_time'],
                'total_delay_in_hours' => $item['total_delay'],
                'Total PAX' => $item['total_pax_In'],
                'PAX INF' => $item['pax_inf_fo'],
                'PAX TRA' => $item['pax_tra'],
                'INF' => $item['inf'],
                'Total_PAX_Out' => $item['total_pax_out'],
                'PAX_INF_in' => $item['pax_inf_actual'],
                'UMNR_IN' => $item['umnr_out_value'],
                'UMNR_OUT' => $item['umnr_value'],
                'CKIN Counters' => $item['No_Of_Ckin'],
                'Cancelled By' => $item['cancel_by_name'],
                'DateTime' => $item['cancellation_received_at'],
                'Cancellation Received At' => $item['cancellation_received_at'],
                'Cancellation Reason' => $item['cancellation_reason'],
            ];
        });
    }

    public function headings(): array
    {
        return  [
            [
                'Date',
                'Station',
                'Flight',
                'A/C Reg',
                'A/C Type',
                'I/B FLT No',
                'Origin',
                'STA',
                'ATA',
                'Late ARR MINs',
                'Destination',
                'STD',
                'ATD',
                'Delay / Reason', '', '', '', // Grouped header spanning 4 columns
                'PAX', '', '', '', '', '', // Grouped header spanning 6 columns
                'UMNR', '', // Grouped header spanning 2 columns
                'No Of CKIN Counters',
                'Cancelled', '', '', '' // Grouped header spanning 4 columns
            ],
            [
                '', '', '', '', '', '', '', '', '', '', '', '', '', 
                'DL Code', 'Minutes', 'Total Delay MINs', 'Ind.Min', 
                'IN', 'INF', 'TRA', 'INF', 'OUT', 'INF', 
                'IN', 'OUT', 
                '', 
                'By', 'Date Time', 'Received at', 'Reason'
            ]
        ];
    }

    public function title(): string
    {
        return $this->airlineName; // Use month as the sheet title
    }
}

