<?php

namespace App\Exports;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SingleAirlineSheet1 implements FromCollection, WithTitle, WithHeadings, WithStyles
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
                'MAAS_IN' => $item['Mass_out_value'],
                'MAAS_OUT' => $item['Mass_value'],            
                'VIP_IN' => $item['VIP_out_value'],
                'VIP_OUT' => $item['VIP_value'],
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
                'MAAS', '', // Grouped header spanning 2 columns
                'VIP', '', // Grouped header spanning 2 columns
                'No Of CKIN Counters',
                'Cancelled', '', '', '' // Grouped header spanning 4 columns
            ],
            [
                '', '', '', '', '', '', '', '', '', '', '', '', '', 
                'DL Code', 'Minutes', 'Total Delay MINs', 'Ind.Min', 
                'IN', 'INF', 'TRA', 'INF', 'OUT', 'INF', 
                'IN', 'OUT', 'IN', 'OUT', 'IN', 'OUT', 
                '', 
                'By', 'Date Time', 'Received at', 'Reason'
            ]
        ];
    }
    public function styles(Worksheet $sheet)
    {
        
        $sheet->mergeCells('N1:Q1'); 
        $sheet->mergeCells('R1:W1'); 
        $sheet->mergeCells('X1:Y1'); 
        $sheet->mergeCells('Z1:AA1'); 
        $sheet->mergeCells('AB1:AC1'); 
        $sheet->mergeCells('AE1:AH1'); 

        
        $mergedHeaders = ['N1:Q1', 'R1:W1', 'X1:Y1', 'Z1:AH1'];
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

        $sheet->getStyle('N3:N1000')->applyFromArray([
            'font' => [
                'color' => ['rgb' => 'FF0000'], // Set font color to red
            ],
        ]);
        
        $sheet->getStyle('A1:M1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getStyle('A2:AH2')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 11,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);
       
        $dataRange = 'A1:AH1000'; 
        $sheet->getStyle($dataRange)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'b6b6b6'], 
                ],
            ],
        ]);

        $headingsRange = 'A2:AH2';
        $sheet->getStyle($headingsRange)->applyFromArray([
            'borders' => [
                'bottom' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM, 
                    'color' => ['argb' => '000000'], 
                ],
            ],
        ]);

        $sheet->getStyle('J')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('Q')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        
        return [];
    }

    public function title(): string
    {
        return $this->airlineName; // Use month as the sheet title
    }
}

