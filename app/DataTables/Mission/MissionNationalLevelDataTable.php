<?php

namespace App\DataTables\Mission;

use App\Models\Mission\Mission;
use App\Models\MissionNationalLevel;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Illuminate\Http\Request;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class MissionNationalLevelDataTable extends DataTable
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
            ->addColumn('action', 'missionnationallevel.action')
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */

    public function query(Mission $model, Request $request): QueryBuilder
    {
        return $model->newQuery();
    }


    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('missionnationallevel-table')
            ->parameters([
                'language' => [
                    'url' => asset('assets/lang/language.json'),
                ],
            ])
            ->ajax([
                'data' => 'function(d) {
                   d.cboTodo = $("#cboTodo").val();
                    d.start_date = $("#start_date").val();
                    d.end_date = $("#end_date").val();
                }',
            ])
            ->initComplete('function () {
                $("#filter").submit(function(event) {
                    event.preventDefault();
                    $("#budgetmandate-table").DataTable().ajax.reload();
                });
            }')->columns($this->getColumns());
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

            // Column::make('employee_title')
            //     ->title(__('tables.th.name.kh'))
            //     ->width(120)
            //     ->addClass('align-middle'),

            // Column::make('employee_name')
            //     ->title(__('tables.th.name.kh'))
            //     ->width(120)
            //     ->addClass('align-middle'),

            // Column::make('province_name')
            //     ->title(__('tables.th.province'))
            //     ->width(120)
            //     ->addClass('align-middle'),

            // Column::make('employee_count')
            //     ->title(__('tables.th.quantity'))
            //     ->width(120)
            //     ->addClass('align-middle text-center'),

            // Column::make('total_amount')
            //     ->title(__('tables.th.cost.total'))
            //     ->width(150)
            //     ->addClass('align-middle text-end'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'MissionNationalLevel_' . date('YmdHis');
    }
}
