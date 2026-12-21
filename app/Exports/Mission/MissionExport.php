<?php

namespace App\Exports\Mission;

use App\Models\Content\Ministry;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Illuminate\Http\Request;
use OpenSpout\Common\Entity\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Illuminate\Support\Facades\File;

class MissionExport
{
    protected $data;
    protected $ministryId;
    protected $startDate;
    protected $endDate;
    public function __construct($data, $ministryId, $startDate = null, $endDate = null)
    {
        $this->data = $data;
        $this->ministryId = $ministryId;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function export(Request $request)
    {
        $params = $request->params;
        $id = decode_params($params);

        $templatePath = storage_path('app/excel/template/template_mission.xlsx');
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();

        $khmerMonths = ['មករា', 'កុម្ភៈ', 'មីនា', 'មេសា', 'ឧសភា', 'មិថុនា', 'កក្កដា', 'សីហា', 'កញ្ញា', 'តុលា', 'វិច្ឆិកា', 'ធ្នូ'];
        $currentMonth = $khmerMonths[date('n') - 1];
        $khmerNumbers = ['0' => '០', '1' => '១', '2' => '២', '3' => '៣', '4' => '៤', '5' => '៥', '6' => '៦', '7' => '៧', '8' => '៨', '9' => '៩'];
        $currentYear = strtr(date('Y'), $khmerNumbers);

        $programHeaderStyle = [
            'font' => [
                'bold' => true,
                'size' => 9,
                'name' => 'Khmer OS Siemreap',
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'FFD9E1F2',
                ],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => [
                        'argb' => 'FF000000',
                    ],
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
        ];

        $programTotalStyle = [
            'font' => [
                'bold' => true,
                'size' => 9,

            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'FFBDD7EE',
                ],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => [
                        'argb' => 'FF000000',
                    ],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];

        $missionTotalStyle = [
            'font' => [
                'bold' => true,
                'size' => 9,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'FFE2F0D9',
                ],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => [
                        'argb' => 'FF000000',
                    ],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];

        $grandTotalStyle = [
            'font' => [
                'bold' => true,
                'size' => 9,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'FFFFE699',
                ],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => [
                        'argb' => 'FF000000',
                    ],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];

        // Font A:J
        $sheet->getStyle('A:J')
            ->getFont()
            ->setName('Khmer OS Siemreap')
            ->setSize(9);

        // Alignment A:U
        $sheet->getStyle('A:U')
            ->getAlignment()
            ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
            ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
            ->setWrapText(true);

        $row = 5;
        $data = $this->data;

        $ministry = Ministry::where('id', $id)->first();

        $missionNumber = 1;

        /*
    |--------------------------------------------------------------------------
    | Grand Total Initialization
    |--------------------------------------------------------------------------
    */
        $grandTotal = [
            'travel_allowance' => 0,
            'pocket_money' => 0,
            'total_pocket_money' => 0,
            'meal_money' => 0,
            'total_meal_money' => 0,
            'accommodation_money' => 0,
            'total_accommodation_money' => 0,
            'total' => 0,
        ];

        /*
    |--------------------------------------------------------------------------
    | Group missions by Program / Sub-program / Cluster
    |--------------------------------------------------------------------------
    */
        $groupedByProgram = $data->groupBy(function ($employees) {
            $first = $employees->first();

            return ($first->program_no ?? '_') . '-'
                . ($first->program_sub_no ?? '_') . '-'
                . ($first->cluster_no ?? '_');
        });
        $toRoman = function (int $num): string {
            $map = [
                'M'  => 1000,
                'CM' => 900,
                'D'  => 500,
                'CD' => 400,
                'C'  => 100,
                'XC' => 90,
                'L'  => 50,
                'XL' => 40,
                'X'  => 10,
                'IX' => 9,
                'V'  => 5,
                'IV' => 4,
                'I'  => 1,
            ];
            $result = '';
            foreach ($map as $roman => $value) {
                while ($num >= $value) {
                    $result .= $roman;
                    $num -= $value;
                }
            }
            return $result;
        };

        $groupIndex = 1;
        foreach ($groupedByProgram as $programKey => $missionsInGroup) {

            $firstMission = $missionsInGroup->first()->first();

            $programNo    = $firstMission->program_no ?? '_';
            $programSubNo = $firstMission->program_sub_no ?? '_';
            $clusterNo    = $firstMission->cluster_no ?? '_';

            $roman = $toRoman($groupIndex);
            /*
        |--------------------------------------------------------------------------
        | Program Group Total Initialization
        |--------------------------------------------------------------------------
        */
            $groupTotal = [
                'travel_allowance' => 0,
                'pocket_money' => 0,
                'total_pocket_money' => 0,
                'meal_money' => 0,
                'total_meal_money' => 0,
                'accommodation_money' => 0,
                'total_accommodation_money' => 0,
                'total' => 0,
            ];

            /*
        |--------------------------------------------------------------------------
        | Program Group Header Row
        |--------------------------------------------------------------------------
        */
            $sheet->mergeCells('A' . $row . ':U' . $row);
            $sheet->setCellValue(
                'A' . $row,
                $roman . '. សម្រាប់កម្មវិធីទី ' . strtr(ltrim($programNo, '0'), $khmerNumbers)
                    . ' អនុកម្មវិធីទី ' . strtr(ltrim($programSubNo, '0'), $khmerNumbers)
                    . ' ចង្កោមសកម្មភាពទី ' . strtr(ltrim($clusterNo, '0'), $khmerNumbers)
            );
            $sheet->getStyle('A' . $row . ':U' . $row)->applyFromArray($programHeaderStyle);
            $sheet->getRowDimension($row)->setRowHeight(22);

            $row++;
            $groupIndex++;
            /*
        |--------------------------------------------------------------------------
        | Missions inside this Program Group
        |--------------------------------------------------------------------------
        */
            foreach ($missionsInGroup as $missionId => $employees) {

                $mission = $employees->first();
                $missionStartRow = $row;
                $employeeIndex = 1;

                foreach ($employees as $employee) {

                    // Skip if no employee
                    if (!$employee->employee_id) {
                        continue;
                    }

                    $index = $missionNumber . '.' . $employeeIndex;

                    $sheet->setCellValue("A{$row}", $index);
                    $sheet->setCellValue("B{$row}", ($employee->employee_title ?? '') . ' ' . ($employee->name_kh ?? '-'));
                    $sheet->setCellValue("C{$row}", $employee->position_name ?? '-');
                    $sheet->setCellValue("D{$row}", $employee->level_name ?? '-');

                    // Mission information
                    $sheet->setCellValue("E{$row}", $employee->legal_number ?? '-');
                    $sheet->setCellValue(
                        "F{$row}",
                        !empty($employee->legal_date)
                            ? Carbon::parse($employee->legal_date)->format('d-M-y')
                            : '-'
                    );
                    $sheet->setCellValue("G{$row}", $employee->description ?? '-');
                    $sheet->setCellValue("H{$row}", $employee->province_name ?? '-');

                    $sheet->setCellValue(
                        "I{$row}",
                        !empty($employee->start_date)
                            ? Carbon::parse($employee->start_date)->format('d-M-y')
                            : '-'
                    );

                    $sheet->setCellValue(
                        "J{$row}",
                        !empty($employee->end_date)
                            ? Carbon::parse($employee->end_date)->format('d-M-y')
                            : '-'
                    );

                    $sheet->setCellValue("K{$row}", $employee->days_count ?? '-');
                    $sheet->setCellValue("L{$row}", $employee->nights_count ?? '-');

                    $sheet->setCellValue(
                        "M{$row}",
                        number_format(($employee->travel_allowance ?? 0) + ($employee->unexpected_budget ?? 0))
                    );

                    $sheet->setCellValue("N{$row}", number_format($employee->pocket_money ?? 0));
                    $sheet->setCellValue("O{$row}", number_format($employee->total_pocket_money ?? 0));
                    $sheet->setCellValue("P{$row}", number_format($employee->meal_money ?? 0));
                    $sheet->setCellValue("Q{$row}", number_format($employee->total_meal_money ?? 0));
                    $sheet->setCellValue("R{$row}", number_format($employee->accommodation_money ?? 0));
                    $sheet->setCellValue("S{$row}", number_format($employee->total_accommodation_money ?? 0));
                    $sheet->setCellValue("T{$row}", '');
                    $sheet->setCellValue("U{$row}", number_format($employee->total ?? 0));

                    $row++;
                    $employeeIndex++;
                }

                $missionEndRow = $row - 1;
                if ($missionEndRow > $missionStartRow) {
                    $sheet->mergeCells("E{$missionStartRow}:E{$missionEndRow}");
                    $sheet->mergeCells("F{$missionStartRow}:F{$missionEndRow}");
                    $sheet->mergeCells("G{$missionStartRow}:G{$missionEndRow}");
                    $sheet->mergeCells("H{$missionStartRow}:H{$missionEndRow}");

                    $sheet->getStyle("E{$missionStartRow}:H{$missionEndRow}")
                        ->getAlignment()
                        ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                        ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
                        ->setWrapText(true);
                }

                /*
            |--------------------------------------------------------------------------
            | Mission Total
            |--------------------------------------------------------------------------
            */
                $missionTravel_allowance = $employees->sum(function ($employee) {
                    return (float) (($employee->travel_allowance ?? 0) + ($employee->unexpected_budget ?? 0));
                });

                $missionPocket_money = $employees->sum(function ($employee) {
                    return (float) ($employee->pocket_money ?? 0);
                });

                $missionTotal_pocket_money = $employees->sum(function ($employee) {
                    return (float) ($employee->total_pocket_money ?? 0);
                });

                $missionMeal_money = $employees->sum(function ($employee) {
                    return (float) ($employee->meal_money ?? 0);
                });

                $missionTotal_meal_money = $employees->sum(function ($employee) {
                    return (float) ($employee->total_meal_money ?? 0);
                });

                $missionAccommodation_money = $employees->sum(function ($employee) {
                    return (float) ($employee->accommodation_money ?? 0);
                });

                $missionTotal_accommodation_money = $employees->sum(function ($employee) {
                    return (float) ($employee->total_accommodation_money ?? 0);
                });

                $missionTotal = $employees->sum(function ($employee) {
                    return (float) ($employee->total ?? 0);
                });

                $sheet->mergeCells("A{$row}:L{$row}");
                $sheet->setCellValue("A{$row}", 'សរុបរួម');

                $sheet->getStyle("A{$row}:L{$row}")
                    ->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                    ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

                $sheet->setCellValue("M{$row}", number_format($missionTravel_allowance));
                $sheet->setCellValue("N{$row}", number_format($missionPocket_money));
                $sheet->setCellValue("O{$row}", number_format($missionTotal_pocket_money));
                $sheet->setCellValue("P{$row}", number_format($missionMeal_money));
                $sheet->setCellValue("Q{$row}", number_format($missionTotal_meal_money));
                $sheet->setCellValue("R{$row}", number_format($missionAccommodation_money));
                $sheet->setCellValue("S{$row}", number_format($missionTotal_accommodation_money));
                $sheet->setCellValue("T{$row}", '');
                $sheet->setCellValue("U{$row}", number_format($missionTotal));

                $sheet->getStyle("A{$row}:U{$row}")
                    ->applyFromArray($missionTotalStyle);

                $row++;
                $missionNumber++;

                /*
            |--------------------------------------------------------------------------
            | Accumulate Program Group Total
            |--------------------------------------------------------------------------
            */
                $groupTotal['travel_allowance'] += $missionTravel_allowance;
                $groupTotal['total_pocket_money'] += $missionTotal_pocket_money;
                $groupTotal['total_meal_money'] += $missionTotal_meal_money;
                $groupTotal['total_accommodation_money'] += $missionTotal_accommodation_money;
                $groupTotal['total'] += $missionTotal;

                /*
            |--------------------------------------------------------------------------
            | Accumulate Grand Total
            |--------------------------------------------------------------------------
            */
                $grandTotal['travel_allowance'] += $missionTravel_allowance;
                $grandTotal['pocket_money'] += $missionPocket_money;
                $grandTotal['total_pocket_money'] += $missionTotal_pocket_money;
                $grandTotal['meal_money'] += $missionMeal_money;
                $grandTotal['total_meal_money'] += $missionTotal_meal_money;
                $grandTotal['accommodation_money'] += $missionAccommodation_money;
                $grandTotal['total_accommodation_money'] += $missionTotal_accommodation_money;
                $grandTotal['total'] += $missionTotal;
            }

            /*
        |--------------------------------------------------------------------------
        | Program Group Total Row
        |--------------------------------------------------------------------------
        */
            $sheet->mergeCells("A{$row}:L{$row}");
            $sheet->setCellValue(
                "A{$row}",
                " សរុប {$roman}"
            );

            $sheet->getStyle("A{$row}:L{$row}")
                ->getAlignment()
                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            $sheet->setCellValue("M{$row}", number_format($groupTotal['travel_allowance']));
            $sheet->setCellValue("N{$row}", ' ');
            $sheet->setCellValue("O{$row}", number_format($groupTotal['total_pocket_money']));
            $sheet->setCellValue("P{$row}", ' ');
            $sheet->setCellValue("Q{$row}", number_format($groupTotal['total_meal_money']));
            $sheet->setCellValue("R{$row}", ' ');
            $sheet->setCellValue("S{$row}", number_format($groupTotal['total_accommodation_money']));
            $sheet->setCellValue("T{$row}", '');
            $sheet->setCellValue("U{$row}", number_format($groupTotal['total']));

            $sheet->getStyle("A{$row}:U{$row}")
                ->applyFromArray($programTotalStyle);

            $sheet->getRowDimension($row)->setRowHeight(22);

            $row++;
        }

        /*
    |--------------------------------------------------------------------------
    | Grand Total - All Missions
    |--------------------------------------------------------------------------
    */
        $sheet->mergeCells("A{$row}:L{$row}");
        $sheet->setCellValue("A{$row}", 'សរុបចុងក្រោយ');

        $sheet->getStyle("A{$row}:L{$row}")
            ->getAlignment()
            ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
            ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->setCellValue("M{$row}", number_format($grandTotal['travel_allowance']));
        $sheet->setCellValue("N{$row}", number_format($grandTotal['pocket_money']));
        $sheet->setCellValue("O{$row}", number_format($grandTotal['total_pocket_money']));
        $sheet->setCellValue("P{$row}", number_format($grandTotal['meal_money']));
        $sheet->setCellValue("Q{$row}", number_format($grandTotal['total_meal_money']));
        $sheet->setCellValue("R{$row}", number_format($grandTotal['accommodation_money']));
        $sheet->setCellValue("S{$row}", number_format($grandTotal['total_accommodation_money']));
        $sheet->setCellValue("T{$row}", '');
        $sheet->setCellValue("U{$row}", number_format($grandTotal['total']));

        $sheet->getStyle("A{$row}:U{$row}")
            ->applyFromArray($grandTotalStyle);

        $sheet->getStyle("A{$row}:U{$row}")
            ->getFont()
            ->setBold(true);

        $sheet->getRowDimension($row)->setRowHeight(25);

        $row++;

        $exportDirectory = storage_path('app/excel/export');

        if (!File::exists($exportDirectory)) {
            File::makeDirectory($exportDirectory, 0755, true);
        }

        $fileName = 'mission.xlsx';
        $outputPath = $exportDirectory . '/' . $fileName;

        $writer = new Xlsx($spreadsheet);
        $writer->save($outputPath);

        return response()->download(
            $outputPath,
            $fileName,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]
        );
    }
}
