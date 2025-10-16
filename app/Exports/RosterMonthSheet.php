<?php

namespace App\Exports;

use App\Models\HRM\Employee;
use App\Models\HRM\LeaveType;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Reader\Xml\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RosterMonthSheet implements FromCollection, WithTitle, WithHeadings, WithStyles, WithEvents
{
    /**
     * @return \Illuminate\Support\Collection
     */
    protected $request;
    protected $monthData;
    protected $leaveTypes;

    public function __construct($request, $monthData, $leaveTypes)
    {

        $this->request = $request;
        $this->monthData = $monthData;
        $this->leaveTypes = $leaveTypes;
    }



    public function collection()
    {
        $data = [];
        $count = 1;

        foreach ($this->monthData['reportData'] as $employeeData) {
            $row = [
                'No' => $count++,
                'Employee' => $employeeData['employee_name'],
                'Station' => $employeeData['station'],
                'Department' => $employeeData['department'],
                'Position' => $employeeData['position'],
            ];

            foreach ($this->monthData['periodData'] as $day) {
                $dateStr = $day['date'];
                $dateData = $employeeData['date_wise_data'][$dateStr] ?? null;
                $row[$day['day']] = $this->getDayStatus($dateData);
            }

            // Add summary columns
            // Log::info($employeeData);
            $row['Duties Hours'] = $employeeData['totals']['formatted_duty_time'];
            $row['Days Off'] = $employeeData['totals']['days_off'];
            $row['Not Available'] = $employeeData['totals']['total_not_available'];
            $row['Leaves'] = $employeeData['totals']['approved_leaves'];
            if ($this->request['status'] == 'approved-pending') {
                $row['Pending Leaves'] = $employeeData['totals']['pending_leaves'];
            }

            $data[] = $row;
        }

        return  collect($data);
    }



    protected function getDayStatus($dateData)
    {
        if (!$dateData) return '';

        if ($dateData['is_day_off'] && $dateData['is_holiday']) {
            return 'Public Holiday';
        }

        if ($dateData['is_day_off']) {
            return 'Day Off';
        }

        if ($dateData['is_not_available'] || $dateData['is_partial_available']) {
            return 'Not Available';
        }

        if ($dateData['leave']) {
            $leaveType = $this->leaveTypes[$dateData['leave']['type']] ?? null;
            $status = strtolower($dateData['leave']['status']) == 'pending' ? ' (Pending)' : '';
            return ($leaveType ? $leaveType->title : 'Leave') . $status;
        }

        if ($dateData['has_duty']) {
            $formattedDutyHours = $this->formatDutyTime($dateData['total_hours']);
            return $dateData['duties']['start'] . '-' . $dateData['duties']['end'] . ' / ' . $formattedDutyHours;
        }

        return 'Unassigned';
    }

    protected function formatDutyTime($hours)
    {
        $dutyHours = floor($hours);
        $dutyMinutes = round(($hours - $dutyHours) * 60);
        return ($dutyHours ? $dutyHours . ' h ' : '') . ($dutyMinutes ? $dutyMinutes . ' min' : '');
    }

    public function headings(): array
    {
        $headings = [
            'No',
            'Employee',
            'Station',
            'Department',
            'Position'
        ];

        foreach ($this->monthData['periodData'] as $day) {
            $headings[] = Carbon::parse($day['date'])->format('D-d');
        }

        $headings[] = 'Duties Hours';
        $headings[] = 'Days Off';
        $headings[] = 'Not Available';
        $headings[] = 'Leaves';

        if ($this->request['status'] == 'approved-pending') {
            $headings[] = 'Pending Leaves';
        }

        return $headings;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'alignment' => ['horizontal' => 'center']],

            // 2 => ['font' => ['bold' => true], 'alignment' => ['horizontal' => 'center']],

            'A2:Z1000' => [
                'alignment' => [
                    'horizontal' => 'center',
                    'vertical' => 'center',
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $this->applyConditionalFormatting($event);

                $columns = [
                    'B' => 40,
                    'C' => 15,
                    'D' => 20,
                    'E' => 25,
                    'F' => 20,
                    'G' => 20,
                    'H' => 20,
                    'I' => 20,
                    'J' => 20,
                    'K' => 20,
                    'L' => 20,
                    'M' => 20,
                    'N' => 20,
                    'O' => 20,
                    'P' => 20,
                    'Q' => 20,
                    'R' => 20,
                    'S' => 20,
                    'T' => 20,
                    'U' => 20,
                    'V' => 20,
                    'W' => 20,
                    'X' => 20,
                    'Y' => 20,
                    'Z' => 20,
                    'AA' => 20,
                    'AB' => 20,
                    'AC' => 20,
                    'AD' => 20,
                    'AE' => 20,
                    'AF' => 20,
                    'AG' => 20,
                    'AH' => 20,
                    'AI' => 20,
                    'AJ' => 20,
                    'AK' => 15,
                    
                ];


                foreach ($columns as $col => $width) {
                    $event->sheet->getColumnDimension($col)->setWidth($width);
                }
                
            }
        ];
    }

    protected function applyConditionalFormatting(AfterSheet $event)
    {
        $sheet = $event->sheet->getDelegate();
        $data = $this->collection()->toArray();
        $rowCount = count($data);

        // Get the first and last column for days (after static columns)
        $startCol = 'F';
        // Calculate last column letter based on headings count
        $headingsCount = count($this->headings());
        $endCol = 'AJ';

        $cellRange = $startCol . '2:' . $endCol . ($rowCount + 1);

        $allConditionals = [];

        // 1. Rule for "Day Off"
        $dayOffConditional = new Conditional();
        $dayOffConditional->setConditionType(Conditional::CONDITION_EXPRESSION);
        $dayOffConditional->setConditions(['NOT(ISERROR(SEARCH("Day Off",F2)))']);
        $dayOffConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID);
        $dayOffConditional->getStyle()->getFill()->getStartColor()->setRGB('F0A640');
        $allConditionals[] = $dayOffConditional;

        // 1. Rule for "Public Holiday"
        $dayOffConditional = new Conditional();
        $dayOffConditional->setConditionType(Conditional::CONDITION_EXPRESSION);
        $dayOffConditional->setConditions(['NOT(ISERROR(SEARCH("Public Holiday",F2)))']);
        $dayOffConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID);
        $dayOffConditional->getStyle()->getFill()->getStartColor()->setRGB('F0A640');
        $allConditionals[] = $dayOffConditional;

        // 1. Rule for "Not Available"
        $notAvailableConditional = new Conditional();
        $notAvailableConditional->setConditionType(Conditional::CONDITION_EXPRESSION);
        $notAvailableConditional->setConditions(['NOT(ISERROR(SEARCH("Not Available",F2)))']);
        $notAvailableConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID);
        $notAvailableConditional->getStyle()->getFill()->getStartColor()->setRGB('FFC700');
        $allConditionals[] = $notAvailableConditional;

        // 2. Rule for "Pending" status
        $pendingLeaveConditional = new Conditional();
        $pendingLeaveConditional->setConditionType(Conditional::CONDITION_EXPRESSION);
        $pendingLeaveConditional->setConditions(['NOT(ISERROR(SEARCH("(Pending)",F2)))']);
        $pendingLeaveConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID);
        $pendingLeaveConditional->getStyle()->getFill()->getStartColor()->setRGB('FF0000');
        $allConditionals[] = $pendingLeaveConditional;

        // 3. Dynamic rules for each specific leave type
        foreach ($this->leaveTypes as $leaveType) {
            $leaveConditional = new Conditional();
            $leaveConditional->setConditionType(Conditional::CONDITION_EXPRESSION);
            $formula = 'NOT(ISERROR(SEARCH("' . $leaveType->title . '",F2)))';
            $leaveConditional->setConditions([$formula]);
            $color = str_replace('#', '', $leaveType->color ?? '0088FF');
            $leaveConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID);
            $leaveConditional->getStyle()->getFill()->getStartColor()->setRGB($color);
            $allConditionals[] = $leaveConditional;
        }

        // Apply all conditional formatting rules to the range
        $sheet->getStyle($cellRange)->setConditionalStyles($allConditionals);
    }

    // public function registerEvents(): array
    // {
    //     return [
    //         AfterSheet::class => function (AfterSheet $event) {
    //             $this->applyConditionalFormatting($event);
    //         }
    //     ];
    // }

    // protected function applyConditionalFormatting(AfterSheet $event)
    // {
    //     $sheet = $event->sheet->getDelegate();
    //     $data = $this->collection()->toArray();
    //     $rowCount = count($data);

    //     for ($row = 2; $row <= $rowCount + 1; $row++) {
    //         for ($col = 'F'; $col <= 'Z'; $col++) {
    //             $cell = $sheet->getCell($col . $row);
    //             $value = $cell->getValue();

    //             if (str_contains($value, 'Day Off')) {
    //                 $this->applyCellColor($cell, 'F0A640');
    //             } elseif (str_contains($value, 'Leave')) {
    //                 $this->colorLeaveCell($cell, $value);
    //             }
    //         }
    //     }
    // }

    // protected function colorLeaveCell($cell, $value)
    // {
    //     $leaveTypeName = trim(str_replace(['(Pending)'], '', $value));
    //     $leaveType = $this->leaveTypes->firstWhere('title', $leaveTypeName);

    //     $color = $leaveType->color ?? '0088FF';
    //     if (str_contains($value, '(Pending)')) {
    //         $color = 'FF0000';
    //     }

    //     $this->applyCellColor($cell, $color);
    // }

    // protected function applyCellColor($cell, $color)
    // {
    //     $cell->getStyle()
    //         ->getFill()
    //         ->setFillType(Fill::FILL_SOLID)
    //         ->getStartColor()
    //         ->setRGB(str_replace('#', '', $color));
    // }






    public function title(): string
    {
        return Carbon::parse($this->monthData['start'])->format('M-Y');
    }

    public function __destruct()
    {
        while (ob_get_level() > 0) ob_end_clean();
        if (class_exists('\Debugbar')) \Debugbar::enable();
    }
}
