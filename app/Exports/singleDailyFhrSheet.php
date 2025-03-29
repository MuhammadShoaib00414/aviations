<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class singleDailyFhrSheet implements FromCollection, WithTitle, WithHeadings, WithStyles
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
                'Date' => $item['flight_datetime'],
                'Station' => $item['departure_airport_code'],
                'DEP FLT NO.' => $item['flight_info'],
                'To' => $item['arrival_airport_code'], 
                'STD' => $item['std'], 
                'ARR FLT NO.' => $item['flight_info'], 
                'From' => $item['arrival_airport_code'], 
                'STA' => $item['statime'], 
                'A/C Reg' => $item['ACR'],
                'A/C Type' => $item['aircraft_type'],
                'ATA' => $item['atatime'],
                'ATD' => $item['atd'],
                'DL Code - Code' => $item['delay_code'],  
                'DL Code - Time' => $item['delay_time_combined'],  
                'PAX - IN' => $item['total_pax_In'],
                'PAX - INF' => $item['pax_inf_fo'],
                'PAX - OUT' => $item['total_pax_out'],
                'PAX - OINF' => $item['pax_inf_actual'],
            ];
        });
    }

    public function headings(): array
    {
        return [
            [
                'Date',
                'Station',
                'DEP FLT NO.',
                'To',
                'STD',
                'ARR FLT NO.',
                'From',
                'STA',
                'A/C Reg',
                'A/C Type',
                'ATA',
                'ATD',
                'DL Code', '', // Grouped header spanning 2 columns
                'PAX', '', '', '', // Grouped header spanning 4 columns

            ],
            [
                '', '', '', '', '', '', '', '', '', '', '', '', 
                'Code', 'Time',
                'IN', 'INF', 'OUT', 'INF',

            ]
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('M1:N1'); 
        $sheet->mergeCells('O1:R1'); 

        $mergedHeaders = ['M1:N1', 'O1:R1'];
        foreach ($mergedHeaders as $range) {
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
        $sheet->getStyle('M3:M1000')->applyFromArray([
            'font' => [
                'color' => ['rgb' => 'FF0000'], // Set font color to red
            ],
        ]);
        $sheet->getStyle('A1:S1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
        ]);

        $sheet->getStyle('A2:R2')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 11,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        $headingsRange = 'A2:R2';
        $sheet->getStyle($headingsRange)->applyFromArray([
            'borders' => [
                'bottom' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM, 
                    'color' => ['argb' => '000000'], 
                ],
            ],
        ]);
//         $lastRow = $sheet->getHighestRow(); // Get the last row dynamically

//         $sheet->getStyle("S2:S{$lastRow}")->applyFromArray([
//             'font' => [
//         'color' => ['argb' => '2596be'], 
//     ],
// ]);

    }

    public function title(): string
    {
        return $this->month; 
    }
}