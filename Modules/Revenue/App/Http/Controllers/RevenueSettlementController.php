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
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\IOFactory;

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

        return $dataTable->render('revenue::revenue.index', [
            'data'          => $data,
            'params'        => $params,
            'banks'         => $banks
        ]);
    }
    // Working with LACMS Excel data

    public function previewLACMS(Request $request, $params)
    {
        $validator = Validator::make($request->all(), [
            'bank_code'   => 'required',
            'report_name' => 'required|string|max:5000',
            'report_date' => 'required|date',
            'source_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please check the submitted information.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            // 1. Decode params to get Ministry ID
            $id = decode_params($params);

            // 2. Find Ministry
            $ministry = Ministry::where('id', $id)->first();

            if (!$ministry) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ministry not found.',
                ], 404);
            }

            // 3. Read Excel file
            $spreadsheet = IOFactory::load(
                $request->file('source_file')->getRealPath()
            );

            $worksheet = $spreadsheet->getActiveSheet();

            $startRow = 13;
            $lastRow = $worksheet->getHighestDataRow();

            $rows = [];

            for ($rowNumber = $startRow; $rowNumber <= $lastRow; $rowNumber++) {

                $seqNo = $worksheet->getCell("A{$rowNumber}")->getCalculatedValue();
                $serviceCode = $worksheet->getCell("B{$rowNumber}")->getCalculatedValue();
                $serviceName = $worksheet->getCell("C{$rowNumber}")->getCalculatedValue();
                $serviceFee = $worksheet->getCell("D{$rowNumber}")->getCalculatedValue();
                $unitQty = $worksheet->getCell("E{$rowNumber}")->getCalculatedValue();
                // $totalPaid = $worksheet->getCell("E{$rowNumber}")->getCalculatedValue();

                // $percentageNational = $worksheet->getCell("F{$rowNumber}")->getCalculatedValue();
                // $percentageMLVT = $worksheet->getCell("G{$rowNumber}")->getCalculatedValue();
                // $percentagePFM = $worksheet->getCell("H{$rowNumber}")->getCalculatedValue();
                // $percentageInterior = $worksheet->getCell("I{$rowNumber}")->getCalculatedValue();
                // $percentageMEF = $worksheet->getCell("J{$rowNumber}")->getCalculatedValue();

                // $allocNationalBudget = $worksheet->getCell("K{$rowNumber}")->getCalculatedValue();
                // $allocMLVT = $worksheet->getCell("L{$rowNumber}")->getCalculatedValue();
                // $allocPFM = $worksheet->getCell("M{$rowNumber}")->getCalculatedValue();
                // $allocInterior = $worksheet->getCell("N{$rowNumber}")->getCalculatedValue();
                // $allocMEF = $worksheet->getCell("O{$rowNumber}")->getCalculatedValue();

                if (
                    empty($seqNo) &&  empty($serviceCode) &&
                    empty($serviceName) &&
                    empty($serviceFee) &&
                    empty($unitQty)
                    // && empty($totalPaid) &&
                    // empty($percentageNational) && empty($percentageMLVT) && empty($percentagePFM) && empty($percentageInterior) && empty($percentageMEF) && empty($allocNationalBudget) && empty($allocMLVT) && empty($allocPFM) && empty($allocInterior) && empty($allocMEF)
                ) {
                    continue;
                }

                $serviceFee = (float) str_replace(',', '', (string) ($serviceFee ?? 0));
                $unitQty = (float) str_replace(',', '', (string) ($unitQty ?? 0));


                $rows[] = [
                    'excel_row'   => $rowNumber,
                    'seq_no'      => $seqNo,
                    'service_code' => $serviceCode,
                    'service_name' => trim((string) $serviceName),
                    'service_fee' => $serviceFee,
                    'unit_qty'    => $unitQty,
                    'total_paid'  => $serviceFee * $unitQty,
                ];
            }

            return response()->json([
                'success' => true,
                'message' => 'Preview loaded successfully.',
                'ministry_id' => $ministry->id,
                'ministry_name' => $ministry->name ?? null,
                'total_rows' => count($rows),
                'rows' => $rows,
            ]);
        } catch (\Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Preview failed.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }


    public function importLACMS(Request $request, $params)
    {
        // 1. Decode Ministry ID
        $id = decode_params($params);

        $ministry = Ministry::where('id', $id)->first();

        if (!$ministry) {
            return response()->json([
                'success' => false,
                'message' => 'Ministry not found.',
            ], 404);
        }

        // 2. Validate request
        $validator = Validator::make($request->all(), [
            'bank_code'     => 'required|string|max:50',
            'report_name'   => 'required|string|max:5000',
            'report_date'   => 'required|date',
            'source_file'   => 'required|file|mimes:xlsx,xls,csv|max:10240',
            'selected_rows' => 'required|json',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please check the submitted information.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {

            // 3. Decode selected Excel rows
            $selectedRows = json_decode($request->selected_rows, true);

            if (!is_array($selectedRows) || empty($selectedRows)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please select at least one row to import.',
                ], 422);
            }

            // 4. Read Excel file
            $spreadsheet = IOFactory::load(
                $request->file('source_file')->getRealPath()
            );

            $worksheet = $spreadsheet->getActiveSheet();

            $startRow = 13;
            $lastRow = $worksheet->getHighestDataRow();

            $rowsToImport = [];

            // 5. Read selected Excel rows
            foreach ($selectedRows as $selectedRow) {

                $rowNumber = filter_var(
                    $selectedRow,
                    FILTER_VALIDATE_INT
                );

                if (
                    $rowNumber === false ||
                    $rowNumber < $startRow ||
                    $rowNumber > $lastRow
                ) {
                    continue;
                }

                $seqNo = $worksheet->getCell("A{$rowNumber}")
                    ->getCalculatedValue();

                // Column B: Service Code
                // getFormattedValue helps preserve codes such as 001
                $serviceCode = trim(
                    (string) $worksheet->getCell("B{$rowNumber}")
                        ->getFormattedValue()
                );

                // Column C: Excel Service Name
                $serviceName = $worksheet->getCell("C{$rowNumber}")
                    ->getCalculatedValue();

                // Column D: Service Fee
                $serviceFee = $worksheet->getCell("D{$rowNumber}")
                    ->getCalculatedValue();

                // Column E: Unit Quantity
                $unitQty = $worksheet->getCell("E{$rowNumber}")
                    ->getCalculatedValue();

                // Validate required row values
                // Excel service name is not required because
                // the official name comes from public_services.
                if (
                    empty($seqNo) ||
                    $serviceCode === ''
                ) {
                    continue;
                }

                $serviceFee = (float) str_replace(
                    ',',
                    '',
                    (string) ($serviceFee ?? 0)
                );

                $unitQty = (float) str_replace(
                    ',',
                    '',
                    (string) ($unitQty ?? 0)
                );

                $rowsToImport[] = [
                    'seq_no'       => (int) $seqNo,
                    'service_code' => $serviceCode,
                    'service_name' => trim((string) $serviceName),
                    'service_fee'  => $serviceFee,
                    'unit_qty'     => $unitQty,
                ];
            }

            // 6. Check selected rows
            if (empty($rowsToImport)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid selected rows found.',
                ], 422);
            }

            // =====================================================
            // 7. MAP SERVICE CODE TO PUBLIC SERVICES
            // =====================================================

            // Get unique service codes from Excel
            // Get unique service codes from Excel
            $serviceCodes = collect($rowsToImport)
                ->pluck('service_code')
                ->map(fn($code) => trim((string) $code))
                ->filter()
                ->unique()
                ->values();

            // Retrieve official PublicService records
            $serviceMap = PublicService::whereIn(
                'service_code',
                $serviceCodes->all()
            )
                ->get()
                ->keyBy(function ($service) {
                    return trim((string) $service->service_code);
                });

            // Check missing service codes
            $missingCodes = $serviceCodes
                ->filter(function ($code) use ($serviceMap) {
                    return !$serviceMap->has(trim((string) $code));
                })
                ->values();

            if ($missingCodes->isNotEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Some service codes were not found in Public Services.',
                    'missing_codes' => $missingCodes->all(),
                ], 422);
            }

            // =====================================================
            // 8. CHECK DUPLICATE LACMS REPORT
            // =====================================================

            $duplicate = Store::where('ministry_id', $ministry->id)
                ->where('system_name', 'LACMS')
                ->where('bank_categorie_id', $request->bank_code)
                ->whereDate('report_date', $request->report_date)
                ->exists();

            if ($duplicate) {
                return response()->json([
                    'success' => false,
                    'message' => 'របាយការណ៍ LACMS សម្រាប់ធនាគារ និងកាលបរិច្ឆេទនេះមានក្នុងប្រព័ន្ធរួចហើយ។',
                    'errors' => [
                        'report_date' => [
                            'This report already exists for this bank and report date.'
                        ]
                    ]
                ], 422);
            }

            // =====================================================
            // 9. DATABASE TRANSACTION
            // =====================================================

            $importedCount = 0;
            $storeId = null;

            DB::transaction(function () use (
                $rowsToImport,
                $request,
                $ministry,
                $serviceMap,
                &$importedCount,
                &$storeId
            ) {

                // Create Store record
                $store = Store::create([
                    'ministry_id'        => $ministry->id,
                    'system_name'        => 'LACMS',
                    'bank_categorie_id'  => $request->bank_code,
                    'report_name'        => $request->report_name,
                    'report_date'        => $request->report_date,
                ]);

                $storeId = $store->id;

                // Import settlement items
                // foreach ($rowsToImport as $row) {

                //     $serviceCode = trim(
                //         (string) $row['service_code']
                //     );

                //     // Get official service name from PublicService
                //     $officialServiceName = $serviceMap[$serviceCode];

                //     SettlementItems::create([
                //         'ministry_id'  => $ministry->id,
                //         'store_id'     => $store->id,

                //         'seq_no'       => $row['seq_no'],

                //         // Original code from Excel column B
                //         'service_code' => $serviceCode,

                //         // Official name from public_services
                //         'service_name' => $officialServiceName,

                //         'service_fee'  => $row['service_fee'],
                //         'unit_qty'     => $row['unit_qty'],
                //     ]);

                //     $importedCount++;
                // }


                foreach ($rowsToImport as $row) {

                    $serviceCode = trim((string) $row['service_code']);

                    // Find PublicService from Laravel Collection
                    $publicService = $serviceMap->get($serviceCode);

                    // Check service code
                    if (!$publicService) {
                        throw new \RuntimeException(
                            "Public service not found for service code: {$serviceCode}"
                        );
                    }

                    // Excel information
                    $serviceFee = (float) $row['service_fee'];
                    $unitQty = (float) $row['unit_qty'];

                    // Calculate total
                    $totalPaid = $serviceFee * $unitQty;

                    // Get official percentages
                    $national = (float) ($publicService->percentage_national ?? 0);
                    $mlvt = (float) ($publicService->percentage_mlvt ?? 0);
                    $pfm = (float) ($publicService->percentage_pfm ?? 0);
                    $interior = (float) ($publicService->percentage_interior ?? 0);
                    $mef = (float) ($publicService->percentage_mef ?? 0);

                    // Calculate allocations (assuming percentages are 0-100)
                    $allocNational = $totalPaid * $national / 100;
                    $allocMlvt = $totalPaid * $mlvt / 100;
                    $allocPfm = $totalPaid * $pfm / 100;
                    $allocInterior = $totalPaid * $interior / 100;
                    $allocMef = $totalPaid * $mef / 100;

                    // Save Settlement Item
                    SettlementItems::updateOrCreate(
                        [
                            'store_id' => $store->id,
                            'service_code' => $publicService->service_code,
                        ],
                        [
                            'ministry_id' => $ministry->id,
                            'seq_no' => $row['seq_no'],

                            'service_name' => $publicService->service_name,

                            'service_fee' => $serviceFee,
                            'unit_qty' => $unitQty,
                            'total_paid' => $totalPaid,

                            'percentage_national' => $national,
                            'percentage_mlvt' => $mlvt,
                            'percentage_pfm' => $pfm,
                            'percentage_interior' => $interior,
                            'percentage_mef' => $mef,

                            'alloc_national' => $allocNational,
                            'alloc_mlvt' => $allocMlvt,
                            'alloc_pfm' => $allocPfm,
                            'alloc_interior' => $allocInterior,
                            'alloc_mef' => $allocMef,
                        ]
                    );

                    $importedCount++;
                }
            });

            // 10. Return success
            return response()->json([
                'success' => true,
                'message' => 'LACMS data imported successfully.',
                'store_id' => $storeId,
                'imported_count' => $importedCount,
            ]);
        } catch (\Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }


    public function previewFWCMS(Request $request, $params)
    {
        $validator = Validator::make($request->all(), [
            'bank_code'   => 'required',
            'report_name' => 'required|string|max:5000',
            'report_date' => 'required|date',
            'source_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please check the submitted information.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {

            // =====================================================
            // 1. DECODE PARAMS AND FIND MINISTRY
            // =====================================================

            // Decode ministry ID
            $id = decode_params($params);

            // Find one ministry record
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
            // 2. LOAD EXCEL FILE
            // =====================================================

            $spreadsheet = IOFactory::load(
                $request->file('source_file')->getRealPath()
            );

            $worksheet = $spreadsheet->getActiveSheet();

            $lastRow = $worksheet->getHighestDataRow();

            // =====================================================
            // 3. DEFINE SERVICE QUANTITY COLUMNS
            // =====================================================

            // Read quantities directly from these Excel columns.
            // Do not compare with service names.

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
            // 4. DEFINE ROW RANGES
            // =====================================================

            // Read rows 12 and 13.
            // Skip row 14.
            // Continue from row 15 to the last data row.

            $rowRanges = [
                [12, 13],
            ];

            if ($lastRow >= 15) {
                $rowRanges[] = [15, $lastRow];
            }

            // =====================================================
            // 5. HELPER FUNCTIONS
            // =====================================================

            // Convert Excel numeric values.
            $numeric = function ($value) {

                if ($value === null || trim((string) $value) === '') {
                    return 0;
                }

                return (float) str_replace(
                    ',',
                    '',
                    trim((string) $value)
                );
            };

            // Check whether a value is actually blank.
            // Numeric zero is considered a valid value.
            $isBlank = function ($value) {

                return $value === null ||
                    trim((string) $value) === '';
            };

            // =====================================================
            // 6. READ EXCEL DATA
            // =====================================================

            $rows = [];

            foreach ($rowRanges as [$startRow, $endRow]) {

                for (
                    $rowNumber = $startRow;
                    $rowNumber <= $endRow;
                    $rowNumber++
                ) {

                    // ---------------------------------------------
                    // A. Sequence number - Column A
                    // ---------------------------------------------

                    $seqNo = $worksheet
                        ->getCell("A{$rowNumber}")
                        ->getCalculatedValue();

                    // ---------------------------------------------
                    // B. Organization / Department - Column B
                    // ---------------------------------------------

                    $serviceDepartment = $worksheet
                        ->getCell("B{$rowNumber}")
                        ->getCalculatedValue();

                    // ---------------------------------------------
                    // C. Read service quantities directly
                    // ---------------------------------------------

                    $serviceValues = [];

                    foreach ($serviceColumns as $column) {

                        $value = $worksheet
                            ->getCell("{$column}{$rowNumber}")
                            ->getCalculatedValue();

                        $serviceValues[$column] = $numeric($value);
                    }

                    // ---------------------------------------------
                    // D. Skip completely empty rows
                    // ---------------------------------------------

                    $allQuantitiesBlank = true;

                    foreach ($serviceColumns as $column) {

                        $cellValue = $worksheet
                            ->getCell("{$column}{$rowNumber}")
                            ->getCalculatedValue();

                        if (!$isBlank($cellValue)) {
                            $allQuantitiesBlank = false;
                            break;
                        }
                    }

                    if (
                        $isBlank($seqNo) &&
                        $isBlank($serviceDepartment) &&
                        $allQuantitiesBlank
                    ) {
                        continue;
                    }

                    // ---------------------------------------------
                    // E. Add preview row
                    // ---------------------------------------------

                    $rows[] = [
                        'excel_row' => $rowNumber,

                        'seq_no' => $seqNo,

                        'service_department' => trim(
                            (string) ($serviceDepartment ?? '')
                        ),

                        // Direct Excel column mapping
                        'service_values' => [
                            'G'  => $serviceValues['G'],
                            'L'  => $serviceValues['L'],
                            'Q'  => $serviceValues['Q'],
                            'V'  => $serviceValues['V'],
                            'X'  => $serviceValues['X'],
                            'AC' => $serviceValues['AC'],
                            'AE' => $serviceValues['AE'],
                        ],
                    ];
                }
            }

            // =====================================================
            // 7. RETURN PREVIEW RESPONSE
            // =====================================================

            return response()->json([

                'success' => true,

                'message' => 'Preview loaded successfully.',

                'ministry_id' => $ministry->id,

                'ministry_name' => $ministry->name ?? null,

                'total_rows' => count($rows),

                'rows' => $rows,

            ]);
        } catch (\Throwable $e) {

            report($e);

            return response()->json([

                'success' => false,

                'message' => 'Preview failed.',

                'error' => config('app.debug')
                    ? $e->getMessage()
                    : null,

            ], 500);
        }
    }


    public function importFWCMS(Request $request, $params)
    {
        // =====================================================
        // 1. VALIDATE REQUEST
        // =====================================================

        $validator = Validator::make($request->all(), [
            'bank_code'     => 'required|string|max:50',
            'report_name'   => 'required|string|max:5000',
            'report_date'   => 'required|date',
            'source_file'   => 'required|file|mimes:xlsx,xls,csv|max:10240',
            'selected_rows' => 'required|json',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please check the submitted information.',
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
                    'message' => 'Ministry not found.',
                ], 404);
            }

            // =====================================================
            // 3. DECODE SELECTED ROWS
            // =====================================================

            $selectedRows = json_decode(
                $request->input('selected_rows'),
                true
            );

            if (!is_array($selectedRows) || empty($selectedRows)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please select at least one row to import.',
                ], 422);
            }

            // Only allow valid Excel row numbers.
            $selectedRows = collect($selectedRows)
                ->map(fn($row) => filter_var($row, FILTER_VALIDATE_INT))
                ->filter(fn($row) => $row !== false)
                ->unique()
                ->values();

            if ($selectedRows->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid selected rows found.',
                ], 422);
            }

            // =====================================================
            // 4. DEFINE EXCEL STRUCTURE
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

            // IMPORTANT:
            // Replace these placeholders with actual PublicService
            // service_code values from your database.
            //
            // Each Excel quantity column maps to one fixed service.
            //
            $serviceCodeMap = [
                'G'  => 'REPLACE_SERVICE_CODE_1',
                'L'  => 'REPLACE_SERVICE_CODE_2',
                'Q'  => 'REPLACE_SERVICE_CODE_3',
                'V'  => 'REPLACE_SERVICE_CODE_4',
                'X'  => 'REPLACE_SERVICE_CODE_5',
                'AC' => 'REPLACE_SERVICE_CODE_6',
                'AE' => 'REPLACE_SERVICE_CODE_7',
            ];

            // =====================================================
            // 5. LOAD EXCEL FILE
            // =====================================================

            $spreadsheet = IOFactory::load(
                $request->file('source_file')->getRealPath()
            );

            $worksheet = $spreadsheet->getActiveSheet();

            $lastRow = $worksheet->getHighestDataRow();

            // =====================================================
            // 6. HELPER FUNCTIONS
            // =====================================================

            $numeric = function ($value) {

                if ($value === null || trim((string) $value) === '') {
                    return 0;
                }

                return (float) str_replace(
                    ',',
                    '',
                    trim((string) $value)
                );
            };

            // =====================================================
            // 7. READ SELECTED EXCEL ROWS
            // =====================================================

            $rowsToImport = [];

            foreach ($selectedRows as $rowNumber) {

                // Only allow rows 12, 13, and 15 onwards.
                if (
                    $rowNumber < 12 ||
                    $rowNumber > $lastRow ||
                    $rowNumber == 14
                ) {
                    continue;
                }

                // Column A: Sequence number
                $seqNo = $worksheet
                    ->getCell("A{$rowNumber}")
                    ->getCalculatedValue();

                // Column B: Organization / Department
                $serviceDepartment = $worksheet
                    ->getCell("B{$rowNumber}")
                    ->getCalculatedValue();

                // Read all seven quantity columns.
                $serviceValues = [];

                foreach ($serviceColumns as $column) {

                    $value = $worksheet
                        ->getCell("{$column}{$rowNumber}")
                        ->getCalculatedValue();

                    $serviceValues[$column] = $numeric($value);
                }

                // Skip completely empty rows.
                $hasQuantity = false;

                foreach ($serviceColumns as $column) {

                    $cellValue = $worksheet
                        ->getCell("{$column}{$rowNumber}")
                        ->getCalculatedValue();

                    if (
                        $cellValue !== null &&
                        trim((string) $cellValue) !== ''
                    ) {
                        $hasQuantity = true;
                        break;
                    }
                }

                if (
                    ($seqNo === null || trim((string) $seqNo) === '') &&
                    ($serviceDepartment === null || trim((string) $serviceDepartment) === '') &&
                    !$hasQuantity
                ) {
                    continue;
                }

                // Store Excel row information.
                $rowsToImport[] = [
                    'excel_row' => $rowNumber,
                    'seq_no' => $seqNo,
                    'service_department' => trim(
                        (string) ($serviceDepartment ?? '')
                    ),
                    'service_values' => $serviceValues,
                ];
            }

            if (empty($rowsToImport)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid selected Excel rows found.',
                ], 422);
            }

            // =====================================================
            // 8. VALIDATE SERVICE CODE MAPPING
            // =====================================================

            foreach ($serviceColumns as $column) {

                $code = trim((string) ($serviceCodeMap[$column] ?? ''));

                if (
                    $code === '' ||
                    str_starts_with($code, 'REPLACE_')
                ) {
                    return response()->json([
                        'success' => false,
                        'message' => "Please configure the PublicService service code for Excel column {$column}.",
                    ], 422);
                }
            }

            // =====================================================
            // 9. GET PUBLIC SERVICES
            // =====================================================

            $serviceCodes = array_values($serviceCodeMap);

            $serviceMap = PublicService::query()
                ->whereIn('service_code', $serviceCodes)
                ->get()
                ->keyBy(function ($service) {
                    return trim((string) $service->service_code);
                });

            $missingCodes = collect($serviceCodes)
                ->filter(function ($code) use ($serviceMap) {
                    return !$serviceMap->has(trim((string) $code));
                })
                ->values();

            if ($missingCodes->isNotEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Some service codes were not found in Public Services.',
                    'missing_codes' => $missingCodes->all(),
                ], 422);
            }

            // =====================================================
            // 10. CHECK DUPLICATE FWCMS REPORT
            // =====================================================

            $duplicate = Store::query()
                ->where('ministry_id', $ministry->id)
                ->where('system_name', 'FWCMS')
                ->where('bank_categorie_id', $request->bank_code)
                ->whereDate('report_date', $request->report_date)
                ->exists();

            if ($duplicate) {
                return response()->json([
                    'success' => false,
                    'message' => 'របាយការណ៍ FWCMS សម្រាប់ធនាគារ និងកាលបរិច្ឆេទនេះមានក្នុងប្រព័ន្ធរួចហើយ។',
                    'errors' => [
                        'report_date' => [
                            'This FWCMS report already exists for this bank and report date.'
                        ]
                    ]
                ], 422);
            }

            // =====================================================
            // 11. DATABASE TRANSACTION
            // =====================================================

            $importedCount = 0;
            $storeId = null;

            DB::transaction(function () use (
                $rowsToImport,
                $serviceColumns,
                $serviceCodeMap,
                $serviceMap,
                $request,
                $ministry,
                &$importedCount,
                &$storeId
            ) {

                // Create Store.
                $store = Store::create([
                    'ministry_id'       => $ministry->id,
                    'system_name'       => 'FWCMS',
                    'bank_categorie_id' => $request->bank_code,
                    'report_name'       => $request->report_name,
                    'report_date'       => $request->report_date,
                ]);

                $storeId = $store->id;

                // =================================================
                // 12. IMPORT EACH SELECTED ROW
                // =================================================

                foreach ($rowsToImport as $row) {

                    foreach ($serviceColumns as $column) {

                        $serviceCode = trim(
                            (string) $serviceCodeMap[$column]
                        );

                        // Find official PublicService.
                        $publicService = $serviceMap->get($serviceCode);

                        if (!$publicService) {
                            throw new \RuntimeException(
                                "PublicService not found: {$serviceCode}"
                            );
                        }

                        // Get quantity from the corresponding Excel column.
                        $unitQty = (float) (
                            $row['service_values'][$column] ?? 0
                        );

                        // Skip zero or negative quantities.
                        if ($unitQty <= 0) {
                            continue;
                        }

                        // Use official service price.
                        $serviceFee = (float) (
                            $publicService->service_price ?? 0
                        );

                        // Calculate total payment.
                        $totalPaid = $serviceFee * $unitQty;

                        // Get official percentages.
                        $national = (float) ($publicService->percentage_national ?? 0);
                        $mlvt = (float) ($publicService->percentage_mlvt ?? 0);
                        $pfm = (float) ($publicService->percentage_pfm ?? 0);
                        $interior = (float) ($publicService->percentage_interior ?? 0);
                        $mef = (float) ($publicService->percentage_mef ?? 0);

                        // Calculate allocations.
                        $allocNational = $totalPaid * $national / 100;
                        $allocMlvt = $totalPaid * $mlvt / 100;
                        $allocPfm = $totalPaid * $pfm / 100;
                        $allocInterior = $totalPaid * $interior / 100;
                        $allocMef = $totalPaid * $mef / 100;

                        // Save Settlement Item.
                        SettlementItems::create([

                            'ministry_id' => $ministry->id,
                            'store_id' => $store->id,

                            'seq_no' => (int) $row['seq_no'],

                            'service_code' => $publicService->service_code,
                            'service_name' => $publicService->service_name,

                            'service_fee' => $serviceFee,
                            'unit_qty' => $unitQty,
                            'total_paid' => $totalPaid,

                            'percentage_national' => $national,
                            'percentage_mlvt' => $mlvt,
                            'percentage_pfm' => $pfm,
                            'percentage_interior' => $interior,
                            'percentage_mef' => $mef,

                            'alloc_national' => $allocNational,
                            'alloc_mlvt' => $allocMlvt,
                            'alloc_pfm' => $allocPfm,
                            'alloc_interior' => $allocInterior,
                            'alloc_mef' => $allocMef,
                        ]);

                        $importedCount++;
                    }
                }
            });

            // =====================================================
            // 13. RETURN SUCCESS
            // =====================================================

            return response()->json([
                'success' => true,
                'message' => 'FWCMS data imported successfully.',
                'store_id' => $storeId,
                'imported_count' => $importedCount,
            ]);
        } catch (\Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'FWCMS import failed.',
                'error' => config('app.debug')
                    ? $e->getMessage()
                    : null,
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
    public function store(Request $request)
    {
        //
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
    public function destroy($id)
    {
        //
    }
}
