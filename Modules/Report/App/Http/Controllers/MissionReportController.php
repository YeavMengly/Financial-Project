<?php

namespace Modules\Report\App\Http\Controllers;

use App\DataTables\Mission\MissionNationalLevelDataTable;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class MissionReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(MissionNationalLevelDataTable $dataTable, Request $request)
    {
        $ministries = DB::table('ministries')
            ->select('id', 'no', 'year', 'title', 'refer', 'name')
            ->orderBy('year', 'desc')
            ->get();

        $defaultYear = $ministries->first()->year ?? date('Y');

        $year = $request->filled('year')
            ? $request->input('year')
            : $defaultYear;

        return $dataTable->render('report::report.mission.index', [
            'ministries' => $ministries,
            'selectedYear' => $year,
        ]);
    }
}
