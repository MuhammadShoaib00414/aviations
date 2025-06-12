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

class FlightReportExport implements FromView, WithStyles, WithTitle, WithEvents
{
    protected $data;
    public function __construct($data)
    {
        $this->data = $data;
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle($sheet->calculateWorksheetDimension())->getFont()->setSize(10);

        // Apply white borders to all cells
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'FFFFFF'], // White border
                ],
            ],
        ];
        if (isset($this->data['eic']) || isset($this->data['transit'])) {
            $sheet->getStyle('A1:Q96')->applyFromArray($styleArray);
        } else {
            $sheet->getStyle('A1:O96')->applyFromArray($styleArray);
        }
        $fields = [
            'clearners_on_board',
            'boarding_start_time',
            'fueling_start',
            'first_bag_loaded',
            'first_bag_offloaded',
            'catering_start',
        ];
        // dd($this->data['gate']);

        $checkinandBording = [
            'ckin_open',
            'ckin_closed',
            'gate_open',
            'crew_at_gate',
            'boarding_start_time',
            'pre_boarding_started',
            'first_pax_on_board',
            'last_pax_on_board',
            'first_pax_boarding_at_gate',
            'last_pax_boarding_at_gate',
        ];

        $ramp = [
            'jetway_steps',
            'jetway_on',
            'back_steps_used',
            'jetway_steps_off',
            'first_pax_off',
            'last_pax_off',
            'clearners_on_board',
            'clearners_off_board',
            'fueling_start',
            'fueling_completed',
            'first_bag_loaded',
            'last_bag_loaded',
            'last_bag_offloaded',
            'bag_search_started',
            'bag_search_finished',
            'cabin_bags_at_checkin',
            'cabin_bags_at_gate',
            'gate_bags_collects_by_loading_team',
            'catering_start',
            'catering_end',
            'all_doors_closed',
            'tug_connected',
            'final_walk_around',
            'pilot_headset',
            'ready_to_go',
            'pushback',
            'loadsheet_on_board',
        ];

        $pts = $this->data['pts'];

        $ptsStaff = collect($fields)
            ->filter(fn($field) => !is_null($pts[$field] ?? null))
            ->count();

        $cAndbCount = collect($checkinandBording)
            ->filter(fn($key) => !is_null($pts[$key] ?? null))
            ->count();
        // dd($cAndbCount);
        $Rampcount = collect($ramp)
            ->filter(fn($key) => !is_null($pts[$key] ?? null))
            ->count();
        // Apply black borders to specific ranges
        $styleArray = [
            'borders' => [
                'right' => [ // Apply only to the right side
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FFD3D3D3'], // Black color
                ],
            ],
        ];

        // For Text Bold
        $styleboldArray = [
            'font' => [
                'bold' => false,
                'size' => 9,
                'name' => 'Segoe UI Semibold',
            ],
        ];

        $sheet->getStyle('H14:H15')->applyFromArray($styleArray);
        $sheet->getStyle('J14:J15')->applyFromArray($styleArray);
        $sheet->getStyle('L14:L15')->applyFromArray($styleArray);
        // $sheet->getStyle('F21:P27')->applyFromArray($styleArray);
        // $sheet->getStyle('A29:D37')->applyFromArray($styleArray);
        // $sheet->getStyle('F29:P37')->applyFromArray($styleArray);
        // $sheet->getStyle('A39:D51')->applyFromArray($styleArray);
        // $sheet->getStyle('F39:P51')->applyFromArray($styleArray);
        // $sheet->getStyle('A53:P85')->applyFromArray($styleArray);
        // Add company logo
        if (isset($this->data['eic']) || isset($this->data['transit'])) {
            $companylogo = 'O1';
        } else {
            $companylogo = 'N1';
        }
        if ($ptsStaff == 6) {
            $sheet->getStyle('B18:B24')->applyFromArray($styleboldArray);
            $sheet->getStyle('G18:G24')->applyFromArray($styleboldArray);
            $secondborderH = 160;
            $secondBox = 'B27';
            $secondBox2 = 'G27';
        } elseif ($ptsStaff <= 3) {
            $sheet->getStyle('B18:B23')->applyFromArray($styleboldArray);
            $sheet->getStyle('G18:G23')->applyFromArray($styleboldArray);
            $secondborderH = 125;
            $secondBox = 'B25';
            $secondBox2 = 'G25';
        }elseif ($ptsStaff >= 4) {
            $sheet->getStyle('B18:B23')->applyFromArray($styleboldArray);
            $sheet->getStyle('G18:G23')->applyFromArray($styleboldArray);
            $secondborderH = 125;
            $secondBox = 'B25';
            $secondBox2 = 'G25';
        } else {
            $sheet->getStyle('B18:B24')->applyFromArray($styleboldArray);
            $sheet->getStyle('G18:G24')->applyFromArray($styleboldArray);
            $secondborderH = 140;
            $secondBox = 'B27';
            $secondBox2 = 'G27';
        }
        // dd($cAndbCount);
        if ($cAndbCount >= 8) {
            $sheet->getStyle('G27:G36')->applyFromArray($styleboldArray);
            $cAndbCount = 240;
            $thirdBox = 'B38';
            $thirdBox2 = 'G38';
            $graphP = 'G39';
            $blueRectanglePath3 = public_path('storage/uploads/fhr-images/ramp.png');
        } elseif ($cAndbCount >= 6) {
            $sheet->getStyle('G25:G33')->applyFromArray($styleboldArray);
            $cAndbCount = 180;
            $thirdBox = 'B36';
            $thirdBox2 = 'G36';
            $graphP = 'G37';
        } elseif ($cAndbCount == 0) {
            $sheet->getStyle('G25:G33')->applyFromArray($styleboldArray);
            $cAndbCount = 180;
            $thirdBox = 'B35';
            $thirdBox2 = 'G35';
            $graphP = 'G37';
        } else {
            $cAndbCount = 200;
            $thirdBox = 'B37';
            $thirdBox2 = 'G37';
            $graphP = 'G39';
        }
        if ($Rampcount > 24) {
            $blueRectanglePath3 = public_path('storage/uploads/fhr-images/ramp.png');
            $rampheight = 560;
            $feedback = 'B71';
            $sheet->getStyle('B41:B63')->applyFromArray($styleboldArray);
        }elseif ($Rampcount >= 13) {
            $blueRectanglePath3 = public_path('storage/uploads/fhr-images/Rectangle.png');
            $rampheight = 300;
            $feedback = 'B54';
            $sheet->getStyle('B36:B44')->applyFromArray($styleboldArray);
        }elseif ($Rampcount <= 8) {
            $blueRectanglePath3 = public_path('storage/uploads/fhr-images/Rectangle.png');
            $rampheight = 210;
            $feedback = 'B47';
            $sheet->getStyle('B36:B44')->applyFromArray($styleboldArray);
        } else {
            $blueRectanglePath3 = public_path('storage/uploads/fhr-images/Rectangle.png');
            $rampheight = 290;
            $feedback = 'B52';
        }
        if (isset($this->data['companyLogoPath']) && file_exists($this->data['companyLogoPath'])) {
            $drawing = new Drawing();
            $drawing->setName('Company Logo');
            $drawing->setDescription('Company Logo');
            $drawing->setPath($this->data['companyLogoPath']);
            $drawing->setCoordinates($companylogo); // Position the logo at cell O1
            $drawing->setWidth(100); // Set width of the logo (in pixels)
            $drawing->setHeight(50); // Set height of the logo (in pixels)
            $drawing->setWorksheet($sheet);
            $drawing->setOffsetY(5); // Move 10 pixels left
            $drawing->setOffsetX(-1); // Adjust horizontal position

        }

        // Add airline logo
        if (isset($this->data['airlineLogoPath']) && file_exists($this->data['airlineLogoPath'])) {
            $drawing = new Drawing();
            $drawing->setName('Airline Logo');
            $drawing->setDescription('Airline Logo');
            $drawing->setPath($this->data['airlineLogoPath']);
            $drawing->setCoordinates('A1'); // Position the logo at cell A1
            $drawing->setOffsetX(30); // Adjust horizontal position
            $drawing->setWidth(100); // Set width of the logo (in pixels)
            $drawing->setHeight(50); // Set height of the logo (in pixels)
            $drawing->setOffsetY(5); // Move 10 pixels left
            $drawing->setWorksheet($sheet);
        }

        // Insert graph image
        if (isset($this->data['graphImage'])) {
            $drawing = new Drawing();
            $drawing->setName('Graph');
            $drawing->setDescription('Graph');
            $drawing->setPath($this->data['graphImage']);
            $drawing->setCoordinates($graphP); // Starting position
            $drawing->setResizeProportional(false);
            $drawing->setWidth(300);
            $drawing->setHeight(180);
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
        $blueRectanglePath = public_path('storage/uploads/fhr-images/Rectangle.png'); // Path to the blue rectangle image
        if (file_exists($blueRectanglePath)) {
            $drawing = new Drawing();
            $drawing->setName('Blue Rectangle');
            $drawing->setDescription('A blue rectangle shape');
            $drawing->setPath($blueRectanglePath);
            $drawing->setCoordinates('B6'); // Position the shape at cell A2
            $drawing->setOffsetX(-5); // Move 10 pixels left
            $drawing->setResizeProportional(false);
            $drawing->setWidth(310); // Width of the rectangle (in pixels)
            $drawing->setHeight(240); // Height of the rectangle (in pixels)

            $drawing->setWorksheet($sheet);
        }


        $blueRectanglePath1 = public_path('storage/uploads/fhr-images/Rectangle.png'); // Path to the blue rectangle image
        if (file_exists($blueRectanglePath)) {
            $drawing = new Drawing();
            $drawing->setName('Blue Rectangle');
            $drawing->setDescription('A blue rectangle shape');
            $drawing->setPath($blueRectanglePath1);
            $drawing->setCoordinates('B18'); // Position the shape at cell A2
            $drawing->setOffsetX(-5); // Move 10 pixels left
            $drawing->setResizeProportional(false);
            $drawing->setWidth(310); // Width of the rectangle (in pixels)
            $drawing->setHeight($secondborderH); // Height of the rectangle (in pixels)
            $drawing->setWorksheet($sheet);
        }

        $blueRectanglePath2 = public_path('storage/uploads/fhr-images/Rectangle.png'); // Path to the blue rectangle image
        if (file_exists($blueRectanglePath2)) {
            $drawing = new Drawing();
            $drawing->setName('Blue Rectangle');
            $drawing->setDescription('A blue rectangle shape');
            $drawing->setPath($blueRectanglePath2);
            $drawing->setCoordinates($secondBox); // Position the shape at cell A2
            $drawing->setOffsetX(-5); // Move 10 pixels left
            $drawing->setResizeProportional(false);
            $drawing->setWidth(310); // Width of the rectangle (in pixels)
            $drawing->setHeight($cAndbCount); // Height of the rectangle (in pixels)
            $drawing->setWorksheet($sheet);
        }


        if (file_exists($blueRectanglePath3)) {
            $drawing = new Drawing();
            $drawing->setName('Blue Rectangle');
            $drawing->setDescription('A blue rectangle shape');
            $drawing->setPath($blueRectanglePath3);
            $drawing->setCoordinates($thirdBox); // Position the shape at cell A2
            $drawing->setOffsetX(-5); // Move 10 pixels left
            $drawing->setResizeProportional(false);
            $drawing->setWidth(310); // Width of the rectangle (in pixels)
            $drawing->setHeight($rampheight); // Height of the rectangle (in pixels)
            $drawing->setWorksheet($sheet);
        }
        if (isset($this->data['eic']) || isset($this->data['transit'])) {
            $secondblueRectanglePath1 = public_path('storage/uploads/fhr-images/blue_rectangle_full.png');
        } else {
            $secondblueRectanglePath1 = public_path('storage/uploads/fhr-images/Rectangle.png');
            $secondblueRectanglePath2 = public_path('storage/uploads/fhr-images/Rectangle.png');
            $secondblueRectanglePath3 = public_path('storage/uploads/fhr-images/Rectangle.png');
            $secondblueRectanglePath4 = public_path('storage/uploads/fhr-images/Rectangle.png');
            $secondblueRectanglePath5 = public_path('storage/uploads/fhr-images/BigRectangle.png');
        }
        if (file_exists($secondblueRectanglePath1)) {
            $drawing = new Drawing();
            $drawing->setName('Blue Rectangle');
            $drawing->setDescription('A blue rectangle shape');
            $drawing->setPath($secondblueRectanglePath1);
            $drawing->setCoordinates('G6'); // Position the shape at cell A2
            $drawing->setOffsetX(-10); // Move 10 pixels left
            $drawing->setResizeProportional(false);
            $drawing->setWidth(320);
            $drawing->setHeight(240);
            $drawing->setWorksheet($sheet);
        }
        if (file_exists($secondblueRectanglePath2)) {
            $drawing = new Drawing();
            $drawing->setName('Blue Rectangle');
            $drawing->setDescription('A blue rectangle shape');
            $drawing->setPath($secondblueRectanglePath2);
            $drawing->setCoordinates('G18'); // Position the shape at cell A2
            $drawing->setOffsetX(-10); // Move 10 pixels left
            $drawing->setResizeProportional(false);
            $drawing->setWidth(320);
            $drawing->setHeight($secondborderH);
            $drawing->setWorksheet($sheet);
        }
        if (file_exists($secondblueRectanglePath3)) {
            $drawing = new Drawing();
            $drawing->setName('Blue Rectangle');
            $drawing->setDescription('A blue rectangle shape');
            $drawing->setPath($secondblueRectanglePath3);
            $drawing->setCoordinates($secondBox2); // Position the shape at cell A2
            $drawing->setOffsetX(-10); // Move 10 pixels left
            $drawing->setResizeProportional(false);
            $drawing->setWidth(320);
            $drawing->setHeight($cAndbCount);
            $drawing->setWorksheet($sheet);
        }
        if (file_exists($secondblueRectanglePath4)) {
            $drawing = new Drawing();
            $drawing->setName('Blue Rectangle');
            $drawing->setDescription('A blue rectangle shape');
            $drawing->setPath($secondblueRectanglePath4);
            $drawing->setCoordinates($thirdBox2); // Position the shape at cell A2
            $drawing->setOffsetX(-10); // Move 10 pixels left
            $drawing->setResizeProportional(false);
            $drawing->setWidth(320);
            $drawing->setHeight($rampheight);
            $drawing->setWorksheet($sheet);
        }

        if (file_exists($secondblueRectanglePath5)) {
            $drawing = new Drawing();
            $drawing->setName('Blue Rectangle');
            $drawing->setDescription('A blue rectangle shape');
            $drawing->setPath($secondblueRectanglePath5);
            $drawing->setCoordinates($feedback); // Position the shape at cell A2
            $drawing->setOffsetX(-10); // Move 10 pixels left
            $drawing->setResizeProportional(false);
            $drawing->setWidth(660);
            $drawing->setHeight(660);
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
                $fields = [
                    'clearners_on_board',
                    'boarding_start_time',
                    'fueling_start',
                    'first_bag_loaded',
                    'first_bag_offloaded',
                    'catering_start',
                ];
                $checkinandBording = [
                    'ckin_open',
                    'ckin_closed',
                    'gate_open',
                    'crew_at_gate',
                    'boarding_start_time',
                    'pre_boarding_started',
                    'first_pax_on_board',
                    'last_pax_on_board',
                    'first_pax_boarding_at_gate',
                    'last_pax_boarding_at_gate',
                ];
                $pts = $this->data['pts'];

                $ptsStaff = collect($fields)
                    ->filter(fn($field) => !is_null($pts[$field] ?? null))
                    ->count();
                $cAndbCount = collect($checkinandBording)
                    ->filter(fn($key) => !is_null($pts[$key] ?? null))
                    ->count();
                $columns = [
                    'A' => 2,
                    'B' => 11,
                    'C' => 11,
                    'D' => 11,
                    'F' => 5,
                    'G' => 6,
                    'H' => 5,
                    'I' => 5,
                    'J' => 5,
                    'K' => 5,
                    'L' => 5,
                    'M' => 5,
                    'N' => 5,
                    'O' => 5,
                ];

                foreach ($columns as $col => $width) {
                    $event->sheet->getColumnDimension($col)->setWidth($width);
                }
                $rows = [
                    6 => 20,
                    7 => 20,
                    8 => 20,
                    9 => 16,
                    10 => 16,
                    11 => 20,
                    12 => 16,
                    13 => 16,
                    14 => 16,
                    15 => 16,
                    18 => 24,
                    19 => 16,
                    20 => 16,
                    21 => 16,
                    22 => 16,
                    26 => 16,
                    27 => 20,
                    30 => 16,
                    37 => 16,
                    38 => 16,
                    39 => 16,
                    40 => 16,
                    41 => 16,
                    42 => 16,
                    43 => 16,
                    44 => 20,
                    45 => 16,
                    46 => 16,
                    47 => 16,
                    48 => 16,
                ];
                if ($ptsStaff <= 3) {
                    $rows[25] = 16;
                }
                if($cAndbCount == 0){
                   $rows[33] = 20;
                }
                foreach ($rows as $row => $height) {
                    $event->sheet->getRowDimension($row)->setRowHeight($height);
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
