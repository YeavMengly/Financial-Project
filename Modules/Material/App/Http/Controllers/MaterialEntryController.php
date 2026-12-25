<?php

namespace Modules\Material\App\Http\Controllers;

use App\DataTables\Material\InitialMaterialEntryDataTable;
use App\DataTables\Material\MaterialEntryDataTable;
use App\Exports\Material\MaterialEntriesExport;
use App\Http\Controllers\Controller;
use App\Models\Content\AccountSub;
use App\Models\Content\Agency;
use App\Models\Content\Cluster;
use App\Models\Content\Ministry;
use App\Models\Content\Program;
use App\Models\Content\ProgramSub;
use App\Models\Material\MaterialEntry;
use App\Models\Material\Projects;
use App\Models\UnitType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Validator;


class MaterialEntryController extends Controller
{

    public function getIndex(InitialMaterialEntryDataTable $dataTable)
    {
        // return view('maintenance.maintenance');
        return $dataTable->render('material::materialEntry.initialMaterialEntry.index');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(MaterialEntryDataTable $dataTable, $params)
    {
        $id   = decode_params($params);
        $ministry = Ministry::where('id', $id)->first();
        $agency = Agency::where('ministry_id', $ministry->id)->get();
        $unitType = UnitType::all();
        $materialEntry = MaterialEntry::where('ministry_id', $ministry->id)
            ->where('project_id', '!=', null)
            ->whereNull('deleted_at')
            ->select('p_name')
            ->distinct('project_id')
            ->get();
        $projectsQuery = Projects::where('ministry_id', $ministry->id)
            ->whereNull('deleted_at')
            ->get();

        $project      = $projectsQuery->unique('stock_number');
        $companies     = $projectsQuery->unique('company_name');
        $userEntries   = $projectsQuery->unique('user_entry');
        $sources       = $projectsQuery->unique('source');

        $program = Program::where('ministry_id', $ministry->id)->get();
        $programSub = ProgramSub::where('ministry_id', $ministry->id)->get();
        $accountSub = AccountSub::where('ministry_id', $ministry->id)->get();
        $cluster = Cluster::where('ministry_id', $ministry->id)->get();
        return $dataTable->render('material::materialEntry.index', [
            'params' => $params,
            'ministry' => $ministry,
            'agency' => $agency,
            'materialEntry' => $materialEntry,
            'project' => $project,
            'companies' => $companies,
            'userEntries' => $userEntries,
            'sources' => $sources,
            'program' => $program,
            'programSub' => $programSub,
            'accountSub' => $accountSub,
            'cluster' => $cluster,
            'unitType' => $unitType,
        ]);
    }

    public function getByProjectId(Request $request)
    {
        try {
            $projectId = $request->input('project_id');

            if (empty($projectId)) {
                return response()->json([]);
            }
            // Get selected project
            $selectedProject = Projects::find($projectId);

            if (!$selectedProject || empty($selectedProject->stock_number)) {
                return response()->json([]);
            }
            // Get projects with same stock number
            $subProjects = Projects::query()
                ->where('stock_number', $selectedProject->stock_number)
                ->get();
            // Filter out empty sub_project entries safely
            $subProjects = $subProjects->filter(function ($item) {
                return !empty(trim((string)$item->sub_project));
            });
            // Group by trimmed sub_project text
            $uniqueSubProjects = $subProjects->groupBy(function ($item) {
                return trim((string)$item->sub_project);
            });

            $data = $uniqueSubProjects->map(function ($items, $subProjectName) {
                $firstItem = $items->first();

                // Safely fetch related program numbers if IDs exist
                $programNo    = !empty($firstItem->program_id) ? (Program::find($firstItem->program_id)->no ?? '') : '';
                $programSubNo = !empty($firstItem->program_sub_id) ? (ProgramSub::find($firstItem->program_sub_id)->no ?? '') : '';
                $clusterNo    = !empty($firstItem->cluster_id) ? (Cluster::find($firstItem->cluster_id)->no ?? '') : '';
                $accountSubNo = !empty($firstItem->account_sub_id) ? (AccountSub::find($firstItem->account_sub_id)->no ?? $firstItem->account_sub_id) : '';

                // Build dynamic text label
                $labelParts = [$subProjectName];
                if (!empty($accountSubNo))  $labelParts[] = 'អនុគណនី ' . $accountSubNo;
                if (!empty($programNo))     $labelParts[] = 'កម្មវិធីទី ' . $programNo;
                if (!empty($programSubNo))  $labelParts[] = 'អនុកម្មវិធីទី ' . $programSubNo;
                if (!empty($clusterNo))     $labelParts[] = 'ចង្កោម ' . $clusterNo;

                $label = implode(' - ', array_filter($labelParts));

                // Build Hierarchical Tree and collect flat options for unskipping support
                $hierarchy     = [];
                $categories    = [];
                $subCategories = [];
                $details       = [];

                foreach ($items as $item) {
                    $cat    = (string) trim((string) ($item->category ?? ''));
                    $subCat = (string) trim((string) ($item->sub_category ?? ''));
                    $detail = (string) trim((string) ($item->detail ?? ''));

                    // Fallbacks for blank database records
                    $cat    = $cat !== '' ? $cat : 'មិនមានទិន្នន័យ';
                    $subCat = $subCat !== '' ? $subCat : 'មិនមានទិន្នន័យ';

                    if (!isset($hierarchy[$cat])) {
                        $hierarchy[$cat] = [];
                    }
                    if (!isset($hierarchy[$cat][$subCat])) {
                        $hierarchy[$cat][$subCat] = [];
                    }
                    if ($detail !== '' && !in_array($detail, $hierarchy[$cat][$subCat])) {
                        $hierarchy[$cat][$subCat][] = $detail;
                    }

                    // Collect unique flat list values for unskip drop functionality
                    if ($cat !== '' && !in_array($cat, $categories)) {
                        $categories[] = $cat;
                    }
                    if ($subCat !== '' && !in_array($subCat, $subCategories)) {
                        $subCategories[] = $subCat;
                    }
                    if ($detail !== '' && !in_array($detail, $details)) {
                        $details[] = $detail;
                    }
                }

                return [
                    'value'          => (string) $firstItem->id,
                    'label'          => preg_replace('/\s+/', ' ', $label),
                    'program_id'     => (string) ($firstItem->program_id ?? ''),
                    'program_sub_id' => (string) ($firstItem->program_sub_id ?? ''),
                    'cluster_id'     => (string) ($firstItem->cluster_id ?? ''),
                    'account_sub_id' => (string) ($firstItem->account_sub_id ?? ''),
                    'category'       => $categories[0] ?? '', // Primary fallback for single select
                    'sub_category'   => $subCategories[0] ?? '',
                    'detail'         => $details[0] ?? '',
                    'hierarchy'      => $hierarchy,
                    'categories'     => $categories,
                    'sub_categories' => $subCategories,
                    'details'        => $details,
                ];
            });

            return response()->json($data->values());
        } catch (\Throwable $e) {
            Log::error('getByProjectId Error', [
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
    /**
     * Show the form for creating a new resource.
     */
    public function create($params)
    {
        $id       = decode_params($params);
        $ministry = Ministry::where('id', $id)->firstOrFail();
        $unitType = UnitType::all();

        // Deduplicate projects and force strictly ASCENDING order by stock_number or id
        $project  = Projects::where('ministry_id', $ministry->id)
            ->whereNull('deleted_at')
            ->orderBy('stock_number', 'asc')
            ->get()
            ->unique('stock_number')
            ->sortBy(function ($item) {
                return $item->stock_number;
            })
            ->values();

        $program    = Program::where('ministry_id', $ministry->id)->orderBy('id', 'asc')->get();
        $programSub = ProgramSub::where('ministry_id', $ministry->id)->orderBy('id', 'asc')->get();
        $accountSub = AccountSub::where('ministry_id', $ministry->id)->orderBy('no', 'asc')->get();
        $cluster    = Cluster::where('ministry_id', $ministry->id)->orderBy('id', 'asc')->get();

        return view('material::materialEntry.create', [
            'params'     => $params,
            'unitType'   => $unitType,
            'ministry'   => $ministry,
            'project'    => $project,
            'program'    => $program,
            'programSub' => $programSub,
            'accountSub' => $accountSub,
            'cluster'    => $cluster,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $params)
    {
        $validated = $request->validate([
            'cboProject'       => 'required',
            'cboSubProject'    => 'sometimes|nullable',
            'cboCategory'      => 'nullable',
            'cboSubCategory'   => 'nullable',
            'cboDetail'        => 'nullable',
            'sub_pro'          => 'nullable|array',
            'accountSub'       => 'nullable|array',
            'program'          => 'nullable|array',
            'cboProgramSub'    => 'nullable|array',
            'cboCluster'       => 'nullable|array',
            'p_name'           => 'required|array',
            'p_name.*'         => 'required|string|max:255',
            'unit'             => 'required|array',
            'unit.*'           => 'required',
            'quantity'         => 'required|array',
            'quantity.*'       => 'required|numeric|min:0',
            'price'            => 'required|array',
            'price.*'          => 'required|numeric|min:0',
            'source'           => 'nullable|array',
            'p_year'           => 'nullable|array',
        ]);

        $id = decode_params($params);
        DB::beginTransaction();

        try {
            $ministry = Ministry::where('id', $id)->firstOrFail();
            $project  = Projects::where('id', $validated['cboProject'])->firstOrFail();

            $categoryValue    = $request->input('cboCategory') !== null ? trim((string) $request->input('cboCategory')) : null;
            $subCategoryValue = $request->input('cboSubCategory') !== null ? trim((string) $request->input('cboSubCategory')) : null;
            $detailValue      = $request->input('cboDetail') !== null ? trim((string) $request->input('cboDetail')) : null;

            foreach ($validated['p_name'] as $index => $name) {
                $unitId   = $validated['unit'][$index] ?? null;
                $unitType = UnitType::find($unitId);

                $qty   = (float) $validated['quantity'][$index];
                $price = (float) $validated['price'][$index];
                $total = $qty * $price;

                $subProjectId   = $request->input("sub_pro.{$index}", $request->input('cboSubProject', null));
                $accountSubId   = $request->input("accountSub.{$index}", $request->input('account_sub_id'));
                $programId      = $request->input("program.{$index}", $request->input('program_id'));
                $programSubId   = $request->input("cboProgramSub.{$index}", $request->input('program_sub_id'));
                $clusterId      = $request->input("cboCluster.{$index}", $request->input('cluster_id'));

                MaterialEntry::create([
                    'ministry_id'     => $ministry->id,
                    'project_id'      => $project->id,
                    'project_sub_id'  => $subProjectId,
                    'category_id'     => $categoryValue !== '' ? $categoryValue : null,
                    'category_sub_id' => $subCategoryValue !== '' ? $subCategoryValue : null,
                    'detail'          => $detailValue !== '' ? $detailValue : null,
                    'program_id'      => $programId,
                    'program_sub_id'  => $programSubId,
                    'cluster_id'      => $clusterId,
                    'account_sub_id'  => $accountSubId,
                    'p_name'          => $name,
                    'p_year'          => $request->p_year[$index] ?? '',
                    'unit'            => $unitType ? $unitType->name : '',
                    'qty'             => $qty,
                    'price'           => $price,
                    'total_price'     => $total,
                    'source'          => $request->source[$index] ?? null,
                ]);
            }

            DB::commit();

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->success('success_msg', 'successful')
                ->flash();

            return redirect()->route('materialEntry.index', $params);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('materialEntry store failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);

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
    public function show($id)
    {
        return view('material::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($params, $id)
    {
        $ministryId = decode_params($params);
        $ministry   = Ministry::where('id', $ministryId)->firstOrFail();
        $realId     = is_numeric($id) ? (int) $id : decode_params($id);

        $unitType = UnitType::where('name', '!=', 'លីត្រ')->get();

        $allProjects = Projects::where('ministry_id', $ministry->id)
            ->orderBy('stock_number', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $project = $allProjects
            ->unique('stock_number')
            ->values();

        $module = MaterialEntry::where('id', $realId)
            ->where('ministry_id', $ministry->id)
            ->firstOrFail();

        $moduleProject     = $allProjects->firstWhere('id', $module->project_id);
        $selectedProjectId = $moduleProject
            ? ($project->firstWhere('stock_number', $moduleProject->stock_number)?->id ?? $module->project_id)
            : $module->project_id;

        $items = $this->groupEntriesQuery($module, $ministry->id)
            ->orderBy('id', 'asc')
            ->get();

        if ($items->isEmpty()) {
            $items = collect([$module]);
        }

        return view('material::materialEntry.edit', [
            'params'            => $params,
            'ministry'          => $ministry,
            'unitType'          => $unitType,
            'project'           => $project,
            'module'            => $module,
            'selectedProjectId' => $selectedProjectId,
            'items'             => $items,
        ]);
    }

    public function update(Request $request, $params, $id)
    {
        $ministryId = decode_params($params);
        $realId     = is_numeric($id) ? (int) $id : decode_params($id);

        $validated = $request->validate([
            'cboProject'     => 'required|integer',
            'cboSubProject'  => 'nullable|string|max:255',
            'cboCategory'    => 'sometimes|nullable|string|max:255',
            'cboSubCategory' => 'sometimes|nullable|string|max:255',
            'cboDetail'      => 'sometimes|nullable|string|max:255',
            'program_id'     => 'nullable',
            'program_sub_id' => 'nullable',
            'cluster_id'     => 'nullable',
            'account_sub_id' => 'nullable',
            'p_name'         => 'required|array|min:1',
            'p_name.*'       => 'required|string|max:1000',
            'unit'           => 'required|array|min:1',
            'unit.*'         => 'required',
            'quantity'       => 'required|array|min:1',
            'quantity.*'     => 'required|numeric|min:0',
            'price'          => 'required|array|min:1',
            'price.*'        => 'required|numeric|min:0',
            'source'         => 'nullable|array',
            'source.*'       => 'nullable|string|max:255',
            'p_year'         => 'nullable|array',
            'p_year.*'       => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {
            $ministry = Ministry::where('id', $ministryId)->firstOrFail();
            $project  = Projects::where('id', (int) $validated['cboProject'])
                ->where('ministry_id', $ministry->id)
                ->firstOrFail();

            $module = MaterialEntry::where('id', $realId)
                ->where('ministry_id', $ministry->id)
                ->firstOrFail();

            $subProjectId  = $this->nullIfBlank($request->input('cboSubProject'));
            $categoryId    = $this->nullIfBlank($request->input('cboCategory'));
            $categorySubId = $this->nullIfBlank($request->input('cboSubCategory'));
            $detailValue   = $this->nullIfBlank($request->input('cboDetail'));

            $programId    = $this->nullIfBlank($request->input('program_id'))
                ?? $this->nullIfBlank($module->program_id)
                ?? $this->nullIfBlank($project->program_id);
            $programSubId = $this->nullIfBlank($request->input('program_sub_id'))
                ?? $this->nullIfBlank($module->program_sub_id)
                ?? $this->nullIfBlank($project->program_sub_id);
            $clusterId    = $this->nullIfBlank($request->input('cluster_id'))
                ?? $this->nullIfBlank($module->cluster_id)
                ?? $this->nullIfBlank($project->cluster_id);
            $accountSubId = $this->nullIfBlank($request->input('account_sub_id'))
                ?? $this->nullIfBlank($module->account_sub_id)
                ?? $this->nullIfBlank($project->account_sub_id);

            $names      = $request->input('p_name', []);
            $units      = $request->input('unit', []);
            $quantities = $request->input('quantity', []);
            $prices     = $request->input('price', []);
            $sources    = $request->input('source', []);
            $pYears     = $request->input('p_year', []);

            $existingItems = $this->groupEntriesQuery($module, $ministry->id)
                ->orderBy('id', 'asc')
                ->get()
                ->keyBy('id');

            $existingItems->put($module->id, $module);
            $existingItems = $existingItems->sortBy('id')->values();

            $unitTypes  = UnitType::all()->keyBy('id');
            $unitByName = $unitTypes->keyBy(fn($u) => mb_strtolower(trim((string) $u->name), 'UTF-8'));

            foreach ($names as $index => $name) {
                $unitVal = $units[$index] ?? null;
                $unitKey = mb_strtolower(trim((string) $unitVal), 'UTF-8');

                if ($unitVal !== null && $unitVal !== '' && $unitTypes->has($unitVal)) {
                    $unitName = $unitTypes->get($unitVal)->name;
                } elseif ($unitVal !== null && $unitVal !== '' && $unitByName->has($unitKey)) {
                    $unitName = $unitByName->get($unitKey)->name;
                } else {
                    $unitName = trim((string) $unitVal);
                }

                $q = (float) ($quantities[$index] ?? 0);
                $p = (float) ($prices[$index] ?? 0);

                $payload = [
                    'ministry_id'     => $ministry->id,
                    'project_id'      => $project->id,
                    'project_sub_id'  => $subProjectId,
                    'category_id'     => $categoryId,
                    'category_sub_id' => $categorySubId,
                    'detail'          => $detailValue,
                    'program_id'      => $programId,
                    'program_sub_id'  => $programSubId,
                    'cluster_id'      => $clusterId,
                    'account_sub_id'  => $accountSubId,
                    'p_name'          => trim((string) $name),
                    'unit'            => $unitName,
                    'qty'             => $q,
                    'price'           => $p,
                    'total_price'     => $q * $p,
                    'source'          => $this->nullIfBlank($sources[$index] ?? null),
                    'p_year'          => $this->nullIfBlank($pYears[$index] ?? null) ?? '',
                ];

                if (isset($existingItems[$index])) {
                    $existingItems[$index]->update($payload);
                } else {
                    MaterialEntry::create($payload);
                }
            }

            if ($existingItems->count() > count($names)) {
                for ($i = count($names); $i < $existingItems->count(); $i++) {
                    if ($existingItems[$i]->id !== $module->id) {
                        $existingItems[$i]->delete();
                    }
                }
            }

            DB::commit();

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->success('success_msg', 'successful')
                ->flash();

            return redirect()->route('materialEntry.index', $params);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('MaterialEntry Update Error: ' . $e->getMessage(), [
                'id'    => $id,
                'trace' => $e->getTraceAsString(),
            ]);

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->error('បញ្ហាក្នុងការរក្សាទុក: ' . $e->getMessage(), 'បញ្ហា')
                ->flash();

            return redirect()->back()->withInput();
        }
    }

    private function nullIfBlank($value): ?string
    {
        if ($value === null) {
            return null;
        }
        $clean = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}\x{00A0}]/u', ' ', (string) $value);
        $clean = trim(preg_replace('/\s+/u', ' ', $clean));
        $lower = mb_strtolower($clean, 'UTF-8');

        if ($clean === '' || in_array($lower, ['null', 'undefined', 'មិនមានទិន្នន័យ', 'n/a', 'na', '-'], true)) {
            return null;
        }
        return $clean;
    }

    private function groupEntriesQuery(MaterialEntry $module, int $ministryId)
    {
        $moduleProject = Projects::where('id', $module->project_id)
            ->where('ministry_id', $ministryId)
            ->first();

        $query = MaterialEntry::where('ministry_id', $ministryId);

        if ($moduleProject && $moduleProject->stock_number !== null && trim((string) $moduleProject->stock_number) !== '') {
            $stockNumber = trim((string) $moduleProject->stock_number);
            $projectIds  = Projects::where('ministry_id', $ministryId)
                ->where('stock_number', $stockNumber)
                ->pluck('id');

            $query->whereIn('project_id', $projectIds);
        } else {
            $query->where('project_id', $module->project_id);
        }

        foreach (
            [
                'program_id',
                'program_sub_id',
                'cluster_id',
                'account_sub_id',
                'project_sub_id',
                'category_id',
                'category_sub_id',
                'detail',
            ] as $col
        ) {
            $val = $this->nullIfBlank($module->{$col});
            if ($val !== null) {
                $query->where($col, $val);
            } else {
                $query->where(function ($q) use ($col) {
                    $q->whereNull($col)->orWhere($col, '');
                });
            }
        }

        return $query;
    }
    /**
     * Remove the specified resource from storage.
     */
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

            $module = MaterialEntry::where('id', $realId)
                ->where('ministry_id', $ministry->id)
                ->firstOrFail();
            // Soft deletes matching rows (populates the deleted_at column)
            $module->delete();

            DB::commit();

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->error('delete_msg', 'delete')
                ->flash();

            return redirect()->route('materialEntry.index', $params);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('MaterialEntry Destroy Error: ' . $e->getMessage(), [
                'id'    => $id,
                'trace' => $e->getTraceAsString(),
            ]);

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->error('បញ្ហាក្នុងការលុប: ' . $e->getMessage(), 'បញ្ហា')
                ->flash();

            return redirect()->back();
        }
    }

    public function export(Request $request, $params, $projectId = null)
    {
        try {
            $ministryId = decode_params($params);
            $projectId = $projectId ?? $request->get('project');

            $query = MaterialEntry::query()
                ->leftJoin('projects as sub_proj', function ($join) {
                    $join->on('material_entries.project_sub_id', '=', 'sub_proj.id');
                })
                ->where('material_entries.ministry_id', $ministryId)
                ->select(
                    'material_entries.*',
                    DB::raw("COALESCE(
            NULLIF(TRIM(sub_proj.sub_project), ''),
            NULLIF(TRIM(material_entries.project_sub_id), ''),
            sub_proj.stock_name
        ) as project_sub_name")
                );

            if (!empty($projectId)) {
                $query->where('material_entries.project_id', $projectId);
            }

            $query->orderByRaw("COALESCE(NULLIF(TRIM(sub_proj.sub_project), ''), NULLIF(TRIM(material_entries.project_sub_id), ''), sub_proj.stock_name) ASC")
                ->orderBy('material_entries.category_id', 'ASC')
                ->orderBy('material_entries.category_sub_id', 'ASC')
                ->orderBy('material_entries.detail', 'ASC')
                ->orderBy('material_entries.created_at', 'ASC');
            $data = $query->get();

            if ($data->isEmpty()) {
                flash()
                    ->translate('en')
                    ->option('timeout', 2000)
                    ->error('មិនមានទិន្នន័យសម្រាប់នាំចូលទេ!', 'បញ្ហា')
                    ->flash();

                return redirect()->route('materialEntry.index', $params);
            }

            $selectedProject = !empty($projectId) ? Projects::find($projectId) : null;

            $export = new MaterialEntriesExport($data, $ministryId, $projectId, $selectedProject);

            return $export->export($request);
        } catch (\Throwable $e) {
            Log::error('Export Error: ' . $e->getMessage());

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->error('បញ្ហាក្នុងការនាំចូលទិន្នន័យ: ' . $e->getMessage(), 'បញ្ហា')
                ->flash();

            return redirect()->route('materialEntry.index', $params);
        }
    }
    public function storeUnitType(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:unit_types,name',
            ],
        ]);

        $unit = UnitType::create([
            'name' => $validated['name'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Unit added successfully.',
            'data' => [
                'id' => $unit->id,
                'name' => $unit->name,
            ],
        ]);
    }

    public function importPreview(Request $request, $params)
    {
        set_time_limit(120);

        $validator = Validator::make($request->all(), [
            'file'       => 'required|file|mimes:xlsx,xls|max:10240',
            'cboProject' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('materialEntry.index', $params)
                ->withErrors($validator)
                ->withInput();
        }

        $id       = decode_params($params);
        $ministry = Ministry::where('id', $id)->firstOrFail();

        $file = $request->file('file');
        if (!$file || !$file->isValid()) {
            return redirect()
                ->route('materialEntry.index', $params)
                ->withErrors(['file' => 'Upload failed. Please check php.ini upload_max_filesize / post_max_size.'])
                ->withInput();
        }

        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet       = $spreadsheet->getActiveSheet();

        // 1. Preload lookups scoped to ministry (deterministic order)
        $projects = Projects::where('ministry_id', $ministry->id)
            ->whereNull('deleted_at')
            ->orderBy('stock_number', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $projectsByStock = $projects->keyBy(fn($p) => trim((string) $p->stock_number));
        $unitTypes       = UnitType::all();
        $unitTypesByName = $unitTypes->keyBy(fn($u) => mb_strtolower(trim((string) $u->name), 'UTF-8'));

        // 2. Detect Project from modal selection OR cell A7 ("លេខបញ្ចូលឃ្លាំង...")
        $projectId = $request->input('cboProject');
        if ($projectId) {
            $selectedProject = $projects->firstWhere('id', (int) $projectId);
            $projectId       = $selectedProject?->id;
        } else {
            $rawA7          = trim((string) $sheet->getCell('A7')->getValue());
            $stockNo        = trim(str_replace('លេខបញ្ចូលឃ្លាំង', '', $rawA7));
            $matchedProject = $projectsByStock->get($stockNo);
            $projectId      = $matchedProject?->id;
        }

        // Preload existing hierarchy nodes for this stock_number (in-memory recovery only)
        $projectNodesForStock  = collect();
        $subProjectsForStock = collect();
        $selectedProj        = $projectId ? $projects->firstWhere('id', (int) $projectId) : null;

        if ($selectedProj) {
            $stockKey = trim((string) $selectedProj->stock_number);

            $projectNodesForStock = $projects->filter(function ($p) use ($stockKey) {
                return trim((string) $p->stock_number) === $stockKey
                    && $this->nullIfBlank($p->category) !== null
                    && $this->nullIfBlank($p->sub_category) !== null;
            });

            $subProjectsForStock = $projects
                ->filter(fn($p) => trim((string) $p->stock_number) === $stockKey && $this->nullIfBlank($p->sub_project) !== null)
                ->map(fn($p) => $this->nullIfBlank($p->sub_project))
                ->unique()
                ->values();
        }
        // 2b. Validate Excel header matches the selected project (stock_number & stock_name)
        // $rawA7        = trim((string) $sheet->getCell('A7')->getCalculatedValue());
        // $excelStockNo = $this->normalizeOutlineText(str_replace('លេខបញ្ចូលឃ្លាំង', '', $rawA7));
        // $excelStockNo = trim(ltrim($excelStockNo, ':៖ '));

        // $rawD8          = trim((string) $sheet->getCell('D8')->getCalculatedValue());
        // $excelStockName = $this->normalizeOutlineText($rawD8);

        // if (!$selectedProj) {
        //     return redirect()
        //         ->route('materialEntry.index', $params)
        //         ->withErrors(['file' => "រកមិនឃើញគម្រោងដែលត្រូវនឹងលេខបញ្ចូលឃ្លាំង '{$excelStockNo}' ទេ។"])
        //         ->withInput();
        // }

        // $dbStockNo   = $this->normalizeOutlineText($selectedProj->stock_number ?? '');
        // $dbStockName = $this->normalizeOutlineText($selectedProj->stock_name ?? '');

        // $headerMismatches = [];

        // if ($excelStockNo === '' || mb_strtolower($excelStockNo, 'UTF-8') !== mb_strtolower($dbStockNo, 'UTF-8')) {
        //     $headerMismatches[] = "លេខបញ្ចូលឃ្លាំង (Excel: '{$excelStockNo}' ≠ Project: '{$dbStockNo}')";
        // }

        // if ($excelStockName !== '' && mb_strtolower($excelStockName, 'UTF-8') !== mb_strtolower($dbStockName, 'UTF-8')) {
        //     $headerMismatches[] = "ឈ្មោះគម្រោង (Excel: '{$excelStockName}' ≠ Project: '{$dbStockName}')";
        // }

        // if (!empty($headerMismatches)) {
        //     return redirect()
        //         ->route('materialEntry.index', $params)
        //         ->withErrors([
        //             'file' => 'ឯកសារ Excel មិនត្រូវគ្នានឹងគម្រោងដែលបានជ្រើសរើសទេ៖ ' . implode(' | ', $headerMismatches),
        //         ])
        //         ->withInput();
        // }

        // 3. Find the table header row dynamically
        $highestRow = $sheet->getHighestRow();
        $startRow   = 18;

        for ($r = 1; $r <= min(60, $highestRow); $r++) {
            $aVal = trim((string) $sheet->getCell("A{$r}")->getCalculatedValue());
            $bVal = trim((string) $sheet->getCell("B{$r}")->getCalculatedValue());
            if (str_contains($aVal, 'ល.រ') || str_contains($bVal, 'រាយមុខទំនិញ')) {
                $startRow = $r + 2;
                break;
            }
        }

        // 4. Collect merged group header rows (any start column)
        $mergedHeaderRows = [];
        foreach ($sheet->getMergeCells() as $range) {
            if (preg_match('/^[A-Z]+(\d+):[A-Z]+(\d+)$/', $range, $m) && $m[1] === $m[2]) {
                $mergedHeaderRows[(int) $m[1]] = true;
            }
        }

        // 5. Initialize group state (null when absent in Excel)
        $currentGroup = [
            'sub_project'  => null,
            'category'     => null,
            'sub_category' => null,
            'detail'       => null,
        ];

        $previewRows  = [];
        $importErrors = [];

        for ($r = $startRow; $r <= $highestRow; $r++) {
            $colA = $this->normalizeHeaderText($sheet->getCell("A{$r}")->getCalculatedValue());
            $colB = $this->normalizeHeaderText($sheet->getCell("B{$r}")->getCalculatedValue());

            if (str_contains($colA, 'សរុប') || str_contains($colB, 'សរុប')) {
                continue;
            }

            $unitName  = trim((string) $sheet->getCell("C{$r}")->getCalculatedValue());
            $qtyRaw    = $sheet->getCell("D{$r}")->getCalculatedValue();
            $priceRaw  = $sheet->getCell("E{$r}")->getCalculatedValue();
            $qtyTrim   = $qtyRaw === null ? '' : trim((string) $qtyRaw);
            $priceTrim = $priceRaw === null ? '' : trim((string) $priceRaw);

            $headerText  = $colA !== '' ? $colA : $colB;
            $isHeaderRow = isset($mergedHeaderRows[$r])
                || ($headerText !== '' && $unitName === '' && $qtyTrim === '' && $priceTrim === '');

            if ($isHeaderRow) {
                if ($headerText === '' || str_contains($headerText, 'សរុប')) {
                    continue;
                }

                $outline = $this->parseOutlinePrefix($headerText);
                $depth   = $outline['depth'];

                // Treat merged full-width banners like "ក.សម្ភារសម្អាត..." as sub_project
                // unless they are clearly nested sub-categories (e.g. "ក.១.១.").
                $isSubProjectBanner = isset($mergedHeaderRows[$r])
                    && preg_match('/^[\p{L}]\s*\.\s*[\p{L}]/u', $headerText)
                    && !preg_match('/^[\p{L}]\s*\.\s*[\p{L}\p{N}]+\s*\./u', $headerText);

                if ($depth === 1 || $isSubProjectBanner) {
                    $currentGroup = [
                        'sub_project'  => $this->nullIfBlank($headerText),
                        'category'     => null,
                        'sub_category' => null,
                        'detail'       => null,
                    ];
                } elseif ($depth === 2) {
                    $currentGroup['category']     = $this->nullIfBlank($headerText);
                    $currentGroup['sub_category'] = null;
                    $currentGroup['detail']       = null;
                } elseif ($depth >= 3) {
                    $currentGroup['sub_category'] = $this->nullIfBlank($headerText);
                    $currentGroup['detail']       = null;
                }

                continue;
            }

            if ($colB === '') {
                continue;
            }

            $source = trim((string) $sheet->getCell("G{$r}")->getCalculatedValue());
            $pYear  = trim((string) $sheet->getCell("H{$r}")->getCalculatedValue());

            $qtyClean   = str_replace(',', '', $qtyTrim);
            $priceClean = str_replace(',', '', $priceTrim);
            $qtyValid   = $qtyClean !== '' && is_numeric($qtyClean);
            $priceValid = $priceClean !== '' && is_numeric($priceClean);

            $qty   = $qtyValid ? (float) $qtyClean : 0.0;
            $price = $priceValid ? (float) $priceClean : 0.0;
            $total = $qty * $price;

            $resolvedSubProject  = $this->nullIfBlank($currentGroup['sub_project']);
            $resolvedCategory    = $this->nullIfBlank($currentGroup['category']);
            $resolvedSubCategory = $this->nullIfBlank($currentGroup['sub_category']);
            $resolvedDetail      = $this->nullIfBlank($currentGroup['detail']);

            // Recover category & sub_project from same stock_number nodes when Excel omits headers
            if ($resolvedCategory === null && $resolvedSubCategory !== null && $projectNodesForStock->isNotEmpty()) {
                $normSub     = $this->normalizeOutlineText($resolvedSubCategory);
                $normSubProj = $resolvedSubProject !== null ? $this->normalizeOutlineText($resolvedSubProject) : null;
                $subParts    = $this->parseOutlinePrefix($resolvedSubCategory)['parts'];
                $subPrefix   = $subParts[0] ?? null;
                $catNum      = $subParts[1] ?? null;

                $matchedNode = $projectNodesForStock->first(function ($node) use ($normSub, $normSubProj, $subPrefix, $catNum) {
                    if ($this->normalizeOutlineText($node->sub_category) !== $normSub) {
                        return false;
                    }
                    $nodeSubProj = $this->normalizeOutlineText($node->sub_project);
                    if ($normSubProj !== null && $nodeSubProj !== '' && $nodeSubProj !== $normSubProj) {
                        return false;
                    }
                    $nodeCat = $this->normalizeOutlineText($node->category);
                    if ($subPrefix && $catNum) {
                        return str_starts_with($nodeCat, "{$subPrefix}.{$catNum}.") || str_starts_with($nodeCat, "{$subPrefix}.{$catNum} ");
                    }
                    return true;
                });

                if ($matchedNode) {
                    $resolvedCategory   = $this->nullIfBlank($matchedNode->category);
                    $resolvedSubProject = $resolvedSubProject ?? $this->nullIfBlank($matchedNode->sub_project);
                }
            }

            $resolvedSubProject = $this->resolveSubProjectFromStock(
                $resolvedSubProject,
                $resolvedCategory,
                $resolvedSubCategory,
                $subProjectsForStock
            );

            $unitMatch = $unitTypesByName->get(mb_strtolower($unitName, 'UTF-8'));
            $rowError  = null;

            if (!$projectId) {
                $rowError = 'រកមិនឃើញគម្រោង (Project not found)';
            } elseif (!$unitMatch) {
                $rowError = "រកមិនឃើញឯកតា '{$unitName}' (Unit not found)";
            } elseif (!$qtyValid || !$priceValid || $qty < 0 || $price < 0) {
                $rowError = 'ចំនួន ឬតម្លៃមិនត្រឹមត្រូវ';
            }

            if ($rowError) {
                $importErrors[] = "Row {$r}: {$rowError}";
            }

            $previewRows[] = [
                'excel_row'    => $r,
                'project_id'   => $projectId,
                'sub_project'  => $resolvedSubProject,
                'category'     => $resolvedCategory,
                'sub_category' => $resolvedSubCategory,
                'detail'       => $resolvedDetail,
                'p_name'       => trim((string) $sheet->getCell("B{$r}")->getCalculatedValue()),
                'unit_id'      => $unitMatch?->id,
                'unit_name'    => $unitMatch?->name ?? $unitName,
                'qty'          => $qty,
                'price'        => $price,
                'total_price'  => $total,
                'source'       => $this->nullIfBlank($source),
                'p_year'       => $this->nullIfBlank($pYear) ?? '',
                'error'        => $rowError,
            ];
        }

        $sessionKey = 'material_import_preview_' . $ministry->id . '_' . auth()->id();
        session([$sessionKey => $previewRows]);

        return view('material::materialEntry.import_preview', [
            'params'            => $params,
            'ministry'          => $ministry,
            'previewRows'       => $previewRows,
            'importErrors'      => $importErrors,
            'projectId'         => $projectId,
            'projects'          => $projects->unique('stock_number')->values(),
            'subProjectOptions' => $subProjectsForStock,
            'unitTypes'         => $unitTypes,
        ]);
    }

    public function importConfirm(Request $request, $params)
    {
        set_time_limit(120);

        $id       = decode_params($params);
        $ministry = Ministry::where('id', $id)->firstOrFail();

        $sessionKey = 'material_import_preview_' . $ministry->id . '_' . auth()->id();
        $rows       = session($sessionKey, []);

        if (empty($rows)) {
            flash()->translate('en')->option('timeout', 2500)
                ->error('No preview data found. Please upload the Excel file again.', 'បញ្ហា')
                ->flash();
            return redirect()->route('materialEntry.index', $params);
        }

        $validated = $request->validate([
            'cboProject'         => ['required', 'integer'],
            'rows'               => ['nullable', 'array'],
            'rows.*.unit_id'     => ['nullable', 'integer', 'exists:unit_types,id'],
            'rows.*.sub_project' => ['nullable', 'string', 'max:255'],
        ]);

        $baseProjectId = (int) $validated['cboProject'];
        $rowOverrides  = $validated['rows'] ?? [];
        $unitTypesById = UnitType::all()->keyBy('id');

        Log::info('materialEntry importConfirm counts', [
            'session_rows'   => count($rows),
            'request_rows'   => count($rowOverrides),
            'max_input_vars' => ini_get('max_input_vars'),
        ]);

        DB::beginTransaction();

        try {
            $baseProject = Projects::where('id', $baseProjectId)
                ->where('ministry_id', $ministry->id)
                ->firstOrFail();

            $saved                  = 0;
            $skippedMissingUnit     = 0;
            $skippedInvalidQtyPrice = 0;

            foreach ($rows as $idx => $row) {
                $qty   = (float) ($row['qty'] ?? 0);
                $price = (float) ($row['price'] ?? 0);

                if ($qty < 0 || $price < 0) {
                    $skippedInvalidQtyPrice++;
                    continue;
                }

                $overrideUnitId = $rowOverrides[$idx]['unit_id'] ?? ($row['unit_id'] ?? null);
                $unitModel      = $overrideUnitId ? $unitTypesById->get((int) $overrideUnitId) : null;

                if (!$unitModel) {
                    $skippedMissingUnit++;
                    continue;
                }

                $overrideSub = $rowOverrides[$idx]['sub_project'] ?? null;
                $subProject  = $this->nullIfBlank(
                    ($overrideSub !== null && $overrideSub !== '') ? $overrideSub : ($row['sub_project'] ?? null)
                );
                $category    = $this->nullIfBlank($row['category'] ?? null);
                $subCategory = $this->nullIfBlank($row['sub_category'] ?? null);
                $detail      = $this->nullIfBlank($row['detail'] ?? null);

                MaterialEntry::create([
                    'ministry_id'     => $ministry->id,
                    'project_id'      => $baseProject->id,
                    'project_sub_id'  => $subProject,
                    'category_id'     => $category,
                    'category_sub_id' => $subCategory,
                    'detail'          => $detail,
                    'program_id'      => $baseProject->program_id,
                    'program_sub_id'  => $baseProject->program_sub_id,
                    'cluster_id'      => $baseProject->cluster_id,
                    'account_sub_id'  => $baseProject->account_sub_id,
                    'p_name'          => trim((string) $row['p_name']),
                    'p_year'          => $this->nullIfBlank($row['p_year'] ?? null) ?? '',
                    'unit'            => $unitModel->name,
                    'qty'             => (string) $qty,
                    'price'           => $price,
                    'total_price'     => $qty * $price,
                    'source'          => $this->nullIfBlank($row['source'] ?? null),
                ]);
                $saved++;
            }

            DB::commit();
            session()->forget($sessionKey);

            $msg = "Saved {$saved} of " . count($rows) . " items";
            if ($skippedMissingUnit || $skippedInvalidQtyPrice) {
                $msg .= " (skipped: {$skippedMissingUnit} missing unit, {$skippedInvalidQtyPrice} invalid qty/price)";
            }

            flash()->translate('en')->option('timeout', 4000)
                ->success('success_msg', $msg)
                ->flash();

            return redirect()->route('materialEntry.index', $params);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('materialEntry importConfirm failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            flash()->translate('en')->option('timeout', 3000)
                ->error($e->getMessage(), 'បញ្ហា')
                ->flash();

            return back();
        }
    }

    private function resolveSubProjectFromStock(
        ?string $resolvedSubProject,
        ?string $resolvedCategory,
        ?string $resolvedSubCategory,
        \Illuminate\Support\Collection $subProjectsForStock
    ): ?string {
        if ($resolvedSubProject !== null || $subProjectsForStock->isEmpty()) {
            return $resolvedSubProject;
        }

        $source     = $resolvedSubCategory ?? $resolvedCategory;
        $normSource = $source !== null
            ? mb_strtolower($this->normalizeOutlineText($source), 'UTF-8')
            : null;

        // 1. Exact / normalized full-string match (handles IDs, numbers, or plain strings)
        if ($normSource !== null) {
            $exact = $subProjectsForStock->first(function ($sub) use ($normSource) {
                return mb_strtolower($this->normalizeOutlineText($sub), 'UTF-8') === $normSource;
            });
            if ($exact !== null) {
                return $exact;
            }
        }

        // 2. Leading token match (text, Khmer digits, or Arabic numbers: ក., 1., ១.)
        $prefix = $source !== null ? $this->extractLeadingToken($source) : null;
        if ($prefix !== null) {
            $byPrefix = $subProjectsForStock->first(function ($sub) use ($prefix) {
                return $this->extractLeadingToken($sub) === $prefix;
            });
            if ($byPrefix !== null) {
                return $byPrefix;
            }
        }

        // 3. Substring / contains match for descriptive strings
        if ($normSource !== null && mb_strlen($normSource, 'UTF-8') >= 3) {
            $byContains = $subProjectsForStock->first(function ($sub) use ($normSource) {
                $normSub = mb_strtolower($this->normalizeOutlineText($sub), 'UTF-8');
                return str_contains($normSub, $normSource) || str_contains($normSource, $normSub);
            });
            if ($byContains !== null) {
                return $byContains;
            }
        }

        // 4. Single-option fallback for the stock_number
        if ($subProjectsForStock->count() === 1) {
            return $subProjectsForStock->first();
        }

        return null;
    }

    private function extractLeadingToken(string $text): ?string
    {
        $clean = $this->normalizeOutlineText($text);
        if ($clean === '') {
            return null;
        }

        if (preg_match('/^([\p{L}\p{N}]+)(?:[.\s]|$)/u', $clean, $m)) {
            return mb_strtolower($m[1], 'UTF-8');
        }

        return null;
    }

    private function normalizeOutlineText($value): string
    {
        $text = (string) $value;
        $text = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}\x{00A0}]/u', ' ', $text) ?? $text;
        $text = trim($text);
        if ($text === '') {
            return '';
        }
        return preg_replace('/\s+/u', ' ', $text) ?? $text;
    }

    private function normalizeHeaderText($value): string
    {
        return $this->normalizeOutlineText($value);
    }

    private function parseOutlinePrefix(string $text): array
    {
        $text = $this->normalizeOutlineText($text);

        if ($text === '') {
            return ['matched' => false, 'prefix' => null, 'depth' => 0, 'parts' => []];
        }

        if (!preg_match('/^([\p{L}\p{N}]+(?:\s*\.\s*[\p{L}\p{N}]+)*)\s*\.?(?:\s|$)/u', $text, $m)) {
            return ['matched' => false, 'prefix' => null, 'depth' => 0, 'parts' => []];
        }

        $cleanPrefix = preg_replace('/\s*\.\s*/u', '.', $m[1]) ?? $m[1];
        $parts       = array_values(array_filter(explode('.', trim($cleanPrefix, '.')), fn($p) => $p !== ''));

        $depth = count($parts);
        if ($depth === 1 && mb_strlen($parts[0]) > 4 && !preg_match('/^[\p{L}\p{N}]+\./u', $text)) {
            return ['matched' => false, 'prefix' => null, 'depth' => 0, 'parts' => []];
        }

        return [
            'matched' => $depth > 0,
            'prefix'  => implode('.', $parts),
            'depth'   => $depth,
            'parts'   => $parts,
        ];
    }
}
