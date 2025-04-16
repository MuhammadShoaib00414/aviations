<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BillingReportExport implements FromCollection, WithHeadings
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Return the data for export
     */
    public function collection()
    {
        return $this->data; // Return filtered data
    }

    /**
     * Define the column headings
     */
    public function headings(): array
    {
        return [
            [
                'Date', 'Station', 'Flight', 'A/C Reg', 'A/C Type', 'I/B FLT No', 'Origin', 'STA', 'ATA', 
                'Late ARR MINs', 'Destination', 'STD', 'ATD', 
                'Delay / Reason', '', '', '', // Spanning columns for delay/reason
                'PAX', '', '', '', '', '', // Spanning columns for PAX
                'UMNR', 'MAAS','VIP','', // Spanning columns for UMNR
                'No Of CKIN Counters',
                'Cancelled', '', '', '','', // Spanning columns for Cancelled
            ],
            [
                '', '', '', '', '', '', '', '', '', '', '', '', '', 
                'DL Code', 'Minutes', 'Total Delay MINs', 'Ind.Min',
                'IN', 'INF', 'TRA', 'INF', 'OUT', 'INF',
                'IN', 'OUT','IN', 'OUT','IN', 'OUT', '',
                'By', 'Date Time', 'Received at', 'Reason'
            ],
        ];
    }
}
