<?php

namespace Modules\Dashboard\App\Http\Controllers;

use App\Exports\Mission\MissionExport;
use App\Http\Controllers\Controller;
use App\Models\Content\Ministry;
use App\Models\Mission\Mission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardMissionController extends Controller
{
    /**
     * Display Mission Dashboard.
     */
    public function index(Request $request)
    {
        // ==========================================
        // 1. TODO STATUS FILTER
        // ==========================================
        $todoStatus = $request->input('cboTodo', 2);

        $ministriesQuery = DB::table('ministries')
            ->select(
                'id',
                'no',
                'year',
                'title',
                'refer',
                'name',
                'status'
            )
            ->orderBy('year', 'desc');

        if ($todoStatus == 2) {
            $ministriesQuery->where('is_archived', 1);
        } else {
            $ministriesQuery->where('is_archived', 2);
        }

        $ministries = $ministriesQuery->get();

        // ==========================================
        // 2. YEAR FILTER
        // ==========================================
        $defaultYear = $ministries->first()->year ?? date('Y');

        $requestYear = $request->input('year');

        $yearExists = $ministries->contains('year', $requestYear);

        $year = ($request->filled('year') && $yearExists)
            ? $requestYear
            : $defaultYear;

        // ==========================================
        // 3. BASE MISSION QUERY
        // Join ministries to filter by year
        // ==========================================
        $missionQuery = Mission::query()
            ->join(
                'ministries',
                'missions.ministry_id',
                '=',
                'ministries.id'
            )
            ->where('ministries.year', $year)
            ->whereNull('missions.deleted_at');

        // ==========================================
        // 4. PAYMENT STATUS COUNTS
        // ==========================================
        $paymentStatusCounts = (clone $missionQuery)
            ->select(
                'missions.payment_status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('missions.payment_status')
            ->pluck('total', 'payment_status');

        $unpaidMissionCount = $paymentStatusCounts['unpaid'] ?? 0;
        $pendingPaymentCount = $paymentStatusCounts['pending'] ?? 0;
        $paidMissionCount = $paymentStatusCounts['paid'] ?? 0;

        // ==========================================
        // 5. PAYMENT ARCHIVED COUNTS
        // ==========================================
        $paymentArchivedCounts = (clone $missionQuery)
            ->select(
                'missions.payment_is_archived',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('missions.payment_is_archived')
            ->pluck('total', 'payment_is_archived');

        $paymentArchived1 = $paymentArchivedCounts[1] ?? 0;
        $paymentArchived2 = $paymentArchivedCounts[2] ?? 0;
        $paymentArchived3 = $paymentArchivedCounts[3] ?? 0;

        // ==========================================
        // 6. PENDING MISSION COUNT
        // ==========================================
        $pendingMissionCount = (clone $missionQuery)
            ->where('missions.payment_is_archived', 2)
            ->count('missions.id');

        // ==========================================
        // 7. PAYMENT EXPORT HISTORY
        // Group paid missions by payment date
        // ==========================================
        $exportLogs = Mission::query()
            ->join(
                'ministries',
                'missions.ministry_id',
                '=',
                'ministries.id'
            )
            ->leftJoin(
                'mission_employees',
                'missions.id',
                '=',
                'mission_employees.mission_id'
            )
            ->where('ministries.year', $year)
            ->where('missions.payment_status', 'paid')
            ->whereNotNull('missions.paid_at')
            ->whereNull('missions.deleted_at')
            ->selectRaw('
                missions.paid_at,
                COUNT(DISTINCT missions.id) as mission_count,
                COALESCE(SUM(mission_employees.total), 0) as total_amount
            ')
            ->groupBy('missions.paid_at')
            ->orderBy('missions.paid_at', 'asc')
            ->get();

        // ==========================================
        // 8. PAYMENT SUMMARY
        // ==========================================
        $totalRounds = $exportLogs->count();
        $totalPaidAmount = $exportLogs->sum('total_amount');
        $totalPaidMissions = $exportLogs->sum('mission_count');

        // ==========================================
        // 9.UNPAID PAYMENT SUMMARY
        // ==========================================
        $unpaidSummary =  Mission::query()
            ->join(
                'ministries',
                'missions.ministry_id',
                '=',
                'ministries.id'
            )
            ->leftJoin(
                'mission_employees',
                'missions.id',
                '=',
                'mission_employees.mission_id'
            )
            ->where('ministries.year', $year)
            ->where('missions.payment_status', 'unpaid')
            ->whereNull('missions.deleted_at')
            ->selectRaw('
                COUNT(DISTINCT missions.id) as mission_count,
                COALESCE(SUM(mission_employees.total), 0) as total_amount
            ')
            ->groupBy('missions.paid_at')
            ->orderBy('missions.created_at', 'asc')
            ->get();

        $unpaidMissionCount = $unpaidSummary->sum('mission_count');
        $unpaidTotalAmount = $unpaidSummary->sum('total_amount');


        // Pending Mission Summary
        $pendingSummary = Mission::query()
            ->join(
                'ministries',
                'missions.ministry_id',
                '=',
                'ministries.id'
            )
            ->leftJoin(
                'mission_employees',
                'missions.id',
                '=',
                'mission_employees.mission_id'
            )
            ->where('ministries.year', $year)
            ->where('missions.payment_status', 'pending')
            ->whereNull('missions.deleted_at')
            ->selectRaw('
                COUNT(DISTINCT missions.id) as mission_count,
                COALESCE(SUM(mission_employees.total), 0) as total_amount
            ')
            ->groupBy('missions.paid_at')
            ->orderBy('missions.created_at', 'asc')
            ->get();


        $pendingMissionCount = $pendingSummary->sum('mission_count');
        $pendingTotalAmount = $pendingSummary->sum('total_amount');

        // ==========================================
        // 10. RETURN VIEW
        // ==========================================
        return view('dashboard::mission.index', [

            'ministries'            => $ministries,
            'year'                  => $year,
            'todoStatus'            => $todoStatus,

            // Payment status
            'unpaidMissionCount'    => $unpaidMissionCount,
            'pendingPaymentCount'   => $pendingPaymentCount,
            'paidMissionCount'      => $paidMissionCount,

            // Payment archive
            'paymentArchived1'      => $paymentArchived1,
            'paymentArchived2'      => $paymentArchived2,
            'paymentArchived3'      => $paymentArchived3,

            // Pending
            'pendingMissionCount'   => $pendingMissionCount,

            // Payment history
            'exportLogs'            => $exportLogs,
            'totalRounds'           => $totalRounds,
            'totalPaidAmount'       => $totalPaidAmount,
            'totalPaidMissions'     => $totalPaidMissions,

            // Total Status
            'unpaidTotalAmount'     => $unpaidTotalAmount,
            'pendingTotalAmount'    => $pendingTotalAmount
        ]);
    }

    /**
     * Get paid mission IDs by payment date.
     */
    public function exportIds(Request $request)
    {
        $request->validate([
            'paid_at' => ['required', 'date'],
            'year' => ['nullable', 'integer'],
        ]);

        $missionIds = Mission::query()
            ->join('ministries', 'missions.ministry_id', '=', 'ministries.id')
            ->where('ministries.year', $request->input('year'))
            ->where('missions.payment_status', 'paid')
            ->where('missions.paid_at', $request->paid_at)
            ->whereNull('missions.deleted_at')
            ->pluck('missions.id');

        return response()->json([
            'success' => true,
            'mission_ids' => $missionIds,
            'message' => $missionIds->isEmpty()
                ? 'រកមិនឃើញបេសកកម្មដែលបានទូទាត់ទេ។'
                : 'រកឃើញទិន្នន័យទូទាត់។',
        ]);
    }

    public function export(Request $request, $year)
    {
        // Unlimited execution time and memory
        loadRunUnlimitedTime();
        try {

            // ==========================================================
            // 1. Ministry
            // ==========================================================

            // Find ministry using selected year
            $ministry = Ministry::where('year', $year)->first();

            if (!$ministry) {
                return back()->with('error', 'Ministry not found for this year.');
            }
            // Encode ministry ID because missions.export expects encoded ministry ID
            $params = encode_params($ministry->id);

            // ==========================================================
            // 2. Validate selected missions
            // ==========================================================

            $validated = $request->validate([
                'cboId' => ['nullable', 'array'],
                'cboId.*' => [
                    'integer',
                    'exists:missions,id',
                ],
            ]);

            $selectedMissionIds =
                $validated['cboId'] ?? [];

            // Remove duplicate IDs
            $selectedMissionIds =
                array_values(array_unique($selectedMissionIds));

            // ==========================================================
            // 3. Base query
            // ==========================================================

            $query = DB::table('missions')

                ->leftJoin(
                    'mission_employees',
                    'missions.id',
                    '=',
                    'mission_employees.mission_id'
                )

                ->leftJoin(
                    'employees',
                    'mission_employees.employee_id',
                    '=',
                    'employees.id'
                )

                ->leftJoin(
                    'positions',
                    'mission_employees.position_id',
                    '=',
                    'positions.id'
                )

                ->leftJoin(
                    'provinces',
                    'missions.province_id',
                    '=',
                    'provinces.id'
                )

                // Ministry
                ->where(
                    'missions.ministry_id',
                    $ministry->id
                )

                // Soft delete
                ->whereNull(
                    'missions.deleted_at'
                )
                ->select([
                    'missions.id',
                    'missions.ministry_id',
                    'missions.legal_number',
                    'missions.legal_date',
                    'missions.description',
                    'missions.province_id',
                    'missions.start_date',
                    'missions.end_date',
                    'missions.days_count',
                    'missions.nights_count',
                    'missions.mission_type',
                    'missions.program_id',
                    'missions.program_sub_id',
                    'missions.cluster_id',

                    'provinces.name as province_name',

                    'mission_employees.employee_title',
                    'mission_employees.employee_id as mission_employee_id',
                    'mission_employees.mission_id as mission_employee_mission_id',
                    'mission_employees.employee_id',
                    'mission_employees.position_id',
                    'mission_employees.level_name',
                    'mission_employees.travel_allowance',
                    'mission_employees.unexpected_budget',
                    'mission_employees.pocket_money',
                    'mission_employees.total_pocket_money',
                    'mission_employees.meal_money',
                    'mission_employees.total_meal_money',
                    'mission_employees.accommodation_money',
                    'mission_employees.total_accommodation_money',
                    'mission_employees.assign_budget',
                    'mission_employees.total',

                    'employees.name_kh',
                    'employees.name_latin',
                    'employees.account_number',
                    'employees.id_number',
                    'employees.created_at',

                    'positions.name as position_name',
                ]);
            // ==========================================================
            // 4. Selected missions
            //
            // If missions were selected, export ONLY those missions.
            // Do not apply the default unpaid filter.
            // ==========================================================

            if (!empty($selectedMissionIds)) {

                $query->whereIn(
                    'missions.id',
                    $selectedMissionIds
                );
            } else {

                // ======================================================
                // 5. No selected missions
                //
                // Use normal filters.
                // ======================================================

                // ------------------------------------------------------
                // Payment Status
                // ------------------------------------------------------

                $cboTodo = $request->input('cboTodo');

                if ($cboTodo == 2) {

                    // Unpaid
                    $query->where(
                        'missions.payment_is_archived',
                        1
                    );
                } elseif ($cboTodo == 3) {

                    // Paid
                    $query->where(
                        'missions.payment_is_archived',
                        2
                    );
                } else {

                    // Default
                    $query->where(
                        'missions.payment_is_archived',
                        1
                    );
                }

                // ------------------------------------------------------
                // Mission Type
                // ------------------------------------------------------

                $missionType =
                    $request->input(
                        'cboMissionType',
                        2
                    );

                if ($missionType == 2) {

                    // Local
                    $query->where(
                        'missions.mission_type_is_archived',
                        1
                    );
                } elseif ($missionType == 3) {

                    // Abroad
                    $query->where(
                        'missions.mission_type_is_archived',
                        2
                    );
                }

                // ------------------------------------------------------
                // Leader / Employee
                // ------------------------------------------------------

                if ($request->filled('cboName')) {

                    $query->where(
                        'missions.leader_id',
                        $request->input('cboName')
                    );
                }

                // ------------------------------------------------------
                // Province
                // ------------------------------------------------------

                if ($request->filled('cboProvince')) {

                    $query->where(
                        'missions.province_id',
                        $request->input('cboProvince')
                    );
                }

                // ------------------------------------------------------
                // Start Date
                // ------------------------------------------------------

                if ($request->filled('start_date')) {

                    $query->whereDate(
                        'missions.start_date',
                        '>=',
                        $request->input('start_date')
                    );
                }

                // ------------------------------------------------------
                // End Date
                // ------------------------------------------------------

                if ($request->filled('end_date')) {

                    $query->whereDate(
                        'missions.end_date',
                        '<=',
                        $request->input('end_date')
                    );
                }
            }

            // ==========================================================
            // 6. Order
            // ==========================================================

            $query->orderBy(
                'missions.created_at',
                'ASC'
            );

            // ==========================================================
            // 7. Get data
            // ==========================================================

            $rows = $query->get();

            // ==========================================================
            // 8. Group by mission ID
            // ==========================================================

            $data = $rows->groupBy('id');

            // ==========================================================
            // 9. Log
            // ==========================================================

            Log::info('Mission Export', [

                'ministry_id' =>
                $ministry->id,

                'selected_mission_ids' =>
                $selectedMissionIds,

                'cboTodo' =>
                $request->input('cboTodo'),

                'mission_type' =>
                $request->input('cboMissionType'),

                'province' =>
                $request->input('cboProvince'),

                'employee' =>
                $request->input('cboName'),

                'start_date' =>
                $request->input('start_date'),

                'end_date' =>
                $request->input('end_date'),

                'row_count' =>
                $rows->count(),

                'mission_count' =>
                $data->count(),
            ]);

            // ==========================================================
            // 10. No data
            // ==========================================================

            if ($data->isEmpty()) {

                flash()
                    ->translate('en')
                    ->option('timeout', 2000)
                    ->error(
                        'មិនមានទិន្នន័យសម្រាប់បង្ហាញទេ!',
                        'បញ្ហា'
                    )
                    ->flash();

                return redirect()
                    ->route(
                        'missions.index',
                        $params
                    );
            }

            // ==========================================================
            // 11. Export Excel
            // ==========================================================

            $export = new MissionExport(
                $data,
                $ministry->id
            );

            return $export->export($request);
        } catch (\Throwable $e) {

            Log::error(
                'Mission Export Error: ' .
                    $e->getMessage(),
                [
                    'trace' =>
                    $e->getTraceAsString(),

                    'request' =>
                    $request->all(),

                    'params' =>
                    $params,
                ]
            );

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->error(
                    'បញ្ហាក្នុងការនាំចេញទិន្នន័យ: ' .
                        $e->getMessage(),
                    'បញ្ហា'
                )
                ->flash();

            return redirect()
                ->route(
                    'missions.index',
                    $params
                );
        }
    }
}
