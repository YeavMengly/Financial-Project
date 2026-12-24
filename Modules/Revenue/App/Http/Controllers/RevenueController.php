<?php

namespace Modules\Revenue\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Content\Ministry;
use App\Models\Settlement\BankCategory;
use App\Models\Content\Ministry as ContentMinistry;
use App\Models\Settlement\BankCategory as SettlementBankCategory;
use App\Models\Settlement\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Carbon\Carbon;
use Throwable;

class RevenueController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Excel configuration
    |--------------------------------------------------------------------------
    */

    private function getLACMSColumnConfig(): array
    {
        return [
            'header_row' => 10,
            'start_row'  => 13,

            'columns' => [
                'seq_no'       => 'A',
                'service_code' => 'B',
                'service_name' => 'C',
                'service_fee'  => 'D',
                'unit_qty'     => 'E',
            ],

            'headers' => [
                'seq_no'       => 'ល.រ',
                'service_code' => 'លេខកូដសេវា',
                'service_name' => 'រាយនាមសេវាសាធារណៈ',
                'service_fee'  => 'តម្លៃសេវា',
                'unit_qty'     => 'ឯកតាអនុវត្ត',
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Excel metadata configuration
    |--------------------------------------------------------------------------
    */

    private function getLACMSMetadataConfig(): array
    {
        return [
            'report_name_cell' => 'B6',
            'report_date_cell' => 'B7',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Preview LACMS
    |--------------------------------------------------------------------------
    */

    public function previewLACMS(Request $request, $params)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'bank_code' => 'required|string|max:50',
                'source_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
            ],
            [
                'bank_code.required' => __('lacms.bank_required'),
                'bank_code.string' => __('lacms.bank_invalid'),
                'bank_code.max' => __('lacms.bank_invalid'),

                'source_file.required' => __('lacms.file_required'),
                'source_file.file' => __('lacms.file_invalid'),
                'source_file.mimes' => __('lacms.file_invalid'),
                'source_file.max' => __('lacms.file_size'),
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'can_import' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $ministryId = decode_params($params);

            $ministry = ContentMinistry::find($ministryId);

            if (!$ministry) {
                return response()->json([
                    'success' => false,
                    'can_import' => false,
                    'message' => __('lacms.ministry_not_found'),
                ], 404);
            }

            // bank_code is the selected BankCategory primary key.
            $bank = SettlementBankCategory::find($request->bank_code);

            if (!$bank) {
                return response()->json([
                    'success' => false,
                    'can_import' => false,
                    'message' => __('lacms.bank_invalid'),
                ], 422);
            }

            $result = $this->readAndValidateLACMS(
                $request->file('source_file'),
                $ministry,
                $bank
            );

            if (!empty($result['column_errors'])) {
                return response()->json([
                    'success' => false,
                    'can_import' => false,
                    'message' => __('lacms.column_structure_error'),
                    'column_errors' => $result['column_errors'],
                ], 422);
            }

            $isDuplicate = $result['is_duplicate'];

            $rows = $result['rows'];

            if ($isDuplicate) {
                foreach ($rows as &$row) {
                    $row['is_valid'] = false;
                    $row['status'] = 'invalid';

                    $row['errors'][] = __('lacms.duplicate_report');

                    $row['reason'] = implode(' ', $row['errors']);
                }

                unset($row);
            }

            $validRows = array_values(array_filter(
                $rows,
                fn ($row) => $row['is_valid']
            ));

            $invalidRows = array_values(array_filter(
                $rows,
                fn ($row) => !$row['is_valid']
            ));

            $validExcelRows = array_column($validRows, 'excel_row');

            $invalidDetails = [];

            foreach ($invalidRows as $row) {
                $invalidDetails[] = [
                    'excel_row' => $row['excel_row'],
                    'service_code' => $row['service_code'],
                    'errors' => $row['errors'],
                    'reason' => $row['reason'],
                ];
            }

            $canImport = !$isDuplicate && count($validRows) > 0;

            $message = $isDuplicate
                ? __('lacms.duplicate_report')
                : (
                    count($invalidRows) > 0
                        ? __('lacms.preview_success_with_errors')
                        : __('lacms.preview_success')
                );

            return response()->json(
                $this->cleanUtf8([
                    'success' => true,
                    'message' => $message,

                    'report_name' => $result['report_name'],
                    'report_date' => $result['report_date'],

                    'is_duplicate' => $isDuplicate,
                    'can_import' => $canImport,

                    'total_rows' => count($rows),
                    'valid_rows' => count($validRows),
                    'invalid_rows' => count($invalidRows),

                    'rows' => $rows,
                    'valid_excel_rows' => $validExcelRows,
                    'invalid_details' => $invalidDetails,
                ]),
                200,
                [],
                JSON_INVALID_UTF8_SUBSTITUTE
            );

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'can_import' => false,
                'message' => $e->errors()['lacms'][0]
                    ?? __('lacms.file_read_error'),
            ], 422);

        } catch (Throwable $e) {
            report($e);

            Log::error('LACMS preview error', [
                'error' => $e->getMessage(),
            ]);

            return response()->json(
                $this->cleanUtf8([
                    'success' => false,
                    'can_import' => false,
                    'message' => __('lacms.file_read_error'),
                    'error' => config('app.debug')
                        ? $e->getMessage()
                        : null,
                ]),
                500,
                [],
                JSON_INVALID_UTF8_SUBSTITUTE
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Import LACMS
    |--------------------------------------------------------------------------
    */

    public function importLACMS(Request $request, $params)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'bank_code' => 'required|string|max:50',
                'source_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
                'selected_rows' => 'required|json',
            ],
            [
                'bank_code.required' => __('lacms.bank_required'),
                'bank_code.string' => __('lacms.bank_invalid'),
                'bank_code.max' => __('lacms.bank_invalid'),

                'source_file.required' => __('lacms.file_required'),
                'source_file.file' => __('lacms.file_invalid'),
                'source_file.mimes' => __('lacms.file_invalid'),
                'source_file.max' => __('lacms.file_size'),

                'selected_rows.required' => __('lacms.selected_rows_required'),
                'selected_rows.json' => __('lacms.selected_rows_invalid'),
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'can_import' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $ministryId = decode_params($params);

            $ministry = Ministry::find($ministryId);

            if (!$ministry) {
                return response()->json([
                    'success' => false,
                    'message' => __('lacms.ministry_not_found'),
                ], 404);
            }

            $bank = BankCategory::find($request->bank_code);

            if (!$bank) {
                return response()->json([
                    'success' => false,
                    'message' => __('lacms.bank_invalid'),
                ], 422);
            }

            /*
             * Parse and normalize selected Excel row numbers.
             */

            $selectedRows = json_decode(
                $request->input('selected_rows'),
                true
            );

            if (
                !is_array($selectedRows) ||
                empty($selectedRows)
            ) {
                return response()->json([
                    'success' => false,
                    'message' => __('lacms.nothing_selected'),
                ], 422);
            }

            $config = $this->getLACMSColumnConfig();

            $selectedRows = array_values(array_unique(
                array_filter(
                    array_map(function ($row) {
                        if (
                            is_int($row) ||
                            (is_string($row) && ctype_digit($row))
                        ) {
                            return (int) $row;
                        }

                        return null;
                    }, $selectedRows),
                    fn ($row) => $row !== null
                        && $row >= $config['start_row']
                )
            ));

            if (empty($selectedRows)) {
                return response()->json([
                    'success' => false,
                    'message' => __('lacms.nothing_selected'),
                ], 422);
            }

            /*
             * Re-read the original Excel file.
             * Never trust preview/browser row data.
             */

            $result = $this->readAndValidateLACMS(
                $request->file('source_file'),
                $ministry,
                $bank
            );

            if (!empty($result['column_errors'])) {
                return response()->json([
                    'success' => false,
                    'can_import' => false,
                    'message' => __('lacms.column_structure_error'),
                    'column_errors' => $result['column_errors'],
                ], 422);
            }

            $rowsByExcelRow = [];

            foreach ($result['rows'] as $row) {
                $rowsByExcelRow[$row['excel_row']] = $row;
            }

            /*
             * Every selected row must exist.
             */

            $invalidRows = [];

            foreach ($selectedRows as $excelRow) {
                if (!isset($rowsByExcelRow[$excelRow])) {
                    $invalidRows[] = [
                        'excel_row' => $excelRow,
                        'service_code' => null,
                        'errors' => [
                            __('lacms.selected_row_not_found'),
                        ],
                        'reason' => __('lacms.selected_row_not_found'),
                    ];
                }
            }

            if ($result['is_duplicate']) {
                foreach ($selectedRows as $excelRow) {
                    if (isset($rowsByExcelRow[$excelRow])) {
                        $invalidRows[] = [
                            'excel_row' => $excelRow,
                            'service_code' => $rowsByExcelRow[$excelRow]['service_code'],
                            'errors' => [
                                __('lacms.duplicate_report'),
                            ],
                            'reason' => __('lacms.duplicate_report'),
                        ];
                    }
                }
            } else {
                foreach ($selectedRows as $excelRow) {
                    if (!isset($rowsByExcelRow[$excelRow])) {
                        continue;
                    }

                    $row = $rowsByExcelRow[$excelRow];

                    if (!$row['is_valid']) {
                        $invalidRows[] = [
                            'excel_row' => $row['excel_row'],
                            'service_code' => $row['service_code'],
                            'errors' => $row['errors'],
                            'reason' => $row['reason'],
                        ];
                    }
                }
            }

            /*
             * Reject entire import if one selected row is invalid.
             */

            if (!empty($invalidRows)) {
                return response()->json([
                    'success' => false,
                    'can_import' => false,
                    'message' => __('lacms.selected_row_invalid'),
                    'invalid_rows' => $invalidRows,
                ], 422);
            }

            $selectedData = [];

            foreach ($selectedRows as $excelRow) {
                $selectedData[] = $rowsByExcelRow[$excelRow];
            }

            /*
             * Database transaction.
             */

            $store = DB::transaction(function () use (
                $ministry,
                $bank,
                $result,
                $selectedData
            ) {
                /*
                 * Recheck duplicate while holding the database lock.
                 */

                $duplicate = Store::where(
                    'ministry_id',
                    $ministry->id
                )
                    ->where('system_name', 'LACMS')
                    ->where('bank_categorie_id', $bank->id)
                    ->where('report_date', $result['report_date'])
                    ->lockForUpdate()
                    ->exists();

                if ($duplicate) {
                    throw ValidationException::withMessages([
                        'lacms' => [
                            __('lacms.duplicate_report_rejected'),
                        ],
                    ]);
                }

                /*
                 * Create Store.
                 */

                $store = Store::create([
                    'ministry_id' => $ministry->id,
                    'system_name' => 'LACMS',
                    'bank_categorie_id' => $bank->id,
                    'report_name' => $result['report_name'],
                    'report_date' => $result['report_date'],
                ]);

                /*
                 * Insert settlement items.
                 */

                foreach ($selectedData as $row) {
                    $service = DB::table('public_services')
                        ->where('service_code', $row['service_code'])
                        ->first();

                    if (!$service) {
                        throw new \RuntimeException(
                            'Public service disappeared during import: '
                            . $row['service_code']
                        );
                    }

                    $totalPaid = round(
                        $row['service_fee'] * $row['unit_qty'],
                        2
                    );

                    $nationalAmount = $this->calculateAllocation(
                        $totalPaid,
                        $service->national
                    );

                    $mlvtAmount = $this->calculateAllocation(
                        $totalPaid,
                        $service->mlvt
                    );

                    $pfmAmount = $this->calculateAllocation(
                        $totalPaid,
                        $service->pfm
                    );

                    $interiorAmount = $this->calculateAllocation(
                        $totalPaid,
                        $service->interior
                    );

                    $mefAmount = $this->calculateAllocation(
                        $totalPaid,
                        $service->mef
                    );

                    DB::table('settlement_items')->insert([
                        'store_id' => $store->id,
                        'ministry_id' => $ministry->id,

                        'seq_no' => $row['seq_no'],
                        'service_code' => $row['service_code'],
                        'service_name' => $row['service_name'],

                        'service_fee' => $row['service_fee'],
                        'unit_qty' => $row['unit_qty'],
                        'total_paid' => $totalPaid,

                        'national_amount' => $nationalAmount,
                        'mlvt_amount' => $mlvtAmount,
                        'pfm_amount' => $pfmAmount,
                        'interior_amount' => $interiorAmount,
                        'mef_amount' => $mefAmount,

                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                return $store;
            }, 3);

            return response()->json(
                $this->cleanUtf8([
                    'success' => true,
                    'message' => __('lacms.import_success'),

                    'store_id' => $store->id,
                    'report_name' => $result['report_name'],
                    'report_date' => $result['report_date'],

                    'imported_count' => count($selectedData),
                ]),
                200,
                [],
                JSON_INVALID_UTF8_SUBSTITUTE
            );

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->errors()['lacms'][0]
                    ?? __('lacms.selected_row_invalid'),
            ], 422);

        } catch (Throwable $e) {
            report($e);

            Log::error('LACMS import error', [
                'error' => $e->getMessage(),
            ]);

            return response()->json(
                $this->cleanUtf8([
                    'success' => false,
                    'message' => __('lacms.server_error'),
                    'error' => config('app.debug')
                        ? $e->getMessage()
                        : null,
                ]),
                500,
                [],
                JSON_INVALID_UTF8_SUBSTITUTE
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Read Excel and validate
    |--------------------------------------------------------------------------
    */

    private function readAndValidateLACMS(
        $file,
        $ministry,
        $bank
    ): array {
        $config = $this->getLACMSColumnConfig();

        $metadataConfig = $this->getLACMSMetadataConfig();

        if (!$file || !$file->isValid()) {
            throw ValidationException::withMessages([
                'lacms' => [__('lacms.file_read_error')],
            ]);
        }

        $spreadsheet = IOFactory::load($file->getRealPath());

        $sheet = $spreadsheet->getActiveSheet();

        if ($sheet->getHighestRow() < $config['header_row']) {
            throw ValidationException::withMessages([
                'lacms' => [__('lacms.column_structure_error')],
            ]);
        }

        /*
         * Read report metadata from Excel.
         */

        $reportName = trim((string) $sheet->getCell(
            $metadataConfig['report_name_cell']
        )->getFormattedValue());

        $reportDateValue = $sheet->getCell(
            $metadataConfig['report_date_cell']
        )->getValue();

        if ($reportName === '') {
            throw ValidationException::withMessages([
                'lacms' => [__('lacms.report_name_required')],
            ]);
        }

        $reportDate = $this->parseLACMSDate(
            $reportDateValue,
            $sheet->getCell(
                $metadataConfig['report_date_cell']
            )->getFormattedValue()
        );

        if (!$reportDate) {
            throw ValidationException::withMessages([
                'lacms' => [__('lacms.report_date_invalid')],
            ]);
        }

        /*
         * Validate Excel column structure.
         */

        $columnErrors = $this->validateLACMSColumns(
            $sheet,
            $config
        );

        if (!empty($columnErrors)) {
            return [
                'report_name' => $reportName,
                'report_date' => $reportDate,
                'is_duplicate' => false,
                'column_errors' => $columnErrors,
                'rows' => [],
            ];
        }

        /*
         * Check duplicate report.
         */

        $isDuplicate = Store::where(
            'ministry_id',
            $ministry->id
        )
            ->where('system_name', 'LACMS')
            ->where('bank_categorie_id', $bank->id)
            ->where('report_date', $reportDate)
            ->exists();

        /*
         * Validate all rows before selected-row filtering.
         */

        $rows = $this->validateLACMSRows($sheet, $config);

        return [
            'report_name' => $reportName,
            'report_date' => $reportDate,
            'is_duplicate' => $isDuplicate,
            'column_errors' => [],
            'rows' => $rows,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Validate Excel columns
    |--------------------------------------------------------------------------
    */

    private function validateLACMSColumns(
        $sheet,
        array $config
    ): array {
        $errors = [];

        $headerRow = $config['header_row'];

        $columns = $config['columns'];

        $headers = $config['headers'];

        $actualHeaders = [];

        foreach ($columns as $field => $column) {
            $actual = $this->normalizeLACMSText(
                $sheet->getCell($column . $headerRow)->getFormattedValue()
            );

            $expected = $this->normalizeLACMSText(
                $headers[$field]
            );

            $actualHeaders[$field] = $actual;

            if ($actual !== $expected) {
                $errors[] = [
                    'type' => 'header',
                    'column' => $column,
                    'field' => $field,
                    'message' => __('lacms.header_mismatch')
                        . ' ('
                        . $headers[$field]
                        . ')',
                ];
            }
        }

        /*
         * Detect service_code and service_name swapped.
         */

        $codeColumn = $columns['service_code'];
        $nameColumn = $columns['service_name'];

        $serviceRecords = DB::table('public_services')
            ->select('service_code', 'service_name')
            ->get();

        $serviceCodes = [];
        $serviceNames = [];

        foreach ($serviceRecords as $service) {
            $serviceCodes[$this->normalizeLACMSText(
                $service->service_code
            )] = true;

            $serviceNames[$this->normalizeLACMSText(
                $service->service_name
            )] = true;
        }

        $swappedDetected = false;

        $lastRow = $sheet->getHighestRow();

        for (
            $row = $config['start_row'];
            $row <= min($lastRow, $config['start_row'] + 20);
            $row++
        ) {
            $codeValue = $this->normalizeLACMSText(
                $sheet->getCell($codeColumn . $row)->getFormattedValue()
            );

            $nameValue = $this->normalizeLACMSText(
                $sheet->getCell($nameColumn . $row)->getFormattedValue()
            );

            if ($codeValue === '' || $nameValue === '') {
                continue;
            }

            if (
                isset($serviceNames[$codeValue]) &&
                isset($serviceCodes[$nameValue])
            ) {
                $swappedDetected = true;
                break;
            }
        }

        if ($swappedDetected) {
            $errors[] = [
                'type' => 'swapped',
                'column' => $codeColumn . '/' . $nameColumn,
                'field' => 'service_code/service_name',
                'message' => __('lacms.column_swapped'),
            ];
        }

        /*
         * Check numeric fee and quantity samples.
         */

        foreach ([
            'service_fee' => __('lacms.fee_not_numeric'),
            'unit_qty' => __('lacms.qty_not_numeric'),
        ] as $field => $message) {
            $column = $columns[$field];

            $checked = 0;
            $invalid = false;

            for (
                $row = $config['start_row'];
                $row <= $lastRow && $checked < 10;
                $row++
            ) {
                $seq = trim((string) $sheet->getCell(
                    $columns['seq_no'] . $row
                )->getFormattedValue());

                $value = trim((string) $sheet->getCell(
                    $column . $row
                )->getFormattedValue());

                if ($seq === '' && $value === '') {
                    continue;
                }

                if ($this->isLACMSGroupRow($sheet, $row, $columns)) {
                    continue;
                }

                if ($value === '') {
                    continue;
                }

                $checked++;

                if (!$this->isLACMSNumeric($value)) {
                    $invalid = true;
                    break;
                }
            }

            if ($invalid) {
                $errors[] = [
                    'type' => 'numeric',
                    'column' => $column,
                    'field' => $field,
                    'message' => $message,
                ];
            }
        }

        return $errors;
    }

    /*
    |--------------------------------------------------------------------------
    | Validate all Excel rows
    |--------------------------------------------------------------------------
    */

    private function validateLACMSRows(
        $sheet,
        array $config
    ): array {
        $columns = $config['columns'];

        $startRow = $config['start_row'];

        $lastRow = $sheet->getHighestRow();

        $rawRows = [];

        $codeCounts = [];

        /*
         * First pass: read all data rows.
         */

        for ($row = $startRow; $row <= $lastRow; $row++) {
            if ($this->isLACMSEmptyRow($sheet, $row, $columns)) {
                continue;
            }

            if ($this->isLACMSGroupRow($sheet, $row, $columns)) {
                continue;
            }

            $seqNo = trim((string) $sheet->getCell(
                $columns['seq_no'] . $row
            )->getFormattedValue());

            $serviceCode = trim((string) $sheet->getCell(
                $columns['service_code'] . $row
            )->getFormattedValue());

            $serviceName = trim((string) $sheet->getCell(
                $columns['service_name'] . $row
            )->getFormattedValue());

            $serviceFee = $this->normalizeLACMSNumber(
                $sheet->getCell(
                    $columns['service_fee'] . $row
                )->getFormattedValue()
            );

            $unitQty = $this->normalizeLACMSNumber(
                $sheet->getCell(
                    $columns['unit_qty'] . $row
                )->getFormattedValue()
            );

            $rawRows[] = [
                'excel_row' => $row,
                'seq_no' => $seqNo,
                'service_code' => $serviceCode,
                'service_name' => $serviceName,
                'service_fee_raw' => $serviceFee,
                'unit_qty_raw' => $unitQty,
            ];

            if ($serviceCode !== '') {
                $codeCounts[$serviceCode] =
                    ($codeCounts[$serviceCode] ?? 0) + 1;
            }
        }

        /*
         * Load PublicService records.
         */

        $services = DB::table('public_services')
            ->get()
            ->keyBy(function ($service) {
                return trim((string) $service->service_code);
            });

        /*
         * Second pass: validate all rows.
         */

        $result = [];

        foreach ($rawRows as $raw) {
            $errors = [];

            $seqNo = $raw['seq_no'];
            $serviceCode = $raw['service_code'];
            $serviceName = $raw['service_name'];

            $feeRaw = $raw['service_fee_raw'];
            $qtyRaw = $raw['unit_qty_raw'];

            $fee = null;
            $qty = null;

            // Validate sequence number.
            if (
                $seqNo === '' ||
                !$this->isLACMSNumeric($seqNo)
            ) {
                $errors[] = __('lacms.seq_required');
            }

            // Validate service code.
            if ($serviceCode === '') {
                $errors[] = __('lacms.service_code_required');
            } elseif (!$services->has($serviceCode)) {
                $errors[] = __('lacms.service_not_found');
            }

            // Detect duplicate service codes across entire file.
            if (
                $serviceCode !== '' &&
                ($codeCounts[$serviceCode] ?? 0) > 1
            ) {
                $errors[] = __('lacms.service_code_duplicate');
            }

            // Validate service fee.
            if (
                $feeRaw === '' ||
                !$this->isLACMSNumeric($feeRaw) ||
                (float) $feeRaw < 0
            ) {
                $errors[] = __('lacms.fee_invalid');
            } else {
                $fee = (float) $feeRaw;
            }

            // Validate unit quantity.
            if (
                $qtyRaw === '' ||
                !$this->isLACMSNumeric($qtyRaw) ||
                (float) $qtyRaw <= 0
            ) {
                $errors[] = __('lacms.qty_invalid');
            } else {
                $qty = (float) $qtyRaw;
            }

            $isValid = empty($errors);

            $totalPaid = (
                $isValid
                    ? round($fee * $qty, 2)
                    : null
            );

            $result[] = [
                'excel_row' => $raw['excel_row'],

                'seq_no' => $seqNo,
                'service_code' => $serviceCode,
                'service_name' => $serviceName,

                'service_fee' => $fee,
                'unit_qty' => $qty,
                'total_paid' => $totalPaid,

                'is_valid' => $isValid,
                'status' => $isValid ? 'valid' : 'invalid',

                'errors' => $errors,
                'reason' => implode(' ', $errors),
            ];
        }

        return $result;
    }

    /*
    |--------------------------------------------------------------------------
    | Detect empty Excel row
    |--------------------------------------------------------------------------
    */

    private function isLACMSEmptyRow(
        $sheet,
        int $row,
        array $columns
    ): bool {
        foreach ($columns as $column) {
            $value = trim((string) $sheet->getCell(
                $column . $row
            )->getFormattedValue());

            if ($value !== '') {
                return false;
            }
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | Skip group/title rows
    |--------------------------------------------------------------------------
    */

    private function isLACMSGroupRow(
        $sheet,
        int $row,
        array $columns
    ): bool {
        $seq = trim((string) $sheet->getCell(
            $columns['seq_no'] . $row
        )->getFormattedValue());

        $code = trim((string) $sheet->getCell(
            $columns['service_code'] . $row
        )->getFormattedValue());

        $name = trim((string) $sheet->getCell(
            $columns['service_name'] . $row
        )->getFormattedValue());

        $combined = $seq . ' ' . $code . ' ' . $name;

        if (
            preg_match('/^[IVX]+\s*\./iu', $combined) ||
            mb_stripos($combined, 'សរុប') !== false
        ) {
            return true;
        }

        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | Normalize Khmer and Latin digits
    |--------------------------------------------------------------------------
    */

    private function normalizeKhmerDigits($value): string
    {
        $value = (string) $value;

        return strtr($value, [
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

    /*
    |--------------------------------------------------------------------------
    | Normalize text
    |--------------------------------------------------------------------------
    */

    private function normalizeLACMSText($value): string
    {
        $value = $this->normalizeKhmerDigits($value);

        return mb_strtolower(
            preg_replace('/\s+/u', ' ', trim($value))
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Normalize numeric value
    |--------------------------------------------------------------------------
    */

    private function normalizeLACMSNumber($value): string
    {
        $value = $this->normalizeKhmerDigits($value);

        $value = str_replace(
            [',', '٬', ' '],
            '',
            trim((string) $value)
        );

        return $value;
    }

    /*
    |--------------------------------------------------------------------------
    | Numeric validation
    |--------------------------------------------------------------------------
    */

    private function isLACMSNumeric($value): bool
    {
        if ($value === null || $value === '') {
            return false;
        }

        return is_numeric(
            $this->normalizeLACMSNumber($value)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Parse LACMS report date
    |--------------------------------------------------------------------------
    */

    private function parseLACMSDate($value, $formattedValue = null): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        /*
         * Excel serial date.
         */

        if (
            is_numeric($value) &&
            (float) $value > 1000 &&
            (float) $value < 100000
        ) {
            try {
                $date = ExcelDate::excelToDateTimeObject(
                    (float) $value
                );

                $year = (int) $date->format('Y');

                if ($year > 2400) {
                    $year -= 543;
                }

                return sprintf(
                    '%04d-%s-%s',
                    $year,
                    $date->format('m'),
                    $date->format('d')
                );

            } catch (Throwable $e) {
                return null;
            }
        }

        $value = trim((string) ($formattedValue ?: $value));

        $value = $this->normalizeKhmerDigits($value);

        /*
         * Remove Khmer and Latin date punctuation variations.
         */

        $value = str_replace(
            ['/', '.', '។', 'ឆ្នាំ', 'ខែ', 'ថ្ងៃ'],
            ['-', '-', '', '-', '-', '-'],
            $value
        );

        /*
         * Khmer month names.
         */

        $months = [
            'មករា' => '01',
            'កុម្ភៈ' => '02',
            'មីនា' => '03',
            'មេសា' => '04',
            'ឧសភា' => '05',
            'មិថុនា' => '06',
            'កក្កដា' => '07',
            'សីហា' => '08',
            'កញ្ញា' => '09',
            'តុលា' => '10',
            'វិច្ឆិកា' => '11',
            'ធ្នូ' => '12',
        ];

        foreach ($months as $khmerMonth => $monthNumber) {
            if (mb_stripos($value, $khmerMonth) !== false) {
                $value = str_replace(
                    $khmerMonth,
                    $monthNumber,
                    $value
                );
                break;
            }
        }

        $value = preg_replace('/\s+/u', '-', trim($value));
        $value = preg_replace('/-+/', '-', $value);
        $value = trim($value, '-');

        /*
         * Supported formats:
         * YYYY-MM-DD
         * DD-MM-YYYY
         * MM-DD-YYYY
         */

        try {
            if (preg_match(
                '/^(\d{4})-(\d{1,2})-(\d{1,2})$/',
                $value,
                $matches
            )) {
                $year = (int) $matches[1];
                $month = (int) $matches[2];
                $day = (int) $matches[3];

            } elseif (preg_match(
                '/^(\d{1,2})-(\d{1,2})-(\d{4})$/',
                $value,
                $matches
            )) {
                $day = (int) $matches[1];
                $month = (int) $matches[2];
                $year = (int) $matches[3];

            } else {
                return null;
            }

            // Buddhist Era to Gregorian.
            if ($year > 2400) {
                $year -= 543;
            }

            if (!checkdate($month, $day, $year)) {
                return null;
            }

            return Carbon::createFromDate(
                $year,
                $month,
                $day
            )->format('Y-m-d');

        } catch (Throwable $e) {
            return null;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Calculate allocation amount
    |--------------------------------------------------------------------------
    */

    private function calculateAllocation(
        float $totalPaid,
        $percentage
    ): float {
        $percentage = (float) ($percentage ?? 0);

        return round(
            $totalPaid * $percentage / 100,
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Clean UTF-8 recursively
    |--------------------------------------------------------------------------
    */

    private function cleanUtf8($value)
    {
        if (is_array($value)) {
            foreach ($value as $key => $item) {
                $value[$key] = $this->cleanUtf8($item);
            }

            return $value;
        }

        if (is_object($value)) {
            foreach ($value as $key => $item) {
                $value->{$key} = $this->cleanUtf8($item);
            }

            return $value;
        }

        if (is_string($value)) {
            if (mb_check_encoding($value, 'UTF-8')) {
                return $value;
            }

            return mb_convert_encoding(
                $value,
                'UTF-8',
                'UTF-8'
            );
        }

        return $value;
    }
}
