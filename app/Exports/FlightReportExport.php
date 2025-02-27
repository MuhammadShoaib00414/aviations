<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Illuminate\Contracts\View\View;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FlightReportExport implements FromView, WithStyles, WithTitle
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        return view('exports.flight-report', $this->data);
    }

    public function styles(Worksheet $sheet)
    {
        $styleArray = [
            'borders' => [
                'outline' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => '000000'], // Black color for the border
                ],
            ],
            
        ];
        $sheet->getStyle('A4:D13')->applyFromArray($styleArray);
        $sheet->getStyle('F3:P13')->applyFromArray($styleArray);

        $styleArray = [
            'borders' => [
                'left' => [ 
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'], 
                ],
            ],
        ];
        
        // $sheet->getStyle('F3:F14')->applyFromArray($styleArray); 

        $styleArray = [
            'borders' => [
                'bottom' => [ 
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'], 
                ],
            ],
        ];
        
        // $sheet->getStyle('F14:k14')->applyFromArray($styleArray);


        // Insert the image
        if (isset($this->data['graphImage'])) {
            $drawing = new Drawing();
            $drawing->setName('Graph');
            $drawing->setDescription('Graph');
            $drawing->setPath($this->data['graphImage']);
            $drawing->setCoordinates('F34'); // Starting position

            // Set the image size to fit within the calculated area
            // $drawing->setWidth($totalWidth); // Use calculated width
            // $drawing->setHeight($totalHeight); // Use calculated height

            // Alternatively, set a fixed size (e.g., 400x300 pixels)
            $drawing->setWidth(300);
            $drawing->setHeight(200);

            $drawing->setWorksheet($sheet);
        }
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
