<?php

namespace App\Exports;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class SingleMonthSheet implements FromCollection, WithTitle, WithHeadings
{
    protected $month;
    protected $data;

    public function __construct($month, $data)
    {
        $this->month = $month;
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data->map(function ($item) {
            return [
                'Date' => $item->flight_datetime,
                'Station' => $item->Station,
                'Flight' => $item->Flight,
                'ACR' => $item->ACR,
                'Aircraft Type' => $item->aircraft_type,
                'I/B Flight No' => $item->fo,
                'ATA' => $item->ATA,
                'ATD' => $item->ATD,
                'Delay Type/Code' => $item->Delay_Type_Code,
                'Total Delay Time' => $item->total_delay_time,
                'total_delay_in_hours' => $item->total_delay_in_hours,
                'Total PAX' => $item->Total_PAX,
                'PAX INF' => $item->PAX_INF,
                'Total_PAX_Out' => $item->Total_PAX_Out,
                'PAX_INF_in' => $item->PAX_INF_in,
                'MAAS_IN' => $item->MAAS_IN,
                'MAAS_OUT' => $item->MAAS_OUT,
                'CKIN Counters' => $item->CKIN_Counters,
                'Cancelled By' => $item->Cancel_By,
                'DateTime' => $item->DateTime,
                'Cancellation Received At' => $item->Cancellation_Received_At,
                'Cancellation Reason' => $item->Cancellation_Reason,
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
        return $this->month; // Use month as the sheet title
    }
}
