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
                                    <input data-pristine-integer-message="លំដាប់ ត្រូវតែលេខ" type="text"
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

                                    <input id="paymentVoucher" name="paymentVoucher" type="text" inputmode="numeric"
                                        maxlength="4" value="{{ old('paymentVoucher', $module->payment_voucher_number) }}"
                                        class="form-control" placeholder="0000"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 4);"
                                        {{ empty($module->payment_voucher_number) ? 'disabled' : 'required' }}
                                        tabindex="2" />
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="legalNumber"
                                            class="form-label mb-0">{{ __('forms.legal.number') }}</label>
                                        <div class="form-check form-switch mb-0">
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
                                        <label for="legalName" class="form-label mb-0">{{ __('forms.legal.name') }}</label>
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
                                <div class="form-group mb-3">
                                    <label for="transactionDate" class="form-label">{{ __('forms.select_date') }}( PO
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
                                    <label for="requestDate"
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

            window.loadEditBalances = loadBalances;

            [cboProgram, cboProgramSub, cboCluster, cboSubAccount].forEach(el => {
                el?.addEventListener('change', () => setTimeout(loadBalances, 0));
                el?.addEventListener('choice', () => setTimeout(loadBalances, 0));
            });

            budgetInput?.addEventListener('input', recomputeRemaining);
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
                try {
                    if (pristine && typeof pristine.destroy === 'function') {
                        pristine.destroy();
                    }
                } catch (e) {}
                form.querySelectorAll('.pristine-error').forEach(el => el.remove());
                pristine = new Pristine(form, pristineConfig);
            };

            /* ================== Choices.js Instances ================== */
            const defaultChoicesOpts = {
                searchEnabled: true,
                itemSelectText: '',
                placeholder: true,
                placeholderValue: 'ស្វែងរក...',
                shouldSort: false
            };

            ['cboProgram', 'cboSubAccount', 'cboExpenseType', 'cboHeaderExpenseType'].forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    new Choices(element, defaultChoicesOpts);
                }
            });

            let programSubChoices = new Choices('#cboProgramSub', defaultChoicesOpts);
            let clusterChoices = new Choices('#cboCluster', defaultChoicesOpts);

            const resetSelect = (selector) => {
                $(selector).html(`<option value="">{{ __('forms.search...') }}</option>`);
            };

            const resetChoices = (selector, instance) => {
                instance.destroy();
                return new Choices(selector, defaultChoicesOpts);
            };

            const loadOptions = ({
                url,
                data,
                targetSelect,
                instanceRefSetter,
                onComplete = null
            }) => {
                $.ajax({
                    url,
                    type: "GET",
                    data,
                    success: function(html) {
                        $(targetSelect).html(html);
                        instanceRefSetter();
                        if (typeof onComplete === 'function') {
                            onComplete();
                        }
                    },
                    error: () => resetSelect(targetSelect)
                });
            };

            /* ================== Edit Header Allocation Limit Check ================== */
            let isHeaderAllocationValid = true;

            const clearEditAllocationWarning = () => {
                document.getElementById('allocation-warning')?.remove();
                document.getElementById('cboHeaderExpenseType')?.closest('.form-group')?.classList.remove(
                    'has-danger');
            };

            const showEditAllocationWarning = (message) => {
                clearEditAllocationWarning();
                const headerSelect = document.getElementById('cboHeaderExpenseType');
                if (!headerSelect || !message) return;

                const group = headerSelect.closest('.form-group') || headerSelect.parentElement;
                group.classList.add('has-danger');

                const warnDiv = document.createElement('div');
                warnDiv.id = 'allocation-warning';
                warnDiv.className = 'text-danger mt-1 fw-bold';
                warnDiv.textContent = message;
                group.appendChild(warnDiv);
            };

            const validateEditHeaderAllocation = async (overrideHeaderId = null) => {
                const programId = document.getElementById('cboProgram')?.value;
                const programSubId = document.getElementById('cboProgramSub')?.value;
                const clusterId = document.getElementById('cboCluster')?.value;
                const accountSubId = document.getElementById('cboSubAccount')?.value;
                const budget = parseFloat(document.getElementById('budget')?.value || '0') || 0;
                const headerExpenseTypeId = overrideHeaderId ?? document.getElementById(
                    'cboHeaderExpenseType')?.value;

                if (!programId || !programSubId || !clusterId || !accountSubId || !headerExpenseTypeId) {
                    isHeaderAllocationValid = true;
                    clearEditAllocationWarning();
                    return true;
                }

                const url = new URL(
                    "{{ route('budgetVoucher.checkEditAllocationLimit', ['params' => $params]) }}",
                    window.location.origin
                );
                url.searchParams.set('program_id', programId);
                url.searchParams.set('program_sub_id', programSubId);
                url.searchParams.set('cluster_id', clusterId);
                url.searchParams.set('account_sub_id', accountSubId);
                url.searchParams.set('budget', budget);
                url.searchParams.set('header_expense_type_id', headerExpenseTypeId);
                url.searchParams.set('voucher_id', "{{ $module->id }}");

                try {
                    const res = await fetch(url.toString(), {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                    const data = await res.json();
                    isHeaderAllocationValid = Boolean(data.valid);

                    if (!data.valid) {
                        showEditAllocationWarning(data.message);
                    } else {
                        clearEditAllocationWarning();
                    }

                    return isHeaderAllocationValid;
                } catch (err) {
                    console.error('Failed to check edit allocation:', err);
                    return true;
                }
            };

            const handleProgramChangeForProgramSub = (programId, selectedId = null, onLoaded = null) => {
                resetSelect('#cboProgramSub');
                programSubChoices = resetChoices('#cboProgramSub', programSubChoices);

                if (!programId) {
                    if (typeof onLoaded === 'function') onLoaded();
                    return;
                }

                loadOptions({
                    url: "{{ route('budgetVoucher.edit.program_sub') }}",
                    data: {
                        program_id: programId,
                        selected_id: selectedId
                    },
                    targetSelect: '#cboProgramSub',
                    instanceRefSetter: () => {
                        programSubChoices = resetChoices('#cboProgramSub', programSubChoices);
                    },
                    onComplete: onLoaded
                });
            };

            const handleProgramSubChangeForCluster = (programSubId, selectedId = null, onLoaded = null) => {
                resetSelect('#cboCluster');
                clusterChoices = resetChoices('#cboCluster', clusterChoices);

                if (!programSubId) {
                    if (typeof onLoaded === 'function') onLoaded();
                    return;
                }

                loadOptions({
                    url: "{{ route('budgetVoucher.edit.cluster') }}",
                    data: {
                        program_sub_id: programSubId,
                        selected_id: selectedId
                    },
                    targetSelect: '#cboCluster',
                    instanceRefSetter: () => {
                        clusterChoices = resetChoices('#cboCluster', clusterChoices);
                    },
                    onComplete: onLoaded
                });
            };

            const initialProgramId = $('#cboProgram').val();
            const oldProgramSubId = $('#cboProgramSub').data('old');
            const oldClusterId = $('#cboCluster').data('old');

            if (initialProgramId) {
                handleProgramChangeForProgramSub(initialProgramId, oldProgramSubId, () => {
                    if (oldProgramSubId) {
                        handleProgramSubChangeForCluster(oldProgramSubId, oldClusterId, () => {
                            validateEditHeaderAllocation();
                            window.loadEditBalances?.();
                        });
                    } else {
                        validateEditHeaderAllocation();
                        window.loadEditBalances?.();
                    }
                });
            }

            $('#cboProgram').on('change', function() {
                const programId = $(this).val();
                handleProgramChangeForProgramSub(programId);
                handleProgramSubChangeForCluster(null, null, () => {
                    validateEditHeaderAllocation();
                    window.loadEditBalances?.();
                });
            });

            $('#cboProgramSub').on('change', function() {
                handleProgramSubChangeForCluster($(this).val(), null, () => {
                    validateEditHeaderAllocation();
                    window.loadEditBalances?.();
                });
            });

            ['cboCluster', 'cboSubAccount', 'cboHeaderExpenseType'].forEach(id => {
                document.getElementById(id)?.addEventListener('change', () =>
                    validateEditHeaderAllocation());
            });

            document.getElementById('cboHeaderExpenseType')?.addEventListener('choice', (e) => {
                setTimeout(() => validateEditHeaderAllocation(e?.detail?.choice?.value), 0);
            });

            document.getElementById('budget')?.addEventListener('input', () => validateEditHeaderAllocation());

            /* ================== Skip Field Logic (No Auto-Generate) ================== */
            const paymentVoucherInput = document.getElementById('paymentVoucher');
            const skipPaymentVoucherCheckbox = document.getElementById('skipPaymentVoucher');

            const fields = [{
                    checkbox: skipPaymentVoucherCheckbox,
                    input: paymentVoucherInput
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
                    input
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
                    input.removeAttribute('data-pristine-pattern');
                    input.removeAttribute('data-pristine-pattern-message');

                    input.classList.add('border-success', 'bg-success-subtle');
                    if (group) {
                        group.classList.remove('has-danger');
                        group.classList.add('has-success');
                    }
                } else {
                    input.disabled = false;
                    input.setAttribute('required', 'required');
                    input.setAttribute('data-pristine-required-message', "{{ __('messages.required') }}");
                    input.removeAttribute('data-pristine-pattern');
                    input.removeAttribute('data-pristine-pattern-message');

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

            rebuildPristine();

            const setVoucherFormatError = (hasError) => {
                if (!paymentVoucherInput) return;
                const group = paymentVoucherInput.closest('.form-group');
                let errEl = group?.querySelector('.voucher-format-error');

                if (hasError) {
                    group?.classList.add('has-danger');
                    if (!errEl && group) {
                        errEl = document.createElement('div');
                        errEl.className = 'voucher-format-error text-danger mt-1';
                        errEl.textContent = 'លំដាប់ ត្រូវតែជាលេខ ៤ ខ្ទង់ (0000 - 9999)';
                        group.appendChild(errEl);
                    }
                } else if (errEl) {
                    errEl.remove();
                }
            };

            let isSubmitting = false;

            form.addEventListener('submit', async function(e) {
                e.preventDefault();

                if (isSubmitting) return;

                try {
                    // 1. Sync Summernote HTML into textarea
                    if (window.jQuery && $('#vDescription').length && $.fn.summernote) {
                        const code = $('#vDescription').summernote('code');
                        const plainText = code.replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim();
                        document.getElementById('vDescription').value = plainText === '' ? '' : code;
                    }

                    // 2. Sync Flatpickr instances to their underlying inputs
                    ['legalDate', 'transactionDate', 'requestDate'].forEach((id) => {
                        const el = document.getElementById(id);
                        if (el && el._flatpickr && el._flatpickr.selectedDates.length > 0) {
                            el.value = el._flatpickr.formatDate(el._flatpickr.selectedDates[0],
                                'Y-m-d');
                        }
                    });

                    // 3. Apply skip states & rebuild Pristine cleanly
                    fields.forEach(applySkipState);
                    rebuildPristine();

                    // 4. Validate active fields, 4-digit payment voucher format, and allocation limit
                    const valid = pristine.validate();
                    const allocationOk = await validateEditHeaderAllocation();

                    let voucherFormatOk = true;
                    if (!skipPaymentVoucherCheckbox?.checked && paymentVoucherInput) {
                        voucherFormatOk = /^[0-9]{4}$/.test(paymentVoucherInput.value.trim());
                        setVoucherFormatError(!voucherFormatOk);
                    } else {
                        setVoucherFormatError(false);
                    }

                    if (!valid || !allocationOk || !voucherFormatOk) {
                        const firstDanger = form.querySelector('.has-danger');
                        console.warn('Save blocked by validation on:', firstDanger);
                        if (firstDanger) {
                            firstDanger.scrollIntoView({
                                behavior: 'smooth',
                                block: 'center'
                            });
                        }
                        return false;
                    }

                    // 5. Re-enable skipped inputs with empty value before native submit
                    fields.forEach(({
                        checkbox,
                        input
                    }) => {
                        if (checkbox?.checked && input) {
                            input.disabled = false;
                            input.value = '';
                        }
                    });

                    isSubmitting = true;
                    form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((
                        btn) => {
                        btn.disabled = true;
                    });

                    // 6. Submit natively
                    HTMLFormElement.prototype.submit.call(form);
                } catch (err) {
                    console.error('Submit error:', err);
                    alert('មានបញ្ហា JavaScript ពេលរក្សាទុក (Check Console F12).');
                }
            });
        });
    </script>
@endsection
