<?php

namespace App\Exports\HeaderExpenseType;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Http\Request;

class HeaderExpenseTypeCashAdvance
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
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set Headers
        $headers = [
            'A1' => 'ល.រ',
            'B1' => 'ជំពូក',               // Chapter
            'C1' => 'គណនី',               // Account
            'D1' => 'អនុគណនី',
            'E1' => 'លេខកូដ',             // Sub-Account
            'F1' => 'ឥណទានអនុម័ត',
            'G1' => 'ប្រភេទ',
            'H1' => 'បរិយាយ',
            'I1' => 'ប្រភេទចំណាយ',
            'J1' => 'ទឹកប្រាក់សរុប',        // Total budget_allocations.amount
            'K1' => 'ទឹកប្រាក់ក្នុងមួយជុំ',  // Amount in budget_allocations for 1 round
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        // Populate Data Rows
        $row = 2;

        foreach ($this->data as $index => $item) {
            $totalAmount = (float) ($item->allocation_amount ?? 0);
            // $allocationCount = (int) ($item->allocation_count ?? 1);

            // 1-round amount from budget_allocations (not from begin_vouchers)
            $oneRoundAmount = $totalAmount / 4;


            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $item->chapter_id);
            $sheet->setCellValue('C' . $row, $item->account_id);
            $sheet->setCellValue('D' . $row, $item->account_sub_id);
            $sheet->setCellValue('E' . $row, $item->no);
            $sheet->setCellValue('F' . $row, $item->fin_law);
            $sheet->setCellValue('G' . $row, $item->type_name);
            $sheet->setCellValue('H' . $row, $item->txtDescription);
            $sheet->setCellValue('I' . $row, $item->header_expense_name);
            $sheet->setCellValue('J' . $row, $totalAmount);
            $sheet->setCellValue('K' . $row, $oneRoundAmount);

            $sheet->getStyle('J' . $row)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('K' . $row)->getNumberFormat()->setFormatCode('#,##0');

            $row++;
        }

        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Stream Excel Download
        $fileName = 'header_expense_cash_advance_' . date('Y_m_d_His') . '.xlsx';
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
