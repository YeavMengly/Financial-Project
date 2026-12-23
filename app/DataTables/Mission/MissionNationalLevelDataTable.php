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
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('total_amount', function ($row) {
                return number_format((float) $row->total_amount);
            })
            ->addColumn('action', 'missionnationallevel.action')
            ->setRowId('employee_id');
    }

    /**
     * Get the query source of dataTable (unique by employee & province).
     */
    public function query(Mission $model, Request $request): QueryBuilder
    {
        $query = $model->newQuery()
            ->join('mission_employees', 'mission_employees.mission_id', '=', 'missions.id')
            ->leftJoin('employees', 'employees.id', '=', 'mission_employees.employee_id')
            ->leftJoin('provinces', 'provinces.id', '=', 'missions.province_id')
            ->select([
                'mission_employees.employee_id',
                'missions.province_id',
                DB::raw('employees.name_kh as employee_name'),
                DB::raw('provinces.name as province_name'),
                DB::raw('COUNT(mission_employees.id) as employee_count'),
                DB::raw('COALESCE(SUM(mission_employees.total), 0) as total_amount'),
            ])
            ->groupBy(
                'mission_employees.employee_id',
                'missions.province_id',
                'employees.name_kh',
                'provinces.name'
            );

        // Faster than whereYear() — allows MySQL to use an index on start_date
        if ($request->filled('year')) {
            $year = (int) $request->input('year');
            $query->whereBetween('missions.start_date', [
                "{$year}-01-01",
                "{$year}-12-31",
            ]);
        }

        if ($request->filled('start_date')) {
            $query->where('missions.start_date', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->where('missions.end_date', '<=', $request->input('end_date'));
        }

        return $query;
    }

    /**
     * HTML builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('missionnationallevel-table')
            ->parameters([
                'language' => [
                    'url' => asset('assets/lang/language.json'),
                ],
                'footerCallback' => 'function (row, data, start, end, display) {
                    let api = this.api();

                    let intVal = function (i) {
                        if (typeof i === "string") {
                            return parseFloat(i.replace(/[,]/g, "")) || 0;
                        }
                        return typeof i === "number" ? i : 0;
                    };

                    // Sum total_amount on the current page (column index 4)
                    let pageTotal = api
                        .column(4, { page: "current" })
                        .data()
                        .reduce(function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    // Update footer cells (index 3 = label, index 4 = total)
                    $(api.column(3).footer()).html("សរុប / Total:");
                    $(api.column(4).footer()).html(
                        pageTotal.toLocaleString("en-US", {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        })
                    );
                }',
            ])
            ->ajax([
                'data' => 'function(d) {
                    d.year = $("#ministryFilter").val();
                    d.cboTodo = $("#cboTodo").val();
                    d.start_date = $("#start_date").val();
                    d.end_date = $("#end_date").val();
                }',
            ])
            ->initComplete('function () {
                $("#filter").submit(function(event) {
                    event.preventDefault();
                    $("#missionnationallevel-table").DataTable().ajax.reload();
                });

                $("#ministryFilter").on("change", function() {
                    $("#missionnationallevel-table").DataTable().ajax.reload();
                });
            }')
            ->columns($this->getColumns());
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

            Column::make('employee_name')
                ->name('employees.name_kh')
                ->title(__('tables.th.name.kh'))
                ->width(150)
                ->addClass('align-middle'),

            Column::make('province_name')
                ->name('provinces.name')
                ->title(__('tables.th.province'))
                ->width(150)
                ->addClass('align-middle'),

            Column::make('employee_count')
                ->title(__('tables.th.quantity'))
                ->width(100)
                ->addClass('align-middle text-center')
                ->searchable(false),

            Column::make('total_amount')
                ->title(__('tables.th.cost.total'))
                ->width(150)
                ->addClass('align-middle text-end')
                ->searchable(false)
                ->footer('0.00'),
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
