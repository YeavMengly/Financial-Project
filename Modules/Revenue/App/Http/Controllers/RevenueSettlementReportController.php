<?php

namespace Modules\Revenue\App\Http\Controllers;

use App\DataTables\Revenue\RevenueSettlementReportDataTable;
use App\Exports\Revenue\IncentiveBonusCalculationExport;
use App\Http\Controllers\Controller;
use App\Models\Content\PublicService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RevenueSettlementReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(RevenueSettlementReportDataTable $dataTable)
    {
        return $dataTable->render('revenue::report.index');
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
    public function show($id)
    {
        return view('revenue::show');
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

    public function exportIncentiveBonusCalculation(Request $request)
    {
        loadRunUnlimitedTime();

        try {
            // 1. Date range
            $startDate = $request->filled('start_date')
                ? Carbon::parse($request->start_date)->toDateString()
                : now()->startOfMonth()->toDateString();

            $endDate = $request->filled('end_date')
                ? Carbon::parse($request->end_date)->toDateString()
                : now()->toDateString();

            if ($startDate > $endDate) {
                throw new \InvalidArgumentException(
                    'Start date must not be greater than end date.'
                );
            }

            $endExclusive = Carbon::parse($endDate)
                ->addDay()
                ->toDateString();

            // 2. Settlement aggregation
            $settlementQuery = DB::table('settlement_items as si')
                ->join('stores as s', 's.id', '=', 'si.store_id')
                ->where('s.report_date', '>=', $startDate)
                ->where('s.report_date', '<', $endExclusive)
                ->select('si.service_code')
                ->selectRaw('SUM(COALESCE(si.unit_qty, 0)) AS total_unit_qty')
                ->selectRaw('SUM(COALESCE(si.total_paid, 0)) AS total_paid')
                ->selectRaw('SUM(COALESCE(si.alloc_national, 0)) AS total_national')
                ->selectRaw('SUM(COALESCE(si.alloc_mlvt, 0)) AS total_mlvt')
                ->selectRaw('SUM(COALESCE(si.alloc_pfm, 0)) AS total_pfm')
                ->selectRaw('SUM(COALESCE(si.alloc_interior, 0)) AS total_interior')
                ->selectRaw('SUM(COALESCE(si.alloc_mef, 0)) AS total_mef')
                ->groupBy('si.service_code');

            // 3. Public services with settlement totals
            $data = PublicService::query()

                // Settlement aggregation
                ->leftJoinSub(
                    $settlementQuery,
                    'settlements',
                    function ($join) {
                        $join->on(
                            'public_services.service_code',
                            '=',
                            'settlements.service_code'
                        );
                    }
                )

                // Join chapters
                ->leftJoin(
                    'chapters',
                    'public_services.chapter_id',
                    '=',
                    'chapters.id'
                )

                // Join types through chapters
                ->leftJoin(
                    'types',
                    'chapters.type_id',
                    '=',
                    'types.id'
                )

                ->select([
                    'public_services.id',
                    'public_services.service_code',
                    'public_services.service_name',
                    'public_services.service_price',
                    'public_services.chapter_id',
                    'public_services.account_id',
                    'public_services.account_sub_id',
                    'public_services.system_name',

                    // Required by export grouping
                    // 'chapters.type_id',

                    // Type information
                    // 'types.name as type_name',
                    // 'types.number_type',

                    // Percentages
                    'public_services.percentage_national',
                    'public_services.percentage_mlvt',
                    'public_services.percentage_pfm',
                    'public_services.percentage_interior',
                    'public_services.percentage_mef',
                ])

                // Settlement totals
                ->selectRaw('COALESCE(settlements.total_unit_qty, 0) AS total_unit_qty')
                ->selectRaw('COALESCE(settlements.total_paid, 0) AS total_paid')
                ->selectRaw('COALESCE(settlements.total_national, 0) AS total_national')
                ->selectRaw('COALESCE(settlements.total_mlvt, 0) AS total_mlvt')
                ->selectRaw('COALESCE(settlements.total_pfm, 0) AS total_pfm')
                ->selectRaw('COALESCE(settlements.total_interior, 0) AS total_interior')
                ->selectRaw('COALESCE(settlements.total_mef, 0) AS total_mef')

                ->orderBy('public_services.service_code')
                ->get();

            // 4. Export Excel
            return (new IncentiveBonusCalculationExport(
                $data,
                $startDate,
                $endDate
            ))->export($request);
        } catch (\Throwable $e) {

            Log::error('Export Incentive Bonus Calculation Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->error(
                    'បញ្ហាក្នុងការនាំចេញទិន្នន័យ: ' . $e->getMessage(),
                    'បញ្ហា'
                )
                ->flash();

            return redirect()->back();
        }
    }
}
