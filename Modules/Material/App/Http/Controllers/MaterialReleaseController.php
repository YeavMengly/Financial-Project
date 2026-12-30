<?php

namespace Modules\Material\App\Http\Controllers;

use App\DataTables\Material\InitialMaterialReleaseDataTable;
use App\DataTables\Material\MaterialReleaseDataTable;
use App\Http\Controllers\Controller;
use App\Models\Content\Agency;
use App\Models\Content\ProgramSub;
use App\Models\Content\Program;
use App\Models\Content\Cluster;
use App\Models\Content\AccountSub;
use App\Models\Content\Ministry;
use App\Models\Material\MaterialEntry;
use App\Models\Material\MaterialRelease;
use App\Models\Material\Projects;
use App\Models\UnitType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class MaterialReleaseController extends Controller
{

    public function getIndex(InitialMaterialReleaseDataTable $dataTable)
    {
        return $dataTable->render('material::materialRelease.initialMaterialRelease.index');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(MaterialReleaseDataTable $dataTable, $params)
    {
        $id   = decode_params($params);
        $ministry = Ministry::where('id', $id)->first();
        $agency = Agency::where('ministry_id', $ministry->id)->get();
        $materialRelease = MaterialRelease::where('ministry_id', $ministry->id)->get();
        // $project = Projects::where('ministry_id', $ministry->id)
        //     ->distinct('stock_number')
        //     ->get();

        $projectsQuery = Projects::where('ministry_id', $ministry->id)
            ->whereNull('deleted_at')
            ->get();

        $project      = $projectsQuery->unique('stock_number'); // Or unique('id')
        $companies     = $projectsQuery->unique('company_name');
        $userEntries   = $projectsQuery->unique('user_entry');
        $sources       = $projectsQuery->unique('source');
        return $dataTable->render('material::materialRelease.index', [
            'params' => $params,
            'ministry' => $ministry,
            'agency' => $agency,
            'materialRelease' => $materialRelease,
            'project' => $project,
            'companies' => $companies,
            'userEntries' => $userEntries,
            'sources' => $sources
        ]);
    }

    /**
     * Helper to scope Projects rows by selected project & optional sub-project
     */
    private function scopeProjectRows($projectId, $subProjectId = null)
    {
        $selectedProject = Projects::find($projectId);
        if (!$selectedProject) {
            return Projects::whereRaw('1 = 0');
        }

        $query = Projects::query()
            ->when(
                !empty($selectedProject->stock_number),
                fn($q) => $q->where('stock_number', $selectedProject->stock_number),
                fn($q) => $q->where('id', $selectedProject->id)
            );

        if (!empty($subProjectId)) {
            $selectedSub = Projects::find($subProjectId);
            if ($selectedSub && trim((string) $selectedSub->sub_project) !== '') {
                $query->where('sub_project', trim((string) $selectedSub->sub_project));
            } else {
                $query->where('id', $subProjectId);
            }
        }

        return $query;
    }

    public function getByProjectSubId(Request $request)
    {
        try {
            $projectId = $request->input('project_id');
            if (empty($projectId)) {
                return response()->json([
                    ['value' => '', 'label' => 'មិនមានទិន្នន័យ', 'no_data' => true],
                ]);
            }

            $selectedProject = Projects::find($projectId);
            if (!$selectedProject) {
                return response()->json([
                    ['value' => '', 'label' => 'មិនមានទិន្នន័យ', 'no_data' => true],
                ]);
            }

            $subProjects = Projects::query()
                ->when(
                    !empty($selectedProject->stock_number),
                    fn($query) => $query->where('stock_number', $selectedProject->stock_number),
                    fn($query) => $query->where('id', $selectedProject->id)
                )
                ->whereNotNull('sub_project')
                ->where('sub_project', '!=', '')
                ->get()
                ->unique(fn($item) => trim((string) $item->sub_project));

            if ($subProjects->isEmpty()) {
                return response()->json([
                    ['value' => '', 'label' => 'មិនមានទិន្នន័យ', 'no_data' => true],
                ]);
            }

            $data = $subProjects->map(function ($item) {
                $subProjectName = trim((string) $item->sub_project);

                return [
                    'value'        => (string) $item->id,
                    'label'        => $subProjectName,
                    'category'     => (string) ($item->category ?? ''),
                    'sub_category' => (string) ($item->sub_category ?? ''),
                    'detail'       => (string) ($item->detail ?? ''),
                ];
            });

            return response()->json($data->values());
        } catch (\Throwable $e) {
            Log::error('getByProjectSubId Error', [
                'message'    => $e->getMessage(),
                'file'       => $e->getFile(),
                'line'       => $e->getLine(),
                'project_id' => $request->input('project_id'),
            ]);

            return response()->json([
                'error'   => true,
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
            ], 500);
        }
    }

    public function getCategory(Request $request)
    {
        $projectId    = $request->input('project_id');
        $subProjectId = $request->input('sub_project_id');

        if (empty($projectId)) {
            return response()->json([]);
        }

        $categories = $this->scopeProjectRows($projectId, $subProjectId)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->pluck('category')
            ->map(fn($val) => ['value' => (string) $val, 'label' => (string) $val])
            ->values();

        return response()->json($categories);
    }

    public function getSubCategory(Request $request)
    {
        $projectId    = $request->input('project_id');
        $subProjectId = $request->input('sub_project_id');
        $category     = $request->input('category_id');

        if (empty($projectId)) {
            return response()->json([]);
        }

        $subCategories = $this->scopeProjectRows($projectId, $subProjectId)
            ->when(!empty($category), fn($q) => $q->where('category', $category))
            ->whereNotNull('sub_category')
            ->where('sub_category', '!=', '')
            ->distinct()
            ->pluck('sub_category')
            ->map(fn($val) => ['value' => (string) $val, 'label' => (string) $val])
            ->values();

        return response()->json($subCategories);
    }

    public function getDetial(Request $request)
    {
        $projectId    = $request->input('project_id');
        $subProjectId = $request->input('sub_project_id');
        $category     = $request->input('category_id');
        $subCategory  = $request->input('sub_category_id');

        if (empty($projectId)) {
            return response()->json([]);
        }

        $details = $this->scopeProjectRows($projectId, $subProjectId)
            ->when(!empty($category), fn($q) => $q->where('category', $category))
            ->when(!empty($subCategory), fn($q) => $q->where('sub_category', $subCategory))
            ->whereNotNull('detail')
            ->where('detail', '!=', '')
            ->distinct()
            ->pluck('detail')
            ->map(fn($val) => ['value' => (string) $val, 'label' => (string) $val])
            ->values();

        return response()->json($details);
    }

    // public function getByItemId(Request $request)
    // {
    //     try {
    //         $projectId = $request->input('project_id');
    //         $subProjectId = $request->input('sub_project_id');
    //         $releaseId = $request->input('release_id'); // Pass release_id if editing

    //         $projectId = ($projectId && $projectId !== 'null' && $projectId !== 'undefined') ? $projectId : null;
    //         $subProjectId = ($subProjectId && $subProjectId !== 'null' && $subProjectId !== 'undefined') ? $subProjectId : null;

    //         if (!$projectId && !$subProjectId) {
    //             return response()->json([]);
    //         }

    //         $query = MaterialEntry::query();

    //         if ($subProjectId) {
    //             $query->where('project_sub_id', $subProjectId);
    //         } elseif ($projectId) {
    //             $query->where('project_id', $projectId);
    //         }

    //         // Include items that either have stock (> 0) OR are part of the current edit batch
    //         $query->where(function ($q) use ($releaseId) {
    //             $q->where('qty', '>', 0);

    //             if ($releaseId) {
    //                 $release = MaterialRelease::find($releaseId);
    //                 if ($release) {
    //                     $existingNames = MaterialRelease::where('ministry_id', $release->ministry_id)
    //                         ->where('project_id', $release->project_id)
    //                         ->where('project_sub_id', $release->project_sub_id)
    //                         ->where('date_release', $release->date_release)
    //                         ->pluck('p_name')
    //                         ->toArray();

    //                     $q->orWhereIn('p_name', $existingNames);
    //                 }
    //             }
    //         });

    //         $materials = $query->get(['id', 'p_name', 'unit', 'price', 'qty']);

    //         return response()->json($materials);
    //     } catch (\Throwable $e) {
    //         Log::error('getByItemId Error: ' . $e->getMessage());
    //         return response()->json([], 500);
    //     }
    // }
    public function getByItemId(Request $request)
    {
        try {
            $projectId    = $request->input('project_id');
            $subProjectId = $request->input('sub_project_id');
            $category     = $request->input('category_id');
            $subCategory  = $request->input('sub_category_id');
            $detail       = $request->input('detail_id');
            $releaseId    = $request->input('release_id');

            $projectId    = ($projectId && $projectId !== 'null' && $projectId !== 'undefined') ? trim((string) $projectId) : null;
            $subProjectId = ($subProjectId && $subProjectId !== 'null' && $subProjectId !== 'undefined') ? trim((string) $subProjectId) : null;
            $category     = ($category && $category !== 'null' && $category !== 'undefined') ? trim((string) $category) : null;
            $subCategory  = ($subCategory && $subCategory !== 'null' && $subCategory !== 'undefined') ? trim((string) $subCategory) : null;
            $detail       = ($detail && $detail !== 'null' && $detail !== 'undefined') ? trim((string) $detail) : null;

            if (!$projectId && !$subProjectId) {
                return response()->json([]);
            }

            $existingEntryIds   = [];
            $excludedReleaseIds = [];

            if ($releaseId) {
                $release = MaterialRelease::find($releaseId);
                if ($release) {
                    $excludedReleaseIds = MaterialRelease::query()
                        ->where('ministry_id', $release->ministry_id)
                        ->where('project_id', $release->project_id)
                        ->where('project_sub_id', $release->project_sub_id)
                        ->where('date_release', $release->date_release)
                        ->pluck('id')
                        ->all();

                    $existingEntryIds = MaterialRelease::query()
                        ->whereIn('id', $excludedReleaseIds)
                        ->whereNotNull('material_entry_id')
                        ->pluck('material_entry_id')
                        ->unique()
                        ->all();
                }
            }

            $query = MaterialEntry::query();

            if ($projectId) {
                $query->where('project_id', $projectId);
            }

            if ($subProjectId) {
                $query->where('project_sub_id', $subProjectId);
            }

            if ($category) {
                $query->where('category_id', $category);
            }

            if ($subCategory) {
                $query->where('category_sub_id', $subCategory);
            }

            if ($detail) {
                $query->where('detail', $detail);
            }

            $materials = $query->get();

            if ($materials->isEmpty()) {
                return response()->json([]);
            }

            $releasedByEntry = MaterialRelease::query()
                ->selectRaw('material_entry_id, COALESCE(SUM(quantity_request), 0) as total_released')
                ->whereIn('material_entry_id', $materials->pluck('id'))
                ->when(!empty($excludedReleaseIds), fn($q) => $q->whereNotIn('id', $excludedReleaseIds))
                ->groupBy('material_entry_id')
                ->pluck('total_released', 'material_entry_id');

            $filteredMaterials = $materials->filter(function ($entry) use ($releasedByEntry, $existingEntryIds) {
                if (in_array($entry->id, $existingEntryIds, true)) {
                    return true;
                }

                $released = (float) ($releasedByEntry[$entry->id] ?? 0);
                return ((float) $entry->qty - $released) > 0;
            });

            return response()->json($filteredMaterials->values());
        } catch (\Throwable $e) {
            Log::error('getByItemId Error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json(['error' => 'Failed to load materials.'], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($params)
    {
        $id       = decode_params($params);
        $ministry = Ministry::where('id', $id)->firstOrFail();
        $unitType = UnitType::all();
        $project = Projects::where('ministry_id', $ministry->id)
            ->get()
            ->unique('stock_number');

        // Filter material entries: only keep items with dynamic stock > 0
        $MaterialEntry = MaterialEntry::where('ministry_id', $ministry->id)
            ->whereNull('deleted_at')->get();

        $Agency = Agency::where('ministry_id', $ministry->id)->get();

        return view('material::materialRelease.create', [
            'params'        => $params,
            'unitType'      => $unitType,
            'ministry'      => $ministry,
            'project'       => $project,
            'MaterialEntry' => $MaterialEntry,
            'Agency'        => $Agency
        ]);
    }


    public function store(Request $request, $params)
    {
        $validated = $request->validate([
            'cboProject'     => 'required|integer',
            'cboSubProject'  => 'nullable',
            'cboCategory'    => 'nullable|string|max:255',
            'cboSubCategory' => 'nullable|string|max:255',
            'cboDetail'      => 'nullable|string|max:255',
            'agency'         => 'required|integer',
            'date_release'   => 'required|date',
            'p_name'         => 'required|array|min:1',
            'p_name.*'       => 'required|string|max:255',

            'unit'           => 'required|array|min:1',
            'unit.*'         => 'required|string|max:255',

            'quantity'       => 'required|array',
            'quantity.*'     => 'required|numeric|min:0',

            'price'          => 'required|array|min:1',
            'price.*'        => 'required|numeric|min:0',

            'source'         => 'nullable|array',
            'source.*'       => 'nullable|string|max:255',

            'refer'          => 'nullable|array',
            'refer.*'        => 'nullable|string|max:255',

            'p_year'         => 'nullable|array',
            'p_year.*'       => 'nullable|string|max:255',
        ]);

        $id = decode_params($params);

        DB::beginTransaction();

        try {
            $ministry = Ministry::where('id', $id)->firstOrFail();

            $project = Projects::where('id', $validated['cboProject'])
                ->firstOrFail();

            $dateRelease = Carbon::parse(
                $validated['date_release']
            )->format('Y-m-d');

            // Resolve related project IDs when stock_number groups multiple sub-projects
            $relatedProjectIds = !empty($project->stock_number)
                ? Projects::where('stock_number', $project->stock_number)->pluck('id')->toArray()
                : [$project->id];

            foreach ($validated['p_name'] as $index => $materialEntryId) {
                $materialEntry = MaterialEntry::where('id', $materialEntryId)
                    ->where('ministry_id', $ministry->id)
                    ->whereIn('project_id', $relatedProjectIds)
                    ->first();

                if (!$materialEntry) {
                    throw new \Exception('មិនអាចរកឃើញសម្ភារៈក្នុងស្តុកទេ!');
                }

                $pNameValue    = $materialEntry->p_name;
                $stockQuantity = (float) $materialEntry->qty;

                $alreadyReleased = MaterialRelease::where('ministry_id', $ministry->id)
                    ->whereIn('project_id', $relatedProjectIds)
                    ->where('p_name', $pNameValue)
                    ->sum('quantity_request');

                $quantity       = (float) $validated['quantity'][$index];
                $totalRequested = (float) $alreadyReleased + $quantity;

                if ($totalRequested > $stockQuantity) {
                    $remaining = $stockQuantity - (float) $alreadyReleased;
                    throw new \Exception(
                        "ស្តុកមិនគ្រប់សម្រាប់ {$pNameValue}! " .
                            "ចំនួនសរុបមាន: {$stockQuantity}, " .
                            "បានបញ្ចេញរួច: {$alreadyReleased}, " .
                            "នៅសល់អាចបញ្ចេញបាន: {$remaining}, " .
                            "ចំនួនស្នើសុំ: {$quantity}"
                    );
                }

                $price       = (float) ($validated['price'][$index] ?? 0);
                $totalAmount = $quantity * $price;
                $unitValue   = $validated['unit'][$index] ?? '';

                // Use selected dropdown values or fall back to MaterialEntry values if skipped
                $categoryValue    = !empty($validated['cboCategory']) ? $validated['cboCategory'] : ($materialEntry->category_id ?? null);
                $subCategoryValue = !empty($validated['cboSubCategory']) ? $validated['cboSubCategory'] : ($materialEntry->category_sub_id ?? null);
                $detailValue      = !empty($validated['cboDetail']) ? $validated['cboDetail'] : ($materialEntry->detail ?? null);

                MaterialRelease::create([
                    'ministry_id'       => $ministry->id,
                    'project_id'        => $materialEntry->project_id,
                    'material_entry_id' => $materialEntry->id,
                    'project_sub_id'    => !empty($validated['cboSubProject']) ? $validated['cboSubProject'] : ($materialEntry->project_sub_id ?? 0),
                    'category_id'       => $categoryValue,
                    'category_sub_id'   => $subCategoryValue,
                    'detail'            => $detailValue,
                    'agency_id'         => $validated['agency'],
                    'p_name'            => $pNameValue,
                    'p_year'            => $validated['p_year'][$index] ?? '',
                    'title'             => $request->input('title', ''),
                    'unit'              => $unitValue,
                    'quantity_total'    => $stockQuantity,
                    'quantity_request'  => $quantity,
                    'price'             => $price,
                    'total_price'       => $totalAmount,
                    'source'            => $validated['source'][$index] ?? null,
                    'refer'             => $project->refer ?? null,
                    'date_release'      => $dateRelease,
                ]);
            }

            /*
        |--------------------------------------------------------------------------
        | Recalculate ledger after ALL releases are inserted
        |--------------------------------------------------------------------------
        */
            foreach ($validated['p_name'] as $materialEntryId) {
                $materialEntry = MaterialEntry::findOrFail($materialEntryId);

                $this->recalculateLedger(
                    $ministry->id,
                    $materialEntry->project_id,
                    $materialEntry->p_name
                );
            }

            DB::commit();

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->success('success_msg', 'successful')
                ->flash();

            return redirect()->route('materialRelease.index', $params);
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error(
                'Material Release Store Error: ' . $e->getMessage(),
                ['trace' => $e->getTraceAsString()]
            );

            flash()
                ->translate('en')
                ->option('timeout', 3000)
                ->error(
                    'បញ្ហាក្នុងការរក្សាទុក: ' . $e->getMessage(),
                    'បញ្ហា'
                )
                ->flash();

            return back()->withInput();
        }
    }


    // private function recalculateLedger($ministryId, $cboProject, $p_name)
    // {
    //     // Find initial stock quantity from DuelEntry
    //     $materialEntry = MaterialEntry::where('ministry_id', $ministryId)
    //         ->where('project_id', $cboProject)
    //         ->where('p_name', $p_name)
    //         ->firstOrFail();
    //     $runningBalance = $materialEntry ? ($materialEntry->qty ?? 0) : 0;

    //     // Fetch all releases for this specific stock item ordered by ID (creation order)
    //     $releases = MaterialRelease::where('ministry_id', $ministryId)
    //         ->where('project_id', $cboProject)
    //         ->where('p_name', $p_name)
    //         ->orderBy('date_release', 'ASC')
    //         ->get();

    //     foreach ($releases as $release) {
    //         $quantity = $runningBalance;
    //         $materialTotal = $quantity - $release->quantity_request;

    //         // Enforce stock non-negativity constraint across the entire timeline
    //         if ($materialTotal < 0) {
    //             throw new \Exception(' ទិន្នន័យមិនគ្រប់ចំនួន សូមពិនិត្យម្តងទៀត!');
    //         }

    //         $release->update([
    //             'quantity_total' => $quantity,
    //         ]);

    //         // Pass updated balance down to the next row in the sequence
    //         $runningBalance = $materialTotal;
    //     }
    // }
    private function recalculateLedger(
        $ministryId,
        $cboProject,
        $p_name
    ) {
        /*
    |--------------------------------------------------------------------------
    | 1. Find original MaterialEntry
    |--------------------------------------------------------------------------
    */

        $materialEntry = MaterialEntry::where(
            'ministry_id',
            $ministryId
        )
            ->where('project_id', $cboProject)
            ->where('p_name', $p_name)
            ->firstOrFail();

        /*
    |--------------------------------------------------------------------------
    | 2. Original stock
    |--------------------------------------------------------------------------
    */

        $runningBalance = (float) $materialEntry->qty;

        /*
    |--------------------------------------------------------------------------
    | 3. Get all releases
    |--------------------------------------------------------------------------
    */

        $releases = MaterialRelease::where(
            'ministry_id',
            $ministryId
        )
            ->where('project_id', $cboProject)
            ->where('p_name', $p_name)
            ->orderBy('date_release', 'ASC')
            ->orderBy('id', 'ASC')
            ->get();

        /*
    |--------------------------------------------------------------------------
    | 4. Recalculate each release
    |--------------------------------------------------------------------------
    */

        foreach ($releases as $release) {

            $quantityTotal = $runningBalance;

            $quantityRequest = (float) $release->quantity_request;

            $materialTotal = $quantityTotal - $quantityRequest;

            /*
        |--------------------------------------------------------------------------
        | Prevent negative stock
        |--------------------------------------------------------------------------
        */

            if ($materialTotal < 0) {
                throw new \Exception(
                    "ទិន្នន័យមិនគ្រប់ចំនួនសម្រាប់ {$p_name}!"
                );
            }

            /*
        |--------------------------------------------------------------------------
        | Update ledger
        |--------------------------------------------------------------------------
        */

            $release->update([
                'quantity_total' => $quantityTotal,
                // 'quantity_remain' => $materialTotal,
            ]);

            /*
        |--------------------------------------------------------------------------
        | Pass remaining balance to next release
        |--------------------------------------------------------------------------
        */

            $runningBalance = $materialTotal;
        }
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function editRelease($params, $id)
    {
        $ministryId = decode_params($params);
        $releaseId  = is_numeric($id) ? $id : decode_params($id);

        $ministry  = Ministry::where('id', $ministryId)->firstOrFail();
        $unitType  = UnitType::all();

        $project = Projects::where('ministry_id', $ministry->id)
            ->get()
            ->unique('stock_number');

        $Agency = Agency::where('ministry_id', $ministry->id)->get();

        $release = MaterialRelease::where('id', $releaseId)
            ->where('ministry_id', $ministry->id)
            ->firstOrFail();

        $items = MaterialRelease::where('ministry_id', $ministry->id)
            ->where('project_id', $release->project_id)
            ->where('project_sub_id', $release->project_sub_id)
            ->where('date_release', $release->date_release)
            ->get();

        $items->transform(function ($item) use ($ministry, $items) {
            $materialEntry = MaterialEntry::where('p_name', $item->p_name)
                ->where('ministry_id', $ministry->id)
                ->first();

            if ($materialEntry) {
                $otherReleasesTotal = MaterialRelease::where('p_name', $item->p_name)
                    ->where('ministry_id', $ministry->id)
                    ->whereNotIn('id', $items->pluck('id'))
                    ->sum('quantity_total');

                $item->available_stock = max(0, $materialEntry->qty - $otherReleasesTotal);
                $item->is_out_of_stock = ($item->available_stock <= 0);
            } else {
                $item->available_stock = 0;
                $item->is_out_of_stock = true;
            }

            return $item;
        });

        return view('material::materialRelease.edit', [
            'params'    => $params,
            'releaseId' => $id,
            'unitType'  => $unitType,
            'ministry'  => $ministry,
            'project'   => $project,
            'Agency'    => $Agency,
            'release'   => $release,
            'items'     => $items
        ]);
    }

    // public function update(Request $request, $params, $id)
    // {
    //     $ministryId = decode_params($params);
    //     $realId     = is_numeric($id) ? $id : decode_params($id);

    //     $validated = $request->validate([
    //         'cboProject'    => 'required',
    //         'cboSubProject' => 'nullable',
    //         'date_release'  => 'required|date',
    //         'p_name'        => 'required|array|min:1',
    //         'p_name.*'      => 'required',
    //         'unit'          => 'required|array|min:1',
    //         'unit.*'        => 'required',
    //         'quantity'      => 'required|array|min:1',
    //         'quantity.*'    => 'required|numeric|min:0',
    //         'price'         => 'required|array|min:1',
    //         'price.*'       => 'required|numeric|min:0',
    //         'source'        => 'nullable|array',
    //         'p_year'        => 'nullable|array',
    //     ]);
    //     // dd($validated);
    //     DB::beginTransaction();

    //     try {
    //         $ministry = Ministry::where('id', $ministryId)->firstOrFail();
    //         $project  = Projects::where('id', $validated['cboProject'])->firstOrFail();

    //         $release = MaterialRelease::where('id', $realId)
    //             ->where('ministry_id', $ministry->id)
    //             ->firstOrFail();

    //         $subProjectId = $request->input('cboSubProject') ?: null;
    //         $agencyId     = $request->input('agency', $release->agency_id);

    //         $names      = array_values((array) $request->input('p_name', []));
    //         $units      = array_values((array) $request->input('unit', []));
    //         $quantities = array_values((array) $request->input('quantity', []));
    //         $prices     = array_values((array) $request->input('price', []));
    //         $sources    = array_values((array) $request->input('source', []));
    //         $pYears     = array_values((array) $request->input('p_year', []));

    //         $existingItems = MaterialRelease::where('ministry_id', $ministry->id)
    //             ->where('project_id', $release->project_id)
    //             ->where('project_sub_id', $release->project_sub_id)
    //             ->where('date_release', $release->date_release)
    //             ->get();

    //         // STEP 1: RESTORE ORIGINAL QUANTITIES BEFORE CHECKING NEW QUANTITIES
    //         foreach ($existingItems as $oldItem) {
    //             $oldEntry = MaterialEntry::where('p_name', (string) $oldItem->p_name)->first();
    //             if ($oldEntry) {
    //                 $oldEntry->increment('qty', (float) $oldItem->quantity_total);
    //                 $oldEntry->update([
    //                     'total_price' => (float)$oldEntry->qty * (float)$oldEntry->price
    //                 ]);
    //             }
    //         }

    //         $unitTypes = UnitType::all()->keyBy('id');

    //         // STEP 2: LOOP AND DEDUCT NEW QUANTITIES
    //         foreach ($names as $index => $itemVal) {
    //             $itemStr  = (string) $itemVal;
    //             $unitVal  = $units[$index] ?? null;
    //             $unitName = isset($unitTypes[$unitVal]) ? $unitTypes[$unitVal]->name : $unitVal;
    //             $q        = (float) ($quantities[$index] ?? 0);
    //             $p        = (float) ($prices[$index] ?? 0);

    //             $materialEntry = is_numeric($itemStr)
    //                 ? MaterialEntry::find($itemStr)
    //                 : MaterialEntry::where('p_name', $itemStr)->first();

    //             if ($materialEntry) {
    //                 if ($materialEntry->qty < $q) {
    //                     throw new \Exception("បរិមាណនៅក្នុងស្តុកមិនគ្រប់គ្រាន់ (Insufficient stock for {$materialEntry->p_name})");
    //                 }

    //                 $materialEntry->decrement('qty', $q);
    //                 $materialEntry->update([
    //                     'total_price' => (float)$materialEntry->qty * (float)$materialEntry->price
    //                 ]);

    //                 $pNameValue = $materialEntry->p_name;
    //             } else {
    //                 $pNameValue = $itemStr;
    //             }

    //             $payload = [
    //                 'ministry_id'      => $ministry->id,
    //                 'project_id'       => $project->id,
    //                 'project_sub_id'   => $subProjectId ?? 0,
    //                 'agency_id'        => $agencyId,
    //                 'p_name'           => $pNameValue,
    //                 'p_year'           => $pYears[$index] ?? '',
    //                 'unit'             => $unitName ?? '',
    //                 'quantity_total'   => $release->quantity_total,
    //                 'quantity_request' => $q,
    //                 'price' => $p,
    //                 'total'            => $q * $p,
    //                 'source'           => $sources[$index] ?? null,
    //                 'date_release'     => $request->input('date_release'),
    //             ];

    //             if (isset($existingItems[$index])) {
    //                 $existingItems[$index]->update($payload);
    //             } else {
    //                 MaterialRelease::create($payload);
    //             }
    //         }

    //         // STEP 3: DELETE REMOVED ROWS
    //         if ($existingItems->count() > count($names)) {
    //             for ($i = count($names); $i < $existingItems->count(); $i++) {
    //                 $existingItems[$i]->delete();
    //             }
    //         }

    //         DB::commit();

    //         return redirect()->route('materialRelease.index', $params)
    //             ->with('success', __('រក្សាទុកដោយជោគជ័យ'));
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         Log::error('MaterialRelease Update Error: ' . $e->getMessage(), [
    //             'id'    => $id,
    //             'trace' => $e->getTraceAsString(),
    //         ]);

    //         return redirect()->back()
    //             ->withInput()
    //             ->with('error', 'បញ្ហាក្នុងការរក្សាទុក: ' . $e->getMessage());
    //     }
    // }
    public function update(Request $request, $params, $id)
    {
        $ministryId = decode_params($params);
        $realId     = is_numeric($id) ? $id : decode_params($id);

        $validated = $request->validate([
            'cboProject'     => 'required|integer',
            'cboSubProject'  => 'nullable',
            'cboCategory'    => 'nullable',
            'cboSubCategory' => 'nullable',
            'cboDetail'      => 'nullable',
            'agency'         => 'required|integer',
            'date_release'   => 'required|date',

            'p_name'         => 'required|array|min:1',
            'p_name.*'       => 'required',

            'unit'           => 'required|array|min:1',
            'unit.*'         => 'required',

            'quantity'       => 'required|array|min:0',
            'quantity.*'     => 'required|numeric|min:0',

            'price'          => 'required|array|min:1',
            'price.*'        => 'required|numeric|min:0',

            'source'         => 'nullable|array',
            'p_year'         => 'nullable|array',

            'title'          => 'nullable|array',
            'title.*'        => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {

            /*
    |--------------------------------------------------------------------------
    | 1. Get Ministry
    |--------------------------------------------------------------------------
    */
            $ministry = Ministry::where('id', $ministryId)
                ->firstOrFail();

            /*
    |--------------------------------------------------------------------------
    | 2. Get Project
    |--------------------------------------------------------------------------
    */
            $project = Projects::where('id', $validated['cboProject'])
                ->firstOrFail();

            /*
    |--------------------------------------------------------------------------
    | 3. Get existing release
    |--------------------------------------------------------------------------
    */
            $release = MaterialRelease::where('id', $realId)
                ->where('ministry_id', $ministry->id)
                ->firstOrFail();

            /*
    |--------------------------------------------------------------------------
    | 4. Get form arrays
    |--------------------------------------------------------------------------
    */
            $names      = array_values($request->input('p_name', []));
            $units      = array_values($request->input('unit', []));
            $quantities = array_values($request->input('quantity', []));
            $prices     = array_values($request->input('price', []));
            $sources    = array_values($request->input('source', []));
            $pYears     = array_values($request->input('p_year', []));
            $titles     = array_values($request->input('title', []));

            /*
    |--------------------------------------------------------------------------
    | 5. Get Unit Types
    |--------------------------------------------------------------------------
    */
            $unitTypes = UnitType::all()->keyBy('id');

            /*
    |--------------------------------------------------------------------------
    | 6. Get ONLY the rows belonging to this release group
    |--------------------------------------------------------------------------
    |
    | IMPORTANT:
    | Don't use only project/date because another release may have
    | the same project and date.
    |
    */
            $existingItems = MaterialRelease::where('ministry_id', $ministry->id)
                ->where('project_id', $release->project_id)
                ->where('project_sub_id', $release->project_sub_id)
                ->where('agency_id', $release->agency_id)
                ->where('date_release', $release->date_release)
                ->orderBy('id')
                ->get();

            /*
    |--------------------------------------------------------------------------
    | 7. Restore OLD stock
    |--------------------------------------------------------------------------
    |
    | Use material_entry_id instead of p_name.
    |
    */
            foreach ($existingItems as $oldItem) {

                if ($oldItem->material_entry_id) {

                    $oldEntry = MaterialEntry::lockForUpdate()
                        ->find($oldItem->material_entry_id);

                    if ($oldEntry) {

                        $oldEntry->increment(
                            'qty',
                            (float) $oldItem->quantity_request
                        );

                        $oldEntry->update([
                            'total_price' =>
                            (float) $oldEntry->qty *
                                (float) $oldEntry->price
                        ]);
                    }
                }
            }

            /*
    |--------------------------------------------------------------------------
    | 8. Process NEW rows
    |--------------------------------------------------------------------------
    */
            foreach ($names as $index => $itemVal) {

                $itemStr = (string) $itemVal;

                $unitVal = $units[$index] ?? null;

                $unitName = isset($unitTypes[$unitVal])
                    ? $unitTypes[$unitVal]->name
                    : (string) $unitVal;

                $q = (float) ($quantities[$index] ?? 0);

                $p = (float) ($prices[$index] ?? 0);

                /*
        |--------------------------------------------------------------------------
        | Find MaterialEntry
        |--------------------------------------------------------------------------
        */
                $materialEntry = null;

                if (is_numeric($itemStr)) {

                    $materialEntry = MaterialEntry::lockForUpdate()
                        ->find((int) $itemStr);
                } else {

                    $materialEntry = MaterialEntry::lockForUpdate()
                        ->where('p_name', $itemStr)
                        ->first();
                }

                /*
        |--------------------------------------------------------------------------
        | MaterialEntry is required
        |--------------------------------------------------------------------------
        */
                if (!$materialEntry) {

                    throw new \Exception(
                        "រកមិនឃើញសម្ភារៈក្នុងស្តុក: {$itemStr}"
                    );
                }

                /*
        |--------------------------------------------------------------------------
        | Check stock
        |--------------------------------------------------------------------------
        */
                if ((float) $materialEntry->qty < $q) {

                    throw new \Exception(
                        "បរិមាណនៅក្នុងស្តុកមិនគ្រប់គ្រាន់: {$materialEntry->p_name}"
                            . " (នៅសល់ {$materialEntry->qty}, ត្រូវការ {$q})"
                    );
                }

                /*
        |--------------------------------------------------------------------------
        | Deduct NEW quantity
        |--------------------------------------------------------------------------
        */
                $materialEntry->decrement('qty', $q);

                /*
        |--------------------------------------------------------------------------
        | Recalculate MaterialEntry total
        |--------------------------------------------------------------------------
        */
                $materialEntry->update([
                    'total_price' =>
                    (float) $materialEntry->qty *
                        (float) $materialEntry->price
                ]);

                /*
        |--------------------------------------------------------------------------
        | Values
        |--------------------------------------------------------------------------
        */
                $pNameValue = $materialEntry->p_name;

                $titleValue = $titles[$index]
                    ?? $materialEntry->p_name;

                $projectSubId = $request->input('cboSubProject');

                /*
        |--------------------------------------------------------------------------
        | IMPORTANT:
        | Schema says project_sub_id is STRING
        |--------------------------------------------------------------------------
        */
                $projectSubId = $projectSubId !== null
                    ? (string) $projectSubId
                    : '';

                $categoryId = $request->filled('cboCategory')
                    ? $request->input('cboCategory')
                    : null;

                $categorySubId = $request->filled('cboSubCategory')
                    ? $request->input('cboSubCategory')
                    : null;

                $detailId = $request->filled('cboDetail')
                    ? $request->input('cboDetail')
                    : null;

                /*
        |--------------------------------------------------------------------------
        | Build payload according to migration
        |--------------------------------------------------------------------------
        */
                $payload = [

                    'ministry_id'      => $ministry->id,

                    'project_id'       => $project->id,

                    'project_sub_id'   => $projectSubId,

                    'category_id'      => $categoryId,

                    'category_sub_id'  => $categorySubId,

                    'detail'           => $detailId,

                    'agency_id'        => $request->input(
                        'agency',
                        $release->agency_id
                    ),


                    'material_entry_id' => $materialEntry->id,

                    'p_name'            => $pNameValue,

                    'p_year'            => $pYears[$index] ?? '',

                    'title'             => $titleValue,

                    'unit'              => $unitName ?? '',

                    'quantity_total'    => (int) $materialEntry->qty,

                    'quantity_request'  => $q,

                    'price'             => $p,

                    /*
            | Schema column is total_price
            */
                    'total_price'       => $q * $p,

                    'source'            => $sources[$index] ?? null,

                    'date_release'      => $request->input('date_release'),
                ];

                /*
        |--------------------------------------------------------------------------
        | Update existing row / create new row
        |--------------------------------------------------------------------------
        */
                if (isset($existingItems[$index])) {

                    $existingItems[$index]->update($payload);
                } else {

                    MaterialRelease::create($payload);
                }
            }

            /*
    |--------------------------------------------------------------------------
    | 9. Delete removed rows
    |--------------------------------------------------------------------------
    */
            if ($existingItems->count() > count($names)) {

                for (
                    $i = count($names);
                    $i < $existingItems->count();
                    $i++
                ) {

                    $existingItems[$i]->delete();
                }
            }

            /*
    |--------------------------------------------------------------------------
    | 10. Commit
    |--------------------------------------------------------------------------
    */
            DB::commit();

            return redirect()
                ->route('materialRelease.index', $params)
                ->with(
                    'success',
                    __('រក្សាទុកដោយជោគជ័យ')
                );
        } catch (\Exception $e) {

            DB::rollBack();

            Log::error(
                'MaterialRelease Update Error: ' . $e->getMessage(),
                [
                    'id'    => $id,
                    'trace' => $e->getTraceAsString(),
                ]
            );

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'បញ្ហាក្នុងការរក្សាទុក: ' .
                        $e->getMessage()
                );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($params, $id)
    {
        $ministryId = decode_params($params);
        $realId     = is_numeric($id) ? $id : decode_params($id);

        DB::beginTransaction();

        try {
            $ministry = Ministry::where('id', $ministryId)->firstOrFail();

            $release = MaterialRelease::where('id', $realId)
                ->where('ministry_id', $ministry->id)
                ->firstOrFail();

            // Dynamic calculation handles remaining stock automatically when release row is deleted
            $release->delete();

            DB::commit();

            return redirect()->route('materialRelease.index', $params)
                ->with('success', __('បានលុបដោយជោគជ័យ'));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('MaterialRelease Delete Error: ' . $e->getMessage(), [
                'id'    => $id,
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()
                ->with('error', 'បញ្ហាក្នុងការលុប: ' . $e->getMessage());
        }
    }

    public function export(Request $request, $params)
    {
        return view('errors.404');
    }

    public function importPreview(Request $request, $params)
    {
        set_time_limit(120);

        $validator = Validator::make($request->all(), [
            'file'         => 'required|file|mimes:xlsx,xls|max:10240',
            'cboProject'   => 'required|integer',
            'agency'       => 'required|integer',
            'date_release' => 'required|date',
            'title'        => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->route('materialRelease.index', $params)
                ->withErrors($validator)->withInput();
        }

        $id       = decode_params($params);
        $ministry = Ministry::where('id', $id)->firstOrFail();

        $project = Projects::where('id', (int) $request->input('cboProject'))
            ->where('ministry_id', $ministry->id)
            ->firstOrFail();

        $agency = Agency::where('id', (int) $request->input('agency'))
            ->where('ministry_id', $ministry->id)
            ->firstOrFail();

        $file = $request->file('file');
        if (!$file || !$file->isValid()) {
            return redirect()->route('materialRelease.index', $params)
                ->withErrors(['file' => 'Upload failed.'])->withInput();
        }

        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet       = $spreadsheet->getActiveSheet();
        $highestRow  = $sheet->getHighestRow();

        // Build merge lookup
        $mergeOrigin = [];
        foreach ($sheet->getMergeCells() as $range) {
            if (preg_match('/^([A-Z]+)(\d+):([A-Z]+)(\d+)$/', $range, $m)) {
                $startCol = Coordinate::columnIndexFromString($m[1]);
                $startRow = (int) $m[2];
                $endCol   = Coordinate::columnIndexFromString($m[3]);
                $endRow   = (int) $m[4];
                $origin   = $m[1] . $startRow;

                for ($rr = $startRow; $rr <= $endRow; $rr++) {
                    for ($cc = $startCol; $cc <= $endCol; $cc++) {
                        $coord = Coordinate::stringFromColumnIndex($cc) . $rr;
                        $mergeOrigin[$coord] = $origin;
                    }
                }
            }
        }

        // 1. Extract Excel stock/release number (cells + drawing XML + text boxes)
        $excelStockNo    = null;
        $excelStockLabel = null;
        $scannedHeader   = [];

        $highestColumnIndex = Coordinate::columnIndexFromString($sheet->getHighestColumn());
        $maxScanCol         = min($highestColumnIndex, 20);
        $maxScanRow         = min($highestRow, 35);

        $stockLabelPattern = '(លេខបញ្ចេញឃ្លាំង|លេខបញ្ចូលឃ្លាំង|លេខឃ្លាំង|ឃ្លាំង)';
        $stockCodePattern  = '([០-៩0-9]+\s*[\/\-]\s*[០-៩0-9]+)';
        $dateLikePattern   = '/[០-៩0-9]+\s*[\/\-]\s*[០-៩0-9]+\s*[\/\-]\s*[០-៩0-9]+/u';

        $cleanHeaderCell = function ($rawVal): string {
            if ($rawVal instanceof \PhpOffice\PhpSpreadsheet\RichText\RichText) {
                $rawVal = $rawVal->getPlainText();
            }
            $str = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}\x{00A0}]/u', '', (string) $rawVal);
            return $this->normalizeHeaderText($str);
        };

        $fallbackStockNo = null;
        $foundStockNo    = false;

        for ($r = 1; $r <= $maxScanRow && !$foundStockNo; $r++) {
            for ($c = 1; $c <= $maxScanCol; $c++) {
                $colLetter = Coordinate::stringFromColumnIndex($c);
                $coord     = "{$colLetter}{$r}";
                $source    = $mergeOrigin[$coord] ?? $coord;
                $val       = $cleanHeaderCell($sheet->getCell($source)->getCalculatedValue());

                if ($val === '') {
                    continue;
                }

                $scannedHeader[$coord] = $val;

                if (preg_match("/{$stockLabelPattern}/u", $val, $m)) {
                    $excelStockLabel = $m[1];

                    if (preg_match("/{$stockLabelPattern}\s*[:៖\-–—]?\s*{$stockCodePattern}/u", $val, $dm)) {
                        $excelStockNo = $this->normalizeOutlineText($dm[2]);
                        $foundStockNo = true;
                        break;
                    }

                    for ($nc = $c + 1; $nc <= min($c + 6, $maxScanCol); $nc++) {
                        $nCoord  = Coordinate::stringFromColumnIndex($nc) . $r;
                        $nSource = $mergeOrigin[$nCoord] ?? $nCoord;
                        $nVal    = $cleanHeaderCell($sheet->getCell($nSource)->getCalculatedValue());
                        if ($nVal !== '' && preg_match("/{$stockCodePattern}/u", $nVal, $nm)) {
                            $excelStockNo = $this->normalizeOutlineText($nm[1]);
                            $foundStockNo = true;
                            break 2;
                        }
                    }
                }

                if (
                    $fallbackStockNo === null
                    && !preg_match($dateLikePattern, $val)
                    && preg_match("/{$stockCodePattern}/u", $val, $fm)
                ) {
                    $fallbackStockNo = $this->normalizeOutlineText($fm[1]);
                }
            }
        }

        if ($excelStockNo === null && strtolower($file->getClientOriginalExtension()) === 'xlsx') {
            $excelStockNo = $this->extractStockNumberFromDrawingXml(
                $file->getPathname(),
                $stockCodePattern,
                $dateLikePattern
            ) ?? $this->extractStockNumberFromTextBoxes(
                $file->getPathname(),
                $stockLabelPattern,
                $stockCodePattern,
                $dateLikePattern
            );
        }

        if ($excelStockNo === null && $fallbackStockNo !== null) {
            $excelStockNo = $fallbackStockNo;
        }

        $projectStockNorm = $this->normalizeDigitsAndText((string) ($project->stock_number ?? ''));
        $excelStockNorm   = $excelStockNo !== null ? $this->normalizeDigitsAndText($excelStockNo) : '';

        if ($projectStockNorm === '') {
            return redirect()->route('materialRelease.index', $params)
                ->withErrors(['cboProject' => 'គម្រោងដែលបានជ្រើសរើសមិនមានលេខបញ្ចូលឃ្លាំង (stock_number) ទេ។'])
                ->withInput();
        }

        if ($excelStockNorm === '' || $excelStockNorm !== $projectStockNorm) {
            Log::warning('Release Excel stock number mismatch', [
                'project_stock_number' => $project->stock_number,
                'excel_stock_no'       => $excelStockNo,
                'scanned_header'       => $scannedHeader,
            ]);

            $label          = $excelStockLabel ?? 'លេខឃ្លាំង';
            $excelDisplay   = ($excelStockNo !== null && $excelStockNo !== '') ? $excelStockNo : 'មិនឃើញ';
            $projectDisplay = (string) ($project->stock_number ?? '');

            return redirect()->route('materialRelease.index', $params)
                ->withErrors([
                    'file' => "{$label} មិនត្រូវគ្នា (Excel: '{$excelDisplay}' ≠ Project: '{$projectDisplay}')",
                ])
                ->withInput();
        }

        // 2. Scope entries & releases to matching stock_number via Projects
        $relatedProjectIds = Projects::where('ministry_id', $ministry->id)
            ->whereNull('deleted_at')
            ->get()
            ->filter(fn($p) => $this->normalizeDigitsAndText((string) ($p->stock_number ?? '')) === $projectStockNorm)
            ->pluck('id')
            ->all();

        $entries = MaterialEntry::where('ministry_id', $ministry->id)
            ->whereIn('project_id', $relatedProjectIds)
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->get();

        if ($entries->isEmpty()) {
            $entries = MaterialEntry::where('ministry_id', $ministry->id)
                ->where('project_id', $project->id)
                ->whereNull('deleted_at')
                ->orderBy('id')
                ->get();
        }

        $entriesByName = $entries->groupBy(fn($e) => $this->normalizeProductNameKey($e->p_name));

        $releasedRows = MaterialRelease::where('ministry_id', $ministry->id)
            ->whereIn('project_id', $relatedProjectIds)
            ->select('material_entry_id', 'p_name', 'quantity_request')
            ->get();

        $releasedByEntryId = [];
        foreach ($releasedRows as $rel) {
            if (!empty($rel->material_entry_id)) {
                $eid = (int) $rel->material_entry_id;
                $releasedByEntryId[$eid] = ($releasedByEntryId[$eid] ?? 0.0) + (float) $rel->quantity_request;
            }
        }

        // 3. Locate table header row
        $startRow = 18;
        for ($r = 1; $r <= min(60, $highestRow); $r++) {
            $aVal = trim((string) $sheet->getCell("A{$r}")->getCalculatedValue());
            $bVal = trim((string) $sheet->getCell("B{$r}")->getCalculatedValue());
            if (str_contains($aVal, 'ល.រ') || str_contains($bVal, 'រាយមុខទំនិញ')) {
                $startRow = $r + 2;
                break;
            }
        }

        $mergedHeaderRows = [];
        foreach ($sheet->getMergeCells() as $range) {
            if (preg_match('/^([A-Z]+)(\d+):([A-Z]+)(\d+)$/', $range, $m) && $m[1] === $m[2]) {
                $mergedHeaderRows[(int) $m[1]] = true;
            }
        }

        $previewRows       = [];
        $importErrors      = [];
        $batchRequestedMap = [];

        for ($r = $startRow; $r <= $highestRow; $r++) {
            $colA = $this->normalizeHeaderText($sheet->getCell("A{$r}")->getCalculatedValue());
            $colB = $this->normalizeHeaderText($sheet->getCell("B{$r}")->getCalculatedValue());

            if ($colB === '' || str_contains($colA, 'សរុប') || str_contains($colB, 'សរុប')) {
                continue;
            }

            $colBNormDigits = $this->normalizeDigitsAndText($colB);
            if ($colA === '' && preg_match('/^\d+$/', $colBNormDigits)) {
                continue;
            }

            $unitName  = trim((string) $sheet->getCell("C{$r}")->getCalculatedValue());
            $qtyRaw    = $sheet->getCell("D{$r}")->getCalculatedValue();
            $priceRaw  = $sheet->getCell("E{$r}")->getCalculatedValue();
            $qtyTrim   = $qtyRaw === null ? '' : trim((string) $qtyRaw);
            $priceTrim = $priceRaw === null ? '' : trim((string) $priceRaw);

            if (isset($mergedHeaderRows[$r]) || ($unitName === '' && $qtyTrim === '' && $priceTrim === '')) {
                continue;
            }

            $qtyClean   = str_replace(',', '', $qtyTrim);
            $priceClean = str_replace(',', '', $priceTrim);
            $qty        = ($qtyClean !== '' && is_numeric($qtyClean)) ? (float) $qtyClean : -1.0;
            $price      = ($priceClean !== '' && is_numeric($priceClean)) ? (float) $priceClean : 0.0;

            $nameKey    = $this->normalizeProductNameKey($colB);
            $candidates = $entriesByName->get($nameKey, collect());

            if ($candidates->isEmpty()) {
                $candidates = $this->findFallbackEntries($entries, $colB);
            }

            // Prefer exact remaining == $qty, then remaining >= $qty, then highest remaining
            $entry = $candidates
                ->sort(function ($a, $b) use ($qty, $releasedByEntryId, $batchRequestedMap) {
                    $remA = (float) $a->qty - (float) ($releasedByEntryId[$a->id] ?? 0.0) - (float) ($batchRequestedMap[$a->id] ?? 0.0);
                    $remB = (float) $b->qty - (float) ($releasedByEntryId[$b->id] ?? 0.0) - (float) ($batchRequestedMap[$b->id] ?? 0.0);

                    $tierA = ($qty > 0 && abs($remA - $qty) < 1e-6) ? 0 : (($qty > 0 && $remA >= $qty) ? 1 : 2);
                    $tierB = ($qty > 0 && abs($remB - $qty) < 1e-6) ? 0 : (($qty > 0 && $remB >= $qty) ? 1 : 2);

                    if ($tierA !== $tierB) {
                        return $tierA <=> $tierB;
                    }

                    return $remB <=> $remA;
                })
                ->first();

            $rowError  = null;
            $remaining = 0.0;

            if (!$entry) {
                $rowError = "រកមិនឃើញសម្ភារៈ '{$colB}' ក្នុងលេខបញ្ចូលឃ្លាំង '{$project->stock_number}'";
                Log::info('Release import unmatched item', [
                    'row'          => $r,
                    'raw_name'     => $colB,
                    'norm_key'     => $nameKey,
                    'stock_number' => $project->stock_number,
                ]);
                $importErrors[] = "Row {$r}: {$rowError}";
            } elseif ($qty <= 0 || $price < 0) {
                $rowError = 'ចំនួន ឬតម្លៃមិនត្រឹមត្រូវ';
                $importErrors[] = "Row {$r}: {$rowError}";
            } else {
                // Per-entry total & remaining (not summed across duplicate rows)
                $entryStockQty   = (float) $entry->qty;
                $alreadyReleased = (float) ($releasedByEntryId[$entry->id] ?? 0.0);
                $batchPrev       = (float) ($batchRequestedMap[$entry->id] ?? 0.0);
                $remaining       = $entryStockQty - $alreadyReleased - $batchPrev;

                $batchRequestedMap[$entry->id] = $batchPrev + $qty;
            }

            $resolvedPrice = $entry ? (float) $entry->price : $price;
            $safeQty       = max(0.0, $qty);

            $previewRows[] = [
                'excel_row'         => $r,
                'material_entry_id' => $entry?->id,
                'project_id'        => $entry?->project_id ?? $project->id,
                'stock_number'      => $project->stock_number,
                'p_name'            => $entry?->p_name ?? $colB,
                'excel_p_name'      => $colB,
                'unit'              => $unitName !== '' ? $unitName : ($entry?->unit ?? ''),
                'stock_qty'         => $entry ? (float) $entry->qty : 0.0,
                'remaining_qty'     => $remaining,
                'quantity_request'  => $safeQty,
                'price'             => $resolvedPrice,
                'total_price'       => $safeQty * $resolvedPrice,
                'source'            => $this->nullIfBlank($sheet->getCell("G{$r}")->getCalculatedValue()) ?? $entry?->source,
                'p_year'            => $this->nullIfBlank($sheet->getCell("H{$r}")->getCalculatedValue()) ?? ($entry?->p_year ?? ''),
                'error'             => $rowError,
            ];
        }

        $dateRelease = Carbon::parse($request->input('date_release'))->format('Y-m-d');
        $title       = (string) $request->input('title', '');
        $sessionKey  = 'material_release_import_preview_' . $ministry->id . '_' . auth()->id();

        session([$sessionKey => [
            'project_id'        => $project->id,
            'stock_number'      => $project->stock_number,
            'stock_number_norm' => $projectStockNorm,
            'agency_id'         => $agency->id,
            'date_release'      => $dateRelease,
            'title'             => $title,
            'rows'              => $previewRows,
        ]]);

        return view('material::materialRelease.import_preview', [
            'params'           => $params,
            'ministry'         => $ministry,
            'project'          => $project,
            'agency'           => $agency,
            'agencyId'         => $agency->id,
            'dateRelease'      => $dateRelease,
            'title'            => $title,
            'previewRows'      => $previewRows,
            'importErrors'     => $importErrors,
            'availableEntries' => $entries,
        ]);
    }

    public function importConfirm(Request $request, $params)
    {
        set_time_limit(120);

        $id       = decode_params($params);
        $ministry = Ministry::where('id', $id)->firstOrFail();

        $sessionKey  = 'material_release_import_preview_' . $ministry->id . '_' . auth()->id();
        $sessionData = session($sessionKey, []);
        $rows        = $sessionData['rows'] ?? [];

        if (empty($rows)) {
            flash()->translate('en')->option('timeout', 2500)
                ->error('No preview data found. Please upload again.', 'បញ្ហា')->flash();
            return redirect()->route('materialRelease.index', $params);
        }

        $validated = $request->validate([
            'rows'                     => ['nullable', 'array'],
            'rows.*.selected'          => ['nullable'],
            'rows.*.material_entry_id' => ['nullable', 'integer'],
            'rows.*.quantity_request'  => ['nullable', 'numeric', 'min:0'],
        ]);

        $overrides    = $validated['rows'] ?? $request->input('rows', []);
        $hasOverrides = is_array($overrides) && !empty($overrides);

        DB::beginTransaction();

        try {
            $project = Projects::where('id', (int) ($sessionData['project_id'] ?? 0))
                ->where('ministry_id', $ministry->id)
                ->lockForUpdate()
                ->firstOrFail();

            $expectedStockNorm = (string) ($sessionData['stock_number_norm']
                ?? $this->normalizeDigitsAndText((string) ($sessionData['stock_number'] ?? '')));
            $actualStockNorm   = $this->normalizeDigitsAndText((string) ($project->stock_number ?? ''));

            if ($expectedStockNorm === '' || $actualStockNorm !== $expectedStockNorm) {
                throw new \Exception("Stock number mismatch on confirm (Expected: '{$sessionData['stock_number']}' ≠ Project: '{$project->stock_number}')");
            }

            $relatedProjectIds = Projects::where('ministry_id', $ministry->id)
                ->whereNull('deleted_at')
                ->get()
                ->filter(fn($p) => $this->normalizeDigitsAndText((string) ($p->stock_number ?? '')) === $expectedStockNorm)
                ->pluck('id')
                ->all();

            $entries = MaterialEntry::where('ministry_id', $ministry->id)
                ->whereIn('project_id', $relatedProjectIds)
                ->whereNull('deleted_at')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $entriesById   = $entries->keyBy('id');
            $entriesByName = $entries->groupBy(fn($e) => $this->normalizeProductNameKey($e->p_name));

            $releasedRows = MaterialRelease::where('ministry_id', $ministry->id)
                ->whereIn('project_id', $relatedProjectIds)
                ->select('material_entry_id', 'p_name', 'quantity_request')
                ->get();

            $alreadyReleasedByKey     = [];
            $alreadyReleasedByEntryId = [];

            foreach ($releasedRows as $rel) {
                $qtyRel = (float) $rel->quantity_request;
                $k      = $this->normalizeProductNameKey($rel->p_name);
                $alreadyReleasedByKey[$k] = ($alreadyReleasedByKey[$k] ?? 0.0) + $qtyRel;

                if (!empty($rel->material_entry_id)) {
                    $eid = (int) $rel->material_entry_id;
                    $alreadyReleasedByEntryId[$eid] = ($alreadyReleasedByEntryId[$eid] ?? 0.0) + $qtyRel;
                }
            }

            $touchedEntries       = [];
            $batchReleasedByEntry = [];
            $saved                = 0;

            foreach ($rows as $i => $row) {
                $override = $overrides[$i] ?? null;

                if ($hasOverrides && empty($override['selected'])) {
                    continue;
                }

                if (!empty($row['stock_number'])) {
                    $rowStockNorm = $this->normalizeDigitsAndText((string) $row['stock_number']);
                    if ($rowStockNorm !== $expectedStockNorm) {
                        throw new \Exception("Row {$row['excel_row']}: stock_number does not match '{$project->stock_number}'.");
                    }
                }

                $qty = (isset($override['quantity_request']) && $override['quantity_request'] !== '' && is_numeric($override['quantity_request']))
                    ? (float) $override['quantity_request']
                    : (float) ($row['quantity_request'] ?? 0);

                if ($qty <= 0) {
                    continue;
                }

                $hasManualOverride = !empty($override['material_entry_id']);
                $requestedEntryId  = $hasManualOverride
                    ? (int) $override['material_entry_id']
                    : (int) ($row['material_entry_id'] ?? 0);

                // Build allocation slices: [entry, sliceQty]
                $allocations = [];

                if ($hasManualOverride) {
                    $entry = $entriesById->get($requestedEntryId);
                    if (!$entry) {
                        throw new \Exception("មិនអាចរកឃើញសម្ភារៈ '{$row['p_name']}' ក្នុងលេខបញ្ចូលឃ្លាំង '{$project->stock_number}' ទេ!");
                    }
                    $allocations[] = [$entry, $qty];
                } else {
                    $nameKey    = $this->normalizeProductNameKey($row['p_name'] ?? ($row['excel_p_name'] ?? ''));
                    $candidates = $entriesByName->get($nameKey, collect());

                    if ($candidates->isEmpty() && !empty($row['excel_p_name'])) {
                        $candidates = $this->findFallbackEntries($entries, (string) $row['excel_p_name']);
                    }

                    if ($candidates->isEmpty() && $requestedEntryId > 0 && $entriesById->has($requestedEntryId)) {
                        $candidates = collect([$entriesById->get($requestedEntryId)]);
                    }

                    if ($candidates->isEmpty()) {
                        throw new \Exception("មិនអាចរកឃើញសម្ភារៈ '{$row['p_name']}' ក្នុងលេខបញ្ចូលឃ្លាំង '{$project->stock_number}' ទេ!");
                    }

                    $remainingCalc = fn($cand) => (float) $cand->qty
                        - (float) ($alreadyReleasedByEntryId[$cand->id] ?? 0.0)
                        - (float) ($batchReleasedByEntry[$cand->id] ?? 0.0);

                    // 1. Exact remaining-stock match first
                    $exact = $candidates->first(fn($cand) => abs($remainingCalc($cand) - $qty) < 1e-6);
                    if ($exact) {
                        $allocations[] = [$exact, $qty];
                    } else {
                        // 2. Single entry that can cover the full request
                        $singleCover = $candidates
                            ->filter(fn($cand) => $remainingCalc($cand) + 1e-6 >= $qty)
                            ->sortBy(fn($cand) => $remainingCalc($cand))
                            ->first();

                        if ($singleCover) {
                            $allocations[] = [$singleCover, $qty];
                        } else {
                            // 3. Split across candidates in remaining-stock descending order
                            $ordered = $candidates->sortByDesc(fn($cand) => $remainingCalc($cand))->values();
                            $left    = $qty;

                            foreach ($ordered as $cand) {
                                if ($left <= 1e-6) {
                                    break;
                                }
                                $avail = max(0.0, $remainingCalc($cand));
                                if ($avail <= 1e-6) {
                                    continue;
                                }
                                $take = min($avail, $left);
                                $allocations[] = [$cand, $take];
                                $left -= $take;
                            }

                            if ($left > 1e-6) {
                                $fallbackEntry = $ordered->first();
                                $allocations[] = [$fallbackEntry, $left];
                            }
                        }
                    }
                }

                foreach ($allocations as [$entry, $sliceQty]) {
                    $stockQty        = (float) $entry->qty;
                    $alreadyReleased = (float) ($alreadyReleasedByEntryId[$entry->id] ?? 0.0);
                    $batchReleased   = (float) ($batchReleasedByEntry[$entry->id] ?? 0.0);
                    $remaining       = $stockQty - $alreadyReleased - $batchReleased;

                    if ($sliceQty > $remaining + 1e-6) {
                        Log::warning('Material release import exceeded remaining stock (allowed)', [
                            'entry_id'         => $entry->id,
                            'p_name'           => $entry->p_name,
                            'stock_qty'        => $stockQty,
                            'already_released' => $alreadyReleased,
                            'batch_released'   => $batchReleased,
                            'remaining'        => $remaining,
                            'requested_qty'    => $sliceQty,
                        ]);
                    }

                    $price = (float) $entry->price;

                    MaterialRelease::create([
                        'ministry_id'       => $ministry->id,
                        'project_id'        => $entry->project_id,
                        'material_entry_id' => $entry->id,
                        'project_sub_id'    => $entry->project_sub_id ?? 0,
                        'detail'            => $entry->detail,
                        'agency_id'         => (int) $sessionData['agency_id'],
                        'p_name'            => $entry->p_name,
                        'p_year'            => $this->nullIfBlank($row['p_year'] ?? null) ?? ($entry->p_year ?? ''),
                        'title'             => $sessionData['title'] ?? '',
                        'unit'              => $this->nullIfBlank($row['unit'] ?? null) ?? $entry->unit,
                        'quantity_total'    => $stockQty,
                        'quantity_request'  => $sliceQty,
                        'price'             => $price,
                        'total_price'       => $sliceQty * $price,
                        'source'            => $this->nullIfBlank($row['source'] ?? null) ?? $entry->source,
                        'refer'             => $project->refer ?? null,
                        'date_release'      => $sessionData['date_release'],
                    ]);

                    $batchReleasedByEntry[$entry->id]     = $batchReleased + $sliceQty;
                    $alreadyReleasedByEntryId[$entry->id] = $alreadyReleased + $sliceQty;

                    $nameKey = $this->normalizeProductNameKey($entry->p_name);
                    $alreadyReleasedByKey[$nameKey] = ($alreadyReleasedByKey[$nameKey] ?? 0.0) + $sliceQty;

                    $touchedEntries[$entry->id] = $entry;
                    $saved++;
                }
            }

            if ($saved === 0) {
                throw new \Exception('គ្មានជួរណាមួយត្រូវបានជ្រើសរើស ឬត្រឹមត្រូវសម្រាប់រក្សាទុកទេ។');
            }

            $touchedLedgerKeys = [];
            $ledgerWarnings    = 0;

            foreach ($touchedEntries as $entry) {
                $ledgerKey = $entry->project_id . '|' . $this->normalizeProductNameKey($entry->p_name);
                if (isset($touchedLedgerKeys[$ledgerKey])) {
                    continue;
                }
                $touchedLedgerKeys[$ledgerKey] = true;

                try {
                    $this->recalculateLedger($ministry->id, $entry->project_id, $entry->p_name);
                } catch (\Throwable $ledgerEx) {
                    $ledgerWarnings++;
                    Log::warning('recalculateLedger failed during release import (allowed)', [
                        'ministry_id'  => $ministry->id,
                        'project_id'   => $entry->project_id,
                        'entry_id'     => $entry->id,
                        'p_name'       => $entry->p_name,
                        'stock_number' => $project->stock_number,
                        'error'        => $ledgerEx->getMessage(),
                    ]);
                }
            }

            DB::commit();
            session()->forget($sessionKey);

            $msg = "Imported {$saved} release items.";
            if ($ledgerWarnings > 0) {
                $msg .= " ({$ledgerWarnings} ledger warning(s) logged — check laravel.log)";
            }

            flash()->translate('en')->option('timeout', 3000)
                ->success('success_msg', $msg)->flash();

            return redirect()->route('materialRelease.index', $params);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Material Release Import Confirm Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            flash()->translate('en')->option('timeout', 4000)
                ->error('បញ្ហាក្នុងការរក្សាទុក: ' . $e->getMessage(), 'បញ្ហា')->flash();

            if (\Illuminate\Support\Facades\Route::has('materialRelease.importPreview')) {
                return redirect()->route('materialRelease.importPreview', $params)->withInput();
            }

            return redirect()->route('materialRelease.index', $params);
        }
    }
    private function extractStockNumberFromDrawingXml(string $filePath, string $stockCodePattern, string $dateLikePattern): ?string
    {
        if (!class_exists(\ZipArchive::class)) {
            return null;
        }

        $zip = new \ZipArchive();
        if ($zip->open($filePath) !== true) {
            return null;
        }

        try {
            $drawingFiles = [];
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = $zip->getNameIndex($i);
                if (preg_match('#^xl/drawings/drawing\d+\.xml$#i', $name)) {
                    $drawingFiles[] = $name;
                }
            }
            sort($drawingFiles);

            foreach ($drawingFiles as $name) {
                $xmlContent = $zip->getFromName($name);
                if ($xmlContent === false || $xmlContent === '') {
                    continue;
                }

                $dom = new \DOMDocument();
                $prevUseErrors = libxml_use_internal_errors(true);
                $loaded = $dom->loadXML($xmlContent);
                libxml_clear_errors();
                libxml_use_internal_errors($prevUseErrors);

                if (!$loaded) {
                    continue;
                }

                $xpath = new \DOMXPath($dom);
                $xpath->registerNamespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main');

                $paragraphs = $xpath->query('//a:p');
                $candidates = [];

                if ($paragraphs !== false) {
                    foreach ($paragraphs as $p) {
                        $runs = $xpath->query('.//a:t', $p);
                        if ($runs === false || $runs->length === 0) {
                            continue;
                        }

                        $line = '';
                        foreach ($runs as $t) {
                            $line .= $t->nodeValue;
                        }

                        $clean = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}\x{00A0}]/u', '', $line);
                        $clean = $this->normalizeHeaderText($clean);
                        if ($clean === '') {
                            continue;
                        }

                        if (
                            preg_match('/(លេខបញ្ចេញឃ្លាំង|លេខបញ្ចូលឃ្លាំង|លេខឃ្លាំង|ឃ្លាំង)/u', $clean)
                            && preg_match("/{$stockCodePattern}/u", $clean, $m)
                        ) {
                            return $this->normalizeOutlineText($m[1]);
                        }

                        if (!preg_match($dateLikePattern, $clean) && preg_match("/{$stockCodePattern}/u", $clean, $m)) {
                            $candidates[] = $this->normalizeOutlineText($m[1]);
                        }
                    }
                }

                if (!empty($candidates)) {
                    return $candidates[0];
                }
            }
        } finally {
            $zip->close();
        }

        return null;
    }

    private function extractStockNumberFromTextBoxes(
        string $filePath,
        string $stockLabelPattern,
        string $stockCodePattern,
        string $dateLikePattern
    ): ?string {
        if (!class_exists(\ZipArchive::class)) {
            return null;
        }

        $zip = new \ZipArchive();
        if ($zip->open($filePath) !== true) {
            return null;
        }

        $texts = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            if (!preg_match('#^xl/(drawings/drawing\d+\.xml|vmlDrawing\d+\.vml)$#i', $name)) {
                continue;
            }

            $xml = $zip->getFromIndex($i);
            if ($xml === false || $xml === '') {
                continue;
            }

            if (preg_match_all('/<a:t[^>]*>(.*?)<\/a:t>/us', $xml, $matches)) {
                foreach ($matches[1] as $raw) {
                    $clean = trim(html_entity_decode(strip_tags($raw), ENT_QUOTES | ENT_XML1, 'UTF-8'));
                    if ($clean !== '') {
                        $texts[] = $clean;
                    }
                }
            }

            if (preg_match_all('/<(?:v:textbox|txBox)[^>]*>(.*?)<\/(?:v:textbox|txBox)>/us', $xml, $vMatches)) {
                foreach ($vMatches[1] as $raw) {
                    $clean = trim(html_entity_decode(strip_tags($raw), ENT_QUOTES | ENT_XML1, 'UTF-8'));
                    if ($clean !== '') {
                        $texts[] = $clean;
                    }
                }
            }
        }
        $zip->close();

        $joined = implode(' ', $texts);
        $joined = $this->normalizeHeaderText($joined);
        if ($joined === '') {
            return null;
        }

        if (preg_match("/{$stockLabelPattern}\s*[:៖\-–—]?\s*{$stockCodePattern}/u", $joined, $m)) {
            return $this->normalizeOutlineText($m[2]);
        }

        if (preg_match_all("/{$stockCodePattern}/u", $joined, $all)) {
            foreach ($all[1] as $candidate) {
                if (!preg_match($dateLikePattern, $candidate)) {
                    return $this->normalizeOutlineText($candidate);
                }
            }
        }

        return null;
    }



    private function nullIfBlank($value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = $this->normalizeHeaderText($value);
        if ($trimmed === '' || str_starts_with($trimmed, '#')) {
            return null;
        }

        return $trimmed;
    }

    private function normalizeHeaderText($value): string
    {
        if ($value === null) {
            return '';
        }

        if ($value instanceof \PhpOffice\PhpSpreadsheet\RichText\RichText) {
            $value = $value->getPlainText();
        }

        $text = (string) $value;
        $text = str_replace(["\r\n", "\r", "\n", "\xC2\xA0"], ' ', $text);
        $text = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}]/u', '', $text) ?? $text;
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;

        return trim($text);
    }

    private function normalizeOutlineText($value): string
    {
        $text = $this->normalizeHeaderText($value);
        $text = preg_replace('/\s*([.:៖])\s*/u', '$1', $text) ?? $text;

        return trim($text);
    }

    private function normalizeDigitsAndText(string $value): string
    {
        $khmerToAscii = [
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

        $normalized = strtr($value, $khmerToAscii);
        $normalized = $this->normalizeOutlineText($normalized);
        $normalized = preg_replace('/\s*\/\s*/u', '/', $normalized) ?? $normalized;

        return mb_strtolower(trim($normalized), 'UTF-8');
    }
    private function normalizeProductNameKey($value): string
    {
        if ($value instanceof \PhpOffice\PhpSpreadsheet\RichText\RichText) {
            $value = $value->getPlainText();
        }

        $text = $this->normalizeDigitsAndText((string) $value);
        $text = preg_replace('/[×✕✖]/u', 'x', $text) ?? $text;
        $text = preg_replace('/(\d)\s*[xX]\s*(\d)/u', '$1x$2', $text) ?? $text;
        $text = preg_replace('/\s*\/\s*/u', '/', $text) ?? $text;
        $text = preg_replace('/[\(\[\{]\s*/u', ' (', $text) ?? $text;
        $text = preg_replace('/\s*[\)\]\}]/u', ') ', $text) ?? $text;
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;

        return trim($text);
    }

    private function findFallbackEntries($entries, string $rawName)
    {
        $needle = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $this->normalizeProductNameKey($rawName));
        $needle = trim((string) $needle);
        if ($needle === '') {
            return collect();
        }

        $scored = [];
        foreach ($entries as $entry) {
            $haystack = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $this->normalizeProductNameKey($entry->p_name));
            $haystack = trim((string) $haystack);
            if ($haystack === '') {
                continue;
            }

            similar_text($needle, $haystack, $pct);
            if ($pct >= 88.0) {
                $scored[] = ['pct' => $pct, 'entry' => $entry];
            }
        }

        usort($scored, fn($a, $b) => $b['pct'] <=> $a['pct']);
        return collect(array_map(fn($item) => $item['entry'], array_slice($scored, 0, 3)));
    }
}
