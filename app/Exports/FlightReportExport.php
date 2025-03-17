<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithEvents;

class FlightReportExport implements FromView, WithStyles, WithTitle ,WithEvents
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }



    public function styles(Worksheet $sheet)
    {
        
        // $styleArray = [
        //     'borders' => [
        //         'allBorders' => [ // Apply to all sides
        //             'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        //             'color' => ['argb' => 'FFFFFF'], // White border
        //         ],
        //     ],
        // ];
        
        // $sheet->getStyle('A1:P90')->applyFromArray($styleArray);
        // $styleArray = [
        //     'borders' => [
        //         'outline' => [
        //             'borderStyle' => Border::BORDER_THICK,
        //             'color' => ['argb' => '000000'], // Black color for the border
        //         ],
        //     ],
            
        // ];
        // $sheet->getStyle('A9:D19')->applyFromArray($styleArray);
        // $sheet->getStyle('F9:P19')->applyFromArray($styleArray);
        // $sheet->getStyle('A21:D27')->applyFromArray($styleArray);
        // $sheet->getStyle('F21:P27')->applyFromArray($styleArray);
        // $sheet->getStyle('A29:D37')->applyFromArray($styleArray);
        // $sheet->getStyle('F29:P37')->applyFromArray($styleArray);
        // $sheet->getStyle('A39:D51')->applyFromArray($styleArray);
        // $sheet->getStyle('F39:P51')->applyFromArray($styleArray);
        // $sheet->getStyle('A53:P85')->applyFromArray($styleArray);

        // $styleArray = [
        //     'borders' => [
        //         'left' => [ 
        //             'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        //             'color' => ['argb' => '000000'], 
        //         ],
        //     ],
        // ];
        
        // $sheet->getStyle('F3:F14')->applyFromArray($styleArray); 

        // $styleArray = [
        //     'borders' => [
        //         'bottom' => [ 
        //             'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        //             'color' => ['argb' => '000000'], 
        //         ],
        //     ],
        // ];
        
        // $sheet->getStyle('F14:k14')->applyFromArray($styleArray);
        if (isset($this->data['companyLogoPath']) && file_exists($this->data['companyLogoPath'])) {
            $drawing = new Drawing();
            $drawing->setName('Company Logo');
            $drawing->setDescription('Company Logo');
            $drawing->setPath($this->data['companyLogoPath']);
            $drawing->setCoordinates('O1'); // Position the logo at cell A1
            $drawing->setWidth(100); // Set width of the logo (in pixels)
            $drawing->setHeight(50); // Set height of the logo (in pixels)
            $drawing->setWorksheet($sheet);
        }

        if (isset($this->data['airlineLogoPath']) && file_exists($this->data['airlineLogoPath'])) {
            $drawing = new Drawing();
            $drawing->setName('Airline Logo');
            $drawing->setDescription('Airline Logo');
            $drawing->setPath($this->data['airlineLogoPath']);
            $drawing->setCoordinates('A1'); // Position the logo at cell A1
            $drawing->setWidth(100); // Set width of the logo (in pixels)
            $drawing->setHeight(50); // Set height of the logo (in pixels)
            $drawing->setWorksheet($sheet);
        }
        // Insert the image
        if (isset($this->data['graphImage'])) {
            $drawing = new Drawing();
            $drawing->setName('Graph');
            $drawing->setDescription('Graph');
            $drawing->setPath($this->data['graphImage']);
            $drawing->setCoordinates('H40'); // Starting position
            $drawing->setWidth(400);
            $drawing->setHeight(200);
            $drawing->setWorksheet($sheet);
        }
    }
    public function view(): View
    {
        return view('exports.flight-report', $this->data);
    }
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Set column width for column A (index 1) and column C (index 3)
                $event->sheet->getColumnDimension('A')->setWidth(15); // Column A
                $event->sheet->getColumnDimension('C')->setWidth(15); // Column C
                $event->sheet->getColumnDimension('I')->setWidth(12); // Column I
            },
        ];
    }
    public function title(): string
    {
        return 'Flight Report';
    }

    public function __destruct()
{
    if (isset($this->data['graphImage'])) {
        \File::delete($this->data['graphImage']);
    }
}
}

// <?php
// namespace App\Exports;

// use Maatwebsite\Excel\Concerns\FromView;
// use Maatwebsite\Excel\Concerns\WithStyles;
// use Maatwebsite\Excel\Concerns\WithTitle;
// use Illuminate\Contracts\View\View;
// use PhpOffice\PhpSpreadsheet\Style\Border;
// use PhpOffice\PhpSpreadsheet\Style\Color;
// class FlightReportExport implements FromView, WithStyles, WithTitle
// {
//     protected $data;

//     public function __construct($data)
//     {
//         $this->data = $data;
//     }

    

//     public function view(): View
//     {
//         return view('exports.flight-report', $this->data);
//     }

    // public function styles($sheet)
    // {
    //     $styleArray = [
    //         'borders' => [
    //             'allBorders' => [
    //                 'borderStyle' => Border::BORDER_THIN,
    //                 'color' => ['argb' => '000000'], // Black color
    //             ],
    //         ],
    //     ];

    //     $sheet->getStyle('A4:D12')->applyFromArray($styleArray); // Apply borders to the desired range
    // }
//     public function styles($sheet)
// {
//     $styleArray = [
//         'borders' => [
//             'outline' => [
//                 'borderStyle' => Border::BORDER_THIN,
//                 'color' => ['argb' => '000000'], // Black color for the border
//             ],
//         ],
//     ];

//     // Apply border around the range (box around the entire table)
//     $sheet->getStyle('A4:D14')->applyFromArray($styleArray); 
// }

//     public function title(): string
//     {
//         return 'Flight Report';
//     }
// }
