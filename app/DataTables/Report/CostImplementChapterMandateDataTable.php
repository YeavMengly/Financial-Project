<?php

namespace App\DataTables\Report;

use App\Models\BeginCredit\BeginMandate;
use App\Models\Content\Chapter;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CostImplementChapterMandateDataTable extends DataTable
{
    private function getMinistryId()
    {
        $ministryId = request('ministry_id');
        $year       = request('yearFilter');

        if ($ministryId) {
            return $ministryId;
        }

        if ($year) {
            return DB::table('ministries')
                ->where('year', $year)
                ->value('id');
        }

        return DB::table('ministries')
            ->where('year', date('Y'));
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        // 1. Wrap the grouped query in a subquery so SUM() adds ALL chapters together accurately
        $subQuery = clone $query;
        $subQuery->getQuery()->orders = null;
        $subQuery->getQuery()->limit = null;
        $subQuery->getQuery()->offset = null;

        $total = DB::query()
            ->fromSub($subQuery, 'sub')
            ->selectRaw('
            COALESCE(SUM(fin_law), 0) as fin_law,
            COALESCE(SUM(new_credit_status), 0) as new_credit_status,
            COALESCE(SUM(early_balance), 0) as early_balance,
            COALESCE(SUM(apply), 0) as apply
        ')
            ->first();

        // 2. Calculate Totals using your exact table formulas (7 = 4 + 5, 9 = 2 - 7)
        $rawFinLaw       = (float) ($total->fin_law ?? 0);
        $rawNewCredit    = (float) ($total->new_credit_status ?? 0);
        $rawEarlyBalance = (float) ($total->early_balance ?? 0);
        $rawApply        = (float) ($total->apply ?? 0);

        $rawCredit       = $rawEarlyBalance + $rawApply; // ៧ = ៤ + ៥ (បូកយោង)
        $rawBalance      = $rawFinLaw - $rawCredit;      // ៩ = ២ - ៧ (នៅសល់)

        $totals = [
            'fin_law'           => $rawFinLaw,
            'new_credit_status' => $rawNewCredit,
            'early_balance'     => $rawEarlyBalance,
            'apply'             => $rawApply,
            'apply_percent'     => $rawFinLaw > 0 ? ($rawApply / $rawFinLaw) * 100 : 0,   // ៦ = ៥ / ២
            'credit'            => $rawCredit,
            'credit_percent'    => $rawFinLaw > 0 ? ($rawCredit / $rawFinLaw) * 100 : 0,  // ៨ = ៧ / ២
            'deadline_balance'  => $rawBalance,
            'remaining_percent' => $rawFinLaw > 0 ? ($rawBalance / $rawFinLaw) * 100 : 0, // ១០ = ៩ / ២
        ];

        return (new EloquentDataTable($query))
            ->addColumn('chapter', function ($row) {
                return 'ជំពូកទី ' . $row->no;
            })
            ->editColumn('fin_law', function ($row) {
                return number_format($row->fin_law ?? 0) . ' ៛';
            })
            ->editColumn('new_credit_status', function ($row) {
                return number_format($row->new_credit_status ?? 0) . ' ៛';
            })
            ->editColumn('early_balance', function ($row) {
                return number_format($row->early_balance ?? 0) . ' ៛';
            })
            ->editColumn('apply', function ($row) {
                return number_format($row->apply ?? 0) . ' ៛';
            })
            ->addColumn('apply_percent', function ($row) {
                $finLaw = (float) ($row->fin_law ?? 0);
                $apply  = (float) ($row->apply ?? 0);
                $val    = $finLaw > 0 ? ($apply / $finLaw) * 100 : 0;
                return number_format($val, 2, '.', ',') . '%';
            })
            ->addColumn('credit', function ($row) {
                // ៧ = ៤ + ៥ (បូកយោង)
                $credit = (float) ($row->early_balance ?? 0) + (float) ($row->apply ?? 0);
                return number_format($credit) . ' ៛';
            })
            ->addColumn('credit_percent', function ($row) {
                // ៨ = ៧ / ២
                $finLaw = (float) ($row->fin_law ?? 0);
                $credit = (float) ($row->early_balance ?? 0) + (float) ($row->apply ?? 0);
                $val    = $finLaw > 0 ? ($credit / $finLaw) * 100 : 0;
                return number_format($val, 2, '.', ',') . '%';
            })
            ->addColumn('deadline_balance', function ($row) {
                // ៩ = ២ - ៧ (នៅសល់)
                $finLaw  = (float) ($row->fin_law ?? 0);
                $credit  = (float) ($row->early_balance ?? 0) + (float) ($row->apply ?? 0);
                $balance = $finLaw - $credit;
                return number_format($balance) . ' ៛';
            })
            ->addColumn('remaining_percent', function ($row) {
                // ១០ = ៩ / ២
                $finLaw  = (float) ($row->fin_law ?? 0);
                $credit  = (float) ($row->early_balance ?? 0) + (float) ($row->apply ?? 0);
                $balance = $finLaw - $credit;
                $val     = $finLaw > 0 ? ($balance / $finLaw) * 100 : 0;
                return number_format($val, 2, '.', ',') . '%';
            })
            ->with('totals', $totals)
            ->rawColumns(['chapter'])
            ->setRowId('no');
    }

    public function query(Chapter $model): QueryBuilder
    {
        $ministryId = $this->getMinistryId();

        return $model->newQuery()
            ->join('begin_mandates', function ($join) {
                $join->on('chapters.no', '=', 'begin_mandates.chapter_id')
                    ->on('chapters.ministry_id', '=', 'begin_mandates.ministry_id');
            })
            ->when($ministryId, function ($q) use ($ministryId) {
                $q->where('chapters.ministry_id', $ministryId);
            })
            ->select([
                'chapters.no as no',
                DB::raw('COALESCE(SUM(begin_mandates.fin_law), 0) as fin_law'),
                DB::raw('COALESCE(SUM(begin_mandates.new_credit_status), 0) as new_credit_status'),
                DB::raw('COALESCE(SUM(begin_mandates.early_balance), 0) as early_balance'),
                DB::raw('COALESCE(SUM(begin_mandates.apply), 0) as apply'),
            ])
            ->groupBy('chapters.no')
            ->orderBy('chapters.no', 'DESC');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('costimplementchaptermandate-table')
            ->ajax([
                'url'  => route('cost.implement.chapterMandate.index'),
                'type' => 'GET',
                'data' => 'function(d) {
                    d.yearFilter = $("#yearFilter").val();
                    d.ministry_id = $("#yearFilter option:selected").data("ministry-id") || $("#ministryFilter").val() || $("select[name=\"ministry_id\"]").val();
                }',
            ])
            ->parameters([
                'processing' => true,
                'serverSide' => true,
                'autoWidth'  => false,
                'ordering'   => false,
                'responsive' => false,
                'scrollX'    => false,
                'language'   => [
                    'url' => asset('assets/lang/language.json'),
                ],
            ])
            ->columns($this->getColumns());
    }

    public function getColumns(): array
    {
        return [
            Column::computed('chapter')->data('chapter')->name('chapter')->title('')->addClass('text-center'),
            Column::make('fin_law')->data('fin_law')->name('fin_law')->title('')->addClass('text-end'),
            Column::make('new_credit_status')->data('new_credit_status')->name('new_credit_status')->title('')->addClass('text-end'),
            Column::make('early_balance')->data('early_balance')->name('early_balance')->title('')->addClass('text-end'),
            Column::make('apply')->data('apply')->name('apply')->title('')->addClass('text-end'),
            Column::computed('apply_percent')->data('apply_percent')->name('apply_percent')->title('')->addClass('text-end'),
            Column::make('credit')->data('credit')->name('credit')->title('')->addClass('text-end'),
            Column::computed('credit_percent')->data('credit_percent')->name('credit_percent')->title('')->addClass('text-end'),
            Column::make('deadline_balance')->data('deadline_balance')->name('deadline_balance')->title('')->addClass('text-end'),
            Column::computed('remaining_percent')->data('remaining_percent')->name('remaining_percent')->title('')->addClass('text-end'),
        ];
    }

    protected function filename(): string
    {
        return 'CostImplementChapterMandate_' . date('YmdHis');
    }
}
