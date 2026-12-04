<?php

namespace App\Exports;

use App\Models\Content\Account;
use App\Models\Content\AccountSub;
use App\Models\Content\Ministry;
use App\Models\Content\Chapter;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BeginExport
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
        $id = $this->ministryId;
        $hasDateRange = !empty($this->startDate) && !empty($this->endDate);

        // Load ministry first so we can get its year  
        $ministry = Ministry::where('id', $id)->first();
        $ministryYear = $ministry?->year ?? date('Y');  

        $templatePath = storage_path('app/excel/template/template.xlsx');
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();

        $khmerMonths = ['មករា', 'កុម្ភៈ', 'មីនា', 'មេសា', 'ឧសភា', 'មិថុនា', 'កក្កដា', 'សីហា', 'កញ្ញា', 'តុលា', 'វិច្ឆិកា', 'ធ្នូ'];
        $currentMonth = $khmerMonths[date('n') - 1];
        $khmerNumbers = ['0' => '០', '1' => '១', '2' => '២', '3' => '៣', '4' => '៤', '5' => '៥', '6' => '៦', '7' => '៧', '8' => '៨', '9' => '៩'];
        $displayYear = strtr((string) $ministryYear, $khmerNumbers);

        if ($hasDateRange) {
            $start = strtotime($this->startDate);
            $end = strtotime($this->endDate);

            $startDay = strtr(date('d', $start), $khmerNumbers);
            $startMonth = $khmerMonths[date('n', $start) - 1];
            $startYear = strtr(date('Y', $start), $khmerNumbers);

            $endDay = strtr(date('d', $end), $khmerNumbers);
            $endMonth = $khmerMonths[date('n', $end) - 1];
            $endYear = strtr(date('Y', $end), $khmerNumbers);

            $dateRangeText = "ចាប់ពីថ្ងៃទី {$startDay} ខែ {$startMonth} ឆ្នាំ {$startYear} ដល់ថ្ងៃទី {$endDay} ខែ {$endMonth} ឆ្នាំ {$endYear}";
        } else {
            $dateRangeText = "ប្រចាំ ខែ {$currentMonth} ឆ្នាំ {$displayYear}";
        }

        $row = 10;
        $sheet->getStyle("A{$row}:T{$row}")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => '000000'],
                'size' => 12,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        $sheet->setCellValue("A{$row}", $dateRangeText);
        $sheet->mergeCells("A{$row}:T{$row}");

        $row = 14;
        $grouped = $this->data
            ->sortBy(['chapter_id', 'account_id', 'account_sub_id', 'begin_no'])
            ->groupBy('chapter_id')
            ->map(function ($chapterGroup) {
                return $chapterGroup->groupBy('account_id')
                    ->map(function ($accountGroup) {
                        return $accountGroup->groupBy('account_sub_id');
                    });
            });

        $chapterId    = $this->data->pluck('chapter_id')->filter()->unique();
        $accountId    = $this->data->pluck('account_id')->filter()->unique();
        $accountSubId = $this->data->pluck('account_sub_id')->filter()->unique();

        $ministry = Ministry::where('id', $id)->first();
        $chapterMap = Chapter::where('ministry_id', $ministry?->id)
            ->whereIn('no', $chapterId)
            ->get()
            ->keyBy('no');

        $accountMap = Account::where('ministry_id', $ministry?->id)
            ->whereIn('no', $accountId)
            ->get()
            ->keyBy('no');

        $accountSubMap = AccountSub::where('ministry_id', $ministry?->id)
            ->whereIn('no', $accountSubId)
            ->get()
            ->keyBy('no');

        foreach ($grouped as $chapterNo => $accounts) {
            $chapter = $chapterMap->get($chapterNo);
            $chapterTotals = $this->initTotals();

            $chapterRow = $row;
            $sheet->setCellValue("A{$chapterRow}", $chapterNo);
            $sheet->setCellValue("E{$chapterRow}", $chapter?->name);
            $row++;

            foreach ($accounts as $accountNo => $subAccounts) {
                $account = $accountMap->get($accountNo);
                $accountTotals = $this->initTotals();

                $accountRow = $row;
                $sheet->setCellValue("B{$accountRow}", $accountNo);
                $sheet->setCellValue("E{$accountRow}", $account?->name);
                $row++;

                foreach ($subAccounts as $accountSubNo => $items) {
                    $accountSub = $accountSubMap->get($accountSubNo);
                    $subTotals = $this->initTotals();

                    $subRow = $row;
                    $sheet->setCellValue("C{$subRow}", $accountSubNo);
                    $sheet->setCellValue("E{$subRow}", $accountSub?->name);
                    $row++;

                    foreach ($items as $item) {
                        $sheet->setCellValue("D{$row}", $item->begin_no);
                        $sheet->setCellValue("E{$row}", $item->txtDescription);
                        $sheet->setCellValue("F{$row}", $item->fin_law);

                        // G -> N
                        $currentLoan = (float) $item->current_loan;
                        $internal    = (float) ($item->loan_internal_increase ?? 0);
                        $unexpected  = (float) ($item->loan_unexpected_increase ?? 0);
                        $additional  = (float) ($item->loan_additional_increase ?? 0);
                        $totalInc    = (float) ($item->loan_total_increase ?? ($internal + $unexpected + $additional));
                        $decrease    = (float) ($item->loan_decrease ?? 0);
                        $editorial   = (float) ($item->loan_editorial ?? 0);

                        if ($hasDateRange) {
                            $newCreditStatus = $currentLoan + $totalInc - $decrease + $editorial;
                        } else {
                            $newCreditStatus = (float) ($item->new_credit_status ?? ($currentLoan + $totalInc - $decrease + $editorial));
                        }

                        $sheet->setCellValue("G{$row}", $currentLoan);
                        $sheet->setCellValue("H{$row}", $internal);
                        $sheet->setCellValue("I{$row}", $unexpected);
                        $sheet->setCellValue("J{$row}", $additional);
                        $sheet->setCellValue("K{$row}", $totalInc);
                        $sheet->setCellValue("L{$row}", $decrease);
                        $sheet->setCellValue("M{$row}", $editorial);
                        $sheet->setCellValue("N{$row}", $newCreditStatus);

                        // O -> Q (Calculated directly from actual budget_vouchers so deleted vouchers = 0)
                        $totalBudget        = (float) ($item->budget ?? 0);
                        $totalVoucherBudget = (float) ($item->total_voucher_budget ?? 0);

                        if ($hasDateRange) {
                            $start  = Carbon::parse($this->startDate);
                            $end    = Carbon::parse($this->endDate);
                            $months = $start->diffInMonths($end) + 1;

                            if ($months > 1) {
                                $earlyBalance    = (float) ($item->early_budget ?? 0);
                                $applyValue      = (float) ($item->last_month_budget ?? 0);
                                $deadlineBalance = $totalBudget;
                            } else {
                                $earlyBalance    = 0;
                                $applyValue      = $totalBudget;
                                $deadlineBalance = $totalBudget;
                            }
                        } else {
                            $applyValue      = $totalBudget;
                            $deadlineBalance = $totalVoucherBudget;
                            $earlyBalance    = max(0, $deadlineBalance - $applyValue);
                        }

                        $sheet->setCellValue("O{$row}", $earlyBalance);
                        $sheet->setCellValue("P{$row}", $applyValue);
                        $sheet->setCellValue("Q{$row}", $deadlineBalance);

                        // R -> T
                        $credit = $newCreditStatus - $deadlineBalance;

                        $lawAverage = (float) $item->fin_law != 0
                            ? ($deadlineBalance / (float) $item->fin_law) * 100
                            : 0;

                        $lawCorrection = $newCreditStatus != 0
                            ? ($deadlineBalance / $newCreditStatus) * 100
                            : 0;

                        $sheet->setCellValue("R{$row}", $credit);
                        $sheet->setCellValue("S{$row}", $lawAverage);
                        $sheet->setCellValue("T{$row}", $lawCorrection);
                        $sheet->getStyle("S{$row}:T{$row}")
                            ->getNumberFormat()
                            ->setFormatCode('0.00"%"');

                        $values = [
                            'fin_law'             => (float) $item->fin_law,
                            'current_loan'        => $currentLoan,
                            'internal_increase'   => $internal,
                            'unexpected_increase' => $unexpected,
                            'additional_increase' => $additional,
                            'total_increase'      => $totalInc,
                            'decrease'            => $decrease,
                            'editorial'           => $editorial,
                            'new_credit_status'   => $newCreditStatus,
                            'early_balance'       => $earlyBalance,
                            'budget'              => $applyValue,
                            'deadline_balance'    => $deadlineBalance,
                            'credit'              => $credit,
                            'law_average'         => $lawAverage,
                            'law_correction'      => $lawCorrection,
                        ];

                        $this->addToTotals($subTotals, $values);
                        $this->addToTotals($accountTotals, $values);
                        $this->addToTotals($chapterTotals, $values);

                        $row++;
                    }

                    $subTotals['law_average'] = $subTotals['fin_law'] > 0
                        ? ($subTotals['deadline_balance'] / $subTotals['fin_law']) * 100
                        : 0;
                    $subTotals['law_correction'] = $subTotals['new_credit_status'] > 0
                        ? ($subTotals['deadline_balance'] / $subTotals['new_credit_status']) * 100
                        : 0;

                    $this->writeTotalsRow($sheet, $subRow, $subTotals);
                    $sheet->getStyle("S{$subRow}:T{$subRow}")
                        ->getNumberFormat()
                        ->setFormatCode('0.00"%"');
                }

                $accountTotals['law_average'] = $accountTotals['fin_law'] > 0
                    ? ($accountTotals['deadline_balance'] / $accountTotals['fin_law']) * 100
                    : 0;
                $accountTotals['law_correction'] = $accountTotals['new_credit_status'] > 0
                    ? ($accountTotals['deadline_balance'] / $accountTotals['new_credit_status']) * 100
                    : 0;

                $this->writeTotalsRow($sheet, $accountRow, $accountTotals);
                $sheet->getStyle("S{$accountRow}:T{$accountRow}")
                    ->getNumberFormat()
                    ->setFormatCode('0.00"%"');
            }

            $chapterTotals['law_average'] = $chapterTotals['fin_law'] > 0
                ? ($chapterTotals['deadline_balance'] / $chapterTotals['fin_law']) * 100
                : 0;
            $chapterTotals['law_correction'] = $chapterTotals['new_credit_status'] > 0
                ? ($chapterTotals['deadline_balance'] / $chapterTotals['new_credit_status']) * 100
                : 0;

            $this->writeTotalsRow($sheet, $chapterRow, $chapterTotals);
            $sheet->getStyle("S{$chapterRow}:T{$chapterRow}")
                ->getNumberFormat()
                ->setFormatCode('0.00"%"');
        }

        $exportDirectory = storage_path('app/excel/export');
        if (!File::exists($exportDirectory)) {
            File::makeDirectory($exportDirectory, 0755, true);
        }

        $fileName = 'guarantee_report_' . time() . '.xlsx';
        $outputPath = $exportDirectory . '/' . $fileName;

        $writer = new Xlsx($spreadsheet);
        $writer->save($outputPath);

        return response()->download(
            $outputPath,
            'tb_voucher_report.xlsx',
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            ]
        )->deleteFileAfterSend(true);
    }

    private function initTotals(): array
    {
        return [
            'fin_law'            => 0,
            'current_loan'       => 0,
            'internal_increase'  => 0,
            'unexpected_increase' => 0,
            'additional_increase' => 0,
            'total_increase'     => 0,
            'decrease'           => 0,
            'editorial'          => 0,
            'new_credit_status'  => 0,
            'early_balance'      => 0,
            // 'apply'              => 0,
            'budget'             => 0,
            'deadline_balance'   => 0,
            'credit'             => 0,
            'law_average'        => 0,
            'law_correction'     => 0,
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

    private function writeTotalsRow(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet, int $row, array $totals): void
    {
        $sheet->setCellValue("F{$row}", $totals['fin_law']);
        $sheet->setCellValue("G{$row}", $totals['current_loan']);
        $sheet->setCellValue("H{$row}", $totals['internal_increase']);
        $sheet->setCellValue("I{$row}", $totals['unexpected_increase']);
        $sheet->setCellValue("J{$row}", $totals['additional_increase']);
        $sheet->setCellValue("K{$row}", $totals['total_increase']);
        $sheet->setCellValue("L{$row}", $totals['decrease']);
        $sheet->setCellValue("M{$row}", $totals['editorial']);
        $sheet->setCellValue("N{$row}", $totals['new_credit_status']);
        $sheet->setCellValue("O{$row}", $totals['early_balance']);
        // $sheet->setCellValue("P{$row}", $totals['apply']);
        $sheet->setCellValue("P{$row}", $totals['budget']);
        $sheet->setCellValue("Q{$row}", $totals['deadline_balance']);
        $sheet->setCellValue("R{$row}", $totals['credit']);
        $sheet->setCellValue("S{$row}", $totals['law_average']);
        $sheet->setCellValue("T{$row}", $totals['law_correction']);
    }
}
