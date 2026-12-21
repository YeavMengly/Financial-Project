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
                <h4 class="mb-sm-0 font-size-18">{{ __('menus.mandate') }}</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript:void(0)">{{ __('menus.mandate') }}</a></li>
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
                        action="{{ route('budgetMandate.update', ['params' => $params, 'id' => $module->id]) }}"
                        method="POST" enctype="multipart/form-data" novalidate autocomplete="off">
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
                                            <option value="{{ $item->id }}"
                                                {{ $item->id == $module->header_expense_type_id ? 'selected' : '' }}>
                                                {{ $item->name_kh }}
                                            </option>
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
                                            <option value="{{ $item->id }}"
                                                {{ $item->id == $module->expense_type_id ? 'selected' : '' }}>
                                                {{ $item->name_kh }}
                                            </option>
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
                                                id="skipPaymentVoucher" style="cursor: pointer;"
                                                {{ empty($module->payment_voucher_number) ? 'checked' : '' }}>
                                            <label class="form-check-label font-size-12 text-muted" for="skipPaymentVoucher"
                                                style="cursor: pointer;">
                                                រំលង / មិនបញ្ចូលលេខ
                                            </label>
                                        </div>
                                    </div>

                                    <select id="cboPaymentVoucherNumber" class="form-select" name="cboPaymentVoucherNumber"
                                        data-old="{{ old('cboPaymentVoucherNumber', $module->payment_voucher_number ?? '') }}"
                                        data-pristine-required-message="{{ __('messages.required') }}"
                                        {{ empty($module->payment_voucher_number) ? 'disabled' : 'required' }}>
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
                                                id="skipLegalNumber" style="cursor: pointer;"
                                                {{ empty($module->legal_number) ? 'checked' : '' }}>
                                            <label class="form-check-label font-size-12 text-muted" for="skipLegalNumber"
                                                style="cursor: pointer;">
                                                រំលង / មិនបញ្ចូលលេខ
                                            </label>
                                        </div>
                                    </div>

                                    <select id="cboLegalNumber" class="form-select" name="legalNumber"
                                        data-old="{{ old('legalNumber', $module->legal_number ?? '') }}"
                                        data-pristine-required-message="{{ __('messages.required') }}"
                                        {{ empty($module->legal_number) ? 'disabled' : 'required' }}>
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
                                        class="form-control" name="legalName"
                                        value="{{ old('legalName', $module->legal_name) }}" tabindex="2" />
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
                                                id="skipTemporaryId" style="cursor: pointer;"
                                                {{ empty($module->temporary_id) ? 'checked' : '' }}>
                                            <label class="form-check-label font-size-12 text-muted" for="skipTemporaryId"
                                                style="cursor: pointer;">
                                                រំលង / មិនបញ្ចូល
                                            </label>
                                        </div>
                                    </div>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted">#</span>
                                        <input data-pristine-required-message="{{ __('messages.required') }}"
                                            value="{{ old('cboTemporaryId', $module->temporary_id) }}" type="text"
                                            class="form-control" id="cboTemporaryId"
                                            placeholder="{{ __('forms.temporary.id') }}" name="cboTemporaryId"
                                            {{ empty($module->temporary_id) ? 'disabled' : 'required' }} tabindex="2" />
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
                                                id="skipDayNumber" style="cursor: pointer;"
                                                {{ empty($module->day_of_number) ? 'checked' : '' }}>
                                            <label class="form-check-label font-size-12 text-muted" for="skipDayNumber"
                                                style="cursor: pointer;">
                                                រំលង / មិនបញ្ចូល
                                            </label>
                                        </div>
                                    </div>
                                    <input data-pristine-required-message="{{ __('messages.required') }}"
                                        data-pristine-min-message="លំដាប់ ត្រូវតែធំជាងសូន្យ"
                                        data-pristine-integer-message="លំដាប់ ត្រូវតែលេខ"
                                        value="{{ old('cbodayOfNumber', $module->day_of_number) }}" min="1"
                                        type="number" class="form-control" id="cbodayOfNumber"
                                        placeholder="{{ __('forms.day.number') }}"
                                        {{ empty($module->day_of_number) ? 'disabled' : 'required' }}
                                        name="cbodayOfNumber" tabindex="2" />
                                </div>
                            </div>

                            <!-- Program -->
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

                            <!-- Program Sub -->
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

                            <!-- Cluster -->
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

                            <!-- Sub Account -->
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

                            <!-- Budget -->
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="budget">{{ __('forms.budget') }}</label>
                                    <input type="number" min="0" name="budget" id="budget" required
                                        class="form-control" value="{{ old('budget', $module->budget) }}"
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
                                        class="form-control"
                                        value="{{ old('transactionDate', $module->transaction_date) }}"
                                        placeholder="{{ __('forms.select_transaction_date') }}" required
                                        data-pristine-required-message="{{ __('messages.required') }}" />
                                </div>
                            </div>

                            <!-- Request Date -->
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="requestDate" class="form-label">{{ __('forms.select_date') }}</label>
                                    <input type="text" id="requestDate" name="requestDate" class="form-control"
                                        value="{{ old('requestDate', $module->request_date) }}"
                                        placeholder="{{ __('forms.select_request_date') }}" required
                                        data-pristine-required-message="{{ __('messages.required') }}" />
                                    @error('requestDate')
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
                                href="{{ route('budgetMandate.index', $params) }}">{{ __('buttons.back') }}</a>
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

        document.addEventListener('DOMContentLoaded', function() {
            const taskTypeSelect = document.getElementById('cboHeaderExpenseType');
            if (taskTypeSelect) {
                new Choices(taskTypeSelect, {
                    searchEnabled: true,
                    itemSelectText: '',
                    placeholderValue: 'ជ្រើសរើសប្រភេទ',
                    searchPlaceholderValue: 'ស្វែងរក...',
                    shouldSort: false
                });
            }
        });
    </script>

    <script>
        const transactionDateInput = document.getElementById('transactionDate');
        const requestDateInput = document.getElementById('requestDate');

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
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const cboProgram = document.getElementById('cboProgram');
            const cboProgramSub = document.getElementById('cboProgramSub');
            const cboCluster = document.getElementById('cboCluster');
            const cboSubAccount = document.getElementById('cboSubAccount');
            const budgetInput = document.getElementById('budget');

            const ENDPOINT = "{{ route('budgetMandate.editEarlyBalance', ['params' => $params]) }}";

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
                ].forEach(id => setText(id, 0));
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
            ['cboHeaderExpenseType', 'cboProgram', 'cboSubAccount', 'cboExpenseType'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    new Choices(el, {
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

            function handleProgramChangeForProgramSub(programId, selectedId = null) {
                resetSelect('#cboProgramSub');
                programSubChoices = resetChoices('#cboProgramSub', programSubChoices);

                if (!programId) return;

                loadOptions({
                    url: "{{ route('budgetMandate.edit.program_sub') }}",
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
                    url: "{{ route('budgetMandate.edit.cluster') }}",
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

            const programId = $('#cboProgram').val();
            const oldProgramSubId = $('#cboProgramSub').data('old');
            const oldClusterId = $('#cboCluster').data('old');

            if (programId) {
                handleProgramChangeForProgramSub(programId, oldProgramSubId);
                if (oldProgramSubId) {
                    handleProgramSubChangeForCluster(oldProgramSubId, oldClusterId);
                }
            }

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
                form.querySelectorAll('.pristine-error').forEach(el => el.remove());
                pristine = new Pristine(form, pristineConfig);
            };

            // ==========================================
            // 1. CHOICES.JS FOR VOUCHER & LEGAL NUMBER
            // ==========================================
            const initChoices = (selector) => {
                const el = document.querySelector(selector);
                if (!el) return null;
                return new Choices(el, {
                    searchEnabled: true,
                    itemSelectText: '',
                    placeholder: true,
                    placeholderValue: "ស្វែងរក...",
                    shouldSort: false
                });
            };

            let voucherChoices = initChoices('#cboPaymentVoucherNumber');
            let legalChoices = initChoices('#cboLegalNumber');

            const voucherEl = document.getElementById('cboPaymentVoucherNumber');
            const skipVoucherCheckbox = document.getElementById('skipPaymentVoucher');

            const legalEl = document.getElementById('cboLegalNumber');
            const skipLegalCheckbox = document.getElementById('skipLegalNumber');

            function applyChoicesSkipState(checkbox, selectEl, choicesInstance) {
                if (!checkbox || !selectEl || !choicesInstance) return;
                const group = selectEl.closest('.form-group');
                const choicesInner = selectEl.closest('.choices')?.querySelector('.choices__inner');

                if (checkbox.checked) {
                    choicesInstance.removeActiveItems();
                    selectEl.value = '';
                    selectEl.disabled = true;
                    selectEl.removeAttribute('required');
                    selectEl.removeAttribute('data-pristine-required-message');
                    choicesInstance.disable();

                    if (choicesInner) {
                        choicesInner.style.setProperty('background-color', '#d1e7dd', 'important');
                        choicesInner.style.setProperty('border-color', '#198754', 'important');
                    }
                    if (group) {
                        group.classList.remove('has-danger');
                        group.classList.add('has-success');
                    }
                } else {
                    selectEl.disabled = false;
                    selectEl.setAttribute('required', 'required');
                    selectEl.setAttribute('data-pristine-required-message', "{{ __('messages.required') }}");
                    choicesInstance.enable();

                    if (choicesInner) {
                        choicesInner.style.removeProperty('background-color');
                        choicesInner.style.removeProperty('border-color');
                    }
                    if (group) {
                        group.classList.remove('has-success');
                    }
                }
            }

            function loadVoucherAndLegal(expenseTypeId, selectedVoucher = null, selectedLegal = null) {
                if (voucherChoices) voucherChoices.destroy();
                if (legalChoices) legalChoices.destroy();

                $('#cboPaymentVoucherNumber').html(`<option value="">ស្វែងរក...</option>`);
                $('#cboLegalNumber').html(`<option value="">ស្វែងរក...</option>`);

                voucherChoices = initChoices('#cboPaymentVoucherNumber');
                legalChoices = initChoices('#cboLegalNumber');

                if (!expenseTypeId) {
                    applyChoicesSkipState(skipVoucherCheckbox, voucherEl, voucherChoices);
                    applyChoicesSkipState(skipLegalCheckbox, legalEl, legalChoices);
                    return;
                }

                $.ajax({
                    url: "{{ route('budgetMandate.edit.expense_type_id') }}",
                    type: "GET",
                    dataType: "json",
                    data: {
                        ministry_id: @json($ministry->id ?? decode_params($params)),
                        expense_type_id: expenseTypeId,
                        selected_voucher: selectedVoucher,
                        selected_legal: selectedLegal
                    },
                    success: function(res) {
                        if (voucherChoices) voucherChoices.destroy();
                        if (legalChoices) legalChoices.destroy();

                        if (typeof res === 'string') {
                            $('#cboPaymentVoucherNumber').html(res);
                        } else {
                            $('#cboPaymentVoucherNumber').html(res.vouchers_html ||
                                '<option value="">ស្វែងរក...</option>');
                            $('#cboLegalNumber').html(res.legal_numbers_html ||
                                '<option value="">ស្វែងរក...</option>');
                        }

                        voucherChoices = initChoices('#cboPaymentVoucherNumber');
                        legalChoices = initChoices('#cboLegalNumber');

                        applyChoicesSkipState(skipVoucherCheckbox, voucherEl, voucherChoices);
                        applyChoicesSkipState(skipLegalCheckbox, legalEl, legalChoices);
                        rebuildPristine();
                    }
                });
            }

            const initialExpenseTypeId = $('#cboExpenseType').val();
            const oldVoucherVal = $('#cboPaymentVoucherNumber').data('old');
            const oldLegalVal = $('#cboLegalNumber').data('old');

            if (initialExpenseTypeId) {
                loadVoucherAndLegal(initialExpenseTypeId, oldVoucherVal, oldLegalVal);
            } else {
                applyChoicesSkipState(skipVoucherCheckbox, voucherEl, voucherChoices);
                applyChoicesSkipState(skipLegalCheckbox, legalEl, legalChoices);
            }

            $('#cboExpenseType').on('change', function() {
                loadVoucherAndLegal($(this).val());
            });

            skipVoucherCheckbox?.addEventListener('change', function() {
                applyChoicesSkipState(skipVoucherCheckbox, voucherEl, voucherChoices);
                rebuildPristine();
            });

            skipLegalCheckbox?.addEventListener('change', function() {
                applyChoicesSkipState(skipLegalCheckbox, legalEl, legalChoices);
                rebuildPristine();
            });

            // ==========================================
            // 2. INPUT SKIP FIELDS (TEMP ID & DAY NUMBER)
            // ==========================================
            const inputFields = [{
                    checkbox: document.getElementById('skipTemporaryId'),
                    input: document.getElementById('cboTemporaryId')
                },
                {
                    checkbox: document.getElementById('skipDayNumber'),
                    input: document.getElementById('cbodayOfNumber'),
                    min: '1'
                }
            ];

            function applyInputSkipState(field) {
                const {
                    checkbox,
                    input,
                    min
                } = field;
                if (!checkbox || !input) return;
                const group = input.closest('.form-group');

                if (checkbox.checked) {
                    input.disabled = true;
                    input.value = '';
                    input.removeAttribute('required');
                    input.removeAttribute('min');
                    input.removeAttribute('data-pristine-required-message');

                    input.classList.add('border-success', 'bg-success-subtle');
                    if (group) {
                        group.classList.remove('has-danger');
                        group.classList.add('has-success');
                    }
                } else {
                    input.disabled = false;
                    input.setAttribute('required', 'required');
                    input.setAttribute('data-pristine-required-message', "{{ __('messages.required') }}");
                    if (min) input.setAttribute('min', min);

                    input.classList.remove('border-success', 'bg-success-subtle');
                    if (group) {
                        group.classList.remove('has-success', 'has-danger');
                    }
                }
            }

            inputFields.forEach(field => {
                if (!field.checkbox || !field.input) return;
                applyInputSkipState(field);
                field.checkbox.addEventListener('change', function() {
                    applyInputSkipState(field);
                    rebuildPristine();
                });
            });

            rebuildPristine();

            // ==========================================
            // 3. FORM SUBMIT GATEKEEPER
            // ==========================================
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                applyChoicesSkipState(skipVoucherCheckbox, voucherEl, voucherChoices);
                applyChoicesSkipState(skipLegalCheckbox, legalEl, legalChoices);
                inputFields.forEach(applyInputSkipState);
                rebuildPristine();

                const valid = pristine.validate();
                if (!valid) {
                    return false;
                }

                // Re-enable skipped elements with empty values so Laravel receives null
                if (skipVoucherCheckbox?.checked && voucherEl) {
                    voucherEl.disabled = false;
                    voucherEl.value = '';
                }
                if (skipLegalCheckbox?.checked && legalEl) {
                    legalEl.disabled = false;
                    legalEl.value = '';
                }
                inputFields.forEach(field => {
                    if (field.checkbox?.checked && field.input) {
                        field.input.disabled = false;
                        field.input.value = '';
                    }
                });

                HTMLFormElement.prototype.submit.call(form);
            });
        });
    </script>
@endsection
