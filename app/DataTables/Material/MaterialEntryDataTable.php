<?php

namespace App\DataTables\Material;

use App\Models\Material\MaterialEntry;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class MaterialEntryDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $baseTotalsQuery = clone $query;
        $totalQtyBefore  = (clone $baseTotalsQuery)->sum('material_entries.qty');
        $totalQtyAfter   = (clone $baseTotalsQuery)->sum(
            DB::raw('CAST(material_entries.qty AS DECIMAL(18,4)) - COALESCE(material_releases_sum.total_released, 0)')
        );

        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('stock_number', fn($row) => $row->stock_number ?: '-')
            ->filterColumn('stock_number', function ($q, $keyword) {
                $q->where('projects.stock_number', 'like', "%{$keyword}%");
            })
            ->orderColumn('stock_number', function ($q, $order) {
                $q->orderBy('projects.stock_number', $order);
            })
            ->editColumn('qty_before_release', fn($row) => number_format($row->qty_before_release ?? 0))
            ->editColumn('qty_after_release', fn($row) => number_format($row->qty_after_release ?? 0))
            ->editColumn('price', fn($row) => number_format($row->price ?? 0) . ' ៛')
            ->editColumn('total_price', fn($row) => number_format($row->total_price ?? 0) . ' ៛')
            ->editColumn('soft_delete', function ($row) {
                return is_null($row->deleted_at)
                    ? '<span class="badge bg-success">' . __('buttons.active') . '</span>'
                    : '<span class="badge bg-danger">' . __('buttons.deleted') . '</span>';
            })
            ->addColumn('action', fn($module) => view('material::materialEntry.action', ['module' => $module]))
            ->rawColumns(['soft_delete', 'action'])
            ->with([
                'total_qty_before' => number_format((float) $totalQtyBefore),
                'total_qty_after'  => number_format((float) $totalQtyAfter),
            ]);
    }

    public function query(MaterialEntry $model, Request $request): QueryBuilder
    {
        $params = $request->params;
        $id     = decode_params($params);

        $releasedSubquery = DB::table('material_releases')
            ->select(
                'ministry_id',
                DB::raw('LOWER(TRIM(p_name)) as clean_pname'),
                DB::raw('SUM(quantity_request) as total_released')
            )
            ->groupBy('ministry_id', DB::raw('LOWER(TRIM(p_name))'));

        $query = $model->newQuery()
            ->where('material_entries.ministry_id', $id)
            ->leftJoin('projects', 'material_entries.project_id', '=', 'projects.id')
            ->leftJoinSub($releasedSubquery, 'material_releases_sum', function ($join) {
                $join->on(DB::raw('LOWER(TRIM(material_entries.p_name))'), '=', 'material_releases_sum.clean_pname')
                    ->on('material_entries.ministry_id', '=', 'material_releases_sum.ministry_id');
            })
            ->select([
                'material_entries.id',
                'material_entries.ministry_id',
                'material_entries.project_id',
                'material_entries.project_sub_id',
                'projects.stock_number as stock_number',
                'projects.stock_name as stock_name',
                'projects.title as project_title',
                'material_entries.p_name',
                'material_entries.p_year',
                'material_entries.unit',
                'material_entries.qty',
                'material_entries.price',
                'material_entries.total_price',
                'material_entries.source',
                'material_entries.deleted_at',
                'material_entries.created_at',
                'material_entries.updated_at',
                'material_releases_sum.total_released',
            ]);

        // Match all projects sharing the selected project's stock_number within this ministry
        $projectFilter = $request->input('project');
        if (!empty($projectFilter)) {
            $stockNumber = DB::table('projects')
                ->where('id', $projectFilter)
                ->where('ministry_id', $id)
                ->value('stock_number');

            if ($stockNumber !== null && trim((string) $stockNumber) !== '') {
                $query->where('projects.stock_number', $stockNumber);
            } else {
                $query->where('material_entries.project_id', $projectFilter);
            }
        }

        $company = trim((string) ($request->input('companyName') ?: $request->input('company_name', '')));
        if ($company !== '') {
            $query->where('projects.company_name', 'LIKE', '%' . $company . '%');
        }

        $userEntry = trim((string) ($request->input('userEntry') ?: $request->input('user_entry', '')));
        if ($userEntry !== '') {
            $query->where('projects.user_entry', 'LIKE', '%' . $userEntry . '%');
        }

        $source = trim((string) $request->input('source', ''));
        if ($source !== '') {
            $query->where('material_entries.source', 'LIKE', '%' . $source . '%');
        }

        $pname = trim((string) ($request->input('Pname') ?: $request->input('p_name', '')));
        if ($pname !== '') {
            if (ctype_digit($pname)) {
                $selectedName = DB::table('material_entries')
                    ->where('id', (int) $pname)
                    ->where('ministry_id', $id)
                    ->value('p_name');
                $pname = $selectedName ? trim((string) $selectedName) : $pname;
            }
            $query->where('material_entries.p_name', 'LIKE', '%' . $pname . '%');
        }

        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');
        if (!empty($startDate) && !empty($endDate)) {
            $query->whereBetween(DB::raw('DATE(material_entries.created_at)'), [$startDate, $endDate]);
        } elseif (!empty($startDate)) {
            $query->whereDate('material_entries.created_at', '>=', $startDate);
        } elseif (!empty($endDate)) {
            $query->whereDate('material_entries.created_at', '<=', $endDate);
        }

        return $query->orderBy('material_entries.id', 'asc');
    }
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('materialentry-table')
            ->columns($this->getColumns())
            ->orderBy(0, 'asc') // or match your ID column index
            ->parameters([
                'order' => [[0, 'asc']],
                'language' => [
                    'url' => asset('assets/lang/language.json'),
                ],
                'drawCallback' => 'function(settings) {
            var json = this.api().ajax.json();
            if (json) {
                if (json.total_qty_before !== undefined) {
                    $("#total-qty-before").html(json.total_qty_before);
                }
                if (json.total_qty_after !== undefined) {
                    $("#total-qty-after").html(json.total_qty_after);
                }
            }
        }',
            ])
            ->ajax([
                'data' => 'function(d) {
            d.project = $("#project").val();
            d.companyName = $("#companyName").val();
            d.userEntry = $("#userEntry").val();
            d.source = $("#source").val();
            d.Pname = $("#Pname").val();
            d.start_date = $("#start_date").val();
            d.end_date = $("#end_date").val();
        }',
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex', __('tables.th.no'))
                ->width(30)->addClass('text-center align-middle')->orderable(false),
            Column::make('stock_number')
                ->title(__('tables.th.stock.number')) // or 'Stock Number'
                ->width(90)
                ->addClass('text-center align-middle'),
            // Column::make('stock_name')
            //     ->title(__('tables.th.stock.name')) // or 'Project / Stock Name'
            //     ->width(140)
            //     ->addClass('align-middle text-wrap'),
            // Column::make('project_sub_id')
            //     ->title(__('tables.th.sub.pro'))
            //     ->width(100)
            //     ->addClass('align-middle text-wrap'),
            Column::make('p_name')->title(__('tables.th.item.name'))->width(80)->addClass('align-middle text-wrap'),
            Column::make('unit')->title(__('tables.th.unit'))->width(80)->addClass('align-middle'),
            Column::make('qty')->title(__('tables.th.total'))->width(90)->addClass('text-center align-middle'),
            Column::make('price')->title(__('tables.th.price'))->width(80)->addClass('align-middle'),
            Column::make('total_price')->title(__('tables.th.total.price'))->width(80)->addClass('align-middle'),
            Column::make('source')->title(__('tables.th.source'))->width(80)->addClass('align-middle'),
            Column::make('p_year')->title(__('tables.th.pro.year'))->width(80)->addClass('align-middle'),
            Column::computed('action', __('tables.th.action'))
                ->exportable(false)->printable(false)->width(100)->addClass('text-center align-middle'),
        ];
    }

    protected function filename(): string
    {
        return 'MaterialEntry_' . date('YmdHis');
    }
}
