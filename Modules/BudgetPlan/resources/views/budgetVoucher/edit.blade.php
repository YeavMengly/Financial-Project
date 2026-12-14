@extends('layouts.master')

@section('css')
    <link href="{{ asset('assets/libs/summernote/summernote.min.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/libs/flatpickr/flatpickr.min.css') }}">
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">{{ __('buttons.edit') }}</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript:void(0)">{{ __('menus.voucher') }}</a></li>
                        <li class="breadcrumb-item active">{{ __('buttons.edit') }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <form id="pristine-valid-example"
                        action="{{ route('budgetVoucher.update', ['params' => $params, 'id' => $module->id]) }}"
                        method="POST" enctype="multipart/form-data" novalidate autocomplete="off">
                        @csrf

                        <div class="row">
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label>{{ __('forms.legal.id') }}</label>
                                    <input required data-pristine-required-message="{{ __('messages.required') }}"
                                        data-pristine-min-message="លំដាប់ ត្រូវតែធំជាងសូន្យ"
                                        data-pristine-integer-message="លំដាប់ ត្រូវតែលេខ" min="1" type="number"
                                        class="form-control" placeholder="{{ __('forms.legal.id') }}" name="legalID"
                                        value="{{ old('legalID', $module->legal_id) }}" tabindex="2" />
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">

                                    <label for="legalDate" class="form-label">{{ __('forms.select_legal_date') }}</label>
                                    <input type="text" id="legalDate" name="legalDate" class="form-control"
                                        value="{{ old('legalDate', $module->legal_date) }}"
                                        placeholder="{{ __('forms.select_legal_date') }}" required
                                        data-pristine-required-message="{{ __('messages.required') }}" />
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="paymentVoucher"
                                            class="form-label mb-0">{{ __('forms.payment.voucher') }}</label>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch"
                                                id="skipPaymentVoucher" style="cursor: pointer;"
                                                {{ empty($module->payment_voucher_number) ? 'checked' : '' }}>
                                            <label class="form-check-label font-size-12 text-muted" for="skipPaymentVoucher"
                                                style="cursor: pointer;">
                                                រំលង / មិនបញ្ចូលលេខ
                                            </label>
                                        </div>
                                    </div>

                                    <input id="paymentVoucher" name="paymentVoucher"
                                        {{-- data-pristine-required-message="{{ __('messages.required') }}" --}}
                                        data-pristine-min-message="លំដាប់ ត្រូវតែធំជាងសូន្យ"
                                        data-pristine-integer-message="លំដាប់ ត្រូវតែលេខ" type="number"
                                        value="{{ old('paymentVoucher', $module->payment_voucher_number) }}"
                                        class="form-control" placeholder="{{ __('forms.payment.voucher') }}"
                                        {{ empty($module->payment_voucher_number) ? 'disabled' : 'required min=0' }}
                                        tabindex="2" />
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="legalNumber"
                                            class="form-label mb-0">{{ __('forms.legal.number') }}</label>
                                        <div class="form-check form-switch mb-0">
                                            <!-- Check the switch automatically if the value is empty/skipped in DB -->
                                            <input class="form-check-input" type="checkbox" role="switch" tabindex="4"
                                                id="skipLegalNumber" style="cursor: pointer;"
                                                {{ empty($module->legal_number) ? 'checked' : '' }}>
                                            <label class="form-check-label font-size-12 text-muted" for="skipLegalNumber"
                                                style="cursor: pointer;">
                                                រំលង / មិនបញ្ចូលលេខ
                                            </label>
                                        </div>
                                    </div>

                                    <input class="form-control" id="legalNumber" name="legalNumber"
                                        data-pristine-required-message="{{ __('messages.required') }}" type="text"
                                        value="{{ old('legalNumber', $module->legal_number) }}"
                                        placeholder="{{ __('forms.legal.number') }}"
                                        {{ empty($module->legal_number) ? 'disabled' : 'required' }} tabindex="5">
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="legalName"
                                            class="form-label mb-0">{{ __('forms.legal.name') }}</label>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch"
                                                id="skipLegalName" style="cursor: pointer;"
                                                {{ empty($module->legal_name) ? 'checked' : '' }}>
                                            <label class="form-check-label font-size-12 text-muted" for="skipLegalName"
                                                style="cursor: pointer;">
                                                រំលង / មិនបញ្ចូលលេខ
                                            </label>
                                        </div>
                                    </div>

                                    <input class="form-control" id="legalName" name="legalName"
                                        data-pristine-required-message="{{ __('messages.required') }}" type="text"
                                        value="{{ old('legalName', $module->legal_name) }}"
                                        placeholder="{{ __('forms.legal.name') }}"
                                        {{ empty($module->legal_name) ? 'disabled' : 'required' }} tabindex="6">
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cboProgram" class="form-label font-size-13 text-muted">
                                        {{ __('forms.program') }}
                                    </label>
                                    <select id="cboProgram" class="form-select" name="cboProgram" required
                                        data-pristine-required-message="{{ __('messages.required') }}">
                                        <option value="">{{ __('forms.search...') }}</option>
                                        @foreach ($program as $p)
                                            <option value="{{ $p->id }}"
                                                {{ $module->program_id == $p->id ? 'selected' : '' }}>
                                                {{ $p->no }}-{{ $p->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('cboProgram')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cboProgramSub" class="form-label font-size-13 text-muted">
                                        {{ __('forms.program.sub') }}
                                    </label>
                                    <select id="cboProgramSub" class="form-select" name="cboProgramSub" required
                                        data-old="{{ old('cboProgramSub', $module->program_sub_id ?? '') }}"
                                        data-pristine-required-message="{{ __('messages.required') }}">
                                        <option value="">{{ __('forms.search...') }}</option>
                                    </select>

                                    @error('cboProgramSub')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cboCluster" class="form-label font-size-13 text-muted">
                                        {{ __('forms.cluster') }}
                                    </label>
                                    <select id="cboCluster" class="form-select" name="cboCluster"
                                        data-old="{{ old('cboCluster', $module->cluster_id ?? '') }}">
                                        <option value="">ស្វែងរក...</option>
                                    </select>

                                    @error('cboCluster')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- <div class="col-lg-4 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cboAgency" class="form-label font-size-13 text-muted">
                                        {{ __('forms.agency') }}
                                    </label>
                                    <select id="cboAgency" class="form-select" name="cboAgency" required
                                        data-old="{{ old('cboAgency', $module->agency_id ?? '') }}"
                                        data-pristine-required-message="{{ __('messages.required') }}">
                                        <option value="">{{ __('forms.search...') }}</option>
                                    </select>
                                    @error('cboAgency')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div> --}}

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cboSubAccount"
                                        class="form-label font-size-13 text-muted">{{ __('forms.sub.account') }}</label>
                                    <select class="form-control" id="cboSubAccount" name="cboSubAccount" required>
                                        <option value="">{{ __('forms.search...') }}</option>
                                        @foreach ($accountSub as $bv)
                                            <option value="{{ $bv->no }}"
                                                {{ old('cboSubAccount', $module->account_sub_id) == $bv->no ? 'selected' : '' }}>
                                                {{ $bv->no }}-{{ $bv->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('cboSubAccount')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="budget">{{ __('forms.budget') }}</label>
                                    <input type="number" min="0" name="budget" id="budget"
                                        class="form-control" value="{{ old('budget', $module->budget) }}"
                                        data-pristine-required-message="{{ __('messages.required') }}" />
                                    @error('budget')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cboHeaderExpenseType"
                                        class="form-label font-size-13 text-muted">{{ __('forms.header.expense.type') }}</label>
                                    <select class="form-select" id="cboHeaderExpenseType" name="cboHeaderExpenseType"
                                        required tabindex="13"
                                        data-pristine-required-message="{{ __('messages.required') }}">
                                        <option value="">{{ __('forms.search...') }}</option>
                                        @foreach ($headerExpenseTypes as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $module->header_expense_type_id == $item->id ? 'selected' : '' }}>
                                                {{ $item->name_kh }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cboExpenseType"
                                        class="form-label font-size-13 text-muted">{{ __('forms.expense.type') }}</label>
                                    <select class="form-select" id="cboExpenseType" name="cboExpenseType" required
                                        tabindex="13" data-pristine-required-message="{{ __('messages.required') }}">
                                        <option value="">{{ __('forms.search...') }}</option>
                                        @foreach ($expenseType as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $module->expense_type_id == $item->id ? 'selected' : '' }}>
                                                {{ $item->name_kh }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3"> <label for="transactionDate"
                                        class="form-label">{{ __('forms.select_date') }}( PO
                                        FMIS )</label>
                                    <input type="text" id="transactionDate" name="transactionDate"
                                        class="form-control"
                                        value="{{ old('transactionDate', $module->transaction_date) }}"
                                        placeholder="{{ __('forms.select_transaction_date') }}" required
                                        data-pristine-required-message="{{ __('messages.required') }}" />
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="fileInput"
                                        class="form-label">{{ __('forms.select_request_date') }}</label>
                                    <input type="text" id="requestDate" name="requestDate" class="form-control"
                                        value="{{ old('requestDate', $module->request_date) }}"
                                        placeholder="{{ __('forms.select_request_date') }}" required
                                        data-pristine-required-message="{{ __('messages.required') }}" />
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label for="vDescription">{{ __('forms.document.description') }}</label>
                                <textarea name="txtDescription" id="vDescription" rows="5" class="form-control" required
                                    data-pristine-required-message="{{ __('messages.required') }}">{{ old('txtDescription', $module->description) }}</textarea>
                                @error('txtDescription')
                                    <div class="pristine-error text-help">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary"
                                id="insertToTableBtn">{{ __('buttons.save') }}</button>
                            <a class="btn btn-dark"
                                href="{{ route('budgetVoucher.index', $params) }}">{{ __('buttons.back') }}</a>
                        </div>
                    </form>
                </div>

                {{-- Numbers table (same as create) --}}
                <div class="card-body">
                    <table class="table table-bordered text-center align-middle">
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
    <script src="{{ asset('assets/libs/pristinejs/pristine.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/form-validations.init.js') }}"></script>
    <script src="{{ asset('assets/libs/summernote/summernote.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script src="{{ asset('assets/libs/flatpickr/flatpickr.min.js') }}"></script>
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
    </script>
    <script>
        const transactionDateInput = document.getElementById('transactionDate');
        const requestDateInput = document.getElementById('requestDate');
        const legalDateInput = document.getElementById('legalDate');

        if (transactionDateInput) {
            flatpickr(transactionDateInput, {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd/m/Y',
                allowInput: true,
                defaultDate: transactionDateInput.value || null
            });
        }

        if (requestDateInput) {
            flatpickr(requestDateInput, {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd/m/Y',
                allowInput: true,
                defaultDate: requestDateInput.value || null
            });
        }

        if (legalDateInput) {
            flatpickr(legalDateInput, {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd/m/Y',
                allowInput: true,
                defaultDate: legalDateInput.value || null
            });
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const cboProgram = document.getElementById('cboProgram');
            const cboProgramSub = document.getElementById('cboProgramSub');
            const cboCluster = document.getElementById('cboCluster');
            const cboSubAccount = document.getElementById('cboSubAccount');
            const budgetInput = document.getElementById('budget');

            const ENDPOINT = "{{ route('budgetVoucher.editEarlyBalance', ['params' => $params]) }}";

            function toNumber(v) {
                v = (v || '').toString().replace(/,/g, '');
                return isNaN(parseFloat(v)) ? 0 : parseFloat(v);
            }

            function formatNumber(v) {
                return toNumber(v).toLocaleString('en-US', {
                    maximumFractionDigits: 2
                });
            }

            function setText(id, val) {
                const el = document.getElementById(id);
                if (el) el.textContent = formatNumber(val);
            }

            function resetBalances() {
                ['fin_law', 'credit_movement', 'new_credit_status', 'credit', 'deadline_balance', 'applying',
                    'remaining_credit'
                ]
                .forEach(id => setText(id, 0));
            }

            function recomputeRemaining() {
                const apply = toNumber(budgetInput?.value);
                const credit = toNumber(document.getElementById('credit')?.textContent);
                const deadline = toNumber(document.getElementById('deadline_balance')?.textContent);

                setText('applying', apply);
                setText('remaining_credit', Math.max(credit - apply, 0));
                setText('deadline_balance', Math.max(deadline - apply, 0));
            }

            function getSelections() {
                return {
                    programId: cboProgram?.value || '',
                    programSubId: cboProgramSub?.value || '',
                    clusterId: cboCluster?.value || '',
                    accountSubId: cboSubAccount?.value || ''
                };
            }

            async function loadBalances() {
                const {
                    programId,
                    programSubId,
                    clusterId,
                    accountSubId
                } = getSelections();

                if (!programId || !programSubId || !clusterId || !accountSubId) {
                    resetBalances();
                    return;
                }

                try {
                    const url = new URL(ENDPOINT, window.location.origin);
                    url.searchParams.set('program_id', programId);
                    url.searchParams.set('program_sub_id', programSubId);
                    url.searchParams.set('cluster_id', clusterId);
                    url.searchParams.set('account_sub_id', accountSubId);

                    const res = await fetch(url.toString(), {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                    const data = await res.json();
                    if (!res.ok) throw new Error(data?.message || 'Failed to load balances');

                    setText('fin_law', data.fin_law);
                    setText('credit_movement', data.credit_movement);
                    setText('new_credit_status', data.new_credit_status);
                    setText('credit', data.credit);
                    setText('deadline_balance', data.deadline_balance);

                    recomputeRemaining();
                } catch (err) {
                    console.error(err);
                    resetBalances();
                }
            }

            window.addEventListener('load', function() {
                loadBalances();
            });

            [cboProgram, cboProgramSub, cboCluster, cboSubAccount].forEach(el => {
                el?.addEventListener('change', loadBalances);
            });

            budgetInput?.addEventListener('input', recomputeRemaining);
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            ['cboProgram', 'cboSubAccount', 'cboExpenseType', 'cboHeaderExpenseType'].forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    new Choices(element, {
                        searchEnabled: true,
                        itemSelectText: '',
                        placeholder: true,
                        placeholderValue: 'ស្វែងរក...',
                        shouldSort: false
                    });
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            /* ================== Choices Instances ================== */
            let programSubChoices = initChoices('#cboProgramSub');
            let clusterChoices = initChoices('#cboCluster');

            function initChoices(selector) {
                return new Choices(selector, {
                    searchEnabled: true,
                    itemSelectText: '',
                    placeholder: true,
                    placeholderValue: "ស្វែងរក..."
                });
            }

            /* ================== Helpers ================== */
            function resetSelect(selector) {
                $(selector).html(`<option value="">{{ __('forms.search...') }}</option>`);
            }

            function resetChoices(selector, instance) {
                instance.destroy();
                return initChoices(selector);
            }

            function loadOptions({
                url,
                data,
                targetSelect,
                instanceRefSetter
            }) {
                $.ajax({
                    url,
                    type: "GET",
                    data,
                    success: function(html) {
                        $(targetSelect).html(html);
                        instanceRefSetter();
                    },
                    error: function() {
                        resetSelect(targetSelect);
                    }
                });
            }

            /* ================== Handlers ================== */
            function handleProgramChangeForProgramSub(programId, selectedId = null) {
                resetSelect('#cboProgramSub');
                programSubChoices = resetChoices('#cboProgramSub', programSubChoices);

                if (!programId) return;

                loadOptions({
                    url: "{{ route('budgetVoucher.edit.program_sub') }}",
                    data: {
                        program_id: programId,
                        selected_id: selectedId
                    },
                    targetSelect: '#cboProgramSub',
                    instanceRefSetter: () => {
                        programSubChoices = resetChoices('#cboProgramSub', programSubChoices);
                    }
                });
            }

            function handleProgramSubChangeForCluster(programSubId, selectedId = null) {
                resetSelect('#cboCluster');
                clusterChoices = resetChoices('#cboCluster', clusterChoices);

                if (!programSubId) return;

                loadOptions({
                    url: "{{ route('budgetVoucher.edit.cluster') }}",
                    data: {
                        program_sub_id: programSubId,
                        selected_id: selectedId
                    },
                    targetSelect: '#cboCluster',
                    instanceRefSetter: () => {
                        clusterChoices = resetChoices('#cboCluster', clusterChoices);
                    }
                });
            }

            /* ================== PRELOAD EDIT DATA ================== */
            const programId = $('#cboProgram').val();
            const oldProgramSubId = $('#cboProgramSub').data('old');
            const oldClusterId = $('#cboCluster').data('old');

            if (programId) {
                handleProgramChangeForProgramSub(programId, oldProgramSubId);

                if (oldProgramSubId) {
                    handleProgramSubChangeForCluster(oldProgramSubId, oldClusterId);
                }
            }

            /* ================== EVENTS ================== */
            $('#cboProgram').on('change', function() {
                const programId = $(this).val();

                handleProgramChangeForProgramSub(programId);
                handleProgramSubChangeForCluster(null);
            });

            $('#cboProgramSub').on('change', function() {
                handleProgramSubChangeForCluster($(this).val());
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('pristine-valid-example');
            if (!form) return;

            const pristineConfig = {
                classTo: 'form-group',
                errorClass: 'has-danger',
                successClass: 'has-success',
                errorTextParent: 'form-group',
                errorTextTag: 'div',
                errorTextClass: 'text-danger mt-1'
            };

            let pristine = new Pristine(form, pristineConfig);

            const rebuildPristine = () => {
                if (pristine && typeof pristine.destroy === 'function') {
                    pristine.destroy();
                }
                // Clear any leftover pristine error text nodes
                form.querySelectorAll('.pristine-error').forEach(el => el.remove());
                pristine = new Pristine(form, pristineConfig);
            };

            const fields = [{
                    checkbox: document.getElementById('skipPaymentVoucher'),
                    input: document.getElementById('paymentVoucher'),
                    min: '1'
                },
                {
                    checkbox: document.getElementById('skipLegalNumber'),
                    input: document.getElementById('legalNumber')
                },
                {
                    checkbox: document.getElementById('skipLegalName'),
                    input: document.getElementById('legalName')
                },
                {
                    checkbox: document.getElementById('skipFileInput'),
                    input: document.getElementById('fileInput')
                }
            ];

            function applySkipState(field) {
                const {
                    checkbox,
                    input,
                    min
                } = field;
                if (!checkbox || !input) return;

                const group = input.closest('.form-group');

                if (checkbox.checked) {
                    input.value = '';
                    input.disabled = true;
                    input.removeAttribute('required');
                    input.removeAttribute('min');
                    input.removeAttribute('data-pristine-required-message');
                    input.removeAttribute('data-pristine-min-message');

                    input.classList.add('border-success', 'bg-success-subtle');
                    if (group) {
                        group.classList.remove('has-danger');
                        group.classList.add('has-success');
                    }
                } else {
                    input.disabled = false;
                    input.setAttribute('required', 'required');
                    input.setAttribute('data-pristine-required-message', "{{ __('messages.required') }}");

                    if (min) {
                        input.setAttribute('min', min);
                        input.setAttribute('data-pristine-min-message', 'លំដាប់ ត្រូវតែធំជាងសូន្យ');
                    }

                    input.classList.remove('border-success', 'bg-success-subtle');
                    if (group) {
                        group.classList.remove('has-success');
                    }
                }
            }

            fields.forEach(field => {
                if (!field.checkbox || !field.input) return;
                applySkipState(field);
                field.checkbox.addEventListener('change', function() {
                    applySkipState(field);
                    rebuildPristine();
                });
            });

            // Rebuild once after initial states are applied
            rebuildPristine();

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                // 1. Apply skip state & rebuild Pristine right before validating
                fields.forEach(applySkipState);
                rebuildPristine();

                // 2. Validate active (non-skipped) fields only
                const valid = pristine.validate();
                if (!valid) {
                    return false;
                }

                // 3. Re-enable skipped inputs with empty value so Laravel receives paymentVoucher = null
                fields.forEach(({
                    checkbox,
                    input
                }) => {
                    if (checkbox?.checked && input) {
                        input.disabled = false;
                        input.value = '';
                    }
                });

                // 4. Submit natively without re-triggering Pristine's submit listener
                HTMLFormElement.prototype.submit.call(form);
            });
        });
    </script>
@endsection
