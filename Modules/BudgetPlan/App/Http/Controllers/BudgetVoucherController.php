<?php

namespace Modules\BudgetPlan\App\Http\Controllers;

use App\DataTables\Budget\BudgetVoucherDataTable;
use App\DataTables\Budget\InitialVoucherDataTable;
use App\Exports\BeginExport;
use App\Exports\Budget\HeaderExpenseTypeGeneral;
use App\Exports\Budget\HeaderExpenseTypeProcument;
use App\Exports\Budget\HeaderExpenseTypeADVPC;
use App\Exports\Budget\HeaderExpenseTypeImprestFund;
use App\Http\Controllers\Controller;
use App\Models\Content\AccountSub;
use App\Models\Content\Agency;
use App\Models\BeginCredit\BeginVoucher;
use App\Models\BudgetAllocation;
use App\Models\Content\Ministry;
use App\Models\BudgetPlan\BudgetVoucher;
use App\Models\Content\Cluster;
use App\Models\Content\ExpenseType;
use App\Models\Content\Program;
use App\Models\Content\ProgramSub;
use App\Models\HeaderExpenseType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class BudgetVoucherController extends Controller
{

    // Display listing of year
    public function getIndex(InitialVoucherDataTable $dataTable)
    {
        return $dataTable->render('budgetplan::initialVoucher.index');
    }

    // Filter Date
    public function getLegalDate(Request $request)
    {
        $voucherNumber = $request->get('voucher_number');

        $legalDate = BudgetVoucher::where('payment_voucher_number', $voucherNumber)
            ->value('legal_date');

        return response()->json([
            'legal_date' => $legalDate
                ? \Carbon\Carbon::parse($legalDate)->format('Y-m-d')
                : null
        ]);
    }

    /**
     * Display a listing of the resource.
     * @param  string|int  $params
     * @return \Illuminate\Http\RedirectResponse
     */
    public function index(BudgetVoucherDataTable $dataTable, $params)
    {
        // Decode the incoming parameters
        $id = decode_params($params);
        // Retrieve the ministry record matching the decoded ID
        $data = Ministry::where('id', $id)->first();

        // Fetch all expense types for select inputs or filtering
        $expenseType = ExpenseType::all();
        $HeaderExpenseTypes = HeaderExpenseType::all();

        // Fetch associated
        $accountSub = AccountSub::where('ministry_id', $id)->get();
        $agency = Agency::where('ministry_id', $id)->get();
        $program = Program::where('ministry_id', $id)->orderBy('no', 'asc')->get();
        $budgetVoucher = BudgetVoucher::where('ministry_id', $data->id)->get();

        // Count budget vouchers grouped by budget_header_expense_type_id
        $headerExpenseCounts = $budgetVoucher
            ->where('is_archived', 1)
            ->whereNull('deleted_at')
            ->countBy('header_expense_type_id');
        return $dataTable->render('budgetplan::budgetVoucher.index', [
            'data'                => $data,
            'params'              => $params,
            'expenseType'         => $expenseType,
            'program'             => $program,
            'agency'              => $agency,
            'budgetVoucher'       => $budgetVoucher,
            'accountSub'          => $accountSub,
            'HeaderExpenseTypes'  => $HeaderExpenseTypes,
            'headerExpenseCounts' => $headerExpenseCounts,
        ]);
    }

    /**
     * AJAX: Fetch program sub-options by program ID request.
     */
    /**
     * Retrieve sub-programs by Program ID and render HTML <option> tags.
     */
    public function getByProgramId(Request $request)
    {
        // Check if program_id exists in the request
        if ($request->program_id) {
            // Query sub-program records filtering by program_id
            $data = ProgramSub::select('id', 'program_id', 'no', 'decription')
                ->where('program_id', $request->program_id)
                ->get();

            // Store selected ID for marking option as selected (if provided)
            $selectedId = $request->selected_id ?? null;

            $html = '';
            foreach ($data as $d) {
                $selected = $selectedId == $d->id ? 'selected' : '';
                $html .= "<option value='{$d->id}' {$selected}>{$d->no} - {$d->decription}</option>";
            }
            return response($html);
        }
        return response('');
    }

    /**
     * Retrieve sub-programs for editing purposes with a default placeholder option.
     */
    public function editByProgramId(Request $request)
    {
        // Return default option placeholder if program_id is missing
        if (!$request->program_id) {
            return response('<option value="">ស្វែងរក...</option>');
        }

        // Query sub-program records matching the given program_id
        $data = ProgramSub::select('id', 'no', 'decription')
            ->where('program_id', $request->program_id)
            ->get();

        // Cast selected ID to string for strict equality matching
        $selectedId = (string) $request->selected_id;

        $html = '<option value="">ស្វែងរក...</option>';

        // Build HTML options list
        foreach ($data as $d) {
            $selected = ((string)$d->id === $selectedId) ? 'selected' : '';
            $html .= "<option value='{$d->id}' {$selected}>{$d->no} - {$d->decription}</option>";
        }
        return response($html);
    }

    /**
     * Retrieve agencies by Program ID and render HTML <option> tags.
     */
    public function getByAgency(Request $request)
    {
        // Check if program_id parameter exists in the request
        if ($request->program_id) {
            // Retrieve agency records filtered by the given program_id
            $data = Agency::select('id', 'program_id', 'no', 'name')
                ->where('program_id', $request->program_id)
                ->get();

            // Store selected ID for marking option as selected (if provided)
            $selectedId = $request->selected_id ?? null;

            $html = '';
            foreach ($data as $d) {
                $selected = $selectedId == $d->id ? 'selected' : '';
                $html .= "<option value='{$d->id}' {$selected}>{$d->no} - {$d->name}</option>";
            }

            return response($html);
        }
        return response('');
    }

    /**
     * Retrieve agencies by Program ID for edit forms, including a default placeholder option.
     */
    public function editByAgency(Request $request)
    {
        // Return default placeholder option if program_id is missing
        if (!$request->program_id) {
            return response('<option value="">ស្វែងរក...</option>');
        }

        // Query agency records matching the given program_id
        $data = Agency::select('id', 'no', 'name')
            ->where('program_id', $request->program_id)
            ->get();

        // Cast selected ID to string for strict equality matching
        $selectedId = (string) $request->selected_id;
        $html = '<option value="">ស្វែងរក...</option>';

        // Build HTML options list
        foreach ($data as $d) {
            $selected = ((string)$d->id === $selectedId) ? 'selected' : '';
            $html .= "<option value='{$d->id}' {$selected}>{$d->no} - {$d->name}</option>";
        }

        return response($html);
    }

    /**
     * Retrieve cluster options by sub-program ID and render HTML <option> elements.
     */
    public function getByProgramSubId(Request $request)
    {
        // Check if program_sub_id parameter exists in the request
        if ($request->program_sub_id) {

            // Retrieve cluster records filtered by the specified program_sub_id
            $data = Cluster::select('id', 'program_sub_id', 'no', 'decription')
                ->where('program_sub_id', $request->program_sub_id)
                ->get();

            // Store selected ID for marking option as selected (if provided)
            $selectedId = $request->selected_id ?? null;

            $html = '';
            foreach ($data as $d) {
                // Perform strict string comparison to check if current option is selected
                $selected = ((string)$selectedId === (string)$d->id) ? 'selected' : '';
                $html .= "<option value='{$d->id}' {$selected}>{$d->no} - {$d->decription}</option>";
            }

            return response($html);
        }
        return response('');
    }

    /**
     * Retrieve cluster options by sub-program ID for edit forms, including a default placeholder option.
     */
    public function editByProgramSubId(Request $request)
    {
        // Return default placeholder option if program_sub_id is missing
        if (!$request->program_sub_id) {
            return response('<option value="">ស្វែងរក...</option>');
        }

        // Query cluster records matching the specified program_sub_id
        $data = Cluster::select('id', 'no', 'decription')
            ->where('program_sub_id', $request->program_sub_id)
            ->get();

        // Cast selected ID to string for strict type comparison
        $selectedId = (string) $request->selected_id;

        // Initialize HTML string with default "Search..." placeholder option in Khmer
        $html = '<option value="">ស្វែងរក...</option>';

        // Build list of <option> tags and mark selected item
        foreach ($data as $d) {
            $selected = ((string)$d->id === $selectedId) ? 'selected' : '';
            $html .= "<option value='{$d->id}' {$selected}>{$d->no} - {$d->decription}</option>";
        }

        return response($html);
    }
    /**
     * @param  string|int  $params
     */
    public function getEarlyBalance(Request $request, $params)
    {
        return $this->processEarlyBalance($request, $params, showMessage: true);
    }

    /**
     * @param  string|int  $params
     */
    public function editEarlyBalance(Request $request, $params)
    {
        return $this->processEarlyBalance($request, $params, showMessage: false);
    }

    /**
     * Core handler logic shared between create and edit endpoints.
     * @param  \Illuminate\Http\Request  $request
     * @param  string|int  $params
     * @return \Illuminate\Http\RedirectResponse
     */

    private function processEarlyBalance(Request $request, $params, bool $showMessage = false)
    {
        $ministryId = decode_params($params);

        // 1. Fetch the initial BeginVoucher record
        $beginVoucher = BeginVoucher::with('loans')
            ->where('ministry_id', $ministryId)
            ->where('program_id', $request->program_id)
            ->where('program_sub_id', $request->program_sub_id)
            ->where('cluster_id', $request->cluster_id)
            ->where('account_sub_id', $request->account_sub_id)
            ->first();

        if (!$beginVoucher) {
            $response = [
                'fin_law'           => 0,
                'credit_movement'   => 0,
                'new_credit_status' => 0,
                'credit'            => 0,
                'deadline_balance'  => 0,
                'exists'            => false,
            ];

            if ($showMessage) {
                $response['message'] = 'មិនមានទិន្នន័យបង្ហាញ.';
            }

            return response()->json($response);
        }

        // 2. Query non-deleted BudgetVouchers for real-time calculations
        $budgetQuery = BudgetVoucher::withoutTrashed()->where([
            'account_sub_id' => $beginVoucher->account_sub_id,
            'program_id'     => $beginVoucher->program_id,
            'program_sub_id' => $beginVoucher->program_sub_id,
            'cluster_id'     => $beginVoucher->cluster_id,
            'ministry_id'    => $beginVoucher->ministry_id,
        ]);

        // 3. If editing, exclude the current voucher being edited from used budget calculation
        if ($request->filled('voucher_id')) {
            $budgetQuery->where('id', '!=', $request->voucher_id);
        }

        // 4. Calculate actual used budget and remaining credit
        $totalUsedBudget = (float) $budgetQuery->sum('budget');
        $newCreditStatus = (float) ($beginVoucher->new_credit_status ?? 0);
        $availableCredit = $newCreditStatus - $totalUsedBudget;

        // 5. Return calculated JSON response
        return response()->json([
            'fin_law'           => (float) ($beginVoucher->fin_law ?? 0),
            'credit_movement'   => $this->calculateCreditMovement($beginVoucher->loans),
            'new_credit_status' => $newCreditStatus,
            'credit'            => (float) $availableCredit,
            'deadline_balance'  => (float) $totalUsedBudget,
            'exists'            => true,
        ]);
    }

    private function calculateCreditMovement($loans): float
    {
        if (!$loans) {
            return 0.0;
        }

        if ($loans instanceof \Illuminate\Support\Collection || is_iterable($loans)) {
            return (float) (collect($loans)->sum('total_increase') - collect($loans)->sum('decrease'));
        }

        return (float) (($loans->total_increase ?? 0) - ($loans->decrease ?? 0));
    }

    /**
     * Store a newly created budget voucher record.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string|int  $params
     * @return \Illuminate\Http\RedirectResponse
     */
    public function create($params)
    {
        $id = decode_params($params);
        $ministry = Ministry::where('id', $id)->first();

        // Fetch lookup datasets filtered by ministry ID
        $program = Program::where('ministry_id', $ministry->id)->orderBy('no', 'asc')->get();
        $accountSub = AccountSub::where('ministry_id', $ministry->id)->get();
        $expenseType = ExpenseType::all();
        $headerExpenseTypes = HeaderExpenseType::where('status', 1)->get();

        // Query initial vouchers joined with matching sub-account names
        $beginVoucher = BeginVoucher::query()
            ->join('account_subs', function ($join) use ($ministry) {
                $join->on('begin_vouchers.account_sub_id', '=', 'account_subs.no')
                    ->where('account_subs.ministry_id', '=', $ministry->id);
            })
            ->where('begin_vouchers.ministry_id', $ministry->id)
            ->select(
                'begin_vouchers.account_sub_id',
                'begin_vouchers.no as voucher_no',
                'account_subs.name as sub_name'
            )
            ->groupBy(
                'begin_vouchers.account_sub_id',
                'begin_vouchers.no',
                'account_subs.name'
            )
            ->orderBy('begin_vouchers.account_sub_id')
            ->get();

        return view('budgetplan::budgetVoucher.create')
            ->with('accountSub', $accountSub)
            ->with('expenseType', $expenseType)
            ->with('headerExpenseTypes', $headerExpenseTypes)
            ->with('params', $params)
            ->with('beginVoucher', $beginVoucher)
            ->with('program', $program);
    }

    public function store(Request $request, $params)
    {
        // Validate request inputs
        $validated = $request->validate([
            'legalID'              => 'nullable',
            'paymentVoucher'       => 'nullable',
            'legalNumber'          => 'nullable|string',
            'legalName'            => 'nullable|string',
            'cboProgram'           => 'required',
            'cboProgramSub'        => 'required',
            'cboCluster'           => 'required',
            'cboSubAccount'        => 'required',
            'budget'               => 'required|numeric|min:0',
            'cboExpenseType'       => 'required',
            'cboHeaderExpenseType' => 'nullable',
            'txtDescription'       => 'required',
            'attachments'          => 'nullable|file|max:51200',
            'transactionDate'      => 'required|date',
            'requestDate'          => 'required|date',
            'legalDate'            => 'required|date',
        ]);

        DB::beginTransaction();
        try {
            $id = decode_params($params);
            $ministry = Ministry::where('id', $id)->first();

            if (!$ministry) {
                DB::rollBack();

                flash()
                    ->translate('en')
                    ->option('timeout', 2000)
                    ->error('មិនមានទិន្ន័យ', 'បញ្ហា')
                    ->flash();

                return back()->withInput();
            }

            // Locate and lock corresponding initial voucher
            $beginVoucher = BeginVoucher::where('account_sub_id', $validated['cboSubAccount'])
                ->where('program_id', $validated['cboProgram'])
                ->where('program_sub_id', $validated['cboProgramSub'])
                ->where('cluster_id', $validated['cboCluster'])
                ->where('ministry_id', $ministry->id)
                ->lockForUpdate()
                ->first();

            if (!$beginVoucher) {
                DB::rollBack();

                flash()
                    ->translate('en')
                    ->option('timeout', 2000)
                    ->error('មិនមានទិន្ន័យ', 'បញ្ហា')
                    ->flash();

                return back()->withInput();
            }

            // Verify available overall credit balance
            $applyValue      = (float) $validated['budget'];
            $currentCredit   = (float) ($beginVoucher->credit ?? 0);
            $remainingCredit = $currentCredit - $applyValue;

            if ($remainingCredit < 0) {
                DB::rollBack();

                flash()
                    ->translate('en')
                    ->option('timeout', 2000)
                    ->error('ឥណទានមិនគ្រប់គ្រាន់។', 'បញ្ហា')
                    ->flash();

                return back()->withInput();
            }

            // Verify budget against BudgetAllocation for the selected Header Expense Type
            if (!empty($validated['cboHeaderExpenseType'])) {
                $headerExpenseTypeId = (int) $validated['cboHeaderExpenseType'];

                $usedVoucherAmount = (float) BudgetVoucher::where('ministry_id', $ministry->id)
                    ->where('program_id', $validated['cboProgram'])
                    ->where('program_sub_id', $validated['cboProgramSub'])
                    ->where('cluster_id', $validated['cboCluster'])
                    ->where('account_sub_id', $validated['cboSubAccount'])
                    ->where('no', $beginVoucher->no)
                    ->where('header_expense_type_id', $headerExpenseTypeId)
                    ->whereNull('deleted_at')
                    ->sum('budget');

                if ($headerExpenseTypeId === 1) {
                    $finLaw = round((float) ($beginVoucher->fin_law ?? 0), 2);
                    $otherThreeSum = round((float) BudgetAllocation::where('ministry_id', $ministry->id)
                        ->where('budget_begin_voucher_id', $beginVoucher->id)
                        ->whereIn('budget_header_expense_type_id', [2, 3, 4])
                        ->whereNull('deleted_at')
                        ->sum('amount'), 2);

                    $allocatedAmount = round($finLaw - $otherThreeSum, 2);
                } else {
                    $allocationQuery = BudgetAllocation::where('ministry_id', $ministry->id)
                        ->where('budget_begin_voucher_id', $beginVoucher->id)
                        ->where('budget_header_expense_type_id', $headerExpenseTypeId)
                        ->whereNull('deleted_at');

                    if (!$allocationQuery->exists()) {
                        DB::rollBack();

                        flash()
                            ->translate('en')
                            ->option('timeout', 3000)
                            ->warning(
                                'មិនមានប្រភេទចំណាយនេះនៅក្នុងការបែងចែកឥណទានសម្រាប់អនុគណនីនេះឡើយ!',
                                'ការព្រមាន'
                            )
                            ->flash();

                        return back()->withInput();
                    }

                    $allocatedAmount = round((float) $allocationQuery->sum('amount'), 2);
                }

                $remainingAllocation = round($allocatedAmount - $usedVoucherAmount, 2);

                if ($applyValue > $remainingAllocation) {
                    DB::rollBack();

                    flash()
                        ->translate('en')
                        ->option('timeout', 3000)
                        ->warning(
                            'ទឹកប្រាក់ស្នើសុំ (' . number_format($applyValue) . ') លើសពីទឹកប្រាក់ដែលបានបែងចែកនៅសល់ (' . number_format(max(0, $remainingAllocation)) . ')!',
                            'ការព្រមាន'
                        )
                        ->flash();

                    return back()->withInput();
                }
            }

            // Prevent accidental duplicate submission within 10 seconds
            $isDuplicateSubmit = BudgetVoucher::where('ministry_id', $ministry->id)
                ->where('account_sub_id', $validated['cboSubAccount'])
                ->where('budget', $applyValue)
                ->where('transaction_date', $validated['transactionDate'])
                ->where('created_at', '>=', now()->subSeconds(10))
                ->exists();

            if ($isDuplicateSubmit) {
                DB::commit();

                flash()
                    ->translate('en')
                    ->option('timeout', 2000)
                    ->success('success_msg', 'successful')
                    ->flash();

                if ($request->has('submit')) {
                    return redirect()->route('budgetVoucher.index', $params);
                }
                return redirect()->route('budgetVoucher.create', $params);
            }

            $filePath = null;
            if ($request->hasFile('attachments')) {
                $path_store = 'uploads/voucher/' . date('Y-m-d');

                if (!File::exists(public_path($path_store))) {
                    File::makeDirectory(public_path($path_store), 0755, true, true);
                }

                $filePath = $request->file('attachments')->store($path_store, 'public');
            }

            // Create new budget voucher entry
            BudgetVoucher::create([
                'ministry_id'            => $ministry->id,
                'agency_id'              => $beginVoucher->agency_id,
                'program_id'             => $validated['cboProgram'],
                'program_sub_id'         => $validated['cboProgramSub'],
                'cluster_id'             => $validated['cboCluster'],
                'account_sub_id'         => $validated['cboSubAccount'],
                'no'                     => $beginVoucher->no,
                'fin_law'                => $beginVoucher->fin_law,
                'budget'                 => $applyValue,
                'header_expense_type_id' => $validated['cboHeaderExpenseType'] ?? null,
                'expense_type_id'        => $validated['cboExpenseType'],
                'legal_id'               => $validated['legalID'] ?? null,
                'payment_voucher_number' => $validated['paymentVoucher'] ?? null,
                'legal_number'           => $validated['legalNumber'] ?? null,
                'legal_name'             => $validated['legalName'] ?? null,
                'status'                 => 'todo',
                'is_archived'            => 1,
                'description'            => strip_tags($validated['txtDescription']),
                'attachments'            => $filePath,
                'transaction_date'       => $validated['transactionDate'],
                'request_date'           => $validated['requestDate'],
                'legal_date'             => $validated['legalDate'],
            ]);

            // Recalculate financial report metrics
            $this->recalculateAndSaveReport($beginVoucher);

            // Update applied balance on initial voucher
            $beginVoucher->refresh();
            $lastVoucher = BudgetVoucher::where('account_sub_id', $validated['cboSubAccount'])
                ->where('program_id', $validated['cboProgram'])
                ->where('program_sub_id', $validated['cboProgramSub'])
                ->where('cluster_id', $validated['cboCluster'])
                ->where('agency_id', $beginVoucher->agency_id)
                ->latest()
                ->first();

            $beginVoucher->apply = $lastVoucher?->budget ?? 0;
            $beginVoucher->save();

            DB::commit();
            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->success('success_msg', 'successful')
                ->flash();

            if ($request->has('submit')) {
                return redirect()->route('budgetVoucher.index', $params);
            }
            return redirect()->route('budgetVoucher.create', $params);
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('BudgetVoucher store failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->error($e->getMessage(), 'បញ្ហា')
                ->flash();

            return back()->withInput();
        }
    }
    public function checkAllocationLimit(Request $request, $params)
    {
        $ministryId = decode_params($params);

        $beginVoucher = BeginVoucher::where('ministry_id', $ministryId)
            ->where('program_id', $request->program_id)
            ->where('program_sub_id', $request->program_sub_id)
            ->where('cluster_id', $request->cluster_id)
            ->where('account_sub_id', $request->account_sub_id)
            ->when($request->filled('no'), fn($q) => $q->where('no', $request->no))
            ->first();

        if (!$beginVoucher || !$request->filled('header_expense_type_id')) {
            return response()->json([
                'valid'     => true,
                'remaining' => 0,
            ]);
        }

        $headerExpenseTypeId = (int) $request->header_expense_type_id;
        $inputBudget         = (float) ($request->budget ?? 0);

        $usedVoucherAmount = (float) BudgetVoucher::where('ministry_id', $ministryId)
            ->where('program_id', $request->program_id)
            ->where('program_sub_id', $request->program_sub_id)
            ->where('cluster_id', $request->cluster_id)
            ->where('account_sub_id', $request->account_sub_id)
            ->where('no', $beginVoucher->no)
            ->where('header_expense_type_id', $headerExpenseTypeId)
            ->whereNull('deleted_at')
            ->sum('budget');

        if ($headerExpenseTypeId === 1) {
            // ID = 1 is the remaining amount of fin_law after deducting IDs 2, 3, 4
            $finLaw = round((float) ($beginVoucher->fin_law ?? 0), 2);
            $otherThreeSum = round((float) BudgetAllocation::where('ministry_id', $ministryId)
                ->where('budget_begin_voucher_id', $beginVoucher->id)
                ->whereIn('budget_header_expense_type_id', [2, 3, 4])
                ->whereNull('deleted_at')
                ->sum('amount'), 2);

            $allocatedAmount = round($finLaw - $otherThreeSum, 2);
        } else {
            $allocationQuery = BudgetAllocation::where('ministry_id', $ministryId)
                ->where('budget_begin_voucher_id', $beginVoucher->id)
                ->where('budget_header_expense_type_id', $headerExpenseTypeId)
                ->whereNull('deleted_at');

            // Condition 1: Header expense type does NOT exist in budget_allocations
            if (!$allocationQuery->exists()) {
                return response()->json([
                    'valid'     => false,
                    'allocated' => 0,
                    'used'      => 0,
                    'remaining' => 0,
                    'message'   => 'មិនមានប្រភេទចំណាយនេះនៅក្នុងការបែងចែកឥណទានឡើយ!',
                ]);
            }

            $allocatedAmount = round((float) $allocationQuery->sum('amount'), 2);
        }

        // Condition 2: Check remaining balance
        $remaining = round($allocatedAmount - $usedVoucherAmount, 2);
        $exceeded  = $inputBudget > $remaining;

        return response()->json([
            'valid'     => !$exceeded,
            'allocated' => $allocatedAmount,
            'used'      => $usedVoucherAmount,
            'remaining' => max(0, $remaining),
            'message'   => $exceeded
                ? 'ទឹកប្រាក់ស្នើសុំ (' . number_format($inputBudget) . ') លើសពីទឹកប្រាក់បែងចែកដែលនៅសល់ (' . number_format(max(0, $remaining)) . ')!'
                : '',
        ]);
    }
    public function checkEditAllocationLimit(Request $request, $params)
    {
        $ministryId = decode_params($params);
        $voucherId  = $request->voucher_id;

        $beginVoucher = BeginVoucher::where('ministry_id', $ministryId)
            ->where('program_id', $request->program_id)
            ->where('program_sub_id', $request->program_sub_id)
            ->where('cluster_id', $request->cluster_id)
            ->where('account_sub_id', $request->account_sub_id)
            ->when($request->filled('no'), fn($q) => $q->where('no', $request->no))
            ->first();

        if (!$beginVoucher || !$request->filled('header_expense_type_id')) {
            return response()->json([
                'valid'     => true,
                'remaining' => 0,
            ]);
        }

        $headerExpenseTypeId = (int) $request->header_expense_type_id;
        $inputBudget         = (float) ($request->budget ?? 0);

        $usedVoucherAmount = (float) BudgetVoucher::where('ministry_id', $ministryId)
            ->where('program_id', $request->program_id)
            ->where('program_sub_id', $request->program_sub_id)
            ->where('cluster_id', $request->cluster_id)
            ->where('account_sub_id', $request->account_sub_id)
            ->where('no', $beginVoucher->no)
            ->where('header_expense_type_id', $headerExpenseTypeId)
            ->when(!empty($voucherId), fn($q) => $q->where('id', '!=', $voucherId))
            ->whereNull('deleted_at')
            ->sum('budget');

        if ($headerExpenseTypeId === 1) {
            $finLaw = round((float) ($beginVoucher->fin_law ?? 0), 2);
            $otherThreeSum = round((float) BudgetAllocation::where('ministry_id', $ministryId)
                ->where('budget_begin_voucher_id', $beginVoucher->id)
                ->whereIn('budget_header_expense_type_id', [2, 3, 4])
                ->whereNull('deleted_at')
                ->sum('amount'), 2);

            $allocatedAmount = round($finLaw - $otherThreeSum, 2);
        } else {
            $allocationQuery = BudgetAllocation::where('ministry_id', $ministryId)
                ->where('budget_begin_voucher_id', $beginVoucher->id)
                ->where('budget_header_expense_type_id', $headerExpenseTypeId)
                ->whereNull('deleted_at');

            if (!$allocationQuery->exists()) {
                return response()->json([
                    'valid'     => false,
                    'allocated' => 0,
                    'used'      => 0,
                    'remaining' => 0,
                    'message'   => 'មិនមានប្រភេទចំណាយនេះនៅក្នុងការបែងចែកឥណទានឡើយ!',
                ]);
            }

            $allocatedAmount = round((float) $allocationQuery->sum('amount'), 2);
        }

        $remaining = round($allocatedAmount - $usedVoucherAmount, 2);
        $exceeded  = $inputBudget > $remaining;

        return response()->json([
            'valid'     => !$exceeded,
            'allocated' => $allocatedAmount,
            'used'      => $usedVoucherAmount,
            'remaining' => max(0, $remaining),
            'message'   => $exceeded
                ? 'ទឹកប្រាក់ស្នើសុំ (' . number_format($inputBudget) . ') លើសពីទឹកប្រាក់បែងចែកដែលនៅសល់ (' . number_format(max(0, $remaining)) . ')!'
                : '',
        ]);
    }

    /**
     *  Show the form for editing the specified resource.
     *
     * @param  string|int  $params Encrypted/encoded parameter containing ministry ID
     * @param  string|int  $id Encrypted/encoded parameter containing voucher ID
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit($params, $id)
    {
        // Decode encoded parameters
        $id       = decode_params($id);
        $ministry = Ministry::where('id', decode_params($params))->first();

        // Fetch related dropdown datasets filtered
        $expenseType        = ExpenseType::all();
        $headerExpenseTypes = HeaderExpenseType::all();
        $accountSub         = AccountSub::where('ministry_id', $ministry->id)->get();

        // Locate active budget voucher record
        $module = BudgetVoucher::where('id', $id)
            ->where('ministry_id', $ministry->id)
            ->where('is_archived', 1)
            ->first();

        // Return warning flash if voucher record is not found or processed
        if (!$module) {
            flash()->translate('en')->option('timeout', 2000)
                ->warning('ទិន្ន័យបានបញ្ចប់', 'Task')->flash();
            return back()->withInput();
        }

        // Retrieve program hierarchy for selection inputs
        $program    = Program::where('ministry_id', $ministry->id)->orderBy('no', 'asc')->get();
        $programId  = Program::where('ministry_id', $ministry->id)
            ->findOrFail($module->program_id);
        $programSub = ProgramSub::where('ministry_id', $ministry->id)
            ->where('program_id', $module->program_id)->get();

        // Query initial vouchers joined with matching sub-account names
        $beginVoucher = BeginVoucher::query()
            ->join('account_subs', function ($join) use ($ministry) {
                $join->on('begin_vouchers.account_sub_id', '=', 'account_subs.no')
                    ->where('account_subs.ministry_id', '=', $ministry->id);
            })
            ->where('begin_vouchers.ministry_id', $ministry->id)
            ->select(
                'begin_vouchers.account_sub_id',
                'begin_vouchers.no as voucher_no',
                'account_subs.name as sub_name'
            )
            ->groupBy(
                'begin_vouchers.account_sub_id',
                'begin_vouchers.no',
                'account_subs.name'
            )
            ->orderBy('begin_vouchers.account_sub_id')
            ->get();

        return view('budgetplan::budgetVoucher.edit')
            ->with('expenseType', $expenseType)
            ->with('headerExpenseTypes', $headerExpenseTypes)
            ->with('accountSub', $accountSub)
            ->with('program', $program)
            ->with('programId', $programId)
            ->with('programSub', $programSub)
            ->with('params', $params)
            ->with('beginVoucher', $beginVoucher)
            ->with('module', $module);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $params, $id)
    {
        $validated = $request->validate([
            'legalID'              => 'nullable',
            'paymentVoucher'       => 'nullable|digits:4',
            'legalNumber'          => 'nullable|string',
            'legalName'            => 'nullable|string|max:255',
            'cboProgram'           => 'required',
            'cboProgramSub'        => 'required',
            'cboCluster'           => 'required',
            'cboSubAccount'        => 'required',
            'cboExpenseType'       => 'required',
            'cboHeaderExpenseType' => 'nullable',
            'budget'               => 'required|numeric|min:0',
            'txtDescription'       => 'required',
            'transactionDate'      => 'required|date',
            'requestDate'          => 'required|date',
            'legalDate'            => 'required|date',
        ]);

        DB::beginTransaction();
        try {
            $ministry = Ministry::where('id', decode_params($params))->first();

            if (!$ministry) {
                DB::rollBack();
                flash()->translate('en')->option('timeout', 2000)
                    ->error('មិនមានទិន្ន័យ', 'បញ្ហា')->flash();
                return redirect()->route('budgetVoucher.index', $params);
            }

            $voucher = BudgetVoucher::where([
                'id'          => $id,
                'ministry_id' => $ministry->id,
            ])->lockForUpdate()->first();

            if (!$voucher) {
                DB::rollBack();
                flash()->translate('en')->option('timeout', 2000)
                    ->error('មិនមានទិន្ន័យ', 'បញ្ហា')->flash();
                return redirect()->route('budgetVoucher.index', $params);
            }

            $beginVoucher = BeginVoucher::where([
                'account_sub_id' => $validated['cboSubAccount'],
                'program_id'     => $validated['cboProgram'],
                'program_sub_id' => $validated['cboProgramSub'],
                'cluster_id'     => $validated['cboCluster'],
                'ministry_id'    => $ministry->id,
            ])->lockForUpdate()->first();

            if (!$beginVoucher) {
                DB::rollBack();
                flash()->translate('en')->option('timeout', 2000)
                    ->error('មិនមានទិន្ន័យ', 'បញ្ហា')->flash();
                return back()->withInput();
            }

            // Define $applyValue BEFORE checking credit and header allocation limits
            $applyValue = (float) $validated['budget'];

            // Verify available overall credit balance (refunding this voucher's prior budget if same BeginVoucher)
            $priorOwnBudget = ((int) $voucher->account_sub_id === (int) $beginVoucher->account_sub_id
                && (int) $voucher->program_id === (int) $beginVoucher->program_id
                && (int) $voucher->program_sub_id === (int) $beginVoucher->program_sub_id
                && (int) $voucher->cluster_id === (int) $beginVoucher->cluster_id)
                ? (float) ($voucher->budget ?? 0)
                : 0.0;

            $availableCredit = (float) ($beginVoucher->credit ?? 0) + $priorOwnBudget;
            if (($availableCredit - $applyValue) < 0) {
                DB::rollBack();
                flash()->translate('en')->option('timeout', 2000)
                    ->error('ឥណទានមិនគ្រប់គ្រាន់។', 'បញ្ហា')->flash();
                return back()->withInput();
            }

            // Verify budget against BudgetAllocation for the selected Header Expense Type (excluding current voucher)
            if (!empty($validated['cboHeaderExpenseType'])) {
                $headerExpenseTypeId = (int) $validated['cboHeaderExpenseType'];

                $usedVoucherAmount = (float) BudgetVoucher::where('ministry_id', $ministry->id)
                    ->where('program_id', $validated['cboProgram'])
                    ->where('program_sub_id', $validated['cboProgramSub'])
                    ->where('cluster_id', $validated['cboCluster'])
                    ->where('account_sub_id', $validated['cboSubAccount'])
                    ->where('no', $beginVoucher->no)
                    ->where('header_expense_type_id', $headerExpenseTypeId)
                    ->where('id', '!=', $voucher->id)
                    ->whereNull('deleted_at')
                    ->sum('budget');

                if ($headerExpenseTypeId === 1) {
                    $finLaw = round((float) ($beginVoucher->fin_law ?? 0), 2);
                    $otherThreeSum = round((float) BudgetAllocation::where('ministry_id', $ministry->id)
                        ->where('budget_begin_voucher_id', $beginVoucher->id)
                        ->whereIn('budget_header_expense_type_id', [2, 3, 4])
                        ->whereNull('deleted_at')
                        ->sum('amount'), 2);

                    $allocatedAmount = round($finLaw - $otherThreeSum, 2);
                } else {
                    $allocationQuery = BudgetAllocation::where('ministry_id', $ministry->id)
                        ->where('budget_begin_voucher_id', $beginVoucher->id)
                        ->where('budget_header_expense_type_id', $headerExpenseTypeId)
                        ->whereNull('deleted_at');

                    if (!$allocationQuery->exists()) {
                        DB::rollBack();

                        flash()
                            ->translate('en')
                            ->option('timeout', 3000)
                            ->warning(
                                'មិនមានប្រភេទចំណាយនេះនៅក្នុងការបែងចែកឥណទានសម្រាប់អនុគណនីនេះឡើយ!',
                                'ការព្រមាន'
                            )
                            ->flash();

                        return back()->withInput();
                    }

                    $allocatedAmount = round((float) $allocationQuery->sum('amount'), 2);
                }

                $remainingAllocation = round($allocatedAmount - $usedVoucherAmount, 2);

                if ($applyValue > $remainingAllocation) {
                    DB::rollBack();

                    flash()
                        ->translate('en')
                        ->option('timeout', 3000)
                        ->warning(
                            'ទឹកប្រាក់ស្នើសុំ (' . number_format($applyValue) . ') លើសពីទឹកប្រាក់ដែលបានបែងចែកនៅសល់ (' . number_format(max(0, $remainingAllocation)) . ')!',
                            'ការព្រមាន'
                        )
                        ->flash();

                    return back()->withInput();
                }
            }

            // Update Voucher
            $voucher->update([
                'agency_id'              => $beginVoucher->agency_id,
                'program_id'             => $validated['cboProgram'],
                'program_sub_id'         => $validated['cboProgramSub'],
                'cluster_id'             => $validated['cboCluster'],
                'account_sub_id'         => $validated['cboSubAccount'],
                'no'                     => $beginVoucher->no,
                'fin_law'                => $beginVoucher->fin_law,
                'budget'                 => $applyValue,
                'expense_type_id'        => $validated['cboExpenseType'],
                'header_expense_type_id' => $validated['cboHeaderExpenseType'] ?? null,
                'legal_id'               => $validated['legalID'] ?? null,
                'payment_voucher_number' => !empty($validated['paymentVoucher'])
                    ? str_pad((string) $validated['paymentVoucher'], 4, '0', STR_PAD_LEFT)
                    : null,
                'legal_number'           => $validated['legalNumber'] ?? null,
                'legal_name'             => $validated['legalName'] ?? null,
                'status'                 => 'todo',
                'is_archived'            => 1,
                'description'            => strip_tags($validated['txtDescription']),
                'transaction_date'       => $validated['transactionDate'],
                'request_date'           => $validated['requestDate'],
                'legal_date'             => $validated['legalDate'],
            ]);

            // Recalculate and update BeginVoucher balances
            $this->recalculateAndSaveReport($beginVoucher);

            DB::commit();

            flash()->translate('en')->option('timeout', 2000)
                ->success('success_msg', 'successful')->flash();

            return redirect()->route('budgetVoucher.index', $params);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());

            flash()->translate('en')->option('timeout', 2000)
                ->error($e->getMessage(), 'បញ្ហា')->flash();

            return redirect()->route('budgetVoucher.index', $params);
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($params, $id)
    {
        // 1. Decode parameters and retrieve target voucher safely (throws 404 if not found)
        $id = decode_params($id);

        $ministry   = Ministry::where('id', decode_params($params))->first();
        $voucher = BudgetVoucher::where('id', $id)
            ->where('ministry_id', $ministry->id)
            ->first();

        // 2. ✅ Delete attached files

        if ($voucher->attachments) {
            $filePath = $voucher->attachments;

            if (Storage::disk('public')->exists($filePath)) {
                $trashPath = 'trash/' . $filePath;

                // Ensure trash directory exists before moving
                $trashDir = dirname($trashPath);
                if (!Storage::disk('public')->exists($trashDir)) {
                    Storage::disk('public')->makeDirectory($trashDir);
                }

                Storage::disk('public')->move($filePath, $trashPath);

                $voucher->attachments = $trashPath;
                $voucher->save();
            }
        }


        // 3. Delete the voucher record
        $voucher->delete();

        // 4. Recalculate report data if a matching initial credit voucher exists
        $beginCredit = BeginVoucher::where('account_sub_id', $voucher->account_sub_id)
            ->where('no', $voucher->no)
            ->where('ministry_id', $voucher->ministry_id)
            ->first();
        if ($beginCredit) {
            $this->recalculateAndSaveReport($beginCredit);
        }

        flash()
            ->translate('en')
            ->option('timeout', 2000)
            ->error('delete_msg', 'delete')
            ->flash();

        return redirect()->route('budgetVoucher.index', $params);
    }

    public function restore($params, $id)
    {
        // Decode the incoming parameters
        $pid = decode_params($id);

        // Restore the soft-deleted database record
        $voucher = BudgetVoucher::withTrashed()->whereKey($pid)->first();

        if ($voucher->attachments) {
            $filePath = $voucher->attachments;

            if (Storage::disk('public')->exists($filePath)) {
                $originalPath = preg_replace('/^trash\//', '', $filePath);

                Storage::disk('public')->move($filePath, $originalPath);

                $voucher->attachments = $originalPath;
                $voucher->save();
            }
        }
        // Restore the soft-deleted database record
        $voucher->restore();


        // Recalculate report data if a matching initial credit voucher exists
        $beginCredit = BeginVoucher::where('account_sub_id', $voucher->account_sub_id)
            ->where('no', $voucher->no)
            ->where('ministry_id', $voucher->ministry_id)
            ->first();

        if ($beginCredit) {
            $this->recalculateAndSaveReport($beginCredit);
        }

        flash()
            ->translate('en')
            ->option('timeout', 2000)
            ->success('restore_msg', 'restore')
            ->flash();

        return redirect()->route('budgetVoucher.index', $params);
    }

    private function recalculateAndSaveReport(BeginVoucher $beginVoucher): void
    {
        // 1. Common query filter - explicitly excluding soft-deleted records
        $query = BudgetVoucher::withoutTrashed()->where([
            'account_sub_id' => $beginVoucher->account_sub_id,
            'program_id'     => $beginVoucher->program_id,
            'program_sub_id' => $beginVoucher->program_sub_id,
            'cluster_id'     => $beginVoucher->cluster_id,
            'ministry_id'    => $beginVoucher->ministry_id,
        ]);

        // 2. Fetch aggregates directly from SQL (only active/non-deleted records)
        $totalBudget  = (float) (clone $query)->sum('budget');
        $latestBudget = (float) (clone $query)->latest('created_at')->value('budget') ?? 0;

        // 3. Compute balances
        $earlyBalance    = max(0, $totalBudget - $latestBudget);
        $deadlineBalance = $earlyBalance + $latestBudget;

        // 4. Update model properties
        $beginVoucher->early_balance    = $earlyBalance;
        $beginVoucher->apply            = $latestBudget;
        $beginVoucher->deadline_balance = $deadlineBalance;
        $beginVoucher->credit           = $beginVoucher->new_credit_status - $deadlineBalance;

        // 5. Calculate percentages with division-by-zero safety
        $beginVoucher->law_average = ($deadlineBalance > 0 && !empty($beginVoucher->fin_law))
            ? ($deadlineBalance / $beginVoucher->fin_law * 100)
            : 0;

        $beginVoucher->law_correction = ($deadlineBalance > 0 && !empty($beginVoucher->new_credit_status))
            ? ($deadlineBalance / $beginVoucher->new_credit_status * 100)
            : 0;

        $beginVoucher->save();
    }

    public function export(Request $request, $params)
    {
        try {
            $id = decode_params($params);

            $hasDateRange = $request->filled('start_date') && $request->filled('end_date');
            $startDate = $hasDateRange ? Carbon::parse($request->start_date)->toDateString() : now()->startOfMonth()->toDateString();
            $endDate   = $hasDateRange ? Carbon::parse($request->end_date)->toDateString() : now()->toDateString();

            $endCarbon      = Carbon::parse($endDate);
            $lastMonthStart = $endCarbon->copy()->startOfMonth()->toDateString();

            // 1. Pre-aggregate budget_vouchers so 1 row per (no, program_id, account_sub_id) joins cleanly
            $voucherSubquery = DB::table('budget_vouchers')
                ->select(
                    'no',
                    'program_id',
                    'account_sub_id',
                    DB::raw('MAX(no) AS budget_no'),
                    DB::raw('MAX(transaction_date) AS transaction_date'),
                    DB::raw('SUM(COALESCE(budget, 0)) AS total_voucher_budget'),
                    DB::raw($hasDateRange
                        ? "SUM(CASE WHEN transaction_date BETWEEN ? AND ? THEN budget ELSE 0 END) AS budget"
                        : "SUM(CASE WHEN MONTH(transaction_date) = ? AND YEAR(transaction_date) = ? THEN budget ELSE 0 END) AS budget"),
                    DB::raw("SUM(CASE WHEN transaction_date >= ? AND transaction_date < ? THEN budget ELSE 0 END) AS early_budget"),
                    DB::raw("SUM(CASE WHEN YEAR(transaction_date) = ? AND MONTH(transaction_date) = ? THEN budget ELSE 0 END) AS last_month_budget")
                )
                ->whereNull('deleted_at');

            if ($hasDateRange) {
                $voucherSubquery->addBinding([$startDate, $endDate], 'select');
            } else {
                $voucherSubquery->addBinding([now()->month, now()->year], 'select');
            }
            $voucherSubquery->addBinding([$startDate, $lastMonthStart, $endCarbon->year, $endCarbon->month], 'select');

            // Apply voucher-specific filters inside the subquery so begin_vouchers rows are never dropped
            if ($request->filled('cboStatus') && $request->cboStatus == '3') {
                $voucherSubquery->whereNotNull('deleted_at');
            } else {
                $voucherSubquery->whereNull('deleted_at');
            }

            if ($request->filled('cboAgency')) {
                $voucherSubquery->where('agency_id', $request->cboAgency);
            }

            if ($request->filled('cboExpenseType')) {
                $voucherSubquery->where('expense_type_id', $request->cboExpenseType);
            }

            if ($request->filled('start_date')) {
                $voucherSubquery->whereDate('legal_date', '>=', $startDate);
            }

            if ($request->filled('end_date')) {
                $voucherSubquery->whereDate('transaction_date', '<=', $endDate);
            }

            $voucherSubquery->groupBy('no', 'program_id', 'account_sub_id');

            // 2. Pre-aggregate budget_voucher_loans separately to prevent row multiplication
            $loanSubquery = DB::table('budget_voucher_loans')
                ->select(
                    'no',
                    'program_id',
                    'account_sub_id',
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN internal_increase ELSE 0 END) AS loan_internal_increase"
                        : "MAX(COALESCE(internal_increase, 0)) AS loan_internal_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN unexpected_increase ELSE 0 END) AS loan_unexpected_increase"
                        : "MAX(COALESCE(unexpected_increase, 0)) AS loan_unexpected_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN additional_increase ELSE 0 END) AS loan_additional_increase"
                        : "MAX(COALESCE(additional_increase, 0)) AS loan_additional_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN total_increase ELSE 0 END) AS loan_total_increase"
                        : "MAX(COALESCE(total_increase, 0)) AS loan_total_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN decrease ELSE 0 END) AS loan_decrease"
                        : "MAX(COALESCE(decrease, 0)) AS loan_decrease"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN editorial ELSE 0 END) AS loan_editorial"
                        : "MAX(COALESCE(editorial, 0)) AS loan_editorial")
                )
                ->groupBy('no', 'program_id', 'account_sub_id');

            if ($hasDateRange) {
                $loanSubquery->addBinding([
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                ], 'select');
            }

            // 3. Base query on BeginVoucher -> LEFT JOIN both subqueries so ALL begin_vouchers show up
            $query = BeginVoucher::query()
                ->where('begin_vouchers.ministry_id', $id);

            if ($request->filled('cboProgram')) {
                $query->where('begin_vouchers.program_id', $request->cboProgram);
            }

            if ($request->filled('cboAccountSub')) {
                $query->where('begin_vouchers.account_sub_id', $request->cboAccountSub);
            }

            $query->leftJoinSub($voucherSubquery, 'vouchers', function ($join) {
                $join->on('vouchers.account_sub_id', '=', 'begin_vouchers.account_sub_id')
                    ->on('vouchers.no', '=', 'begin_vouchers.no')
                    ->on('vouchers.program_id', '=', 'begin_vouchers.program_id');
            });

            $query->leftJoinSub($loanSubquery, 'loans', function ($join) {
                $join->on('loans.account_sub_id', '=', 'begin_vouchers.account_sub_id')
                    ->on('loans.no', '=', 'begin_vouchers.no')
                    ->on('loans.program_id', '=', 'begin_vouchers.program_id');
            });

            // 4. Current Loan calculation
            if ($hasDateRange) {
                $currentLoan = "
                begin_vouchers.current_loan
                + COALESCE((
                    SELECT SUM(COALESCE(bml.total_increase, 0) - COALESCE(bml.decrease, 0) + COALESCE(bml.editorial, 0))
                    FROM budget_voucher_loans bml
                    WHERE bml.no = begin_vouchers.no
                      AND bml.program_id = begin_vouchers.program_id
                      AND bml.account_sub_id = begin_vouchers.account_sub_id
                      AND DATE(bml.updated_at) < ?
                ), 0) AS current_loan
            ";
            } else {
                $currentLoan = "begin_vouchers.current_loan AS current_loan";
            }

            $query->select([
                'vouchers.budget_no',
                'begin_vouchers.no as begin_no',
                'begin_vouchers.type_id',
                'begin_vouchers.chapter_id',
                'begin_vouchers.program_id',
                'begin_vouchers.account_sub_id',
                'begin_vouchers.account_id',
                'begin_vouchers.txtDescription',
                'begin_vouchers.fin_law',
                'begin_vouchers.new_credit_status',
                'begin_vouchers.deadline_balance',
                'begin_vouchers.early_balance',
                'begin_vouchers.credit',
                'begin_vouchers.law_average',
                'begin_vouchers.law_correction',
                DB::raw($currentLoan),
                DB::raw('COALESCE(loans.loan_internal_increase, 0) AS loan_internal_increase'),
                DB::raw('COALESCE(loans.loan_unexpected_increase, 0) AS loan_unexpected_increase'),
                DB::raw('COALESCE(loans.loan_additional_increase, 0) AS loan_additional_increase'),
                DB::raw('COALESCE(loans.loan_total_increase, 0) AS loan_total_increase'),
                DB::raw('COALESCE(loans.loan_decrease, 0) AS loan_decrease'),
                DB::raw('COALESCE(loans.loan_editorial, 0) AS loan_editorial'),
                'begin_vouchers.apply',
                DB::raw('COALESCE(vouchers.total_voucher_budget, 0) AS total_voucher_budget'),
                DB::raw('COALESCE(vouchers.budget, 0) AS budget'),
                'vouchers.transaction_date',
                DB::raw('COALESCE(vouchers.early_budget, 0) AS early_budget'),
                DB::raw('COALESCE(vouchers.last_month_budget, 0) AS last_month_budget'),
            ]);

            if ($hasDateRange) {
                $query->addBinding($startDate, 'select');
            }
            $query->orderBy('begin_vouchers.type_id')
                ->orderBy('begin_vouchers.program_id')
                ->orderBy('begin_vouchers.account_sub_id')
                ->orderBy('begin_vouchers.no');

            $query->orderBy('begin_vouchers.program_id')
                ->orderBy('begin_vouchers.account_sub_id')
                ->orderBy('begin_vouchers.no');

            $data = $query->get();

            $export = new BeginExport(
                $data,
                $id,
                $request->start_date,
                $request->end_date
            );

            return $export->export($request);
        } catch (\Throwable $e) {
            Log::error('Export Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->error('បញ្ហាក្នុងការនាំចេញទិន្នន័យ: ' . $e->getMessage(), 'បញ្ហា')
                ->flash();

            return redirect()->route('budgetVoucher.index', $params);
        }
    }

    public function exportGeneral(Request $request, $params)
    {
        try {
            $id = decode_params($params);

            $hasDateRange = $request->filled('start_date') && $request->filled('end_date');
            $startDate = $hasDateRange ? Carbon::parse($request->start_date)->toDateString() : now()->startOfMonth()->toDateString();
            $endDate   = $hasDateRange ? Carbon::parse($request->end_date)->toDateString() : now()->toDateString();

            $endCarbon      = Carbon::parse($endDate);
            $lastMonthStart = $endCarbon->copy()->startOfMonth()->toDateString();

            // 1. Pre-aggregate budget_vouchers for header_expense_type_id = 1 (sums non-deleted done + todo)
            $voucherSubquery = DB::table('budget_vouchers')
                ->select(
                    'no',
                    'program_id',
                    'account_sub_id',
                    DB::raw('MAX(no) AS budget_no'),
                    DB::raw('MAX(transaction_date) AS transaction_date'),
                    DB::raw('SUM(COALESCE(budget, 0)) AS total_voucher_budget'),
                    DB::raw($hasDateRange
                        ? "SUM(CASE WHEN transaction_date BETWEEN ? AND ? THEN COALESCE(budget, 0) ELSE 0 END) AS budget"
                        : "SUM(COALESCE(budget, 0)) AS budget"),
                    DB::raw("SUM(CASE WHEN transaction_date >= ? AND transaction_date < ? THEN COALESCE(budget, 0) ELSE 0 END) AS early_budget"),
                    DB::raw("SUM(CASE WHEN YEAR(transaction_date) = ? AND MONTH(transaction_date) = ? THEN COALESCE(budget, 0) ELSE 0 END) AS last_month_budget")
                )
                ->where('ministry_id', $id)
                ->where('header_expense_type_id', 1)
                ->whereIn('status', ['done', 'todo'])
                ->whereNull('deleted_at');

            if ($hasDateRange) {
                $voucherSubquery->addBinding([$startDate, $endDate], 'select');
            }
            $voucherSubquery->addBinding([$startDate, $lastMonthStart, $endCarbon->year, $endCarbon->month], 'select');

            if ($request->filled('cboAgency')) {
                $voucherSubquery->where('agency_id', $request->cboAgency);
            }

            if ($request->filled('cboExpenseType')) {
                $voucherSubquery->where('expense_type_id', $request->cboExpenseType);
            }

            if ($request->filled('start_date')) {
                $voucherSubquery->whereDate('transaction_date', '>=', $startDate);
            }

            if ($request->filled('end_date')) {
                $voucherSubquery->whereDate('transaction_date', '<=', $endDate);
            }

            $voucherSubquery->groupBy('no', 'program_id', 'account_sub_id');

            // 2. Pre-aggregate budget_voucher_loans separately to prevent row multiplication
            $loanSubquery = DB::table('budget_voucher_loans')
                ->select(
                    'no',
                    'program_id',
                    'account_sub_id',
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN internal_increase ELSE 0 END) AS loan_internal_increase"
                        : "MAX(COALESCE(internal_increase, 0)) AS loan_internal_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN unexpected_increase ELSE 0 END) AS loan_unexpected_increase"
                        : "MAX(COALESCE(unexpected_increase, 0)) AS loan_unexpected_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN additional_increase ELSE 0 END) AS loan_additional_increase"
                        : "MAX(COALESCE(additional_increase, 0)) AS loan_additional_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN total_increase ELSE 0 END) AS loan_total_increase"
                        : "MAX(COALESCE(total_increase, 0)) AS loan_total_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN decrease ELSE 0 END) AS loan_decrease"
                        : "MAX(COALESCE(decrease, 0)) AS loan_decrease"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN editorial ELSE 0 END) AS loan_editorial"
                        : "MAX(COALESCE(editorial, 0)) AS loan_editorial")
                )
                ->groupBy('no', 'program_id', 'account_sub_id');

            if ($hasDateRange) {
                $loanSubquery->addBinding([
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                ], 'select');
            }

            // 3. Pre-aggregate budget_allocations for IDs 2, 3, 4 so ID 1 = fin_law - SUM(IDs 2, 3, 4)
            $allocationSubquery = DB::table('budget_allocations')
                ->select(
                    'budget_begin_voucher_id',
                    DB::raw('SUM(COALESCE(amount, 0)) AS other_three_sum')
                )
                ->where('ministry_id', $id)
                ->whereIn('budget_header_expense_type_id', [2, 3, 4])
                ->whereNull('deleted_at')
                ->groupBy('budget_begin_voucher_id');

            // 4. Base query on BeginVoucher -> LEFT JOIN otherThreeSum & vouchers
            $query = BeginVoucher::query()
                ->where('begin_vouchers.ministry_id', $id)
                ->leftJoinSub($allocationSubquery, 'allocs', function ($join) {
                    $join->on('allocs.budget_begin_voucher_id', '=', 'begin_vouchers.id');
                });

            if ($request->filled('cboProgram')) {
                $query->where('begin_vouchers.program_id', $request->cboProgram);
            }

            if ($request->filled('cboAccountSub')) {
                $query->where('begin_vouchers.account_sub_id', $request->cboAccountSub);
            }

            $query->leftJoinSub($voucherSubquery, 'vouchers', function ($join) {
                $join->on('vouchers.account_sub_id', '=', 'begin_vouchers.account_sub_id')
                    ->on('vouchers.no', '=', 'begin_vouchers.no')
                    ->on('vouchers.program_id', '=', 'begin_vouchers.program_id');
            });

            $query->leftJoinSub($loanSubquery, 'loans', function ($join) {
                $join->on('loans.account_sub_id', '=', 'begin_vouchers.account_sub_id')
                    ->on('loans.no', '=', 'begin_vouchers.no')
                    ->on('loans.program_id', '=', 'begin_vouchers.program_id');
            });

            // Include row if ID 1's remaining fin_law > 0 OR it has vouchers for header_expense_type_id = 1
            $query->where(function ($q) {
                $q->whereRaw('(COALESCE(begin_vouchers.fin_law, 0) - COALESCE(allocs.other_three_sum, 0)) > 0')
                    ->orWhere('vouchers.total_voucher_budget', '>', 0);
            });

            // 5. ID 1 Amount = fin_law - SUM(IDs 2, 3, 4)
            $idOneAmountSql = "(COALESCE(begin_vouchers.fin_law, 0) - COALESCE(allocs.other_three_sum, 0))";

            if ($hasDateRange) {
                $currentLoan = "
                {$idOneAmountSql}
                + COALESCE((
                    SELECT SUM(COALESCE(bml.total_increase, 0) - COALESCE(bml.decrease, 0) + COALESCE(bml.editorial, 0))
                    FROM budget_voucher_loans bml
                    WHERE bml.no = begin_vouchers.no
                      AND bml.program_id = begin_vouchers.program_id
                      AND bml.account_sub_id = begin_vouchers.account_sub_id
                      AND DATE(bml.updated_at) < ?
                ), 0) AS current_loan
            ";
            } else {
                $currentLoan = "{$idOneAmountSql} AS current_loan";
            }

            $newCreditStatus = "
            (
                {$idOneAmountSql}
                + COALESCE(loans.loan_total_increase, 0)
                - COALESCE(loans.loan_decrease, 0)
                + COALESCE(loans.loan_editorial, 0)
            ) AS new_credit_status
        ";

            $query->select([
                'vouchers.budget_no',
                'begin_vouchers.no as begin_no',
                'begin_vouchers.type_id',
                'begin_vouchers.chapter_id',
                'begin_vouchers.program_id',
                'begin_vouchers.account_sub_id',
                'begin_vouchers.account_id',
                'begin_vouchers.txtDescription',
                DB::raw("{$idOneAmountSql} AS fin_law"),
                DB::raw($newCreditStatus),
                'begin_vouchers.deadline_balance',
                'begin_vouchers.early_balance',
                'begin_vouchers.credit',
                'begin_vouchers.law_average',
                'begin_vouchers.law_correction',
                DB::raw($currentLoan),
                DB::raw('COALESCE(loans.loan_internal_increase, 0) AS loan_internal_increase'),
                DB::raw('COALESCE(loans.loan_unexpected_increase, 0) AS loan_unexpected_increase'),
                DB::raw('COALESCE(loans.loan_additional_increase, 0) AS loan_additional_increase'),
                DB::raw('COALESCE(loans.loan_total_increase, 0) AS loan_total_increase'),
                DB::raw('COALESCE(loans.loan_decrease, 0) AS loan_decrease'),
                DB::raw('COALESCE(loans.loan_editorial, 0) AS loan_editorial'),
                'begin_vouchers.apply',
                DB::raw('COALESCE(vouchers.total_voucher_budget, 0) AS total_voucher_budget'),
                DB::raw('COALESCE(vouchers.budget, 0) AS budget'),
                'vouchers.transaction_date',
                DB::raw('COALESCE(vouchers.early_budget, 0) AS early_budget'),
                DB::raw('COALESCE(vouchers.last_month_budget, 0) AS last_month_budget'),
            ]);

            if ($hasDateRange) {
                $query->addBinding($startDate, 'select');
            }

            $query->orderBy('begin_vouchers.type_id')
                ->orderBy('begin_vouchers.program_id')
                ->orderBy('begin_vouchers.account_sub_id')
                ->orderBy('begin_vouchers.no');

            $data = $query->get();

            $export = new HeaderExpenseTypeGeneral(
                $data,
                $id,
                $request->start_date,
                $request->end_date
            );

            return $export->export($request);
        } catch (\Throwable $e) {
            Log::error('Export Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->error('បញ្ហាក្នុងការនាំចេញទិន្នន័យ: ' . $e->getMessage(), 'បញ្ហា')
                ->flash();

            return redirect()->route('budgetVoucher.index', $params);
        }
    }
    public function exportProcurement(Request $request, $params)
    {
        try {
            $id = decode_params($params);

            $hasDateRange = $request->filled('start_date') && $request->filled('end_date');
            $startDate = $hasDateRange ? Carbon::parse($request->start_date)->toDateString() : now()->startOfMonth()->toDateString();
            $endDate   = $hasDateRange ? Carbon::parse($request->end_date)->toDateString() : now()->toDateString();

            $endCarbon      = Carbon::parse($endDate);
            $lastMonthStart = $endCarbon->copy()->startOfMonth()->toDateString();

            // 1. Pre-aggregate budget_vouchers for header_expense_type_id = 2 (sums ALL done + todo)
            $voucherSubquery = DB::table('budget_vouchers')
                ->select(
                    'no',
                    'program_id',
                    'account_sub_id',
                    DB::raw('MAX(no) AS budget_no'),
                    DB::raw('MAX(transaction_date) AS transaction_date'),
                    DB::raw('SUM(COALESCE(budget, 0)) AS total_voucher_budget'),
                    DB::raw($hasDateRange
                        ? "SUM(CASE WHEN transaction_date BETWEEN ? AND ? THEN COALESCE(budget, 0) ELSE 0 END) AS budget"
                        : "SUM(COALESCE(budget, 0)) AS budget"),
                    DB::raw("SUM(CASE WHEN transaction_date >= ? AND transaction_date < ? THEN COALESCE(budget, 0) ELSE 0 END) AS early_budget"),
                    DB::raw("SUM(CASE WHEN YEAR(transaction_date) = ? AND MONTH(transaction_date) = ? THEN COALESCE(budget, 0) ELSE 0 END) AS last_month_budget")
                )
                ->where('ministry_id', $id)
                ->where('header_expense_type_id', 2)
                // ->whereIn('status', ['done', 'todo'])
                ->whereNull('deleted_at');

            if ($hasDateRange) {
                $voucherSubquery->addBinding([$startDate, $endDate], 'select');
            }
            $voucherSubquery->addBinding([$startDate, $lastMonthStart, $endCarbon->year, $endCarbon->month], 'select');

            if ($request->filled('cboAgency')) {
                $voucherSubquery->where('agency_id', $request->cboAgency);
            }

            if ($request->filled('cboExpenseType')) {
                $voucherSubquery->where('expense_type_id', $request->cboExpenseType);
            }

            if ($request->filled('start_date')) {
                $voucherSubquery->whereDate('transaction_date', '>=', $startDate);
            }

            if ($request->filled('end_date')) {
                $voucherSubquery->whereDate('transaction_date', '<=', $endDate);
            }

            $voucherSubquery->groupBy('no', 'program_id', 'account_sub_id');

            // 2. Pre-aggregate budget_voucher_loans separately to prevent row multiplication
            $loanSubquery = DB::table('budget_voucher_loans')
                ->select(
                    'no',
                    'program_id',
                    'account_sub_id',
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN internal_increase ELSE 0 END) AS loan_internal_increase"
                        : "MAX(COALESCE(internal_increase, 0)) AS loan_internal_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN unexpected_increase ELSE 0 END) AS loan_unexpected_increase"
                        : "MAX(COALESCE(unexpected_increase, 0)) AS loan_unexpected_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN additional_increase ELSE 0 END) AS loan_additional_increase"
                        : "MAX(COALESCE(additional_increase, 0)) AS loan_additional_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN total_increase ELSE 0 END) AS loan_total_increase"
                        : "MAX(COALESCE(total_increase, 0)) AS loan_total_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN decrease ELSE 0 END) AS loan_decrease"
                        : "MAX(COALESCE(decrease, 0)) AS loan_decrease"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN editorial ELSE 0 END) AS loan_editorial"
                        : "MAX(COALESCE(editorial, 0)) AS loan_editorial")
                )
                ->groupBy('no', 'program_id', 'account_sub_id');

            if ($hasDateRange) {
                $loanSubquery->addBinding([
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                ], 'select');
            }

            // 3. Pre-aggregate budget_allocations strictly for budget_header_expense_type_id = 2
            $allocationSubquery = DB::table('budget_allocations')
                ->select(
                    'budget_begin_voucher_id',
                    DB::raw('SUM(COALESCE(amount, 0)) AS total_id_two')
                )
                ->where('ministry_id', $id)
                ->where('budget_header_expense_type_id', 2)
                ->whereNull('deleted_at')
                ->groupBy('budget_begin_voucher_id');

            // 4. LEFT JOIN both allocs and vouchers so NO BeginVoucher with ID = 2 data is dropped
            $query = BeginVoucher::query()
                ->where('begin_vouchers.ministry_id', $id)
                ->leftJoinSub($allocationSubquery, 'allocs', function ($join) {
                    $join->on('allocs.budget_begin_voucher_id', '=', 'begin_vouchers.id');
                });

            if ($request->filled('cboProgram')) {
                $query->where('begin_vouchers.program_id', $request->cboProgram);
            }

            if ($request->filled('cboAccountSub')) {
                $query->where('begin_vouchers.account_sub_id', $request->cboAccountSub);
            }

            $query->leftJoinSub($voucherSubquery, 'vouchers', function ($join) {
                $join->on('vouchers.account_sub_id', '=', 'begin_vouchers.account_sub_id')
                    ->on('vouchers.no', '=', 'begin_vouchers.no')
                    ->on('vouchers.program_id', '=', 'begin_vouchers.program_id');
            });

            $query->leftJoinSub($loanSubquery, 'loans', function ($join) {
                $join->on('loans.account_sub_id', '=', 'begin_vouchers.account_sub_id')
                    ->on('loans.no', '=', 'begin_vouchers.no')
                    ->on('loans.program_id', '=', 'begin_vouchers.program_id');
            });

            // Include row if it has an ID = 2 allocation OR any done/todo voucher for ID = 2
            $query->where(function ($q) {
                $q->whereNotNull('allocs.budget_begin_voucher_id')
                    ->orWhere('vouchers.total_voucher_budget', '>', 0);
            });

            // 5. Current Loan & New Credit Status starting from ID 2's total_id_two
            if ($hasDateRange) {
                $currentLoan = "
                COALESCE(allocs.total_id_two, 0)
                + COALESCE((
                    SELECT SUM(COALESCE(bml.total_increase, 0) - COALESCE(bml.decrease, 0) + COALESCE(bml.editorial, 0))
                    FROM budget_voucher_loans bml
                    WHERE bml.no = begin_vouchers.no
                      AND bml.program_id = begin_vouchers.program_id
                      AND bml.account_sub_id = begin_vouchers.account_sub_id
                      AND DATE(bml.updated_at) < ?
                ), 0) AS current_loan
            ";
            } else {
                $currentLoan = "COALESCE(allocs.total_id_two, 0) AS current_loan";
            }

            $newCreditStatus = "
            (
                COALESCE(allocs.total_id_two, 0)
                + COALESCE(loans.loan_total_increase, 0)
                - COALESCE(loans.loan_decrease, 0)
                + COALESCE(loans.loan_editorial, 0)
            ) AS new_credit_status
        ";

            $query->select([
                'vouchers.budget_no',
                'begin_vouchers.no as begin_no',
                'begin_vouchers.type_id',
                'begin_vouchers.chapter_id',
                'begin_vouchers.program_id',
                'begin_vouchers.account_sub_id',
                'begin_vouchers.account_id',
                'begin_vouchers.txtDescription',
                DB::raw('COALESCE(allocs.total_id_two, 0) AS fin_law'),
                DB::raw($newCreditStatus),
                'begin_vouchers.deadline_balance',
                'begin_vouchers.early_balance',
                'begin_vouchers.credit',
                'begin_vouchers.law_average',
                'begin_vouchers.law_correction',
                DB::raw($currentLoan),
                DB::raw('COALESCE(loans.loan_internal_increase, 0) AS loan_internal_increase'),
                DB::raw('COALESCE(loans.loan_unexpected_increase, 0) AS loan_unexpected_increase'),
                DB::raw('COALESCE(loans.loan_additional_increase, 0) AS loan_additional_increase'),
                DB::raw('COALESCE(loans.loan_total_increase, 0) AS loan_total_increase'),
                DB::raw('COALESCE(loans.loan_decrease, 0) AS loan_decrease'),
                DB::raw('COALESCE(loans.loan_editorial, 0) AS loan_editorial'),
                'begin_vouchers.apply',
                DB::raw('COALESCE(vouchers.total_voucher_budget, 0) AS total_voucher_budget'),
                DB::raw('COALESCE(vouchers.budget, 0) AS budget'),
                'vouchers.transaction_date',
                DB::raw('COALESCE(vouchers.early_budget, 0) AS early_budget'),
                DB::raw('COALESCE(vouchers.last_month_budget, 0) AS last_month_budget'),
            ]);

            if ($hasDateRange) {
                $query->addBinding($startDate, 'select');
            }

            $query->orderBy('begin_vouchers.type_id')
                ->orderBy('begin_vouchers.program_id')
                ->orderBy('begin_vouchers.account_sub_id')
                ->orderBy('begin_vouchers.no');

            $data = $query->get();

            $export = new HeaderExpenseTypeProcument(
                $data,
                $id,
                $request->start_date,
                $request->end_date
            );

            return $export->export($request);
        } catch (\Throwable $e) {
            Log::error('Export Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->error('បញ្ហាក្នុងការនាំចេញទិន្នន័យ: ' . $e->getMessage(), 'បញ្ហា')
                ->flash();

            return redirect()->route('budgetVoucher.index', $params);
        }
    }
    public function exportImprestFund(Request $request, $params)
    {
        try {
            $id = decode_params($params);

            $hasDateRange = $request->filled('start_date') && $request->filled('end_date');
            $startDate = $hasDateRange ? Carbon::parse($request->start_date)->toDateString() : now()->startOfMonth()->toDateString();
            $endDate   = $hasDateRange ? Carbon::parse($request->end_date)->toDateString() : now()->toDateString();

            $endCarbon      = Carbon::parse($endDate);
            $lastMonthStart = $endCarbon->copy()->startOfMonth()->toDateString();

            // 1. Pre-aggregate budget_vouchers for header_expense_type_id = 2 (sums ALL done + todo)
            $voucherSubquery = DB::table('budget_vouchers')
                ->select(
                    'no',
                    'program_id',
                    'account_sub_id',
                    DB::raw('MAX(no) AS budget_no'),
                    DB::raw('MAX(transaction_date) AS transaction_date'),
                    DB::raw('SUM(COALESCE(budget, 0)) AS total_voucher_budget'),
                    DB::raw($hasDateRange
                        ? "SUM(CASE WHEN transaction_date BETWEEN ? AND ? THEN COALESCE(budget, 0) ELSE 0 END) AS budget"
                        : "SUM(COALESCE(budget, 0)) AS budget"),
                    DB::raw("SUM(CASE WHEN transaction_date >= ? AND transaction_date < ? THEN COALESCE(budget, 0) ELSE 0 END) AS early_budget"),
                    DB::raw("SUM(CASE WHEN YEAR(transaction_date) = ? AND MONTH(transaction_date) = ? THEN COALESCE(budget, 0) ELSE 0 END) AS last_month_budget")
                )
                ->where('ministry_id', $id)
                ->where('header_expense_type_id', 3)
                // ->whereIn('status', ['done', 'todo'])
                ->whereNull('deleted_at');

            if ($hasDateRange) {
                $voucherSubquery->addBinding([$startDate, $endDate], 'select');
            }
            $voucherSubquery->addBinding([$startDate, $lastMonthStart, $endCarbon->year, $endCarbon->month], 'select');

            if ($request->filled('cboAgency')) {
                $voucherSubquery->where('agency_id', $request->cboAgency);
            }

            if ($request->filled('cboExpenseType')) {
                $voucherSubquery->where('expense_type_id', $request->cboExpenseType);
            }

            if ($request->filled('start_date')) {
                $voucherSubquery->whereDate('transaction_date', '>=', $startDate);
            }

            if ($request->filled('end_date')) {
                $voucherSubquery->whereDate('transaction_date', '<=', $endDate);
            }

            $voucherSubquery->groupBy('no', 'program_id', 'account_sub_id');

            // 2. Pre-aggregate budget_voucher_loans separately to prevent row multiplication
            $loanSubquery = DB::table('budget_voucher_loans')
                ->select(
                    'no',
                    'program_id',
                    'account_sub_id',
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN internal_increase ELSE 0 END) AS loan_internal_increase"
                        : "MAX(COALESCE(internal_increase, 0)) AS loan_internal_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN unexpected_increase ELSE 0 END) AS loan_unexpected_increase"
                        : "MAX(COALESCE(unexpected_increase, 0)) AS loan_unexpected_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN additional_increase ELSE 0 END) AS loan_additional_increase"
                        : "MAX(COALESCE(additional_increase, 0)) AS loan_additional_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN total_increase ELSE 0 END) AS loan_total_increase"
                        : "MAX(COALESCE(total_increase, 0)) AS loan_total_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN decrease ELSE 0 END) AS loan_decrease"
                        : "MAX(COALESCE(decrease, 0)) AS loan_decrease"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN editorial ELSE 0 END) AS loan_editorial"
                        : "MAX(COALESCE(editorial, 0)) AS loan_editorial")
                )
                ->groupBy('no', 'program_id', 'account_sub_id');

            if ($hasDateRange) {
                $loanSubquery->addBinding([
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                ], 'select');
            }

            // 3. Pre-aggregate budget_allocations strictly for budget_header_expense_type_id = 2
            $allocationSubquery = DB::table('budget_allocations')
                ->select(
                    'budget_begin_voucher_id',
                    DB::raw('SUM(COALESCE(amount, 0)) AS total_id_two')
                )
                ->where('ministry_id', $id)
                ->where('budget_header_expense_type_id', 3)
                ->whereNull('deleted_at')
                ->groupBy('budget_begin_voucher_id');

            // 4. LEFT JOIN both allocs and vouchers so NO BeginVoucher with ID = 2 data is dropped
            $query = BeginVoucher::query()
                ->where('begin_vouchers.ministry_id', $id)
                ->leftJoinSub($allocationSubquery, 'allocs', function ($join) {
                    $join->on('allocs.budget_begin_voucher_id', '=', 'begin_vouchers.id');
                });

            if ($request->filled('cboProgram')) {
                $query->where('begin_vouchers.program_id', $request->cboProgram);
            }

            if ($request->filled('cboAccountSub')) {
                $query->where('begin_vouchers.account_sub_id', $request->cboAccountSub);
            }

            $query->leftJoinSub($voucherSubquery, 'vouchers', function ($join) {
                $join->on('vouchers.account_sub_id', '=', 'begin_vouchers.account_sub_id')
                    ->on('vouchers.no', '=', 'begin_vouchers.no')
                    ->on('vouchers.program_id', '=', 'begin_vouchers.program_id');
            });

            $query->leftJoinSub($loanSubquery, 'loans', function ($join) {
                $join->on('loans.account_sub_id', '=', 'begin_vouchers.account_sub_id')
                    ->on('loans.no', '=', 'begin_vouchers.no')
                    ->on('loans.program_id', '=', 'begin_vouchers.program_id');
            });

            // Include row if it has an ID = 2 allocation OR any done/todo voucher for ID = 2
            $query->where(function ($q) {
                $q->whereNotNull('allocs.budget_begin_voucher_id')
                    ->orWhere('vouchers.total_voucher_budget', '>', 0);
            });

            // 5. Current Loan & New Credit Status starting from ID 2's total_id_two
            if ($hasDateRange) {
                $currentLoan = "
                COALESCE(allocs.total_id_two, 0)
                + COALESCE((
                    SELECT SUM(COALESCE(bml.total_increase, 0) - COALESCE(bml.decrease, 0) + COALESCE(bml.editorial, 0))
                    FROM budget_voucher_loans bml
                    WHERE bml.no = begin_vouchers.no
                      AND bml.program_id = begin_vouchers.program_id
                      AND bml.account_sub_id = begin_vouchers.account_sub_id
                      AND DATE(bml.updated_at) < ?
                ), 0) AS current_loan
            ";
            } else {
                $currentLoan = "COALESCE(allocs.total_id_two, 0) AS current_loan";
            }

            $newCreditStatus = "
            (
                COALESCE(allocs.total_id_two, 0)
                + COALESCE(loans.loan_total_increase, 0)
                - COALESCE(loans.loan_decrease, 0)
                + COALESCE(loans.loan_editorial, 0)
            ) AS new_credit_status
        ";

            $query->select([
                'vouchers.budget_no',
                'begin_vouchers.no as begin_no',
                'begin_vouchers.type_id',
                'begin_vouchers.chapter_id',
                'begin_vouchers.program_id',
                'begin_vouchers.account_sub_id',
                'begin_vouchers.account_id',
                'begin_vouchers.txtDescription',
                DB::raw('COALESCE(allocs.total_id_two, 0) AS fin_law'),
                DB::raw($newCreditStatus),
                'begin_vouchers.deadline_balance',
                'begin_vouchers.early_balance',
                'begin_vouchers.credit',
                'begin_vouchers.law_average',
                'begin_vouchers.law_correction',
                DB::raw($currentLoan),
                DB::raw('COALESCE(loans.loan_internal_increase, 0) AS loan_internal_increase'),
                DB::raw('COALESCE(loans.loan_unexpected_increase, 0) AS loan_unexpected_increase'),
                DB::raw('COALESCE(loans.loan_additional_increase, 0) AS loan_additional_increase'),
                DB::raw('COALESCE(loans.loan_total_increase, 0) AS loan_total_increase'),
                DB::raw('COALESCE(loans.loan_decrease, 0) AS loan_decrease'),
                DB::raw('COALESCE(loans.loan_editorial, 0) AS loan_editorial'),
                'begin_vouchers.apply',
                DB::raw('COALESCE(vouchers.total_voucher_budget, 0) AS total_voucher_budget'),
                DB::raw('COALESCE(vouchers.budget, 0) AS budget'),
                'vouchers.transaction_date',
                DB::raw('COALESCE(vouchers.early_budget, 0) AS early_budget'),
                DB::raw('COALESCE(vouchers.last_month_budget, 0) AS last_month_budget'),
            ]);

            if ($hasDateRange) {
                $query->addBinding($startDate, 'select');
            }

            $query->orderBy('begin_vouchers.type_id')
                ->orderBy('begin_vouchers.program_id')
                ->orderBy('begin_vouchers.account_sub_id')
                ->orderBy('begin_vouchers.no');

            $data = $query->get();

            $export = new HeaderExpenseTypeImprestFund(
                $data,
                $id,
                $request->start_date,
                $request->end_date
            );

            return $export->export($request);
        } catch (\Throwable $e) {
            Log::error('Export Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->error('បញ្ហាក្នុងការនាំចេញទិន្នន័យ: ' . $e->getMessage(), 'បញ្ហា')
                ->flash();

            return redirect()->route('budgetVoucher.index', $params);
        }
    }
    public function exportADVPC(Request $request, $params)
    {
        try {
            $id = decode_params($params);

            $hasDateRange = $request->filled('start_date') && $request->filled('end_date');
            $startDate = $hasDateRange ? Carbon::parse($request->start_date)->toDateString() : now()->startOfMonth()->toDateString();
            $endDate   = $hasDateRange ? Carbon::parse($request->end_date)->toDateString() : now()->toDateString();

            $endCarbon      = Carbon::parse($endDate);
            $lastMonthStart = $endCarbon->copy()->startOfMonth()->toDateString();

            // 1. Pre-aggregate budget_vouchers for header_expense_type_id = 2 (sums ALL done + todo)
            $voucherSubquery = DB::table('budget_vouchers')
                ->select(
                    'no',
                    'program_id',
                    'account_sub_id',
                    DB::raw('MAX(no) AS budget_no'),
                    DB::raw('MAX(transaction_date) AS transaction_date'),
                    DB::raw('SUM(COALESCE(budget, 0)) AS total_voucher_budget'),
                    DB::raw($hasDateRange
                        ? "SUM(CASE WHEN transaction_date BETWEEN ? AND ? THEN COALESCE(budget, 0) ELSE 0 END) AS budget"
                        : "SUM(COALESCE(budget, 0)) AS budget"),
                    DB::raw("SUM(CASE WHEN transaction_date >= ? AND transaction_date < ? THEN COALESCE(budget, 0) ELSE 0 END) AS early_budget"),
                    DB::raw("SUM(CASE WHEN YEAR(transaction_date) = ? AND MONTH(transaction_date) = ? THEN COALESCE(budget, 0) ELSE 0 END) AS last_month_budget")
                )
                ->where('ministry_id', $id)
                ->where('header_expense_type_id', 4)
                // ->whereIn('status', ['done', 'todo'])
                ->whereNull('deleted_at');

            if ($hasDateRange) {
                $voucherSubquery->addBinding([$startDate, $endDate], 'select');
            }
            $voucherSubquery->addBinding([$startDate, $lastMonthStart, $endCarbon->year, $endCarbon->month], 'select');

            if ($request->filled('cboAgency')) {
                $voucherSubquery->where('agency_id', $request->cboAgency);
            }

            if ($request->filled('cboExpenseType')) {
                $voucherSubquery->where('expense_type_id', $request->cboExpenseType);
            }

            if ($request->filled('start_date')) {
                $voucherSubquery->whereDate('transaction_date', '>=', $startDate);
            }

            if ($request->filled('end_date')) {
                $voucherSubquery->whereDate('transaction_date', '<=', $endDate);
            }

            $voucherSubquery->groupBy('no', 'program_id', 'account_sub_id');

            // 2. Pre-aggregate budget_voucher_loans separately to prevent row multiplication
            $loanSubquery = DB::table('budget_voucher_loans')
                ->select(
                    'no',
                    'program_id',
                    'account_sub_id',
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN internal_increase ELSE 0 END) AS loan_internal_increase"
                        : "MAX(COALESCE(internal_increase, 0)) AS loan_internal_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN unexpected_increase ELSE 0 END) AS loan_unexpected_increase"
                        : "MAX(COALESCE(unexpected_increase, 0)) AS loan_unexpected_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN additional_increase ELSE 0 END) AS loan_additional_increase"
                        : "MAX(COALESCE(additional_increase, 0)) AS loan_additional_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN total_increase ELSE 0 END) AS loan_total_increase"
                        : "MAX(COALESCE(total_increase, 0)) AS loan_total_increase"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN decrease ELSE 0 END) AS loan_decrease"
                        : "MAX(COALESCE(decrease, 0)) AS loan_decrease"),
                    DB::raw($hasDateRange
                        ? "MAX(CASE WHEN DATE(updated_at) BETWEEN ? AND ? THEN editorial ELSE 0 END) AS loan_editorial"
                        : "MAX(COALESCE(editorial, 0)) AS loan_editorial")
                )
                ->groupBy('no', 'program_id', 'account_sub_id');

            if ($hasDateRange) {
                $loanSubquery->addBinding([
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                    $startDate,
                    $endDate,
                ], 'select');
            }

            // 3. Pre-aggregate budget_allocations strictly for budget_header_expense_type_id = 2
            $allocationSubquery = DB::table('budget_allocations')
                ->select(
                    'budget_begin_voucher_id',
                    DB::raw('SUM(COALESCE(amount, 0)) AS total_id_two')
                )
                ->where('ministry_id', $id)
                ->where('budget_header_expense_type_id', 4)
                ->whereNull('deleted_at')
                ->groupBy('budget_begin_voucher_id');

            // 4. LEFT JOIN both allocs and vouchers so NO BeginVoucher with ID = 2 data is dropped
            $query = BeginVoucher::query()
                ->where('begin_vouchers.ministry_id', $id)
                ->leftJoinSub($allocationSubquery, 'allocs', function ($join) {
                    $join->on('allocs.budget_begin_voucher_id', '=', 'begin_vouchers.id');
                });

            if ($request->filled('cboProgram')) {
                $query->where('begin_vouchers.program_id', $request->cboProgram);
            }

            if ($request->filled('cboAccountSub')) {
                $query->where('begin_vouchers.account_sub_id', $request->cboAccountSub);
            }

            $query->leftJoinSub($voucherSubquery, 'vouchers', function ($join) {
                $join->on('vouchers.account_sub_id', '=', 'begin_vouchers.account_sub_id')
                    ->on('vouchers.no', '=', 'begin_vouchers.no')
                    ->on('vouchers.program_id', '=', 'begin_vouchers.program_id');
            });

            $query->leftJoinSub($loanSubquery, 'loans', function ($join) {
                $join->on('loans.account_sub_id', '=', 'begin_vouchers.account_sub_id')
                    ->on('loans.no', '=', 'begin_vouchers.no')
                    ->on('loans.program_id', '=', 'begin_vouchers.program_id');
            });

            // Include row if it has an ID = 2 allocation OR any done/todo voucher for ID = 2
            $query->where(function ($q) {
                $q->whereNotNull('allocs.budget_begin_voucher_id')
                    ->orWhere('vouchers.total_voucher_budget', '>', 0);
            });

            // 5. Current Loan & New Credit Status starting from ID 2's total_id_two
            if ($hasDateRange) {
                $currentLoan = "
                COALESCE(allocs.total_id_two, 0)
                + COALESCE((
                    SELECT SUM(COALESCE(bml.total_increase, 0) - COALESCE(bml.decrease, 0) + COALESCE(bml.editorial, 0))
                    FROM budget_voucher_loans bml
                    WHERE bml.no = begin_vouchers.no
                      AND bml.program_id = begin_vouchers.program_id
                      AND bml.account_sub_id = begin_vouchers.account_sub_id
                      AND DATE(bml.updated_at) < ?
                ), 0) AS current_loan
            ";
            } else {
                $currentLoan = "COALESCE(allocs.total_id_two, 0) AS current_loan";
            }

            $newCreditStatus = "
            (
                COALESCE(allocs.total_id_two, 0)
                + COALESCE(loans.loan_total_increase, 0)
                - COALESCE(loans.loan_decrease, 0)
                + COALESCE(loans.loan_editorial, 0)
            ) AS new_credit_status
        ";

            $query->select([
                'vouchers.budget_no',
                'begin_vouchers.no as begin_no',
                'begin_vouchers.type_id',
                'begin_vouchers.chapter_id',
                'begin_vouchers.program_id',
                'begin_vouchers.account_sub_id',
                'begin_vouchers.account_id',
                'begin_vouchers.txtDescription',
                DB::raw('COALESCE(allocs.total_id_two, 0) AS fin_law'),
                DB::raw($newCreditStatus),
                'begin_vouchers.deadline_balance',
                'begin_vouchers.early_balance',
                'begin_vouchers.credit',
                'begin_vouchers.law_average',
                'begin_vouchers.law_correction',
                DB::raw($currentLoan),
                DB::raw('COALESCE(loans.loan_internal_increase, 0) AS loan_internal_increase'),
                DB::raw('COALESCE(loans.loan_unexpected_increase, 0) AS loan_unexpected_increase'),
                DB::raw('COALESCE(loans.loan_additional_increase, 0) AS loan_additional_increase'),
                DB::raw('COALESCE(loans.loan_total_increase, 0) AS loan_total_increase'),
                DB::raw('COALESCE(loans.loan_decrease, 0) AS loan_decrease'),
                DB::raw('COALESCE(loans.loan_editorial, 0) AS loan_editorial'),
                'begin_vouchers.apply',
                DB::raw('COALESCE(vouchers.total_voucher_budget, 0) AS total_voucher_budget'),
                DB::raw('COALESCE(vouchers.budget, 0) AS budget'),
                'vouchers.transaction_date',
                DB::raw('COALESCE(vouchers.early_budget, 0) AS early_budget'),
                DB::raw('COALESCE(vouchers.last_month_budget, 0) AS last_month_budget'),
            ]);

            if ($hasDateRange) {
                $query->addBinding($startDate, 'select');
            }

            $query->orderBy('begin_vouchers.type_id')
                ->orderBy('begin_vouchers.program_id')
                ->orderBy('begin_vouchers.account_sub_id')
                ->orderBy('begin_vouchers.no');

            $data = $query->get();

            $export = new HeaderExpenseTypeADVPC(
                $data,
                $id,
                $request->start_date,
                $request->end_date
            );

            return $export->export($request);
        } catch (\Throwable $e) {
            Log::error('Export Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->error('បញ្ហាក្នុងការនាំចេញទិន្នន័យ: ' . $e->getMessage(), 'បញ្ហា')
                ->flash();

            return redirect()->route('budgetVoucher.index', $params);
        }
    }
}
