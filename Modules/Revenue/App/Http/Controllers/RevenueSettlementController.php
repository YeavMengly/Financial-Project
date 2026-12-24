<?php

namespace Modules\Revenue\App\Http\Controllers;

use App\DataTables\Revenue\InitialRevenueDataTable;
use App\DataTables\Revenue\RevenueSettlementDataTable;
use App\Http\Controllers\Controller;
use App\Models\Content\Ministry;
use App\Models\Content\PublicService;
use App\Models\Settlement\BankCategory;
use App\Models\Settlement\SettlementItems;
use Illuminate\Support\Facades\Validator;
use App\Models\Settlement\Store;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Collection;

class RevenueSettlementController extends Controller
{
    public function getIndex(InitialRevenueDataTable $dataTable)
    {

        return $dataTable->render('revenue::initialRevenue.index');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(RevenueSettlementDataTable $dataTable, $params)
    {
        $id = decode_params($params);
        $data = Ministry::where('id', $id)->first();
        $banks = BankCategory::orderBy('bank_code', 'asc')->get();
        $publicServices = PublicService::orderBy('service_code', 'asc')->get();

        return $dataTable->render('revenue::revenue.index', [
            'data'          => $data,
            'params'        => $params,
            'banks'         => $banks,
            'publicServices' => $publicServices
        ]);
    }



    // Working with LACMS Excel data

    // public function previewLACMS(Request $request, $params)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'bank_code'   => 'required',
    //         'source_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Please check the submitted information.',
    //             'errors' => $validator->errors(),
    //         ], 422);
    //     }

    //     try {
    //         // 1. Decode params to get Ministry ID
    //         $id = decode_params($params);

    //         // 2. Find Ministry
    //         $ministry = Ministry::where('id', $id)->first();

    //         if (!$ministry) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Ministry not found.',
    //             ], 404);
    //         }

    //         // 3. Read Excel file
    //         $spreadsheet = IOFactory::load(
    //             $request->file('source_file')->getRealPath()
    //         );

    //         $worksheet = $spreadsheet->getActiveSheet();

    //         $startRow = 13;
    //         $lastRow = $worksheet->getHighestDataRow();

    //         $rows = [];

    //         for ($rowNumber = $startRow; $rowNumber <= $lastRow; $rowNumber++) {

    //             $seqNo = $worksheet->getCell("A{$rowNumber}")->getCalculatedValue();
    //             $serviceCode = $worksheet->getCell("B{$rowNumber}")->getCalculatedValue();
    //             $serviceName = $worksheet->getCell("C{$rowNumber}")->getCalculatedValue();
    //             $serviceFee = $worksheet->getCell("D{$rowNumber}")->getCalculatedValue();
    //             $unitQty = $worksheet->getCell("E{$rowNumber}")->getCalculatedValue();
    //             // $totalPaid = $worksheet->getCell("E{$rowNumber}")->getCalculatedValue();

    //             // $percentageNational = $worksheet->getCell("F{$rowNumber}")->getCalculatedValue();
    //             // $percentageMLVT = $worksheet->getCell("G{$rowNumber}")->getCalculatedValue();
    //             // $percentagePFM = $worksheet->getCell("H{$rowNumber}")->getCalculatedValue();
    //             // $percentageInterior = $worksheet->getCell("I{$rowNumber}")->getCalculatedValue();
    //             // $percentageMEF = $worksheet->getCell("J{$rowNumber}")->getCalculatedValue();

    //             // $allocNationalBudget = $worksheet->getCell("K{$rowNumber}")->getCalculatedValue();
    //             // $allocMLVT = $worksheet->getCell("L{$rowNumber}")->getCalculatedValue();
    //             // $allocPFM = $worksheet->getCell("M{$rowNumber}")->getCalculatedValue();
    //             // $allocInterior = $worksheet->getCell("N{$rowNumber}")->getCalculatedValue();
    //             // $allocMEF = $worksheet->getCell("O{$rowNumber}")->getCalculatedValue();

    //             if (
    //                 empty($seqNo) &&  empty($serviceCode) &&
    //                 empty($serviceName) &&
    //                 empty($serviceFee) &&
    //                 empty($unitQty)
    //                 // && empty($totalPaid) &&
    //                 // empty($percentageNational) && empty($percentageMLVT) && empty($percentagePFM) && empty($percentageInterior) && empty($percentageMEF) && empty($allocNationalBudget) && empty($allocMLVT) && empty($allocPFM) && empty($allocInterior) && empty($allocMEF)
    //             ) {
    //                 continue;
    //             }

    //             $serviceFee = (float) str_replace(',', '', (string) ($serviceFee ?? 0));
    //             $unitQty = (float) str_replace(',', '', (string) ($unitQty ?? 0));


    //             $rows[] = [
    //                 'excel_row'   => $rowNumber,
    //                 'seq_no'      => $seqNo,
    //                 'service_code' => $serviceCode,
    //                 'service_name' => trim((string) $serviceName),
    //                 'service_fee' => $serviceFee,
    //                 'unit_qty'    => $unitQty,
    //                 'total_paid'  => $serviceFee * $unitQty,
    //             ];
    //         }

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Preview loaded successfully.',
    //             'ministry_id' => $ministry->id,
    //             'ministry_name' => $ministry->name ?? null,
    //             'total_rows' => count($rows),
    //             'rows' => $rows,
    //         ]);
    //     } catch (\Throwable $e) {

    //         report($e);

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Preview failed.',
    //             'error' => config('app.debug') ? $e->getMessage() : null,
    //         ], 500);
    //     }
    // }


    // public function importLACMS(Request $request, $params)
    // {
    //     // 1. Decode Ministry ID
    //     $id = decode_params($params);

    //     $ministry = Ministry::where('id', $id)->first();

    //     if (!$ministry) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Ministry not found.',
    //         ], 404);
    //     }

    //     // 2. Validate request
    //     $validator = Validator::make($request->all(), [
    //         'bank_code'     => 'required|string|max:50',
    //         'report_name'   => 'required|string|max:5000',
    //         'report_date'   => 'required|date',
    //         'source_file'   => 'required|file|mimes:xlsx,xls,csv|max:10240',
    //         'selected_rows' => 'required|json',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Please check the submitted information.',
    //             'errors' => $validator->errors(),
    //         ], 422);
    //     }

    //     try {

    //         // 3. Decode selected Excel rows
    //         $selectedRows = json_decode($request->selected_rows, true);

    //         if (!is_array($selectedRows) || empty($selectedRows)) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Please select at least one row to import.',
    //             ], 422);
    //         }

    //         // 4. Read Excel file
    //         $spreadsheet = IOFactory::load(
    //             $request->file('source_file')->getRealPath()
    //         );

    //         $worksheet = $spreadsheet->getActiveSheet();

    //         $startRow = 13;
    //         $lastRow = $worksheet->getHighestDataRow();

    //         $rowsToImport = [];

    //         // 5. Read selected Excel rows
    //         foreach ($selectedRows as $selectedRow) {

    //             $rowNumber = filter_var(
    //                 $selectedRow,
    //                 FILTER_VALIDATE_INT
    //             );

    //             if (
    //                 $rowNumber === false ||
    //                 $rowNumber < $startRow ||
    //                 $rowNumber > $lastRow
    //             ) {
    //                 continue;
    //             }

    //             $seqNo = $worksheet->getCell("A{$rowNumber}")
    //                 ->getCalculatedValue();

    //             // Column B: Service Code
    //             // getFormattedValue helps preserve codes such as 001
    //             $serviceCode = trim(
    //                 (string) $worksheet->getCell("B{$rowNumber}")
    //                     ->getFormattedValue()
    //             );

    //             // Column C: Excel Service Name
    //             $serviceName = $worksheet->getCell("C{$rowNumber}")
    //                 ->getCalculatedValue();

    //             // Column D: Service Fee
    //             $serviceFee = $worksheet->getCell("D{$rowNumber}")
    //                 ->getCalculatedValue();

    //             // Column E: Unit Quantity
    //             $unitQty = $worksheet->getCell("E{$rowNumber}")
    //                 ->getCalculatedValue();

    //             // Validate required row values
    //             // Excel service name is not required because
    //             // the official name comes from public_services.
    //             if (
    //                 empty($seqNo) ||
    //                 $serviceCode === ''
    //             ) {
    //                 continue;
    //             }

    //             $serviceFee = (float) str_replace(
    //                 ',',
    //                 '',
    //                 (string) ($serviceFee ?? 0)
    //             );

    //             $unitQty = (float) str_replace(
    //                 ',',
    //                 '',
    //                 (string) ($unitQty ?? 0)
    //             );
    //             // Skip rows where unit quantity is zero or negative
    //             if ($unitQty <= 0) {
    //                 continue;
    //             }

    //             $rowsToImport[] = [
    //                 'seq_no'       => (int) $seqNo,
    //                 'service_code' => $serviceCode,
    //                 'service_name' => trim((string) $serviceName),
    //                 'service_fee'  => $serviceFee,
    //                 'unit_qty'     => $unitQty,
    //             ];
    //         }

    //         // 6. Check selected rows
    //         if (empty($rowsToImport)) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'No valid selected rows found.',
    //             ], 422);
    //         }

    //         // =====================================================
    //         // 7. MAP SERVICE CODE TO PUBLIC SERVICES
    //         // =====================================================

    //         // Get unique service codes from Excel
    //         $serviceCodes = collect($rowsToImport)
    //             ->pluck('service_code')
    //             ->map(fn($code) => trim((string) $code))
    //             ->filter()
    //             ->unique()
    //             ->values();

    //         // Retrieve official PublicService records
    //         $serviceMap = PublicService::whereIn(
    //             'service_code',
    //             $serviceCodes->all()
    //         )
    //             ->get()
    //             ->keyBy(function ($service) {
    //                 return trim((string) $service->service_code);
    //             });

    //         // Check missing service codes
    //         $missingCodes = $serviceCodes
    //             ->filter(function ($code) use ($serviceMap) {
    //                 return !$serviceMap->has(trim((string) $code));
    //             })
    //             ->values();

    //         if ($missingCodes->isNotEmpty()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Some service codes were not found in Public Services.',
    //                 'missing_codes' => $missingCodes->all(),
    //             ], 422);
    //         }

    //         // =====================================================
    //         // 8. CHECK DUPLICATE LACMS REPORT
    //         // =====================================================

    //         $duplicate = Store::where('ministry_id', $ministry->id)
    //             ->where('system_name', 'LACMS')
    //             ->where('bank_categorie_id', $request->bank_code)
    //             ->whereDate('report_date', $request->report_date)
    //             ->exists();

    //         if ($duplicate) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'របាយការណ៍ LACMS សម្រាប់ធនាគារ និងកាលបរិច្ឆេទនេះមានក្នុងប្រព័ន្ធរួចហើយ។',
    //                 'errors' => [
    //                     'report_date' => [
    //                         'This report already exists for this bank and report date.'
    //                     ]
    //                 ]
    //             ], 422);
    //         }

    //         // =====================================================
    //         // 9. DATABASE TRANSACTION
    //         // =====================================================

    //         $importedCount = 0;
    //         $storeId = null;

    //         DB::transaction(function () use (
    //             $rowsToImport,
    //             $request,
    //             $ministry,
    //             $serviceMap,
    //             &$importedCount,
    //             &$storeId
    //         ) {

    //             // Create Store record
    //             $store = Store::create([
    //                 'ministry_id'        => $ministry->id,
    //                 'system_name'        => 'LACMS',
    //                 'bank_categorie_id'  => $request->bank_code,
    //                 'report_name'        => $request->report_name,
    //                 'report_date'        => $request->report_date,
    //             ]);

    //             $storeId = $store->id;

    //             foreach ($rowsToImport as $row) {

    //                 $serviceCode = trim((string) $row['service_code']);

    //                 // Find PublicService from Laravel Collection
    //                 $publicService = $serviceMap->get($serviceCode);

    //                 // Check service code
    //                 if (!$publicService) {
    //                     throw new \RuntimeException(
    //                         "Public service not found for service code: {$serviceCode}"
    //                     );
    //                 }

    //                 // Excel information
    //                 $serviceFee = (float) $row['service_fee'];
    //                 $unitQty = (float) $row['unit_qty'];

    //                 // Calculate total
    //                 $totalPaid = $serviceFee * $unitQty;

    //                 // Get official percentages
    //                 $national = (float) ($publicService->percentage_national ?? 0);
    //                 $mlvt = (float) ($publicService->percentage_mlvt ?? 0);
    //                 $pfm = (float) ($publicService->percentage_pfm ?? 0);
    //                 $interior = (float) ($publicService->percentage_interior ?? 0);
    //                 $mef = (float) ($publicService->percentage_mef ?? 0);

    //                 // Calculate allocations (assuming percentages are 0-100)
    //                 $allocNational = $totalPaid * $national / 100;
    //                 $allocMlvt = $totalPaid * $mlvt / 100;
    //                 $allocPfm = $totalPaid * $pfm / 100;
    //                 $allocInterior = $totalPaid * $interior / 100;
    //                 $allocMef = $totalPaid * $mef / 100;

    //                 // Save Settlement Item
    //                 SettlementItems::updateOrCreate(
    //                     [
    //                         'store_id' => $store->id,
    //                         'service_code' => $publicService->service_code,
    //                     ],
    //                     [
    //                         'ministry_id' => $ministry->id,
    //                         'seq_no' => $row['seq_no'],

    //                         'service_name' => $publicService->service_name,

    //                         'service_fee' => $serviceFee,
    //                         'unit_qty' => $unitQty,
    //                         'total_paid' => $totalPaid,

    //                         'percentage_national' => $national,
    //                         'percentage_mlvt' => $mlvt,
    //                         'percentage_pfm' => $pfm,
    //                         'percentage_interior' => $interior,
    //                         'percentage_mef' => $mef,

    //                         'alloc_national' => $allocNational,
    //                         'alloc_mlvt' => $allocMlvt,
    //                         'alloc_pfm' => $allocPfm,
    //                         'alloc_interior' => $allocInterior,
    //                         'alloc_mef' => $allocMef,
    //                     ]
    //                 );

    //                 $importedCount++;
    //             }
    //         });

    //         // 10. Return success
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'LACMS data imported successfully.',
    //             'store_id' => $storeId,
    //             'imported_count' => $importedCount,
    //         ]);
    //     } catch (\Throwable $e) {

    //         report($e);

    //         return response()->json([
    //             'success' => false,
    //             'message' => $e->getMessage(),
    //             'file' => $e->getFile(),
    //             'line' => $e->getLine(),
    //         ], 500);
    //     }
    // }

    private function getFWCMSServiceMapping($worksheet): array
    {
        $cellMapping = [
            'G'  => 'D7',
            'L'  => 'I7',
            'Q'  => 'N7',
            'V'  => 'S7',
            'X'  => 'X7',
            'AC' => 'Z7',
            'AE' => 'AE7',
        ];

        $mapping = [];

        foreach ($cellMapping as $quantityColumn => $serviceCodeCell) {

            $value = $worksheet
                ->getCell($serviceCodeCell)
                ->getFormattedValue();

            $serviceCode = trim(str_replace(
                "\xc2\xa0",
                ' ',
                (string) ($value ?? '')
            ));

            $mapping[$quantityColumn] = $serviceCode;
        }

        return $mapping;
    }

    private function getFWCMSReportMetadata($worksheet): array
    {
        // =====================================================
        // 1. CONFIGURATION
        // =====================================================

        $nameRow = 5;
        $dateRow = 6;

        $highestColumn = $worksheet->getHighestDataColumn();

        $highestColumnIndex =
            \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString(
                $highestColumn
            );

        // =====================================================
        // 2. REPORT NAME: ROW 5
        // =====================================================

        $reportName = '';

        for ($col = 1; $col <= $highestColumnIndex; $col++) {

            $value = trim((string) $worksheet
                ->getCellByColumnAndRow($col, $nameRow)
                ->getFormattedValue());

            $value = preg_replace('/\s+/u', ' ', $value);

            if ($value !== '') {
                $reportName = $value;
                break;
            }
        }

        if ($reportName === '') {
            throw new \RuntimeException(
                'មិនមានឈ្មោះរបាយការណ៍ FWCMS ទេ។ សូមពិនិត្យជួរទី ៥ ក្នុងឯកសារ Excel។'
            );
        }

        // =====================================================
        // 3. REPORT DATE: ROW 6 (REPORT FROM / LEFT DATE)
        // =====================================================

        $reportDate = '';

        // Convert Khmer numbers into English numbers.
        $khmerDigits = [
            '០' => '0',
            '១' => '1',
            '២' => '2',
            '៣' => '3',
            '៤' => '4',
            '៥' => '5',
            '៦' => '6',
            '៧' => '7',
            '៨' => '8',
            '៩' => '9',
        ];

        // Read Excel row 6 from left to right.
        for ($col = 1; $col <= $highestColumnIndex; $col++) {

            $cell = $worksheet->getCellByColumnAndRow($col, $dateRow);

            $value = trim((string) $cell->getFormattedValue());

            if ($value === '') {
                continue;
            }

            // Convert Khmer digits.
            $value = strtr($value, $khmerDigits);

            // Normalize whitespace.
            $value = preg_replace('/\s+/u', ' ', $value);

            // -------------------------------------------------
            // A. Khmer date format
            // Extract only the first / left date.
            // -------------------------------------------------

            if (preg_match(
                '/(?:ចាប់ពី\s*)?ថ្ងៃទី\s*(\d{1,2})\s*ខែ\s*(\d{1,2})\s*ឆ្នាំ\s*(\d{4})/u',
                $value,
                $matches
            )) {

                $day   = (int) $matches[1];
                $month = (int) $matches[2];
                $year  = (int) $matches[3];

                if (checkdate($month, $day, $year)) {

                    $reportDate = sprintf(
                        '%04d-%02d-%02d',
                        $year,
                        $month,
                        $day
                    );

                    break;
                }
            }

            // -------------------------------------------------
            // B. Standard date format
            // Supports:
            // 24/10/2026
            // 24-10-2026
            // 24.10.2026
            // 2026/10/24
            // -------------------------------------------------

            $value = str_replace(['-', '.'], '/', $value);

            // dd/mm/yyyy
            if (preg_match(
                '/(?<!\d)(\d{1,2})\/(\d{1,2})\/(\d{4})(?!\d)/',
                $value,
                $matches
            )) {

                $day   = (int) $matches[1];
                $month = (int) $matches[2];
                $year  = (int) $matches[3];

                if (checkdate($month, $day, $year)) {

                    $reportDate = sprintf(
                        '%04d-%02d-%02d',
                        $year,
                        $month,
                        $day
                    );

                    break;
                }
            }

            // yyyy/mm/dd
            if (preg_match(
                '/(?<!\d)(\d{4})\/(\d{1,2})\/(\d{1,2})(?!\d)/',
                $value,
                $matches
            )) {

                $year  = (int) $matches[1];
                $month = (int) $matches[2];
                $day   = (int) $matches[3];

                if (checkdate($month, $day, $year)) {

                    $reportDate = sprintf(
                        '%04d-%02d-%02d',
                        $year,
                        $month,
                        $day
                    );

                    break;
                }
            }
        }

        // =====================================================
        // 4. VALIDATE REPORT DATE
        // =====================================================

        if ($reportDate === '') {

            Log::warning('រកមិនឃើញកាលបរិច្ឆេទចាប់ផ្តើមរបាយការណ៍ FWCMS', [
                'row' => $dateRow,
                'cells' => $worksheet->rangeToArray(
                    'A' . $dateRow . ':' . $highestColumn . $dateRow,
                    null,
                    true,
                    true,
                    true
                ),
            ]);

            throw new \RuntimeException(
                'មិនអាចរកឃើញកាលបរិច្ឆេទចាប់ផ្តើមរបាយការណ៍ FWCMS បានទេ។ '
                    . 'សូមពិនិត្យជួរទី ៦ ក្នុងឯកសារ Excel។ '
                    . 'ទម្រង់កាលបរិច្ឆេទត្រូវជា ថ្ងៃ/ខែ/ឆ្នាំ ឬទម្រង់កាលបរិច្ឆេទខ្មែរ។'
            );
        }

        // =====================================================
        // 5. REPORT YEAR FROM REPORT DATE
        // =====================================================

        $reportYear = (int) substr($reportDate, 0, 4);

        // =====================================================
        // 6. RETURN METADATA
        // =====================================================

        return [
            'report_name' => mb_substr($reportName, 0, 255),
            'report_date' => $reportDate,
            'report_year' => $reportYear,
        ];
    }


    // public function previewFWCMS(Request $request, $params)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'bank_code'   => 'required|string',
    //         'source_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Please check the submitted information.',
    //             'errors'  => $validator->errors(),
    //         ], 422);
    //     }

    //     try {

    //         // =====================================================
    //         // 1. FIND MINISTRY
    //         // =====================================================

    //         $id = decode_params($params);

    //         $ministry = Ministry::query()
    //             ->where('id', $id)
    //             ->first();

    //         if (!$ministry) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Ministry not found.',
    //             ], 404);
    //         }

    //         // =====================================================
    //         // 2. FIND BANK CATEGORY
    //         // =====================================================

    //         $bankCategory = BankCategory::find($request->bank_code);

    //         if (!$bankCategory) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Selected bank code does not exist.',
    //             ], 422);
    //         }

    //         // =====================================================
    //         // 3. LOAD EXCEL FILE
    //         // =====================================================

    //         $spreadsheet = IOFactory::load(
    //             $request->file('source_file')->getRealPath()
    //         );

    //         $worksheet = $spreadsheet->getActiveSheet();

    //         $lastRow = $worksheet->getHighestDataRow();

    //         // =====================================================
    //         // 4. READ REPORT METADATA
    //         // =====================================================

    //         // Report name: row 5
    //         // Report From date: row 6 (first/left date)

    //         $metadata = $this->getFWCMSReportMetadata($worksheet);

    //         $reportName = trim((string) ($metadata['report_name'] ?? ''));

    //         $reportDate = trim((string) ($metadata['report_date'] ?? ''));

    //         $reportYear = (int) ($metadata['report_year'] ?? 0);

    //         if ($reportName === '') {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Report name is missing from Excel row 5.',
    //             ], 422);
    //         }

    //         if (
    //             $reportDate === '' ||
    //             $reportYear < 1
    //         ) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Report From date is missing or invalid in Excel row 6.',
    //             ], 422);
    //         }

    //         // =====================================================
    //         // 5. VALIDATE REPORT YEAR
    //         // =====================================================

    //         // The selected ministry year must match the Excel Report From year.
    //         $selectedYear = (int) $ministry->year;

    //         // if ($reportYear !== $selectedYear) {

    //         //     return response()->json([
    //         //         'success' => false,

    //         //         'message' => 'ឆ្នាំរបាយការណ៍ក្នុងឯកសារ Excel មិនត្រូវគ្នានឹងឆ្នាំរបស់ក្រសួងទេ។',

    //         //         'selected_year' => $selectedYear,

    //         //         'report_year' => $reportYear,

    //         //     ], 422);
    //         // }
    //         // Validate again before importing.
    //         $this->validateFWCMSReportYear(
    //             $reportDate,
    //             $selectedYear
    //         );

    //         // =====================================================
    //         // 6. READ SERVICE CODE MAPPING
    //         // =====================================================

    //         /*
    //      * Excel service-code cells:
    //      *
    //      * D7  -> G
    //      * I7  -> L
    //      * N7  -> Q
    //      * S7  -> V
    //      * X7  -> X
    //      * Z7  -> AC
    //      * AE7 -> AE
    //      */

    //         $serviceMapping = $this->getFWCMSServiceMapping($worksheet);

    //         $serviceColumns = [
    //             'G',
    //             'L',
    //             'Q',
    //             'V',
    //             'X',
    //             'AC',
    //             'AE',
    //         ];

    //         // =====================================================
    //         // 7. CHECK MISSING SERVICE CODES
    //         // =====================================================

    //         $missingColumns = [];

    //         foreach ($serviceColumns as $column) {

    //             $serviceCode = trim(
    //                 (string) ($serviceMapping[$column] ?? '')
    //             );

    //             if ($serviceCode === '') {
    //                 $missingColumns[] = $column;
    //             }
    //         }

    //         if (!empty($missingColumns)) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Some service codes are missing from the FWCMS Excel file.',
    //                 'missing_columns' => $missingColumns,
    //             ], 422);
    //         }

    //         // =====================================================
    //         // 8. FIND MATCHING PUBLIC SERVICES
    //         // =====================================================

    //         $serviceCodes = array_values(array_unique(
    //             array_map(
    //                 fn($code) => trim((string) $code),
    //                 array_intersect_key(
    //                     $serviceMapping,
    //                     array_flip($serviceColumns)
    //                 )
    //             )
    //         ));

    //         $publicServices = PublicService::query()
    //             ->whereIn('service_code', $serviceCodes)
    //             ->get()
    //             ->keyBy(function ($service) {
    //                 return trim((string) $service->service_code);
    //             });

    //         $missingCodes = [];

    //         foreach ($serviceColumns as $column) {

    //             $serviceCode = trim(
    //                 (string) $serviceMapping[$column]
    //             );

    //             if (!$publicServices->has($serviceCode)) {
    //                 $missingCodes[] = $serviceCode;
    //             }
    //         }

    //         if (!empty($missingCodes)) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Some FWCMS service codes do not exist in Public Services.',
    //                 'missing_codes' => array_values(array_unique($missingCodes)),
    //             ], 422);
    //         }

    //         // =====================================================
    //         // 9. BUILD SERVICE DETAILS
    //         // =====================================================

    //         $serviceDetails = [];

    //         foreach ($serviceColumns as $column) {

    //             $serviceCode = trim(
    //                 (string) $serviceMapping[$column]
    //             );

    //             $service = $publicServices->get($serviceCode);

    //             $serviceDetails[$column] = [
    //                 'service_code'  => $service->service_code,
    //                 'service_name'  => $service->service_name,
    //                 'service_price' => $service->service_price,
    //             ];
    //         }

    //         // =====================================================
    //         // 10. CHECK DUPLICATE BY REPORT YEAR
    //         // =====================================================

    //         // Only one FWCMS report per ministry, bank and year.
    //         // If another report exists in the same year, it is duplicate.

    //         $duplicate = Store::query()
    //             ->where('ministry_id', $ministry->id)
    //             ->where('system_name', 'FWCMS')
    //             ->where('bank_categorie_id', $bankCategory->id)
    //             ->whereYear('report_date', $reportYear)
    //             ->exists();

    //         // =====================================================
    //         // 11. DEFINE EXCEL ROW RANGES
    //         // =====================================================

    //         // Rows 12 and 13.
    //         // Skip row 14.
    //         // Continue from row 15.

    //         $rowRanges = [];

    //         if ($lastRow >= 12) {
    //             $rowRanges[] = [12, min(13, $lastRow)];
    //         }

    //         if ($lastRow >= 15) {
    //             $rowRanges[] = [15, $lastRow];
    //         }

    //         // =====================================================
    //         // 12. HELPER FUNCTIONS
    //         // =====================================================

    //         $numeric = function ($value): float {

    //             if ($value === null) {
    //                 return 0;
    //             }

    //             $value = trim((string) $value);

    //             if ($value === '') {
    //                 return 0;
    //             }

    //             $khmerDigits = [
    //                 '០' => '0',
    //                 '១' => '1',
    //                 '២' => '2',
    //                 '៣' => '3',
    //                 '៤' => '4',
    //                 '៥' => '5',
    //                 '៦' => '6',
    //                 '៧' => '7',
    //                 '៨' => '8',
    //                 '៩' => '9',
    //             ];

    //             $value = strtr($value, $khmerDigits);

    //             $value = str_replace(
    //                 [',', ' ', "\xc2\xa0"],
    //                 '',
    //                 $value
    //             );

    //             return is_numeric($value)
    //                 ? (float) $value
    //                 : 0;
    //         };

    //         $isBlank = function ($value): bool {

    //             if ($value === null) {
    //                 return true;
    //             }

    //             $value = str_replace(
    //                 "\xc2\xa0",
    //                 ' ',
    //                 (string) $value
    //             );

    //             return trim($value) === '';
    //         };

    //         // =====================================================
    //         // 13. READ EXCEL DATA
    //         // =====================================================

    //         $rows = [];

    //         foreach ($rowRanges as [$startRow, $endRow]) {

    //             if ($startRow > $endRow) {
    //                 continue;
    //             }

    //             for (
    //                 $rowNumber = $startRow;
    //                 $rowNumber <= $endRow;
    //                 $rowNumber++
    //             ) {

    //                 // Sequence number - Column A
    //                 $seqNo = $worksheet
    //                     ->getCell("A{$rowNumber}")
    //                     ->getFormattedValue();

    //                 // Department - Column B
    //                 $serviceDepartment = $worksheet
    //                     ->getCell("B{$rowNumber}")
    //                     ->getFormattedValue();

    //                 $serviceValues = [];

    //                 $allQuantitiesBlank = true;

    //                 foreach ($serviceColumns as $column) {

    //                     $cellValue = $worksheet
    //                         ->getCell("{$column}{$rowNumber}")
    //                         ->getCalculatedValue();

    //                     if (!$isBlank($cellValue)) {
    //                         $allQuantitiesBlank = false;
    //                     }

    //                     $serviceValues[$column] = $numeric($cellValue);
    //                 }

    //                 // Skip completely empty rows.
    //                 if (
    //                     $isBlank($seqNo) &&
    //                     $isBlank($serviceDepartment) &&
    //                     $allQuantitiesBlank
    //                 ) {
    //                     continue;
    //                 }

    //                 $rows[] = [
    //                     'excel_row' => $rowNumber,
    //                     'seq_no' => $seqNo,
    //                     'service_department' => trim(
    //                         (string) ($serviceDepartment ?? '')
    //                     ),
    //                     'service_values' => $serviceValues,
    //                 ];
    //             }
    //         }

    //         // =====================================================
    //         // 14. RETURN PREVIEW RESPONSE
    //         // =====================================================

    //         return response()->json([

    //             'success' => true,

    //             'message' => $duplicate
    //                 ? 'An FWCMS report already exists for this ministry, bank and year.'
    //                 : 'Preview loaded successfully.',

    //             'ministry_id' => $ministry->id,

    //             'ministry_name' => $ministry->name ?? null,

    //             'selected_year' => $selectedYear,

    //             'report_year' => $reportYear,

    //             'bank_code' => $bankCategory->bank_code,

    //             'bank_category_id' => $bankCategory->id,

    //             'report_name' => $reportName,

    //             'report_date' => $reportDate,

    //             'service_mapping' => $serviceMapping,

    //             'service_details' => $serviceDetails,

    //             'is_duplicate' => $duplicate,

    //             'can_import' => !$duplicate && count($rows) > 0,

    //             'total_rows' => count($rows),

    //             'rows' => $rows,

    //         ]);
    //     } catch (\Throwable $e) {

    //         Log::error('FWCMS PREVIEW ERROR', [
    //             'message' => $e->getMessage(),
    //             'file' => $e->getFile(),
    //             'line' => $e->getLine(),
    //             'ministry_params' => $params,
    //         ]);

    //         return response()->json([

    //             'success' => false,

    //             'message' => 'Preview failed.',

    //             'error' => config('app.debug')
    //                 ? $e->getMessage()
    //                 : null,

    //         ], 500);
    //     }
    // }

    // public function previewFWCMS(Request $request, $params)
    // {
    //     // =====================================================
    //     // 1. VALIDATE REQUEST
    //     // =====================================================

    //     $validator = Validator::make($request->all(), [
    //         'bank_code'   => 'required|string',
    //         'source_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Please check the submitted information.',
    //             'errors'  => $validator->errors(),
    //         ], 422);
    //     }

    //     try {

    //         // =====================================================
    //         // 2. FIND MINISTRY
    //         // =====================================================

    //         $id = decode_params($params);

    //         $ministry = Ministry::query()
    //             ->where('id', $id)
    //             ->first();

    //         if (!$ministry) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'រកមិនឃើញក្រសួងទេ។',
    //             ], 404);
    //         }

    //         // =====================================================
    //         // 3. FIND BANK CATEGORY
    //         // =====================================================

    //         // Support either bank category ID or bank_code.
    //         $bankValue = trim((string) $request->input('bank_code'));

    //         $bankCategory = BankCategory::query()
    //             ->where(function ($query) use ($bankValue) {
    //                 $query->where('id', $bankValue)
    //                     ->orWhere('bank_code', $bankValue);
    //             })
    //             ->first();

    //         if (!$bankCategory) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Selected bank code does not exist.',
    //             ], 422);
    //         }

    //         // =====================================================
    //         // 4. LOAD EXCEL FILE
    //         // =====================================================

    //         $spreadsheet = IOFactory::load(
    //             $request->file('source_file')->getRealPath()
    //         );

    //         $worksheet = $spreadsheet->getActiveSheet();

    //         $lastRow = $worksheet->getHighestDataRow();

    //         // =====================================================
    //         // 5. READ REPORT METADATA
    //         // =====================================================

    //         // Report name: row 5
    //         // Report From date: row 6 (first/left date)

    //         $metadata = $this->getFWCMSReportMetadata($worksheet);

    //         $reportName = trim(
    //             (string) ($metadata['report_name'] ?? '')
    //         );

    //         $reportDate = trim(
    //             (string) ($metadata['report_date'] ?? '')
    //         );

    //         $reportYear = (int) ($metadata['report_year'] ?? 0);

    //         if ($reportName === '') {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Report name is missing from Excel row 5.',
    //             ], 422);
    //         }

    //         if ($reportDate === '' || $reportYear < 1) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Report From date is missing or invalid in Excel row 6.',
    //             ], 422);
    //         }

    //         // =====================================================
    //         // 6. VALIDATE REPORT YEAR
    //         // =====================================================

    //         $selectedYear = (int) $ministry->year;

    //         // IMPORTANT:
    //         // Return HTTP 422 directly.
    //         // Do not call validateFWCMSReportYear() here because
    //         // its ValidationException would be caught by catch(Throwable).

    //         if ($reportYear !== $selectedYear) {

    //             $message = "ឆ្នាំចាប់ផ្តើមរបាយការណ៍ FWCMS មិនត្រូវគ្នាទេ! "
    //                 . "ឆ្នាំដែលបានជ្រើសរើសគឺ {$selectedYear} "
    //                 . "ប៉ុន្តែឆ្នាំចាប់ផ្តើមក្នុងឯកសារ Excel គឺ {$reportYear}។ "
    //                 . "សូមជ្រើសរើសឯកសារដែលត្រឹមត្រូវតាមឆ្នាំ។";

    //             return response()->json([
    //                 'success'       => false,
    //                 'type'          => 'YEAR_MISMATCH',
    //                 'message'       => $message,
    //                 'selected_year' => $selectedYear,
    //                 'report_year'   => $reportYear,
    //                 'report_date'   => $reportDate,
    //             ], 422);
    //         }

    //         // =====================================================
    //         // 7. READ SERVICE CODE MAPPING
    //         // =====================================================

    //         /*
    //      * Excel service-code cells:
    //      *
    //      * D7  -> G
    //      * I7  -> L
    //      * N7  -> Q
    //      * S7  -> V
    //      * X7  -> X
    //      * Z7  -> AC
    //      * AE7 -> AE
    //      */

    //         $serviceMapping = $this->getFWCMSServiceMapping($worksheet);

    //         $serviceColumns = [
    //             'G',
    //             'L',
    //             'Q',
    //             'V',
    //             'X',
    //             'AC',
    //             'AE',
    //         ];

    //         // =====================================================
    //         // 8. CHECK MISSING SERVICE CODES
    //         // =====================================================

    //         $missingColumns = [];

    //         foreach ($serviceColumns as $column) {

    //             $serviceCode = trim(
    //                 (string) ($serviceMapping[$column] ?? '')
    //             );

    //             if ($serviceCode === '') {
    //                 $missingColumns[] = $column;
    //             }
    //         }

    //         if (!empty($missingColumns)) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Some service codes are missing from the FWCMS Excel file.',
    //                 'missing_columns' => $missingColumns,
    //             ], 422);
    //         }

    //         // =====================================================
    //         // 9. FIND MATCHING PUBLIC SERVICES
    //         // =====================================================

    //         $serviceCodes = array_values(array_unique(
    //             array_map(
    //                 fn($code) => trim((string) $code),
    //                 array_intersect_key(
    //                     $serviceMapping,
    //                     array_flip($serviceColumns)
    //                 )
    //             )
    //         ));

    //         $publicServices = PublicService::query()
    //             ->whereIn('service_code', $serviceCodes)
    //             ->get()
    //             ->keyBy(function ($service) {
    //                 return trim((string) $service->service_code);
    //             });

    //         $missingCodes = [];

    //         foreach ($serviceColumns as $column) {

    //             $serviceCode = trim(
    //                 (string) $serviceMapping[$column]
    //             );

    //             if (!$publicServices->has($serviceCode)) {
    //                 $missingCodes[] = $serviceCode;
    //             }
    //         }

    //         if (!empty($missingCodes)) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Some FWCMS service codes do not exist in Public Services.',
    //                 'missing_codes' => array_values(
    //                     array_unique($missingCodes)
    //                 ),
    //             ], 422);
    //         }

    //         // =====================================================
    //         // 10. BUILD SERVICE DETAILS
    //         // =====================================================

    //         $serviceDetails = [];

    //         foreach ($serviceColumns as $column) {

    //             $serviceCode = trim(
    //                 (string) $serviceMapping[$column]
    //             );

    //             $service = $publicServices->get($serviceCode);

    //             $serviceDetails[$column] = [
    //                 'service_code'  => $service->service_code,
    //                 'service_name'  => $service->service_name,
    //                 'service_price' => $service->service_price,
    //             ];
    //         }

    //         // =====================================================
    //         // 11. CHECK DUPLICATE BY REPORT YEAR
    //         // =====================================================

    //         // Only one FWCMS report per ministry, bank and year.

    //         $duplicate = Store::query()
    //             ->where('ministry_id', $ministry->id)
    //             ->where('system_name', 'FWCMS')
    //             ->where('bank_categorie_id', $bankCategory->id)
    //             ->whereYear('report_date', $reportYear)
    //             ->exists();

    //         // =====================================================
    //         // 12. DEFINE EXCEL ROW RANGES
    //         // =====================================================

    //         // Rows 12 and 13.
    //         // Skip row 14.
    //         // Continue from row 15.

    //         $rowRanges = [];

    //         if ($lastRow >= 12) {
    //             $rowRanges[] = [12, min(13, $lastRow)];
    //         }

    //         if ($lastRow >= 15) {
    //             $rowRanges[] = [15, $lastRow];
    //         }

    //         // =====================================================
    //         // 13. HELPER FUNCTIONS
    //         // =====================================================

    //         $numeric = function ($value): float {

    //             if ($value === null) {
    //                 return 0;
    //             }

    //             $value = trim((string) $value);

    //             if ($value === '') {
    //                 return 0;
    //             }

    //             $khmerDigits = [
    //                 '០' => '0',
    //                 '១' => '1',
    //                 '២' => '2',
    //                 '៣' => '3',
    //                 '៤' => '4',
    //                 '៥' => '5',
    //                 '៦' => '6',
    //                 '៧' => '7',
    //                 '៨' => '8',
    //                 '៩' => '9',
    //             ];

    //             $value = strtr($value, $khmerDigits);

    //             $value = str_replace(
    //                 [',', ' ', "\xc2\xa0"],
    //                 '',
    //                 $value
    //             );

    //             return is_numeric($value)
    //                 ? (float) $value
    //                 : 0;
    //         };

    //         $isBlank = function ($value): bool {

    //             if ($value === null) {
    //                 return true;
    //             }

    //             $value = str_replace(
    //                 "\xc2\xa0",
    //                 ' ',
    //                 (string) $value
    //             );

    //             return trim($value) === '';
    //         };

    //         // =====================================================
    //         // 14. READ EXCEL DATA
    //         // =====================================================

    //         $rows = [];

    //         foreach ($rowRanges as [$startRow, $endRow]) {

    //             if ($startRow > $endRow) {
    //                 continue;
    //             }

    //             for (
    //                 $rowNumber = $startRow;
    //                 $rowNumber <= $endRow;
    //                 $rowNumber++
    //             ) {

    //                 // Sequence number - Column A
    //                 $seqNo = $worksheet
    //                     ->getCell("A{$rowNumber}")
    //                     ->getFormattedValue();

    //                 // Department - Column B
    //                 $serviceDepartment = $worksheet
    //                     ->getCell("B{$rowNumber}")
    //                     ->getFormattedValue();

    //                 $serviceValues = [];

    //                 $allQuantitiesBlank = true;

    //                 foreach ($serviceColumns as $column) {

    //                     $cellValue = $worksheet
    //                         ->getCell("{$column}{$rowNumber}")
    //                         ->getCalculatedValue();

    //                     if (!$isBlank($cellValue)) {
    //                         $allQuantitiesBlank = false;
    //                     }

    //                     $serviceValues[$column] = $numeric($cellValue);
    //                 }

    //                 // Skip completely empty rows.
    //                 if (
    //                     $isBlank($seqNo) &&
    //                     $isBlank($serviceDepartment) &&
    //                     $allQuantitiesBlank
    //                 ) {
    //                     continue;
    //                 }

    //                 $rows[] = [
    //                     'excel_row' => $rowNumber,
    //                     'seq_no' => $seqNo,
    //                     'service_department' => trim(
    //                         (string) ($serviceDepartment ?? '')
    //                     ),
    //                     'service_values' => $serviceValues,
    //                 ];
    //             }
    //         }

    //         // =====================================================
    //         // 15. RETURN PREVIEW RESPONSE
    //         // =====================================================

    //         return response()->json([

    //             'success' => true,

    //             'message' => $duplicate
    //                 ? 'An FWCMS report already exists for this ministry, bank and year.'
    //                 : 'Preview loaded successfully.',

    //             'ministry_id' => $ministry->id,

    //             'ministry_name' => $ministry->name ?? null,

    //             'selected_year' => $selectedYear,

    //             'report_year' => $reportYear,

    //             'bank_code' => $bankCategory->bank_code,

    //             'bank_category_id' => $bankCategory->id,

    //             'report_name' => $reportName,

    //             'report_date' => $reportDate,

    //             'service_mapping' => $serviceMapping,

    //             'service_details' => $serviceDetails,

    //             'is_duplicate' => $duplicate,

    //             'can_import' => !$duplicate && count($rows) > 0,

    //             'total_rows' => count($rows),

    //             'rows' => $rows,

    //         ]);
    //     } catch (\Throwable $e) {

    //         Log::error('FWCMS PREVIEW ERROR', [
    //             'message' => $e->getMessage(),
    //             'file' => $e->getFile(),
    //             'line' => $e->getLine(),
    //             'ministry_params' => $params,
    //         ]);

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Preview failed.',
    //             'error' => config('app.debug')
    //                 ? $e->getMessage()
    //                 : null,
    //         ], 500);
    //     }
    // }

    public function previewFWCMS(Request $request, $params)
    {
        // =====================================================
        // 1. VALIDATE REQUEST
        // =====================================================

        $validator = Validator::make($request->all(), [
            'bank_code'   => 'required|string',
            'source_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ], [
            'bank_code.required' => 'សូមជ្រើសរើសធនាគារ។',
            'bank_code.string'   => 'ទិន្នន័យធនាគារមិនត្រឹមត្រូវទេ។',

            'source_file.required' => 'សូមជ្រើសរើសឯកសារ Excel សម្រាប់បង្ហាញទិន្នន័យជាមុន។',
            'source_file.file'     => 'ឯកសារដែលបានជ្រើសរើសមិនត្រឹមត្រូវទេ។',
            'source_file.mimes'    => 'ប្រភេទឯកសារមិនត្រឹមត្រូវទេ។ សូមជ្រើសរើសឯកសារ XLSX, XLS ឬ CSV។',
            'source_file.max'      => 'ទំហំឯកសារមិនអាចលើសពី ១០ MB បានទេ។',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'សូមពិនិត្យព័ត៌មានដែលបានបញ្ចូល។',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {

            // =====================================================
            // 2. FIND MINISTRY
            // =====================================================

            $id = decode_params($params);

            $ministry = Ministry::query()
                ->where('id', $id)
                ->first();

            if (!$ministry) {
                return response()->json([
                    'success' => false,
                    'message' => 'រកមិនឃើញក្រសួងដែលបានជ្រើសរើសទេ។ សូមពិនិត្យ និងសាកល្បងម្តងទៀត។',
                ], 404);
            }

            // =====================================================
            // 3. FIND BANK CATEGORY
            // =====================================================

            // Support either bank category ID or bank_code.

            $bankValue = trim((string) $request->input('bank_code'));

            $bankCategory = BankCategory::query()
                ->where(function ($query) use ($bankValue) {
                    $query->where('id', $bankValue)
                        ->orWhere('bank_code', $bankValue);
                })
                ->first();

            if (!$bankCategory) {
                return response()->json([
                    'success' => false,
                    'message' => 'រកមិនឃើញធនាគារដែលបានជ្រើសរើសទេ។ សូមជ្រើសរើសធនាគារឡើងវិញ។',
                ], 422);
            }

            // =====================================================
            // 4. LOAD EXCEL FILE
            // =====================================================

            $spreadsheet = IOFactory::load(
                $request->file('source_file')->getRealPath()
            );

            $worksheet = $spreadsheet->getActiveSheet();

            $lastRow = $worksheet->getHighestDataRow();

            // =====================================================
            // 5. READ REPORT METADATA
            // =====================================================

            // Report name: row 5
            // Report From date: row 6 (first/left date)

            $metadata = $this->getFWCMSReportMetadata($worksheet);

            $reportName = trim(
                (string) ($metadata['report_name'] ?? '')
            );

            $reportDate = trim(
                (string) ($metadata['report_date'] ?? '')
            );

            $reportYear = (int) ($metadata['report_year'] ?? 0);

            if ($reportName === '') {
                return response()->json([
                    'success' => false,
                    'message' => 'មិនមានឈ្មោះរបាយការណ៍ទេ។ សូមពិនិត្យជួរទី ៥ ក្នុងឯកសារ Excel។',
                ], 422);
            }

            if ($reportDate === '' || $reportYear < 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'កាលបរិច្ឆេទចាប់ផ្តើមរបាយការណ៍មិនត្រឹមត្រូវ ឬមិនមានទេ។ សូមពិនិត្យជួរទី ៦ ក្នុងឯកសារ Excel។',
                ], 422);
            }

            // =====================================================
            // 6. VALIDATE REPORT YEAR
            // =====================================================

            $selectedYear = (int) $ministry->year;

            // Return HTTP 422 directly for year mismatch.

            if ($reportYear !== $selectedYear) {

                $message = "ឆ្នាំចាប់ផ្តើមរបាយការណ៍ FWCMS មិនត្រូវគ្នានឹងឆ្នាំរបស់ក្រសួងទេ! "
                    . "ឆ្នាំដែលបានជ្រើសរើសសម្រាប់ក្រសួងគឺ {$selectedYear} "
                    . "ប៉ុន្តែឆ្នាំចាប់ផ្តើមក្នុងឯកសារ Excel គឺ {$reportYear}។ "
                    . "សូមជ្រើសរើសឯកសារដែលមានឆ្នាំត្រឹមត្រូវ រួចសាកល្បងម្តងទៀត។";

                return response()->json([
                    'success'       => false,
                    'type'          => 'YEAR_MISMATCH',
                    'message'       => $message,
                    'selected_year' => $selectedYear,
                    'report_year'   => $reportYear,
                    'report_date'   => $reportDate,
                ], 422);
            }

            // =====================================================
            // 7. READ SERVICE CODE MAPPING
            // =====================================================

            /*
         * Excel service-code cells:
         *
         * D7  -> G
         * I7  -> L
         * N7  -> Q
         * S7  -> V
         * X7  -> X
         * Z7  -> AC
         * AE7 -> AE
         */

            $serviceMapping = $this->getFWCMSServiceMapping($worksheet);

            $serviceColumns = [
                'G',
                'L',
                'Q',
                'V',
                'X',
                'AC',
                'AE',
            ];

            // =====================================================
            // 8. CHECK MISSING SERVICE CODES
            // =====================================================

            $missingColumns = [];

            foreach ($serviceColumns as $column) {

                $serviceCode = trim(
                    (string) ($serviceMapping[$column] ?? '')
                );

                if ($serviceCode === '') {
                    $missingColumns[] = $column;
                }
            }

            if (!empty($missingColumns)) {
                return response()->json([
                    'success' => false,
                    'message' => 'រកមិនឃើញលេខកូដសេវាសាធារណៈមួយចំនួនក្នុងឯកសារ Excel ទេ។ សូមពិនិត្យព័ត៌មាននៅក្នុងឯកសារ។',
                    'missing_columns' => $missingColumns,
                ], 422);
            }

            // =====================================================
            // 9. FIND MATCHING PUBLIC SERVICES
            // =====================================================

            $serviceCodes = array_values(array_unique(
                array_map(
                    fn($code) => trim((string) $code),
                    array_intersect_key(
                        $serviceMapping,
                        array_flip($serviceColumns)
                    )
                )
            ));

            $publicServices = PublicService::query()
                ->whereIn('service_code', $serviceCodes)
                ->get()
                ->keyBy(function ($service) {
                    return trim((string) $service->service_code);
                });

            $missingCodes = [];

            foreach ($serviceColumns as $column) {

                $serviceCode = trim(
                    (string) $serviceMapping[$column]
                );

                if (!$publicServices->has($serviceCode)) {
                    $missingCodes[] = $serviceCode;
                }
            }

            if (!empty($missingCodes)) {
                return response()->json([
                    'success' => false,
                    'message' => 'លេខកូដសេវាសាធារណៈមួយចំនួនក្នុងឯកសារ Excel មិនមានក្នុងប្រព័ន្ធទេ។ សូមពិនិត្យលេខកូដសេវាឡើងវិញ។',
                    'missing_codes' => array_values(
                        array_unique($missingCodes)
                    ),
                ], 422);
            }

            // =====================================================
            // 10. BUILD SERVICE DETAILS
            // =====================================================

            $serviceDetails = [];

            foreach ($serviceColumns as $column) {

                $serviceCode = trim(
                    (string) $serviceMapping[$column]
                );

                $service = $publicServices->get($serviceCode);

                $serviceDetails[$column] = [
                    'service_code'  => $service->service_code,
                    'service_name'  => $service->service_name,
                    'service_price' => $service->service_price,
                ];
            }

            // =====================================================
            // 11. CHECK DUPLICATE BY REPORT YEAR
            // =====================================================

            // Only one FWCMS report per ministry, bank and year.

            $duplicate = Store::query()
                ->where('ministry_id', $ministry->id)
                ->where('system_name', 'FWCMS')
                ->where('bank_categorie_id', $bankCategory->id)
                ->whereYear('report_date', $reportYear)
                ->exists();

            // =====================================================
            // 12. DEFINE EXCEL ROW RANGES
            // =====================================================

            // Rows 12 and 13.
            // Skip row 14.
            // Continue from row 15.

            $rowRanges = [];

            if ($lastRow >= 12) {
                $rowRanges[] = [12, min(13, $lastRow)];
            }

            if ($lastRow >= 15) {
                $rowRanges[] = [15, $lastRow];
            }

            // =====================================================
            // 13. HELPER FUNCTIONS
            // =====================================================

            $numeric = function ($value): float {

                if ($value === null) {
                    return 0;
                }

                $value = trim((string) $value);

                if ($value === '') {
                    return 0;
                }

                $khmerDigits = [
                    '០' => '0',
                    '១' => '1',
                    '២' => '2',
                    '៣' => '3',
                    '៤' => '4',
                    '៥' => '5',
                    '៦' => '6',
                    '៧' => '7',
                    '៨' => '8',
                    '៩' => '9',
                ];

                $value = strtr($value, $khmerDigits);

                $value = str_replace(
                    [',', ' ', "\xc2\xa0"],
                    '',
                    $value
                );

                return is_numeric($value)
                    ? (float) $value
                    : 0;
            };

            $isBlank = function ($value): bool {

                if ($value === null) {
                    return true;
                }

                $value = str_replace(
                    "\xc2\xa0",
                    ' ',
                    (string) $value
                );

                return trim($value) === '';
            };

            // =====================================================
            // 14. READ EXCEL DATA
            // =====================================================

            $rows = [];

            foreach ($rowRanges as [$startRow, $endRow]) {

                if ($startRow > $endRow) {
                    continue;
                }

                for (
                    $rowNumber = $startRow;
                    $rowNumber <= $endRow;
                    $rowNumber++
                ) {

                    // Sequence number - Column A
                    $seqNo = $worksheet
                        ->getCell("A{$rowNumber}")
                        ->getFormattedValue();

                    // Department - Column B
                    $serviceDepartment = $worksheet
                        ->getCell("B{$rowNumber}")
                        ->getFormattedValue();

                    $serviceValues = [];

                    $allQuantitiesBlank = true;

                    foreach ($serviceColumns as $column) {

                        $cellValue = $worksheet
                            ->getCell("{$column}{$rowNumber}")
                            ->getCalculatedValue();

                        if (!$isBlank($cellValue)) {
                            $allQuantitiesBlank = false;
                        }

                        $serviceValues[$column] = $numeric($cellValue);
                    }

                    // Skip completely empty rows.
                    if (
                        $isBlank($seqNo) &&
                        $isBlank($serviceDepartment) &&
                        $allQuantitiesBlank
                    ) {
                        continue;
                    }

                    $rows[] = [
                        'excel_row' => $rowNumber,
                        'seq_no' => $seqNo,
                        'service_department' => trim(
                            (string) ($serviceDepartment ?? '')
                        ),
                        'service_values' => $serviceValues,
                    ];
                }
            }

            // =====================================================
            // 15. RETURN PREVIEW RESPONSE
            // =====================================================

            return response()->json([

                'success' => true,

                'message' => $duplicate
                    ? 'របាយការណ៍ FWCMS សម្រាប់ក្រសួង ធនាគារ និងឆ្នាំនេះមានក្នុងប្រព័ន្ធរួចហើយ។'
                    : 'ការបង្ហាញទិន្នន័យរបាយការណ៍ FWCMS ជាមុនបានជោគជ័យ។',

                'ministry_id' => $ministry->id,

                'ministry_name' => $ministry->name ?? null,

                'selected_year' => $selectedYear,

                'report_year' => $reportYear,

                'bank_code' => $bankCategory->bank_code,

                'bank_category_id' => $bankCategory->id,

                'report_name' => $reportName,

                'report_date' => $reportDate,

                'service_mapping' => $serviceMapping,

                'service_details' => $serviceDetails,

                'is_duplicate' => $duplicate,

                'can_import' => !$duplicate && count($rows) > 0,

                'total_rows' => count($rows),

                'rows' => $rows,

            ]);
        } catch (\Throwable $e) {

            Log::error('FWCMS PREVIEW ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'ministry_params' => $params,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'មានបញ្ហាក្នុងការបង្ហាញទិន្នន័យរបាយការណ៍ FWCMS ជាមុន។ សូមពិនិត្យឯកសារ Excel និងសាកល្បងម្តងទៀត។',
                'error' => config('app.debug')
                    ? $e->getMessage()
                    : null,
            ], 500);
        }
    }

    public function importFWCMS(Request $request, $params)
    {
        try {

            // =====================================================
            // 1. VALIDATION
            // =====================================================

            $validator = Validator::make($request->all(), [
                'bank_code'     => 'required',
                'source_file'   => 'required|file|mimes:xlsx,xls,csv|max:10240',
                'selected_rows' => 'required|json',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            // =====================================================
            // 2. DECODE MINISTRY
            // =====================================================

            $id = decode_params($params);

            $ministry = Ministry::query()
                ->where('id', $id)
                ->first();

            if (!$ministry) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ministry not found.',
                ], 404);
            }

            // =====================================================
            // 3. FIND BANK CATEGORY
            // =====================================================

            $bankValue = trim((string) $request->input('bank_code'));

            $bank = BankCategory::query()
                ->where(function ($query) use ($bankValue) {
                    $query->where('id', $bankValue)
                        ->orWhere('bank_code', $bankValue);
                })
                ->first();

            if (!$bank) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected bank does not exist.',
                    'submitted_bank_value' => $bankValue,
                ], 422);
            }

            // =====================================================
            // 4. LOAD EXCEL FILE
            // =====================================================

            $file = $request->file('source_file');

            $spreadsheet = IOFactory::load($file->getRealPath());

            $worksheet = $spreadsheet->getActiveSheet();

            $lastRow = $worksheet->getHighestDataRow();

            // =====================================================
            // 5. READ REPORT METADATA FROM EXCEL
            // =====================================================

            $metadata = $this->getFWCMSReportMetadata($worksheet);

            $reportName = $metadata['report_name'];
            $reportDate = $metadata['report_date'];
            $reportYear = $metadata['report_year'];

            // =====================================================
            // 6. SERVICE COLUMN CONFIGURATION
            // =====================================================

            $serviceColumns = [
                'G',
                'L',
                'Q',
                'V',
                'X',
                'AC',
                'AE',
            ];

            // =====================================================
            // 7. READ SERVICE MAPPING FROM EXCEL
            // =====================================================

            $serviceMapping = $this->getFWCMSServiceMapping($worksheet);

            $normalizedMapping = [];

            $missingColumns = [];

            foreach ($serviceColumns as $column) {

                $serviceCode = trim(
                    (string) ($serviceMapping[$column] ?? '')
                );

                if ($serviceCode === '') {
                    $missingColumns[] = $column;
                    continue;
                }

                $normalizedMapping[$column] = $serviceCode;
            }

            if (!empty($missingColumns)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service codes are missing in the FWCMS Excel file.',
                    'missing_columns' => $missingColumns,
                    'service_mapping' => $serviceMapping,
                ], 422);
            }

            // =====================================================
            // 8. LOOKUP PUBLIC SERVICES
            // =====================================================

            $selectedCodes = array_values(
                array_unique($normalizedMapping)
            );

            $publicServices = PublicService::query()
                ->whereIn('service_code', $selectedCodes)
                ->get()
                ->keyBy(function ($service) {
                    return trim((string) $service->service_code);
                });

            $missingCodes = [];

            foreach ($normalizedMapping as $column => $serviceCode) {

                if (!$publicServices->has($serviceCode)) {
                    $missingCodes[] = $serviceCode;
                }
            }

            if (!empty($missingCodes)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Some FWCMS service codes do not exist in Public Services.',
                    'missing_codes' => array_values(array_unique($missingCodes)),
                ], 422);
            }

            // =====================================================
            // 9. DECODE SELECTED EXCEL ROWS
            // =====================================================

            $selectedRows = json_decode(
                $request->input('selected_rows'),
                true
            );

            if (!is_array($selectedRows) || empty($selectedRows)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please select at least one Excel row.',
                ], 422);
            }

            // Normalize selected row numbers to integers.
            $selectedRows = array_values(array_unique(array_filter(
                array_map(function ($row) {
                    $validated = filter_var($row, FILTER_VALIDATE_INT);

                    return $validated === false ? null : (int) $validated;
                }, $selectedRows),
                function ($row) {
                    return $row !== null;
                }
            )));

            // Only accept rows 12, 13 and 15 onwards.
            // Row 14 is excluded.
            $selectedRows = array_values(array_filter(
                $selectedRows,
                function ($row) use ($lastRow) {
                    return (
                        ($row === 12 || $row === 13 || $row >= 15)
                        && $row <= $lastRow
                    );
                }
            ));

            sort($selectedRows);

            if (empty($selectedRows)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid Excel rows were selected.',
                ], 422);
            }

            // =====================================================
            // 10. DUPLICATE STORE VALIDATION
            // =====================================================

            $duplicateStore = Store::query()
                ->where('ministry_id', $ministry->id)
                ->where('system_name', 'FWCMS')
                ->where('bank_categorie_id', $bank->id)
                ->where('report_name', $reportName)
                ->whereDate('report_date', $reportDate)
                ->first();

            if ($duplicateStore) {
                return response()->json([
                    'success' => false,
                    'message' => 'This FWCMS report has already been imported for the selected bank and report date.',
                    'report_name' => $reportName,
                    'report_date' => $reportDate,
                ], 422);
            }

            // =====================================================
            // 11. QUANTITY HELPER
            // =====================================================

            $getQuantity = function ($value) {

                if ($value === null || trim((string) $value) === '') {
                    return 0;
                }

                $khmerDigits = [
                    '០' => '0',
                    '១' => '1',
                    '២' => '2',
                    '៣' => '3',
                    '៤' => '4',
                    '៥' => '5',
                    '៦' => '6',
                    '៧' => '7',
                    '៨' => '8',
                    '៩' => '9',
                ];

                $value = strtr(
                    trim((string) $value),
                    $khmerDigits
                );

                $value = str_replace(
                    [',', ' ', "\xc2\xa0"],
                    '',
                    $value
                );

                return is_numeric($value)
                    ? (float) $value
                    : 0;
            };

            // =====================================================
            // 12. VALIDATE SELECTED ROWS AGAINST EXCEL
            // =====================================================

            $validRows = [];

            foreach ($selectedRows as $rowNumber) {

                $seqNo = $worksheet
                    ->getCell('A' . $rowNumber)
                    ->getCalculatedValue();

                $department = $worksheet
                    ->getCell('B' . $rowNumber)
                    ->getFormattedValue();

                $quantities = [];

                $hasQuantity = false;

                foreach ($serviceColumns as $column) {

                    $value = $worksheet
                        ->getCell($column . $rowNumber)
                        ->getCalculatedValue();

                    $quantity = $getQuantity($value);

                    $quantities[$column] = $quantity;

                    if ($quantity > 0) {
                        $hasQuantity = true;
                    }
                }

                // Skip completely empty rows.
                if (
                    trim((string) $seqNo) === '' &&
                    trim((string) $department) === '' &&
                    !$hasQuantity
                ) {
                    continue;
                }

                $validRows[] = [
                    'excel_row' => $rowNumber,
                    'seq_no' => $seqNo,
                    'service_department' => trim((string) $department),
                    'quantities' => $quantities,
                ];
            }

            if (empty($validRows)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid data was found in the selected Excel rows.',
                ], 422);
            }

            // =====================================================
            // 13. DATABASE TRANSACTION
            // =====================================================

            $result = DB::transaction(function () use (
                $ministry,
                $bank,
                $reportName,
                $reportDate,
                $publicServices,
                $normalizedMapping,
                $serviceColumns,
                $validRows
            ) {

                // ---------------------------------------------
                // 13.1 CHECK DUPLICATE AGAIN INSIDE TRANSACTION
                // ---------------------------------------------

                $duplicateStore = Store::query()
                    ->where('ministry_id', $ministry->id)
                    ->where('system_name', 'FWCMS')
                    ->where('bank_categorie_id', $bank->id)
                    ->where('report_name', $reportName)
                    ->whereDate('report_date', $reportDate)
                    ->exists();

                if ($duplicateStore) {
                    throw new \RuntimeException(
                        'This FWCMS report has already been imported.'
                    );
                }

                // ---------------------------------------------
                // 13.2 CREATE STORE
                // ---------------------------------------------

                $store = Store::create([
                    'ministry_id' => $ministry->id,
                    'system_name' => 'FWCMS',
                    'bank_categorie_id' => $bank->id,
                    'report_name' => $reportName,
                    'report_date' => $reportDate,
                ]);

                $importedCount = 0;
                $importedQuantity = 0;
                $importedAmount = 0;

                // ---------------------------------------------
                // 13.3 IMPORT EACH SELECTED EXCEL ROW
                // ---------------------------------------------

                foreach ($validRows as $row) {

                    $seqNo = $row['seq_no'];

                    $serviceDepartment = $row['service_department'];

                    $quantities = $row['quantities'];

                    foreach ($serviceColumns as $column) {

                        $serviceCode = $normalizedMapping[$column];

                        $publicService = $publicServices->get(
                            $serviceCode
                        );

                        if (!$publicService) {
                            continue;
                        }

                        $unitQty = (float) (
                            $quantities[$column] ?? 0
                        );

                        // Skip zero or negative quantities.
                        if ($unitQty <= 0) {
                            continue;
                        }

                        // -------------------------------------
                        // ACCOUNT SUB VALIDATION
                        // -------------------------------------

                        if (empty($publicService->account_sub_id)) {
                            throw new \RuntimeException(
                                'Missing account_sub_id for service code: '
                                    . $publicService->service_code
                            );
                        }

                        // -------------------------------------
                        // SERVICE PRICE
                        // -------------------------------------

                        $serviceFee = (float) (
                            $publicService->service_price ?? 0
                        );

                        // -------------------------------------
                        // TOTAL PAID
                        // -------------------------------------

                        $totalPaid = $serviceFee * $unitQty;

                        // -------------------------------------
                        // PERCENTAGES
                        // -------------------------------------

                        $percentageNational = (float) (
                            $publicService->percentage_national ?? 0
                        );

                        $percentageMlvt = (float) (
                            $publicService->percentage_mlvt ?? 0
                        );

                        $percentagePfm = (float) (
                            $publicService->percentage_pfm ?? 0
                        );

                        $percentageInterior = (float) (
                            $publicService->percentage_interior ?? 0
                        );

                        $percentageMef = (float) (
                            $publicService->percentage_mef ?? 0
                        );

                        // -------------------------------------
                        // ALLOCATION AMOUNTS
                        // -------------------------------------

                        $allocNational = (
                            $totalPaid * $percentageNational
                        ) / 100;

                        $allocMlvt = (
                            $totalPaid * $percentageMlvt
                        ) / 100;

                        $allocPfm = (
                            $totalPaid * $percentagePfm
                        ) / 100;

                        $allocInterior = (
                            $totalPaid * $percentageInterior
                        ) / 100;

                        $allocMef = (
                            $totalPaid * $percentageMef
                        ) / 100;

                        // -------------------------------------
                        // CREATE SETTLEMENT ITEM
                        // -------------------------------------

                        SettlementItems::create([

                            'ministry_id' => $ministry->id,

                            'store_id' => $store->id,

                            'seq_no' => $seqNo,

                            'service_department' => $serviceDepartment,

                            'account_sub_id' => $publicService->account_sub_id,

                            'service_code' => $publicService->service_code,

                            'service_name' => $publicService->service_name,

                            'service_fee' => $serviceFee,

                            'unit_qty' => $unitQty,

                            'total_paid' => $totalPaid,

                            'percentage_national' => $percentageNational,

                            'percentage_mlvt' => $percentageMlvt,

                            'percentage_pfm' => $percentagePfm,

                            'percentage_interior' => $percentageInterior,

                            'percentage_mef' => $percentageMef,

                            'alloc_national' => $allocNational,

                            'alloc_mlvt' => $allocMlvt,

                            'alloc_pfm' => $allocPfm,

                            'alloc_interior' => $allocInterior,

                            'alloc_mef' => $allocMef,

                        ]);

                        $importedCount++;

                        $importedQuantity += $unitQty;

                        $importedAmount += $totalPaid;
                    }
                }

                // ---------------------------------------------
                // 13.4 CHECK IMPORTED RECORDS
                // ---------------------------------------------

                if ($importedCount === 0) {
                    throw new \RuntimeException(
                        'No settlement items were created. Please check the selected Excel quantities.'
                    );
                }

                return [
                    'store_id' => $store->id,
                    'imported_count' => $importedCount,
                    'imported_quantity' => $importedQuantity,
                    'imported_amount' => $importedAmount,
                ];
            });

            // =====================================================
            // 14. SUCCESS RESPONSE
            // =====================================================

            return response()->json([
                'success' => true,
                'message' => 'FWCMS revenue imported successfully.',

                'store_id' => $result['store_id'],

                'ministry_id' => $ministry->id,

                'bank_category_id' => $bank->id,

                'report_name' => $reportName,

                'report_date' => $reportDate,

                'report_year' => $reportYear,

                'imported_count' => $result['imported_count'],

                'imported_quantity' => $result['imported_quantity'],

                'imported_amount' => $result['imported_amount'],

                'service_mapping' => $normalizedMapping,

                'selected_rows' => $selectedRows,
            ]);
        } catch (\Throwable $e) {

            // =====================================================
            // 15. ERROR LOG
            // =====================================================

            Log::error('FWCMS IMPORT ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'ministry_params' => $params,
                'request_data' => $request->except([
                    'source_file',
                ]),
            ]);

            return response()->json([
                'success' => false,
                'message' => config('app.debug')
                    ? $e->getMessage()
                    : 'An error occurred while importing FWCMS data.',
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('revenue::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function storeCamDX(Request $request, $params)
    {
        $id = decode_params($params);

        $ministry = Ministry::where('id', $id)->first();


        $validated = $request->validate([
            'bank_code'    => 'required|exists:bank_categories,id',
            'service_code' => 'required|exists:public_services,service_code',
            'unit_qty'     => 'required|integer|min:1',
            'report_name'  => 'required|string|max:255',
            'report_date'  => 'required|date',
        ]);

        // Ensure report date belongs to selected ministry year
        if ((int) date('Y', strtotime($validated['report_date'])) !== (int) $ministry->year) {

            return back()->withInput()->with(
                'error',
                'កាលបរិច្ឆេទរបាយការណ៍មិនត្រូវនឹងឆ្នាំរបស់ប្រព័ន្ធ។'
            );
        }

        $service = PublicService::where('service_code', $validated['service_code'])
            ->firstOrFail();

        $exists = Store::where('ministry_id', $ministry->id)
            ->where('system_name', 'CamDX')
            ->where('bank_categorie_id', $validated['bank_code'])
            ->whereDate('report_date', $validated['report_date'])
            ->exists();

        if ($exists) {
            flash()
                ->translate('km')
                ->option('timeout', 3000)
                ->error(
                    'របាយការណ៍ CamDX សម្រាប់ធនាគារនេះ និងកាលបរិច្ឆេទនេះ មានរួចហើយ។',
                    'បញ្ហា'
                )
                ->flash();

            return back()->withInput();
        }

        $unitQty = (int) $validated['unit_qty'];
        $serviceFee = (float) $service->service_price;
        $totalPaid = $serviceFee * $unitQty;

        $percentages = [
            'national' => (float) ($service->percentage_national ?? 0),
            'mlvt'     => (float) ($service->percentage_mlvt ?? 0),
            'pfm'      => (float) ($service->percentage_pfm ?? 0),
            'interior' => (float) ($service->percentage_interior ?? 0),
            'mef'      => (float) ($service->percentage_mef ?? 0),
        ];

        try {
            DB::transaction(function () use (
                $validated,
                $ministry,
                $service,
                $unitQty,
                $serviceFee,
                $totalPaid,
                $percentages
            ) {
                $store = Store::create([
                    'ministry_id'       => $ministry->id,
                    'system_name'       => 'CamDX',
                    'bank_categorie_id' => $validated['bank_code'],
                    'report_name'       => $validated['report_name'],
                    'report_date'       => $validated['report_date'],
                ]);

                SettlementItems::create([
                    'ministry_id' => $ministry->id,
                    'store_id'    => $store->id,
                    'seq_no'      => 1,

                    'service_code' => $service->service_code,
                    'service_name' => $service->service_name,
                    'service_fee'  => $serviceFee,
                    'unit_qty'     => $unitQty,
                    'total_paid'   => $totalPaid,

                    'alloc_national' => $totalPaid * $percentages['national'] / 100,
                    'alloc_mlvt'     => $totalPaid * $percentages['mlvt'] / 100,
                    'alloc_pfm'      => $totalPaid * $percentages['pfm'] / 100,
                    'alloc_interior' => $totalPaid * $percentages['interior'] / 100,
                    'alloc_mef'      => $totalPaid * $percentages['mef'] / 100,
                ]);
            });

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->success('success_msg', 'successful')
                ->flash();

            return back();
        } catch (\Throwable $e) {
            report($e);

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->error($e->getMessage(), 'បញ្ហា')
                ->flash();

            return back()->withInput();
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($params, $id): View
    {
        // 1. Decode route parameters
        $ministryId = decode_params($params);
        $storeId = decode_params($id);

        // 2. Get Ministry
        $ministry = Ministry::findOrFail($ministryId);

        // 3. Get Store / Report
        $store = Store::where('id', $storeId)
            ->where('ministry_id', $ministryId)
            ->firstOrFail();

        // 4. Get imported settlement items
        $settlementItems = SettlementItems::where('store_id', $storeId)
            ->where('ministry_id', $ministryId)
            ->orderBy('seq_no')
            ->get();

        // 5. Calculate total amount
        $totalAmount = $settlementItems->sum(function ($item) {
            return (float) $item->service_fee * (float) $item->unit_qty;
        });

        // 6. Return view
        return view('revenue::revenue.show', [
            'params' => $params,
            'ministry' => $ministry,
            'store' => $store,
            'settlementItems' => $settlementItems,
            'totalAmount' => $totalAmount,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('revenue::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($params, $id)
    {
        //
        $id = decode_params($id);
        $store = Store::where('id', $id)->first();

        $store->delete();

        flash()
            ->translate('en')
            ->option('timeout', 2000)
            ->error('delete_msg', 'delete')
            ->flash();

        return redirect()->route('revenueSettlement.index', $params);
    }

    // =====================================================
    // 1. CONFIG
    // =====================================================
    private function getLACMSColumnConfig(): array
    {
        return [
            'report_name_row' => 6,
            'header_row' => 10,
            'start_row'  => 13,
            'columns' => [
                'seq_no'       => 'A',
                'service_name' => 'B',
                'service_fee'  => 'C',
                'unit_qty'     => 'D',
                'service_code' => 'N',
            ],
            'headers' => [
                'seq_no'       => ['ល.រ'],

                'service_name' => ['រាយនាមសេវាសាធារណៈ', 'រាយនាមសេវាសាធារណៈ:'],
                'service_fee'  => ['តម្លៃសេវា'],
                'unit_qty'     => ['ឯកតាអនុវត្ត'],
                'service_code' => ['លេខកូដសេវា'],
            ],
        ];
    }

    // =====================================================
    // 2. PREVIEW
    // =====================================================

    public function previewLACMS(Request $request, $params)
    {
        $validator = $this->lacmsValidator($request, false);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => __('lacms.check_info'),
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            // Ministry
            $ministry = Ministry::where('id', decode_params($params))->first();

            if (!$ministry) {
                return response()->json([
                    'success' => false,
                    'message' => __('lacms.ministry_not_found'),
                ], 404);
            }

            // Bank
            $bankCategory = BankCategory::find($request->bank_code);

            if (!$bankCategory) {
                return response()->json([
                    'success' => false,
                    'message' => __('lacms.bank_not_found'),
                ], 422);
            }

            // Excel
            $worksheet = IOFactory::load(
                $request->file('source_file')->getRealPath()
            )->getActiveSheet();

            // Column layout
            $columnValidation = $this->validateLACMSColumns($worksheet);

            if (!$columnValidation['is_valid']) {
                return response()->json([
                    'success'       => false,
                    'can_import'    => false,
                    'message'       => __('lacms.column_incorrect'),
                    'column_errors' => $columnValidation['errors'],
                ], 422);
            }

            // Metadata
            $metadata   = $this->getLACMSReportMetadata($worksheet);
            $reportName = $metadata['report_name'];
            $reportDate = $metadata['report_date'];

            // Get selected year from your decoded params structure.
            $selectedYear = $ministry->year;

            $this->validateLACMSReportYear(
                $metadata['report_date'],
                $selectedYear
            );

            // Duplicate report
            $duplicate = $this->lacmsReportExists(
                $ministry->id,
                $bankCategory->id,
                $reportDate
            );

            // Rows
            $validation = $this->validateLACMSExcelRows($worksheet);
            $rows = collect($validation['rows']);

            if ($duplicate) {
                $rows = $rows->map(function ($row) {
                    $row['is_valid'] = false;
                    $row['status']   = 'INVALID';
                    $row['errors'][] = __('lacms.already_imported');
                    $row['reason']   = implode(' ', $row['errors']);

                    return $row;
                });
            }

            $validRows   = $rows->where('is_valid', true)->values();
            $invalidRows = $rows->where('is_valid', false)->values();

            $response = [
                'success' => true,
                'message' => $duplicate
                    ? __('lacms.duplicate_report')
                    : __('lacms.preview_done'),

                'ministry_id'   => $ministry->id,
                'ministry_name' => $ministry->name ?? null,

                'bank_code' => $bankCategory->id,
                'bank_name' => $bankCategory->bank_name ?? null,

                'report_name' => $reportName,
                'report_date' => $reportDate,

                'is_duplicate' => $duplicate,
                'can_import'   => !$duplicate && $validRows->isNotEmpty(),

                'total_rows'   => $rows->count(),
                'valid_rows'   => $validRows->count(),
                'invalid_rows' => $invalidRows->count(),

                'rows' => $rows->values(),

                'valid_excel_rows' => $duplicate
                    ? []
                    : $validRows->pluck('excel_row')->values(),

                'invalid_details' => $invalidRows->values(),
            ];

            return response()->json(
                $this->cleanUtf8($response),
                200,
                [],
                JSON_INVALID_UTF8_SUBSTITUTE
            );
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => __('lacms.preview_failed'),
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    // =====================================================
    // 3. IMPORT
    // =====================================================

    public function importLACMS(Request $request, $params)
    {
        $validator = $this->lacmsValidator($request, true);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => __('lacms.check_info'),
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            // Ministry
            $ministry = Ministry::where('id', decode_params($params))->first();

            if (!$ministry) {
                return response()->json([
                    'success' => false,
                    'message' => __('lacms.ministry_not_found'),
                ], 404);
            }

            // Bank
            $bankCategory = BankCategory::find($request->bank_code);

            if (!$bankCategory) {
                return response()->json([
                    'success' => false,
                    'message' => __('lacms.bank_not_found'),
                ], 422);
            }

            // Selected rows
            $decoded = json_decode($request->selected_rows, true);

            if (!is_array($decoded) || empty($decoded)) {
                return response()->json([
                    'success' => false,
                    'message' => __('lacms.select_row'),
                ], 422);
            }

            $startRow = $this->getLACMSColumnConfig()['start_row'];

            $selectedRows = collect($decoded)
                ->map(fn($row) => filter_var($row, FILTER_VALIDATE_INT))
                ->filter(fn($row) => $row !== false && $row >= $startRow)
                ->map(fn($row) => (int) $row)
                ->unique()
                ->values()
                ->all();

            if (empty($selectedRows)) {
                return response()->json([
                    'success' => false,
                    'message' => __('lacms.no_valid_row'),
                ], 422);
            }

            // Excel
            $worksheet = IOFactory::load(
                $request->file('source_file')->getRealPath()
            )->getActiveSheet();

            $lastRow = $worksheet->getHighestDataRow();

            foreach ($selectedRows as $rowNumber) {
                if ($rowNumber > $lastRow) {
                    return response()->json([
                        'success' => false,
                        'message' => __('lacms.row_not_exist', ['row' => $rowNumber]),
                    ], 422);
                }
            }

            // Column layout
            $columnValidation = $this->validateLACMSColumns($worksheet);

            if (!$columnValidation['is_valid']) {
                return response()->json([
                    'success'       => false,
                    'message'       => __('lacms.import_column_incorrect'),
                    'column_errors' => $columnValidation['errors'],
                ], 422);
            }

            // Metadata
            $metadata   = $this->getLACMSReportMetadata($worksheet);
            $reportName = $metadata['report_name'];
            $reportDate = $metadata['report_date'];

            // Duplicate report
            if ($this->lacmsReportExists($ministry->id, $bankCategory->id, $reportDate)) {
                return response()->json([
                    'success' => false,
                    'message' => __('lacms.duplicate_report'),
                    'errors'  => [
                        'report_date' => [__('lacms.duplicate_report')],
                    ],
                ], 422);
            }

            // Revalidate selected rows
            $validation = $this->validateLACMSExcelRows($worksheet, $selectedRows);
            $rows = collect($validation['rows']);

            if ($rows->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => __('lacms.no_data'),
                ], 422);
            }

            $invalidRows = $rows->where('is_valid', false)->values();

            if ($invalidRows->isNotEmpty()) {
                return response()->json([
                    'success'       => false,
                    'message'       => __('lacms.invalid_selected'),
                    'invalid_count' => $invalidRows->count(),
                    'invalid_rows'  => $invalidRows->map(fn($row) => [
                        'excel_row'    => $row['excel_row'],
                        'service_code' => $row['service_code'],
                        'errors'       => $row['errors'],
                        'reason'       => $row['reason'],
                    ])->values(),
                ], 422);
            }

            $serviceMap    = $validation['service_map'];
            $rowsToImport  = $rows->values()->all();
            $importedCount = 0;
            $storeId       = null;

            DB::transaction(function () use (
                $rowsToImport,
                $serviceMap,
                $ministry,
                $bankCategory,
                $reportName,
                $reportDate,
                &$importedCount,
                &$storeId
            ) {
                // Re-check inside the transaction (race condition guard)
                $exists = Store::where('ministry_id', $ministry->id)
                    ->where('system_name', 'LACMS')
                    ->where('bank_categorie_id', $bankCategory->id)
                    ->whereDate('report_date', $reportDate)
                    ->lockForUpdate()
                    ->exists();

                if ($exists) {
                    throw new \RuntimeException(__('lacms.duplicate_report'));
                }

                $store = Store::create([
                    'ministry_id'       => $ministry->id,
                    'system_name'       => 'LACMS',
                    'bank_categorie_id' => $bankCategory->id,
                    'report_name'       => $reportName,
                    'report_date'       => $reportDate,
                ]);

                $storeId = $store->id;

                foreach ($rowsToImport as $row) {
                    $serviceCode   = trim((string) $row['service_code']);
                    $publicService = $serviceMap->get($serviceCode);

                    if (!$publicService) {
                        throw new \RuntimeException(
                            __('lacms.code_not_found') . " ({$serviceCode})"
                        );
                    }

                    $serviceFee = (float) $row['service_fee'];
                    $unitQty    = (float) $row['unit_qty'];
                    $totalPaid  = $serviceFee * $unitQty;

                    $national = (float) ($publicService->percentage_national ?? 0);
                    $mlvt     = (float) ($publicService->percentage_mlvt ?? 0);
                    $pfm      = (float) ($publicService->percentage_pfm ?? 0);
                    $interior = (float) ($publicService->percentage_interior ?? 0);
                    $mef      = (float) ($publicService->percentage_mef ?? 0);

                    SettlementItems::create([
                        'store_id'    => $store->id,
                        'ministry_id' => $ministry->id,

                        'seq_no'       => $row['seq_no'],
                        'service_code' => $publicService->service_code,
                        'service_name' => $publicService->service_name,

                        'service_fee' => $serviceFee,
                        'unit_qty'    => $unitQty,
                        'total_paid'  => $totalPaid,

                        'percentage_national' => $national,
                        'percentage_mlvt'     => $mlvt,
                        'percentage_pfm'      => $pfm,
                        'percentage_interior' => $interior,
                        'percentage_mef'      => $mef,

                        'alloc_national' => $totalPaid * $national / 100,
                        'alloc_mlvt'     => $totalPaid * $mlvt / 100,
                        'alloc_pfm'      => $totalPaid * $pfm / 100,
                        'alloc_interior' => $totalPaid * $interior / 100,
                        'alloc_mef'      => $totalPaid * $mef / 100,
                    ]);

                    $importedCount++;
                }
            });

            return response()->json([
                'success'        => true,
                'message'        => __('lacms.import_success'),
                'store_id'       => $storeId,
                'report_name'    => $reportName,
                'report_date'    => $reportDate,
                'imported_count' => $importedCount,
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => __('lacms.import_failed'),
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    // =====================================================
    // 4. REQUEST VALIDATOR / DUPLICATE CHECK
    // =====================================================

    private function lacmsValidator(Request $request, bool $withRows)
    {
        $rules = [
            'bank_code'   => 'required|string|max:50',
            'source_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ];

        if ($withRows) {
            $rules['selected_rows'] = 'required|json';
        }

        return Validator::make($request->all(), $rules, [
            'bank_code.required'     => 'សូមជ្រើសរើសធនាគារ។',
            'source_file.required'   => 'សូមជ្រើសរើសឯកសារ Excel។',
            'source_file.mimes'      => 'អនុញ្ញាតតែឯកសារ XLSX, XLS និង CSV ប៉ុណ្ណោះ។',
            'source_file.max'        => 'ទំហំឯកសារមិនត្រូវលើស 10MB ទេ។',
            'selected_rows.required' => 'សូមជ្រើសរើសជួរដើម្បីនាំចូល។',
            'selected_rows.json'     => 'ទិន្នន័យជួរដែលបានជ្រើសរើសមិនត្រឹមត្រូវ។',
        ]);
    }

    private function lacmsReportExists($ministryId, $bankId, string $reportDate): bool
    {
        return Store::where('ministry_id', $ministryId)
            ->where('system_name', 'LACMS')
            ->where('bank_categorie_id', $bankId)
            ->whereDate('report_date', $reportDate)
            ->exists();
    }

    // =====================================================
    // 5. REPORT METADATA
    // =====================================================

    private function getLACMSReportMetadata($worksheet): array
    {
        $config  = $this->getLACMSColumnConfig();
        $nameRow = $config['report_name_row'] ?? 6;
        $limit   = max(1, $config['header_row'] - 1);

        // 1. Report name: first non-empty cell in row 6
        $reportName = '';

        $cols = array_values(array_unique($config['columns']));   // A, B, C, D, N

        foreach ($cols as $col) {
            $value = trim((string) $worksheet->getCell($col . $nameRow)->getFormattedValue());
            $value = preg_replace('/\s+/u', ' ', $value);

            if ($value !== '') {
                $reportName = $value;
                break;
            }
        }

        if ($reportName === '') {
            throw new \RuntimeException(__('lacms.report_name_required'));
        }

        // 2. Report date: scan all rows above the table header
        $lines = [];

        for ($r = 1; $r <= $limit; $r++) {
            foreach ($cols as $col) {
                $value = trim((string) $worksheet->getCell($col . $r)->getFormattedValue());

                if ($value !== '') {
                    $lines[] = $value;
                }
            }
        }

        $allText = implode(' ', $lines);

        try {
            $range      = $this->extractKhmerDateRange($allText);
            // $reportDate = $range['to'] ?? $this->extractDateFromText($allText);
            if (!empty($range['from'])) {
                // Only use Report From
                $reportDate = $range['from'];
            } else {
                $reportDate = $this->extractDateFromText($allText);
            }

            if (empty($reportDate)) {
                throw new \InvalidArgumentException('Report From date not found.');
            }
        } catch (\InvalidArgumentException $e) {
            throw new \RuntimeException(__('lacms.report_date_invalid'));
        }

        return [
            'report_name' => mb_substr($reportName, 0, 255),
            'report_date' => $reportDate,
        ];
    }

    // =====================================================
    // 6. COLUMN VALIDATION
    // =====================================================

    private function validateLACMSColumns($worksheet): array
    {
        $config    = $this->getLACMSColumnConfig();
        $columns   = $config['columns'];
        $headerRow = $config['header_row'];
        $startRow  = $config['start_row'];

        $errors = [];

        $normalize = fn($value) => mb_strtolower(trim((string) $value));

        $services = PublicService::select('service_code', 'service_name')->get();

        $knownCodes = $services->pluck('service_code')
            ->map($normalize)->filter()->unique()->flip();

        $knownNames = $services->pluck('service_name')
            ->map($normalize)->filter()->unique()->flip();

        // 1. Header positions
        foreach ($columns as $field => $column) {
            $actualHeader = $normalize(
                $worksheet->getCell($column . $headerRow)->getFormattedValue()
            );

            $expectedHeaders = array_map($normalize, $config['headers'][$field] ?? []);

            if ($actualHeader !== '' && !in_array($actualHeader, $expectedHeaders, true)) {
                $errors[] = [
                    'type'    => 'HEADER_MISMATCH',
                    'column'  => $column,
                    'field'   => $field,
                    'message' => __('lacms.header_mismatch', [
                        'column' => $column,
                        'field'  => $field,
                        'actual' => $actualHeader,
                    ]),
                ];
            }
        }

        // 2. Code / name position
        $codeColumn = $columns['service_code'];
        $nameColumn = $columns['service_name'];
        $lastRow    = $worksheet->getHighestDataRow();

        $codeMatches = $nameMatches = $codeNonEmpty = $nameNonEmpty = 0;

        for ($row = $startRow; $row <= $lastRow; $row++) {
            $codeValue = $normalize($worksheet->getCell($codeColumn . $row)->getFormattedValue());
            $nameValue = $normalize($worksheet->getCell($nameColumn . $row)->getFormattedValue());

            if ($codeValue !== '') {
                $codeNonEmpty++;
                if ($knownCodes->has($codeValue)) {
                    $codeMatches++;
                }
            }

            if ($nameValue !== '') {
                $nameNonEmpty++;
                if ($knownNames->has($nameValue)) {
                    $nameMatches++;
                }
            }
        }

        if ($codeNonEmpty > 0 && $nameMatches > 0 && $nameMatches >= $codeMatches) {
            $errors[] = [
                'type'    => 'COLUMN_SWAPPED',
                'column'  => $codeColumn,
                'field'   => 'service_code',
                'message' => __('lacms.code_col_has_names', ['column' => $codeColumn]),
            ];
        } elseif ($codeNonEmpty > 0 && $codeMatches === 0) {
            $errors[] = [
                'type'    => 'INVALID_SERVICE_CODE_COLUMN',
                'column'  => $codeColumn,
                'field'   => 'service_code',
                'message' => __('lacms.code_col_unknown', ['column' => $codeColumn]),
            ];
        }

        // if ($nameNonEmpty > 0 && $codeMatches > 0 && $nameMatches === 0) {
        //     $errors[] = [
        //         'type'    => 'COLUMN_SWAPPED',
        //         'column'  => $nameColumn,
        //         'field'   => 'service_name',
        //         'message' => __('lacms.name_col_has_codes', ['column' => $nameColumn]),
        //     ];
        // }

        // 3. Numeric columns
        foreach (['service_fee', 'unit_qty'] as $field) {
            $column = $columns[$field];

            for ($row = $startRow; $row <= $lastRow; $row++) {
                $value = trim((string) $worksheet->getCell($column . $row)->getFormattedValue());

                if ($value === '') {
                    continue;
                }

                if (!is_numeric(str_replace(',', '', $value))) {
                    $errors[] = [
                        'type'      => 'INVALID_NUMERIC_COLUMN',
                        'column'    => $column,
                        'field'     => $field,
                        'excel_row' => $row,
                        'message'   => __('lacms.numeric_invalid', [
                            'column' => $column,
                            'field'  => $field,
                            'row'    => $row,
                        ]),
                    ];

                    break;
                }
            }
        }

        return [
            'is_valid' => empty($errors),
            'errors'   => $errors,
        ];
    }

    // =====================================================
    // 7. ROW VALIDATION
    // =====================================================

    private function validateLACMSExcelRows($worksheet, ?array $selectedRows = null): array
    {
        $config   = $this->getLACMSColumnConfig();
        $columns  = $config['columns'];
        $startRow = $config['start_row'];
        $lastRow  = $worksheet->getHighestDataRow();

        $rows = [];

        // 1. Read ALL rows (so duplicates are detected file-wide)
        for ($rowNumber = $startRow; $rowNumber <= $lastRow; $rowNumber++) {
            $seqNo = trim((string) $worksheet
                ->getCell($columns['seq_no'] . $rowNumber)->getFormattedValue());

            $serviceCode = trim((string) $worksheet
                ->getCell($columns['service_code'] . $rowNumber)->getFormattedValue());

            $serviceName = trim((string) $worksheet
                ->getCell($columns['service_name'] . $rowNumber)->getFormattedValue());

            $rawFee = $worksheet
                ->getCell($columns['service_fee'] . $rowNumber)->getCalculatedValue();

            $rawQty = $worksheet
                ->getCell($columns['unit_qty'] . $rowNumber)->getCalculatedValue();

            if (
                $seqNo === '' && $serviceCode === '' && $serviceName === '' &&
                ($rawFee === null || $rawFee === '') &&
                ($rawQty === null || $rawQty === '')
            ) {
                continue;
            }

            $errors = [];

            if ($seqNo === '' || !is_numeric($seqNo)) {
                $errors[] = __('lacms.seq_invalid');
            }

            if ($serviceCode === '') {
                $errors[] = __('lacms.code_missing');
            }

            // Fee
            $feeText    = str_replace(',', '', trim((string) ($rawFee ?? '')));
            $serviceFee = null;

            if ($feeText === '' || !is_numeric($feeText)) {
                $errors[] = __('lacms.fee_invalid');
            } else {
                $serviceFee = (float) $feeText;

                if ($serviceFee < 0) {
                    $errors[] = __('lacms.fee_negative');
                }
            }

            // Quantity
            $qtyText = str_replace(',', '', trim((string) ($rawQty ?? '')));
            $unitQty = null;

            if ($qtyText === '' || !is_numeric($qtyText)) {
                $errors[] = __('lacms.qty_invalid');
            } else {
                $unitQty = (float) $qtyText;

                if ($unitQty < 0) {
                    $errors[] = __('lacms.qty_negative');
                } elseif ($unitQty == 0) {
                    $errors[] = __('lacms.qty_zero');
                }
            }

            $rows[] = [
                'excel_row'    => $rowNumber,
                'seq_no'       => $seqNo,
                'service_code' => $serviceCode,
                'service_name' => $serviceName,
                'service_fee'  => $serviceFee,
                'unit_qty'     => $unitQty,
                'total_paid'   => ($serviceFee !== null && $unitQty !== null)
                    ? $serviceFee * $unitQty
                    : 0,
                'is_valid' => empty($errors),
                'status'   => empty($errors) ? 'VALID' : 'INVALID',
                'errors'   => $errors,
                'reason'   => implode(' ', $errors),
            ];
        }

        // 2. Check codes against PublicService
        $serviceCodes = collect($rows)->pluck('service_code')->filter()->unique()->values();

        $serviceMap = PublicService::whereIn('service_code', $serviceCodes->all())
            ->get()
            ->keyBy(fn($service) => trim((string) $service->service_code));

        foreach ($rows as &$row) {
            if ($row['service_code'] === '') {
                continue;
            }

            $publicService = $serviceMap->get($row['service_code']);

            if (!$publicService) {
                $row['is_valid'] = false;
                $row['status']   = 'INVALID';
                $row['errors'][] = __('lacms.code_not_found');
                $row['reason']   = implode(' ', $row['errors']);
                continue;
            }

            $row['public_service_id']   = $publicService->id;
            $row['public_service_name'] = $publicService->service_name;
        }
        unset($row);

        // 3. Duplicate codes across the whole file
        $codeCounts = collect($rows)
            ->filter(fn($row) => $row['service_code'] !== '')
            ->countBy('service_code');

        foreach ($rows as &$row) {
            if ($row['service_code'] !== '' && $codeCounts->get($row['service_code'], 0) > 1) {
                $row['is_valid'] = false;
                $row['status']   = 'INVALID';
                $row['errors'][] = __('lacms.code_duplicate');
                $row['reason']   = implode(' ', $row['errors']);
            }
        }
        unset($row);

        // 4. Filter to selected rows only AFTER all checks
        if ($selectedRows !== null) {
            $rows = array_values(array_filter(
                $rows,
                fn($row) => in_array($row['excel_row'], $selectedRows, true)
            ));
        }

        return [
            'rows'        => $rows,
            'service_map' => $serviceMap,
        ];
    }

    // =====================================================
    // 8. DATE HELPERS
    // =====================================================

    private function extractKhmerDateRange(string $text): ?array
    {
        $text = $this->normalizeKhmerDigits($text);

        if (!preg_match_all(
            '/(\d{1,2})\s*ខែ\s*(\d{1,2})\s*ឆ្នាំ\s*(\d{4})/u',
            $text,
            $all,
            PREG_SET_ORDER
        )) {
            return null;
        }

        $dates = array_map(function ($m) {
            return Carbon::create(
                $this->fixYear((int) $m[3]),
                (int) $m[2],
                (int) $m[1]
            )->format('Y-m-d');
        }, $all);

        return [
            'from' => $dates[0],
            'to'   => end($dates),
        ];
    }

    private function extractDateFromText(string $text): string
    {
        $text = $this->normalizeKhmerDigits($text);
        $text = trim(preg_replace('/\s+/u', ' ', $text));

        $khmerMonths = [
            'មករា' => 1,
            'កុម្ភៈ' => 2,
            'មីនា' => 3,
            'មេសា' => 4,
            'ឧសភា' => 5,
            'មិថុនា' => 6,
            'កក្កដា' => 7,
            'សីហា' => 8,
            'កញ្ញា' => 9,
            'តុលា' => 10,
            'វិច្ឆិកា' => 11,
            'ធ្នូ' => 12,
        ];

        foreach ($khmerMonths as $name => $month) {
            if (preg_match(
                '/(\d{1,2})\D{0,15}?' . preg_quote($name, '/') . '\D{0,15}?(\d{4})/u',
                $text,
                $m
            )) {
                return Carbon::create($this->fixYear((int) $m[2]), $month, (int) $m[1])
                    ->format('Y-m-d');
            }
        }

        // 2026-12-21, 2026/12/21
        if (preg_match('/\b(\d{4})[-\/.](\d{1,2})[-\/.](\d{1,2})\b/', $text, $m)) {
            return Carbon::create($this->fixYear((int) $m[1]), (int) $m[2], (int) $m[3])
                ->format('Y-m-d');
        }

        // 21/12/2026
        if (preg_match('/\b(\d{1,2})[-\/.](\d{1,2})[-\/.](\d{4})\b/', $text, $m)) {
            return Carbon::create($this->fixYear((int) $m[3]), (int) $m[2], (int) $m[1])
                ->format('Y-m-d');
        }

        // 21 December 2026
        if (preg_match('/\b\d{1,2}\s+[A-Za-z]{3,9}\.?,?\s+\d{4}\b/', $text, $m)) {
            return Carbon::parse($m[0])->format('Y-m-d');
        }

        // December 21, 2026
        if (preg_match('/\b[A-Za-z]{3,9}\.?\s+\d{1,2},?\s+\d{4}\b/', $text, $m)) {
            return Carbon::parse($m[0])->format('Y-m-d');
        }

        throw new \InvalidArgumentException("No date found in: {$text}");
    }

    private function normalizeKhmerDigits(string $text): string
    {
        return strtr($text, [
            '០' => '0',
            '១' => '1',
            '២' => '2',
            '៣' => '3',
            '៤' => '4',
            '៥' => '5',
            '៦' => '6',
            '៧' => '7',
            '៨' => '8',
            '៩' => '9',
        ]);
    }

    private function fixYear(int $year): int
    {
        return $year > 2400 ? $year - 543 : $year;
    }

    // =====================================================
    // 9. UTF-8 CLEANER
    // =====================================================

    private function cleanUtf8($data)
    {
        if ($data instanceof Collection) {
            $data = $data->all();
        }

        if (is_array($data)) {
            return array_map(fn($value) => $this->cleanUtf8($value), $data);
        }

        if (is_string($data)) {
            return mb_convert_encoding($data, 'UTF-8', 'UTF-8');
        }

        return $data;
    }

    private function validateLACMSReportYear(
        string $dateFrom,
        int $selectedYear
    ): void {
        $reportYear = (int) \Carbon\Carbon::parse($dateFrom)->format('Y');

        if ($reportYear !== $selectedYear) {
            $message = "ឆ្នាំចាប់ផ្តើមរបាយការណ៍មិនត្រូវគ្នាទេ! ឆ្នាំដែលបានជ្រើសរើសគឺ {$selectedYear} ប៉ុន្តែឆ្នាំចាប់ផ្តើមក្នុងឯកសារ Excel គឺ {$reportYear}។ សូមជ្រើសរើសឯកសារដែលត្រឹមត្រូវតាមឆ្នាំ។";

            throw \Illuminate\Validation\ValidationException::withMessages([
                'source_file' => [$message],
            ]);
        }
    }

    private function validateFWCMSReportYear(
        string $dateFrom,
        int $selectedYear
    ): void {

        $reportYear = (int) \Carbon\Carbon::parse($dateFrom)->format('Y');

        if ($reportYear !== $selectedYear) {

            $message = "ឆ្នាំចាប់ផ្តើមរបាយការណ៍ FWCMS មិនត្រូវគ្នាទេ! ឆ្នាំដែលបានជ្រើសរើសគឺ {$selectedYear} ប៉ុន្តែឆ្នាំចាប់ផ្តើមក្នុងឯកសារ Excel គឺ {$reportYear}។ សូមជ្រើសរើសឯកសារដែលត្រឹមត្រូវតាមឆ្នាំ។";

            throw \Illuminate\Validation\ValidationException::withMessages([
                'source_file' => [$message],
            ]);
        }
    }
}
