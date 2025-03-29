<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SingleAirlineSheet2 implements FromCollection, WithTitle, WithHeadings, WithStyles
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

    public function styles(Worksheet $sheet)
    {
        // Merge cells for grouped headers
        $sheet->mergeCells('I1:K1'); // Delay / Reason header
        $sheet->mergeCells('L1:O1'); // PAX header
        $sheet->mergeCells('P1:Q1'); // MAAS header
        $sheet->mergeCells('U1:X1'); // Cancelled header
    
        // Style merged cells
        $sheet->getStyle('I1:K1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);
    
        $sheet->getStyle('L1:O1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);
    
        $sheet->getStyle('P1:Q1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);
    
        $sheet->getStyle('U1:X1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        $singleColumnHeadings = ['A1:H1', 'R1:S1', 'T1:T1']; // Adjust ranges for your headings
        foreach ($singleColumnHeadings as $range) {
            $sheet->getStyle($range)->applyFromArray([
                'font' => [
                    'bold' => true,
                    'size' => 12,
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);
        }
        $sheet->getStyle('I3:I1000')->applyFromArray([
            'font' => [
                'color' => ['rgb' => 'FF0000'], // Set font color to red
            ],
        ]);

        $sheet->getStyle('A2:X2')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 11,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        $dataRange = 'A1:X1000';
        $sheet->getStyle($dataRange)->applyFromArray([
            'borders' => [
                'vertical' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'b6b6b6'],
                ],
            ],
        ]);

        $headingsRange = 'A2:X2'; // Adjust this range to match your headings row
        $sheet->getStyle($headingsRange)->applyFromArray([
            'borders' => [
                'bottom' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM, // Use a thicker border for emphasis
                    'color' => ['argb' => '000000'], // Dark color (black)
                ],
            ],
        ]);
        return [];
    }

    public function title(): string
    {
        return $this->airlineName; 
    }
}
