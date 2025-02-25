<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Illuminate\Contracts\View\View;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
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
    public function styles($sheet)
{
    $styleArray = [
        'borders' => [
            'outline' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['argb' => '000000'], // Black color for the border
            ],
        ],
    ];

    // Apply border around the range (box around the entire table)
    $sheet->getStyle('A4:D14')->applyFromArray($styleArray); 
}

    public function title(): string
    {
        return 'Flight Report';
    }
}
