<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class SingleAirlineSheet2 implements FromCollection, WithTitle, WithHeadings
{
    protected $airlineName;
    protected $data;

    public function __construct($airlineName, $data)
    {
        $this->airlineName  = $airlineName;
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
                'ATA' => $item['atatime'],
                'ATD' => $item['atd'],
                'Delay Type/Code' => $item['delay_code_type'],
                'Total Delay Time' => $item['delay_time_combined'],
                'total_delay_in_hours' => $item['total_delay'],
                'Total PAX' => $item['total_pax_In'],
                'PAX INF' => $item['pax_inf_fo'],
                'Total_PAX_Out' => $item['total_pax_out'],
                'PAX_INF_in' => $item['pax_inf_actual'],
                'MAAS_IN' => $item['umnr_out_value'],
                'MAAS_OUT' => $item['umnr_value'],
                'CKIN Counters' => $item['No_Of_Ckin'],
                'CKIN Staff' => $item['No_Of_Ckin_Staff'],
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
                'ATA',
                'ATD',
                'Delay / Reason', '', '', // Grouped header spanning 3 columns
                'PAX', '', '', '', // Grouped header spanning 4 columns
                'MAAS', '', // Grouped header spanning 2 columns
                'No Of CKIN Counters',
                'No Of CKIN Staff',
                'Notes',
                'Cancelled', '', '', '' // Grouped header spanning 4 columns
            ],
            [
                '', '', '', '', '', '', '', '', 
                'DL Code', 'Minutes', 'Ind.Min', 
                'IN', 'INF', 'OUT', 'INF',
                'IN', 'OUT',
                '', '', '',
                'By', 'Date Time', 'Received at', 'Reason'
            ]
        ];
    }

    public function title(): string
    {
        return $this->airlineName; 
    }
}
