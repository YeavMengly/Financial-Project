@extends('layouts.master')
@section('css')
    <link href="{{ asset('assets/libs/summernote/summernote.min.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/libs/flatpickr/flatpickr.min.css') }}">
    <style>
        .skip-active {
            background-color: #e7f1ff !important;
            border-color: #0d6efd !important;
            color: #0d6efd !important;
        }

        .choices-skip-active .choices__inner {
            background-color: #e7f1ff !important;
            border-color: #0d6efd !important;
        }
    </style>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">{{ __('menus.material.release') }}</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">{{ __('menus.material.release') }}</a>
                        </li>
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
                    <form class="needs-validation" method="POST"
                        action="{{ route('materialRelease.update', ['params' => $params, 'id' => $releaseId]) }}"
                        autocomplete="off" id="materialReleaseForm">
                        @csrf
                        <input type="hidden" name="release_id" value="{{ $releaseId }}">
                        <div id="deletedIdsContainer"></div>

                        <div class="row">
                            {{-- Main Project --}}
                            <div class="col-xl-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cboProject" class="form-label font-size-13 text-muted">
                                        {{ __('forms.project') }}
                                    </label>
                                    <select class="form-control" id="cboProject" name="cboProject" required>
                                        <option value="">{{ __('forms.search...') }}</option>
                                        @foreach ($project as $item)
                                            <option value="{{ $item->project_id ?? $item->id }}"
                                                {{ $release->project_id == ($item->project_id ?? $item->id) ? 'selected' : '' }}>
                                                {{ $item->stock_number }} - {{ $item->stock_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('cboProject')
                                        <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Sub Project --}}
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3" id="subProjectGroup">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <label for="cboSubProject" class="form-label font-size-13 text-muted mb-0">
                                            {{ __('forms.sub.project') }}
                                        </label>
                                        <div class="form-check form-switch mb-0 d-flex align-items-center gap-1">
                                            <input class="form-check-input mt-0" type="checkbox" role="switch"
                                                id="skipSubProject" style="cursor: pointer;"
                                                {{ empty($release->project_sub_id) || $release->project_sub_id == 0 ? 'checked' : '' }}>
                                            <label class="form-check-label font-size-12 text-muted mb-0"
                                                for="skipSubProject" style="cursor: pointer;">
                                                រំលង/ មិនភ្ជាប់
                                            </label>
                                        </div>
                                    </div>
                                    <select id="cboSubProject" class="form-select" name="cboSubProject">
                                        <option value="">{{ __('forms.search...') }}</option>
                                    </select>
                                    @error('cboSubProject')
                                        <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            {{-- Category with Skip Toggle --}}
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <label for="cboCategory" class="form-label font-size-13 text-muted mb-0">
                                            ប្រភេទ (Category)
                                        </label>
                                        <div class="form-check form-switch mb-0 d-flex align-items-center gap-1">
                                            @php
                                                $hasCategory = filled(
                                                    old(
                                                        'cboCategory',
                                                        $release->category_id ?? ($module->category_id ?? null),
                                                    ),
                                                );
                                            @endphp
                                            <input class="form-check-input mt-0" type="checkbox" role="switch"
                                                id="skipCategory" style="cursor: pointer;"
                                                {{ $hasCategory ? '' : 'checked' }}>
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

                            {{-- Sub-Category with Skip Toggle --}}
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <label for="cboSubCategory" class="form-label font-size-13 text-muted mb-0">
                                            ប្រភេទរង (Sub-category)
                                        </label>
                                        <div class="form-check form-switch mb-0 d-flex align-items-center gap-1">
                                            @php
                                                $hasSubCategory = filled(
                                                    old(
                                                        'cboSubCategory',
                                                        $release->category_sub_id ?? ($module->category_sub_id ?? null),
                                                    ),
                                                );
                                            @endphp
                                            <input class="form-check-input mt-0" type="checkbox" role="switch"
                                                id="skipSubCategory" style="cursor: pointer;"
                                                {{ $hasSubCategory ? '' : 'checked' }}>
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

                            {{-- Detail with Skip Toggle --}}
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <label for="cboDetail" class="form-label font-size-13 text-muted mb-0">
                                            ព័ត៌មានលម្អិត (Detail)
                                        </label>
                                        <div class="form-check form-switch mb-0 d-flex align-items-center gap-1">
                                            @php
                                                $hasDetail = filled(
                                                    old('cboDetail', $release->detail ?? ($module->detail ?? null)),
                                                );
                                            @endphp
                                            <input class="form-check-input mt-0" type="checkbox" role="switch"
                                                id="skipDetail" style="cursor: pointer;"
                                                {{ $hasDetail ? '' : 'checked' }}>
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

                            <input type="hidden" id="program_id" name="program_id">
                            <input type="hidden" id="program_sub_id" name="program_sub_id">
                            <input type="hidden" id="cluster_id" name="cluster_id">
                            <input type="hidden" id="account_sub_id" name="account_sub_id">

                            {{-- Agency --}}
                            <div class="col-xl-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="agency"
                                        class="form-label font-size-13 text-muted">{{ __('forms.agency') }}</label>
                                    <select class="form-control" id="agency" name="agency"
                                        data-selected="{{ $release->agency_id ?? '' }}" required>
                                        <option value="">{{ __('forms.search...') }}</option>
                                        @foreach ($Agency as $item)
                                            <option value="{{ $item->id }}"
                                                {{ isset($release->agency_id) && $release->agency_id == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('agency')
                                        <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Date Release --}}
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="datepicker-basic"
                                        class="form-label font-size-13 text-muted">កាលបរិច្ឆេទ</label>
                                    <input type="text" id="datepicker-basic" name="date_release" class="form-control"
                                        value="{{ $release->date_release }}" placeholder="{{ __('forms.select_date') }}"
                                        required />
                                    @error('date_release')
                                        <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Dynamic Item Table --}}
                            <div class="col-xl-12 col-md-12 mt-3">
                                <table class="table table-bordered align-middle" id="itemTable">
                                    <thead>
                                        <tr>
                                            <th width="300">{{ __('forms.item.name') }}</th>
                                            <th width="150">{{ __('forms.unit') }}</th>
                                            <th width="150">{{ __('forms.quantity') }}</th>
                                            <th width="150">{{ __('forms.price') }}ឯកតា</th>
                                            <th width="200">{{ __('forms.source') }}</th>
                                            <th width="200">{{ __('forms.pro.year') }}</th>
                                            <th width="60" class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($items as $index => $row)
                                            <tr>
                                                <td class="form-group">
                                                    <input type="hidden" name="item_id[]" value="{{ $row->id }}">
                                                    <input type="hidden" name="material_entry_id[]"
                                                        value="{{ $row->material_entry_id ?? '' }}">
                                                    <select class="form-control item-select" name="p_name[]"
                                                        data-selected="{{ $row->p_name }}"
                                                        data-entry-id="{{ $row->material_entry_id ?? '' }}" required>
                                                        <option value="">ជ្រើសរើស</option>
                                                    </select>
                                                </td>
                                                <td class="form-group">
                                                    @php
                                                        $unitNames = collect($unitType)
                                                            ->pluck('name')
                                                            ->map(fn($u) => trim((string) $u));
                                                        $rowUnit = trim((string) ($row->unit ?? ''));
                                                    @endphp
                                                    <select class="form-control unit-select" name="unit[]"
                                                        data-initial-unit="{{ $rowUnit }}" required>
                                                        <option value="">ជ្រើសរើស</option>
                                                        @if ($rowUnit !== '' && !$unitNames->contains(fn($u) => mb_strtolower($u) === mb_strtolower($rowUnit)))
                                                            <option value="{{ $rowUnit }}" selected>
                                                                {{ $rowUnit }}</option>
                                                        @endif
                                                        @foreach ($unitType as $item)
                                                            <option value="{{ $item->name }}"
                                                                {{ mb_strtolower(trim((string) $row->unit)) === mb_strtolower(trim((string) $item->name)) || (string) $row->unit === (string) $item->id ? 'selected' : '' }}>
                                                                {{ $item->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td class="form-group">
                                                    <input type="number" min="0" name="quantity[]"
                                                        step="0.01" value="{{ $row->quantity_request }}"
                                                        class="form-control" required>
                                                </td>
                                                <td class="form-group">
                                                    <input type="number" min="0" step="any" name="price[]"
                                                        value="{{ $row->price }}" class="form-control" required>
                                                </td>
                                                <td class="form-group">
                                                    <input type="text" name="source[]" value="{{ $row->source }}"
                                                        class="form-control source-input"
                                                        placeholder="{{ __('forms.source') }}">
                                                </td>
                                                <td class="form-group">
                                                    <input type="text" name="p_year[]" value="{{ $row->p_year }}"
                                                        class="form-control pro-year-input"
                                                        placeholder="{{ __('forms.pro.year') }}">
                                                </td>
                                                <td class="text-center">
                                                    @if ($index === 0)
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

                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <button class="btn btn-primary" type="submit" name="submit" value="save"
                                    id="insertToTableBtn">
                                    {{ __('buttons.save') }}
                                </button>
                                <a class="btn btn-dark" href="{{ route('materialRelease.index', $params) }}">
                                    {{ __('buttons.back') }}
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

    <script>
        window.materialReleaseConfig = {
            getProjectRoute: "{{ route('materialRelease.get.project') }}",
            getItemRoute: "{{ route('materialRelease.get.projectItem') }}",
            getCategoryRoute: "{{ route('materialRelease.get.category') }}",
            getSubCategoryRoute: "{{ route('materialRelease.get.subCategory') }}",
            getDetailRoute: "{{ route('materialRelease.get.detail') }}",
            searchPlaceholder: "{{ __('forms.search...') }}",
            selectedSubProjectId: @json(old('cboSubProject', $release->project_sub_id ?? '')),
            selectedAgencyId: @json(old('agency', $release->agency_id ?? '')),
            selectedCategory: @json(old('cboCategory', $release->category_id ?? '')),
            selectedSubCategory: @json(old('cboSubCategory', $release->category_sub_id ?? '')),
            selectedDetail: @json(old('cboDetail', $release->detail ?? '')),
            releaseId: "{{ $release->id ?? '' }}"
        };

        let projectChoices = null;
        let subProjectChoices = null;
        let agencyChoices = null;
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
            const agencySelect = document.getElementById('agency');

            if (cboProject) projectChoices = new Choices(cboProject, choicesBaseConfig);
            if (subProjectSelect) subProjectChoices = new Choices(subProjectSelect, choicesBaseConfig);
            if (categorySelect) categoryChoices = new Choices(categorySelect, choicesBaseConfig);
            if (subCategorySelect) subCategoryChoices = new Choices(subCategorySelect, choicesBaseConfig);
            if (detailSelect) detailChoices = new Choices(detailSelect, choicesBaseConfig);
            if (agencySelect) agencyChoices = new Choices(agencySelect, choicesBaseConfig);

            const dateInput = document.getElementById('datepicker-basic');
            if (dateInput) {
                flatpickr(dateInput, {
                    dateFormat: 'Y-m-d',
                    altInput: true,
                    altFormat: 'd/m/Y',
                    allowInput: true,
                    defaultDate: dateInput.value || null
                });
            }

            const form = document.getElementById('materialReleaseForm');
            const submitBtn = document.getElementById('insertToTableBtn');
            const deletedIdsContainer = document.getElementById('deletedIdsContainer');
            const skipSubProjectCheckbox = document.getElementById('skipSubProject');
            const skipCategoryCheckbox = document.getElementById('skipCategory');
            const skipSubCategoryCheckbox = document.getElementById('skipSubCategory');
            const skipDetailCheckbox = document.getElementById('skipDetail');

            let initialLoadDone = false;
            let suppressSubProjectChange = false;
            let subProjectRequest = null;
            let itemRequest = null;
            let fallbackItemRequest = null;
            let cachedItemsData = [];

            const norm = (v) => (v === null || v === undefined ? '' : String(v))
                .normalize('NFC')
                .replace(/[\u200B-\u200D\uFEFF\u00A0]/g, ' ')
                .replace(/\s+/g, ' ')
                .trim();

            const isNullOrEmpty = (v) => {
                if (v === null || v === undefined) return true;
                const s = norm(v);
                return s === '' || s === '0' || ['null', 'undefined', 'មិនមានទិន្នន័យ', 'n/a', 'na', '-']
                    .includes(s.toLowerCase());
            };

            const cleanVal = (v) => (isNullOrEmpty(v) ? '' : norm(v));

            if (agencyChoices && !isNullOrEmpty(window.materialReleaseConfig.selectedAgencyId)) {
                agencyChoices.setChoiceByValue(cleanVal(window.materialReleaseConfig.selectedAgencyId));
            }

            const normUnit = (v) => norm(v).toLowerCase();

            function syncUnitDisplayFallback(unitSelect, matchedOption) {
                const wrapper = unitSelect.closest('.choices');
                if (!wrapper) return;
                const singleItem = wrapper.querySelector('.choices__list--single .choices__item');
                if (singleItem) {
                    singleItem.textContent = matchedOption.textContent.trim();
                    singleItem.dataset.value = matchedOption.value;
                    singleItem.classList.remove('choices__placeholder');
                }
            }

            function setUnitChoice(unitSelect, rawUnit) {
                if (!unitSelect) return;
                const raw = norm(rawUnit);
                const target = normUnit(rawUnit);
                if (!target) return;

                const options = Array.from(unitSelect.options).filter(o => o.value !== '');
                let matchedOption =
                    options.find(o => normUnit(o.value) === target) ||
                    options.find(o => normUnit(o.textContent) === target) ||
                    options.find(o => normUnit(o.textContent).includes(target) || target.includes(normUnit(o
                        .textContent)));

                if (!matchedOption && raw !== '') {
                    const opt = document.createElement('option');
                    opt.value = raw;
                    opt.textContent = raw;
                    unitSelect.appendChild(opt);
                    matchedOption = opt;
                }

                if (!matchedOption) return;

                unitSelect.value = matchedOption.value;

                if (unitSelect.choicesInstance) {
                    unitSelect.choicesInstance.destroy();
                    unitSelect.choicesInstance = null;
                }

                unitSelect.value = matchedOption.value;
                unitSelect.choicesInstance = new Choices(unitSelect, choicesBaseConfig);
                unitSelect.choicesInstance.setChoiceByValue(matchedOption.value);
                syncUnitDisplayFallback(unitSelect, matchedOption);
            }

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
                if (dropdown) dropdown.classList.remove('is-active');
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
                        syncFieldFromValue(checkbox, selectEl, choicesInstance, cleanVal(current ||
                            fallbackVal));
                    }
                    fetchAndPopulateItems();
                });
            }

            bindSkipToggle(skipSubProjectCheckbox, subProjectSelect, subProjectChoices,
                () => window.materialReleaseConfig.selectedSubProjectId);
            bindSkipToggle(skipCategoryCheckbox, categorySelect, categoryChoices,
                () => window.materialReleaseConfig.selectedCategory);
            bindSkipToggle(skipSubCategoryCheckbox, subCategorySelect, subCategoryChoices,
                () => window.materialReleaseConfig.selectedSubCategory);
            bindSkipToggle(skipDetailCheckbox, detailSelect, detailChoices,
                () => window.materialReleaseConfig.selectedDetail);

            document.addEventListener('pointerdown', function(e) {
                const wrapper = e.target.closest?.('[data-choices-skipped="1"], .choices-skip-active');
                if (!wrapper) return;
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
            }, true);

            function applyItemsToSelect(select, data) {
                if (!select || !select.choicesInstance) return;

                const row = select.closest('tr');
                const entryIdInput = row?.querySelector('input[name="material_entry_id[]"]');
                const selectedEntryId = norm(entryIdInput?.value || select.dataset.entryId || '');
                const selectedVal = norm($(select).attr('data-selected') || select.value || '');
                select.choicesInstance.clearStore();

                const list = Array.isArray(data) ? data : [];
                const formattedChoices = list.map(item => {
                    const val = norm(item.p_name || String(item.id));
                    return {
                        value: val,
                        label: item.p_name || 'Item #' + item.id,
                        disabled: false,
                        customProperties: {
                            id: item.id ?? '',
                            unit: item.unit ?? item.unit_id ?? '',
                            price: item.price ?? '',
                            source: item.source ?? '',
                            p_year: item.p_year ?? item.pro_year ?? item.project_year ?? ''
                        }
                    };
                });

                const matchedChoice =
                    (selectedEntryId !== ''
                        ? formattedChoices.find(c => String(c.customProperties?.id ?? '') === selectedEntryId)
                        : null) ||
                    (selectedVal !== ''
                        ? formattedChoices.find(c => norm(c.value) === selectedVal)
                        : null);

                const resolvedVal = matchedChoice ? matchedChoice.value : selectedVal;

                if (resolvedVal !== '' && !matchedChoice) {
                    formattedChoices.unshift({
                        value: resolvedVal,
                        label: resolvedVal,
                        disabled: false,
                        customProperties: {
                            id: selectedEntryId
                        }
                    });
                }

                if (formattedChoices.length === 0) {
                    select.choicesInstance.setChoices([{
                        value: '',
                        label: 'មិនមានទិន្នន័យ',
                        selected: true,
                        disabled: true
                    }], 'value', 'label', true);
                    return;
                }

                formattedChoices.unshift({
                    value: '',
                    label: 'ជ្រើសរើស',
                    selected: !resolvedVal,
                    disabled: true
                });

                select.choicesInstance.setChoices(formattedChoices, 'value', 'label', true);

                if (resolvedVal !== '') {
                    select.choicesInstance.setChoiceByValue(resolvedVal);
                }

                if (entryIdInput && matchedChoice?.customProperties?.id) {
                    entryIdInput.value = matchedChoice.customProperties.id;
                }

                const unitSelect = row?.querySelector('.unit-select');
                if (unitSelect && unitSelect.dataset.initialUnit && !normUnit(unitSelect.choicesInstance?.getValue(
                        true))) {
                    setUnitChoice(unitSelect, unitSelect.dataset.initialUnit);
                }
            }

            function fetchAndPopulateItems(allowFallback = true) {
                const projectId = cboProject ? cboProject.value : '';
                if (itemRequest) {
                    itemRequest.abort();
                    itemRequest = null;
                }
                if (fallbackItemRequest) {
                    fallbackItemRequest.abort();
                    fallbackItemRequest = null;
                }

                if (!projectId) {
                    cachedItemsData = [];
                    $('.item-select').each(function() {
                        applyItemsToSelect(this, []);
                    });
                    return;
                }

                const params = {
                    project_id: projectId,
                    sub_project_id: skipSubProjectCheckbox?.checked ? '' : (subProjectSelect?.value || ''),
                    category_id: skipCategoryCheckbox?.checked ? '' : (categorySelect?.value || ''),
                    sub_category_id: skipSubCategoryCheckbox?.checked ? '' : (subCategorySelect?.value || ''),
                    detail_id: skipDetailCheckbox?.checked ? '' : (detailSelect?.value || ''),
                    release_id: window.materialReleaseConfig.releaseId
                };

                itemRequest = $.ajax({
                    url: window.materialReleaseConfig.getItemRoute,
                    type: "GET",
                    data: params,
                    dataType: "json",
                    success: function(res) {
                        const list = Array.isArray(res) ? res : (res.data ?? []);

                        if (list.length === 0 && allowFallback && (params.category_id || params
                                .sub_category_id || params.detail_id)) {
                            fallbackItemRequest = $.ajax({
                                url: window.materialReleaseConfig.getItemRoute,
                                type: "GET",
                                data: {
                                    project_id: projectId,
                                    release_id: window.materialReleaseConfig.releaseId
                                },
                                dataType: "json",
                                success: function(fallbackRes) {
                                    cachedItemsData = Array.isArray(fallbackRes) ?
                                        fallbackRes : (fallbackRes.data ?? []);
                                    $('.item-select').each(function() {
                                        applyItemsToSelect(this, cachedItemsData);
                                    });
                                }
                            });
                            return;
                        }

                        cachedItemsData = list;
                        $('.item-select').each(function() {
                            applyItemsToSelect(this, cachedItemsData);
                        });
                    }
                });
            }

            function fetchSubProjects(projectId, selectedSubId = null, isInitialLoad = false) {
                if (!subProjectChoices) return;

                if (subProjectRequest) {
                    subProjectRequest.abort();
                    subProjectRequest = null;
                }

                if (!projectId) {
                    setSkipAndDisable(skipSubProjectCheckbox, subProjectSelect, subProjectChoices, true);
                    setSkipAndDisable(skipCategoryCheckbox, categorySelect, categoryChoices, true);
                    setSkipAndDisable(skipSubCategoryCheckbox, subCategorySelect, subCategoryChoices, true);
                    setSkipAndDisable(skipDetailCheckbox, detailSelect, detailChoices, true);
                    return;
                }

                subProjectRequest = $.ajax({
                    url: window.materialReleaseConfig.getProjectRoute,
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
                    success: function(res) {
                        const data = Array.isArray(res) ? res : (res.data ?? res.sub_projects ?? []);
                        if (!Array.isArray(data) || data.length === 0) {
                            setSkipAndDisable(skipSubProjectCheckbox, subProjectSelect,
                                subProjectChoices, true);
                            initialLoadDone = true;
                            fetchAndPopulateItems();
                            return;
                        }

                        const choices = data
                            .map(item => ({
                                value: cleanVal(item.value ?? item.id),
                                label: norm(item.label ?? item.name ?? item.sub_project),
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

                        const hasInitialSubProject = !isNullOrEmpty(window.materialReleaseConfig
                            .selectedSubProjectId);
                        const hasInitialCategory = !isNullOrEmpty(window.materialReleaseConfig
                            .selectedCategory);
                        const hasInitialSubCategory = !isNullOrEmpty(window.materialReleaseConfig
                            .selectedSubCategory);
                        const hasInitialDetail = !isNullOrEmpty(window.materialReleaseConfig
                            .selectedDetail);

                        const targetVal = isInitialLoad ?
                            (hasInitialSubProject ? cleanVal(window.materialReleaseConfig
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
                            (hasInitialCategory ? cleanVal(window.materialReleaseConfig
                                .selectedCategory) : '') :
                            cleanVal(props.category);
                        const subCatRaw = isInitialLoad ?
                            (hasInitialSubCategory ? cleanVal(window.materialReleaseConfig
                                .selectedSubCategory) : '') :
                            cleanVal(props.sub_category);
                        const detailRaw = isInitialLoad ?
                            (hasInitialDetail ? cleanVal(window.materialReleaseConfig.selectedDetail) :
                                '') :
                            cleanVal(props.detail);

                        syncFieldFromValue(skipCategoryCheckbox, categorySelect, categoryChoices,
                            catRaw);
                        syncFieldFromValue(skipSubCategoryCheckbox, subCategorySelect,
                            subCategoryChoices, subCatRaw);
                        syncFieldFromValue(skipDetailCheckbox, detailSelect, detailChoices, detailRaw);

                        initialLoadDone = true;
                        fetchAndPopulateItems();
                    },
                    error: function(xhr, status) {
                        if (status === 'abort') return;
                        setSkipAndDisable(skipSubProjectCheckbox, subProjectSelect, subProjectChoices,
                            true);
                        initialLoadDone = true;
                        fetchAndPopulateItems();
                    }
                });
            }

            if (cboProject && cboProject.value) {
                fetchSubProjects(cboProject.value, window.materialReleaseConfig.selectedSubProjectId, true);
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
                    $('.item-select').removeAttr('data-selected');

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
                    fetchAndPopulateItems();
                });
            }

            $(document).on('change', '.item-select', function() {
                const row = this.closest('tr');
                if (!row || !this.choicesInstance) return;
                const selectedObj = this.choicesInstance.getValue();
                if (!selectedObj || !selectedObj.customProperties) return;
                const props = selectedObj.customProperties;

                const entryIdInput = row.querySelector('input[name="material_entry_id[]"]');
                if (entryIdInput && props.id) {
                    entryIdInput.value = props.id;
                    this.dataset.entryId = props.id;
                }

                const priceInput = row.querySelector('input[name="price[]"]');
                if (priceInput && props.price !== undefined) priceInput.value = props.price;

                const unitSelect = row.querySelector('.unit-select');
                if (unitSelect && props.unit) {
                    setUnitChoice(unitSelect, props.unit);
                }

                const sourceInput = row.querySelector('input[name="source[]"]');
                if (sourceInput && props.source !== undefined) sourceInput.value = props.source;

                const proYearInput = row.querySelector('input[name="p_year[]"]');
                if (proYearInput && props.p_year !== undefined) proYearInput.value = props.p_year;
            });

            const tableBody = document.querySelector('#itemTable tbody');
            if (tableBody) {
                Array.from(tableBody.rows).forEach(row => initRowChoices(row));

                tableBody.addEventListener('click', function(e) {
                    if (e.target.classList.contains('addRow')) {
                        const newRow = document.createElement('tr');
                        newRow.innerHTML = `
                            <td class="form-group">
                                <input type="hidden" name="item_id[]" value="">
                                <input type="hidden" name="material_entry_id[]" value="">
                                <select class="form-control item-select" name="p_name[]" required>
                                    <option value="">ជ្រើសរើស</option>
                                </select>
                            </td>
                            <td class="form-group">
                                <select class="form-control unit-select" name="unit[]" required>
                                    <option value="">ជ្រើសរើស</option>
                                    @foreach ($unitType as $item)
                                        <option value="{{ $item->name }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="form-group">
                                <input type="number" min="0" name="quantity[]" step="0.01" class="form-control" required>
                            </td>
                            <td class="form-group">
                                <input type="number" min="0" step="any" name="price[]" class="form-control" required>
                            </td>
                            <td class="form-group">
                                <input type="text" name="source[]" class="form-control source-input" placeholder="{{ __('forms.source') }}">
                            </td>
                            <td class="form-group">
                                <input type="text" name="p_year[]" class="form-control pro-year-input" placeholder="{{ __('forms.pro.year') }}">
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-danger removeRow">-</button>
                            </td>
                        `;
                        tableBody.appendChild(newRow);
                        initRowChoices(newRow);
                        applyItemsToSelect(newRow.querySelector('.item-select'), cachedItemsData);
                    }

                    if (e.target.classList.contains('removeRow')) {
                        const row = e.target.closest('tr');
                        const itemId = row?.querySelector('input[name="item_id[]"]')?.value;
                        if (itemId && deletedIdsContainer) {
                            const hiddenInput = document.createElement('input');
                            hiddenInput.type = 'hidden';
                            hiddenInput.name = 'deleted_ids[]';
                            hiddenInput.value = itemId;
                            deletedIdsContainer.appendChild(hiddenInput);
                        }
                        row.querySelectorAll('select').forEach(select => {
                            if (select.choicesInstance) select.choicesInstance.destroy();
                        });
                        row.remove();
                    }
                });
            }

            function initRowChoices(row) {
                const itemSelect = row.querySelector('.item-select');
                const unitSelect = row.querySelector('.unit-select');

                if (itemSelect && !itemSelect.choicesInstance) {
                    itemSelect.choicesInstance = new Choices(itemSelect, choicesBaseConfig);
                }

                if (unitSelect && !unitSelect.choicesInstance) {
                    const selectedOpt = unitSelect.querySelector('option[selected]');
                    const preselectedUnit = selectedOpt ?
                        (selectedOpt.value || selectedOpt.textContent) :
                        (unitSelect.value || '');

                    if (normUnit(preselectedUnit) !== '') {
                        unitSelect.dataset.initialUnit = preselectedUnit.trim();
                    }

                    unitSelect.choicesInstance = new Choices(unitSelect, choicesBaseConfig);

                    if (normUnit(preselectedUnit) !== '') {
                        setUnitChoice(unitSelect, preselectedUnit);
                    }
                }
            }

            if (form) {
                form.addEventListener('submit', function() {
                    [
                        [skipSubProjectCheckbox, subProjectSelect, subProjectChoices],
                        [skipCategoryCheckbox, categorySelect, categoryChoices],
                        [skipSubCategoryCheckbox, subCategorySelect, subCategoryChoices],
                        [skipDetailCheckbox, detailSelect, detailChoices],
                    ].forEach(([cb, el, ch]) => {
                        if (!el) return;
                        if (cb && cb.checked) {
                            el.removeAttribute('required');
                            if (ch) ch.removeActiveItems();
                            el.value = '';
                            el.disabled = true;
                        }
                    });

                    if (form.checkValidity() && submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML =
                            '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> កំពុងរក្សាទុក...';
                    }
                });
            }
        });
    </script>
@endsection