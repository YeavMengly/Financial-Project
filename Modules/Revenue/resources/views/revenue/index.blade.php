@extends('layouts.master')
@section('css')
    <link href="{{ asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/libs/flatpickr/flatpickr.min.css') }}">
@endsection
@section('content')
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">{{ __('menus.revenue') }}
                </h4>

                <div class="page-title-right">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">{{ $data->year }}</a>
                            </li>
                            <li class="breadcrumb-item active">{{ $data->name }}</li>
                        </ol>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- end page title -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form class="row gx-3 gy-2 align-items-center mb-4 mb-lg-0" id="filter" method="GET">
                        <div class="col-sm-2">
                            <div class="form-group mb-3">
                                <label for="cboTodo" class="form-label font-size-13 text-muted">ជ្រើសរើស
                                    ស្ថានភាពចំណូល</label>

                                {{-- <label class="visually-hidden" for="cboTodo">ជ្រើសរើស កំណត់ចំណាំ</label> --}}
                                <select class="form-select" id="cboTodo" name="cboTodo">
                                    <option value="1" selected>ជ្រើសរើស កំណត់ចំណាំ</option>
                                    <option value="2">1. LACMS</option>
                                    <option value="3">2. FWCMS</option>
                                    <option value="4">3. Cam DX</option>
                                    <option value="5">4. ប្រមូលផ្ទាល់</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-2">
                            <label for="button"
                                class="form-label font-size-13 text-muted">{{ __('buttons.search') }}</label>
                            <div class="form-group mb-3 d-flex align-items-center gap-2">
                                {{-- <button type="submit" class="btn btn-primary">{{ __('buttons.search') }}</button> --}}
                                <a href="{{ url()->current() }}" class="btn btn-danger" style="width: 80px;">
                                    <i class="bi bi-arrow-clockwise"></i> {{ __('buttons.delete') }}
                                </a>
                                {{-- Export --}}
                                {{-- <a id="btnExport" href="" class="btn btn-success d-flex align-items-center px-3">

                                    <i class="bx bx-download me-1"></i>
                                    {{ __('buttons.download') }}

                                </a> --}}
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if (hasPermission('revenue.import.lacms'))
                        <div class="col-sm">
                            <div class="mb-4 d-flex flex-row gap-3">
                                {{-- <a class="btn btn-light waves-effect waves-light"
                                    href="{{ route('revenue.create', $params) }}"><i class="bx bx-plus me-1"></i>
                                    {{ __('buttons.create') }}</a> --}}

                                {{-- Import Buttons --}}
                                <div class="d-flex flex-wrap gap-2">

                                    {{-- Import LACMS --}}
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#modalImportLACMS">
                                        <i class="bx bx-data me-1"></i>
                                        Import LACMS
                                    </button>

                                    {{-- Import FWCM --}}
                                    {{-- <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#modalImportFWCM">
                                        <i class="bx bx-cloud-download me-1"></i>
                                        Import FWCM
                                    </button> --}}

                                    {{-- Import CamDX --}}
                                    {{-- <button type="button" class="btn btn-info" data-bs-toggle="modal"
                                        data-bs-target="#modalImportCamDX">
                                        <i class="bx bx-transfer me-1"></i>
                                        Import CamDX
                                    </button> --}}

                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Import Modal LACMS --}}

                    {{-- <div class="modal fade" id="modalImportLACMS" tabindex="-1" aria-labelledby="modalImportLACMSLabel"
                        aria-hidden="true">

                        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalImportLACMSLabel">
                                        <i class="bx bx-data text-primary me-1"></i>
                                        Import Public Services - LACMS
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">ជ្រើសរើសឯកសារ</label>
                                            <input type="file" class="form-control" id="lacmsFile"
                                                accept=".xlsx,.xls,.csv">
                                        </div>
                                        <div class="col-md-6 d-flex align-items-end">
                                            <button type="button" class="btn btn-primary" id="btnPreviewLACMS">
                                                <i class="bx bx-search me-1"></i> Preview Data
                                            </button>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead class="table-light text-center">
                                                <tr>
                                                    <th>ល.រ</th>
                                                    <th>រាយនាមសេវាសាធារណៈ</th>
                                                    <th>តម្លៃសេវា</th>
                                                    <th>ឯកតាអនុវត្ត</th>
                                                    <th>
                                                        <input type="checkbox" id="checkAllLACMS">
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody id="tableLACMS">
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted">
                                                        No data available
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                        បិទ
                                    </button>
                                    <button type="button" class="btn btn-success" id="btnSaveLACMS">
                                        <i class="bx bx-import me-1"></i> Import LACMS
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div> --}}

                    <div class="modal fade" id="modalImportLACMS" tabindex="-1" aria-labelledby="modalImportLACMSLabel"
                        aria-hidden="true">
                        @csrf

                        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">

                                {{-- Header --}}
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalImportLACMSLabel">
                                        <i class="bx bx-data text-primary me-1"></i>
                                        ទាញយកព័ត៌មានពី LACMS
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                {{-- Body --}}
                                <div class="modal-body">

                                    {{-- Import Information --}}
                                    <div class="card border mb-3">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">
                                                <i class="bx bx-info-circle me-1"></i>
                                                ទាញយកព័ត៌មានពី LACMS
                                            </h6>
                                        </div>

                                        <div class="card-body">
                                            <div class="row g-3">

                                                {{-- Bank Code --}}
                                                <div class="col-md-4">
                                                    <label for="lacmsBankCode" class="form-label">
                                                        Bank Code <span class="text-danger">*</span>
                                                    </label>

                                                    <select class="form-select" id="lacmsBankCode" name="bank_code"
                                                        required>
                                                        <option value="">-- Select Bank --</option>

                                                        @foreach ($banks as $bank)
                                                            <option value="{{ $bank->id }}">
                                                                {{ $bank->bank_code }} - {{ $bank->bank_name_en }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                {{-- Report Name --}}
                                                <div class="col-md-4">
                                                    <label for="lacmsReportName" class="form-label">
                                                        Report Name <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text" class="form-control" id="lacmsReportName"
                                                        name="report_name" placeholder="Enter report name" required>
                                                </div>

                                                {{-- Report Date --}}
                                                <div class="col-md-4">
                                                    <label for="lacmsReportDate" class="form-label">
                                                        Report Date <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="date" class="form-control" id="lacmsReportDate"
                                                        name="report_date" required>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    {{-- Select File --}}
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-8">
                                            <label for="lacmsFile" class="form-label">
                                                ជ្រើសរើសឯកសារ <span class="text-danger">*</span>
                                            </label>
                                            <input type="file" class="form-control" id="lacmsFile" name="source_file"
                                                accept=".xlsx,.xls,.csv" required>
                                        </div>

                                        <div class="col-md-4 d-flex align-items-end">
                                            <button type="button" class="btn btn-primary" id="btnPreviewLACMS">
                                                <i class="bx bx-search me-1"></i>
                                                Preview Data
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Preview Table --}}
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover align-middle">
                                            <thead class="table-light text-center">
                                                <tr>
                                                    <th>ល.រ</th>
                                                    <th>រាយនាមសេវាសាធារណៈ</th>
                                                    <th>តម្លៃសេវា</th>
                                                    <th>ឯកតាអនុវត្ត</th>
                                                    <th>
                                                        <input type="checkbox" id="checkAllLACMS">
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody id="tableLACMS">
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted">
                                                        No data available
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>

                                {{-- Footer --}}
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                        បិទ
                                    </button>

                                    <button type="button" class="btn btn-success" id="btnSaveLACMS">
                                        <i class="bx bx-import me-1"></i>
                                        Import LACMS
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Import Modal FWCMS --}}
                    {{-- <div class="modal fade" id="modalImportFWCM" tabindex="-1" aria-labelledby="modalImportFWCMLabel"
                        aria-hidden="true">

                        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalImportFWCMLabel">
                                        <i class="bx bx-cloud-download text-success me-1"></i>
                                        Import Public Services - FWCM
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">ជ្រើសរើសឯកសារ FWCM</label>
                                            <input type="file" class="form-control" id="fwcmFile"
                                                accept=".xlsx,.xls,.csv">
                                        </div>
                                        <div class="col-md-6 d-flex align-items-end">
                                            <button type="button" class="btn btn-primary" id="btnPreviewFWCM">
                                                <i class="bx bx-search me-1"></i> Preview Data
                                            </button>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead class="table-light text-center">
                                                <tr>
                                                    <th>ល.រ</th>
                                                    <th>Service Name</th>
                                                    <th>Service Code</th>
                                                    <th>Service Price</th>
                                                    <th>Organization</th>
                                                    <th>
                                                        <input type="checkbox" id="checkAllFWCM">
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody id="tableFWCM">
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">
                                                        No data available
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                        បិទ
                                    </button>
                                    <button type="button" class="btn btn-success" id="btnSaveFWCM">
                                        <i class="bx bx-import me-1"></i> Import FWCM
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div> --}}

                    {{-- Import Modal CamDX --}}
                    {{-- <div class="modal fade" id="modalImportCamDX" tabindex="-1" aria-labelledby="modalImportCamDXLabel"
                        aria-hidden="true">

                        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalImportCamDXLabel">
                                        <i class="bx bx-transfer text-info me-1"></i>
                                        Import Public Services - CamDX
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">ជ្រើសរើសឯកសារ CamDX</label>
                                            <input type="file" class="form-control" id="camdxFile"
                                                accept=".xlsx,.xls,.csv,.json">
                                        </div>
                                        <div class="col-md-6 d-flex align-items-end">
                                            <button type="button" class="btn btn-primary" id="btnPreviewCamDX">
                                                <i class="bx bx-search me-1"></i> Preview Data
                                            </button>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead class="table-light text-center">
                                                <tr>
                                                    <th>ល.រ</th>
                                                    <th>Service Name</th>
                                                    <th>Service ID</th>
                                                    <th>Fee</th>
                                                    <th>Provider</th>
                                                    <th>Status</th>
                                                    <th>
                                                        <input type="checkbox" id="checkAllCamDX">
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody id="tableCamDX">
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted">
                                                        No data available
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                        បិទ
                                    </button>
                                    <button type="button" class="btn btn-success" id="btnSaveCamDX">
                                        <i class="bx bx-import me-1"></i> Import CamDX
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div> --}}

                    <div class="table-responsive">
                        {!! $dataTable->table(['class' => 'table table-bordered dt-responsive  nowrap w-100']) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script src="{{ asset('assets/libs/flatpickr/flatpickr.min.js') }}"></script>

    {!! $dataTable->scripts() !!}

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cboTodoSelect = document.getElementById('cboTodo');
            const cboTodoChoices = new Choices(cboTodoSelect, {
                searchEnabled: true,
                itemSelectText: '', // Hide "Press to select"
                placeholderValue: 'ជ្រើសរើស', // Khmer placeholder
                searchPlaceholderValue: 'ស្វែងរក...', // Khmer search placeholder
                shouldSort: false
            });
        });
    </script>

    <script>
        $('#cboTodo')
            .on(
                'change keyup',
                function() {
                    $('#settlement-table').DataTable().ajax.reload();
                });
    </script>

    <script>
        $(document).ready(function() {

            console.log('========== LACMS SCRIPT LOADED ==========');

            const previewUrl = "{{ route('revenue.preview.lacams', $params) }}";
            const importUrl = "{{ route('revenue.import.lacams', $params) }}";

            let lacmsPreviewRows = [];

            console.log('Preview URL:', previewUrl);
            console.log('Import URL:', importUrl);

            // =====================================================
            // 1. GET FORM DATA
            // =====================================================

            function getLACMSFormData() {

                const formData = new FormData();

                const bankCode = $('#lacmsBankCode').val();
                const reportName = $('#lacmsReportName').val();
                const reportDate = $('#lacmsReportDate').val();
                const file = $('#lacmsFile')[0]?.files[0];

                if (!bankCode) {
                    Swal.fire('Warning', 'សូមបញ្ចូលកូដធនាគារ', 'warning');
                    return null;
                }

                if (!reportName) {
                    Swal.fire('Warning', 'សូមបញ្ចូលឈ្មោះរបាយការណ៍', 'warning');
                    return null;
                }

                if (!reportDate) {
                    Swal.fire('Warning', 'សូមជ្រើសរើសកាលវិភាគរបាយការណ៍', 'warning');
                    return null;
                }

                if (!file) {
                    Swal.fire('Warning', 'សូមជ្រើសរើសឯកសារ Excel', 'warning');
                    return null;
                }

                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
                formData.append('bank_code', bankCode);
                formData.append('report_name', reportName);
                formData.append('report_date', reportDate);
                formData.append('source_file', file);

                return formData;
            }

            // =====================================================
            // 2. PREVIEW BUTTON
            // =====================================================

            $('#btnPreviewLACMS').on('click', function(e) {

                e.preventDefault();

                console.log('========== PREVIEW CLICK ==========');

                const formData = getLACMSFormData();

                if (!formData) {
                    return;
                }

                $.ajax({
                    url: previewUrl,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,

                    beforeSend: function() {
                        $('#btnPreviewLACMS').prop('disabled', true);
                        console.log('[PREVIEW] Sending request...');
                    },

                    success: function(response) {

                        console.log('[PREVIEW] SUCCESS:', response);

                        if (!response.success) {
                            Swal.fire('Error', response.message || 'Preview failed.', 'error');
                            return;
                        }

                        lacmsPreviewRows = response.rows || [];

                        renderLACMSPreview(lacmsPreviewRows);

                        Swal.fire({
                            icon: 'success',
                            title: 'Preview completed',
                            text: lacmsPreviewRows.length + ' rows found.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },

                    error: function(xhr) {

                        console.error('[PREVIEW] ERROR STATUS:', xhr.status);
                        console.error('[PREVIEW] ERROR RESPONSE:', xhr.responseJSON || xhr
                            .responseText);

                        const response = xhr.responseJSON;

                        let message = response?.message || 'Unable to preview Excel file.';

                        if (response?.errors) {
                            message += '\n' + Object.values(response.errors).flat().join('\n');
                        }

                        Swal.fire('Preview Error', message, 'error');
                    },

                    complete: function() {
                        $('#btnPreviewLACMS').prop('disabled', false);
                        console.log('[PREVIEW] Request completed.');
                    }
                });

            });

            // =====================================================
            // 3. RENDER PREVIEW TABLE
            // =====================================================

            function renderLACMSPreview(rows) {

                const tbody = $('#tableLACMS');

                tbody.empty();

                if (!rows || rows.length === 0) {
                    tbody.html(`
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            No data available
                        </td>
                    </tr>
                `);
                    return;
                }

                rows.forEach(function(row) {

                    const tr = $('<tr>');

                    tr.append($('<td>').text(row.seq_no ?? ''));

                    tr.append($('<td>').text(row.service_code ?? ''));

                    tr.append($('<td>').text(row.service_name ?? ''));

                    tr.append($('<td>').text(row.service_fee ?? 0));

                    tr.append($('<td>').text(row.unit_qty ?? 0));

                    // Checkbox stores the actual Excel row number
                    const checkbox = $('<input>', {
                        type: 'checkbox',
                        class: 'form-check-input lacms-row-check',
                        value: row.excel_row,
                        checked: true
                    });

                    tr.append(
                        $('<td>', {
                            class: 'text-center'
                        }).append(checkbox)
                    );

                    tbody.append(tr);
                });

                // Check select-all when preview loads
                $('#checkAllLACMS').prop('checked', true);

                console.log('[PREVIEW] Rows rendered:', rows.length);
            }


            // =====================================================
            // 4. SELECT ALL CHECKBOX
            // =====================================================
            $(document).on('change', '#checkAllLACMS', function() {

                const checked = $(this).is(':checked');

                $('#tableLACMS .lacms-row-check').prop('checked', checked);

            });

            // =====================================================
            // 5. IMPORT BUTTON
            // =====================================================
            $(document).on('click', '#btnSaveLACMS', function(e) {

                e.preventDefault();

                const formData = getLACMSFormData();

                if (!formData) {
                    return;
                }

                // Get form values
                const bankCode = formData.get('bank_code');
                const reportName = formData.get('report_name');
                const reportDate = formData.get('report_date');
                const sourceFile = formData.get('source_file');

                // Validate required fields
                if (!bankCode || !reportName || !reportDate || !sourceFile) {
                    Swal.fire(
                        'Validation Warning',
                        'សូមបំពេញព័ត៌មានទាំងអស់ជាមុនសិន។',
                        'warning'
                    );
                    return;
                }

                // Validate file
                if (!(sourceFile instanceof File) || sourceFile.size === 0) {
                    Swal.fire(
                        'Validation Warning',
                        'សូមជ្រើសរើសឯកសារ Excel ជាមុនសិន។',
                        'warning'
                    );
                    return;
                }

                // Validate file extension
                const allowedExtensions = ['xlsx', 'xls', 'csv'];
                const extension = sourceFile.name.split('.').pop().toLowerCase();

                if (!allowedExtensions.includes(extension)) {
                    Swal.fire(
                        'Invalid File',
                        'អនុញ្ញាតតែឯកសារ XLSX, XLS និង CSV ប៉ុណ្ណោះ។',
                        'warning'
                    );
                    return;
                }

                // Get selected Excel rows
                const selectedRows = [];

                $('#tableLACMS input.lacms-row-check:checked').each(function() {
                    const rowNumber = parseInt($(this).val(), 10);

                    if (Number.isInteger(rowNumber) && rowNumber >= 13) {
                        selectedRows.push(rowNumber);
                    }
                });

                // Validate selected rows
                if (selectedRows.length === 0) {
                    Swal.fire(
                        'Warning',
                        'សូមជ្រើសរើសយ៉ាងហោចណាស់មួយជួរដើម្បីនាំចូល។',
                        'warning'
                    );
                    return;
                }

                // Prevent duplicate row numbers
                const uniqueRows = [...new Set(selectedRows)];

                if (uniqueRows.length !== selectedRows.length) {
                    Swal.fire(
                        'Warning',
                        'មានជួរដេកដែលបានជ្រើសរើសស្ទួនគ្នា។',
                        'warning'
                    );
                    return;
                }

                formData.append('selected_rows', JSON.stringify(uniqueRows));

                console.log('[IMPORT] Selected rows:', uniqueRows);

                // Confirm import
                Swal.fire({
                    title: 'Confirm Import',
                    html: `
                        <div class="text-start">
                            <p><strong>Bank:</strong> ${$('<div>').text(bankCode).html()}</p>
                            <p><strong>Report Date:</strong> ${$('<div>').text(reportDate).html()}</p>
                            <p><strong>File:</strong> ${$('<div>').text(sourceFile.name).html()}</p>
                            <p><strong>Selected Rows:</strong> ${uniqueRows.length}</p>
                        </div>
                        <p>តើអ្នកពិតជាចង់នាំចូលទិន្នន័យទាំងនេះមែនទេ?</p>
                    `,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Import',
                    cancelButtonText: 'Cancel'
                }).then(function(result) {

                    if (!result.isConfirmed) {
                        return;
                    }

                    $.ajax({

                        url: importUrl,
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,

                        beforeSend: function() {
                            $('#btnSaveLACMS').prop('disabled', true);
                        },

                        success: function(response) {

                            console.log('[IMPORT] SUCCESS:', response);

                            Swal.fire({
                                title: 'Success',
                                text: response.message +
                                    ' Imported: ' + response.imported_count,
                                icon: 'success'
                            }).then(function() {

                                $('#modalImportLACMS').modal('hide');

                                location.reload();

                            });

                        },

                        error: function(xhr) {

                            console.error('[IMPORT] ERROR:', xhr.responseJSON || xhr
                                .responseText);

                            let message = 'Import failed.';
                            let title = 'Import Failed';
                            let icon = 'error';

                            if (xhr.status === 422) {

                                title = 'Validation Warning';
                                icon = 'warning';

                                message = xhr.responseJSON?.message ||
                                    'Please check the submitted information.';

                                // Display individual validation errors
                                const errors = xhr.responseJSON?.errors;

                                if (errors) {
                                    const errorMessages = Object.values(errors).flat();

                                    if (errorMessages.length > 0) {
                                        message += '\n\n' + errorMessages.join('\n');
                                    }
                                }

                            } else if (xhr.status === 404) {

                                message = xhr.responseJSON?.message ||
                                    'Ministry not found.';

                            } else if (xhr.status === 500) {

                                message = xhr.responseJSON?.message ||
                                    'Server error. Please contact the administrator.';

                            }

                            Swal.fire({
                                title: title,
                                text: message,
                                icon: icon
                            });

                        },

                        complete: function() {
                            $('#btnSaveLACMS').prop('disabled', false);
                        }

                    });

                });

            });

            // =====================================================
            // 6. MODAL EVENTS
            // =====================================================

            $('#modalImportLACMS').on('shown.bs.modal', function() {

                console.log('[LACMS] Modal opened.');

            });

            $('#modalImportLACMS').on('hidden.bs.modal', function() {

                console.log('[LACMS] Modal closed.');

            });

        });
    </script>
@endsection
