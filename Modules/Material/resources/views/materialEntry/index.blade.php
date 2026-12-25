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
                <h4 class="mb-sm-0 font-size-18">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item">{{ __('menus.material') }}</li>
                        <li class="breadcrumb-item">{{ __('menus.entry') }}</li>
                    </ol>
                </h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">{{ __('menus.material') }}</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">{{ __('menus.entry') }}</a></li>
                        <li class="breadcrumb-item active">{{ $ministry->year }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form id="filter" class="row gx-3 gy-2 align-items-center mb-4 mb-lg-0" method="GET">
                        <div class="row">
                            <!-- Project Dropdown -->
                            <div class="col-sm-2">
                                <label for="project"
                                    class="form-label font-size-13 text-muted">{{ __('forms.project') }}</label>
                                <select class="form-control" name="project" id="project">
                                    <option value="">{{ __('forms.search...') }}</option>
                                    @foreach ($project as $item)
                                        <option value="{{ $item->id }}"
                                            {{ request('project') == $item->id ? 'selected' : '' }}>
                                            {{ $item->stock_number }}-{{ $item->stock_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Company Name Dropdown -->
                            <div class="col-sm-2">
                                <label for="companyName"
                                    class="form-label font-size-13 text-muted">{{ __('forms.company.name') }}</label>
                                <select class="form-control" name="company_name" id="companyName">
                                    <option value="">{{ __('forms.search...') }}</option>
                                    @foreach ($companies as $item)
                                        <option value="{{ $item->company_name }}"
                                            {{ request('company_name') == $item->company_name ? 'selected' : '' }}>
                                            {{ $item->company_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-sm-2">
                                <label for="item_name" class="form-label font-size-13 text-muted">
                                    {{ __('forms.pro.name') }}
                                </label>
                                <select class="form-control" name="p_name" id="Pname">
                                    <option value="">{{ __('forms.search...') }}</option>
                                    @foreach ($materialEntry as $item)
                                        <option value="{{ $item->p_name }}"
                                            {{ request('p_name', request('Pname')) == $item->p_name ? 'selected' : '' }}>
                                            {{ $item->p_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- User Entry Dropdown -->
                            <div class="col-sm-2">
                                <label for="userEntry"
                                    class="form-label font-size-13 text-muted">{{ __('forms.user.entry') }}</label>
                                <select class="form-control" name="user_entry" id="userEntry">
                                    <option value="">{{ __('forms.search...') }}</option>
                                    @foreach ($userEntries as $item)
                                        <option value="{{ $item->user_entry }}"
                                            {{ request('user_entry') == $item->user_entry ? 'selected' : '' }}>
                                            {{ $item->user_entry }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Source Dropdown -->
                            <div class="col-sm-2">
                                <label for="source"
                                    class="form-label font-size-13 text-muted">{{ __('forms.source') }}</label>
                                <select class="form-control" name="source" id="source">
                                    <option value="">{{ __('forms.search...') }}</option>
                                    @foreach ($sources as $item)
                                        <option value="{{ $item->source }}"
                                            {{ request('source') == $item->source ? 'selected' : '' }}>
                                            {{ $item->source }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-2">
                            <label class="form-label font-size-13 text-muted"
                                for="start_date">{{ __('menus.start_date') }}</label>
                            <input type="text" id="start_date" name="start_date" class="form-control"
                                placeholder="{{ __('forms.select_date') }}" value="{{ request('start_date') }}"
                                data-pristine-required-message="{{ __('messages.required') }}" />
                        </div>

                        <div class="col-sm-2">
                            <label class="form-label font-size-13 text-muted"
                                for="end_date">{{ __('menus.end_date') }}</label>
                            <input type="text" id="end_date" name="end_date" class="form-control"
                                placeholder="{{ __('forms.select_date') }}" value="{{ request('end_date') }}"
                                data-pristine-required-message="{{ __('messages.required') }}" />
                        </div>
                        <div class="col-sm-3 d-flex align-items-center gap-2" style="margin-top: 34px;">
                            {{-- Search --}}
                            <button type="submit" class="btn btn-primary d-flex align-items-center px-3">
                                <i class="bi bi-search me-1"></i> {{ __('buttons.search') }}
                            </button>

                            {{-- Reset --}}
                            <a id="btnReset" class="btn btn-danger d-flex align-items-center px-3">
                                <i class="bi bi-arrow-clockwise me-1"></i> {{ __('buttons.delete') }}
                            </a>

                            {{-- Export --}}
                            <a href="#" id="excel-export-btn"
                                class="btn btn-success d-flex align-items-center px-3">
                                <i class="bx bx-download me-1"></i> {{ __('buttons.download') }}
                            </a>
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
                    @if (hasPermission('materialEntry.create'))
                        <div class="col-sm">
                            <div class="mb-4 d-flex flex-wrap gap-2">
                                <a class="btn btn-light waves-effect waves-light"
                                    href="{{ route('materialEntry.create', $params) }}">
                                    <i class="bx bx-plus me-1"></i> {{ __('buttons.create') }}
                                </a>

                                <button type="button" class="btn btn-success waves-effect waves-light"
                                    data-bs-toggle="modal" data-bs-target="#importExcelModal">
                                    <i class="bx bx-upload me-1"></i> នាំចូលពី Excel (Import)
                                </button>
                            </div>
                        </div>
                    @endif

                    <div class="table-responsive">
                        {!! $dataTable->table(['class' => 'table table-bordered dt-responsive nowrap w-100']) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Import Excel Modal (Conditional sub_project / category / sub_category / detail) --}}
    <div class="modal fade" id="importExcelModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <form id="importExcelForm" action="{{ route('materialEntry.import.preview', $params) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">នាំចូលទិន្នន័យពី Excel</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="imp_project" class="form-label">គម្រោង (Project) <span
                                    class="text-danger">*</span></label>
                            <select name="cboProject" id="imp_project" class="form-select" required>
                                <option value="">ជ្រើសរើស</option>
                                @foreach ($project as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->stock_number }} - {{ $item->stock_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="imp_file" class="form-label">ជ្រើសរើសឯកសារ Excel (.xlsx, .xls) <span
                                    class="text-danger">*</span></label>
                            <input type="file" name="file" id="imp_file" class="form-control"
                                accept=".xlsx,.xls" required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">បោះបង់</button>
                        <button type="submit" class="btn btn-primary">
                            ពិនិត្យទិន្នន័យ (Review)
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script src="{{ asset('assets/libs/flatpickr/flatpickr.min.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const project = document.getElementById('imp_project');
            const projectChoices = new Choices(project, {
                searchEnabled: true,
                itemSelectText: '',
                placeholderValue: 'ជ្រើសរើស',
                searchPlaceholderValue: 'ស្វែងរក...',
                shouldSort: false,
            });
        });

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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            ['project', 'companyName', 'userEntry', 'source', 'Pname', 'unit'].forEach(function(id) {
                const el = document.getElementById(id);
                if (el) {
                    new Choices(el, {
                        searchEnabled: true,
                        itemSelectText: '',
                        placeholderValue: 'ជ្រើសរើស',
                        searchPlaceholderValue: 'ស្វែងរក...',
                        shouldSort: false,
                    });
                }
            });
        });

        $('#btnReset').on('click', function() {
            $('#filter')[0].reset();
            $('#materialentry-table').DataTable().ajax.reload();
        });
    </script>

    <script>
        let fpStart = null;
        let fpEnd = null;

        document.addEventListener('DOMContentLoaded', function() {
            function getUrlParam(param) {
                const urlParams = new URLSearchParams(window.location.search);
                return urlParams.get(param);
            }

            const initialStartDate = getUrlParam('start_date') || document.getElementById('start_date')?.value ||
                null;
            const initialEndDate = getUrlParam('end_date') || document.getElementById('end_date')?.value || null;

            const dateConfig = {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd/m/Y',
                allowInput: true,
                onChange: function() {
                    if ($.fn.DataTable.isDataTable('#materialentry-table')) {
                        $('#materialentry-table').DataTable().ajax.reload();
                    }
                }
            };
            const startDateEl = document.getElementById('start_date');
            const endDateEl = document.getElementById('end_date');
            if (startDateEl) {
                fpStart = flatpickr(startDateEl, {
                    ...dateConfig,
                    defaultDate: initialStartDate
                });
            }
            if (endDateEl) {
                fpEnd = flatpickr(endDateEl, {
                    ...dateConfig,
                    defaultDate: initialEndDate
                });
            }
        });
    </script>

    <script>
        $('#project, #companyName, #userEntry, #source, #Pname, #stockNum, #unit, #start_date, #end_date')
            .on('change keyup', function() {
                $('#materialentry-table').DataTable().ajax.reload();
            });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const exportBtn = document.getElementById('excel-export-btn');
            const baseExportUrl = "{{ route('materialEntry.export', ['params' => $params]) }}";

            exportBtn.addEventListener('click', function(e) {
                e.preventDefault();

                const projectId = document.getElementById('project').value;
                const companyName = document.getElementById('companyName').value;
                const userEntry = document.getElementById('userEntry').value;
                const source = document.getElementById('source').value;
                const pname = document.getElementById('Pname').value;
                const endDate = document.getElementById('end_date').value;

                let queryParams = new URLSearchParams();
                if (projectId) queryParams.append('project', projectId);
                if (companyName) queryParams.append('company_name', companyName);
                if (userEntry) queryParams.append('user_entry', userEntry);
                if (source) queryParams.append('source', source);
                if (pname) queryParams.append('p_name', pname);
                if (endDate) queryParams.append('end_date', endDate);

                let finalUrl = baseExportUrl;
                if (queryParams.toString()) {
                    finalUrl += '?' + queryParams.toString();
                }

                window.location.href = finalUrl;
            });
        });
    </script>

    {{-- Conditional Cascading Dropdowns (Nested hierarchy + Flat category/sub_category/detail) --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const getProjectUrl = "{{ route('materialEntry.get.project') }}";
            const $proj = $('#imp_project');
            const $subP = $('#imp_sub_project');
            const $cat = $('#imp_category');
            const $subCat = $('#imp_sub_category');
            const $det = $('#imp_detail');

            let subProjectData = [];

            function resetSelect($el, $wrap, show = false, isRequired = false) {
                $el.html('<option value="">ជ្រើសរើស</option>').val('');
                $el.prop('required', show && isRequired);
                $wrap.toggleClass('d-none', !show);
            }

            function fillIfHasOptions($el, $wrap, items, isRequired = false) {
                const clean = [...new Set((items || []).filter(v =>
                    v !== null && v !== undefined && String(v).trim() !== '' && String(v).trim() !== '-'
                ))];

                if (clean.length === 0) {
                    resetSelect($el, $wrap, false, false);
                    return false;
                }

                $el.html('<option value="">ជ្រើសរើស</option>');
                clean.forEach(v => $el.append($('<option>', {
                    value: v,
                    text: v
                })));
                $el.prop('required', isRequired);
                $wrap.removeClass('d-none');

                if (clean.length === 1) {
                    $el.val(clean[0]).trigger('change');
                }
                return true;
            }

            $proj.on('change', function() {
                const projectId = $(this).val();
                subProjectData = [];
                resetSelect($subP, $('#wrap_imp_sub_project'), false, false);
                resetSelect($cat, $('#wrap_imp_category'), false, false);
                resetSelect($subCat, $('#wrap_imp_sub_category'), false, false);
                resetSelect($det, $('#wrap_imp_detail'), false, false);

                if (!projectId) return;

                $.getJSON(getProjectUrl, {
                    project_id: projectId
                }, function(data) {
                    if (!Array.isArray(data) || data.length === 0) return;
                    subProjectData = data;
                    $subP.html('<option value="">ជ្រើសរើស</option>');
                    data.forEach(item => {
                        $subP.append($('<option>', {
                            value: item.value,
                            text: item.label
                        }));
                    });
                    $subP.prop('required', true);
                    $('#wrap_imp_sub_project').removeClass('d-none');

                    if (data.length === 1) {
                        $subP.val(data[0].value).trigger('change');
                    }
                });
            });

            $subP.on('change', function() {
                const val = $(this).val();
                resetSelect($cat, $('#wrap_imp_category'), false, false);
                resetSelect($subCat, $('#wrap_imp_sub_category'), false, false);
                resetSelect($det, $('#wrap_imp_detail'), false, false);

                const found = subProjectData.find(x => String(x.value) === String(val));
                if (!found) return;

                if (found.hierarchy && Object.keys(found.hierarchy).length > 0) {
                    fillIfHasOptions($cat, $('#wrap_imp_category'), Object.keys(found.hierarchy), true);
                    return;
                }

                const hasCat = fillIfHasOptions(
                    $cat,
                    $('#wrap_imp_category'),
                    found.categories || (found.category ? [found.category] : []),
                    false
                );
                const hasSubCat = fillIfHasOptions(
                    $subCat,
                    $('#wrap_imp_sub_category'),
                    found.sub_categories || (found.sub_category ? [found.sub_category] : []),
                    false
                );
                const hasDet = fillIfHasOptions(
                    $det,
                    $('#wrap_imp_detail'),
                    found.details || (found.detail ? [found.detail] : []),
                    false
                );

                if (!hasCat && !hasSubCat && !hasDet) {
                    resetSelect($cat, $('#wrap_imp_category'), false, false);
                    resetSelect($subCat, $('#wrap_imp_sub_category'), false, false);
                    resetSelect($det, $('#wrap_imp_detail'), false, false);
                }
            });

            $cat.on('change', function() {
                const subVal = $subP.val();
                const catVal = $(this).val();
                resetSelect($subCat, $('#wrap_imp_sub_category'), false, false);
                resetSelect($det, $('#wrap_imp_detail'), false, false);

                const found = subProjectData.find(x => String(x.value) === String(subVal));
                const subCatsObj = found?.hierarchy?.[catVal];
                if (!subCatsObj) return;

                fillIfHasOptions($subCat, $('#wrap_imp_sub_category'), Object.keys(subCatsObj), true);
            });

            $subCat.on('change', function() {
                const subVal = $subP.val();
                const catVal = $cat.val();
                const subCatVal = $(this).val();
                resetSelect($det, $('#wrap_imp_detail'), false, false);

                const found = subProjectData.find(x => String(x.value) === String(subVal));
                const detailsArr = found?.hierarchy?.[catVal]?.[subCatVal] || [];
                fillIfHasOptions($det, $('#wrap_imp_detail'), detailsArr, false);
            });

            document.getElementById('importExcelForm')?.addEventListener('submit', function() {
                const btn = this.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-1"></span> កំពុងពិនិត្យ...';
                }
            });

            @if ($errors->any() && old('_token'))
                const modalEl = document.getElementById('importExcelModal');
                if (modalEl && window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }
            @endif
        });
        document.addEventListener('DOMContentLoaded', function() {
            const importForm = document.getElementById('importExcelForm');
            importForm?.addEventListener('submit', function() {
                const btn = this.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-1"></span> កំពុងពិនិត្យ...';
                }
            });

            @if ($errors->any() && old('_token'))
                const modalEl = document.getElementById('importExcelModal');
                if (modalEl && window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }
            @endif
        });
    </script>

    {!! $dataTable->scripts() !!}
@endsection
