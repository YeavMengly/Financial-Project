@extends('layouts.master')

@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="{{ asset('assets/libs/summernote/summernote.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/dropzone/min/dropzone.min.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('assets/css/preloader.min.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('assets/libs/flatpickr/flatpickr.min.css') }}">
    <style>
        .has-success .form-control,
        .has-success .form-select,
        .has-success .choices__inner {
            border-color: #198754 !important;
        }
    </style>
@endsection

@section('content')
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18"> {{ __('menus.mandate') }}</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">{{ __('menus.mandate') }}</a></li>
                        <li class="breadcrumb-item active">{{ __('buttons.create') }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div id="flashMessage"></div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form id="pristine-valid-example" action="{{ route('budgetMandate.store', $params) }}" method="POST"
                        enctype="multipart/form-data" novalidate>
                        @csrf

                        <div class="row">
                            <!-- Header Expense Type -->
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cboHeaderExpenseType"
                                        class="form-label text-muted">{{ __('forms.header.expense.type') }}</label>
                                    <select id="cboHeaderExpenseType" class="form-select" name="cboHeaderExpenseType"
                                        required data-pristine-required-message="{{ __('messages.required') }}">
                                        <option value="">{{ __('forms.search...') }}</option>
                                        @foreach ($headerExpenseTypes as $item)
                                            <option value="{{ $item->id }}">{{ $item->name_kh }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Expense Type -->
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cboExpenseType"
                                        class="form-label text-muted">{{ __('forms.expense.type') }}</label>
                                    <select id="cboExpenseType" class="form-select" name="cboExpenseType" required
                                        data-pristine-required-message="{{ __('messages.required') }}">
                                        <option value="">{{ __('forms.search...') }}</option>
                                        @foreach ($expenseType as $item)
                                            <option value="{{ $item->id }}">{{ $item->name_kh }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Payment Voucher Number (Select + Skip Toggle) -->
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="cboPaymentVoucherNumber"
                                            class="form-label font-size-13 text-muted mb-0">
                                            {{ __('forms.payment.voucher') }}
                                        </label>

                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch"
                                                id="skipPaymentVoucher" style="cursor: pointer;">
                                            <label class="form-check-label font-size-12 text-muted" for="skipPaymentVoucher"
                                                style="cursor: pointer;">
                                                រំលង / មិនបញ្ចូលលេខ
                                            </label>
                                        </div>
                                    </div>

                                    <select id="cboPaymentVoucherNumber" class="form-select" name="cboPaymentVoucherNumber"
                                        required data-pristine-required-message="{{ __('messages.required') }}">
                                        <option value="">{{ __('forms.search...') }}</option>
                                    </select>

                                    @error('cboPaymentVoucherNumber')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Legal Number (Select + Skip Toggle) -->
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="cboLegalNumber" class="form-label font-size-13 text-muted mb-0">
                                            {{ __('forms.legal.number') }}
                                        </label>

                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch"
                                                id="skipLegalNumber" style="cursor: pointer;">
                                            <label class="form-check-label font-size-12 text-muted" for="skipLegalNumber"
                                                style="cursor: pointer;">
                                                រំលង / មិនបញ្ចូលលេខ
                                            </label>
                                        </div>
                                    </div>

                                    <select id="cboLegalNumber" class="form-select" name="legalNumber" required
                                        data-pristine-required-message="{{ __('messages.required') }}">
                                        <option value="">{{ __('forms.search...') }}</option>
                                    </select>

                                    @error('legalNumber')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Legal Name -->
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label>{{ __('forms.legal.name') }}</label>
                                    <input data-pristine-required-message="{{ __('messages.required') }}" type="text"
                                        class="form-control" id="legalName" name="legalName" tabindex="2" />
                                </div>
                            </div>

                            <!-- Temporary ID Field -->
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="cboTemporaryId"
                                            class="form-label mb-0">{{ __('forms.temporary.id') }}</label>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch"
                                                id="skipTemporaryId" style="cursor: pointer;">
                                            <label class="form-check-label font-size-12 text-muted" for="skipTemporaryId"
                                                style="cursor: pointer;">
                                                រំលង / មិនបញ្ចូល
                                            </label>
                                        </div>
                                    </div>
                                    <div class="input-group">
                                        <input required data-pristine-required-message="{{ __('messages.required') }}"
                                            type="text" class="form-control" id="cboTemporaryId"
                                            placeholder="{{ __('forms.temporary.id') }}" name="cboTemporaryId"
                                            tabindex="2" />
                                    </div>
                                </div>
                            </div>

                            <!-- Day Number Field -->
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="cbodayOfNumber"
                                            class="form-label mb-0">{{ __('forms.day.number') }}</label>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch"
                                                id="skipDayNumber" style="cursor: pointer;">
                                            <label class="form-check-label font-size-12 text-muted" for="skipDayNumber"
                                                style="cursor: pointer;">
                                                រំលង / មិនបញ្ចូល
                                            </label>
                                        </div>
                                    </div>
                                    <input required data-pristine-required-message="{{ __('messages.required') }}"
                                        data-pristine-min-message="លំដាប់ ត្រូវតែធំជាងសូន្យ"
                                        data-pristine-integer-message="លំដាប់ ត្រូវតែលេខ" type="number"
                                        class="form-control" id="cbodayOfNumber"
                                        placeholder="{{ __('forms.day.number') }}" name="cbodayOfNumber"
                                        tabindex="2" />
                                </div>
                            </div>

                            <!-- Program -->
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cboProgram" class="form-label font-size-13 text-muted">
                                        {{ __('forms.program') }}
                                    </label>
                                    <select class="form-select" id="cboProgram" name="cboProgram" required
                                        data-pristine-required-message="{{ __('messages.required') }}">
                                        <option value="">{{ __('forms.search...') }}</option>
                                        @foreach ($program as $p)
                                            <option value="{{ $p->id }}">
                                                {{ $p->no }}-{{ $p->title }}</option>
                                        @endforeach
                                    </select>
                                    @error('cboProgram')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Program Sub -->
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cboProgramSub" class="form-label font-size-13 text-muted">
                                        {{ __('forms.program.sub') }}
                                    </label>
                                    <select id="cboProgramSub" class="form-select" name="cboProgramSub" required
                                        data-pristine-required-message="{{ __('messages.required') }}">
                                        <option value="">{{ __('forms.search...') }}</option>
                                    </select>
                                    @error('cboProgramSub')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Cluster -->
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cboCluster" class="form-label font-size-13 text-muted">
                                        {{ __('forms.cluster') }}
                                    </label>
                                    <select id="cboCluster" class="form-select" name="cboCluster" required
                                        data-pristine-required-message="{{ __('messages.required') }}">
                                        <option value="">{{ __('forms.search...') }}</option>
                                    </select>
                                    @error('cboCluster')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Sub Account -->
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cboSubAccount" class="form-label font-size-13 text-muted">
                                        {{ __('forms.sub.account') }}
                                    </label>
                                    <select class="form-control" id="cboSubAccount" name="cboSubAccount" required
                                        data-pristine-required-message="{{ __('messages.required') }}">
                                        <option value="">{{ __('forms.search...') }}</option>
                                        @foreach ($accountSub as $bv)
                                            <option value="{{ $bv->no }}">
                                                {{ $bv->no }}-{{ $bv->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('cboSubAccount')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Budget -->
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="budget">{{ __('forms.budget') }}</label>
                                    <input type="number" min="0" name="budget" id="budget" required
                                        class="form-control"
                                        data-pristine-required-message="{{ __('messages.required') }}" />
                                    @error('budget')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Transaction Date -->
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="transactionDate" class="form-label">{{ __('forms.select_date') }}</label>
                                    <input type="text" id="transactionDate" name="transactionDate"
                                        class="form-control" placeholder="{{ __('forms.select_transaction_date') }}"
                                        required data-pristine-required-message="{{ __('messages.required') }}" />
                                </div>
                            </div>

                            <!-- Request Date -->
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="requestDate" class="form-label">{{ __('forms.select_date') }}</label>
                                    <input type="text" id="requestDate" name="requestDate" class="form-control"
                                        placeholder="{{ __('forms.select_request_date') }}" required
                                        data-pristine-required-message="{{ __('messages.required') }}" />
                                </div>
                            </div>

                            <!-- File Attachment -->
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="fileInput"
                                            class="form-label mb-0">{{ __('forms.file.type') }}</label>

                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch"
                                                id="skipFileInput" style="cursor: pointer;">
                                            <label class="form-check-label font-size-12 text-muted" for="skipFileInput"
                                                style="cursor: pointer;">
                                                រំលង / មិនភ្ជាប់
                                            </label>
                                        </div>
                                    </div>

                                    <input type="file" id="fileInput" name="attachments" class="form-control"
                                        accept=".pdf,.doc,.docx" required data-allowed-extensions="pdf,doc,docx"
                                        data-pristine-required-message="{{ __('messages.required') }}" />
                                    <small class="form-text text-muted">Allowed types: PDF, DOC, DOCX (Max: 5MB per
                                        file)</small>

                                    @error('attachments.*')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label for="vDescription">{{ __('forms.document.description') }}</label>
                                <textarea name="txtDescription" id="vDescription" rows="5" class="form-control" required
                                    data-pristine-required-message="{{ __('messages.required') }}"></textarea>
                                @error('txtDescription')
                                    <div class="pristine-error text-help">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn btn-primary" type="submit" name="submit"
                                value="save">{{ __('buttons.save') }}</button>
                            <button class="btn btn-info" type="submit">{{ __('buttons.save.create') }}</button>

                            <a href="{{ url()->current() }}" class="btn btn-danger">
                                <i class="bi bi-arrow-clockwise"></i>
                                {{ __('buttons.delete') }}
                            </a>

                            <a class="btn btn-dark" href="{{ route('budgetMandate.index', $params) }}">
                                {{ __('buttons.back') }}
                            </a>
                        </div>
                    </form>
                </div>

                <div class="card-body border-top">
                    <table class="table table-bordered text-center align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ឥណទានអនុម័ត</th>
                                <th>ចលនាឥណទាន</th>
                                <th>ស្ថានភាពឥណទានថ្មី</th>
                                <th>ឥណទានទំនេរ</th>
                                <th>ធានាចំណាយពីមុន</th>
                                <th>ស្នើរសុំលើកនេះ</th>
                                <th>ឥណទាននៅសល់</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span id="fin_law">0</span></td>
                                <td><span id="credit_movement">0</span></td>
                                <td><span id="new_credit_status">0</span></td>
                                <td><span id="credit">0</span></td>
                                <td><span id="deadline_balance">0</span></td>
                                <td><span id="applying">0</span></td>
                                <td><span id="remaining_credit">0</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <!-- External Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script src="{{ asset('assets/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('assets/libs/summernote/summernote.min.js') }}"></script>
    <script src="{{ asset('assets/libs/dropzone/min/dropzone.min.js') }}"></script>
    <script src="{{ asset('assets/libs/pristinejs/pristine.min.js') }}"></script>

    <!-- Master Initialization Script -->

    <script>
        $(document).ready(function() {
            $('#vDescription').summernote({
                backColor: 'red',
                height: 150,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['color', ['color']],
                ]
            });
        });
        document.addEventListener('DOMContentLoaded', function() {
            const taskTypeSelect = document.getElementById('cboHeaderExpenseType');
            const taskTypeChoices = new Choices(taskTypeSelect, {
                searchEnabled: true,
                itemSelectText: '', // Hide "Press to select"
                placeholderValue: 'ជ្រើសរើសប្រភេទ', // Khmer placeholder
                searchPlaceholderValue: 'ស្វែងរក...', // Khmer search placeholder
                shouldSort: false
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('pristine-valid-example');
            if (!form) return;

            // =========================================================================
            // 1. MASTER PRISTINE VALIDATION ENGINE
            // =========================================================================
            const createPristine = () => {
                return new Pristine(form, {
                    classTo: 'form-group',
                    errorClass: 'has-danger',
                    successClass: 'has-success',
                    errorTextParent: 'form-group',
                    errorTextTag: 'div',
                    errorTextClass: 'pristine-error text-help text-danger font-size-14 mt-1'
                });
            };

            let pristine = createPristine();

            const refreshPristine = () => {
                pristine.destroy();
                form.querySelectorAll('.pristine-error').forEach(el => el.remove());
                pristine = createPristine();
                applyCustomFileValidators();
            };

            // =========================================================================
            // 2. UNIVERSAL SKIP TOGGLE ENGINE (TEXT / NUMBER / FILE INPUTS)
            // =========================================================================
            const setupSkipToggle = (checkboxId, inputId, skippedValue = '0', isFile = false) => {
                const checkbox = document.getElementById(checkboxId);
                const input = document.getElementById(inputId);
                if (!checkbox || !input) return;

                const origRequiredMsg = input.getAttribute('data-pristine-required-message') ||
                    "{{ __('messages.required') }}";
                const origMinMsg = input.getAttribute('data-pristine-min-message');
                const origIntMsg = input.getAttribute('data-pristine-integer-message');
                const origMin = input.getAttribute('min');

                checkbox.addEventListener('change', function() {
                    if (this.checked) {
                        input.value = skippedValue;
                        input.disabled = true;
                        input.readOnly = true;

                        input.classList.add('bg-success-subtle', 'text-success-emphasis',
                            'border-success');
                        input.style.setProperty('background-color', '#d1e7dd', 'important');
                        input.style.setProperty('border-color', '#198754', 'important');
                        input.style.setProperty('color', '#0f5132', 'important');

                        input.removeAttribute('required');
                        input.removeAttribute('data-pristine-required-message');
                        if (origMinMsg) input.removeAttribute('data-pristine-min-message');
                        if (origIntMsg) input.removeAttribute('data-pristine-integer-message');
                        if (origMin) input.removeAttribute('min');

                        pristine.reset(input);
                    } else {
                        input.value = '';
                        input.disabled = false;
                        input.readOnly = false;

                        input.classList.remove('bg-success-subtle', 'text-success-emphasis',
                            'border-success');
                        input.style.removeProperty('background-color');
                        input.style.removeProperty('border-color');
                        input.style.removeProperty('color');

                        input.setAttribute('required', 'true');
                        input.setAttribute('data-pristine-required-message', origRequiredMsg);
                        if (origMinMsg) input.setAttribute('data-pristine-min-message', origMinMsg);
                        if (origIntMsg) input.setAttribute('data-pristine-integer-message', origIntMsg);
                        if (origMin) input.setAttribute('min', origMin);
                    }
                    refreshPristine();
                });

                if (isFile) {
                    input.addEventListener('change', () => pristine.validate(input));
                }
            };

            setupSkipToggle('skipTemporaryId', 'cboTemporaryId', 'មិនមាន');
            setupSkipToggle('skipDayNumber', 'cbodayOfNumber', 'មិនមាន');
            setupSkipToggle('skipFileInput', 'fileInput', '', true);

            // =========================================================================
            // 3. CUSTOM FILE VALIDATORS (SIZE & EXTENSION)
            // =========================================================================
            const fileInput = document.getElementById('fileInput');
            const skipFileCheckbox = document.getElementById('skipFileInput');

            const applyCustomFileValidators = () => {
                if (!fileInput) return;
                const maxMB = parseFloat(fileInput.getAttribute('data-max-size')) || 5;
                const maxBytes = maxMB * 1024 * 1024;
                const allowedExts = (fileInput.getAttribute('data-allowed-extensions') || '').toLowerCase()
                    .split(',').map(ext => ext.trim());

                pristine.addValidator(fileInput, function(value) {
                    if ((skipFileCheckbox && skipFileCheckbox.checked) || fileInput.disabled ||
                        fileInput.files.length === 0) return true;
                    for (let i = 0; i < fileInput.files.length; i++) {
                        if (fileInput.files[i].size > maxBytes) return false;
                    }
                    return true;
                }, `ទំហំឯកសារនីមួយៗមិនត្រូវលើសពី ${maxMB}MB ឡើយ`, 2, false);

                pristine.addValidator(fileInput, function(value) {
                        if ((skipFileCheckbox && skipFileCheckbox.checked) || fileInput.disabled ||
                            fileInput.files.length === 0) return true;
                        for (let i = 0; i < fileInput.files.length; i++) {
                            const fileExt = fileInput.files[i].name.split('.').pop().toLowerCase();
                            if (!allowedExts.includes(fileExt)) return false;
                        }
                        return true;
                    }, `ប្រភេទឯកសារមិនត្រឹមត្រូវ! អនុញ្ញាតតែ (${allowedExts.join(', ').toUpperCase()})`, 2,
                    false);
            };

            applyCustomFileValidators();

            // =========================================================================
            // 4. CHOICES.JS DROPDOWNS & AJAX DEPENDENCY ROUTING
            // =========================================================================
            const initChoices = (selector, opts = {}) => {
                const el = document.querySelector(selector);
                if (!el) return null;
                return new Choices(el, Object.assign({
                    searchEnabled: true,
                    itemSelectText: '',
                    placeholder: true,
                    placeholderValue: 'ស្វែងរក...',
                    shouldSort: false
                }, opts));
            };

            let voucherChoices = initChoices('#cboPaymentVoucherNumber');
            let legalNumberChoices = initChoices('#cboLegalNumber');
            let programSubChoices = initChoices('#cboProgramSub');
            let clusterChoices = initChoices('#cboCluster');
            initChoices('#cboHeaderExpenseType');
            initChoices('#cboExpenseType');
            initChoices('#cboProgram');
            initChoices('#cboSubAccount');

            const clearDropdown = (selector, instanceRef) => {
                if (instanceRef) instanceRef.destroy();
                const el = document.querySelector(selector);
                if (el) el.innerHTML = `<option value="">{{ __('forms.search...') }}</option>`;
                return initChoices(selector);
            };

            const setDropdownHtml = (selector, instanceRef, htmlContent) => {
                if (instanceRef) instanceRef.destroy();
                const el = document.querySelector(selector);
                if (el) el.innerHTML = htmlContent;
                return initChoices(selector);
            };

            const loadDependentOptions = (url, data, targetSelector, instanceRef, onSuccessCallback) => {
                $.ajax({
                    url: url,
                    type: 'GET',
                    data: data,
                    success: function(response) {
                        const newInstance = setDropdownHtml(targetSelector, instanceRef, response);
                        if (onSuccessCallback) onSuccessCallback(newInstance);
                    },
                    error: () => clearDropdown(targetSelector, instanceRef)
                });
            };

            const ministryId = @json($ministry->id ?? null);
            const expenseTypeSelect = document.getElementById('cboExpenseType');
            const voucherEl = document.getElementById('cboPaymentVoucherNumber');
            const skipVoucherCheckbox = document.getElementById('skipPaymentVoucher');
            const legalNumberEl = document.getElementById('cboLegalNumber');
            const skipLegalNumberCheckbox = document.getElementById('skipLegalNumber');

            const resetChoicesSelect = (choicesInstance, selectEl) => {
                if (choicesInstance) {
                    choicesInstance.removeActiveItems();
                    choicesInstance.clearChoices();
                    choicesInstance.setChoices([], 'value', 'label', true);
                }
                if (selectEl) selectEl.value = '';
            };

            const resetAutoFilledFields = () => {
                $('#legalName').val('').prop('readonly', false);
                if ($('#vDescription').length) {
                    $('#vDescription').summernote('code', '');
                    $('#vDescription').summernote('enable');
                }
            };

            const resetVoucherAndLegalFields = () => {
                resetChoicesSelect(voucherChoices, voucherEl);
                resetChoicesSelect(legalNumberChoices, legalNumberEl);
                resetAutoFilledFields();
            };

            const loadVouchersAndLegalNumbers = (expenseTypeId) => {
                resetVoucherAndLegalFields();

                if (!expenseTypeId || !ministryId) return;

                const loadingChoice = [{
                    value: '',
                    label: 'កំពុងផ្ទុក...',
                    disabled: true,
                    selected: true
                }];
                voucherChoices?.setChoices(loadingChoice, 'value', 'label', true);
                legalNumberChoices?.setChoices(loadingChoice, 'value', 'label', true);

                $.ajax({
                    url: "{{ route('budgetMandate.get.expense_type_id') }}",
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        ministry_id: ministryId,
                        expense_type_id: expenseTypeId
                    },
                    success: (res) => {
                        const vouchers = Array.isArray(res) ? res : (res.vouchers || []);
                        const legalNumbers = Array.isArray(res) ? [] : (res.legal_numbers || []);

                        voucherChoices?.setChoices(vouchers, 'value', 'label', true);
                        legalNumberChoices?.setChoices(legalNumbers, 'value', 'label', true);

                        if (skipVoucherCheckbox?.checked) voucherChoices?.disable();
                        if (skipLegalNumberCheckbox?.checked) legalNumberChoices?.disable();
                    },
                    error: (xhr, status, err) => {
                        console.error('ExpenseType AJAX error:', status, err, xhr.responseText);
                        resetVoucherAndLegalFields();
                    }
                });
            };

            if (expenseTypeSelect) {
                expenseTypeSelect.addEventListener('change', function() {
                    loadVouchersAndLegalNumbers(this.value);
                });
            }

            // Reusable Skip Toggle for Choices.js Select Dropdowns
            const setupChoicesSkipToggle = (checkboxEl, selectEl, choicesInstance) => {
                if (!checkboxEl || !selectEl || !choicesInstance) return;
                const origReqMsg = selectEl.getAttribute('data-pristine-required-message') ||
                    "{{ __('messages.required') }}";

                checkboxEl.addEventListener('change', function() {
                    const choicesInner = selectEl.closest('.choices')?.querySelector('.choices__inner');

                    if (this.checked) {
                        resetChoicesSelect(choicesInstance, selectEl);
                        selectEl.disabled = true;
                        selectEl.removeAttribute('required');
                        selectEl.removeAttribute('data-pristine-required-message');
                        choicesInstance.disable();

                        if (choicesInner) {
                            choicesInner.style.setProperty('background-color', '#d1e7dd', 'important');
                            choicesInner.style.setProperty('border-color', '#198754', 'important');
                        }
                        pristine.reset(selectEl);
                    } else {
                        selectEl.disabled = false;
                        selectEl.setAttribute('required', 'true');
                        selectEl.setAttribute('data-pristine-required-message', origReqMsg);
                        choicesInstance.enable();

                        if (choicesInner) {
                            choicesInner.style.removeProperty('background-color');
                            choicesInner.style.removeProperty('border-color');
                        }
                    }
                    refreshPristine();
                });
            };

            setupChoicesSkipToggle(skipVoucherCheckbox, voucherEl, voucherChoices);
            setupChoicesSkipToggle(skipLegalNumberCheckbox, legalNumberEl, legalNumberChoices);

            // Auto-fill Legal Name & Description when either Voucher Number or Legal Number is selected
            const handleAutoFillFromChoice = (choicesInstance) => {
                const selected = choicesInstance?.getValue();
                const legalNameInput = document.getElementById('legalName');

                if (selected && selected.customProperties && selected.value !== '') {
                    if (legalNameInput) {
                        legalNameInput.value = selected.customProperties.legal_name || '';
                        legalNameInput.readOnly = true;
                    }
                    if ($('#vDescription').length) {
                        $('#vDescription').summernote('code', selected.customProperties.description || '');
                        $('#vDescription').summernote('disable');
                    }
                } else {
                    resetAutoFilledFields();
                }
                if (legalNameInput) pristine.validate(legalNameInput);
            };

            voucherEl?.addEventListener('change', () => handleAutoFillFromChoice(voucherChoices));
            legalNumberEl?.addEventListener('change', () => handleAutoFillFromChoice(legalNumberChoices));

            // Program -> ProgramSub
            $('#cboProgram').on('change', function() {
                const programId = $(this).val();
                programSubChoices = clearDropdown('#cboProgramSub', programSubChoices);
                clusterChoices = clearDropdown('#cboCluster', clusterChoices);
                if (!programId) return;

                loadDependentOptions("{{ route('budgetMandate.by.program_sub') }}", {
                    program_id: programId
                }, '#cboProgramSub', programSubChoices, (inst) => programSubChoices = inst);
            });

            // ProgramSub -> Cluster
            $('#cboProgramSub').on('change', function() {
                const programSubId = $(this).val();
                clusterChoices = clearDropdown('#cboCluster', clusterChoices);
                if (!programSubId) return;

                loadDependentOptions("{{ route('budgetMandate.by.cluster') }}", {
                    program_sub_id: programSubId
                }, '#cboCluster', clusterChoices, (inst) => clusterChoices = inst);
            });

            form.querySelectorAll('select').forEach(select => {
                select.addEventListener('change', () => pristine.validate(select));
            });

            // =========================================================================
            // 5. FLATPICKR DATEPICKERS & SUMMERNOTE EDITOR
            // =========================================================================
            const initFlatpickr = (id) => {
                const el = document.getElementById(id);
                if (!el) return;
                flatpickr(el, {
                    dateFormat: 'Y-m-d',
                    altInput: true,
                    altFormat: 'd/m/Y',
                    allowInput: true,
                    defaultDate: el.value || null,
                    onChange: (dates, str, inst) => pristine.validate(inst.element),
                    onClose: (dates, str, inst) => pristine.validate(inst.element)
                });
            };

            initFlatpickr('transactionDate');
            initFlatpickr('requestDate');

            if ($('#vDescription').length) {
                $('#vDescription').summernote({
                    height: 150,
                    toolbar: [
                        ['style', ['bold', 'italic', 'underline', 'clear']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['color', ['color']]
                    ],
                    callbacks: {
                        onChange: function(contents) {
                            const clean = contents.replace(/<\/?[^>]+(>|$)/g, "").trim();
                            document.getElementById('vDescription').value = clean === '' ? '' :
                            contents;
                            pristine.validate(document.getElementById('vDescription'));
                        }
                    }
                });
            }

            // =========================================================================
            // 6. LIVE BUDGET BALANCE CALCULATOR
            // =========================================================================
            const n = v => (isNaN(+v) ? 0 : +v);
            const fmt = v => n(v).toLocaleString('en-US', {
                maximumFractionDigits: 2
            });
            const setText = (id, val) => {
                const el = document.getElementById(id);
                if (el) el.textContent = fmt(val);
            };
            const resetNumbers = () => ['fin_law', 'credit_movement', 'new_credit_status', 'credit',
                'deadline_balance', 'applying', 'remaining_credit'
            ].forEach(id => setText(id, 0));

            const recomputeRemaining = () => {
                const budgetInput = document.getElementById('budget');
                const apply = n(budgetInput?.value);
                const credit = n((document.getElementById('credit')?.textContent || '0').replace(/,/g, ''));
                setText('applying', apply);
                setText('remaining_credit', Math.max(credit - apply, 0));
                if (credit - apply < 0 && budgetInput) budgetInput.value = '';
            };

            function fetchEarlyBalance() {
                const programId = $('#cboProgram').val();
                const programSubId = $('#cboProgramSub').val();
                const clusterId = $('#cboCluster').val();
                const accountSubId = $('#cboSubAccount').val();

                if (!programId || !programSubId || !clusterId || !accountSubId) {
                    resetNumbers();
                    return;
                }

                $.ajax({
                    url: "{{ route('budgetMandate.getEarlyBalance', ['params' => $params]) }}",
                    type: "GET",
                    dataType: "json",
                    data: {
                        program_id: programId,
                        program_sub_id: programSubId,
                        cluster_id: clusterId,
                        account_sub_id: accountSubId
                    },
                    success: function(data) {
                        if (data && data.exists !== false) {
                            setText('fin_law', data.fin_law);
                            setText('credit_movement', data.credit_movement);
                            setText('new_credit_status', data.new_credit_status);
                            setText('credit', data.credit);
                            setText('deadline_balance', data.deadline_balance);
                            recomputeRemaining();
                        } else {
                            resetNumbers();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error details:", status, error, xhr.responseText);
                        resetNumbers();
                    }
                });
            }

            $(document).on('change', '#cboProgram, #cboProgramSub, #cboCluster, #cboSubAccount', function() {
                fetchEarlyBalance();
            });

            document.getElementById('budget')?.addEventListener('input', recomputeRemaining);

            // =========================================================================
            // 7. MASTER FORM SUBMIT GATEKEEPER
            // =========================================================================
            let isSubmitting = false;

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                if (isSubmitting) return;

                if ($('#vDescription').length) {
                    const summernoteContent = $('#vDescription').summernote('isEmpty') ?
                        '' :
                        $('#vDescription').summernote('code');
                    document.getElementById('vDescription').value = summernoteContent;
                }

                const isValid = pristine.validate();

                if (isValid) {
                    isSubmitting = true;

                    form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(btn => {
                        btn.disabled = true;
                    });

                    form.querySelectorAll(':disabled').forEach(el => {
                        el.disabled = false;
                    });

                    if ($('#vDescription').length && $('#vDescription').summernote('isDisabled')) {
                        $('#vDescription').summernote('enable');
                    }

                    HTMLFormElement.prototype.submit.call(form);
                } else {
                    const firstError = form.querySelector('.has-danger');
                    if (firstError) {
                        firstError.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                }
            });
        });
    </script>
@endsection
