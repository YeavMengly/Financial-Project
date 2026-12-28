<?php

namespace App\Exports\Revenue;

use App\Models\Content\Account;
use App\Models\Content\AccountSub;
use App\Models\Content\Ministry;
use App\Models\Content\Chapter;
use App\Models\Content\Type;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class IncentiveBonusCalculationExport
{
    protected $data;
    // protected $ministryId;
    protected $startDate;
    protected $endDate;

    public function __construct($data, $startDate = null, $endDate = null)
    {
        $this->data = $data;
        // $this->ministryId = $ministryId;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function export(Request $request)
    {
        // $id = $this->ministryId;
        $hasDateRange = !empty($this->startDate) && !empty($this->endDate);

        // Load ministry first so we can get its fiscal year (e.g., 2027)
        // $ministry = Ministry::where('id', $id)->first();
        // $ministryYear = $ministry?->year ?? date('Y'); // adjust 'year' if your column is named differently

        $templatePath = storage_path('app/excel/template/template_reward.xlsx');
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();

        $khmerMonths = ['មករា', 'កុម្ភៈ', 'មីនា', 'មេសា', 'ឧសភា', 'មិថុនា', 'កក្កដា', 'សីហា', 'កញ្ញា', 'តុលា', 'វិច្ឆិកា', 'ធ្នូ'];
        $currentMonth = $khmerMonths[date('n') - 1];
        $khmerNumbers = ['0' => '០', '1' => '១', '2' => '២', '3' => '៣', '4' => '៤', '5' => '៥', '6' => '៦', '7' => '៧', '8' => '៨', '9' => '៩'];
        // $displayYear = strtr((string) $ministryYear, $khmerNumbers);

        // if ($hasDateRange) {
        //     $start = strtotime($this->startDate);
        //     $end = strtotime($this->endDate);

        //     $startDay = strtr(date('d', $start), $khmerNumbers);
        //     $startMonth = $khmerMonths[date('n', $start) - 1];
        //     $startYear = strtr(date('Y', $start), $khmerNumbers);

        //     $endDay = strtr(date('d', $end), $khmerNumbers);
        //     $endMonth = $khmerMonths[date('n', $end) - 1];
        //     $endYear = strtr(date('Y', $end), $khmerNumbers);

        //     $dateRangeText = "ចាប់ពីថ្ងៃទី {$startDay} ខែ {$startMonth} ឆ្នាំ {$startYear} ដល់ថ្ងៃទី {$endDay} ខែ {$endMonth} ឆ្នាំ {$endYear}";
        // } else {
        //     $dateRangeText = "ប្រចាំ ខែ {$currentMonth} ឆ្នាំ {$displayYear}";
        // }

        // $row = 17;
        // $sheet->getStyle("A{$row}:R{$row}")->applyFromArray([
        //     'font' => [
        //         'bold' => true,
        //         'color' => ['rgb' => '000000'],
        //         'size' => 12,
        //     ],
        //     'alignment' => [
        //         'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        //         'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        //     ],
        //     'borders' => [
        //         'allBorders' => [
        //             'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        //             'color' => ['rgb' => '000000'],
        //         ],
        //     ],
        // ]);

        // $sheet->setCellValue("A{$row}", $dateRangeText);
        // $sheet->mergeCells("A{$row}:R{$row}");

        $chapterId    = $this->data->pluck('chapter_id')->filter()->unique();
        $accountId    = $this->data->pluck('account_id')->filter()->unique();
        $accountSubId = $this->data->pluck('account_sub_id')->filter()->unique();

        // Load all types dynamically ordered with Current Expenditure (code != 4) first and Capital (code = 4) last
        $allTypes     = Type::orderByRaw('CASE WHEN code = 4 THEN 999 ELSE code END ASC')->get();
        $typeMap      = $allTypes->keyBy('id');
        $typeOrderMap = $allTypes->pluck('id')->flip();

        // Build dynamic label for ក្រុមទី១ from whatever current types exist in the DB
        $currentTypeCodes = $allTypes
            ->where('code', '!=', 4)
            ->pluck('code')
            ->map(fn($c) => 'ប្រ.' . strtr((string) $c, $khmerNumbers))
            ->implode('+');

        $chapterMap = Chapter::whereIn('no', $chapterId)
            ->get()
            ->keyBy('no');

        $accountMap = Account::whereIn('no', $accountId)
            ->get()
            ->keyBy('no');

        $accountSubMap = AccountSub::whereIn('no', $accountSubId)
            ->get()
            ->keyBy('no');

        // Group hierarchy: type_id (ordered by types.code) -> chapter_id -> account_id -> account_sub_id
        $grouped = $this->data
            ->sortBy(function ($item) use ($typeOrderMap) {
                $rank = $typeOrderMap->get($item->type_id, 999);
                return sprintf('%03d-%s-%s-%s-%s', $rank, $item->chapter_id, $item->account_id, $item->account_sub_id, $item->begin_no);
            })
            ->groupBy('type_id')
            ->map(function ($typeGroup) {
                return $typeGroup->groupBy('chapter_id')
                    ->map(function ($chapterGroup) {
                        return $chapterGroup->groupBy('account_id')
                            ->map(function ($accountGroup) {
                                return $accountGroup->groupBy('account_sub_id');
                            });
                    });
            });

        // Summary accumulators matching template header rows (Rows 14, 15, 16)
        $grandTotals   = $this->initTotals(); // Row 14: សរុបរួមចំណាយថវិកា (ក+ខ)
        $currentTotals = $this->initTotals(); // Row 15 & 16: ក-សរុបចំណាយចរន្ត / ក្រុមទី១
        $capitalTotals = $this->initTotals(); // ខ-ចំណាយមូលធន (ប្រ.៤ -> types.code = 4)

        // Start dynamic Type loop at row 17 (right below rows 14, 15, 16)
        $row = 15;
        $capitalHeaderRow = null;

        foreach ($grouped as $typeId => $chapters) {
            $type = $typeMap->get($typeId);
            $typeTotals = $this->initTotals();

            // Insert ខ-ចំណាយមូលធន header row right before ប្រភេទ៤ (types.code = 4)
            if ((int) ($type?->code ?? 0) === 4 && $capitalHeaderRow === null) {
                $capitalHeaderRow = $row;
                $sheet->mergeCells("A{$capitalHeaderRow}:D{$capitalHeaderRow}");
                $sheet->setCellValue("A{$capitalHeaderRow}", 'ខ-ចំណាយមូលធន');
                $sheet->getStyle("A{$capitalHeaderRow}:T{$capitalHeaderRow}")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'name' => 'Khmer OS Battambang',
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'D9E1F2'],
                    ],
                    'alignment' => [
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]);
                $row++;
            }

            $typeRow = $row;
            $typeLabel = $type
                ? "{$type->number_type}: {$type->name}"
                : "សរុបចំណូលមិនមែនសារពើពន្ធ (ជំពូក 73 និង 74) {$typeId}";

            $sheet->mergeCells("A{$typeRow}:D{$typeRow}");
            $sheet->setCellValue("A{$typeRow}", $typeLabel);
            $sheet->getStyle("A{$typeRow}:R{$typeRow}")->applyFromArray([
                'font' => [
                    'bold' => true,
                    'name' => 'Khmer OS Battambang',
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'D9E1F2'],
                ],
                'alignment' => [
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);
            $row++;

            foreach ($chapters as $chapterNo => $accounts) {
                $chapter = $chapterMap->get($chapterNo);
                $chapterTotals = $this->initTotals();

                $chapterRow = $row;
                $sheet->setCellValue("A{$chapterRow}", $chapterNo);
                $sheet->setCellValue("D{$chapterRow}", $chapter?->name);
                $row++;

                foreach ($accounts as $accountNo => $subAccounts) {
                    $account = $accountMap->get($accountNo);
                    $accountTotals = $this->initTotals();

                    $accountRow = $row;
                    $sheet->setCellValue("B{$accountRow}", $accountNo);
                    $sheet->setCellValue("D{$accountRow}", $account?->name);
                    $row++;

                    foreach ($subAccounts as $accountSubNo => $items) {
                        $accountSub = $accountSubMap->get($accountSubNo);
                        $subTotals = $this->initTotals();

                        $subRow = $row;
                        $sheet->setCellValue("C{$subRow}", $accountSubNo);
                        $sheet->setCellValue("D{$subRow}", $accountSub?->name);
                        $row++;

                        foreach ($items as $item) {
                            $sheet->setCellValue("D{$row}", $item->service_name);
                            $sheet->setCellValue("E{$row}", number_format((float) $item->total_paid, 0, '.', ','));
                            $sheet->setCellValue("F{$row}", $item->total_national);
                            $sheet->setCellValue("G{$row}", $item->percentage_national . '%');

                            $sheet->setCellValue("H{$row}", $item->total_mlvt + $item->total_pfm + $item->total_mef + $item->total_interior);

                            $sheet->setCellValue("I{$row}", $item->total_mlvt + $item->total_pfm);
                            $sheet->setCellValue("J{$row}", $item->percentage_mlvt + $item->percentage_pfm . '%');

                            $sheet->setCellValue("K{$row}", $item->total_mlvt);
                            $sheet->setCellValue("L{$row}", $item->percentage_mlvt . '%');

                            $sheet->setCellValue("M{$row}", $item->total_pfm);
                            $sheet->setCellValue("N{$row}", $item->percentage_pfm . '%');

                            $sheet->setCellValue("O{$row}", $item->total_mef);
                            $sheet->setCellValue("P{$row}", $item->percentage_mef . '%');

                            $sheet->setCellValue("Q{$row}", $item->total_interior);
                            $sheet->setCellValue("R{$row}", $item->percentage_interior . '%');

                            $values = [
                                'total_paid' => (float) $item->total_paid,

                                'total_reward' =>
                                (float) $item->total_mlvt
                                    + (float) $item->total_pfm
                                    + (float) $item->total_interior
                                    + (float) $item->total_mef,

                                'total_national' => (float) $item->total_national,

                                'total_mlvt_pfm' =>
                                (float) $item->total_mlvt
                                    + (float) $item->total_pfm,

                                'total_mlvt' => (float) $item->total_mlvt,
                                'total_pfm' => (float) $item->total_pfm,
                                'total_interior' => (float) $item->total_interior,
                                'total_mef' => (float) $item->total_mef,

                                'percentage_national' => (float) $item->percentage_national,
                                'percentage_mlvt' => (float) $item->percentage_mlvt,
                                'percentage_pfm' => (float) $item->percentage_pfm,
                                'percentage_interior' => (float) $item->percentage_interior,
                                'percentage_mef' => (float) $item->percentage_mef,
                            ];

                            $this->addToTotals($subTotals, $values);
                            $this->addToTotals($accountTotals, $values);
                            $this->addToTotals($chapterTotals, $values);
                            $this->addToTotals($typeTotals, $values);
                            $this->addToTotals($grandTotals, $values);

                            if ((int) ($type?->code ?? 0) === 4) {
                                $this->addToTotals($capitalTotals, $values);
                            } else {
                                $this->addToTotals($currentTotals, $values);
                            }

                            $row++;
                        }

                        // $this->finalizePercentages($subTotals);
                        $this->writeTotalsRow($sheet, $subRow, $subTotals);
                        // $sheet->getStyle("S{$subRow}:T{$subRow}")->getNumberFormat()->setFormatCode('0.00"%"');
                    }

                    // $this->finalizePercentages($accountTotals);
                    $this->writeTotalsRow($sheet, $accountRow, $accountTotals);
                    // $sheet->getStyle("S{$accountRow}:T{$accountRow}")->getNumberFormat()->setFormatCode('0.00"%"');
                }

                // $this->finalizePercentages($chapterTotals);
                $this->writeTotalsRow($sheet, $chapterRow, $chapterTotals);
                // $sheet->getStyle("S{$chapterRow}:T{$chapterRow}")->getNumberFormat()->setFormatCode('0.00"%"');
            }

            // Write each Type's total onto its header row (e.g., ប្រភេទ១: បន្ទុកបុគ្គលិក)
            // $this->finalizePercentages($typeTotals);
            $this->writeTotalsRow($sheet, $typeRow, $typeTotals);
            // $sheet->getStyle("S{$typeRow}:T{$typeRow}")->getNumberFormat()->setFormatCode('0.00"%"');
        }

        // Write ខ-ចំណាយមូលធន total row if any Capital Expenditure rows exist
        if ($capitalHeaderRow !== null) {
            // $this->finalizePercentages($capitalTotals);
            $this->writeTotalsRow($sheet, $capitalHeaderRow, $capitalTotals);
            // $sheet->getStyle("S{$capitalHeaderRow}:T{$capitalHeaderRow}")->getNumberFormat()->setFormatCode('0.00"%"');
        }

        // Write top summary header rows (Rows 14, 15, 16) AFTER the loop finishes calculating totals
        // $this->finalizePercentages($grandTotals);
        // $this->finalizePercentages($currentTotals);

        // $summaryHeaders = [
        //     14 => [
        //         'label'  => 'សរុបរួមចំណាយថវិកា (ក+ខ)',
        //         'totals' => $grandTotals,
        //         'fill'   => 'FCE4D6',
        //     ],
        //     15 => [
        //         'label'  => 'ក-សរុបចំណាយចរន្ត (ក្រុមទី១+ក្រុមទី២)',
        //         'totals' => $currentTotals,
        //         'fill'   => 'D9E1F2',
        //     ],
        //     16 => [
        //         'label'  => "ក្រុមទី១: ចំណាយចរន្ត ({$currentTypeCodes})",
        //         'totals' => $currentTotals,
        //         'fill'   => 'D9E1F2',
        //     ],
        // ];

        // foreach ($summaryHeaders as $summaryRow => $info) {
        //     $sheet->mergeCells("A{$summaryRow}:E{$summaryRow}");
        //     $sheet->setCellValue("A{$summaryRow}", $info['label']);
        //     $sheet->getStyle("A{$summaryRow}:T{$summaryRow}")->applyFromArray([
        //         'font' => [
        //             'bold' => true,
        //             'name' => 'Khmer OS Battambang',
        //         ],
        //         'fill' => [
        //             'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
        //             'startColor' => ['rgb' => $info['fill']],
        //         ],
        //         'alignment' => [
        //             'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        //         ],
        //     ]);

        //     $this->writeTotalsRow($sheet, $summaryRow, $info['totals']);
        //     $sheet->getStyle("S{$summaryRow}:T{$summaryRow}")
        //         ->getNumberFormat()
        //         ->setFormatCode('0.00"%"');
        // }


        $fileName = 'tb_reward_report.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
        ]);
    }

    // private function finalizePercentages(array &$totals): void
    // {
    //     $totals['law_average'] = $totals['fin_law'] > 0
    //         ? ($totals['deadline_balance'] / $totals['fin_law']) * 100
    //         : 0;
    //     $totals['law_correction'] = $totals['new_credit_status'] > 0
    //         ? ($totals['deadline_balance'] / $totals['new_credit_status']) * 100
    //         : 0;
    // }

    private function initTotals(): array
    {
        return [
            'total_paid'           => 0,
            'total_reward'         => 0,
            'total_national'       => 0,
            'total_mlvt_pfm'       => 0,

            'total_mlvt'           => 0,
            'total_pfm'            => 0,
            'total_interior'       => 0,
            'total_mef'            => 0,

            'percentage_national'  => 0,
            'percentage_mlvt'      => 0,
            'percentage_pfm'       => 0,
            'percentage_interior'  => 0,
            'percentage_mef'       => 0,
        ];
    }

    private function addToTotals(array &$totals, array $values): void
    {
        foreach ($values as $key => $value) {
            if (!isset($totals[$key])) {
                $totals[$key] = 0;
            }
            $totals[$key] += $value;
        }
    }

    private function accumulateTotals(array &$totals, array $values): void
    {
        $fields = [
            'total_paid',
            'total_reward',
            'total_national',
            'total_mlvt_pfm',
            'total_mlvt',
            'total_pfm',
            'total_interior',
            'total_mef',
        ];

        foreach ($fields as $field) {
            $totals[$field] += (float) ($values[$field] ?? 0);
        }
    }

    private function writeTotalsRow(
        \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet,
        int $row,
        array $totals
    ): void {

        // Monthly total
        $sheet->setCellValue("E{$row}", $totals['total_paid']);

        // National
        $sheet->setCellValue("F{$row}", $totals['total_national']);
        // $sheet->setCellValue("G{$row}", $totals['percentage_national']);

        // Total reward
        $sheet->setCellValue("H{$row}", $totals['total_reward']);

        // MLVT + PFM
        $sheet->setCellValue("I{$row}", $totals['total_mlvt_pfm']);

        // $sheet->setCellValue(
        //     "J{$row}",
        //     $totals['percentage_mlvt'] + $totals['percentage_pfm']
        // );

        // MLVT
        $sheet->setCellValue("K{$row}", $totals['total_mlvt']);
        // $sheet->setCellValue("L{$row}", $totals['percentage_mlvt']);

        // PFM
        $sheet->setCellValue("M{$row}", $totals['total_pfm']);
        // $sheet->setCellValue("N{$row}", $totals['percentage_pfm']);

        // Interior
        $sheet->setCellValue("O{$row}", $totals['total_mef']);
        // $sheet->setCellValue("P{$row}", $totals['percentage_interior']);

        // MEF
        $sheet->setCellValue("Q{$row}", $totals['total_interior']);
        // $sheet->setCellValue("R{$row}", $totals['percentage_mef']);
    }
}
