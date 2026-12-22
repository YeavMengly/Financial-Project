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
                                    {{-- <option value="4">3. Cam DX</option> --}}
                                    {{-- <option value="5">4. ប្រមូលផ្ទាល់</option> --}}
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
                    @if (hasPermission('revenueSettlement.create'))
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
                                        {{ __('buttons.lacms') }}
                                    </button>

                                    {{-- Import FWCM --}}
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#modalImportFWCMS">
                                        <i class="bx bx-cloud-download me-1"></i>
                                        {{ __('buttons.fwcms') }}
                                    </button>

                                    {{-- Import CamDX --}}
                                    {{-- <button type="button" class="btn btn-info" data-bs-toggle="modal"
                                        data-bs-target="#modalImportCamDX">
                                        <i class="bx bx-transfer me-1"></i>
                                        {{__('buttons.camdx')}}
                                    </button> --}}

                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- LACMS IMPORT MODAL --}}
                    <div class="modal fade" id="modalImportLACMS" tabindex="-1" aria-labelledby="modalImportLACMSLabel"
                        aria-hidden="true">

                        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">

                                {{-- Modal Header --}}
                                <div class="modal-header bg-primary text-white">

                                    <h5 class="modal-title" id="modalImportLACMSLabel">
                                        <i class="fas fa-file-import me-2"></i>
                                        {{ __('labels.import.lacms') }}
                                    </h5>

                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close">
                                    </button>

                                </div>

                                {{-- Modal Body --}}
                                <div class="modal-body">

                                    {{-- Import Information --}}
                                    <div class="card mb-3">

                                        <div class="card-header bg-light">
                                            <strong>
                                                <i class="fas fa-info-circle me-1"></i>
                                                ព័ត៌មានរបាយការណ៍ប្រចាំថ្ងៃ
                                            </strong>
                                        </div>

                                        <div class="card-body">

                                            <div class="row g-3">

                                                {{-- Bank Code --}}
                                                <div class="col-md-6">

                                                    <label for="lacmsBankCode" class="form-label">
                                                        ធនាគារ <span class="text-danger">*</span>
                                                    </label>

                                                    <select class="form-select" id="lacmsBankCode" name="bank_code"
                                                        required>

                                                        <option value="">-- ជ្រើសរើសធនាគារ --</option>

                                                        @foreach ($banks as $bank)
                                                            <option value="{{ $bank->id }}">
                                                                {{ $bank->bank_code }} -
                                                                {{ $bank->bank_name_en }}
                                                            </option>
                                                        @endforeach

                                                    </select>

                                                </div>

                                                {{-- Excel File --}}
                                                <div class="col-md-6">

                                                    <label for="lacmsFile" class="form-label">
                                                        ឯកសារ Excel
                                                        <span class="text-danger">*</span>
                                                    </label>

                                                    <input type="file" class="form-control" id="lacmsFile"
                                                        name="source_file" accept=".xlsx,.xls,.csv" required>

                                                    <small class="text-muted">
                                                        គាំទ្រឯកសារ XLSX, XLS និង CSV។
                                                        ទំហំអតិបរមា 10 MB។
                                                    </small>

                                                </div>

                                                <div class="col-md-6">
                                                    <label for="lacmsReportName" class="form-label">ឈ្មោះរបាយការណ៍</label>
                                                    <input type="text" class="form-control" id="lacmsReportName"
                                                        readonly>
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="lacmsReportDate"
                                                        class="form-label">កាលបរិច្ឆេទរបាយការណ៍</label>
                                                    <input type="text" class="form-control" id="lacmsReportDate"
                                                        readonly>
                                                </div>

                                            </div>

                                        </div>
                                    </div>

                                    {{-- Preview Section --}}
                                    <div class="card">

                                        <div
                                            class="card-header bg-light d-flex justify-content-between align-items-center">

                                            <strong>
                                                <i class="fas fa-table me-1"></i>
                                                ពិនិត្យទិន្នន័យ LACMS
                                            </strong>

                                            <span class="badge bg-secondary" id="lacmsPreviewCount">
                                                0 Rows
                                            </span>

                                        </div>

                                        <div class="card-body p-0">

                                            <div class="table-responsive">

                                                <table class="table table-bordered table-hover table-sm align-middle mb-0"
                                                    id="lacmsPreviewTable">

                                                    <thead class="table-light text-center">

                                                        <tr>
                                                            <th style="min-width:60px;">ល.រ</th>
                                                            <th style="min-width:130px;">លេខកូដសេវា</th>
                                                            <th style="min-width:250px;">រាយនាមសេវាសាធារណៈ</th>
                                                            <th style="min-width:130px;">តម្លៃសេវា</th>
                                                            <th style="min-width:130px;">ឯកតាអនុវត្ត</th>
                                                            <th>ស្ថានភាព</th>
                                                            <th>សារបញ្ជាក់</th>
                                                            <th style="min-width:60px;">
                                                                <input type="checkbox" class="form-check-input"
                                                                    id="checkAllLACMS">
                                                            </th>
                                                        </tr>

                                                    </thead>

                                                    <tbody id="tableLACMS">

                                                        <tr>
                                                            <td colspan="8" class="text-center text-muted py-4">

                                                                <i class="fas fa-file-excel fa-2x mb-2"></i>

                                                                <div>
                                                                    សូមជ្រើសរើសឯកសារ Excel
                                                                    រួចចុច Preview ដើម្បីពិនិត្យទិន្នន័យ។
                                                                </div>

                                                            </td>
                                                        </tr>

                                                    </tbody>

                                                </table>

                                            </div>

                                        </div>
                                    </div>

                                    {{-- Preview Information --}}
                                    <div class="alert alert-info mt-3 mb-0">

                                        <i class="fas fa-info-circle me-1"></i>

                                        <strong>ចំណាំ៖</strong>

                                        សូមពិនិត្យលេខកូដសេវា ឈ្មោះសេវាសាធារណៈ
                                        តម្លៃសេវា និងចំនួនឯកតា មុនពេលនាំចូលទិន្នន័យ។

                                    </div>

                                </div>

                                {{-- Modal Footer --}}
                                <div class="modal-footer">

                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                                        <i class="fas fa-times me-1"></i>
                                        បិទ

                                    </button>

                                    <button type="button" class="btn btn-info text-white" id="btnPreviewLACMS">

                                        <i class="fas fa-eye me-1"></i>
                                        Preview

                                    </button>

                                    <button type="button" class="btn btn-success" id="btnSaveLACMS" disabled>

                                        <i class="fas fa-save me-1"></i>
                                        នាំចូលទិន្នន័យ

                                    </button>

                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Import Modal FWCMS --}}


                    {{-- FWCM IMPORT MODAL --}}

                    <div class="modal fade" id="modalImportFWCMS" tabindex="-1" aria-labelledby="modalImportFWCMSLabel"
                        aria-hidden="true">

                        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

                            <div class="modal-content">

                                {{-- Modal Header --}}
                                <div class="modal-header bg-primary text-white">

                                    <h5 class="modal-title" id="modalImportFWCMSLabel">
                                        <i class="fas fa-file-import me-2"></i>
                                        {{ __('labels.import.fwcms') }}
                                    </h5>

                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close">
                                    </button>

                                </div>

                                {{-- Modal Body --}}
                                <div class="modal-body">

                                    {{-- Report Information --}}
                                    <div class="card mb-3">

                                        <div class="card-header bg-light">
                                            <strong>
                                                <i class="fas fa-info-circle me-1"></i>
                                                Report Information
                                            </strong>
                                        </div>

                                        <div class="card-body">

                                            <div class="row g-3">

                                                {{-- Bank Code --}}
                                                <div class="col-md-4">
                                                    <label for="fwcmsBankCode" class="form-label">
                                                        Bank <span class="text-danger">*</span>
                                                    </label>

                                                    <select class="form-select" id="fwcmsBankCode" name="bank_code"
                                                        required>
                                                        <option value="">-- Select Bank --</option>

                                                        @foreach ($banks as $bank)
                                                            <option value="{{ $bank->id }}"
                                                                data-bank-code="{{ $bank->bank_code }}">
                                                                {{ $bank->bank_code }} - {{ $bank->bank_name_en }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                {{-- Report Name --}}
                                                <div class="col-md-4">
                                                    <label for="fwcmsReportName" class="form-label">
                                                        Report Name <span class="text-danger">*</span>
                                                    </label>

                                                    <input type="text" class="form-control" id="fwcmsReportName"
                                                        name="report_name" placeholder="Enter report name">
                                                </div>

                                                {{-- Report Date --}}
                                                <div class="col-md-4">
                                                    <label for="fwcmsReportDate" class="form-label">
                                                        Report Date <span class="text-danger">*</span>
                                                    </label>

                                                    <input type="date" class="form-control" id="fwcmsReportDate"
                                                        name="report_date">
                                                </div>

                                                {{-- Excel File --}}
                                                <div class="col-md-12">
                                                    <label for="fwcmFile" class="form-label">
                                                        Excel File <span class="text-danger">*</span>
                                                    </label>

                                                    <input type="file" class="form-control" id="fwcmFile"
                                                        name="source_file" accept=".xlsx,.xls,.csv">

                                                    <small class="text-muted">
                                                        Supported formats: XLSX, XLS, CSV. Maximum size: 10 MB.
                                                    </small>
                                                </div>

                                            </div>

                                        </div>
                                    </div>

                                    {{-- Service Code Mapping --}}
                                    <div class="card mb-3">

                                        <div class="card-header bg-light">
                                            <strong>
                                                <i class="fas fa-list-alt me-1"></i>
                                                Service Code Mapping
                                            </strong>

                                            <div class="small text-muted mt-1">
                                                Select the Public Service corresponding to each Excel quantity column.
                                            </div>
                                        </div>

                                        <div class="card-body">

                                            <div class="row g-3">

                                                @php
                                                    $fwcmServiceColumns = [
                                                        'G' => 'D7',
                                                        'L' => 'I7',
                                                        'Q' => 'N7',
                                                        'V' => 'S7',
                                                        'X' => 'X7',
                                                        'AC' => 'Z7',
                                                        'AE' => 'AE7',
                                                    ];
                                                @endphp

                                                @foreach ($fwcmServiceColumns as $column => $excelCell)
                                                    <div class="col-md-6 col-lg-4">

                                                        <label for="fwcmService{{ $column }}"
                                                            class="form-label fw-bold">

                                                            Excel Column {{ $column }}

                                                            <span class="text-danger">*</span>

                                                        </label>

                                                        <select class="form-select fwcm-service-mapping"
                                                            id="fwcmService{{ $column }}"
                                                            data-column="{{ $column }}"
                                                            data-excel-cell="{{ $excelCell }}" required>

                                                            <option value="">
                                                                -- Select Service Code --
                                                            </option>

                                                            @foreach ($publicServices as $service)
                                                                <option value="{{ $service->service_code }}">
                                                                    {{ $service->service_code }}
                                                                    -
                                                                    {{ $service->service_name }}
                                                                </option>
                                                            @endforeach

                                                        </select>

                                                        <small class="text-muted">
                                                            Excel reference: {{ $excelCell }}
                                                        </small>

                                                    </div>
                                                @endforeach

                                            </div>

                                        </div>
                                    </div>

                                    {{-- Preview Section --}}
                                    <div class="card">

                                        <div
                                            class="card-header bg-light d-flex justify-content-between align-items-center">

                                            <strong>
                                                <i class="fas fa-table me-1"></i>
                                                FWCM Data Preview
                                            </strong>

                                            <span class="badge bg-secondary" id="fwcmPreviewCount">
                                                0 Rows
                                            </span>

                                        </div>

                                        <div class="card-body p-0">

                                            <div class="table-responsive">

                                                <table class="table table-bordered table-hover table-sm align-middle mb-0"
                                                    id="fwcmPreviewTable">

                                                    <thead class="table-light text-center">

                                                        <tr>
                                                            <th rowspan="2" style="min-width:60px;">
                                                                ល.រ
                                                            </th>

                                                            <th rowspan="2" style="min-width:180px;">
                                                                ក្រសួង និងមន្ទីរ ក.ប រាជធានី-ខេត្ត
                                                            </th>

                                                            <th colspan="7">
                                                                Service Quantity
                                                            </th>

                                                            <th rowspan="2" style="min-width:60px;">
                                                                <input type="checkbox" class="form-check-input"
                                                                    id="checkAllFWCM" checked>
                                                            </th>
                                                        </tr>

                                                        <tr>
                                                            <th>G</th>
                                                            <th>L</th>
                                                            <th>Q</th>
                                                            <th>V</th>
                                                            <th>X</th>
                                                            <th>AC</th>
                                                            <th>AE</th>
                                                        </tr>

                                                    </thead>

                                                    <tbody id="tableFWCM">

                                                        <tr>
                                                            <td colspan="10" class="text-center text-muted py-4">

                                                                <i class="fas fa-file-excel fa-2x mb-2"></i>

                                                                <div>
                                                                    Select service codes and an Excel file,
                                                                    then click Preview.
                                                                </div>

                                                            </td>
                                                        </tr>

                                                    </tbody>

                                                </table>

                                            </div>

                                        </div>

                                    </div>

                                    {{-- Preview Information --}}
                                    <div class="alert alert-info mt-3 mb-0">

                                        <i class="fas fa-info-circle me-1"></i>

                                        <strong>Note:</strong>

                                        Quantities are read directly from Excel columns
                                        G, L, Q, V, X, AC, and AE.

                                        Excel row 14 is excluded.

                                        <br>

                                        The selected service codes will be used when importing
                                        the settlement items.

                                    </div>

                                </div>

                                {{-- Modal Footer --}}
                                <div class="modal-footer">

                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                                        <i class="fas fa-times me-1"></i>
                                        Close

                                    </button>

                                    <button type="button" class="btn btn-info text-white" id="btnPreviewFWCM">

                                        <i class="fas fa-eye me-1"></i>
                                        Preview

                                    </button>

                                    <button type="button" class="btn btn-success" id="btnSaveFWCM">

                                        <i class="fas fa-save me-1"></i>
                                        Import Selected

                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>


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
    <script>
        function confirm(url, condi) {
            if (condi == 1) {
                Swal.fire({
                    title: '{{ __('messages.confirm.delete') }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e7515a',
                    cancelButtonColor: '#e2a03f',
                    confirmButtonText: '{{ __('buttons.delete') }}!',
                    cancelButtonText: '{{ __('buttons.back') }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.href = url;
                    }
                });
            } else {
                Swal.fire({
                    title: '{{ __('messages.confirm.back') }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#2ab57d',
                    cancelButtonColor: '#e2a03f',
                    confirmButtonText: '{{ __('buttons.get.back') }}!',
                    cancelButtonText: '{{ __('buttons.back') }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.href = url;
                    }
                });
            }
        }
    </script>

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

    {{-- LACMS --}}
    {{-- <script>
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
    </script> --}}

    {{-- Close Version --}}
    {{-- <script>
        $(document).ready(function() {

            console.log('========== LACMS SCRIPT LOADED ==========');

            const previewUrl = "{{ route('revenue.preview.lacams', $params) }}";
            const importUrl = "{{ route('revenue.import.lacams', $params) }}";

            let lacmsPreviewRows = [];
            let lacmsLoadingTimer = null;
            let lacmsLoadingStarted = 0;
            let lacmsIsProcessing = false;

            // =====================================================
            // 1. LOADING INDICATOR WITH ELAPSED TIME
            // =====================================================

            function showLACMSLoading(title, message) {

                hideLACMSLoading();

                lacmsIsProcessing = true;
                lacmsLoadingStarted = Date.now();

                Swal.fire({
                    title: title,
                    html: `
                    <div class="text-center">

                        <div class="mb-3">
                            <div class="spinner-border text-primary"
                                 role="status"
                                 style="width: 3rem; height: 3rem;">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>

                        <p class="mb-3">${message}</p>

                        <div class="progress mb-3"
                             style="height: 8px;">
                            <div class="progress-bar progress-bar-striped
                                        progress-bar-animated bg-primary"
                                 style="width: 100%;">
                            </div>
                        </div>

                        <div class="text-muted">
                            Elapsed time:
                            <strong>
                                <span id="lacmsElapsedTime">0</span> seconds
                            </strong>
                        </div>

                        <small class="text-muted d-block mt-2">
                            Please do not close this window.
                        </small>

                    </div>
                `,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    showCloseButton: false,
                    didOpen: function() {

                        Swal.showLoading();

                        lacmsLoadingTimer = setInterval(function() {

                            if (!lacmsIsProcessing) {
                                return;
                            }

                            const elapsed = Math.floor(
                                (Date.now() - lacmsLoadingStarted) / 1000
                            );

                            $('#lacmsElapsedTime').text(elapsed);

                        }, 1000);
                    }
                });
            }

            function hideLACMSLoading() {

                if (!lacmsIsProcessing) {
                    return;
                }

                lacmsIsProcessing = false;

                if (lacmsLoadingTimer) {
                    clearInterval(lacmsLoadingTimer);
                    lacmsLoadingTimer = null;
                }

                // Close only the loading alert.
                // This will not close a success or error alert
                // displayed after the loading alert.
                Swal.close();
            }

            // =====================================================
            // 2. BUTTON STATE
            // =====================================================

            function updateLACMSButtonState() {

                const selectedCount = $('#tableLACMS .lacms-row-check:checked').length;

                const hasRows = $('#tableLACMS .lacms-row-check').length > 0;

                $('#btnSaveLACMS').prop(
                    'disabled',
                    !hasRows || selectedCount === 0
                );
            }

            // =====================================================
            // 3. GET FORM DATA
            // =====================================================

            function getLACMSFormData() {

                const formData = new FormData();

                const bankCode = $('#lacmsBankCode').val();
                const reportName = $('#lacmsReportName').val();
                const reportDate = $('#lacmsReportDate').val();
                const file = $('#lacmsFile')[0]?.files[0];

                if (!bankCode) {
                    Swal.fire(
                        'Warning',
                        'សូមបញ្ចូលកូដធនាគារ',
                        'warning'
                    );
                    return null;
                }

                if (!reportName) {
                    Swal.fire(
                        'Warning',
                        'សូមបញ្ចូលឈ្មោះរបាយការណ៍',
                        'warning'
                    );
                    return null;
                }

                if (!reportDate) {
                    Swal.fire(
                        'Warning',
                        'សូមជ្រើសរើសកាលវិភាគរបាយការណ៍',
                        'warning'
                    );
                    return null;
                }

                if (!file) {
                    Swal.fire(
                        'Warning',
                        'សូមជ្រើសរើសឯកសារ Excel',
                        'warning'
                    );
                    return null;
                }

                // Validate file
                if (!(file instanceof File) || file.size === 0) {
                    Swal.fire(
                        'Invalid File',
                        'សូមជ្រើសរើសឯកសារ Excel ដែលមានទិន្នន័យ។',
                        'warning'
                    );
                    return null;
                }

                // Validate extension
                const allowedExtensions = ['xlsx', 'xls', 'csv'];

                const extension = file.name
                    .split('.')
                    .pop()
                    .toLowerCase();

                if (!allowedExtensions.includes(extension)) {
                    Swal.fire(
                        'Invalid File',
                        'អនុញ្ញាតតែឯកសារ XLSX, XLS និង CSV ប៉ុណ្ណោះ។',
                        'warning'
                    );
                    return null;
                }

                formData.append(
                    '_token',
                    $('meta[name="csrf-token"]').attr('content')
                );

                formData.append('bank_code', bankCode);
                formData.append('report_name', reportName);
                formData.append('report_date', reportDate);
                formData.append('source_file', file);

                return formData;
            }

            // =====================================================
            // 4. PREVIEW BUTTON
            // =====================================================

            $('#btnPreviewLACMS').on('click', function(e) {

                e.preventDefault();

                if (lacmsIsProcessing) {
                    return;
                }

                console.log('========== LACMS PREVIEW ==========');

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
                        $('#btnSaveLACMS').prop('disabled', true);

                        showLACMSLoading(
                            'Reading Excel File',
                            'Please wait while the system reads and processes your Excel data...'
                        );

                        console.log('[PREVIEW] Sending request...');
                    },

                    success: function(response) {

                        hideLACMSLoading();

                        console.log('[PREVIEW] SUCCESS:', response);

                        if (!response.success) {

                            Swal.fire(
                                'Preview Error',
                                response.message || 'Preview failed.',
                                'error'
                            );

                            return;
                        }

                        lacmsPreviewRows = response.rows || [];

                        renderLACMSPreview(lacmsPreviewRows);

                        Swal.fire({
                            icon: 'success',
                            title: 'Preview Completed',
                            html: `
                            Successfully processed
                            <strong>${lacmsPreviewRows.length}</strong>
                            rows.
                        `,
                            timer: 2000,
                            showConfirmButton: false
                        });

                    },

                    error: function(xhr) {

                        hideLACMSLoading();

                        console.error(
                            '[PREVIEW] ERROR:',
                            xhr.responseJSON || xhr.responseText
                        );

                        const response = xhr.responseJSON;

                        let message = response?.message ||
                            'Unable to preview Excel file.';

                        if (response?.errors) {

                            const errors = Object.values(response.errors).flat();

                            if (errors.length > 0) {
                                message += '\n\n' + errors.join('\n');
                            }
                        }

                        Swal.fire(
                            'Preview Error',
                            message,
                            'error'
                        );
                    },

                    complete: function() {

                        // Safety cleanup if request ends unexpectedly.
                        hideLACMSLoading();

                        $('#btnPreviewLACMS').prop('disabled', false);

                        updateLACMSButtonState();

                        console.log('[PREVIEW] Request completed.');
                    }

                });

            });

            // =====================================================
            // 5. RENDER PREVIEW TABLE
            // =====================================================

            function renderLACMSPreview(rows) {

                const tbody = $('#tableLACMS');

                tbody.empty();

                if (!rows || rows.length === 0) {

                    tbody.html(`
                    <tr>
                        <td colspan="6"
                            class="text-center text-muted">
                            No data available
                        </td>
                    </tr>
                `);

                    $('#checkAllLACMS').prop('checked', false);

                    updateLACMSButtonState();

                    return;
                }

                rows.forEach(function(row) {

                    const tr = $('<tr>');

                    tr.append(
                        $('<td>').text(row.seq_no ?? '')
                    );

                    tr.append(
                        $('<td>').text(row.service_code ?? '')
                    );

                    tr.append(
                        $('<td>').text(row.service_name ?? '')
                    );

                    tr.append(
                        $('<td>').text(row.service_fee ?? 0)
                    );

                    tr.append(
                        $('<td>').text(row.unit_qty ?? 0)
                    );

                    // Checkbox stores actual Excel row number.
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

                // Select all rows by default.
                $('#checkAllLACMS').prop('checked', true);

                updateLACMSButtonState();

                console.log(
                    '[PREVIEW] Rows rendered:',
                    rows.length
                );
            }

            // =====================================================
            // 6. SELECT ALL CHECKBOX
            // =====================================================

            $(document).on('change', '#checkAllLACMS', function() {

                const checked = $(this).is(':checked');

                $('#tableLACMS .lacms-row-check').prop(
                    'checked',
                    checked
                );

                updateLACMSButtonState();

            });

            // =====================================================
            // 7. INDIVIDUAL ROW CHECKBOX
            // =====================================================

            $(document).on(
                'change',
                '#tableLACMS .lacms-row-check',
                function() {

                    const totalRows = $('#tableLACMS .lacms-row-check').length;

                    const checkedRows = $(
                        '#tableLACMS .lacms-row-check:checked'
                    ).length;

                    $('#checkAllLACMS').prop(
                        'checked',
                        totalRows > 0 && totalRows === checkedRows
                    );

                    updateLACMSButtonState();

                }
            );

            // =====================================================
            // 8. IMPORT BUTTON
            // =====================================================

            $(document).on('click', '#btnSaveLACMS', function(e) {

                e.preventDefault();

                if (lacmsIsProcessing) {
                    return;
                }

                console.log('========== LACMS IMPORT ==========');

                const formData = getLACMSFormData();

                if (!formData) {
                    return;
                }

                const bankCode = formData.get('bank_code');
                const reportName = formData.get('report_name');
                const reportDate = formData.get('report_date');
                const sourceFile = formData.get('source_file');

                // Validate required information.
                if (!bankCode || !reportName || !reportDate || !sourceFile) {

                    Swal.fire(
                        'Validation Warning',
                        'សូមបំពេញព័ត៌មានទាំងអស់ជាមុនសិន។',
                        'warning'
                    );

                    return;
                }

                // Validate file.
                if (!(sourceFile instanceof File) || sourceFile.size === 0) {

                    Swal.fire(
                        'Validation Warning',
                        'សូមជ្រើសរើសឯកសារ Excel ជាមុនសិន។',
                        'warning'
                    );

                    return;
                }

                // Validate extension.
                const allowedExtensions = ['xlsx', 'xls', 'csv'];

                const extension = sourceFile.name
                    .split('.')
                    .pop()
                    .toLowerCase();

                if (!allowedExtensions.includes(extension)) {

                    Swal.fire(
                        'Invalid File',
                        'អនុញ្ញាតតែឯកសារ XLSX, XLS និង CSV ប៉ុណ្ណោះ។',
                        'warning'
                    );

                    return;
                }

                // Get selected Excel rows.
                const selectedRows = [];

                $('#tableLACMS input.lacms-row-check:checked').each(function() {

                    const rowNumber = parseInt($(this).val(), 10);

                    // Excel data starts at row 13.
                    if (
                        Number.isInteger(rowNumber) &&
                        rowNumber >= 13
                    ) {
                        selectedRows.push(rowNumber);
                    }

                });

                // Validate selected rows.
                if (selectedRows.length === 0) {

                    Swal.fire(
                        'Warning',
                        'សូមជ្រើសរើសយ៉ាងហោចណាស់មួយជួរដើម្បីនាំចូល។',
                        'warning'
                    );

                    return;
                }

                // Prevent duplicate row numbers.
                const uniqueRows = [...new Set(selectedRows)];

                if (uniqueRows.length !== selectedRows.length) {

                    Swal.fire(
                        'Warning',
                        'មានជួរដេកដែលបានជ្រើសរើសស្ទួនគ្នា។',
                        'warning'
                    );

                    return;
                }

                formData.append(
                    'selected_rows',
                    JSON.stringify(uniqueRows)
                );

                console.log('[IMPORT] Selected rows:', uniqueRows);

                // =================================================
                // CONFIRM IMPORT
                // =================================================

                Swal.fire({

                    title: 'Confirm Import',

                    html: `
                    <div class="text-start">

                        <p>
                            <strong>Bank:</strong>
                            ${$('<div>').text(bankCode).html()}
                        </p>

                        <p>
                            <strong>Report Name:</strong>
                            ${$('<div>').text(reportName).html()}
                        </p>

                        <p>
                            <strong>Report Date:</strong>
                            ${$('<div>').text(reportDate).html()}
                        </p>

                        <p>
                            <strong>File:</strong>
                            ${$('<div>').text(sourceFile.name).html()}
                        </p>

                        <p>
                            <strong>Selected Rows:</strong>
                            ${uniqueRows.length}
                        </p>

                    </div>

                    <p>
                        តើអ្នកពិតជាចង់នាំចូលទិន្នន័យទាំងនេះមែនទេ?
                    </p>
                `,

                    icon: 'question',

                    showCancelButton: true,

                    confirmButtonText: 'Yes, Import',

                    cancelButtonText: 'Cancel'

                }).then(function(result) {

                    if (!result.isConfirmed) {
                        return;
                    }

                    if (lacmsIsProcessing) {
                        return;
                    }

                    // =============================================
                    // SEND IMPORT REQUEST
                    // =============================================

                    $.ajax({

                        url: importUrl,
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,

                        beforeSend: function() {

                            $('#btnSaveLACMS').prop('disabled', true);

                            $('#btnPreviewLACMS').prop('disabled', true);

                            showLACMSLoading(
                                'Importing LACMS Data',
                                'Please wait while the system saves the selected records to the database...'
                            );

                            console.log('[IMPORT] Sending request...');
                        },

                        success: function(response) {

                            hideLACMSLoading();

                            console.log('[IMPORT] SUCCESS:', response);

                            if (response.success === false) {

                                Swal.fire(
                                    'Import Error',
                                    response.message || 'Import failed.',
                                    'error'
                                );

                                return;
                            }

                            Swal.fire({

                                title: 'Import Successful',

                                html: `
                                <p>${$('<div>').text(
                                    response.message || 'Data imported successfully.'
                                ).html()}</p>

                                <p>
                                    <strong>Imported Records:</strong>
                                    ${response.imported_count ?? 0}
                                </p>
                            `,

                                icon: 'success',

                                confirmButtonText: 'OK'

                            }).then(function() {

                                $('#modalImportLACMS').modal('hide');

                                location.reload();

                            });

                        },

                        error: function(xhr) {

                            hideLACMSLoading();

                            console.error(
                                '[IMPORT] ERROR:',
                                xhr.responseJSON || xhr.responseText
                            );

                            let message = 'Import failed.';

                            let title = 'Import Failed';

                            let icon = 'error';

                            if (xhr.status === 422) {

                                title = 'Validation Warning';

                                icon = 'warning';

                                message = xhr.responseJSON?.message ||
                                    'Please check the submitted information.';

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

                            } else if (xhr.status === 413) {

                                message = 'The uploaded file is too large.';

                            } else if (xhr.status === 419) {

                                message =
                                    'Your session has expired. Please refresh the page and try again.';

                            } else if (xhr.status === 500) {

                                message = xhr.responseJSON?.message ||
                                    'Server error. Please contact the administrator.';

                            } else if (xhr.status === 0) {

                                message =
                                    'Network error. Please check your connection and try again.';

                            }

                            Swal.fire({

                                title: title,

                                text: message,

                                icon: icon

                            });

                        },

                        complete: function() {

                            // Safe cleanup: will not close success/error alerts.
                            hideLACMSLoading();

                            $('#btnPreviewLACMS').prop('disabled', false);

                            updateLACMSButtonState();

                            console.log('[IMPORT] Request completed.');

                        }

                    });

                });

            });

            // =====================================================
            // 9. MODAL EVENTS
            // =====================================================

            $('#modalImportLACMS').on('shown.bs.modal', function() {

                console.log('[LACMS] Modal opened.');

            });

            $('#modalImportLACMS').on('hidden.bs.modal', function() {

                console.log('[LACMS] Modal closed.');

            });

            // =====================================================
            // 10. INITIAL BUTTON STATE
            // =====================================================

            updateLACMSButtonState();

            console.log('========== LACMS SCRIPT READY ==========');

        });
    </script> --}}


    <script>
        $(document).ready(function() {

            console.log('========== LACMS SCRIPT LOADED ==========');

            const previewUrl = "{{ route('revenue.preview.lacams', $params) }}";
            const importUrl = "{{ route('revenue.import.lacams', $params) }}";

            const LACMS_START_ROW = 13;

            let lacmsPreviewRows = [];
            let lacmsIsDuplicate = false;
            let lacmsCanImport = false;

            let lacmsLoadingTimer = null;
            let lacmsLoadingStarted = 0;
            let lacmsIsProcessing = false;

            const lacmsFieldLabels = {
                bank_code: 'ធនាគារ',
                source_file: 'ឯកសារ Excel',
                selected_rows: 'ជួរដែលបានជ្រើសរើស',
                report_date: 'កាលបរិច្ឆេទរបាយការណ៍'
            };

            // =====================================================
            // 1. HELPERS
            // =====================================================

            function esc(text) {
                return $('<div>').text(text ?? '').html();
            }

            // =====================================================
            // 2. RESET
            // =====================================================

            function resetLACMSPreview() {
                lacmsPreviewRows = [];
                lacmsIsDuplicate = false;
                lacmsCanImport = false;

                $('#tableLACMS').empty();
                $('#checkAllLACMS').prop('checked', false);
                $('#btnSaveLACMS').prop('disabled', true);
                $('#lacmsReportName').val('');
                $('#lacmsReportDate').val('');
                $('#lacmsErrorSummary').addClass('d-none').empty();
            }

            // =====================================================
            // 3. LOADING
            // =====================================================

            function showLACMSLoading(title, message) {
                hideLACMSLoading();

                lacmsIsProcessing = true;
                lacmsLoadingStarted = Date.now();

                Swal.fire({
                    title: title,
                    html: `
                <div class="text-center">
                    <div class="mb-3">
                        <div class="spinner-border text-primary" role="status"
                             style="width:3rem;height:3rem;"></div>
                    </div>
                    <p>${message}</p>
                    <div class="progress mb-3" style="height:8px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated"
                             style="width:100%;"></div>
                    </div>
                    <div class="text-muted">
                        ពេលវេលាកន្លងផុត:
                        <strong><span id="lacmsElapsedTime">0</span> វិនាទី</strong>
                    </div>
                </div>
            `,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: function() {
                        Swal.showLoading();
                        lacmsLoadingTimer = setInterval(function() {
                            if (!lacmsIsProcessing) return;
                            $('#lacmsElapsedTime').text(
                                Math.floor((Date.now() - lacmsLoadingStarted) / 1000)
                            );
                        }, 1000);
                    }
                });
            }

            function hideLACMSLoading() {
                if (lacmsLoadingTimer) {
                    clearInterval(lacmsLoadingTimer);
                    lacmsLoadingTimer = null;
                }
                if (lacmsIsProcessing) {
                    lacmsIsProcessing = false;
                    Swal.close();
                }
            }

            // =====================================================
            // 4. BUTTON STATE
            // =====================================================

            function updateLACMSButtonState() {
                const selectedCount = $('#tableLACMS .lacms-row-check:checked').length;
                const hasRows = $('#tableLACMS .lacms-row-check').length > 0;

                $('#btnSaveLACMS').prop(
                    'disabled',
                    lacmsIsProcessing || lacmsIsDuplicate || !lacmsCanImport ||
                    !hasRows || selectedCount === 0
                );

                $('#checkAllLACMS').prop('disabled', lacmsIsProcessing || !lacmsCanImport);
            }


            // =====================================================
            // 5. FORM DATA
            // =====================================================

            function getLACMSFormData() {
                const formData = new FormData();
                const bankCode = $('#lacmsBankCode').val();
                const file = $('#lacmsFile')[0]?.files[0];

                if (!bankCode) {
                    Swal.fire('ការព្រមាន', 'សូមជ្រើសរើសធនាគារ។', 'warning');
                    return null;
                }

                if (!file) {
                    Swal.fire('ការព្រមាន', 'សូមជ្រើសរើសឯកសារ Excel។', 'warning');
                    return null;
                }

                if (!(file instanceof File) || file.size === 0) {
                    Swal.fire('ឯកសារមិនត្រឹមត្រូវ', 'ឯកសារដែលបានជ្រើសរើសមិនមានទិន្នន័យ។', 'warning');
                    return null;
                }

                const ext = file.name.split('.').pop().toLowerCase();

                if (!['xlsx', 'xls', 'csv'].includes(ext)) {
                    Swal.fire('ឯកសារមិនត្រឹមត្រូវ', 'អនុញ្ញាតតែឯកសារ XLSX, XLS និង CSV ប៉ុណ្ណោះ។', 'warning');
                    return null;
                }

                if (file.size > 10 * 1024 * 1024) {
                    Swal.fire('ឯកសារធំពេក', 'ទំហំឯកសារមិនត្រូវលើស 10MB ទេ។', 'warning');
                    return null;
                }

                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
                formData.append('bank_code', bankCode);
                formData.append('source_file', file);

                return formData;
            }

            // =====================================================
            // 6. ERROR DISPLAY
            // =====================================================

            function getLACMSHttpMessage(xhr) {
                switch (xhr.status) {
                    case 0:
                        return 'មិនអាចភ្ជាប់ទៅម៉ាស៊ីនបម្រើបានទេ។ សូមពិនិត្យអ៊ីនធឺណិត។';
                    case 401:
                        return 'សម័យប្រើប្រាស់បានផុតកំណត់។ សូមចូលប្រើប្រព័ន្ធម្តងទៀត។';
                    case 403:
                        return 'អ្នកមិនមានសិទ្ធិអនុវត្តសកម្មភាពនេះទេ។';
                    case 404:
                        return 'រកមិនឃើញទិន្នន័យ ឬទំព័រដែលស្នើសុំ។';
                    case 413:
                        return 'ឯកសារធំពេក។ សូមប្រើឯកសារតូចជាងនេះ។';
                    case 419:
                        return 'សម័យប្រើប្រាស់ (CSRF) បានផុតកំណត់។ សូមផ្ទុកទំព័រឡើងវិញ។';
                    case 422:
                        return 'ទិន្នន័យដែលបានបញ្ជូនមិនត្រឹមត្រូវ។';
                    case 429:
                        return 'ការស្នើសុំច្រើនពេក។ សូមរង់ចាំបន្តិច រួចព្យាយាមម្តងទៀត។';
                    case 500:
                        return 'មានបញ្ហាក្នុងម៉ាស៊ីនបម្រើ។ សូមព្យាយាមម្តងទៀត។';
                    case 503:
                        return 'ប្រព័ន្ធកំពុងថែទាំ។ សូមព្យាយាមម្តងទៀតពេលក្រោយ។';
                    default:
                        return 'មានកំហុសមិនរំពឹងទុក (កូដ ' + xhr.status + ')។';
                }
            }

            function showLACMSColumnErrors(errors, title) {
                let html = '<div class="text-start">';

                (errors || []).forEach(function(error) {
                    html += `
                <div class="alert alert-danger py-2 mb-2">
                    <strong>${esc(error.type || 'កំហុសជួរឈរ')}</strong>
                    <div>${esc(error.message)}</div>
                </div>`;
                });

                html += '</div>';

                Swal.fire({
                    icon: 'error',
                    title: title || 'ជួរឈរ Excel មិនត្រឹមត្រូវ',
                    html: html,
                    confirmButtonText: 'ពិនិត្យឯកសារ Excel',
                    width: 650
                });
            }

            function showLACMSInvalidRows(invalidRows, title) {
                let html = '<div class="text-start">';

                (invalidRows || []).forEach(function(row) {
                    html += `
                <div class="border rounded p-2 mb-2">
                    <strong>ជួរ Excel ទី ${esc(row.excel_row)}</strong>
                    <div class="text-danger small">
                        ${esc(row.reason || (row.errors || []).join(' '))}
                    </div>
                </div>`;
                });

                html += '</div>';

                Swal.fire({
                    icon: 'warning',
                    title: title || 'ជួរ Excel មិនត្រឹមត្រូវ',
                    html: html,
                    confirmButtonText: 'យល់ព្រម',
                    width: 650
                });
            }

            function showLACMSValidationErrors(errors, message) {
                let html = '<div class="text-start">';

                if (message) {
                    html += `<p class="mb-2">${esc(message)}</p>`;
                }

                html += '<ul class="list-group">';

                Object.keys(errors).forEach(function(field) {
                    const label = lacmsFieldLabels[field] || field;
                    const list = Array.isArray(errors[field]) ? errors[field] : [errors[field]];

                    list.forEach(function(msg) {
                        html += `
                    <li class="list-group-item list-group-item-danger">
                        <strong>${esc(label)}:</strong> ${esc(msg)}
                    </li>`;
                    });
                });

                html += '</ul></div>';

                Swal.fire({
                    icon: 'warning',
                    title: 'ការផ្ទៀងផ្ទាត់មិនជាប់',
                    html: html,
                    confirmButtonText: 'យល់ព្រម',
                    width: 600
                });
            }

            function showLACMSError(xhr, context) {
                hideLACMSLoading();

                const response = xhr.responseJSON || {};
                const isImport = context === 'import';

                console.error('[LACMS ' + (context || 'ERROR') + ']', xhr.status, response);

                if (response.column_errors && response.column_errors.length) {
                    showLACMSColumnErrors(
                        response.column_errors,
                        isImport ?
                        'ការនាំចូលត្រូវបានរារាំង៖ ជួរឈរ Excel មិនត្រឹមត្រូវ' :
                        'ជួរឈរ Excel មិនត្រឹមត្រូវ'
                    );
                    return;
                }

                if (response.invalid_rows && response.invalid_rows.length) {
                    showLACMSInvalidRows(
                        response.invalid_rows,
                        'ការនាំចូលត្រូវបានរារាំង៖ ជួរមិនត្រឹមត្រូវ'
                    );
                    return;
                }

                if (response.errors && typeof response.errors === 'object') {
                    showLACMSValidationErrors(response.errors, response.message);
                    return;
                }

                const detail = response.message || getLACMSHttpMessage(xhr);
                const debug = response.error ?
                    `<hr><div class="text-start small text-muted">
                   <strong>ព័ត៌មានបច្ចេកទេស:</strong><br>${esc(response.error)}
               </div>` :
                    '';

                Swal.fire({
                    icon: xhr.status === 422 ? 'warning' : 'error',
                    title: isImport ? 'ការនាំចូលបរាជ័យ' : 'ការមើលជាមុនបរាជ័យ',
                    html: `<p>${esc(detail)}</p>${debug}`,
                    confirmButtonText: 'យល់ព្រម'
                }).then(function() {
                    if (xhr.status === 419 || xhr.status === 401) {
                        location.reload();
                    }
                });
            }

            function renderLACMSErrorSummary(rows) {
                const box = $('#lacmsErrorSummary');
                const invalid = (rows || []).filter(r => r.is_valid !== true);

                if (invalid.length === 0) {
                    box.addClass('d-none').empty();
                    return;
                }

                const counts = {};

                invalid.forEach(function(r) {
                    (r.errors || []).forEach(function(e) {
                        counts[e] = (counts[e] || 0) + 1;
                    });
                });

                let html = `<strong>រកឃើញជួរមិនត្រឹមត្រូវ ${invalid.length} ជួរ៖</strong>
                    <ul class="mb-0 mt-2">`;

                Object.keys(counts).forEach(function(msg) {
                    html += `<li>${esc(msg)}
                     <span class="badge bg-danger">${counts[msg]}</span></li>`;
                });

                html += '</ul>';

                const rowNums = invalid.map(r => r.excel_row);
                const shown = rowNums.slice(0, 10).join(', ');
                const more = rowNums.length > 10 ?
                    ` និង ${rowNums.length - 10} ជួរទៀត` :
                    '';

                html += `<div class="mt-2 small">ជួរ Excel ទី៖ ${esc(shown)}${more}</div>`;

                box.html(html).removeClass('d-none');
            }

            // =====================================================
            // 7. PREVIEW (AJAX)
            // =====================================================

            $('#btnPreviewLACMS').on('click', function(e) {
                e.preventDefault();

                if (lacmsIsProcessing) return;

                resetLACMSPreview();

                const formData = getLACMSFormData();
                if (!formData) return;

                $.ajax({
                    url: previewUrl,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',

                    beforeSend: function() {
                        $('#btnPreviewLACMS').prop('disabled', true);
                        $('#btnSaveLACMS').prop('disabled', true);

                        showLACMSLoading(
                            'កំពុងអានឯកសារ Excel',
                            'សូមរង់ចាំ ខណៈប្រព័ន្ធកំពុងពិនិត្យឯកសារ Excel របស់អ្នក...'
                        );
                    },

                    success: function(response) {
                        hideLACMSLoading();
                        console.log('[PREVIEW SUCCESS]', response);

                        if (!response.success) {
                            Swal.fire(
                                'កំហុសក្នុងការមើលជាមុន',
                                response.message || 'ការមើលជាមុនបរាជ័យ។',
                                'error'
                            );
                            return;
                        }

                        lacmsPreviewRows = response.rows || [];
                        lacmsIsDuplicate = response.is_duplicate === true;
                        lacmsCanImport = response.can_import === true;

                        $('#lacmsReportName').val(response.report_name || '');
                        $('#lacmsReportDate').val(response.report_date || '');

                        renderLACMSPreview(lacmsPreviewRows);

                        if (lacmsIsDuplicate) {
                            updateLACMSButtonState();

                            Swal.fire({
                                icon: 'warning',
                                title: 'របាយការណ៍ LACMS ស្ទួន',
                                html: `
                            <div class="text-start">
                                <p><strong>របាយការណ៍:</strong> ${esc(response.report_name)}</p>
                                <p><strong>កាលបរិច្ឆេទ:</strong> ${esc(response.report_date)}</p>
                                <p class="text-danger">
                                    របាយការណ៍នេះមានរួចហើយ។ មិនអនុញ្ញាតឱ្យនាំចូលទេ។
                                </p>
                            </div>`
                            });
                            return;
                        }

                        const validCount = response.valid_rows || 0;
                        const invalidCount = response.invalid_rows || 0;

                        updateLACMSButtonState();

                        if (invalidCount > 0) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'ការមើលជាមុនបានបញ្ចប់ ប៉ុន្តែមានកំហុស',
                                html: `
                            <p>ចំនួនជួរសរុប: <strong>${response.total_rows}</strong></p>
                            <p class="text-success">ជួរត្រឹមត្រូវ: <strong>${validCount}</strong></p>
                            <p class="text-danger">ជួរមិនត្រឹមត្រូវ: <strong>${invalidCount}</strong></p>
                            <hr>
                            <p>ជួរដែលមិនត្រឹមត្រូវមិនអាចជ្រើសរើសដើម្បីនាំចូលបានទេ។</p>`
                            });
                        } else {
                            Swal.fire({
                                icon: 'success',
                                title: 'ការមើលជាមុនបានបញ្ចប់',
                                html: `
                            <p>ចំនួនជួរសរុប: <strong>${response.total_rows}</strong></p>
                            <p>ជួរត្រឹមត្រូវ: <strong>${validCount}</strong></p>
                            <p>គ្រប់ជួរបានឆ្លងការផ្ទៀងផ្ទាត់។</p>`
                            });
                        }
                    },

                    error: function(xhr) {
                        lacmsCanImport = false;
                        showLACMSError(xhr, 'preview');
                    },

                    complete: function() {
                        hideLACMSLoading();
                        $('#btnPreviewLACMS').prop('disabled', false);
                        updateLACMSButtonState();
                    }
                });
            });

            // =====================================================
            // 8. RENDER TABLE
            // =====================================================

            function renderLACMSPreview(rows) {
                const tbody = $('#tableLACMS');
                tbody.empty();

                renderLACMSErrorSummary(rows);

                if (!rows || rows.length === 0) {
                    tbody.html(`
                <tr>
                    <td colspan="8" class="text-center text-muted">មិនមានទិន្នន័យ</td>
                </tr>`);

                    $('#checkAllLACMS').prop('checked', false);
                    updateLACMSButtonState();
                    return;
                }

                rows.forEach(function(row) {
                    const tr = $('<tr>');

                    if (!row.is_valid) tr.addClass('table-danger');

                    tr.append($('<td>').text(row.seq_no ?? ''));
                    tr.append($('<td>').text(row.service_code ?? ''));
                    tr.append($('<td>').text(row.service_name ?? ''));
                    tr.append($('<td>').text(row.service_fee ?? ''));
                    tr.append($('<td>').text(row.unit_qty ?? ''));

                    const badge = row.is_valid ?
                        '<span class="badge bg-success">ត្រឹមត្រូវ</span>' :
                        '<span class="badge bg-danger">មិនត្រឹមត្រូវ</span>';

                    tr.append($('<td>').html(badge));
                    tr.append($('<td>').text(row.reason || 'សម្រាប់នាំចូល។'));

                    const checkbox = $('<input>', {
                        type: 'checkbox',
                        class: 'form-check-input lacms-row-check',
                        value: row.excel_row,
                        checked: row.is_valid === true,
                        disabled: row.is_valid !== true || lacmsIsDuplicate
                    });

                    tr.append($('<td>', {
                        class: 'text-center'
                    }).append(checkbox));
                    tbody.append(tr);
                });

                const allValid = rows.every(row => row.is_valid === true);

                $('#checkAllLACMS')
                    .prop('checked', allValid && !lacmsIsDuplicate)
                    .prop('disabled', !allValid || lacmsIsDuplicate);

                updateLACMSButtonState();

                console.log('[PREVIEW] Rendered:', rows.length);
            }

            // =====================================================
            // 9. CHECKBOXES
            // =====================================================

            $(document).on('change', '#checkAllLACMS', function() {
                $('#tableLACMS .lacms-row-check:not(:disabled)')
                    .prop('checked', $(this).is(':checked'));

                updateLACMSButtonState();
            });

            $(document).on('change', '#tableLACMS .lacms-row-check', function() {
                const total = $('#tableLACMS .lacms-row-check:not(:disabled)').length;
                const checked = $('#tableLACMS .lacms-row-check:not(:disabled):checked').length;

                $('#checkAllLACMS').prop('checked', total > 0 && total === checked);
                updateLACMSButtonState();
            });

            // =====================================================
            // 10. IMPORT (AJAX)
            // =====================================================

            $(document).on('click', '#btnSaveLACMS', function(e) {
                e.preventDefault();

                if (lacmsIsProcessing) return;

                if (lacmsIsDuplicate || !lacmsCanImport) {
                    Swal.fire(
                        'មិនអនុញ្ញាតឱ្យនាំចូល',
                        'សូមមើលជាមុនឱ្យបានជោគជ័យ មុននឹងនាំចូល។',
                        'warning'
                    );
                    return;
                }

                const formData = getLACMSFormData();
                if (!formData) return;

                const selectedRows = [];

                $('#tableLACMS .lacms-row-check:checked').each(function() {
                    const n = parseInt($(this).val(), 10);

                    if (Number.isInteger(n) && n >= LACMS_START_ROW) {
                        selectedRows.push(n);
                    }
                });

                if (selectedRows.length === 0) {
                    Swal.fire(
                        'ការព្រមាន',
                        'សូមជ្រើសរើសជួរត្រឹមត្រូវយ៉ាងហោចណាស់មួយដើម្បីនាំចូល។',
                        'warning'
                    );
                    return;
                }

                const invalidSelected = selectedRows.filter(function(n) {
                    const row = lacmsPreviewRows.find(i => Number(i.excel_row) === n);
                    return !row || row.is_valid !== true;
                });

                if (invalidSelected.length > 0) {
                    Swal.fire(
                        'ការជ្រើសរើសមិនត្រឹមត្រូវ',
                        'ជួរដែលបានជ្រើសរើសមួយចំនួនមិនត្រឹមត្រូវ។ សូមមើលជាមុនម្តងទៀត។',
                        'error'
                    );
                    return;
                }

                const uniqueRows = [...new Set(selectedRows)];

                if (uniqueRows.length !== selectedRows.length) {
                    Swal.fire('ការព្រមាន', 'បានជ្រើសរើសជួរ Excel ស្ទួន។', 'warning');
                    return;
                }

                formData.append('selected_rows', JSON.stringify(uniqueRows));

                const bankCode = formData.get('bank_code');
                const sourceFile = formData.get('source_file');
                const reportName = $('#lacmsReportName').val();
                const reportDate = $('#lacmsReportDate').val();

                Swal.fire({
                    title: 'បញ្ជាក់ការនាំចូល',
                    html: `
                <div class="text-start">
                    <p><strong>ធនាគារ:</strong> ${esc(bankCode)}</p>
                    <p><strong>ឈ្មោះរបាយការណ៍:</strong> ${esc(reportName)}</p>
                    <p><strong>កាលបរិច្ឆេទរបាយការណ៍:</strong> ${esc(reportDate)}</p>
                    <p><strong>ឯកសារ:</strong> ${esc(sourceFile.name)}</p>
                    <p><strong>ជួរត្រឹមត្រូវដែលបានជ្រើសរើស:</strong> ${uniqueRows.length}</p>
                </div>
                <p>តើអ្នកចង់នាំចូលកំណត់ត្រាទាំងនេះដែរទេ?</p>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'បាទ/ចាស នាំចូល',
                    cancelButtonText: 'បោះបង់'
                }).then(function(result) {

                    if (!result.isConfirmed || lacmsIsProcessing) return;

                    $.ajax({
                        url: importUrl,
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        dataType: 'json',

                        beforeSend: function() {
                            $('#btnSaveLACMS').prop('disabled', true);
                            $('#btnPreviewLACMS').prop('disabled', true);

                            showLACMSLoading(
                                'កំពុងនាំចូលទិន្នន័យ LACMS',
                                'សូមរង់ចាំ ខណៈប្រព័ន្ធកំពុងរក្សាទុកកំណត់ត្រារបស់អ្នក...'
                            );
                        },

                        success: function(response) {
                            hideLACMSLoading();
                            console.log('[IMPORT SUCCESS]', response);

                            if (!response.success) {
                                Swal.fire(
                                    'កំហុសក្នុងការនាំចូល',
                                    response.message || 'ការនាំចូលបរាជ័យ។',
                                    'error'
                                );
                                return;
                            }

                            Swal.fire({
                                title: 'នាំចូលបានជោគជ័យ',
                                html: `
                            <p>${esc(response.message || 'នាំចូលទិន្នន័យបានជោគជ័យ។')}</p>
                            <p><strong>កំណត់ត្រាដែលបាននាំចូល:</strong> ${response.imported_count ?? 0}</p>
                            <p><strong>លេខសម្គាល់ហាង (Store ID):</strong> ${esc(response.store_id)}</p>`,
                                icon: 'success',
                                confirmButtonText: 'យល់ព្រម'
                            }).then(function() {
                                $('#modalImportLACMS').modal('hide');
                                location.reload();
                            });
                        },

                        error: function(xhr) {
                            showLACMSError(xhr, 'import');
                        },

                        complete: function() {
                            hideLACMSLoading();
                            $('#btnPreviewLACMS').prop('disabled', false);
                            updateLACMSButtonState();
                        }
                    });
                });
            });

            // =====================================================
            // 11. EVENTS
            // =====================================================

            $('#lacmsFile, #lacmsBankCode').on('change', resetLACMSPreview);

            $('#modalImportLACMS').on('shown.bs.modal', function() {
                console.log('[LACMS] Modal opened.');
            });

            $('#modalImportLACMS').on('hidden.bs.modal', function() {
                resetLACMSPreview();
                console.log('[LACMS] Modal closed.');
            });

            window.addEventListener('error', function(e) {
                console.error('[LACMS JS ERROR]', e.message);
            });

            $(document).ajaxError(function(event, xhr, settings) {
                if (settings.url === previewUrl || settings.url === importUrl) return;

                if (xhr.status === 419) {
                    Swal.fire('សម័យផុតកំណត់', getLACMSHttpMessage(xhr), 'warning')
                        .then(() => location.reload());
                }
            });

            // =====================================================
            // 12. INITIAL STATE
            // =====================================================

            $('#btnSaveLACMS').prop('disabled', true);

            console.log('========== LACMS SCRIPT READY ==========');
        });
    </script>

    {{-- FWCMS --}}
    {{-- <script>
        $(document).ready(function() {

            console.log('========== FWCM SCRIPT LOADED ==========');

            const previewUrl = "{{ route('revenue.preview.fwcms', $params) }}";
            const importUrl = "{{ route('revenue.import.fwcms', $params) }}";

            let fwcmPreviewRows = [];

            // =====================================================
            // 1. CONFIGURATION
            // =====================================================

            // Direct Excel column mapping. No service-name comparison.
            const fwcmServiceColumns = [
                'G',
                'L',
                'Q',
                'V',
                'X',
                'AC',
                'AE'
            ];

            const fwcmColspan = 10;

            // =====================================================
            // 2. GET FORM DATA
            // =====================================================

            function getFWCMFormData() {

                const formData = new FormData();

                const bankCode = $('#fwcmsBankCode').val();
                const reportName = $('#fwcmsReportName').val();
                const reportDate = $('#fwcmsReportDate').val();
                const file = $('#fwcmFile')[0]?.files[0];

                if (!bankCode) {
                    Swal.fire('Warning', 'សូមជ្រើសរើសធនាគារ', 'warning');
                    return null;
                }

                if (!reportName) {
                    Swal.fire('Warning', 'សូមបញ្ចូលឈ្មោះរបាយការណ៍', 'warning');
                    return null;
                }

                if (!reportDate) {
                    Swal.fire('Warning', 'សូមជ្រើសរើសកាលបរិច្ឆេទរបាយការណ៍', 'warning');
                    return null;
                }

                if (!file) {
                    Swal.fire('Warning', 'សូមជ្រើសរើសឯកសារ FWCM', 'warning');
                    return null;
                }

                formData.append(
                    '_token',
                    $('meta[name="csrf-token"]').attr('content')
                );

                formData.append('bank_code', bankCode);
                formData.append('report_name', reportName);
                formData.append('report_date', reportDate);
                formData.append('source_file', file);

                return formData;
            }

            // =====================================================
            // 3. FORMAT QUANTITY
            // =====================================================

            function formatFWCMQuantity(value) {

                if (value === null || value === undefined || value === '') {
                    return '0.00';
                }

                const number = Number(
                    String(value).replace(/,/g, '')
                );

                if (!Number.isFinite(number)) {
                    return '0.00';
                }

                return number.toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            // =====================================================
            // 4. RENDER PREVIEW TABLE
            // =====================================================

            function renderFWCMPreview(rows) {

                const tbody = $('#tableFWCM');

                tbody.empty();

                if (!Array.isArray(rows) || rows.length === 0) {

                    tbody.html(`
                    <tr>
                        <td colspan="${fwcmColspan}"
                            class="text-center text-muted">
                            No data available
                        </td>
                    </tr>
                `);

                    $('#checkAllFWCM').prop('checked', false);

                    return;
                }

                let renderedCount = 0;

                rows.forEach(function(row) {

                    const excelRow = Number(row.excel_row);

                    // Allow rows 12, 13 and 15 onwards.
                    // Exclude row 14 and any earlier rows.
                    if (
                        !Number.isInteger(excelRow) ||
                        (
                            excelRow !== 12 &&
                            excelRow !== 13 &&
                            excelRow < 15
                        )
                    ) {
                        return;
                    }

                    const tr = $('<tr>');

                    // Excel sequence number
                    tr.append(
                        $('<td>', {
                            class: 'text-center'
                        }).text(row.seq_no ?? '')
                    );

                    // Organization / Department
                    tr.append(
                        $('<td>').text(row.service_department ?? '')
                    );

                    // Read quantities directly from Excel columns.
                    // Do not compare against service names.
                    fwcmServiceColumns.forEach(function(column) {

                        const quantity =
                            row.service_values?.[column] ?? 0;

                        tr.append(
                            $('<td>', {
                                class: 'text-end'
                            }).text(formatFWCMQuantity(quantity))
                        );

                    });

                    // Checkbox for selected Excel row
                    const checkbox = $('<input>', {
                        type: 'checkbox',
                        class: 'form-check-input fwcm-row-check',
                        value: excelRow,
                        checked: true
                    });

                    tr.append(
                        $('<td>', {
                            class: 'text-center'
                        }).append(checkbox)
                    );

                    tbody.append(tr);

                    renderedCount++;
                });

                if (renderedCount === 0) {

                    tbody.html(`
                    <tr>
                        <td colspan="${fwcmColspan}"
                            class="text-center text-muted">
                            No valid Excel rows found.
                        </td>
                    </tr>
                `);

                    $('#checkAllFWCM').prop('checked', false);

                    return;
                }

                $('#checkAllFWCM').prop('checked', true);

                console.log('[FWCM] Rendered rows:', renderedCount);
            }

            // =====================================================
            // 5. PREVIEW BUTTON
            // =====================================================

            $('#btnPreviewFWCM').on('click', function(e) {

                e.preventDefault();

                const formData = getFWCMFormData();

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

                        $('#btnPreviewFWCM').prop('disabled', true);

                        fwcmPreviewRows = [];

                        $('#tableFWCM').html(`
                        <tr>
                            <td colspan="${fwcmColspan}"
                                class="text-center">
                                <div class="spinner-border spinner-border-sm text-primary"></div>
                                Loading FWCM data...
                            </td>
                        </tr>
                    `);

                        $('#checkAllFWCM').prop('checked', false);
                    },

                    success: function(response) {

                        if (!response.success) {

                            renderFWCMPreview([]);

                            Swal.fire(
                                'Error',
                                response.message || 'Preview failed.',
                                'error'
                            );

                            return;
                        }

                        fwcmPreviewRows = response.rows || [];

                        renderFWCMPreview(fwcmPreviewRows);

                        Swal.fire({
                            icon: 'success',
                            title: 'Preview completed',
                            text: fwcmPreviewRows.length + ' rows found.',
                            timer: 2000,
                            showConfirmButton: false
                        });

                        console.log('[FWCM PREVIEW]', fwcmPreviewRows);
                    },

                    error: function(xhr) {

                        console.error(
                            '[FWCM PREVIEW ERROR]',
                            xhr.responseJSON || xhr.responseText
                        );

                        let message =
                            xhr.responseJSON?.message ||
                            'Unable to preview FWCM file.';

                        if (xhr.responseJSON?.errors) {

                            message += '\n' +
                                Object.values(xhr.responseJSON.errors)
                                .flat()
                                .join('\n');
                        }

                        renderFWCMPreview([]);

                        Swal.fire('Preview Error', message, 'error');
                    },

                    complete: function() {

                        $('#btnPreviewFWCM').prop('disabled', false);
                    }
                });
            });

            // =====================================================
            // 6. SELECT ALL CHECKBOX
            // =====================================================

            $(document).on('change', '#checkAllFWCM', function() {

                const checked = $(this).is(':checked');

                $('#tableFWCM .fwcm-row-check')
                    .prop('checked', checked);
            });

            // Update master checkbox when individual rows change.
            $(document).on('change', '.fwcm-row-check', function() {

                const total = $('#tableFWCM .fwcm-row-check').length;

                const checked = $('#tableFWCM .fwcm-row-check:checked').length;

                $('#checkAllFWCM').prop(
                    'checked',
                    total > 0 && total === checked
                );
            });

            // =====================================================
            // 7. GET SELECTED EXCEL ROWS
            // =====================================================

            function getSelectedFWCMRows() {

                const selectedRows = [];

                // Only allow rows currently returned by preview.
                const availableRows = new Set(
                    fwcmPreviewRows.map(function(row) {
                        return Number(row.excel_row);
                    })
                );

                $('#tableFWCM .fwcm-row-check:checked').each(function() {

                    const rowNumber = Number($(this).val());

                    if (
                        availableRows.has(rowNumber) &&
                        Number.isInteger(rowNumber) &&
                        (
                            rowNumber === 12 ||
                            rowNumber === 13 ||
                            rowNumber >= 15
                        )
                    ) {
                        selectedRows.push(rowNumber);
                    }
                });

                return [...new Set(selectedRows)];
            }

            // =====================================================
            // 8. IMPORT BUTTON
            // =====================================================

            $('#btnSaveFWCM').on('click', function(e) {

                e.preventDefault();

                if (fwcmPreviewRows.length === 0) {

                    Swal.fire(
                        'Warning',
                        'សូម Preview ឯកសារជាមុនសិន។',
                        'warning'
                    );

                    return;
                }

                const formData = getFWCMFormData();

                if (!formData) {
                    return;
                }

                const bankCode = formData.get('bank_code');
                const reportName = formData.get('report_name');
                const reportDate = formData.get('report_date');
                const sourceFile = formData.get('source_file');

                // Validate file
                if (!(sourceFile instanceof File) || sourceFile.size === 0) {

                    Swal.fire(
                        'Warning',
                        'សូមជ្រើសរើសឯកសារ FWCM ជាមុនសិន។',
                        'warning'
                    );

                    return;
                }

                const allowedExtensions = ['xlsx', 'xls', 'csv'];

                const extension = sourceFile.name
                    .split('.')
                    .pop()
                    .toLowerCase();

                if (!allowedExtensions.includes(extension)) {

                    Swal.fire(
                        'Invalid File',
                        'អនុញ្ញាតតែឯកសារ XLSX, XLS និង CSV ប៉ុណ្ណោះ។',
                        'warning'
                    );

                    return;
                }

                // Get selected rows
                const selectedRows = getSelectedFWCMRows();

                if (selectedRows.length === 0) {

                    Swal.fire(
                        'Warning',
                        'សូមជ្រើសរើសយ៉ាងហោចណាស់មួយជួរដើម្បីនាំចូល។',
                        'warning'
                    );

                    return;
                }

                // Add selected Excel rows
                formData.append(
                    'selected_rows',
                    JSON.stringify(selectedRows)
                );

                // Confirm import
                Swal.fire({

                    title: 'Confirm Import FWCM',

                    html: `
                    <div class="text-start">
                        <p>
                            <strong>Bank ID:</strong>
                            ${$('<div>').text(bankCode).html()}
                        </p>

                        <p>
                            <strong>Report Name:</strong>
                            ${$('<div>').text(reportName).html()}
                        </p>

                        <p>
                            <strong>Report Date:</strong>
                            ${$('<div>').text(reportDate).html()}
                        </p>

                        <p>
                            <strong>File:</strong>
                            ${$('<div>').text(sourceFile.name).html()}
                        </p>

                        <p>
                            <strong>Selected Rows:</strong>
                            ${selectedRows.length}
                        </p>
                    </div>

                    <p>
                        តើអ្នកពិតជាចង់នាំចូលទិន្នន័យ FWCM ទាំងនេះមែនទេ?
                    </p>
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

                            $('#btnSaveFWCM').prop('disabled', true);
                        },

                        success: function(response) {

                            console.log(
                                '[FWCM IMPORT SUCCESS]',
                                response
                            );

                            Swal.fire({

                                title: 'Success',

                                text: (response.message ||
                                        'Import completed.') +
                                    ' Imported: ' +
                                    (response.imported_count ?? 0),

                                icon: 'success'

                            }).then(function() {

                                $('#modalImportFWCMS').modal('hide');

                                location.reload();
                            });
                        },

                        error: function(xhr) {

                            console.error(
                                '[FWCM IMPORT ERROR]',
                                xhr.responseJSON || xhr.responseText
                            );

                            let message = 'Import failed.';
                            let title = 'Import Failed';
                            let icon = 'error';

                            if (xhr.status === 422) {

                                title = 'Validation Warning';
                                icon = 'warning';

                                message =
                                    xhr.responseJSON?.message ||
                                    'Please check the submitted information.';

                                const errors = xhr.responseJSON?.errors;

                                if (errors) {

                                    message += '\n\n' +
                                        Object.values(errors)
                                        .flat()
                                        .join('\n');
                                }

                                if (xhr.responseJSON?.missing_codes) {

                                    message +=
                                        '\nMissing service codes: ' +
                                        xhr.responseJSON.missing_codes.join(', ');
                                }

                            } else if (xhr.status === 404) {

                                message =
                                    xhr.responseJSON?.message ||
                                    'Ministry not found.';

                            } else if (xhr.status === 500) {

                                message =
                                    xhr.responseJSON?.message ||
                                    'Server error. Please contact the administrator.';
                            }

                            Swal.fire({
                                title: title,
                                text: message,
                                icon: icon
                            });
                        },

                        complete: function() {

                            $('#btnSaveFWCM').prop('disabled', false);
                        }
                    });
                });
            });

            // =====================================================
            // 9. MODAL EVENTS
            // =====================================================

            $('#modalImportFWCMS').on('shown.bs.modal', function() {

                console.log('[FWCM] Modal opened.');
            });

            $('#modalImportFWCMS').on('hidden.bs.modal', function() {

                console.log('[FWCM] Modal closed.');

                $('#tableFWCM').html(`
                <tr>
                    <td colspan="${fwcmColspan}"
                        class="text-center text-muted">
                        No data available
                    </td>
                </tr>
            `);

                $('#checkAllFWCM').prop('checked', false);

                fwcmPreviewRows = [];

                $('#btnPreviewFWCM').prop('disabled', false);
                $('#btnSaveFWCM').prop('disabled', false);
            });

        });
    </script> --}}

    {{-- <script>
        $(document).ready(function() {

            console.log('========== FWCM SCRIPT LOADED ==========');

            const previewUrl = "{{ route('revenue.preview.fwcms', $params) }}";
            const importUrl = "{{ route('revenue.import.fwcms', $params) }}";

            let fwcmPreviewRows = [];

            // =====================================================
            // 1. CONFIGURATION
            // =====================================================

            const fwcmServiceColumns = [
                'G',
                'L',
                'Q',
                'V',
                'X',
                'AC',
                'AE'
            ];

            const fwcmColspan = 10;

            // Loading state
            let fwcmLoadingTimer = null;
            let fwcmLoadingStarted = 0;
            let fwcmIsProcessing = false;

            // =====================================================
            // 2. LOADING INDICATOR WITH ELAPSED TIME
            // =====================================================

            function showFWCMLoading(title, message) {

                hideFWCMLoading();

                fwcmIsProcessing = true;
                fwcmLoadingStarted = Date.now();

                Swal.fire({

                    title: title,

                    html: `
                    <div class="text-center">

                        <div class="mb-3">
                            <div class="spinner-border text-primary"
                                 role="status"
                                 style="width: 3rem; height: 3rem;">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>

                        <p class="mb-3">${message}</p>

                        <div class="progress mb-3"
                             style="height: 8px;">
                            <div class="progress-bar progress-bar-striped
                                        progress-bar-animated bg-primary"
                                 style="width: 100%;">
                            </div>
                        </div>

                        <div class="text-muted">
                            Elapsed time:
                            <strong>
                                <span id="fwcmElapsedTime">0</span> seconds
                            </strong>
                        </div>

                        <small class="text-muted d-block mt-2">
                            Please do not close this window.
                        </small>

                    </div>
                `,

                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    showCloseButton: false,

                    didOpen: function() {

                        Swal.showLoading();

                        fwcmLoadingTimer = setInterval(function() {

                            if (!fwcmIsProcessing) {
                                return;
                            }

                            const elapsed = Math.floor(
                                (Date.now() - fwcmLoadingStarted) / 1000
                            );

                            $('#fwcmElapsedTime').text(elapsed);

                        }, 1000);
                    }
                });
            }

            function hideFWCMLoading() {

                if (!fwcmIsProcessing) {
                    return;
                }

                fwcmIsProcessing = false;

                if (fwcmLoadingTimer) {

                    clearInterval(fwcmLoadingTimer);

                    fwcmLoadingTimer = null;
                }

                // Close only the loading dialog.
                // It will not close the success/error dialog.
                Swal.close();
            }

            // =====================================================
            // 3. BUTTON STATE
            // =====================================================

            function updateFWCMButtonState() {

                const totalRows = $('#tableFWCM .fwcm-row-check').length;

                const selectedRows = $(
                    '#tableFWCM .fwcm-row-check:checked'
                ).length;

                $('#btnSaveFWCM').prop(
                    'disabled',
                    totalRows === 0 || selectedRows === 0
                );
            }

            // =====================================================
            // 4. GET FORM DATA
            // =====================================================

            function getFWCMFormData() {

                const formData = new FormData();

                const bankCode = $('#fwcmsBankCode').val();
                const reportName = $('#fwcmsReportName').val();
                const reportDate = $('#fwcmsReportDate').val();
                const file = $('#fwcmFile')[0]?.files[0];

                if (!bankCode) {

                    Swal.fire(
                        'Warning',
                        'សូមជ្រើសរើសធនាគារ',
                        'warning'
                    );

                    return null;
                }

                if (!reportName) {

                    Swal.fire(
                        'Warning',
                        'សូមបញ្ចូលឈ្មោះរបាយការណ៍',
                        'warning'
                    );

                    return null;
                }

                if (!reportDate) {

                    Swal.fire(
                        'Warning',
                        'សូមជ្រើសរើសកាលបរិច្ឆេទរបាយការណ៍',
                        'warning'
                    );

                    return null;
                }

                if (!file) {

                    Swal.fire(
                        'Warning',
                        'សូមជ្រើសរើសឯកសារ FWCM',
                        'warning'
                    );

                    return null;
                }

                if (!(file instanceof File) || file.size === 0) {

                    Swal.fire(
                        'Invalid File',
                        'សូមជ្រើសរើសឯកសារ Excel ដែលមានទិន្នន័យ។',
                        'warning'
                    );

                    return null;
                }

                const allowedExtensions = ['xlsx', 'xls', 'csv'];

                const extension = file.name
                    .split('.')
                    .pop()
                    .toLowerCase();

                if (!allowedExtensions.includes(extension)) {

                    Swal.fire(
                        'Invalid File',
                        'អនុញ្ញាតតែឯកសារ XLSX, XLS និង CSV ប៉ុណ្ណោះ។',
                        'warning'
                    );

                    return null;
                }

                formData.append(
                    '_token',
                    $('meta[name="csrf-token"]').attr('content')
                );

                formData.append('bank_code', bankCode);
                formData.append('report_name', reportName);
                formData.append('report_date', reportDate);
                formData.append('source_file', file);

                return formData;
            }

            // =====================================================
            // 5. FORMAT QUANTITY
            // =====================================================

            function formatFWCMQuantity(value) {

                if (
                    value === null ||
                    value === undefined ||
                    value === ''
                ) {
                    return '0.00';
                }

                const number = Number(
                    String(value).replace(/,/g, '')
                );

                if (!Number.isFinite(number)) {
                    return '0.00';
                }

                return number.toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            // =====================================================
            // 6. RENDER PREVIEW TABLE
            // =====================================================

            function renderFWCMPreview(rows) {

                const tbody = $('#tableFWCM');

                tbody.empty();

                if (!Array.isArray(rows) || rows.length === 0) {

                    tbody.html(`
                    <tr>
                        <td colspan="${fwcmColspan}"
                            class="text-center text-muted">
                            No data available
                        </td>
                    </tr>
                `);

                    $('#checkAllFWCM').prop('checked', false);

                    updateFWCMButtonState();

                    return;
                }

                let renderedCount = 0;

                rows.forEach(function(row) {

                    const excelRow = Number(row.excel_row);

                    // Allow rows 12, 13 and 15 onwards.
                    // Exclude row 14 and earlier rows.
                    if (
                        !Number.isInteger(excelRow) ||
                        (
                            excelRow !== 12 &&
                            excelRow !== 13 &&
                            excelRow < 15
                        )
                    ) {
                        return;
                    }

                    const tr = $('<tr>');

                    // Excel sequence number
                    tr.append(
                        $('<td>', {
                            class: 'text-center'
                        }).text(row.seq_no ?? '')
                    );

                    // Organization / Department
                    tr.append(
                        $('<td>').text(row.service_department ?? '')
                    );

                    // Direct Excel column mapping.
                    // No service-name comparison.
                    fwcmServiceColumns.forEach(function(column) {

                        const quantity =
                            row.service_values?.[column] ?? 0;

                        tr.append(
                            $('<td>', {
                                class: 'text-end'
                            }).text(formatFWCMQuantity(quantity))
                        );

                    });

                    // Checkbox stores actual Excel row number.
                    const checkbox = $('<input>', {

                        type: 'checkbox',

                        class: 'form-check-input fwcm-row-check',

                        value: excelRow,

                        checked: true
                    });

                    tr.append(
                        $('<td>', {
                            class: 'text-center'
                        }).append(checkbox)
                    );

                    tbody.append(tr);

                    renderedCount++;
                });

                if (renderedCount === 0) {

                    tbody.html(`
                    <tr>
                        <td colspan="${fwcmColspan}"
                            class="text-center text-muted">
                            No valid Excel rows found.
                        </td>
                    </tr>
                `);

                    $('#checkAllFWCM').prop('checked', false);

                    updateFWCMButtonState();

                    return;
                }

                $('#checkAllFWCM').prop('checked', true);

                updateFWCMButtonState();

                console.log('[FWCM] Rendered rows:', renderedCount);
            }

            // =====================================================
            // 7. PREVIEW BUTTON
            // =====================================================

            $('#btnPreviewFWCM').on('click', function(e) {

                e.preventDefault();

                if (fwcmIsProcessing) {
                    return;
                }

                console.log('========== FWCM PREVIEW ==========');

                const formData = getFWCMFormData();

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

                        $('#btnPreviewFWCM').prop('disabled', true);

                        $('#btnSaveFWCM').prop('disabled', true);

                        fwcmPreviewRows = [];

                        $('#tableFWCM').html(`
                        <tr>
                            <td colspan="${fwcmColspan}"
                                class="text-center">
                                Loading FWCM data...
                            </td>
                        </tr>
                    `);

                        $('#checkAllFWCM').prop('checked', false);

                        showFWCMLoading(
                            'Reading FWCM Excel File',
                            'Please wait while the system reads and processes your Excel data...'
                        );

                        console.log('[FWCM PREVIEW] Sending request...');
                    },

                    success: function(response) {

                        hideFWCMLoading();

                        console.log('[FWCM PREVIEW SUCCESS]', response);

                        if (!response.success) {

                            renderFWCMPreview([]);

                            Swal.fire(
                                'Preview Error',
                                response.message || 'Preview failed.',
                                'error'
                            );

                            return;
                        }

                        fwcmPreviewRows = response.rows || [];

                        renderFWCMPreview(fwcmPreviewRows);

                        Swal.fire({

                            icon: 'success',

                            title: 'Preview Completed',

                            html: `
                            Successfully processed
                            <strong>${fwcmPreviewRows.length}</strong>
                            rows.
                        `,

                            timer: 2000,

                            showConfirmButton: false
                        });

                        console.log(
                            '[FWCM PREVIEW ROWS]',
                            fwcmPreviewRows
                        );
                    },

                    error: function(xhr) {

                        hideFWCMLoading();

                        console.error(
                            '[FWCM PREVIEW ERROR]',
                            xhr.responseJSON || xhr.responseText
                        );

                        let message =
                            xhr.responseJSON?.message ||
                            'Unable to preview FWCM file.';

                        if (xhr.responseJSON?.errors) {

                            message += '\n\n' +
                                Object.values(xhr.responseJSON.errors)
                                .flat()
                                .join('\n');
                        }

                        renderFWCMPreview([]);

                        Swal.fire(
                            'Preview Error',
                            message,
                            'error'
                        );
                    },

                    complete: function() {

                        hideFWCMLoading();

                        $('#btnPreviewFWCM').prop('disabled', false);

                        updateFWCMButtonState();

                        console.log('[FWCM PREVIEW] Request completed.');
                    }
                });

            });

            // =====================================================
            // 8. SELECT ALL CHECKBOX
            // =====================================================

            $(document).on('change', '#checkAllFWCM', function() {

                const checked = $(this).is(':checked');

                $('#tableFWCM .fwcm-row-check').prop(
                    'checked',
                    checked
                );

                updateFWCMButtonState();

            });

            // =====================================================
            // 9. INDIVIDUAL ROW CHECKBOX
            // =====================================================

            $(document).on('change', '#tableFWCM .fwcm-row-check', function() {

                const total = $('#tableFWCM .fwcm-row-check').length;

                const checked = $(
                    '#tableFWCM .fwcm-row-check:checked'
                ).length;

                $('#checkAllFWCM').prop(
                    'checked',
                    total > 0 && total === checked
                );

                updateFWCMButtonState();

            });

            // =====================================================
            // 10. GET SELECTED EXCEL ROWS
            // =====================================================

            function getSelectedFWCMRows() {

                const selectedRows = [];

                // Only allow rows returned by preview.
                const availableRows = new Set(
                    fwcmPreviewRows.map(function(row) {
                        return Number(row.excel_row);
                    })
                );

                $('#tableFWCM .fwcm-row-check:checked').each(function() {

                    const rowNumber = Number($(this).val());

                    if (
                        availableRows.has(rowNumber) &&
                        Number.isInteger(rowNumber) &&
                        (
                            rowNumber === 12 ||
                            rowNumber === 13 ||
                            rowNumber >= 15
                        )
                    ) {
                        selectedRows.push(rowNumber);
                    }

                });

                return [...new Set(selectedRows)];
            }

            // =====================================================
            // 11. IMPORT BUTTON
            // =====================================================

            $('#btnSaveFWCM').on('click', function(e) {

                e.preventDefault();

                if (fwcmIsProcessing) {
                    return;
                }

                if (fwcmPreviewRows.length === 0) {

                    Swal.fire(
                        'Warning',
                        'សូម Preview ឯកសារជាមុនសិន។',
                        'warning'
                    );

                    return;
                }

                const formData = getFWCMFormData();

                if (!formData) {
                    return;
                }

                const bankCode = formData.get('bank_code');

                const reportName = formData.get('report_name');

                const reportDate = formData.get('report_date');

                const sourceFile = formData.get('source_file');

                // Validate file
                if (
                    !(sourceFile instanceof File) ||
                    sourceFile.size === 0
                ) {

                    Swal.fire(
                        'Warning',
                        'សូមជ្រើសរើសឯកសារ FWCM ជាមុនសិន។',
                        'warning'
                    );

                    return;
                }

                const allowedExtensions = ['xlsx', 'xls', 'csv'];

                const extension = sourceFile.name
                    .split('.')
                    .pop()
                    .toLowerCase();

                if (!allowedExtensions.includes(extension)) {

                    Swal.fire(
                        'Invalid File',
                        'អនុញ្ញាតតែឯកសារ XLSX, XLS និង CSV ប៉ុណ្ណោះ។',
                        'warning'
                    );

                    return;
                }

                // Get selected Excel rows.
                const selectedRows = getSelectedFWCMRows();

                if (selectedRows.length === 0) {

                    Swal.fire(
                        'Warning',
                        'សូមជ្រើសរើសយ៉ាងហោចណាស់មួយជួរដើម្បីនាំចូល។',
                        'warning'
                    );

                    return;
                }

                formData.append(
                    'selected_rows',
                    JSON.stringify(selectedRows)
                );

                console.log('[FWCM IMPORT] Selected rows:', selectedRows);

                // =================================================
                // CONFIRM IMPORT
                // =================================================

                Swal.fire({

                    title: 'Confirm Import FWCM',

                    html: `
                    <div class="text-start">

                        <p>
                            <strong>Bank ID:</strong>
                            ${$('<div>').text(bankCode).html()}
                        </p>

                        <p>
                            <strong>Report Name:</strong>
                            ${$('<div>').text(reportName).html()}
                        </p>

                        <p>
                            <strong>Report Date:</strong>
                            ${$('<div>').text(reportDate).html()}
                        </p>

                        <p>
                            <strong>File:</strong>
                            ${$('<div>').text(sourceFile.name).html()}
                        </p>

                        <p>
                            <strong>Selected Rows:</strong>
                            ${selectedRows.length}
                        </p>

                    </div>

                    <p>
                        តើអ្នកពិតជាចង់នាំចូលទិន្នន័យ FWCM ទាំងនេះមែនទេ?
                    </p>
                `,

                    icon: 'question',

                    showCancelButton: true,

                    confirmButtonText: 'Yes, Import',

                    cancelButtonText: 'Cancel'

                }).then(function(result) {

                    if (!result.isConfirmed) {
                        return;
                    }

                    if (fwcmIsProcessing) {
                        return;
                    }

                    // =============================================
                    // SEND IMPORT REQUEST
                    // =============================================

                    $.ajax({

                        url: importUrl,

                        type: 'POST',

                        data: formData,

                        processData: false,

                        contentType: false,

                        beforeSend: function() {

                            $('#btnSaveFWCM').prop('disabled', true);

                            $('#btnPreviewFWCM').prop('disabled', true);

                            showFWCMLoading(
                                'Importing FWCM Data',
                                'Please wait while the system saves the selected records to the database...'
                            );

                            console.log('[FWCM IMPORT] Sending request...');
                        },

                        success: function(response) {

                            hideFWCMLoading();

                            console.log(
                                '[FWCM IMPORT SUCCESS]',
                                response
                            );

                            if (response.success === false) {

                                Swal.fire(
                                    'Import Error',
                                    response.message || 'Import failed.',
                                    'error'
                                );

                                return;
                            }

                            Swal.fire({

                                title: 'Import Successful',

                                html: `
                                <p>
                                    ${$('<div>').text(
                                        response.message || 'Import completed.'
                                    ).html()}
                                </p>

                                <p>
                                    <strong>Imported Records:</strong>
                                    ${response.imported_count ?? 0}
                                </p>
                            `,

                                icon: 'success',

                                confirmButtonText: 'OK'

                            }).then(function() {

                                $('#modalImportFWCMS').modal('hide');

                                location.reload();

                            });
                        },

                        error: function(xhr) {

                            hideFWCMLoading();

                            console.error(
                                '[FWCM IMPORT ERROR]',
                                xhr.responseJSON || xhr.responseText
                            );

                            let message = 'Import failed.';

                            let title = 'Import Failed';

                            let icon = 'error';

                            if (xhr.status === 422) {

                                title = 'Validation Warning';

                                icon = 'warning';

                                message =
                                    xhr.responseJSON?.message ||
                                    'Please check the submitted information.';

                                const errors = xhr.responseJSON?.errors;

                                if (errors) {

                                    message += '\n\n' +
                                        Object.values(errors)
                                        .flat()
                                        .join('\n');
                                }

                                if (xhr.responseJSON?.missing_codes) {

                                    message +=
                                        '\nMissing service codes: ' +
                                        xhr.responseJSON.missing_codes.join(', ');
                                }

                            } else if (xhr.status === 404) {

                                message =
                                    xhr.responseJSON?.message ||
                                    'Ministry not found.';

                            } else if (xhr.status === 413) {

                                message = 'The uploaded file is too large.';

                            } else if (xhr.status === 419) {

                                message =
                                    'Your session has expired. Please refresh the page and try again.';

                            } else if (xhr.status === 500) {

                                message =
                                    xhr.responseJSON?.message ||
                                    'Server error. Please contact the administrator.';

                            } else if (xhr.status === 0) {

                                message =
                                    'Network error. Please check your connection and try again.';

                            }

                            Swal.fire({

                                title: title,

                                text: message,

                                icon: icon
                            });
                        },

                        complete: function() {

                            hideFWCMLoading();

                            $('#btnPreviewFWCM').prop('disabled', false);

                            updateFWCMButtonState();

                            console.log('[FWCM IMPORT] Request completed.');
                        }

                    });

                });

            });

            // =====================================================
            // 12. MODAL EVENTS
            // =====================================================

            $('#modalImportFWCMS').on('shown.bs.modal', function() {

                console.log('[FWCM] Modal opened.');

            });

            $('#modalImportFWCMS').on('hidden.bs.modal', function() {

                console.log('[FWCM] Modal closed.');

                fwcmPreviewRows = [];

                $('#tableFWCM').html(`
                <tr>
                    <td colspan="${fwcmColspan}"
                        class="text-center text-muted">
                        No data available
                    </td>
                </tr>
            `);

                $('#checkAllFWCM').prop('checked', false);

                $('#btnPreviewFWCM').prop('disabled', false);

                $('#btnSaveFWCM').prop('disabled', true);

            });

            // =====================================================
            // 13. INITIAL BUTTON STATE
            // =====================================================

            updateFWCMButtonState();

            console.log('========== FWCM SCRIPT READY ==========');

        });
    </script> --}}

    <script>
        $(document).ready(function() {

            console.log('========== FWCM SCRIPT LOADED ==========');

            const previewUrl = "{{ route('revenue.preview.fwcms', $params) }}";
            const importUrl = "{{ route('revenue.import.fwcms', $params) }}";

            let fwcmPreviewRows = [];
            let fwcmPreviewMapping = null;
            let fwcmPreviewFingerprint = null;

            // =====================================================
            // 1. CONFIGURATION
            // =====================================================

            const fwcmServiceColumns = [
                'G', 'L', 'Q', 'V', 'X', 'AC', 'AE'
            ];

            const fwcmColspan = 10;

            let fwcmLoadingTimer = null;
            let fwcmLoadingStarted = 0;
            let fwcmIsProcessing = false;

            // =====================================================
            // 2. SERVICE CODE MAPPING
            // =====================================================

            function getFWCMServiceMapping() {

                const mapping = {};

                for (const column of fwcmServiceColumns) {

                    const serviceCode = $(`#fwcmService${column}`).val();

                    if (!serviceCode) {

                        Swal.fire({
                            icon: 'warning',
                            title: 'Missing Service Code',
                            text: `Please select a service code for Excel column ${column}.`
                        });

                        return null;
                    }

                    mapping[column] = String(serviceCode).trim();
                }

                return mapping;
            }

            function normalizeFWCMMapping(mapping) {

                const normalized = {};

                fwcmServiceColumns.forEach(function(column) {

                    normalized[column] = String(
                        mapping?.[column] ?? ''
                    ).trim();

                });

                return normalized;
            }

            function getFWCMFingerprint(mapping) {

                const file = $('#fwcmFile')[0]?.files[0];

                return JSON.stringify({

                    bank_code: $('#fwcmsBankCode').val(),

                    report_name: $('#fwcmsReportName').val().trim(),

                    report_date: $('#fwcmsReportDate').val(),

                    file_name: file?.name ?? '',

                    file_size: file?.size ?? 0,

                    file_last_modified: file?.lastModified ?? 0,

                    service_mapping: normalizeFWCMMapping(mapping)

                });
            }

            function invalidateFWCMPreview() {

                fwcmPreviewMapping = null;
                fwcmPreviewFingerprint = null;

                $('#btnSaveFWCM').prop('disabled', true);
            }

            // Changing report details, Excel file or service mapping
            // requires the user to preview again.
            $('#fwcmsBankCode, #fwcmsReportName, #fwcmsReportDate, #fwcmFile')
                .on('change input', function() {

                    invalidateFWCMPreview();

                });

            $('.fwcm-service-mapping').on('change', function() {

                invalidateFWCMPreview();

            });

            // =====================================================
            // 3. LOADING INDICATOR
            // =====================================================

            function showFWCMLoading(title, message) {

                hideFWCMLoading();

                fwcmIsProcessing = true;
                fwcmLoadingStarted = Date.now();

                Swal.fire({

                    title: title,

                    html: `
                <div class="text-center">

                    <div class="mb-3">
                        <div class="spinner-border text-primary"
                            role="status"
                            style="width: 3rem; height: 3rem;">
                        </div>
                    </div>

                    <p class="mb-3">${message}</p>

                    <div class="progress mb-3" style="height: 8px;">
                        <div class="progress-bar progress-bar-striped
                            progress-bar-animated bg-primary"
                            style="width: 100%;">
                        </div>
                    </div>

                    <div class="text-muted">
                        Elapsed time:
                        <strong>
                            <span id="fwcmElapsedTime">0</span> seconds
                        </strong>
                    </div>

                    <small class="text-muted d-block mt-2">
                        Please do not close this window.
                    </small>

                </div>
            `,

                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    showCloseButton: false,

                    didOpen: function() {

                        Swal.showLoading();

                        fwcmLoadingTimer = setInterval(function() {

                            if (!fwcmIsProcessing) {
                                return;
                            }

                            const elapsed = Math.floor(
                                (Date.now() - fwcmLoadingStarted) / 1000
                            );

                            $('#fwcmElapsedTime').text(elapsed);

                        }, 1000);
                    }
                });
            }

            function hideFWCMLoading() {

                if (!fwcmIsProcessing) {
                    return;
                }

                fwcmIsProcessing = false;

                if (fwcmLoadingTimer) {

                    clearInterval(fwcmLoadingTimer);

                    fwcmLoadingTimer = null;
                }

                Swal.close();
            }

            // =====================================================
            // 4. BUTTON STATE
            // =====================================================

            function updateFWCMButtonState() {

                const totalRows = $('#tableFWCM .fwcm-row-check').length;

                const selectedRows = $(
                    '#tableFWCM .fwcm-row-check:checked'
                ).length;

                const file = $('#fwcmFile')[0]?.files[0];

                const mapping = getCurrentFWCMMappingWithoutAlert();

                const currentFingerprint = mapping ?
                    getFWCMFingerprint(mapping) :
                    null;

                const previewIsValid =
                    fwcmPreviewRows.length > 0 &&
                    fwcmPreviewFingerprint !== null &&
                    currentFingerprint === fwcmPreviewFingerprint;

                $('#btnSaveFWCM').prop(
                    'disabled',
                    totalRows === 0 ||
                    selectedRows === 0 ||
                    !previewIsValid ||
                    !file
                );
            }

            function getCurrentFWCMMappingWithoutAlert() {

                const mapping = {};

                for (const column of fwcmServiceColumns) {

                    const code = $(`#fwcmService${column}`).val();

                    if (!code) {
                        return null;
                    }

                    mapping[column] = String(code).trim();
                }

                return mapping;
            }

            // =====================================================
            // 5. GET FORM DATA
            // =====================================================

            function getFWCMFormData() {

                const formData = new FormData();

                const bankCode = $('#fwcmsBankCode').val();
                const reportName = $('#fwcmsReportName').val().trim();
                const reportDate = $('#fwcmsReportDate').val();
                const file = $('#fwcmFile')[0]?.files[0];

                if (!bankCode) {

                    Swal.fire(
                        'Warning',
                        'សូមជ្រើសរើសធនាគារ',
                        'warning'
                    );

                    return null;
                }

                if (!reportName) {

                    Swal.fire(
                        'Warning',
                        'សូមបញ្ចូលឈ្មោះរបាយការណ៍',
                        'warning'
                    );

                    return null;
                }

                if (!reportDate) {

                    Swal.fire(
                        'Warning',
                        'សូមជ្រើសរើសកាលបរិច្ឆេទរបាយការណ៍',
                        'warning'
                    );

                    return null;
                }

                if (!file || !(file instanceof File) || file.size === 0) {

                    Swal.fire(
                        'Invalid File',
                        'សូមជ្រើសរើសឯកសារ Excel ដែលមានទិន្នន័យ។',
                        'warning'
                    );

                    return null;
                }

                const allowedExtensions = ['xlsx', 'xls', 'csv'];

                const extension = file.name
                    .split('.')
                    .pop()
                    .toLowerCase();

                if (!allowedExtensions.includes(extension)) {

                    Swal.fire(
                        'Invalid File',
                        'អនុញ្ញាតតែឯកសារ XLSX, XLS និង CSV ប៉ុណ្ណោះ។',
                        'warning'
                    );

                    return null;
                }

                // Get seven selected service codes.
                const serviceMapping = getFWCMServiceMapping();

                if (!serviceMapping) {
                    return null;
                }

                formData.append(
                    '_token',
                    $('meta[name="csrf-token"]').attr('content')
                );

                formData.append('bank_code', bankCode);
                formData.append('report_name', reportName);
                formData.append('report_date', reportDate);
                formData.append('source_file', file);

                // Send mapping to Preview and Import.
                formData.append(
                    'service_mapping',
                    JSON.stringify(serviceMapping)
                );

                return formData;
            }

            // =====================================================
            // 6. FORMAT QUANTITY
            // =====================================================

            function formatFWCMQuantity(value) {

                if (
                    value === null ||
                    value === undefined ||
                    value === ''
                ) {
                    return '0.00';
                }

                const number = Number(
                    String(value).replace(/,/g, '')
                );

                if (!Number.isFinite(number)) {
                    return '0.00';
                }

                return number.toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            // =====================================================
            // 7. RENDER SERVICE MAPPING SUMMARY
            // =====================================================

            function renderFWCMServiceSummary(details, mapping) {

                const serviceDetails = details || {};

                let html = `
            <div class="alert alert-info mb-3">
                <strong>
                    <i class="fas fa-list-alt me-1"></i>
                    Selected Service Mapping
                </strong>

                <div class="table-responsive mt-2">
                    <table class="table table-sm table-bordered mb-0 bg-white">
                        <thead class="table-light">
                            <tr>
                                <th>Excel Column</th>
                                <th>Service Code</th>
                                <th>Service Name</th>
                            </tr>
                        </thead>
                        <tbody>
        `;

                fwcmServiceColumns.forEach(function(column) {

                    const code = mapping[column];

                    // Supports service_details as an array or object.
                    let detail = null;

                    if (Array.isArray(serviceDetails)) {

                        detail = serviceDetails.find(function(item) {
                            return item.quantity_column === column;
                        });

                    } else {

                        detail = serviceDetails[column];
                    }

                    const serviceName =
                        detail?.service_name ??
                        detail?.name ??
                        '';

                    html += `
                <tr>
                    <td class="text-center fw-bold">${column}</td>
                    <td>${$('<div>').text(code).html()}</td>
                    <td>${$('<div>').text(serviceName).html()}</td>
                </tr>
            `;
                });

                html += `
                        </tbody>
                    </table>
                </div>
            </div>
        `;

                $('#fwcmServiceSummary').remove();

                $('#fwcmPreviewTable').before(`
            <div id="fwcmServiceSummary" class="p-3">
                ${html}
            </div>
        `);
            }

            // =====================================================
            // 8. RENDER PREVIEW TABLE
            // =====================================================

            function renderFWCMPreview(rows) {

                const tbody = $('#tableFWCM');

                tbody.empty();

                if (!Array.isArray(rows) || rows.length === 0) {

                    tbody.html(`
                <tr>
                    <td colspan="${fwcmColspan}"
                        class="text-center text-muted py-4">
                        No data available
                    </td>
                </tr>
            `);

                    $('#checkAllFWCM').prop('checked', false);
                    $('#fwcmPreviewCount').text('0 Rows');

                    updateFWCMButtonState();

                    return;
                }

                let renderedCount = 0;

                rows.forEach(function(row) {

                    const excelRow = Number(row.excel_row);

                    // Include rows 12, 13 and 15 onwards.
                    // Exclude row 14.
                    if (
                        !Number.isInteger(excelRow) ||
                        (
                            excelRow !== 12 &&
                            excelRow !== 13 &&
                            excelRow < 15
                        )
                    ) {
                        return;
                    }

                    const tr = $('<tr>');

                    // Sequence number
                    tr.append(
                        $('<td>', {
                            class: 'text-center'
                        }).text(row.seq_no ?? '')
                    );

                    // Organization / Department
                    tr.append(
                        $('<td>').text(
                            row.service_department ??
                            row.department ??
                            ''
                        )
                    );

                    // Quantity columns
                    fwcmServiceColumns.forEach(function(column) {

                        const quantity =
                            row.service_values?.[column] ??
                            row.quantities?.[column] ??
                            0;

                        tr.append(
                            $('<td>', {
                                class: 'text-end'
                            }).text(formatFWCMQuantity(quantity))
                        );

                    });

                    // Checkbox
                    const checkbox = $('<input>', {

                        type: 'checkbox',

                        class: 'form-check-input fwcm-row-check',

                        value: excelRow,

                        checked: true
                    });

                    tr.append(
                        $('<td>', {
                            class: 'text-center'
                        }).append(checkbox)
                    );

                    tbody.append(tr);

                    renderedCount++;
                });

                if (renderedCount === 0) {

                    tbody.html(`
                <tr>
                    <td colspan="${fwcmColspan}"
                        class="text-center text-muted py-4">
                        No valid Excel rows found.
                    </td>
                </tr>
            `);

                    $('#checkAllFWCM').prop('checked', false);
                    $('#fwcmPreviewCount').text('0 Rows');

                    updateFWCMButtonState();

                    return;
                }

                $('#checkAllFWCM').prop('checked', true);

                $('#fwcmPreviewCount').text(
                    renderedCount + ' Rows'
                );

                updateFWCMButtonState();

                console.log('[FWCM] Rendered rows:', renderedCount);
            }

            // =====================================================
            // 9. PREVIEW BUTTON
            // =====================================================

            $('#btnPreviewFWCM').on('click', function(e) {

                e.preventDefault();

                if (fwcmIsProcessing) {
                    return;
                }

                console.log('========== FWCM PREVIEW ==========');

                const formData = getFWCMFormData();

                if (!formData) {
                    return;
                }

                const submittedMapping = JSON.parse(
                    formData.get('service_mapping')
                );

                const submittedFingerprint =
                    getFWCMFingerprint(submittedMapping);

                $.ajax({

                    url: previewUrl,

                    type: 'POST',

                    data: formData,

                    processData: false,

                    contentType: false,

                    beforeSend: function() {

                        $('#btnPreviewFWCM').prop('disabled', true);
                        $('#btnSaveFWCM').prop('disabled', true);

                        fwcmPreviewRows = [];

                        invalidateFWCMPreview();

                        $('#tableFWCM').html(`
                    <tr>
                        <td colspan="${fwcmColspan}"
                            class="text-center py-4">
                            Loading FWCM data...
                        </td>
                    </tr>
                `);

                        $('#fwcmPreviewCount').text('0 Rows');

                        $('#fwcmServiceSummary').remove();

                        $('#checkAllFWCM').prop('checked', false);

                        showFWCMLoading(
                            'Reading FWCM Excel File',
                            'Please wait while the system reads and processes your Excel data...'
                        );

                        console.log('[FWCM PREVIEW] Mapping:', submittedMapping);
                    },

                    success: function(response) {

                        hideFWCMLoading();

                        console.log('[FWCM PREVIEW SUCCESS]', response);

                        if (!response.success) {

                            renderFWCMPreview([]);

                            Swal.fire(
                                'Preview Error',
                                response.message || 'Preview failed.',
                                'error'
                            );

                            return;
                        }

                        // Save preview data.
                        fwcmPreviewRows = response.rows || [];

                        // Save mapping used during preview.
                        fwcmPreviewMapping = normalizeFWCMMapping(
                            response.service_mapping || submittedMapping
                        );

                        fwcmPreviewFingerprint = submittedFingerprint;

                        // Display selected service details.
                        renderFWCMServiceSummary(
                            response.service_details || {},
                            fwcmPreviewMapping
                        );

                        // Display Excel quantities.
                        renderFWCMPreview(fwcmPreviewRows);

                        Swal.fire({

                            icon: 'success',

                            title: 'Preview Completed',

                            html: `
                        Successfully processed
                        <strong>${fwcmPreviewRows.length}</strong>
                        rows.
                    `,

                            timer: 2000,

                            showConfirmButton: false
                        });

                        console.log(
                            '[FWCM PREVIEW ROWS]',
                            fwcmPreviewRows
                        );

                        console.log(
                            '[FWCM PREVIEW MAPPING]',
                            fwcmPreviewMapping
                        );
                    },

                    error: function(xhr) {

                        hideFWCMLoading();

                        console.error(
                            '[FWCM PREVIEW ERROR]',
                            xhr.responseJSON || xhr.responseText
                        );

                        let message =
                            xhr.responseJSON?.message ||
                            'Unable to preview FWCM file.';

                        if (xhr.responseJSON?.errors) {

                            message += '\n\n' +
                                Object.values(xhr.responseJSON.errors)
                                .flat()
                                .join('\n');
                        }

                        invalidateFWCMPreview();

                        fwcmPreviewRows = [];

                        renderFWCMPreview([]);

                        Swal.fire(
                            'Preview Error',
                            message,
                            'error'
                        );
                    },

                    complete: function() {

                        hideFWCMLoading();

                        $('#btnPreviewFWCM').prop('disabled', false);

                        updateFWCMButtonState();

                        console.log('[FWCM PREVIEW] Request completed.');
                    }
                });

            });

            // =====================================================
            // 10. SELECT ALL
            // =====================================================

            $(document).on('change', '#checkAllFWCM', function() {

                const checked = $(this).is(':checked');

                $('#tableFWCM .fwcm-row-check').prop(
                    'checked',
                    checked
                );

                updateFWCMButtonState();

            });

            // =====================================================
            // 11. INDIVIDUAL ROW CHECKBOX
            // =====================================================

            $(document).on(
                'change',
                '#tableFWCM .fwcm-row-check',
                function() {

                    const total = $('#tableFWCM .fwcm-row-check').length;

                    const checked = $(
                        '#tableFWCM .fwcm-row-check:checked'
                    ).length;

                    $('#checkAllFWCM').prop(
                        'checked',
                        total > 0 && total === checked
                    );

                    updateFWCMButtonState();

                }
            );

            // =====================================================
            // 12. GET SELECTED EXCEL ROWS
            // =====================================================

            function getSelectedFWCMRows() {

                const selectedRows = [];

                const availableRows = new Set(
                    fwcmPreviewRows.map(function(row) {
                        return Number(row.excel_row);
                    })
                );

                $('#tableFWCM .fwcm-row-check:checked').each(function() {

                    const rowNumber = Number($(this).val());

                    if (
                        availableRows.has(rowNumber) &&
                        Number.isInteger(rowNumber) &&
                        (
                            rowNumber === 12 ||
                            rowNumber === 13 ||
                            rowNumber >= 15
                        )
                    ) {
                        selectedRows.push(rowNumber);
                    }

                });

                return [...new Set(selectedRows)];
            }

            // =====================================================
            // 13. IMPORT BUTTON
            // =====================================================

            $('#btnSaveFWCM').on('click', function(e) {

                e.preventDefault();

                if (fwcmIsProcessing) {
                    return;
                }

                if (fwcmPreviewRows.length === 0 || !fwcmPreviewMapping) {

                    Swal.fire(
                        'Warning',
                        'សូម Preview ឯកសារជាមុនសិន។',
                        'warning'
                    );

                    return;
                }

                const currentMapping = getFWCMServiceMapping();

                if (!currentMapping) {
                    return;
                }

                // Verify that mapping is unchanged.
                const normalizedCurrentMapping =
                    normalizeFWCMMapping(currentMapping);

                if (
                    JSON.stringify(normalizedCurrentMapping) !==
                    JSON.stringify(fwcmPreviewMapping)
                ) {

                    invalidateFWCMPreview();

                    Swal.fire({
                        icon: 'warning',
                        title: 'Service Mapping Changed',
                        text: 'Please preview the Excel file again before importing.'
                    });

                    return;
                }

                // Verify report information and file are unchanged.
                if (
                    getFWCMFingerprint(currentMapping) !==
                    fwcmPreviewFingerprint
                ) {

                    invalidateFWCMPreview();

                    Swal.fire({
                        icon: 'warning',
                        title: 'Information Changed',
                        text: 'The report information or Excel file has changed. Please preview again.'
                    });

                    return;
                }

                const formData = getFWCMFormData();

                if (!formData) {
                    return;
                }

                const selectedRows = getSelectedFWCMRows();

                if (selectedRows.length === 0) {

                    Swal.fire(
                        'Warning',
                        'សូមជ្រើសរើសយ៉ាងហោចណាស់មួយជួរដើម្បីនាំចូល។',
                        'warning'
                    );

                    return;
                }

                // Append selected rows.
                formData.append(
                    'selected_rows',
                    JSON.stringify(selectedRows)
                );

                console.log('[FWCM IMPORT] Selected rows:', selectedRows);

                console.log(
                    '[FWCM IMPORT] Service mapping:',
                    currentMapping
                );

                // =================================================
                // CONFIRM IMPORT
                // =================================================

                const bankCode = formData.get('bank_code');
                const reportName = formData.get('report_name');
                const reportDate = formData.get('report_date');
                const sourceFile = formData.get('source_file');

                let mappingHtml = '';

                fwcmServiceColumns.forEach(function(column) {

                    const selectedCode = currentMapping[column];

                    const selectedText = $(
                        `#fwcmService${column} option:selected`
                    ).text();

                    mappingHtml += `
                <tr>
                    <td>${column}</td>
                    <td>${$('<div>').text(selectedCode).html()}</td>
                    <td>${$('<div>').text(selectedText).html()}</td>
                </tr>
            `;
                });

                Swal.fire({

                    title: 'Confirm Import FWCM',

                    html: `
                <div class="text-start">

                    <p>
                        <strong>Bank ID:</strong>
                        ${$('<div>').text(bankCode).html()}
                    </p>

                    <p>
                        <strong>Report Name:</strong>
                        ${$('<div>').text(reportName).html()}
                    </p>

                    <p>
                        <strong>Report Date:</strong>
                        ${$('<div>').text(reportDate).html()}
                    </p>

                    <p>
                        <strong>File:</strong>
                        ${$('<div>').text(sourceFile.name).html()}
                    </p>

                    <p>
                        <strong>Selected Rows:</strong>
                        ${selectedRows.length}
                    </p>

                    <hr>

                    <strong>Service Code Mapping</strong>

                    <div class="table-responsive mt-2">
                        <table class="table table-sm table-bordered text-start">
                            <thead>
                                <tr>
                                    <th>Column</th>
                                    <th>Code</th>
                                    <th>Service</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${mappingHtml}
                            </tbody>
                        </table>
                    </div>

                </div>

                <p class="mt-3">
                    តើអ្នកពិតជាចង់នាំចូលទិន្នន័យ FWCM ទាំងនេះមែនទេ?
                </p>
            `,

                    icon: 'question',

                    showCancelButton: true,

                    confirmButtonText: 'Yes, Import',

                    cancelButtonText: 'Cancel',

                    width: '750px'

                }).then(function(result) {

                    if (!result.isConfirmed || fwcmIsProcessing) {
                        return;
                    }

                    // =============================================
                    // SEND IMPORT REQUEST
                    // =============================================

                    $.ajax({

                        url: importUrl,

                        type: 'POST',

                        data: formData,

                        processData: false,

                        contentType: false,

                        beforeSend: function() {

                            $('#btnSaveFWCM').prop('disabled', true);
                            $('#btnPreviewFWCM').prop('disabled', true);

                            showFWCMLoading(
                                'Importing FWCM Data',
                                'Please wait while the system saves the selected records to the database...'
                            );

                            console.log('[FWCM IMPORT] Sending request...');
                        },

                        success: function(response) {

                            hideFWCMLoading();

                            console.log(
                                '[FWCM IMPORT SUCCESS]',
                                response
                            );

                            if (response.success === false) {

                                Swal.fire(
                                    'Import Error',
                                    response.message || 'Import failed.',
                                    'error'
                                );

                                return;
                            }

                            Swal.fire({

                                title: 'Import Successful',

                                html: `
                            <p>
                                ${$('<div>').text(
                                    response.message || 'Import completed.'
                                ).html()}
                            </p>

                            <p>
                                <strong>Imported Records:</strong>
                                ${response.imported_count ?? 0}
                            </p>
                        `,

                                icon: 'success',

                                confirmButtonText: 'OK'

                            }).then(function() {

                                $('#modalImportFWCMS').modal('hide');

                                location.reload();

                            });
                        },

                        error: function(xhr) {

                            hideFWCMLoading();

                            console.error(
                                '[FWCM IMPORT ERROR]',
                                xhr.responseJSON || xhr.responseText
                            );

                            let message = 'Import failed.';
                            let title = 'Import Failed';
                            let icon = 'error';

                            if (xhr.status === 422) {

                                title = 'Validation Warning';
                                icon = 'warning';

                                message =
                                    xhr.responseJSON?.message ||
                                    'Please check the submitted information.';

                                const errors = xhr.responseJSON?.errors;

                                if (errors) {

                                    message += '\n\n' +
                                        Object.values(errors)
                                        .flat()
                                        .join('\n');
                                }

                                if (xhr.responseJSON?.missing_codes) {

                                    message +=
                                        '\nMissing service codes: ' +
                                        xhr.responseJSON.missing_codes.join(', ');
                                }

                            } else if (xhr.status === 404) {

                                message =
                                    xhr.responseJSON?.message ||
                                    'Ministry not found.';

                            } else if (xhr.status === 413) {

                                message = 'The uploaded file is too large.';

                            } else if (xhr.status === 419) {

                                message =
                                    'Your session has expired. Please refresh the page and try again.';

                            } else if (xhr.status === 500) {

                                message =
                                    xhr.responseJSON?.message ||
                                    'Server error. Please contact the administrator.';

                            } else if (xhr.status === 0) {

                                message =
                                    'Network error. Please check your connection and try again.';
                            }

                            Swal.fire({
                                title: title,
                                text: message,
                                icon: icon
                            });
                        },

                        complete: function() {

                            hideFWCMLoading();

                            $('#btnPreviewFWCM').prop('disabled', false);

                            updateFWCMButtonState();

                            console.log('[FWCM IMPORT] Request completed.');
                        }

                    });

                });

            });

            // =====================================================
            // 14. MODAL EVENTS
            // =====================================================

            $('#modalImportFWCMS').on('shown.bs.modal', function() {

                console.log('[FWCM] Modal opened.');

            });

            $('#modalImportFWCMS').on('hidden.bs.modal', function() {

                console.log('[FWCM] Modal closed.');

                fwcmPreviewRows = [];

                fwcmPreviewMapping = null;

                fwcmPreviewFingerprint = null;

                $('#tableFWCM').html(`
            <tr>
                <td colspan="${fwcmColspan}"
                    class="text-center text-muted py-4">
                    Please select an Excel file and click Preview.
                </td>
            </tr>
        `);

                $('#fwcmPreviewCount').text('0 Rows');

                $('#fwcmServiceSummary').remove();

                $('#checkAllFWCM').prop('checked', false);

                $('#btnPreviewFWCM').prop('disabled', false);

                $('#btnSaveFWCM').prop('disabled', true);

            });

            // =====================================================
            // 15. INITIAL BUTTON STATE
            // =====================================================

            $('#btnSaveFWCM').prop('disabled', true);

            updateFWCMButtonState();

            console.log('========== FWCM SCRIPT READY ==========');

        });
    </script>
@endsection
