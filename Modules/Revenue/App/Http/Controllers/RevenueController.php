<?php

namespace Modules\Revenue\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\DataTables\Revenue\InitialRevenueDataTable;
use App\DataTables\Revenue\SettlementDataTable;
use App\Models\Content\Ministry;
use App\Models\Content\Agency;
use App\Models\Content\Program;
use App\Models\Content\Chapter;
use App\Models\Content\ProgramSub;
use App\Models\Content\AccountSub;
use App\Models\Settlement\BankCategory;
use App\Models\Settlement\SettlementItems;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Models\Settlement\Store;
use Illuminate\View\View;

class RevenueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function getIndex(InitialRevenueDataTable $dataTable)
    // {

    //     return $dataTable->render('revenue::initialRevenue.index');
    // }

    public function index(SettlementDataTable $dataTable, $params)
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
        // Decode Ministry ID from route parameter
        $id = decode_params($params);

        $ministry = Ministry::where('id', $id)->first();


        if (!$ministry) {
            return response()->json([
                'success' => false,
                'message' => 'Ministry not found.',
            ], 404);
        }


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
            $selectedRows = json_decode($request->selected_rows, true);

            if (!is_array($selectedRows) || empty($selectedRows)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please select at least one row to import.',
                ], 422);
            }

            $spreadsheet = IOFactory::load(
                $request->file('source_file')->getRealPath()
            );

            $worksheet = $spreadsheet->getActiveSheet();

            $startRow = 13;
            $lastRow = $worksheet->getHighestDataRow();

            $rowsToImport = [];

            foreach ($selectedRows as $selectedRow) {

                $rowNumber = filter_var($selectedRow, FILTER_VALIDATE_INT);

                if (
                    $rowNumber === false ||
                    $rowNumber < $startRow ||
                    $rowNumber > $lastRow
                ) {
                    continue;
                }

                $seqNo = $worksheet->getCell("A{$rowNumber}")->getCalculatedValue();
                $serviceCode = $worksheet->getCell("B{$rowNumber}")->getCalculatedValue();
                $serviceName = $worksheet->getCell("C{$rowNumber}")->getCalculatedValue();
                $serviceFee = $worksheet->getCell("D{$rowNumber}")->getCalculatedValue();
                $unitQty = $worksheet->getCell("E{$rowNumber}")->getCalculatedValue();

                if (empty($seqNo) || empty($serviceName)) {
                    continue;
                }

                $serviceFee = (float) str_replace(',', '', (string) ($serviceFee ?? 0));
                $unitQty = (float) str_replace(',', '', (string) ($unitQty ?? 0));

                $rowsToImport[] = [
                    'seq_no' => (int) $seqNo,
                    'service_code' => $serviceCode,
                    'service_name' => trim((string) $serviceName),
                    'service_fee' => $serviceFee,
                    'unit_qty' => $unitQty,
                ];
            }

            if (empty($rowsToImport)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid selected rows found.',
                ], 422);
            }

            $importedCount = 0;
            $storeId = null;

            DB::transaction(function () use (
                $rowsToImport,
                $request,
                $ministry,
                &$importedCount,
                &$storeId
            ) {
                // dd([
                //     $request->bank_code,
                //     $request->report_name,
                //     $request->report_date,      
                // ]);

                // Check duplicate LACMS import for the same report date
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

                // 1. Create Store record before importing
                $store = Store::create([
                    'ministry_id' => $ministry->id,
                    'system_name' => 'LACMS',
                    'bank_categorie_id'   => $request->bank_code,
                    'report_name' => $request->report_name,
                    'report_date' => $request->report_date,
                ]);

                $storeId = $store->id;



                foreach ($rowsToImport as $row) {
                    SettlementItems::create([
                        'ministry_id' => $ministry->id,
                        // Generate random store_id
                        'store_id' => $store->id,

                        // 'bank_code'   => $request->bank_code,
                        // 'report_name' => $request->report_name,
                        // 'report_date' => $request->report_date,

                        'seq_no'      => $row['seq_no'],
                        'service_code'      => $row['service_code'],
                        'service_name' => $row['service_name'],
                        'service_fee' => $row['service_fee'],
                        'unit_qty'    => $row['unit_qty'],
                    ]);

                    $importedCount++;
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'LACMS data imported successfully.',
                'imported_count' => $importedCount,
            ]);
        } catch (\Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Import failed.',
                'error' => $e->getMessage(),
            ], 500);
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
}
