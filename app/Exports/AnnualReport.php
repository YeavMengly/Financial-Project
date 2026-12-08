<?php

namespace App\Exports;

use App\Models\Content\Account;
use App\Models\Content\AccountSub;
use App\Models\BeginCredit\BeginVoucher;
use App\Models\Content\Ministry;
use App\Models\Content\Chapter;
use App\Models\Content\Cluster;
use App\Models\Content\Program;
use App\Models\Content\ProgramSub;
use App\Models\Content\Type;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;


class AnnualReport
{
    protected $data;
    protected $ministryId;
    public function __construct($data, $ministryId)
    {
        $this->data = $data;
        $this->ministryId = $ministryId;
    }

    public function export(Request $request)
    {
        $id = $this->ministryId ?? decode_params($request->route('params') ?? $request->params);

        $templatePath = storage_path('app/excel/template/template_annual_report.xlsx');
        $spreadsheet  = IOFactory::load($templatePath);
        $sheet        = $spreadsheet->getActiveSheet();

        // Style template header rows (A1:EX4)
        $sheet->getStyle("A1:EX4")->applyFromArray([
            'font' => [
                'bold'  => true,
                'color' => ['rgb' => '000000'],
                'size'  => 12,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color'       => ['rgb' => '000000'],
                ],
            ],
        ]);

        // 1. Load all types dynamically ordered: Current Expenditure (code != 4) first, Capital (code = 4) last
        $allTypes     = Type::orderByRaw('CASE WHEN code = 4 THEN 999 ELSE code END ASC')->get();
        $typeOrderMap = $allTypes->pluck('id')->flip();

        $currentTypeNames = $allTypes->where('code', '!=', 4)->pluck('number_type')->implode('+');
        $capitalTypeNames = $allTypes->where('code', '==', 4)->pluck('number_type')->implode('+');

        $ministry = Ministry::where('id', $id)->first();

        // 2. Load ALL chapters for this ministry grouped by type_id
        $chaptersByType = Chapter::where('ministry_id', $ministry?->id)
            ->orderBy('no')
            ->get()
            ->groupBy('type_id');

        $accountId    = $this->data->pluck('account_id')->filter()->unique();
        $accountSubId = $this->data->pluck('account_sub_id')->filter()->unique();

        $accountMap = Account::where('ministry_id', $ministry?->id)
            ->whereIn('no', $accountId)
            ->get()
            ->keyBy('no');

        $accountSubMap = AccountSub::where('ministry_id', $ministry?->id)
            ->whereIn('no', $accountSubId)
            ->get()
            ->keyBy('no');

        // 3. Group data dynamically by type order -> chapter -> account -> account_sub -> program -> program_sub -> cluster
        $grouped = $this->data
            ->sortBy(function ($item) use ($typeOrderMap) {
                $rank = $typeOrderMap->get($item->type_id, 999);
                return sprintf(
                    '%03d-%s-%s-%s-%s-%s-%s',
                    $rank,
                    $item->chapter_id,
                    $item->account_id,
                    $item->account_sub_id,
                    $item->program_id,
                    $item->program_sub_id,
                    $item->cluster_id
                );
            })
            ->groupBy('type_id')
            ->map(fn($tg) => $tg->groupBy('chapter_id')->sortKeys()
                ->map(fn($cg) => $cg->groupBy('account_id')->sortKeys()
                    ->map(fn($ag) => $ag->groupBy('account_sub_id')->sortKeys()
                        ->map(fn($pg) => $pg->groupBy('program_id')->sortKeys()
                            ->map(fn($psg) => $psg->groupBy('program_sub_id')->sortKeys()
                                ->map(fn($clg) => $clg->groupBy('cluster_id')->sortKeys()))))));

        // Exact cluster column mapping matching template_annual_report.xlsx (H -> 10101 ... EX -> 50505)
        $excelColumnMapping = [
            // PROGRAM 1
            'H' => '10101',
            'I' => '10102',
            'J' => '10103',
            'K' => '10104',
            'L' => '10105',
            'N' => '10201',
            'O' => '10202',
            'P' => '10203',
            'Q' => '10204',
            'R' => '10205',
            'S' => '10206',
            'T' => '10207',
            'V' => '10301',
            'W' => '10302',
            'X' => '10303',
            'Y' => '10304',
            'Z' => '10305',
            'AB' => '10401',
            'AC' => '10402',
            'AD' => '10403',
            'AE' => '10404',
            'AF' => '10405',
            'AH' => '10501',
            'AI' => '10502',
            'AJ' => '10503',
            'AK' => '10504',
            'AL' => '10505',
            'AM' => '10506',
            'AO' => '10601',
            'AP' => '10602',
            'AQ' => '10603',
            'AR' => '10604',
            'AS' => '10605',

            // PROGRAM 2
            'AV' => '20101',
            'AW' => '20102',
            'AX' => '20103',
            'AY' => '20104',
            'AZ' => '20105',
            'BA' => '20106',
            'BB' => '20107',
            'BD' => '20201',
            'BE' => '20202',
            'BF' => '20203',
            'BG' => '20204',
            'BH' => '20205',
            'BI' => '20206',
            'BJ' => '20207',
            'BL' => '20301',
            'BM' => '20302',
            'BN' => '20303',
            'BO' => '20304',
            'BP' => '20305',
            'BQ' => '20306',
            'BR' => '20307',
            'BT' => '20401',
            'BU' => '20402',
            'BV' => '20403',
            'BW' => '20404',
            'BX' => '20405',
            'BZ' => '20501',
            'CA' => '20502',
            'CB' => '20503',
            'CC' => '20504',
            'CD' => '20505',

            // PROGRAM 3
            'CG' => '30101',
            'CH' => '30102',
            'CI' => '30103',
            'CJ' => '30104',
            'CK' => '30105',
            'CM' => '30201',
            'CN' => '30202',
            'CO' => '30203',
            'CP' => '30204',
            'CQ' => '30205',
            'CR' => '30206',
            'CT' => '30301',
            'CU' => '30302',
            'CV' => '30303',
            'CW' => '30304',
            'CX' => '30305',
            'CZ' => '30401',
            'DA' => '30402',
            'DB' => '30403',
            'DC' => '30404',
            'DD' => '30405',
            'DF' => '30501',
            'DG' => '30502',
            'DH' => '30503',
            'DI' => '30504',
            'DJ' => '30505',
            'DK' => '30506',
            'DL' => '30507',
            'DM' => '30508',

            // PROGRAM 4
            'DP' => '40506',

            // PROGRAM 5
            'DS' => '50101',
            'DT' => '50102',
            'DU' => '50103',
            'DV' => '50104',
            'DW' => '50105',
            'DX' => '50106',
            'DY' => '50107',
            'EA' => '50201',
            'EB' => '50202',
            'EC' => '50203',
            'ED' => '50204',
            'EE' => '50205',
            'EF' => '50206',
            'EH' => '50301',
            'EI' => '50302',
            'EJ' => '50303',
            'EK' => '50304',
            'EL' => '50305',
            'EN' => '50401',
            'EO' => '50402',
            'EP' => '50403',
            'EQ' => '50404',
            'ER' => '50405',
            'ET' => '50501',
            'EU' => '50502',
            'EV' => '50503',
            'EW' => '50504',
            'EX' => '50505',
        ];

        $summaryTotalColumns = [
            'E',
            'F',
            'G',
            'M',
            'U',
            'AA',
            'AG',
            'AN',
            'AT',
            'AU',
            'BC',
            'BK',
            'BS',
            'BY',
            'CE',
            'CF',
            'CL',
            'CS',
            'CY',
            'DE',
            'DN',
            'DO',
            'DQ',
            'DR',
            'DZ',
            'EG',
            'EM',
            'ES',
        ];

        $allActiveColumns = array_merge($summaryTotalColumns, array_keys($excelColumnMapping));

        $borderStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color'       => ['rgb' => '000000'],
                ],
            ],
        ];

        // Row 5 = សរុបរួមចំណាយថវិកា ( ក+ខ ), Row 6 = ក. សរុបចំណាយចរន្ត, Row 7 = ប្រភេទ១: បន្ទុកបុគ្គលិក
        $row = 7;
        $capitalHeaderRow = null;
        $currentTypeRows  = [];
        $capitalTypeRows  = [];

        foreach ($allTypes as $type) {
            $typeNo    = $type->id;
            $isCapital = ((int) ($type->code ?? 0) === 4);

            // Insert ខ. សរុបចំណាយមូលធន row right before ប្រភេទ៤ (types.code = 4)
            if ($isCapital && $capitalHeaderRow === null) {
                $capitalHeaderRow = $row;
                $label = $capitalTypeNames
                    ? "ខ. សរុបចំណាយមូលធន"
                    : 'ខ. សរុបចំណាយមូលធន';

                $sheet->setCellValue("A{$capitalHeaderRow}", $label);
                $sheet->mergeCells("A{$capitalHeaderRow}:D{$capitalHeaderRow}");
                $sheet->getStyle("A{$capitalHeaderRow}:D{$capitalHeaderRow}")
                    ->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle("A{$capitalHeaderRow}:EX{$capitalHeaderRow}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => '000000'], 'size' => 12],
                    ...$borderStyle,
                ]);
                $row++;
            }

            $typeRowHeader = $row;
            if ($isCapital) {
                $capitalTypeRows[] = $typeRowHeader;
            } else {
                $currentTypeRows[] = $typeRowHeader;
            }

            $sheet->setCellValue("A{$row}", "{$type->number_type}: {$type->name}");
            $sheet->mergeCells("A{$row}:D{$row}");
            $sheet->getStyle("A{$row}:D{$row}")
                ->getAlignment()
                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle("A{$row}:EX{$row}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => '000000'], 'size' => 12],
                ...$borderStyle,
            ]);
            $row++;

            $typeRows     = [];
            $typeChapters = $chaptersByType->get($typeNo, collect());

            // CHAPTERS
            foreach ($typeChapters as $chapter) {
                $chapterNo        = $chapter->no;
                $chapterRowHeader = $row;

                $sheet->setCellValue("A{$row}", $chapterNo);
                $sheet->setCellValue("D{$row}", $chapter->name);
                $sheet->getStyle("A{$row}:C{$row}")
                    ->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("D{$row}")
                    ->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle("A{$row}:EX{$row}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => '000000'], 'size' => 12],
                    ...$borderStyle,
                ]);
                $row++;
                $chapterRows = [];

                $accounts = $grouped->get($typeNo, collect())->get($chapterNo, collect());

                // ACCOUNTS
                foreach ($accounts as $accountNo => $subAccounts) {
                    $account          = $accountMap->get($accountNo);
                    $accountRowHeader = $row;

                    $sheet->setCellValue("B{$row}", $accountNo);
                    $sheet->setCellValue("D{$row}", $account ? $account->name : '');
                    $sheet->getStyle("A{$row}:C{$row}")
                        ->getAlignment()
                        ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("D{$row}")
                        ->getAlignment()
                        ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                    $sheet->getStyle("A{$row}:EX{$row}")->applyFromArray([
                        'font' => ['color' => ['rgb' => '000000'], 'size' => 12],
                        ...$borderStyle,
                    ]);
                    $row++;
                    $accountRows = [];

                    // ACCOUNT SUB
                    foreach ($subAccounts as $accountSubNo => $programs) {
                        $accountSub = $accountSubMap->get($accountSubNo);

                        $sheet->setCellValue("C{$row}", $accountSubNo);
                        $sheet->setCellValue("D{$row}", $accountSub ? $accountSub->name : '');
                        $sheet->getStyle("A{$row}:C{$row}")
                            ->getAlignment()
                            ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("D{$row}")
                            ->getAlignment()
                            ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                        $sheet->getStyle("A{$row}:EX{$row}")->applyFromArray([
                            'font' => ['color' => ['rgb' => '000000'], 'size' => 12],
                            ...$borderStyle,
                        ]);
                        $accountRows[] = $row;
                        $rowValues     = [];

                        foreach ($programs as $programSub) {
                            foreach ($programSub as $clusters) {
                                foreach ($clusters as $items) {
                                    foreach ($items as $item) {
                                        if ($item->account_sub_id != $accountSubNo) {
                                            continue;
                                        }
                                        $key = substr(preg_replace('/\D/', '', $item->no), -5);
                                        $rowValues[$key] = ($rowValues[$key] ?? 0) + ($item->fin_law / 1000000);
                                    }
                                }
                            }
                        }

                        // Program TOTAL
                        $sheet->setCellValue("E{$row}", "=SUM(F{$row}, AT{$row}, CE{$row}, DN{$row}, DQ{$row})");

                        // Program ID 1
                        $sheet->setCellValue("F{$row}", "=SUM(G{$row}, M{$row}, U{$row}, AA{$row}, AG{$row}, AN{$row})");
                        $sheet->setCellValue("G{$row}", "=SUM(H{$row}:L{$row})");
                        $sheet->setCellValue("M{$row}", "=SUM(N{$row}:T{$row})");
                        $sheet->setCellValue("U{$row}", "=SUM(V{$row}:Z{$row})");
                        $sheet->setCellValue("AA{$row}", "=SUM(AB{$row}:AF{$row})");
                        $sheet->setCellValue("AG{$row}", "=SUM(AH{$row}:AM{$row})");
                        $sheet->setCellValue("AN{$row}", "=SUM(AO{$row}:AS{$row})");

                        // Program ID 2
                        $sheet->setCellValue("AT{$row}", "=SUM(AU{$row}, BC{$row}, BK{$row}, BS{$row}, BY{$row})");
                        $sheet->setCellValue("AU{$row}", "=SUM(AV{$row}:BB{$row})");
                        $sheet->setCellValue("BC{$row}", "=SUM(BD{$row}:BJ{$row})");
                        $sheet->setCellValue("BK{$row}", "=SUM(BL{$row}:BR{$row})");
                        $sheet->setCellValue("BS{$row}", "=SUM(BT{$row}:BX{$row})");
                        $sheet->setCellValue("BY{$row}", "=SUM(BZ{$row}:CD{$row})");

                        // Program ID 3
                        $sheet->setCellValue("CE{$row}", "=SUM(CF{$row}, CL{$row}, CS{$row}, CY{$row}, DE{$row})");
                        $sheet->setCellValue("CF{$row}", "=SUM(CG{$row}:CK{$row})");
                        $sheet->setCellValue("CL{$row}", "=SUM(CM{$row}:CR{$row})");
                        $sheet->setCellValue("CS{$row}", "=SUM(CT{$row}:CX{$row})");
                        $sheet->setCellValue("CY{$row}", "=SUM(CZ{$row}:DD{$row})");
                        $sheet->setCellValue("DE{$row}", "=SUM(DF{$row}:DM{$row})");

                        // Program ID 4
                        $sheet->setCellValue("DN{$row}", "=SUM(DO{$row})");
                        $sheet->setCellValue("DO{$row}", "=SUM(DP{$row})");

                        // Program ID 5
                        $sheet->setCellValue("DQ{$row}", "=SUM(DR{$row}, DZ{$row}, EG{$row}, EM{$row}, ES{$row})");
                        $sheet->setCellValue("DR{$row}", "=SUM(DS{$row}:DY{$row})");
                        $sheet->setCellValue("DZ{$row}", "=SUM(EA{$row}:EF{$row})");
                        $sheet->setCellValue("EG{$row}", "=SUM(EH{$row}:EL{$row})");
                        $sheet->setCellValue("EM{$row}", "=SUM(EN{$row}:ER{$row})");
                        $sheet->setCellValue("ES{$row}", "=SUM(ET{$row}:EX{$row})");

                        foreach ($excelColumnMapping as $colLetter => $dbKey) {
                            $sheet->setCellValue("{$colLetter}{$row}", $rowValues[$dbKey] ?? 0);
                        }
                        $row++;
                    }

                    // Account Totals
                    if (!empty($accountRows)) {
                        $startRange = min($accountRows);
                        $endRange   = max($accountRows);
                        foreach ($allActiveColumns as $col) {
                            $sheet->setCellValue("{$col}{$accountRowHeader}", "=SUM({$col}{$startRange}:{$col}{$endRange})");
                        }
                    }
                    $chapterRows[] = $accountRowHeader;
                }

                // Chapter Totals
                foreach ($allActiveColumns as $col) {
                    if (!empty($chapterRows)) {
                        $formulaParts = array_map(fn($r) => "{$col}{$r}", $chapterRows);
                        $sheet->setCellValue("{$col}{$chapterRowHeader}", "=SUM(" . implode(',', $formulaParts) . ")");
                    } else {
                        $sheet->setCellValue("{$col}{$chapterRowHeader}", 0);
                    }
                }
                $typeRows[] = $chapterRowHeader;
            }

            // Type Totals
            foreach ($allActiveColumns as $col) {
                if (!empty($typeRows)) {
                    $formulaParts = array_map(fn($r) => "{$col}{$r}", $typeRows);
                    $sheet->setCellValue("{$col}{$typeRowHeader}", "=SUM(" . implode(',', $formulaParts) . ")");
                } else {
                    $sheet->setCellValue("{$col}{$typeRowHeader}", 0);
                }
            }
        }

        // Write ខ. សរុបចំណាយមូលធន Totals
        if ($capitalHeaderRow !== null) {
            foreach ($allActiveColumns as $col) {
                if (!empty($capitalTypeRows)) {
                    $formulaParts = array_map(fn($r) => "{$col}{$r}", $capitalTypeRows);
                    $sheet->setCellValue("{$col}{$capitalHeaderRow}", "=SUM(" . implode(',', $formulaParts) . ")");
                } else {
                    $sheet->setCellValue("{$col}{$capitalHeaderRow}", 0);
                }
            }
        }

        // Write Row 5 (សរុបរួមចំណាយថវិកា) & Row 6 (ក. សរុបចំណាយចរន្ត)
        $sheet->setCellValue("A5", 'សរុបរួមចំណាយថវិកា ( ក+ខ )');
        $sheet->mergeCells("A5:D5");
        $sheet->setCellValue("A6", $currentTypeNames ? "ក. សរុបចំណាយចរន្ត ( {$currentTypeNames} )" : 'ក. សរុបចំណាយចរន្ត');
        $sheet->mergeCells("A6:D6");

        foreach ([5, 6] as $summaryRow) {
            $sheet->getStyle("A{$summaryRow}:D{$summaryRow}")
                ->getAlignment()
                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle("A{$summaryRow}:EX{$summaryRow}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => '000000'], 'size' => 14],
                ...$borderStyle,
            ]);
        }

        foreach ($allActiveColumns as $col) {
            if (!empty($currentTypeRows)) {
                $formulaParts = array_map(fn($r) => "{$col}{$r}", $currentTypeRows);
                $sheet->setCellValue("{$col}6", "=SUM(" . implode(',', $formulaParts) . ")");
            } else {
                $sheet->setCellValue("{$col}6", 0);
            }

            if ($capitalHeaderRow !== null) {
                $sheet->setCellValue("{$col}5", "=SUM({$col}6,{$col}{$capitalHeaderRow})");
            } else {
                $sheet->setCellValue("{$col}5", "={$col}6");
            }
        }

        // Format numbers with 1 decimal place & right-align numerical columns E5:EX
        $sheet->getStyle("E5:EX" . ($row - 1))->applyFromArray([
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
            ],
        ]);
        // Format numbers: positive (#,##0.0), negative (-#,##0.0), and zero as "-"
        $sheet->getStyle("E5:EX" . ($row - 1))->applyFromArray([
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
            ],
        ]);
        $sheet->getStyle("E5:EX" . ($row - 1))
            ->getNumberFormat()
            ->setFormatCode('#,##0.0;-##,##0.0;"- "');
        $exportDirectory = storage_path('app/excel/export');
        if (!File::exists($exportDirectory)) {
            File::makeDirectory($exportDirectory, 0755, true);
        }

        $fileName   = 'annual_report.xlsx';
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
