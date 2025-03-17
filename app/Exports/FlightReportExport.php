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
        // // Apply white borders to all cells
        // $styleArray = [
        //     'borders' => [
        //         'allBorders' => [
        //             'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        //             'color' => ['argb' => 'FFFFFF'], // White border
        //         ],
        //     ],
        // ];
        // $sheet->getStyle('A1:Q90')->applyFromArray($styleArray);
    
        // Apply black borders to specific ranges
        $styleArray = [
            'borders' => [
                'outline' => [
                    'borderStyle' => Border::BORDER_THICK,
                    'color' => ['argb' => '000000'], // Black color for the border
                ],
            ],
        ];
        // $sheet->getStyle('A9:D19')->applyFromArray($styleArray);
        // $sheet->getStyle('F9:P19')->applyFromArray($styleArray);
        // $sheet->getStyle('A21:D27')->applyFromArray($styleArray);
        // $sheet->getStyle('F21:P27')->applyFromArray($styleArray);
        // $sheet->getStyle('A29:D37')->applyFromArray($styleArray);
        // $sheet->getStyle('F29:P37')->applyFromArray($styleArray);
        // $sheet->getStyle('A39:D51')->applyFromArray($styleArray);
        // $sheet->getStyle('F39:P51')->applyFromArray($styleArray);
        // $sheet->getStyle('A53:P85')->applyFromArray($styleArray);
    
        // Add company logo
        if (isset($this->data['companyLogoPath']) && file_exists($this->data['companyLogoPath'])) {
            $drawing = new Drawing();
            $drawing->setName('Company Logo');
            $drawing->setDescription('Company Logo');
            $drawing->setPath($this->data['companyLogoPath']);
            $drawing->setCoordinates('O1'); // Position the logo at cell O1
            $drawing->setWidth(100); // Set width of the logo (in pixels)
            $drawing->setHeight(50); // Set height of the logo (in pixels)
            $drawing->setWorksheet($sheet);
        }
    
        // Add airline logo
        if (isset($this->data['airlineLogoPath']) && file_exists($this->data['airlineLogoPath'])) {
            $drawing = new Drawing();
            $drawing->setName('Airline Logo');
            $drawing->setDescription('Airline Logo');
            $drawing->setPath($this->data['airlineLogoPath']);
            $drawing->setCoordinates('A1'); // Position the logo at cell A1
            $drawing->setOffsetX(10); // Adjust horizontal position
            $drawing->setWidth(100); // Set width of the logo (in pixels)
            $drawing->setHeight(50); // Set height of the logo (in pixels)
            $drawing->setWorksheet($sheet);
        }
    
        // Insert graph image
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
    
        // $blueRectanglePath = public_path('images/blue_rectangle.png'); // Path to the image

        // if (file_exists($blueRectanglePath)) {
        //     $imagePositions = [
        //         ['cell' => 'B6', 'offsetX' => -14, 'width' => 280, 'height' => 250],
        //         ['cell' => 'G6', 'offsetX' => -14, 'width' => 500, 'height' => 250],

        //     ];
        
        //     foreach ($imagePositions as $position) {
        //         $drawing = new Drawing();
        //         $drawing->setName('Blue Rectangle');
        //         $drawing->setDescription('A blue rectangle shape');
        //         $drawing->setPath($blueRectanglePath);
        //         $drawing->setCoordinates($position['cell']); // Set cell position
        //         $drawing->setOffsetX($position['offsetX']); // Adjust horizontal position
        //         $drawing->setWidth($position['width']); // Set width
        //         $drawing->setHeight($position['height']); // Set height
        //         $drawing->setWorksheet($sheet);
        //     }
        // }       
         $blueRectanglePath = public_path('images/blue_rectangle.png'); // Path to the blue rectangle image
        if (file_exists($blueRectanglePath)) {
            $drawing = new Drawing();
            $drawing->setName('Blue Rectangle');
            $drawing->setDescription('A blue rectangle shape');
            $drawing->setPath($blueRectanglePath);
            $drawing->setCoordinates('B6'); // Position the shape at cell A2
            $drawing->setOffsetX(-14); // Move 10 pixels left
            $drawing->setWidth(280); // Width of the rectangle (in pixels)
            $drawing->setHeight(250); // Height of the rectangle (in pixels)
            $drawing->setWorksheet($sheet);
        }
        $blueRectanglePath = public_path('images/blue_rectangle_full.png'); // Path to the blue rectangle image
        if (file_exists($blueRectanglePath)) {
            $drawing = new Drawing();
            $drawing->setName('Blue Rectangle');
            $drawing->setDescription('A blue rectangle shape');
            $drawing->setPath($blueRectanglePath);
            $drawing->setCoordinates('G6'); // Position the shape at cell A2
            $drawing->setOffsetX(-14); // Move 10 pixels left
            // $drawing->setWidth(580); 
            $drawing->setHeight(250); 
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
                // // Set column width for column A (index 1) and column C (index 3)
                // $event->sheet->getColumnDimension('B','D')->setWidth(15); // Column A
                // $event->sheet->getColumnDimension('C')->setWidth(15); // Column C
                // $event->sheet->getColumnDimension('I')->setWidth(12); // Column I
                $columns = [
                    'A' => 5,
                    'B' => 15,
                    'C' => 15,
                    'D' => 15,
                    'G' => 15,
                ];
                
                foreach ($columns as $col => $width) {
                    $event->sheet->getColumnDimension($col)->setWidth($width);
                }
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
