@extends('layouts.master')

@section('css')
    <link href="{{ asset('assets/libs/summernote/summernote.min.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('assets/libs/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <script src="{{ asset('assets/libs/dropzone/min/dropzone.min.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/preloader.min.css') }}" type="text/css" />
    <style>
        .skip-active {
            background-color: #e7f1ff !important;
            border-color: #0d6efd !important;
            color: #0d6efd !important;
        }

        .choices-skip-active,
        .choices-skip-active .choices__inner,
        .choices-skip-active .choices__list--dropdown,
        .choices-skip-active .choices__dropdown,
        [data-choices-skipped="1"],
        [data-choices-skipped="1"] .choices__inner,
        [data-choices-skipped="1"] .choices__list--dropdown,
        [data-choices-skipped="1"] .choices__input {
            background-color: #e7f1ff !important;
            border-color: #0d6efd !important;
            pointer-events: none !important;
            user-select: none !important;
            opacity: 0.75;
        }
    </style>
@endsection

@section('content')
    @php
        $valProject = old('cboProject', $selectedProjectId ?? $module->project_id);
        $valSubProject = old('cboSubProject', $module->project_sub_id);
        $valCategory = old('cboCategory', $module->category_id);
        $valSubCategory = old('cboSubCategory', $module->category_sub_id);
        $valDetail = old('cboDetail', $module->detail);
    @endphp

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">{{ __('menus.material.entry') }}</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">{{ __('menus.material') }}</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">{{ __('menus.entry') }}</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">{{ $ministry->year }}</a></li>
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
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form id="pristine-valid-example" action="{{ route('materialEntry.update', [$params, $module->id]) }}"
                        method="POST" enctype="multipart/form-data" novalidate>
                        @csrf

                        <div class="row">
                            {{-- Project Selection --}}
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cboProject" class="form-label font-size-13 text-muted">
                                        ជ្រើសរើស{{ __('forms.project') }}
                                    </label>
                                    <select class="form-select" id="cboProject" name="cboProject" required tabindex="1">
                                        <option value="">{{ __('forms.search...') }}</option>
                                        @foreach ($project as $p)
                                            <option value="{{ $p->id }}"
                                                {{ (string) $valProject === (string) $p->id ? 'selected' : '' }}>
                                                {{ $p->stock_number }} - {{ $p->stock_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('cboProject')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Sub Project --}}
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <label for="cboSubProject" class="form-label font-size-13 text-muted mb-0">
                                            {{ __('forms.sub.project') }}
                                        </label>
                                        <div class="form-check form-switch mb-0 d-flex align-items-center gap-1">
                                            <input class="form-check-input mt-0" type="checkbox" role="switch"
                                                id="skipSubProject" style="cursor: pointer;"
                                                {{ blank($valSubProject) ? 'checked' : '' }}>
                                            <label class="form-check-label font-size-12 text-muted mb-0"
                                                for="skipSubProject" style="cursor: pointer;">
                                                រំលង/ មិនភ្ជាប់
                                            </label>
                                        </div>
                                    </div>
                                    <select id="cboSubProject" class="form-select" name="cboSubProject" required>
                                        <option value="">{{ __('forms.search...') }}</option>
                                    </select>
                                    @error('cboSubProject')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Category --}}
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <label for="cboCategory" class="form-label font-size-13 text-muted mb-0">
                                            ប្រភេទ (Category)
                                        </label>
                                        <div class="form-check form-switch mb-0 d-flex align-items-center gap-1">
                                            <input class="form-check-input mt-0" type="checkbox" role="switch"
                                                id="skipCategory" style="cursor: pointer;"
                                                {{ blank($valCategory) ? 'checked' : '' }}>
                                            <label class="form-check-label font-size-12 text-muted mb-0" for="skipCategory"
                                                style="cursor: pointer;">
                                                រំលង
                                            </label>
                                        </div>
                                    </div>
                                    <select id="cboCategory" class="form-select" name="cboCategory" required>
                                        <option value="">{{ __('forms.search...') }}</option>
                                    </select>
                                    @error('cboCategory')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Sub-Category --}}
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <label for="cboSubCategory" class="form-label font-size-13 text-muted mb-0">
                                            ប្រភេទរង (Sub-category)
                                        </label>
                                        <div class="form-check form-switch mb-0 d-flex align-items-center gap-1">
                                            <input class="form-check-input mt-0" type="checkbox" role="switch"
                                                id="skipSubCategory" style="cursor: pointer;"
                                                {{ blank($valSubCategory) ? 'checked' : '' }}>
                                            <label class="form-check-label font-size-12 text-muted mb-0"
                                                for="skipSubCategory" style="cursor: pointer;">
                                                រំលង
                                            </label>
                                        </div>
                                    </div>
                                    <select id="cboSubCategory" class="form-select" name="cboSubCategory" required>
                                        <option value="">{{ __('forms.search...') }}</option>
                                    </select>
                                    @error('cboSubCategory')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Detail --}}
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <label for="cboDetail" class="form-label font-size-13 text-muted mb-0">
                                            ព័ត៌មានលម្អិត (Detail)
                                        </label>
                                        <div class="form-check form-switch mb-0 d-flex align-items-center gap-1">
                                            <input class="form-check-input mt-0" type="checkbox" role="switch"
                                                id="skipDetail" style="cursor: pointer;"
                                                {{ blank($valDetail) ? 'checked' : '' }}>
                                            <label class="form-check-label font-size-12 text-muted mb-0" for="skipDetail"
                                                style="cursor: pointer;">
                                                រំលង
                                            </label>
                                        </div>
                                    </div>
                                    <select id="cboDetail" class="form-select" name="cboDetail" required>
                                        <option value="">{{ __('forms.search...') }}</option>
                                    </select>
                                    @error('cboDetail')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Hidden inputs -->
                            <input type="hidden" id="program_id" name="program_id"
                                value="{{ old('program_id', $module->program_id) }}">
                            <input type="hidden" id="program_sub_id" name="program_sub_id"
                                value="{{ old('program_sub_id', $module->program_sub_id) }}">
                            <input type="hidden" id="cluster_id" name="cluster_id"
                                value="{{ old('cluster_id', $module->cluster_id) }}">
                            <input type="hidden" id="account_sub_id" name="account_sub_id"
                                value="{{ old('account_sub_id', $module->account_sub_id) }}">

                            {{-- Product Table --}}
                            <div class="col-xl-12 col-md-12 mt-3">
                                <table class="table table-bordered" id="itemTable">
                                    <thead>
                                        <tr>
                                            <th width="300">{{ __('forms.item.name') }}</th>
                                            <th width="150">{{ __('forms.unit') }}</th>
                                            <th width="150">{{ __('forms.quantity') }}</th>
                                            <th width="150">{{ __('forms.price') }}ឯកតា</th>
                                            <th width="200" class="align-middle">{{ __('forms.source') }}</th>
                                            <th width="200" class="align-middle">{{ __('forms.pro.year') }}</th>
                                            <th width="60">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $items = isset($items) && count($items) > 0 ? $items : [$module];
                                        @endphp
                                        @foreach ($items as $index => $item)
                                            @php
                                                $selectedUnit = old('unit.' . $index, $item->unit);
                                            @endphp
                                            <tr>
                                                <td class="form-group">
                                                    <input type="text" name="p_name[]" class="form-control"
                                                        value="{{ old('p_name.' . $index, $item->p_name) }}" required>
                                                </td>
                                                <td class="form-group">
                                                    <select class="form-control unit-select" name="unit[]" required>
                                                        <option value="">ជ្រើសរើស</option>
                                                        @foreach ($unitType as $u)
                                                            <option value="{{ $u->id }}"
                                                                @selected((string) $selectedUnit === (string) $u->id || (string) $selectedUnit === (string) $u->name)>
                                                                {{ $u->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td class="form-group">
                                                    <input type="number" min="0" name="quantity[]"
                                                        class="form-control" step="0.01"
                                                        value="{{ old('quantity.' . $index, $item->qty ?? $item->quantity) }}"
                                                        required>
                                                </td>
                                                <td class="form-group">
                                                    <input type="number" min="0" step="any" name="price[]"
                                                        class="form-control"
                                                        value="{{ old('price.' . $index, $item->price) }}" required>
                                                </td>
                                                <td class="form-group">
                                                    <input type="text" name="source[]"
                                                        class="form-control source-input"
                                                        value="{{ old('source.' . $index, $item->source) }}"
                                                        placeholder="{{ __('forms.source') }}">
                                                </td>
                                                <td class="form-group">
                                                    <input type="text" name="p_year[]"
                                                        class="form-control pro-year-input"
                                                        value="{{ old('p_year.' . $index, $item->p_year) }}"
                                                        placeholder="{{ __('forms.pro.year') }}">
                                                </td>
                                                <td class="text-center">
                                                    @if ($loop->first)
                                                        <button type="button" class="btn btn-success addRow">+</button>
                                                    @else
                                                        <button type="button" class="btn btn-danger removeRow">-</button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"
                                id="insertToTableBtn">{{ __('buttons.save') }}</button>
                            <a href="{{ url()->current() }}" class="btn btn-danger" style="width: 80px;">
                                <i class="bi bi-arrow-clockwise"></i> {{ __('buttons.delete') }}
                            </a>
                            <a class="btn btn-dark"
                                href="{{ route('materialEntry.index', $params) }}">{{ __('buttons.back') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/libs/pristinejs/pristine.min.js') }}"></script>
    <script src="{{ asset('assets/libs/summernote/summernote.min.js') }}"></script>
    <script src="{{ asset('assets/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

    <script>
        window.materialEntryConfig = {
            getProjectRoute: "{{ route('materialEntry.get.project') }}",
            searchPlaceholder: "{{ __('forms.search...') }}",
            selectedSubProjectId: @json($valSubProject ?? ''),
            selectedCategory: @json($valCategory ?? ''),
            selectedSubCategory: @json($valSubCategory ?? ''),
            selectedDetail: @json($valDetail ?? '')
        };

        let projectChoices = null;
        let subProjectChoices = null;
        let categoryChoices = null;
        let subCategoryChoices = null;
        let detailChoices = null;

        document.addEventListener('DOMContentLoaded', function() {
            const choicesBaseConfig = {
                searchEnabled: true,
                itemSelectText: '',
                placeholder: true,
                placeholderValue: 'ជ្រើសរើស',
                searchPlaceholderValue: 'ស្វែងរក...',
                shouldSort: false,
                allowHTML: true
            };

            const cboProject = document.getElementById('cboProject');
            const subProjectSelect = document.getElementById('cboSubProject');
            const categorySelect = document.getElementById('cboCategory');
            const subCategorySelect = document.getElementById('cboSubCategory');
            const detailSelect = document.getElementById('cboDetail');

            if (cboProject) projectChoices = new Choices(cboProject, choicesBaseConfig);
            if (subProjectSelect) subProjectChoices = new Choices(subProjectSelect, choicesBaseConfig);
            if (categorySelect) categoryChoices = new Choices(categorySelect, choicesBaseConfig);
            if (subCategorySelect) subCategoryChoices = new Choices(subCategorySelect, choicesBaseConfig);
            if (detailSelect) detailChoices = new Choices(detailSelect, choicesBaseConfig);

            const form = document.getElementById('pristine-valid-example');
            const skipSubProjectCheckbox = document.getElementById('skipSubProject');
            const skipCategoryCheckbox = document.getElementById('skipCategory');
            const skipSubCategoryCheckbox = document.getElementById('skipSubCategory');
            const skipDetailCheckbox = document.getElementById('skipDetail');
            const submitBtn = document.getElementById('insertToTableBtn');

            let initialLoadDone = false;
            let suppressSubProjectChange = false;

            const norm = (v) => (v === null || v === undefined ? '' : String(v))
                .replace(/[\u200B-\u200D\uFEFF\u00A0]/g, ' ')
                .replace(/\s+/g, ' ')
                .trim();

            const isNullOrEmpty = (v) => {
                if (v === null || v === undefined) return true;
                const s = norm(v);
                return s === '' || ['null', 'undefined', 'មិនមានទិន្នន័យ', 'n/a', 'na', '-'].includes(s
                    .toLowerCase());
            };

            const cleanVal = (v) => (isNullOrEmpty(v) ? '' : norm(v));

            function getChoicesWrapper(selectEl, choicesInstance) {
                return (selectEl && selectEl.closest('.choices')) ||
                    choicesInstance?.containerOuter?.element ||
                    null;
            }

            function closeChoicesDropdown(choicesInstance, wrapper) {
                if (!choicesInstance) return;
                if (typeof choicesInstance.hideDropdown === 'function') {
                    choicesInstance.hideDropdown();
                }
                const dropdown = wrapper?.querySelector('.choices__list--dropdown, .choices__dropdown');
                if (dropdown) {
                    dropdown.classList.remove('is-active');
                }
                wrapper?.classList.remove('is-open');
            }

            function setSkipAndDisable(checkbox, selectEl, choicesInstance, isEmpty) {
                if (!checkbox || !selectEl || !choicesInstance) return;
                const wrapper = getChoicesWrapper(selectEl, choicesInstance);

                if (isEmpty) {
                    checkbox.checked = true;
                    closeChoicesDropdown(choicesInstance, wrapper);
                    wrapper?.querySelectorAll('input, button, select').forEach(el => el.blur());
                    choicesInstance.enable();
                    choicesInstance.removeActiveItems();
                    choicesInstance.clearStore();
                    choicesInstance.setChoices([{
                        value: '',
                        label: 'ជ្រើសរើស',
                        selected: true,
                        disabled: true
                    }], 'value', 'label', true);
                    choicesInstance.disable();
                    selectEl.disabled = true;
                    selectEl.value = '';
                    selectEl.removeAttribute('required');
                    if (wrapper) {
                        wrapper.dataset.choicesSkipped = '1';
                        wrapper.classList.add('choices-skip-active', 'choices--disabled', 'is-disabled');
                        wrapper.setAttribute('aria-disabled', 'true');
                    }
                } else {
                    checkbox.checked = false;
                    selectEl.disabled = false;
                    choicesInstance.enable();
                    selectEl.setAttribute('required', 'required');
                    if (wrapper) {
                        delete wrapper.dataset.choicesSkipped;
                        wrapper.classList.remove('choices-skip-active', 'choices--disabled', 'is-disabled');
                        wrapper.removeAttribute('aria-disabled');
                    }
                }
            }

            function applySkipVisual(checkbox, selectEl, choicesInstance) {
                if (!checkbox || !selectEl || !choicesInstance) return;
                setSkipAndDisable(checkbox, selectEl, choicesInstance, Boolean(checkbox.checked));
            }

            function setChoicesValue(choicesInstance, selectEl, skipCheckbox, value, optionsList = null) {
                if (!choicesInstance || !selectEl) return;

                const valStr = cleanVal(value);
                suppressSubProjectChange = true;
                choicesInstance.enable();
                selectEl.disabled = false;
                choicesInstance.clearStore();

                if (Array.isArray(optionsList) && optionsList.length > 0) {
                    const normalizedOptions = optionsList
                        .map(opt => ({
                            value: cleanVal(opt.value),
                            label: norm(opt.label),
                            customProperties: opt.customProperties || null
                        }))
                        .filter(opt => opt.value !== '');

                    const matched = valStr !== '' ?
                        (normalizedOptions.find(o => o.value === valStr) ||
                            normalizedOptions.find(o => norm(o.label) === valStr)) :
                        null;
                    const resolvedVal = matched ? matched.value : '';

                    const choices = normalizedOptions.map(opt => ({
                        value: opt.value,
                        label: opt.label,
                        selected: resolvedVal !== '' && opt.value === resolvedVal,
                        customProperties: opt.customProperties
                    }));

                    choicesInstance.setChoices(choices, 'value', 'label', true);
                    if (resolvedVal !== '') {
                        choicesInstance.removeActiveItems();
                        choicesInstance.setChoiceByValue(resolvedVal);
                    }
                    setSkipAndDisable(skipCheckbox, selectEl, choicesInstance, resolvedVal === '');
                } else if (valStr !== '') {
                    choicesInstance.setChoices([{
                        value: valStr,
                        label: valStr,
                        selected: true
                    }], 'value', 'label', true);
                    choicesInstance.removeActiveItems();
                    choicesInstance.setChoiceByValue(valStr);
                    setSkipAndDisable(skipCheckbox, selectEl, choicesInstance, false);
                } else {
                    setSkipAndDisable(skipCheckbox, selectEl, choicesInstance, true);
                }

                suppressSubProjectChange = false;
            }

            function syncFieldFromValue(checkbox, selectEl, choicesInstance, rawValue, optionsList = null) {
                const cleaned = cleanVal(rawValue);
                if (cleaned === '') {
                    setSkipAndDisable(checkbox, selectEl, choicesInstance, true);
                    return '';
                }
                setChoicesValue(choicesInstance, selectEl, checkbox, cleaned, optionsList);
                return cleaned;
            }

            function bindSkipToggle(checkbox, selectEl, choicesInstance, fallbackValueGetter) {
                if (!checkbox || !selectEl) return;
                checkbox.addEventListener('change', function() {
                    if (checkbox.checked) {
                        setSkipAndDisable(checkbox, selectEl, choicesInstance, true);
                    } else {
                        const fallbackVal = fallbackValueGetter ? fallbackValueGetter() : '';
                        const current = choicesInstance ? choicesInstance.getValue(true) : '';
                        const nextVal = cleanVal(current || fallbackVal);
                        syncFieldFromValue(checkbox, selectEl, choicesInstance, nextVal);
                    }
                });
            }

            bindSkipToggle(skipSubProjectCheckbox, subProjectSelect, subProjectChoices,
                () => window.materialEntryConfig.selectedSubProjectId);
            bindSkipToggle(skipCategoryCheckbox, categorySelect, categoryChoices,
                () => window.materialEntryConfig.selectedCategory);
            bindSkipToggle(skipSubCategoryCheckbox, subCategorySelect, subCategoryChoices,
                () => window.materialEntryConfig.selectedSubCategory);
            bindSkipToggle(skipDetailCheckbox, detailSelect, detailChoices,
                () => window.materialEntryConfig.selectedDetail);

            document.addEventListener('pointerdown', function(e) {
                const wrapper = e.target.closest?.('[data-choices-skipped="1"], .choices-skip-active');
                if (!wrapper) return;
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
            }, true);

            const tableBody = document.querySelector('#itemTable tbody');
            if (tableBody) {
                Array.from(tableBody.rows).forEach(row => initRowChoices(row));

                tableBody.addEventListener('click', function(e) {
                    if (e.target.classList.contains('addRow')) {
                        const firstRow = tableBody.rows[0];
                        const newRow = firstRow.cloneNode(true);

                        newRow.querySelectorAll('.choices').forEach(choicesWrapper => {
                            const originalSelect = choicesWrapper.querySelector('select');
                            if (originalSelect) {
                                originalSelect.classList.remove('choices-initialized');
                                originalSelect.removeAttribute('data-choice');
                                originalSelect.removeAttribute('tabindex');
                                originalSelect.removeAttribute('aria-hidden');
                                originalSelect.style.display = '';
                                originalSelect.selectedIndex = 0;
                                originalSelect.value = '';
                                Array.from(originalSelect.options).forEach(opt => opt
                                    .removeAttribute('selected'));
                                choicesWrapper.parentNode.replaceChild(originalSelect,
                                    choicesWrapper);
                            }
                        });

                        newRow.querySelectorAll('select.unit-select').forEach(s => {
                            s.value = '';
                            s.selectedIndex = 0;
                        });

                        newRow.querySelectorAll('input').forEach(input => {
                            if (input.type !== 'checkbox') input.value = '';
                        });

                        const btn = newRow.querySelector('button');
                        btn.classList.remove('btn-success', 'addRow');
                        btn.classList.add('btn-danger', 'removeRow');
                        btn.textContent = '-';

                        tableBody.appendChild(newRow);
                        initRowChoices(newRow);
                    }

                    if (e.target.classList.contains('removeRow')) {
                        e.target.closest('tr').remove();
                    }
                });
            }

            function initRowChoices(row) {
                const unitSelect = row.querySelector('.unit-select');
                if (unitSelect && !unitSelect.classList.contains('choices-initialized')) {
                    new Choices(unitSelect, choicesBaseConfig);
                    unitSelect.classList.add('choices-initialized');
                }
            }

            function fetchSubProjects(projectId, selectedSubId = null, isInitialLoad = false) {
                if (!subProjectChoices) return;

                if (!projectId) {
                    setSkipAndDisable(skipSubProjectCheckbox, subProjectSelect, subProjectChoices, true);
                    setSkipAndDisable(skipCategoryCheckbox, categorySelect, categoryChoices, true);
                    setSkipAndDisable(skipSubCategoryCheckbox, subCategorySelect, subCategoryChoices, true);
                    setSkipAndDisable(skipDetailCheckbox, detailSelect, detailChoices, true);
                    return;
                }

                $.ajax({
                    url: window.materialEntryConfig.getProjectRoute,
                    type: "GET",
                    data: {
                        project_id: projectId
                    },
                    dataType: "json",
                    beforeSend: function() {
                        suppressSubProjectChange = true;
                        subProjectChoices.enable();
                        subProjectChoices.clearStore();
                        subProjectChoices.setChoices([{
                            value: '',
                            label: 'កំពុងផ្ទុក...',
                            selected: true,
                            disabled: true
                        }], 'value', 'label', true);
                        suppressSubProjectChange = false;
                    },
                    success: function(data) {
                        if (!Array.isArray(data) || data.length === 0) {
                            setSkipAndDisable(skipSubProjectCheckbox, subProjectSelect,
                                subProjectChoices, true);
                            initialLoadDone = true;
                            return;
                        }

                        const choices = data
                            .map(item => ({
                                value: cleanVal(item.value),
                                label: norm(item.label),
                                customProperties: {
                                    program_id: cleanVal(item.program_id),
                                    program_sub_id: cleanVal(item.program_sub_id),
                                    cluster_id: cleanVal(item.cluster_id),
                                    account_sub_id: cleanVal(item.account_sub_id),
                                    category: cleanVal(item.category),
                                    sub_category: cleanVal(item.sub_category),
                                    detail: cleanVal(item.detail)
                                }
                            }))
                            .filter(item => item.value !== '');

                        const hasInitialSubProject = !isNullOrEmpty(window.materialEntryConfig
                            .selectedSubProjectId);
                        const hasInitialCategory = !isNullOrEmpty(window.materialEntryConfig
                            .selectedCategory);
                        const hasInitialSubCategory = !isNullOrEmpty(window.materialEntryConfig
                            .selectedSubCategory);
                        const hasInitialDetail = !isNullOrEmpty(window.materialEntryConfig
                            .selectedDetail);

                        const targetVal = isInitialLoad ?
                            (hasInitialSubProject ? cleanVal(window.materialEntryConfig
                                .selectedSubProjectId) : '') :
                            cleanVal(selectedSubId);

                        const matched = targetVal !== '' ?
                            (choices.find(c => c.value === targetVal) ||
                                choices.find(c => norm(c.label) === targetVal)) :
                            null;

                        syncFieldFromValue(
                            skipSubProjectCheckbox,
                            subProjectSelect,
                            subProjectChoices,
                            matched ? matched.value : '',
                            choices
                        );

                        const props = (matched && matched.customProperties) ? matched.customProperties :
                        {};
                        $('#program_id').val(cleanVal(props.program_id));
                        $('#program_sub_id').val(cleanVal(props.program_sub_id));
                        $('#cluster_id').val(cleanVal(props.cluster_id));
                        $('#account_sub_id').val(cleanVal(props.account_sub_id));

                        const catRaw = isInitialLoad ?
                            (hasInitialCategory ? cleanVal(window.materialEntryConfig
                                .selectedCategory) : '') :
                            cleanVal(props.category);
                        const subCatRaw = isInitialLoad ?
                            (hasInitialSubCategory ? cleanVal(window.materialEntryConfig
                                .selectedSubCategory) : '') :
                            cleanVal(props.sub_category);
                        const detailRaw = isInitialLoad ?
                            (hasInitialDetail ? cleanVal(window.materialEntryConfig.selectedDetail) :
                                '') :
                            cleanVal(props.detail);

                        syncFieldFromValue(skipCategoryCheckbox, categorySelect, categoryChoices,
                            catRaw);
                        syncFieldFromValue(skipSubCategoryCheckbox, subCategorySelect,
                            subCategoryChoices, subCatRaw);
                        syncFieldFromValue(skipDetailCheckbox, detailSelect, detailChoices, detailRaw);

                        initialLoadDone = true;
                    },
                    error: function() {
                        setSkipAndDisable(skipSubProjectCheckbox, subProjectSelect, subProjectChoices,
                            true);
                        initialLoadDone = true;
                    }
                });
            }

            if (cboProject && cboProject.value) {
                fetchSubProjects(cboProject.value, window.materialEntryConfig.selectedSubProjectId, true);
            } else {
                setSkipAndDisable(skipSubProjectCheckbox, subProjectSelect, subProjectChoices, true);
                setSkipAndDisable(skipCategoryCheckbox, categorySelect, categoryChoices, true);
                setSkipAndDisable(skipSubCategoryCheckbox, subCategorySelect, subCategoryChoices, true);
                setSkipAndDisable(skipDetailCheckbox, detailSelect, detailChoices, true);
                initialLoadDone = true;
            }

            if (cboProject && subProjectSelect) {
                cboProject.addEventListener('change', function() {
                    if (!initialLoadDone) return;

                    $('#program_id').val('');
                    $('#program_sub_id').val('');
                    $('#cluster_id').val('');
                    $('#account_sub_id').val('');

                    setSkipAndDisable(skipCategoryCheckbox, categorySelect, categoryChoices, true);
                    setSkipAndDisable(skipSubCategoryCheckbox, subCategorySelect, subCategoryChoices, true);
                    setSkipAndDisable(skipDetailCheckbox, detailSelect, detailChoices, true);

                    fetchSubProjects(this.value, null, false);
                });

                subProjectSelect.addEventListener('change', function() {
                    if (suppressSubProjectChange || !subProjectChoices) return;
                    const selected = subProjectChoices.getValue();
                    if (!selected || !selected.value) {
                        $('#program_id').val('');
                        $('#program_sub_id').val('');
                        $('#cluster_id').val('');
                        $('#account_sub_id').val('');
                        return;
                    }

                    const props = selected.customProperties || {};
                    $('#program_id').val(cleanVal(props.program_id));
                    $('#program_sub_id').val(cleanVal(props.program_sub_id));
                    $('#cluster_id').val(cleanVal(props.cluster_id));
                    $('#account_sub_id').val(cleanVal(props.account_sub_id));

                    syncFieldFromValue(skipCategoryCheckbox, categorySelect, categoryChoices, props
                        .category);
                    syncFieldFromValue(skipSubCategoryCheckbox, subCategorySelect, subCategoryChoices, props
                        .sub_category);
                    syncFieldFromValue(skipDetailCheckbox, detailSelect, detailChoices, props.detail);
                });
            }

            if (form) {
                form.addEventListener('submit', function(e) {
                    const skips = [
                        [skipSubProjectCheckbox, subProjectSelect, subProjectChoices],
                        [skipCategoryCheckbox, categorySelect, categoryChoices],
                        [skipSubCategoryCheckbox, subCategorySelect, subCategoryChoices],
                        [skipDetailCheckbox, detailSelect, detailChoices],
                    ];

                    skips.forEach(([cb, el, ch]) => {
                        if (!el) return;
                        if (cb && cb.checked) {
                            el.removeAttribute('required');
                            if (ch) ch.removeActiveItems();
                            el.value = '';
                            el.disabled = true; // omitted from POST -> null after nullIfBlank()
                        }
                    });

                    const emptyUnit = Array.from(form.querySelectorAll('select[name="unit[]"]'))
                        .some(sel => !sel.value || String(sel.value).trim() === '');
                    if (emptyUnit) {
                        e.preventDefault();
                        console.warn('Missing unit[] selection');
                        alert('សូមជ្រើសរើសឯកតា (Unit) គ្រប់ជួរ');
                        skips.forEach(([cb, el, ch]) => {
                            if (cb && cb.checked) applySkipVisual(cb, el, ch);
                        });
                        return false;
                    }

                    if (!form.checkValidity()) {
                        e.preventDefault();
                        const invalid = Array.from(form.querySelectorAll(':invalid')).map(i => i.name || i
                            .id);
                        console.warn('Form invalid fields:', invalid);
                        form.reportValidity();

                        skips.forEach(([cb, el, ch]) => {
                            if (cb && cb.checked) applySkipVisual(cb, el, ch);
                        });
                        return false;
                    }

                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML =
                            '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> កំពុងរក្សាទុក...';
                    }
                });
            }
        });
    </script>
@endsection
