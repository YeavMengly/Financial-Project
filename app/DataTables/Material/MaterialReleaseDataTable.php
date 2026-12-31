<?php

namespace App\DataTables\Material;

use App\Models\Material\MaterialRelease;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class MaterialReleaseDataTable extends DataTable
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
            ->orderColumn('stock_number', function ($query, $order) {
                $query->orderBy('parent_project.stock_number', $order)
                    ->orderByRaw("CAST(material_releases.project_id AS UNSIGNED) {$order}")
                    ->orderBy('material_releases.id', 'ASC');
            })
            ->editColumn('price', function ($row) {
                return number_format($row->price ?? 0) . ' ៛';
            })
            ->editColumn('total_price', function ($row) {
                return number_format($row->total_price ?? 0) . ' ៛';
            })
            ->editColumn('quantity_request', function ($row) {
                $num = (float) ($row->quantity_request ?? 0);
                return rtrim(rtrim(number_format($num, 2, '.', ','), '0'), '.');
            })
            ->editColumn('soft_delete', function ($soft_delete) {
                return is_null($soft_delete->deleted_at)
                    ? '<span class="badge bg-success">' . __('buttons.active') . '</span>'
                    : '<span class="badge bg-danger">' . __('buttons.deleted') . '</span>';
            })
            ->addColumn('action', function ($module) {
                return view('material::materialRelease.action', ['module' => $module]);
            })
            ->editColumn('refer', function ($row) {
                return '<div style="max-height: 40px; overflow-x: auto; white-space: normal;">' . e($row->refer) . '</div>';
            })
            ->editColumn('file', function ($row) {
                if (!$row->file) {
                    return '<span class="text-muted">-</span>';
                }
                $files = json_decode($row->file, true);
                if (is_array($files)) {
                    $html = '<ul class="list-unstyled m-0">';
                    foreach ($files as $file) {
                        $url = asset('storage/uploads/' . $file);
                        $html .= "<li><a href='" . e($url) . "' target='_blank' class='text-primary'><i class='fas fa-file-alt me-1'></i>" . e($file) . "</a></li>";
                    }
                    $html .= '</ul>';
                    return $html;
                }

                $url = asset('storage/uploads/' . $row->file);
                return "<a href='" . e($url) . "' target='_blank' class='text-primary'><i class='fas fa-file-alt me-1'></i>Preview</a>";
            })
            ->rawColumns(['note', 'refer', 'file', 'action']);
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(MaterialRelease $model, Request $request): QueryBuilder
    {
        $params = $request->params;
        $id = decode_params($params);

        $query = $model->newQuery()
            ->where('material_releases.ministry_id', $id)
            ->leftJoin('agencies', 'material_releases.agency_id', '=', 'agencies.id')
            ->leftJoin('projects as parent_project', 'material_releases.project_id', '=', 'parent_project.id')
            ->leftJoin('projects as sub_project_rel', 'material_releases.project_sub_id', '=', 'sub_project_rel.id')
            ->select([
                'material_releases.id',
                'material_releases.ministry_id',
                'material_releases.project_id',
                'agencies.name',
                'parent_project.stock_name',
                'parent_project.stock_number',
                'sub_project_rel.sub_project as sub_project',
                'material_releases.p_name',
                'material_releases.p_year',
                'material_releases.title',
                'material_releases.unit',
                'material_releases.quantity_total',
                'material_releases.quantity_request',
                'material_releases.price',
                'material_releases.total_price',
                'material_releases.source',
                'material_releases.refer',
                'material_releases.date_release',
                'material_releases.file',
                'material_releases.created_at',
                'material_releases.updated_at',
            ]);

        if ($request->filled('project')) {
            $query->where('material_releases.project_id', $request->input('project'));
        }
        if ($request->filled('companyName')) {
            $query->where('parent_project.company_name', $request->input('companyName'));
        }
        if ($request->filled('userEntry')) {
            $query->where('parent_project.user_entry', $request->input('userEntry'));
        }
        if ($request->filled('source')) {
            $query->where('material_releases.source', 'LIKE', '%' . $request->input('source') . '%');
        }
        if ($request->filled('Pname')) {
            $query->where('material_releases.p_name', 'LIKE', '%' . $request->input('Pname') . '%');
        }

        if (!$request->has('order')) {
            $query->orderBy('parent_project.stock_number', 'ASC')
                ->orderByRaw('CAST(material_releases.project_id AS UNSIGNED) ASC')
                ->orderBy('material_releases.id', 'ASC');
        }

        return $query;
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('materialrelease-table')
            ->columns($this->getColumns())
            ->parameters([
                'language' => [
                    'url' => asset('assets/lang/language.json'),
                ],
            ])
            ->ajax([
                'data' => 'function(d) {
                    d.project = $("#project").val();
                    d.companyName = $("#companyName").val();
                    d.userEntry = $("#userEntry").val();
                    d.source = $("#source").val();
                    d.Pname = $("#Pname").val();
                }',
            ])
            ->orderBy(1, 'ASC');
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex', __('tables.th.no'))
                ->width(30)->addClass('text-center align-middle')->orderable(false),
            Column::make('stock_number')->title(__('tables.th.project'))->width(80)->addClass('align-middle'),
            Column::make('p_name')->title(__('tables.th.item.name'))->width(80)->addClass('align-middle'),
            Column::make('unit')->title(__('tables.th.unit'))->width(80)->addClass('align-middle'),
            Column::make('quantity_request')->title(__('tables.th.quantity.req'))->width(80)->addClass('align-middle'),
            Column::make('price')->title(__('tables.th.price'))->width(80)->addClass('align-middle'),
            Column::make('total_price')->title(__('tables.th.total.price'))->width(80)->addClass('align-middle'),
            Column::make('title')->title(__('tables.th.title'))->width(80)->addClass('align-middle'),
            Column::make('p_year')->title(__('tables.th.pro.year'))->width(80)->addClass('align-middle'),
            Column::make('source')->title(__('tables.th.source'))->width(80)->addClass('align-middle'),
            Column::make('refer')->title(__('tables.th.refer'))->addClass('align-middle'),
            Column::make('name')->title(__('tables.th.agency'))->width(80)->addClass('align-middle'),
            Column::make('date_release')->title(__('tables.th.date.release'))->width(200)->addClass('align-middle'),
            Column::computed('action', __('tables.th.action'))
                ->exportable(false)->printable(false)->width(100)->addClass('text-center align-middle'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'MaterialRelease_' . date('YmdHis');
    }
}
