<?php

namespace Modules\Revenue\App\Http\Controllers;

use App\DataTables\Revenue\InitialRevenueDataTable;
use App\DataTables\Revenue\RevenueSettlementDataTable;
use App\Http\Controllers\Controller;
use App\Models\Content\Ministry;
use App\Models\Settlement\BankCategory;
use App\Models\Settlement\SettlementItems;
use App\Models\Settlement\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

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
    public function store(Request $request): RedirectResponse
    {
        //
    }

    /**
     * Show the specified resource.
     */
    // public function show($id)
    // {
    //     return view('revenue::show');
    // }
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
    public function update(Request $request, $id): RedirectResponse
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
