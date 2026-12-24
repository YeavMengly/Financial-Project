<?php

namespace Modules\Dashboard\App\Http\Controllers;

use App\Exports\Mission\MissionExport;
use App\Http\Controllers\Controller;
use App\Models\Content\Account;
use App\Models\Content\AccountSub;
use App\Models\Content\Chapter;
use App\Models\Content\Cluster;
use App\Models\Content\ExpenseType;
use App\Models\Content\Ministry;
use App\Models\Content\ProgramSub;
use App\Models\Content\PublicService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Material\MaterialEntry;
use App\Models\Material\MaterialRelease;
use App\Models\Mission\Mission;
use App\Models\Settlement\SettlementItems;
use App\Models\Settlement\Store;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $todoStatus = $request->input('cboTodo', 2);

        $ministriesQuery = DB::table('ministries')
            ->select('id', 'no', 'year', 'title', 'refer', 'name', 'status')
            ->orderBy('year', 'desc');

        if ($todoStatus == 2) {
            $ministriesQuery->where('is_archived', 1);
        } else {
            $ministriesQuery->where('is_archived', 2);
        }
        $ministries = $ministriesQuery->get();
        // First available year from current filtered rows
        $defaultYear = $ministries->first()->year ?? date('Y');
        // Requested year
        $requestYear = $request->input('year');

        $yearExists = $ministries->contains('year', $requestYear);
        $year = ($request->filled('year') && $yearExists)
            ? $requestYear
            : $defaultYear;

        // Fetch vouchers
        $beginReportQuery = DB::table('begin_vouchers')
            ->join('ministries', 'begin_vouchers.ministry_id', '=', 'ministries.id')
            ->select('begin_vouchers.*');

        if ($todoStatus == 2) {
            $beginReportQuery->where('ministries.year', $year)
                ->where('ministries.is_archived', 1);
        } else {
            $beginReportQuery->where('ministries.year', $year)
                ->where('ministries.is_archived', 2);
        }

        $beginReport = $beginReportQuery->get();
        // BEGIN VOUCHERS (by year)
        $beginReport = DB::table('begin_vouchers')
            ->join('ministries', 'begin_vouchers.ministry_id', '=', 'ministries.id')
            ->select('begin_vouchers.*')
            ->where('ministries.year', $year)
            ->get();

        $total_fin_law       = $beginReport->sum('fin_law');
        $chartDataFinLaw     = $beginReport->pluck('fin_law')->toArray();
        $totalBeginVoucher   = $beginReport->count();
        $total_new_credit_status     = $beginReport->sum('new_credit_status');
        $chartDataCreditStatus     = $beginReport->pluck('new_credit_status')->toArray();

        $total_deadline_balance = $beginReport->sum('deadline_balance');
        $chartDataDeadLine      = $beginReport->pluck('deadline_balance')->toArray();

        $total_credit       = $beginReport->sum('credit');
        $chartDataCredit     = $beginReport->pluck('credit')->toArray();
        // $totalBeginVoucher   = $beginReport->count();
        $percent_credit = $total_fin_law > 0 ? ($total_credit / $total_fin_law) * 100 : 0;
        $percent_deadline_balance = $total_fin_law > 0 ? ($total_deadline_balance / $total_fin_law) * 100 : 0;
        $percent_fin_law = $total_fin_law > 0 ? 100 : 0;

        $law_average_sum     = $beginReport->sum('law_average');
        $law_correction_sum  = $beginReport->sum('law_correction');
        $law_average_percent    = $law_average_sum / 100;
        $law_correction_percent = $law_correction_sum / 100;

        $chartAvg        = $beginReport->pluck('law_average')->toArray();
        $chartAvgCorrect = $beginReport->pluck('law_correction')->toArray();
        // LOANS
        $loanReport = DB::table('budget_voucher_loans')
            ->join('ministries', 'budget_voucher_loans.ministry_id', '=', 'ministries.id')
            ->select('budget_voucher_loans.*', 'ministries.year')
            ->where('ministries.year', $year)
            ->get();

        $total_total_increase = $loanReport->sum('total_increase');
        $chartTotalIncrease   = $loanReport->pluck('total_increase')->toArray();
        $loanCount            = $loanReport->count();

        $total_decrease = $loanReport->sum('decrease');
        $chartTotalDecrease = $loanReport->pluck('decrease')->toArray();
        $decreaseCount = $loanReport->where('decrease', '>', 0)->count();

        $total_editorial = $loanReport->sum('editorial');
        $chartTotalEditorial = $loanReport->pluck('editorial')->toArray();
        $editorialCount = $loanReport->where('editorial', '>', 0)->count();

        // 1. Get all active header_expenses_type (IDs 1, 2, 3, 4)
        $headers = DB::table('header_expenses_type')
            ->where('status', 1)
            ->orderBy('id', 'asc')
            ->get();

        // 2. Get counts and sums for IDs 2, 3, and 4 directly from budget_allocations (UNCHANGED)
        $allocationsByAccount = DB::table('budget_allocations')
            ->join('ministries', 'budget_allocations.ministry_id', '=', 'ministries.id')
            ->join('begin_vouchers', 'budget_allocations.budget_begin_voucher_id', '=', 'begin_vouchers.id')
            ->where('ministries.year', $year)
            ->whereIn('budget_allocations.budget_header_expense_type_id', [2, 3, 4])
            ->whereNull('budget_allocations.deleted_at')
            ->select(
                'budget_allocations.budget_header_expense_type_id as type_id',
                'begin_vouchers.program_id',
                'begin_vouchers.program_sub_id',
                'begin_vouchers.cluster_id',
                'begin_vouchers.chapter_id',
                'begin_vouchers.account_id',
                'begin_vouchers.account_sub_id',
                DB::raw('COUNT(budget_allocations.id) as total_count'),
                DB::raw('COALESCE(SUM(budget_allocations.amount), 0) as total_amount')
            )
            ->groupBy(
                'budget_allocations.budget_header_expense_type_id',
                'begin_vouchers.program_id',
                'begin_vouchers.program_sub_id',
                'begin_vouchers.cluster_id',
                'begin_vouchers.chapter_id',
                'begin_vouchers.account_id',
                'begin_vouchers.account_sub_id'
            )
            ->get();

        $allocations = $allocationsByAccount->groupBy('type_id')->map(function ($rows, $typeId) {
            return (object) [
                'type_id'      => $typeId,
                'total_count'  => $rows->count(), // Total unique combinations of program/sub-program/account/sub-account
                'total_amount' => $rows->sum('total_amount'),
            ];
        });

        // Chart data for IDs 2, 3, and 4
        $otherChartData = $allocationsByAccount->groupBy('type_id')->map(function ($rows) {
            return $rows->pluck('total_amount')->map(fn($v) => (float) $v)->values()->toArray();
        });

        // 3. Calculate ID = 1 from begin_vouchers minus the sum of [2, 3, 4] (UNCHANGED)
        $allocationSubquery = DB::table('budget_allocations')
            ->select(
                'budget_begin_voucher_id',
                DB::raw('SUM(COALESCE(amount, 0)) AS other_three_sum')
            )
            ->whereIn('budget_header_expense_type_id', [2, 3, 4])
            ->whereNull('deleted_at')
            ->groupBy('budget_begin_voucher_id');

        $type1Summary = DB::table('begin_vouchers')
            ->join('ministries', 'begin_vouchers.ministry_id', '=', 'ministries.id')
            ->leftJoinSub($allocationSubquery, 'alloc', function ($join) {
                $join->on('begin_vouchers.id', '=', 'alloc.budget_begin_voucher_id');
            })
            ->where('ministries.year', $year)
            ->select(
                DB::raw('COUNT(CASE WHEN (COALESCE(begin_vouchers.new_credit_status, 0) - COALESCE(alloc.other_three_sum, 0)) > 0 THEN 1 END) as total_count'),
                DB::raw('COALESCE(SUM(COALESCE(begin_vouchers.new_credit_status, 0) - COALESCE(alloc.other_three_sum, 0)), 0) as total_amount')
            )
            ->first();

        // Chart data for ID = 1 (without affecting $type1Summary count)
        $type1ChartData = DB::table('begin_vouchers')
            ->join('ministries', 'begin_vouchers.ministry_id', '=', 'ministries.id')
            ->leftJoinSub($allocationSubquery, 'alloc', function ($join) {
                $join->on('begin_vouchers.id', '=', 'alloc.budget_begin_voucher_id');
            })
            ->where('ministries.year', $year)
            ->select(
                DB::raw('(COALESCE(begin_vouchers.new_credit_status, 0) - COALESCE(alloc.other_three_sum, 0)) as net_amount')
            )
            ->having('net_amount', '>', 0)
            ->pluck('net_amount')
            ->map(fn($v) => (float) $v)
            ->values()
            ->toArray();

        // 4. Combine all 4 IDs (1, 2, 3, 4) for the UI cards
        $expenseTypeCards = $headers->map(function ($header) use ($allocations, $type1Summary, $type1ChartData, $otherChartData) {
            if ($header->id == 1) {
                $count     = $type1Summary->total_count ?? 0;
                $amount    = $type1Summary->total_amount ?? 0;
                $chartData = $type1ChartData ?? [];
            } else {
                $count     = $allocations[$header->id]->total_count ?? 0;
                $amount    = $allocations[$header->id]->total_amount ?? 0;
                $chartData = $otherChartData[$header->id] ?? [];
            }

            return (object) [
                'id'           => $header->id,
                'name_kh'      => $header->name_kh,
                'total_count'  => $count,
                'total_amount' => $amount,
                'chart_data'   => $chartData,
            ];
        });
        // DUEL Entry
        $duelEntries = DB::table('duel_entries')
            ->join('ministries', 'duel_entries.ministry_id', '=', 'ministries.id')
            ->select('duel_entries.*', 'ministries.year')
            ->where('ministries.year', $year)
            ->get();

        $totalsByItem = $duelEntries->groupBy('item_name')->map(fn($rows) => $rows->sum('quantity'));

        $qtyFuel   = $totalsByItem['1'] ?? 0;
        $qtyDiesel = $totalsByItem['2'] ?? 0;
        $qtyOil    = $totalsByItem['3'] ?? 0;

        $chartDataFuel   = $duelEntries->where('item_name', 1)->pluck('quantity')->toArray();
        $chartDataDiesel = $duelEntries->where('item_name', 2)->pluck('quantity')->toArray();
        $chartDataOil    = $duelEntries->where('item_name', 3)->pluck('quantity')->toArray();

        $totalFuel   = $duelEntries->where('item_name', 1)->count();
        $totalDiesel = $duelEntries->where('item_name', 2)->count();
        $totalOil    = $duelEntries->where('item_name', 3)->count();

        // Duel Release
        $duelReleases = DB::table('duel_releases')
            ->join('ministries', 'duel_releases.ministry_id', '=', 'ministries.id')
            ->select('duel_releases.*', 'ministries.year')
            ->where('ministries.year', $year)
            ->get();

        $totalsReleaseByItem = $duelReleases
            ->groupBy('item_name')
            ->map(fn($rows) => $rows->sum('quantity_request'));

        $qtyFuelRelease   = $totalsReleaseByItem[1] ?? 0;
        $qtyDieselRelease = $totalsReleaseByItem[2] ?? 0;
        $qtyOilRelease    = $totalsReleaseByItem[3] ?? 0;

        $chartReleaseFuel   = $duelReleases->where('item_name', 1)->pluck('quantity_request')->toArray();
        $chartReleaseDiesel = $duelReleases->where('item_name', 2)->pluck('quantity_request')->toArray();
        $chartReleaseOil    = $duelReleases->where('item_name', 3)->pluck('quantity_request')->toArray();

        $totalFuelRelease   = $duelReleases->where('item_name', 1)->count();
        $totalDieselRelease = $duelReleases->where('item_name', 2)->count();
        $totalOilRelease    = $duelReleases->where('item_name', 3)->count();

        /*
    |--------------------------------------------------------------------------
    | Remaining
    |--------------------------------------------------------------------------
    */

        $qtyFuelRemain = max(
            $qtyFuel - $qtyFuelRelease,
            0
        );

        $qtyDieselRemain = max(
            $qtyDiesel - $qtyDieselRelease,
            0
        );

        $qtyOilRemain = max(
            $qtyOil - $qtyOilRelease,
            0
        );

        $totalEntry   = $duelEntries->count();

        /*
    |--------------------------------------------------------------------------
    | Release Lists For Modal
    |--------------------------------------------------------------------------
    */

        $fuelReleases = $duelReleases
            ->where('item_name', 1)
            ->values();

        $dieselReleases = $duelReleases
            ->where('item_name', 2)
            ->values();

        $oilReleases = $duelReleases
            ->where('item_name', 3)
            ->values();
        $itemOptions = ['ប្រេងសាំង', 'ប្រេងម៉ាស៊ូត', 'ប្រេងម៉ាស៊ីន'];
        // MATERIAL
        $materialQuery = DB::table('material_entries')
            ->join('ministries', 'material_entries.ministry_id', '=', 'ministries.id')
            ->select('material_entries.*', 'ministries.year')
            ->where('ministries.year', $year);

        $materialEntries = $materialQuery->get();
        $total_quantity = $materialEntries->sum('quantity');
        $chartTotalquantity = $materialEntries->pluck('quantity')->toArray();
        $materialCount = $materialEntries->count();

        $programTotals = DB::table('begin_vouchers')
            ->join('ministries', 'begin_vouchers.ministry_id', '=', 'ministries.id')
            ->groupBy('begin_vouchers.program_id')
            ->selectRaw('
        begin_vouchers.program_id,
        SUM(begin_vouchers.fin_law) AS fin_law,
        SUM(begin_vouchers.apply) AS apply,
        SUM(begin_vouchers.deadline_balance) AS remain,
        SUM(begin_vouchers.credit) AS credit,
        COUNT(*) AS total_records
    ')
            ->get()
            ->keyBy('program_id');

        $data = DB::table('programs')
            ->join('ministries', 'programs.ministry_id', '=', 'ministries.id')
            ->where('ministries.year', $year)
            ->select('programs.*', 'ministries.year')
            ->orderBy('no')
            ->get();
        // total count pro
        $totalProgaramVoucher = DB::table('budget_vouchers')
            ->where('budget_vouchers.is_archived', 1)
            ->where('budget_vouchers.status', 'todo')
            ->join('ministries', 'budget_vouchers.ministry_id', '=', 'ministries.id')
            ->groupBy('budget_vouchers.program_id')
            ->selectRaw('
        budget_vouchers.program_id,
        COUNT(*) AS total_record_voucher
    ')
            ->get()
            ->keyBy('program_id');

        $totalProgaramMandate = DB::table('budget_mandates')
            ->where('budget_mandates.is_archived', 2)
            ->where('budget_mandates.status', 'done')
            ->join('ministries', 'budget_mandates.ministry_id', '=', 'ministries.id')
            ->groupBy('budget_mandates.program_id')
            ->selectRaw('
        budget_mandates.program_id,
        COUNT(*) AS total_record_mandate
    ')
            ->get()
            ->keyBy('program_id');
        $programs = $data->map(function ($data) use ($programTotals, $totalProgaramVoucher, $totalProgaramMandate) {
            $total = $programTotals[$data->id] ?? null;
            $totalVoucher = $totalProgaramVoucher[$data->id] ?? null;
            $totalMandate = $totalProgaramMandate[$data->id] ?? null;

            $data->fin_law        = $total->fin_law        ?? 0;
            $data->apply          = $total->apply          ?? 0;
            $data->remain         = $total->remain         ?? 0;
            $data->credit         = $total->credit         ?? 0;
            $data->total_record_voucher  = $totalVoucher->total_record_voucher  ?? 0;
            $data->total_record_mandate  = $totalMandate->total_record_mandate  ?? 0;
            $data->total_records  = $total->total_records  ?? 0;
            $data->percent        = $data->fin_law > 0 ? ($data->apply / $data->fin_law) * 100 : 0;
            return $data;
        });

        $chapters = Chapter::where('ministries.year', $year)
            ->join('ministries', 'chapters.ministry_id', '=', 'ministries.id')
            ->select('chapters.*')
            ->orderBy('no')
            ->get();
        $chapterTotals = DB::table('begin_vouchers')
            ->join('ministries', 'begin_vouchers.ministry_id', '=', 'ministries.id')
            ->where('ministries.year', $year)
            ->groupBy('begin_vouchers.chapter_id')
            ->selectRaw('
        begin_vouchers.chapter_id,
        SUM(begin_vouchers.fin_law) AS fin_law,
        SUM(begin_vouchers.apply) AS apply,
        SUM(begin_vouchers.deadline_balance) AS remain,
        SUM(begin_vouchers.credit) AS credit,
        COUNT(*) AS total_records
    ')
            ->get()
            ->keyBy('chapter_id');

        $chapters = $chapters->map(function ($chapter) use ($chapterTotals) {

            $total = $chapterTotals[$chapter->no] ?? null;
            $chapter->fin_law       = $total->fin_law ?? 0;
            $chapter->apply         = $total->apply ?? 0;
            $chapter->remain        = $total->remain ?? 0;
            $chapter->credit        = $total->credit ?? 0;
            $chapter->deadline_balance        = $total->deadline_balance ?? 0;
            $chapter->total_records = $total->total_records ?? 0;
            // example percentage
            $chapter->percent_apply = $chapter->fin_law > 0
                ? round(($chapter->apply / $chapter->fin_law) * 100, 2)
                : 0;

            return $chapter;
        });

        $chapterLabels = $chapters->pluck('no')->map(fn($n) => " $n");
        $finLawData    = $chapters->pluck('fin_law');
        $remainData    = $chapters->pluck('remain');
        $deadlineData    = $chapters->pluck('credit');

        $account = Account::where('ministries.year', $year)
            ->join('ministries', 'accounts.ministry_id', '=', 'ministries.id')
            ->leftJoin('chapters', 'accounts.chapter_id', '=', 'chapters.id')
            ->select('accounts.*')
            ->orderBy('no')
            ->get();

        $accountTotal = DB::table('begin_vouchers')
            ->join('ministries', 'begin_vouchers.ministry_id', '=', 'ministries.id')
            ->where('ministries.year', $year)
            ->groupBy('begin_vouchers.account_id')
            ->selectRaw('
        begin_vouchers.account_id,
        SUM(begin_vouchers.fin_law) AS fin_law,
        SUM(begin_vouchers.deadline_balance) as deadline_balance,
        SUM(begin_vouchers.credit) as credit,
        COUNT(*) AS total_records
    ')
            ->get()
            ->keyBy('account_id');
        $accounts = $account->map(function ($account) use ($accountTotal) {
            $total = $accountTotal[$account->no] ?? null;
            $account->fin_law  = $total->fin_law ?? 0;
            $account->deadline_balance  = $total->deadline_balance ?? 0;
            $account->credit        = $total->credit ?? 0;
            $account->percent       = $account->fin_law > 0
                ? ($account->deadline_balance / $account->fin_law) * 100
                : 0;
            return $account;
        });
        // expense Type donut chart
        // Fetch datasets
        $budgetVouchers = DB::table('budget_vouchers')
            ->join('ministries', 'budget_vouchers.ministry_id', '=', 'ministries.id')
            ->where('budget_vouchers.is_archived', 1)
            ->where('budget_vouchers.status', 'todo')
            ->select('budget_vouchers.*')
            ->whereNull('budget_vouchers.deleted_at')
            ->where('ministries.year', $year)
            ->get();

        $budgetMandate = DB::table('budget_mandates')
            ->join('ministries', 'budget_mandates.ministry_id', '=', 'ministries.id')
            ->where('budget_mandates.is_archived', 2)
            ->where('budget_mandates.status', 'done')
            ->whereNull('budget_mandates.deleted_at')
            ->select('budget_mandates.*')
            ->where('ministries.year', $year)
            ->get();

        // Calculate sums (casting expense_type_id to integer)
        $expenditure_Guarantee   = (float) $budgetVouchers->where('expense_type_id', 1)->sum('budget');
        $advance_Payment         = (float) $budgetVouchers->where('expense_type_id', 2)->sum('budget');
        $expense_Record          = (float) $budgetVouchers->where('expense_type_id', 3)->sum('budget');
        $procurement             = (float) $budgetVouchers->where('expense_type_id', 4)->sum('budget');

        $direct_Payment          = (float) $budgetMandate->where('expense_type_id', 1)->sum('budget');
        $payment                 = (float) $budgetMandate->where('expense_type_id', 2)->sum('budget');
        $payment_Deadline        = (float) $budgetMandate->where('expense_type_id', 3)->sum('budget');
        $expenditure_Procurement = (float) $budgetMandate->where('expense_type_id', 4)->sum('budget');

        // Corrected counts (removed spaces from '2')
        $totalCountArch     = $budgetVouchers->where('expense_type_id', 1)->count();
        $totalCountAdvance  = $budgetVouchers->where('expense_type_id', 2)->count();
        $totalCountExpenseR = $budgetVouchers->where('expense_type_id', 3)->count();
        $totalCountPro      = $budgetVouchers->where('expense_type_id', 4)->count();

        $totalCountDir      = $budgetMandate->where('expense_type_id', 1)->count();
        $totalCountPayment  = $budgetMandate->where('expense_type_id', 2)->count();
        $totalCountPaymentD = $budgetMandate->where('expense_type_id', 3)->count();
        $totalCountExp      = $budgetMandate->where('expense_type_id', 4)->count();

        // Calculate Total Expenses across all categories
        $budgetReport = DB::table('begin_vouchers')
            ->join('ministries', 'begin_vouchers.ministry_id', '=', 'ministries.id')
            ->select('begin_vouchers.*')
            ->where('ministries.year', $year)
            ->get();

        // 1. Get total baseline budget (float)
        $total_fin_law = (float) $budgetReport->sum('fin_law');

        // 2. Compute percentages relative to $total_fin_law
        $percent_expenditure_Guarantee   = $total_fin_law > 0 ? ($expenditure_Guarantee / $total_fin_law) * 100 : 0;
        $percent_advance_Payment         = $total_fin_law > 0 ? ($advance_Payment / $total_fin_law) * 100 : 0;
        $percent_expense_record          = $total_fin_law > 0 ? ($expense_Record / $total_fin_law) * 100 : 0;
        $percent_procurement             = $total_fin_law > 0 ? ($procurement / $total_fin_law) * 100 : 0;

        $percent_direct_Payment          = $total_fin_law > 0 ? ($direct_Payment / $total_fin_law) * 100 : 0;
        $percent_Payment                 = $total_fin_law > 0 ? ($payment / $total_fin_law) * 100 : 0;
        $percent_Payment_Deadline        = $total_fin_law > 0 ? ($payment_Deadline / $total_fin_law) * 100 : 0;
        $percent_expenditure_Procurement = $total_fin_law > 0 ? ($expenditure_Procurement / $total_fin_law) * 100 : 0;

        $totalDir = $expenditure_Guarantee > 0 ? $expenditure_Guarantee - $direct_Payment : 0;
        $totalPayment = $advance_Payment > 0 ? $advance_Payment - $payment : 0;
        $totalDirPayment = $expense_Record > 0 ? $expense_Record - $payment_Deadline : 0;
        $totalExpenditureProcurement = $procurement > 0 ? $procurement - $expenditure_Procurement : 0;
        $totalFinLaw = $total_fin_law > 0 ? $total_fin_law - ($expenditure_Guarantee + $advance_Payment + $expense_Record + $procurement) : 0;

        // =========================
        // MATERIAL ENTRY
        // =========================
        // $materialEntry = MaterialEntry::query()
        //     ->select(
        //         DB::raw('MONTH(updated_at) as month'),
        //         DB::raw('COUNT(DISTINCT p_name) as total_product'),
        //         DB::raw('SUM(qty) as total_qty'),
        //         DB::raw('SUM(total_price) as total_price')
        //     )
        //     ->whereYear('updated_at', now()->year)
        //     ->groupBy(DB::raw('MONTH(updated_at)'))
        //     ->orderBy('month')
        //     ->get()
        //     ->keyBy('month');
        // =========================
        // MATERIAL ENTRY
        // =========================
        $materialEntry = MaterialEntry::query()
            ->join('ministries', 'material_entries.ministry_id', '=', 'ministries.id')
            ->select(
                DB::raw('MONTH(material_entries.updated_at) as month'),
                DB::raw('COUNT(DISTINCT material_entries.p_name) as total_product'),
                DB::raw('SUM(material_entries.qty) as total_qty'),
                DB::raw('SUM(material_entries.total_price) as total_price')
            )
            ->where('ministries.year', $year)
            ->groupBy(DB::raw('MONTH(material_entries.updated_at)'))
            ->orderBy('month')
            ->get()
            ->keyBy('month');


        // =========================
        // MATERIAL RELEASE
        // =========================
        // $materialRelease = MaterialRelease::query()
        //     ->select(
        //         DB::raw('MONTH(updated_at) as month'),
        //         DB::raw('COUNT(DISTINCT p_name) as total_product'),
        //         DB::raw('SUM(quantity_request) as total_qty'),
        //         DB::raw('SUM(total_price) as total_price')
        //     )
        //     ->whereYear('updated_at', now()->year)
        //     ->groupBy(DB::raw('MONTH(updated_at)'))
        //     ->orderBy('month')
        //     ->get()
        //     ->keyBy('month');
        // =========================
        // MATERIAL RELEASE
        // =========================
        $materialRelease = MaterialRelease::query()
            ->join('ministries', 'material_releases.ministry_id', '=', 'ministries.id')
            ->select(
                DB::raw('MONTH(material_releases.updated_at) as month'),
                DB::raw('COUNT(DISTINCT material_releases.p_name) as total_product'),
                DB::raw('SUM(material_releases.quantity_request) as total_qty'),
                DB::raw('SUM(material_releases.total_price) as total_price')
            )
            ->where('ministries.year', $year)
            ->groupBy(DB::raw('MONTH(material_releases.updated_at)'))
            ->orderBy('month')
            ->get()
            ->keyBy('month');



        // =========================
        // MONTHLY DATA
        // =========================
        $months = [
            1  => 'Jan',
            2  => 'Feb',
            3  => 'Mar',
            4  => 'Apr',
            5  => 'May',
            6  => 'Jun',
            7  => 'Jul',
            8  => 'Aug',
            9  => 'Sep',
            10 => 'Oct',
            11 => 'Nov',
            12 => 'Dec',
        ];

        $chartLabels = [];
        $entryQty = [];
        $releaseQty = [];
        $entryPrice = [];
        $releasePrice = [];
        $entryTotalQ = [];
        $releaseTotalQ = [];

        // foreach ($months as $monthNumber => $monthName) {

        //     $chartLabels[] = $monthName;

        //     $entry = $materialEntry->get($monthNumber);
        //     $release = $materialRelease->get($monthNumber);

        //     $entryQty[] = (float) ($entry->total_product ?? 0);
        //     $releaseQty[] = (float) ($release->total_product ?? 0);

        //     $entryTotalQ[] = (float) ($entry->total_qty ?? 0);
        //     $releaseTotalQ[] = (float) ($release->total_qty ?? 0);

        //     $entryPrice[] = (float) ($entry->total_price ?? 0);
        //     $releasePrice[] = (float) ($release->total_price ?? 0);
        // }
        for ($month = 1; $month <= 12; $month++) {

            $entry = $materialEntry->get($month);
            $release = $materialRelease->get($month);

            $chartLabels[] = \Carbon\Carbon::create()
                ->month($month)
                ->format('M');

            $entryProducts[] = (int) ($entry->total_product ?? 0);
            $releaseProducts[] = (int) ($release->total_product ?? 0);

            $entryQty[] = (float) ($entry->total_qty ?? 0);
            $releaseQty[] = (float) ($release->total_qty ?? 0);

            $entryPrice[] = (float) ($entry->total_price ?? 0);
            $releasePrice[] = (float) ($release->total_price ?? 0);
        }

        // =========================
        // OVERALL SUMMARY
        // =========================
        $totalEntryQty = array_sum($entryQty);
        $totalReleaseQty = array_sum($releaseQty);

        $totalEntryPrice = array_sum($entryPrice);
        $totalReleasePrice = array_sum($releasePrice);

        $totalEntryProducts = $materialEntry->sum('total_product');
        $totalReleaseProducts = $materialRelease->sum('total_product');

        // $months = [
        //     1  => 'Jan',
        //     2  => 'Feb',
        //     3  => 'Mar',
        //     4  => 'Apr',
        //     5  => 'May',
        //     6  => 'Jun',
        //     7  => 'Jul',
        //     8  => 'Aug',
        //     9  => 'Sep',
        //     10 => 'Oct',
        //     11 => 'Nov',
        //     12 => 'Dec',
        // ];

        $chartLabels = [];
        $fuelEntryQty = [];
        $fuelReleaseQty = [];
        $fuelRemainQty = [];

        foreach ($months as $monthNumber => $monthName) {

            $chartLabels[] = $monthName;

            // Duel Entry for this month
            $entry = $duelEntries
                ->filter(function ($row) use ($monthNumber) {
                    return !empty($row->created_at)
                        && \Carbon\Carbon::parse($row->created_at)->month == $monthNumber;
                })
                ->where('item_name', 1);

            // Duel Release for this month
            $release = $duelReleases
                ->filter(function ($row) use ($monthNumber) {
                    return !empty($row->date_release)
                        && \Carbon\Carbon::parse($row->date_release)->month == $monthNumber;
                })
                ->where('item_name', 1);

            $entryQty[] = (float) $entry->sum('quantity');

            $releaseQty[] = (float) $release->sum('quantity_request');

            // Remaining for that month
            $fuelRemainQty[] = max(
                $entry->sum('quantity') - $release->sum('quantity_request'),
                0
            );
        }

        // Mission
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


        // $publicService = PublicService::query()
        //     ->where('ministries.year', $year)
        //     ->get();

        $revenueByCategory = SettlementItems::query()
            ->join(
                'ministries',
                'settlement_items.ministry_id',
                '=',
                'ministries.id'
            )
            ->join(
                'public_services',
                'settlement_items.service_code',
                '=',
                'public_services.service_code'
            )
            ->join(
                'public_service_categories',
                'public_services.categories_id',
                '=',
                'public_service_categories.id'
            )->where('ministries.year', $year)
            ->select(
                'public_service_categories.service_cate_name',
                'public_service_categories.service_is_ministry',
                DB::raw('SUM(settlement_items.total_paid) as total_revenue')
            )
            ->groupBy(
                'public_service_categories.id',
                'public_service_categories.service_cate_name',
                'public_service_categories.service_is_ministry'
            )
            ->get();

        $ministryRevenue = $revenueByCategory
            ->where('service_is_ministry', 1)
            ->sum('total_revenue');

        $provinceRevenue = $revenueByCategory
            ->where('service_is_ministry', 0)
            ->sum('total_revenue');


        $totalBanks = Store::distinct('bank_categorie_id')
            ->join(
                'ministries',
                'stores.ministry_id',
                '=',
                'ministries.id'
            )->where('ministries.year', $year)
            ->count('bank_categorie_id');

        $banks = SettlementItems::query()
            ->join('stores', 'settlement_items.store_id', '=', 'stores.id')
            ->join(
                'bank_categories',
                'stores.bank_categorie_id',
                '=',
                'bank_categories.id'
            )
            ->join(
                'ministries',
                'settlement_items.ministry_id',
                '=',
                'ministries.id'
            )->where('ministries.year', $year)
            ->select(
                'bank_categories.bank_name_en',
                DB::raw('SUM(settlement_items.total_paid) as total_revenue')
            )

            ->groupBy(
                'bank_categories.id',
                'bank_categories.bank_name_en'
            )
            ->orderByDesc('total_revenue')
            ->get()
            ->mapWithKeys(fn($item) => [
                $item->bank_name_en => (float) $item->total_revenue
            ])
            ->toArray();

        $allocation = SettlementItems::query()
            ->join(
                'ministries',
                'settlement_items.ministry_id',
                '=',
                'ministries.id'
            )
            ->where('ministries.year', $year)
            ->selectRaw("
                SUM(settlement_items.alloc_national) as National,
                SUM(settlement_items.alloc_mlvt) as MLVT,
                SUM(settlement_items.alloc_pfm) as PFM,
                SUM(settlement_items.alloc_interior) as Interior,
                SUM(settlement_items.alloc_mef) as MEF
            ")
            ->first();

        $allocation = collect([
            'ថវិកាជាតិ' => $allocation->National ?? 0,
            'ក្រ.ក.ប'     => $allocation->MLVT ?? 0,
            'PFM'      => $allocation->PFM ?? 0,
            'ក.មផ' => $allocation->Interior ?? 0,
            'ក.សហវ'      => $allocation->MEF ?? 0,
        ])->map(fn($value) => (float) $value)
            ->toArray();


        $stats = [
            [
                'សរុបចំណូល',
                number_format($ministryRevenue + $provinceRevenue) . ' រៀល',
                // '+8.5%',
                'coins',
                '#1d7ff0'
            ],
            [
                'ចំណូលថ្នាក់ជាតិ',
                number_format($ministryRevenue) . ' រៀល',
                // '+7.2%',
                'building-bank',
                '#2f9e6e'
            ],
            [
                'ថ្នាក់ក្រោមជាតិ',
                number_format($provinceRevenue) . ' រៀល',
                // '+9.8%',
                'map-pin',
                '#f7931e'
            ],
            [
                'សរុបធនាគារ',
                number_format($totalBanks),
                // '+0',
                'building-bank',
                '#7656c9'
            ],
        ];

        $systemStats = Store::query()
            ->join('ministries', 'stores.ministry_id', '=', 'ministries.id')
            ->leftJoin(
                'settlement_items',
                'stores.id',
                '=',
                'settlement_items.store_id'
            )
            ->whereIn('stores.system_name', ['LACMS', 'FWCMS', 'CamDX'])
            ->where('ministries.year', $year)
            ->selectRaw('
                stores.system_name,
                COUNT(DISTINCT stores.id) as total_reports,
                MAX(stores.report_date) as latest_report_date,
                COALESCE(SUM(settlement_items.total_paid), 0) as total_revenue
            ')
            ->groupBy('stores.system_name')
            ->get()
            ->keyBy('system_name');

        $systemCards = collect([
            [
                'name' => 'LACMS',
                'title' => 'LACMS',
                'icon' => 'bx-buildings',
                'color' => '#1d7ff0',
            ],
            [
                'name' => 'FWCMS',
                'title' => 'FWCMS',
                'icon' => 'bx-globe',
                'color' => '#2f9e6e',
            ],
            [
                'name' => 'CamDX',
                'title' => 'CamDX',
                'icon' => 'bx-transfer',
                'color' => '#7656c9',
            ],
        ])->map(function ($system) use ($systemStats) {
            $data = $systemStats->get($system['name']);

            return array_merge($system, [
                'total_revenue' => (float) ($data->total_revenue ?? 0),
                'total_reports' => (int) ($data->total_reports ?? 0),
                'latest_report' => $data->latest_report_date ?? null,
            ]);
        });

        // dd($allocation);
        return view('dashboard::index', [
            'chartLabels' => $chartLabels,
            'entryQty' => $entryQty,
            'releaseQty' => $releaseQty,
            'entryPrice' => $entryPrice,
            'releasePrice' => $releasePrice,
            'entryTotalQ' => $entryTotalQ,
            'releaseTotalQ' => $releaseTotalQ,
            'totalEntryQty' => $totalEntryQty,
            'totalReleaseQty' => $totalReleaseQty,
            'totalEntryPrice' => $totalEntryPrice,
            'totalReleasePrice' => $totalReleasePrice,
            'totalEntryProducts' => $totalEntryProducts,
            'totalReleaseProducts' => $totalReleaseProducts,

            'ministries' => $ministries,
            'selectedYear' => $year,
            'total_fin_law' => $total_fin_law,
            'chartDataFinLaw' => $chartDataFinLaw,
            'totalBeginVoucher' => $totalBeginVoucher,
            'total_new_credit_status' => $total_new_credit_status,
            'chartDataCreditStatus' => $chartDataCreditStatus,
            'total_deadline_balance' => $total_deadline_balance,
            'chartDataDeadLine' => $chartDataDeadLine,
            'total_credit' => $total_credit,
            'chartDataCredit' => $chartDataCredit,
            'law_average_percent' => $law_average_percent,
            'law_correction_percent' => $law_correction_percent,
            'chartAvg' => $chartAvg,
            'chartAvgCorrect' => $chartAvgCorrect,
            'total_total_increase' => $total_total_increase,
            'chartTotalIncrease' => $chartTotalIncrease,
            'loanCount' => $loanCount,
            'total_decrease' => $total_decrease,
            'chartTotalDecrease' => $chartTotalDecrease,
            'decreaseCount' => $decreaseCount,
            'total_editorial' => $total_editorial,
            'chartTotalEditorial' => $chartTotalEditorial,
            'editorialCount' => $editorialCount,
            'qtyFuel' => $qtyFuel,
            'qtyDiesel' => $qtyDiesel,
            'qtyOil' => $qtyOil,
            'chartDataFuel' => $chartDataFuel,
            'chartDataDiesel' => $chartDataDiesel,
            'chartDataOil' => $chartDataOil,
            'totalFuel' => $totalFuel,
            'totalDiesel' => $totalDiesel,
            'totalOil' => $totalOil,
            'qtyFuelRelease' => $qtyFuelRelease,
            'qtyDieselRelease' => $qtyDieselRelease,
            'qtyOilRelease' => $qtyOilRelease,
            'itemOptions' => $itemOptions,
            'totalFuelRelease' => $totalFuelRelease,
            'totalDieselRelease' => $totalDieselRelease,
            'totalOilRelease' => $totalOilRelease,
            'total_quantity' => $total_quantity,
            'chartTotalquantity' => $chartTotalquantity,
            'materialCount' => $materialCount,
            'programs' => $programs,
            'programTotals' => $programTotals,
            'totalProgaramMandate' => $totalProgaramMandate,
            'percent_credit'           => round($percent_credit, 2),
            'percent_deadline_balance' => round($percent_deadline_balance, 2),
            'percent_fin_law'           => round($percent_fin_law, 2),
            'chapters' => $chapters,
            'chapterLabels' => $chapterLabels,
            'finLawData' => $finLawData,
            'remainData' => $remainData,
            'deadlineData' => $deadlineData,
            'accounts' => $accounts,
            'expenditure_Guarantee' => $expenditure_Guarantee,
            'advance_Payment' => $advance_Payment,
            'procurement' => $procurement,
            'direct_Payment' => $direct_Payment,
            'payment' => $payment,
            'expense_Record' => $expense_Record,
            'payment_Deadline' => $payment_Deadline,
            'expenditure_Procurement' => $expenditure_Procurement,
            'expenseTypeCards' =>   $expenseTypeCards,

            'percent_expenditure_Guarantee' => $percent_expenditure_Guarantee,
            'percent_advance_Payment' => $percent_advance_Payment,
            'percent_direct_Payment' => $percent_direct_Payment,
            'percent_Payment' => $percent_Payment,
            'percent_expense_record' => $percent_expense_record,
            'percent_Payment_Deadline' => $percent_Payment_Deadline,
            'percent_procurement' => $percent_procurement,
            'percent_expenditure_Procurement' => $percent_expenditure_Procurement,

            'totalCountArch' => $totalCountArch,
            'totalCountDir' => $totalCountDir,
            'totalDir' => $totalDir,
            'totalPayment' => $totalPayment,
            'totalDirPayment' => $totalDirPayment,
            'totalCountAdvance' => $totalCountAdvance,
            'totalCountPayment' => $totalCountPayment,
            'totalCountExpenseR' => $totalCountExpenseR,
            'totalCountPaymentD' => $totalCountPaymentD,
            'totalCountPro' => $totalCountPro,
            'totalCountExp' => $totalCountExp,
            'totalExpenditureProcurement' => $totalExpenditureProcurement,
            'totalFinLaw' => $totalFinLaw,


            'fuelReleases' => $fuelReleases,
            'dieselReleases' => $dieselReleases,
            'oilReleases' => $oilReleases,

            // 'chartLabels' => $chartLabels,
            'fuelEntryQty' => $fuelEntryQty,
            'fuelReleaseQty' => $fuelReleaseQty,
            'fuelRemainQty' => $fuelRemainQty,


            // Mission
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
            'pendingTotalAmount'    => $pendingTotalAmount,

            'stats' => $stats,
            // 'stats' => [
            //     ['Total Revenue', '$2,850,000', '+8.5%', 'coins', '#1d7ff0'],
            //     ['Ministry Revenue', '$1,720,000', '+7.2%', 'building-bank', '#2f9e6e'],
            //     ['Province Revenue', '$1,130,000', '+9.8%', 'map-pin', '#f7931e'],
            //     ['Total Banks', '8', '+0', 'building-bank', '#7656c9'],
            // ],
            // 'banks' => ['ABA' => 950000, 'ACLEDA' => 720000, 'CANADIA' => 520000, 'SATHAPANA' => 380000, 'Other' => 300000],

            // 'allocation' => ['National' => 1282500, 'MLVT' => 570000, 'PFM' => 427500, 'Interior' => 342000, 'MEF' => 228000],
            'banks' => $banks,
            'allocation' => $allocation,
            'systemCards' => $systemCards,
            'ministry' => [
                'Ministry of Economy and Finance' => 620000,
                'Ministry of Interior' => 540000,
                'Ministry of Public Works' => 480000,
                'Ministry of Education' => 410000,
                'Other Ministries' => 800000,
            ],
            'provinces' => [
                'Phnom Penh' => 520000,
                'Kandal' => 380000,
                'Siem Reap' => 340000,
                'Battambang' => 290000,
                'Other Provinces' => 1320000,
            ],
            'trend' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                'Total Revenue' => [1.55, 1.75, 2.08, 2.47, 2.67, 3.0],
                'Ministry' => [0.92, 1.02, 1.12, 1.26, 1.37, 1.5],
                'Province' => [0.43, 0.48, 0.53, 0.6, 0.68, 0.79],
            ],
        ]);
    }
    // Modal Program
    public function getProgramSubs($programId)
    {
        // 1️⃣ Get program subs
        $programSubs = ProgramSub::where('program_id', $programId)
            ->select('id', 'no', 'decription')
            ->get();

        // 2️⃣ Get totals grouped by program_sub_id
        $programSubTotals = DB::table('begin_vouchers')
            ->where('program_id', $programId) // 🔥 IMPORTANT
            ->groupBy('program_sub_id')
            ->selectRaw('
            program_sub_id,
            SUM(fin_law) AS fin_law,
            SUM(apply) AS apply,
            SUM(deadline_balance) AS remain,
            SUM(credit) AS credit,
            COUNT(*) AS total_records
        ')
            ->get()
            ->keyBy('program_sub_id');
        // total count pro
        $totalProSubVoucher = DB::table('budget_vouchers')
            ->where('budget_vouchers.is_archived', 1)
            ->where('budget_vouchers.status', 'todo')
            ->join('ministries', 'budget_vouchers.ministry_id', '=', 'ministries.id')
            ->groupBy('budget_vouchers.program_sub_id')
            ->selectRaw('
        budget_vouchers.program_sub_id,
        COUNT(*) AS total_record_sub_voucher
    ')
            ->get()
            ->keyBy('program_sub_id');
        $totalProSubMandate = DB::table('budget_mandates')
            ->where('budget_mandates.is_archived', 2)
            ->where('budget_mandates.status', 'done')
            ->join('ministries', 'budget_mandates.ministry_id', '=', 'ministries.id')
            ->groupBy('budget_mandates.program_sub_id')
            ->selectRaw('
        budget_mandates.program_sub_id,
        COUNT(*) AS total_record_sub_mandate
    ')
            ->get()
            ->keyBy('program_sub_id');

        // 3️⃣ Merge totals into program subs
        $programSubs = $programSubs->map(function ($sub) use ($programSubTotals, $totalProSubVoucher, $totalProSubMandate) {
            $total = $programSubTotals->get($sub->id);
            $totalSubVoucher = $totalProSubVoucher[$sub->id] ?? null;
            $totalSubMandate = $totalProSubMandate[$sub->id] ?? null;

            $sub->fin_law       = $total->fin_law ?? 0;
            $sub->apply         = $total->apply ?? 0;
            $sub->remain        = $total->remain ?? 0;
            $sub->credit        = $total->credit ?? 0;
            $sub->total_records = $total->total_records ?? 0;
            $sub->total_record_sub_voucher  = $totalSubVoucher->total_record_sub_voucher  ?? 0;
            $sub->total_record_sub_mandate  = $totalSubMandate->total_record_sub_mandate  ?? 0;
            $sub->percent       = $sub->fin_law > 0
                ? ($sub->apply / $sub->fin_law) * 100
                : 0;

            return $sub;
        });

        return response()->json($programSubs);
    }
    // Modal Cluster
    public function getClusters($programSubId)
    {
        $clusters = DB::table('begin_vouchers')
            ->where('program_sub_id', $programSubId)
            ->groupBy('cluster_id')
            ->selectRaw('
            cluster_id AS id,
            cluster_id AS no,
            MAX(txtDescription) AS description,
            SUM(fin_law) AS fin_law,
            SUM(apply) AS apply,
            SUM(deadline_balance) AS remain,
            SUM(credit) AS credit,
            COUNT(*) AS total_records
        ')
            ->get()
            ->map(function ($cluster) {
                $cluster->percent = $cluster->fin_law > 0
                    ? round(($cluster->apply / $cluster->fin_law) * 100, 2)
                    : 0;
                return $cluster;
            });

        return response()->json($clusters);
    }
    // Modal Account Sub
    public function getAccountSubs(Request $request, $accountId)
    {
        // 1️⃣ Get program subs
        $accountSubs = AccountSub::where('account_id', $accountId)
            ->select('id', 'no', 'name')
            ->get();

        $Year = $request->input('year');
        $accountSubTotals = DB::table('begin_vouchers')
            ->join('ministries', 'begin_vouchers.ministry_id', '=', 'ministries.id')
            ->where('ministries.year', $Year)
            ->whereIn('begin_vouchers.account_sub_id', $accountSubs->pluck('no'))
            ->groupBy('begin_vouchers.account_sub_id')
            ->selectRaw("
        begin_vouchers.account_sub_id,
        SUM(begin_vouchers.fin_law) AS fin_law,
        SUM(begin_vouchers.deadline_balance) AS deadline_balance,
        SUM(begin_vouchers.credit) AS credit
    ")
            ->get()
            ->keyBy('account_sub_id');

        $accountSubs = $accountSubs->map(function ($subs) use ($accountSubTotals) {
            $total = $accountSubTotals->get($subs->no); // use no instead of id

            $subs->fin_law = $total->fin_law ?? 0;
            $subs->credit  = $total->credit ?? 0;
            $subs->deadline_balance  = $total->deadline_balance ?? 0;
            $subs->percent       = $subs->fin_law > 0
                ? ($subs->deadline_balance / $subs->fin_law) * 100
                : 0;
            return $subs;
        });
        return response()->json($accountSubs);
    }


    // Mission Export ID History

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
