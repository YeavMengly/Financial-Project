<?php

namespace App\DataTables\Revenue;

use App\Models\Content\PublicService;
use App\Models\RevenueSettlementReport;
use App\Models\Settlement\SettlementItems;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class RevenueSettlementReportDataTable extends DataTable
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

            // System Name
            ->editColumn('system_name', function ($row) {
                $systems = [
                    1 => 'LACMS',
                    2 => 'FWCMS',
                    3 => 'CamDX',
                    4 => 'ប្រមូលផ្ទាល់',
                ];

                return $systems[$row->system_name] ?? '-';
            })

            // Public Service
            // ->editColumn(
            //     'service_price',
            //     fn($row) =>
            //     number_format($row->service_price ?? 0, 0)
            // )

            ->editColumn(
                'percentage_national',
                fn($row) =>
                number_format($row->percentage_national ?? 0, 2) . '%'
            )
            ->editColumn(
                'percentage_mlvt',
                fn($row) =>
                number_format($row->percentage_mlvt ?? 0, 2) . '%'
            )
            ->editColumn(
                'percentage_pfm',
                fn($row) =>
                number_format($row->percentage_pfm ?? 0, 2) . '%'
            )
            ->editColumn(
                'percentage_interior',
                fn($row) =>
                number_format($row->percentage_interior ?? 0, 2) . '%'
            )
            ->editColumn(
                'percentage_mef',
                fn($row) =>
                number_format($row->percentage_mef ?? 0, 2) . '%'
            )

            // Settlement Items
            ->editColumn(
                'total_unit_qty',
                fn($row) =>
                number_format($row->total_unit_qty ?? 0)
            )
            ->editColumn(
                'total_paid',
                fn($row) =>
                number_format($row->total_paid ?? 0, 0)
            )
            ->editColumn(
                'total_national',
                fn($row) =>
                number_format($row->total_national ?? 0, 0)
            )
            ->editColumn(
                'total_mlvt',
                fn($row) =>
                number_format($row->total_mlvt ?? 0, 0)
            )
            ->editColumn(
                'total_pfm',
                fn($row) =>
                number_format($row->total_pfm ?? 0, 0)
            )
            ->editColumn(
                'total_interior',
                fn($row) =>
                number_format($row->total_interior ?? 0, 0)
            )
            ->editColumn(
                'total_mef',
                fn($row) =>
                number_format($row->total_mef ?? 0, 0)
            )
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(PublicService $model): QueryBuilder
    {
        return $model->newQuery()
            ->leftJoin(
                'settlement_items',
                'public_services.service_code',
                '=',
                'settlement_items.service_code'
            )
            ->select([
                'public_services.id',
                'public_services.service_code',
                'public_services.service_name',
                'public_services.service_price',
                'public_services.account_sub_id',
                'public_services.system_name',
                'public_services.percentage_national',
                'public_services.percentage_mlvt',
                'public_services.percentage_pfm',
                'public_services.percentage_interior',
                'public_services.percentage_mef',

                DB::raw('COALESCE(SUM(settlement_items.unit_qty), 0) as total_unit_qty'),
                DB::raw('COALESCE(SUM(settlement_items.total_paid), 0) as total_paid'),
                DB::raw('COALESCE(SUM(settlement_items.alloc_national), 0) as total_national'),
                DB::raw('COALESCE(SUM(settlement_items.alloc_mlvt), 0) as total_mlvt'),
                DB::raw('COALESCE(SUM(settlement_items.alloc_pfm), 0) as total_pfm'),
                DB::raw('COALESCE(SUM(settlement_items.alloc_interior), 0) as total_interior'),
                DB::raw('COALESCE(SUM(settlement_items.alloc_mef), 0) as total_mef'),
            ])
            ->groupBy(
                'public_services.id',
                'public_services.service_code',
                'public_services.service_name',
                'public_services.service_price',
                'public_services.account_sub_id',
                'public_services.system_name',
                'public_services.percentage_national',
                'public_services.percentage_mlvt',
                'public_services.percentage_pfm',
                'public_services.percentage_interior',
                'public_services.percentage_mef',
            );
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('revenuesettlementreport-table')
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
            ->minifiedAjax()
            //->dom('Bfrtip')
            ->orderBy(1)
            ->selectStyleSingle()
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make('print'),
                Button::make('reset'),
                Button::make('reload')
            ]);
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


            // Public Services
            // Column::make('id')
            //     ->title('ID'),

            // Column::computed('system_name')
            //     ->title('ប្រព័ន្ធប្រមូលចំណូល')
            //     ->addClass('text-center'),

            Column::make('account_sub_id')
                ->title('Account Sub ID'),

            Column::make('service_code')
                ->title('Service Code'),

            // Column::make('service_name')
            //     ->title('Service Name'),

            // Column::make('service_price')
            //     ->title('Service Price'),

            // Column::make('max_service_time')
            //     ->title('Max Service Time'),

            // Column::make('expired_as_month')
            //     ->title('Expired As Month'),

            // Column::make('expired')
            //     ->title('Expired'),

            // Public Service Allocation Percentages
            Column::make('total_national')
                ->title('National Allocation'),

            Column::make('percentage_national')
                ->title('National (%)'),

            Column::make('total_mlvt')
                ->title('MLVT Allocation'),

            Column::make('percentage_mlvt')
                ->title('MLVT (%)'),

            Column::make('total_pfm')
                ->title('PFM Allocation'),

            Column::make('percentage_pfm')
                ->title('PFM (%)'),

            Column::make('total_mef')
                ->title('MEF Allocation'),

            Column::make('percentage_mef')
                ->title('MEF (%)'),

            Column::make('total_interior')
                ->title('Interior Allocation'),

            Column::make('percentage_interior')
                ->title('Interior (%)'),

            // Settlement Items (Aggregated)
            Column::make('total_unit_qty')
                ->title('Total Quantity'),

            Column::make('total_paid')
                ->title('Total Paid'),

            // Column::make('created_at')
            //     ->title('Created At'),

            // Column::make('updated_at')
            //     ->title('Updated At'),

            // Column::computed('action', __('tables.th.action'))
            //     ->exportable(false)
            //     ->printable(false)
            //     ->width(100)
            //     ->addClass('text-center align-middle'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'RevenueSettlementReport_' . date('YmdHis');
    }
}
