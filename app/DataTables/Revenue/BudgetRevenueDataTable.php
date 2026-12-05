<?php

namespace App\DataTables\Revenue;

use App\Models\Revenue\RevenueSource;
use App\Models\Settlement\Store;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Illuminate\Http\Request;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Support\Facades\Storage;

class BudgetRevenueDataTable extends DataTable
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
            ->editColumn('agency', function ($row) {
                return '<strong>' . $row->agency_no  . '</strong><br/><hr/>' . $row->agency_name;
            })
            ->editColumn('budget', function ($row) {
                return number_format($row->budget ?? 0) . ' ៛';
            })
            ->editColumn('transaction_date', function ($row) {
                $active =  Carbon::parse($row->transaction_date)->format('Y-m-d');

                return $active;
            })
            ->editColumn('request_date', function ($row) {
                $active =  Carbon::parse($row->request_date)->format('Y-m-d');

                return $active;
            })
            ->editColumn('legal_date', function ($row) {
                $active =  Carbon::parse($row->legal_date)->format('Y-m-d');

                return $active;
            })
            ->editColumn('soft_delete', function ($soft_delete) {
                $active = (is_null($soft_delete->deleted_at)) ? '<span class="badge bg-success">' . __('buttons.active') . '</span>' : '<span class="badge bg-danger">' . __('buttons.deleted') . '</span>';
                $active = $active . '<br />' . Carbon::parse($soft_delete->created_at)->format('Y-m-d  h:i:s A');

                return $active;
            })
            ->editColumn('name_kh', function ($row) {
                return $row->name_kh ?? '-';
            })
            ->addColumn('action', function ($module) {
                return view('revenue::budgetRevenue.action', ['module' => $module]);
            })
            ->editColumn('is_archived', function ($module) {
                $notes = ($module->is_archived == 2) ? '<button class="btn btn-sm btn-outline-success">បានបញ្ចប់</button>' : '<button class="btn btn-sm btn-outline-primary">កំពុងធ្វើ</button>';

                return $notes;
            })
            ->editColumn('attachments', function ($row) {
                if (
                    empty($row->attachments) ||
                    !Storage::disk('public')->exists($row->attachments)
                ) {
                    return '<span class="text-muted">-</span>';
                }

                $url = asset('storage/' . $row->attachments);

                return "<a href='{$url}' target='_blank' class='text-primary'>
        <i class='fas fa-file-alt me-1'></i> Preview
    </a>";
            })
            ->rawColumns(['soft_delete', 'description', 'attachments', 'agency', 'is_archived']);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Store $model, Request $request): QueryBuilder
    {
        $params = $request->params;
        $id = decode_params($params);

        $model = $model->newQuery();
        $model->withTrashed();

        // ===== FIXED CONDITION =====

        // ===== SELECT =====
        $model->select([
            'stores.id',
            'stores.ministry_id',
            'stores.bank_code',
            'stores.report_name',
            'stores.report_date',
            'stores.created_at',
            'stores.deleted_at',
        ]);
        $model->orderBy('stores.created_at', 'asc');

        return $model;
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->parameters([
                'language' => [
                    'url' => asset('assets/lang/language.json'),
                ],
            ])
            ->ajax([
                'data' => 'function(d) {
                    d.params = "' . request()->params . '";
                
                }',
            ])
            ->initComplete('function () {
                $("#filter").submit(function(event) {
                    event.preventDefault();
                    $("#budgetvoucher-table").DataTable().ajax.reload();
                });
            }')
            ->setTableId('budgetvoucher-table')
            ->columns($this->getColumns());
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex', __('tables.th.no'))
                ->width(30)->addClass('text-center align-middle')->orderable(false),
            Column::computed('is_archived')->title(__('Task'))->width(100)->addClass('text-center align-middle'),
            Column::make('code')->title(__('tables.th.code'))->width(80)->addClass('align-middle'),
            Column::computed('soft_delete')->title(__('tables.th.status'))->width(100)->addClass('text-center align-middle'),
            Column::computed('action', __('tables.th.action'))
                ->exportable(false)->printable(false)->width(100)->addClass('text-center align-middle'),
        ];
    }


    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'BudgetRevenue_' . date('YmdHis');
    }
}
