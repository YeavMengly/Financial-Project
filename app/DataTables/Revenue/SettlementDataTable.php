<?php

namespace App\DataTables\Revenue;

use App\Models\Settlement;
use App\Models\Settlement\SettlementItems;
use App\Models\Settlement\Store;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class SettlementDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            ->addColumn('dateTime', function ($module) {
                return Carbon::parse($module->created_at)
                    ->format('Y-m-d h:i:s A');
            })

            ->addColumn('action', function ($module) {

                logger()->info('Store Data:', $module->toArray());

                return view('revenue::revenue.action', [
                    'module' => $module
                ]);
            })
            ->rawColumns(['id', 'dateTime', 'action']);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Store $model, Request $request): QueryBuilder
    {
        // ===== Fetch Parameters =====
        $params = request()->params;
        $id = decode_params($params);

        $model = $model->newQuery();

        $model->leftJoin('bank_categories', 'stores.bank_categorie_id', '=', 'bank_categories.id');

        $model->where('stores.ministry_id', $id);

        if ($request->cboTodo) {
            if ($request->cboTodo == 2) {
                $model->where('stores.system_name', 'LACMS');
            } elseif ($request->cboTodo == 3) {
                $model->where('stores.system_name', 'FWCMS');
            } elseif ($request->cboTodo == 4) {
                $model->where('stores.system_name', 'Cam DX');
            } elseif ($request->cboTodo == 5) {
                $model->where('stores.system_name', 'ប្រមូលផ្ទាល់');
            }
        } else {
            $model->where('stores.system_name', 1);
        }

        $model->select([
            'stores.id as store_id',
            'stores.system_name',
            'stores.report_name',
            'stores.report_date',
            'bank_categories.bank_name',
        ]);

        // $model->orderBy('settlement_items.seq_no', 'ASC');
        return $model;
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('settlement-table')
            ->parameters([
                'language' => [
                    'url' => asset('assets/lang/language.json'),
                ],
            ])
            ->ajax([
                'data' => 'function(d) {
                d.cboTodo        = $("#cboTodo").val();
            }',
            ])
            ->columns($this->getColumns())
            ->orderBy(2, 'ASC');
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')
                ->title(__('tables.th.no'))
                ->width(50)
                ->addClass('text-center align-middle')
                ->orderable(false)
                ->searchable(false),

            Column::make('system_name')
                ->title(__('tables.th.system_name'))
                ->width(150)
                ->addClass('align-middle'),

            Column::make('bank_name')
                ->title(__('tables.th.bank_code'))
                ->width(150)
                ->addClass('align-middle'),

            Column::make('report_name')
                ->title(__('tables.th.report_name'))
                ->width(150)
                ->addClass('align-middle'),

            Column::make('report_date')
                ->title(__('tables.th.report_date'))
                ->width(150)
                ->addClass('align-middle'),

            Column::make('dateTime')
                ->title(__('tables.th.createdAt'))
                ->width(180)
                ->addClass('align-middle'),

            Column::computed('action', __('tables.th.action'))
                ->exportable(false)
                ->printable(false)
                ->width(120)
                ->addClass('text-center align-middle'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Settlement_' . date('YmdHis');
    }
}
