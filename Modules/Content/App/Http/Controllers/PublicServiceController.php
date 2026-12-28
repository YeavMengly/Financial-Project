<?php

namespace Modules\Content\App\Http\Controllers;

use App\DataTables\Content\PublicServiceDataTable;
use App\Http\Controllers\Controller;
use App\Models\Content\AccountSub;
use App\Models\Content\Chapter;
use App\Models\Content\PublicService;
use App\Models\Revenue\PublicServiceCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PublicServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(PublicServiceDataTable $dataTable)
    {
        $publicServiceCategory = PublicServiceCategory::where('service_is_ministry', '=', 1)
            ->where('parent', '=', 0)->get();

        return $dataTable->render(
            'content::content.publicServices.index',
            [
                'publicServiceCategory' =>
                $publicServiceCategory
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $chapters = Chapter::whereIn('no', [73, 74])->get();

        $chapterIds = $chapters->pluck('id');

        $accountSub = AccountSub::whereIn('chapter_id', $chapterIds)->get();

        // Retrieve all categories
        $publicServiceCategory = PublicServiceCategory::where('parent', 0)
            ->where('service_is_ministry', 1)->orderBy('code')->get();


        return view('content::content.publicServices.create')
            ->with('accountSub', $accountSub)
            ->with('publicServiceCategory', $publicServiceCategory);
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        // 1. Validate request
        $validated = $request->validate([
            'cboCate'             => 'required|exists:public_service_categories,id',
            'cboSystemName'       => 'required|in:1,2,3,4',
            'cboAccountSub'       => 'required',
            'service_code' => 'nullable|string|max:100|unique:public_services,service_code',
            'service_name'        => 'required|string',
            'service_price'       => 'required|numeric|min:0',
            'max_service_time'    => 'required|integer|min:0',
            'expired_as_month'    => 'required|integer|min:0',
            'expired'             => 'nullable|string|max:50',

            // Revenue Distribution
            'percentage_national' => 'nullable|numeric|min:0|max:100',
            'percentage_mlvt'     => 'nullable|numeric|min:0|max:100',
            'percentage_pfm'      => 'nullable|numeric|min:0|max:100',
            'percentage_interior' => 'nullable|numeric|min:0|max:100',
            'percentage_mef'      => 'nullable|numeric|min:0|max:100',
        ]);
        // dd($validated);
        DB::beginTransaction();

        try {


            // 2. Create public service
            PublicService::create([
                'system_name'       => $validated['cboSystemName'],
                'categories_id'       => $validated['cboCate'],
                'service_code'        => $validated['service_code'],
                'service_name'        => strip_tags($validated['service_name']),
                'service_price'       => $validated['service_price'],
                'max_service_time'    => $validated['max_service_time'],
                'expired_as_month'    => $validated['expired_as_month'],
                'expired'             => $validated['expired'] ?? null,

                'chapter_id'        => substr($validated['cboSubAccount'], 0, 2),
                'account_id'        => substr($validated['cboSubAccount'], 0, 4),
                'account_sub_id'      => $validated['cboAccountSub'],
                // Revenue Distribution
                'percentage_national' => $validated['percentage_national'] ?? 0,
                'percentage_mlvt'     => $validated['percentage_mlvt'] ?? 0,
                'percentage_pfm'      => $validated['percentage_pfm'] ?? 0,
                'percentage_interior' => $validated['percentage_interior'] ?? 0,
                'percentage_mef'      => $validated['percentage_mef'] ?? 0,

            ]);

            DB::commit();

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->success('success_msg', 'successful')
                ->flash();

            return redirect()->route('publicServices.index');
        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error('Public Service Store Error: ' . $e->getMessage());

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->error($e->getMessage(), 'បញ្ហា')
                ->flash();

            return redirect()->back()->withInput();
        }
    }


    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('content::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($params)
    {

        $id =  decode_params($params);

        $chapter = Chapter::where('no', 73)->firstOrFail();

        $accountSub = AccountSub::where('chapter_id', $chapter->id)->get();
        $publicService = PublicService::where('id', $id)->first();

        // Retrieve all categories
        $publicServiceCategory = PublicServiceCategory::where('parent', 0)
            ->where('service_is_ministry', 1)->orderBy('code')->get();


        return view('content::content.publicServices.edit')
            ->with('params', $params)
            ->with('accountSub', $accountSub)
            ->with('publicService', $publicService)
            ->with('publicServiceCategory', $publicServiceCategory);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $params)
    {
        $validated = $request->validate([
            'cboCate'              => 'required|exists:public_service_categories,id',
            'cboSystemName'       => 'required|in:1,2,3,4',
            'cboAccountSub'       => 'required',
            'service_code'         => 'nullable|string|max:255',
            'service_name'         => 'required|string',
            'service_price'        => 'required',
            'max_service_time'     => 'required',
            'expired_as_month'     => 'required|integer|min:0',
            'expired'             => 'nullable|string|max:50',

            'percentage_national'  => 'nullable|numeric|min:0|max:100',
            'percentage_mlvt'      => 'nullable|numeric|min:0|max:100',
            'percentage_pfm'       => 'nullable|numeric|min:0|max:100',
            'percentage_interior'  => 'nullable|numeric|min:0|max:100',
            'percentage_mef'       => 'nullable|numeric|min:0|max:100',
        ]);
        // dd($validated);
        DB::beginTransaction();

        try {

            $publicService = PublicService::where('id', decode_params($params))->first();
            // dd($publicService);
            // Retrieve selected category
            // Update existing service
            $publicService->update([
                'system_name'       => $validated['cboSystemName'],
                'categories_id'       => $validated['cboCate'],
                'service_code'        => $validated['service_code'],
                'service_name'        => strip_tags($validated['service_name']),
                'service_price'       => $validated['service_price'],
                'max_service_time'    => $validated['max_service_time'],
                'expired'             => $validated['expired'],
                'chapter_id'        => substr($validated['cboSubAccount'], 0, 2),
                'account_id'        => substr($validated['cboSubAccount'], 0, 4),
                'account_sub_id'      => $validated['cboAccountSub'],

                // Revenue Distribution
                'percentage_national' => $validated['percentage_national'] ?? 0,
                'percentage_mlvt'     => $validated['percentage_mlvt'] ?? 0,
                'percentage_pfm'      => $validated['percentage_pfm'] ?? 0,
                'percentage_interior' => $validated['percentage_interior'] ?? 0,
                'percentage_mef'      => $validated['percentage_mef'] ?? 0,

            ]);

            DB::commit();

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->success('success_msg', 'successful')
                ->flash();

            return redirect()->route('publicServices.index');
        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error('Public Service Update Error: ' . $e->getMessage());

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->error($e->getMessage(), 'បញ្ហា')
                ->flash();

            return redirect()
                ->back()
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($params)
    {
        DB::beginTransaction();

        try {

            // Find existing public service
            $publicService = PublicService::where('id', decode_params($params))->first();

            // Delete record
            $publicService->delete();

            DB::commit();

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->error('delete_msg', 'delete')
                ->flash();


            return redirect()->route('publicServices.index');
        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error('Public Service Destroy Error: ' . $e->getMessage());

            flash()
                ->translate('en')
                ->option('timeout', 2000)
                ->error($e->getMessage(), 'បញ្ហា')
                ->flash();

            return redirect()->back();
        }
    }
}
