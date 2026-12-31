@extends('layouts.master')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">ពិនិត្យទិន្នន័យមុនពេលរក្សាទុក (Release Import Preview)</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item">{{ __('menus.material') }}</li>
                        <li class="breadcrumb-item">{{ __('menus.release') }}</li>
                        <li class="breadcrumb-item active">{{ $ministry->year }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    @php
        $availableEntries = $availableEntries ?? collect();
        $totalRows = count($previewRows);
        $errorRows = collect($previewRows)
            ->filter(fn($r) => !empty($r['error']) || empty($r['material_entry_id']))
            ->count();
        $readyRows = collect($previewRows)
            ->filter(
                fn($r) => empty($r['error']) &&
                    !empty($r['material_entry_id']) &&
                    (float) ($r['quantity_request'] ?? 0) > 0,
            )
            ->count();
        $headerGrandTotal = collect($previewRows)->sum(fn($r) => (float) ($r['total_price'] ?? 0));

        $cleanGroup = function ($value): string {
            $val = trim((string) ($value ?? ''));
            return $val === '' || $val === '0' ? '' : $val;
        };

        $lastSubProject = null;
        $lastCategory = null;
        $lastSubCategory = null;
        $lastDetail = null;
        $no = 1;
        $grandTotal = 0;

        $subProjectTotal = 0;
        $categoryTotal = 0;
        $subCategoryTotal = 0;
        $detailTotal = 0;

        $uniqueSubProjects = collect($previewRows)
            ->map(fn($r) => $cleanGroup($r['sub_project'] ?? ($r['project_sub_name'] ?? '')))
            ->filter()
            ->unique();
        $hasMultipleSubProjects = $uniqueSubProjects->count() > 1;

        $categoriesPerSubProject = [];
        $subCategoriesPerCategory = [];
        $detailsPerSubCategory = [];

        foreach ($previewRows as $r) {
            $sp = $cleanGroup($r['sub_project'] ?? ($r['project_sub_name'] ?? ''));
            $cat = $cleanGroup($r['category'] ?? ($r['category_id'] ?? ''));
            $sub = $cleanGroup($r['sub_category'] ?? ($r['category_sub_id'] ?? ''));
            $det = $cleanGroup($r['detail'] ?? '');

            if ($cat !== '') {
                $categoriesPerSubProject[$sp][$cat] = true;
            }
            if ($sub !== '') {
                $subCategoriesPerCategory["{$sp}|{$cat}"][$sub] = true;
            }
            if ($det !== '') {
                $detailsPerSubCategory["{$sp}|{$cat}|{$sub}"][$det] = true;
            }
        }
    @endphp

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0">
                ពិនិត្យទិន្នន័យបញ្ចេញស្តុក (Review Import: {{ $totalRows }} rows)
            </h5>
            <div class="d-flex gap-2">
                <span class="badge bg-success" id="badge-valid">Ready: {{ $readyRows }}</span>
                <span class="badge bg-danger" id="badge-errors">Errors: {{ $errorRows }}</span>
                <span class="badge bg-dark" id="badge-total">Total: {{ number_format($headerGrandTotal) }}</span>
            </div>
        </div>

        <div class="card-body">
            <div class="row g-2 mb-3 p-3 bg-light rounded border">
                <div class="col-md-4">
                    <strong>គម្រោង (Project):</strong><br>
                    {{ $project->stock_number }} - {{ $project->stock_name }}
                </div>
                <div class="col-md-3">
                    <strong>អង្គភាព/ទីភ្នាក់ងារ (Agency):</strong><br>
                    {{ $agency->name ?? $agencyId }}
                </div>
                <div class="col-md-2">
                    <strong>កាលបរិច្ឆេទបញ្ចេញ:</strong><br>
                    {{ $dateRelease }}
                </div>
                <div class="col-md-3">
                    <strong>ចំណងជើង (Title):</strong><br>
                    {{ $title !== '' ? $title : '—' }}
                </div>
            </div>

            @if (!empty($importErrors) && count($importErrors) > 0)
                <div class="alert alert-warning">
                    <strong>មានបញ្ហាលើជួរមួយចំនួន:</strong>
                    <ul class="mb-0">
                        @foreach ($importErrors as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="alert alert-danger d-none" id="presave-stock-alert" role="alert">
                <strong>មិនអាចរក្សាទុកបានទេ (Insufficient Stock):</strong>
                <ul class="mb-0 mt-1" id="presave-stock-list"></ul>
            </div>

            <form action="{{ route('materialRelease.importConfirm', $params) }}" method="POST"
                id="release-import-confirm-form">
                @csrf

                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th width="50">
                                    <input type="checkbox" class="form-check-input" id="select-all-rows" title="Select all">
                                </th>
                                <th width="55">ល.រ</th>
                                <th style="min-width: 270px;">រាយមុខទំនិញ</th>
                                <th width="100">ឯកតា</th>
                                <th width="100">ស្តុកសរុប</th>
                                <th width="100">នៅសល់</th>
                                <th width="125">បរិមាណបញ្ចេញ</th>
                                <th width="110">តម្លៃឯកតា</th>
                                <th width="125">តម្លៃសរុប</th>
                                <th width="100">ប្រភព</th>
                                <th width="85">ឆ្នាំ</th>
                                <th width="180">ស្ថានភាព</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($previewRows as $idx => $row)
                                @php
                                    $subProjectName = $cleanGroup(
                                        $row['sub_project'] ?? ($row['project_sub_name'] ?? ''),
                                    );
                                    $categoryName = $cleanGroup($row['category'] ?? ($row['category_id'] ?? ''));
                                    $subCategoryName = $cleanGroup(
                                        $row['sub_category'] ?? ($row['category_sub_id'] ?? ''),
                                    );
                                    $detailName = $cleanGroup($row['detail'] ?? '');

                                    $subProjectChanged = $subProjectName !== ($lastSubProject ?? '');
                                    $categoryChanged = $subProjectChanged || $categoryName !== ($lastCategory ?? '');
                                    $subCategoryChanged =
                                        $categoryChanged || $subCategoryName !== ($lastSubCategory ?? '');
                                    $detailChanged = $subCategoryChanged || $detailName !== ($lastDetail ?? '');
                                @endphp

                                {{-- CLOSE PREVIOUS SUBTOTALS (Bottom-up: Detail -> SubCategory -> Category -> SubProject) --}}
                                @if ($detailChanged && $lastDetail !== null)
                                    @php
                                        $parentKey =
                                            ($lastSubProject ?? '') .
                                            '|' .
                                            ($lastCategory ?? '') .
                                            '|' .
                                            ($lastSubCategory ?? '');
                                    @endphp
                                    @if (count($detailsPerSubCategory[$parentKey] ?? []) > 1)
                                        <tr class="table-light fw-bold">
                                            <td colspan="8" class="text-center">សរុប</td>
                                            <td class="text-end">{{ number_format($detailTotal) }}</td>
                                            <td colspan="3"></td>
                                        </tr>
                                    @endif
                                    @php
                                        $detailTotal = 0;
                                        $lastDetail = null;
                                    @endphp
                                @endif

                                @if ($subCategoryChanged && $lastSubCategory !== null)
                                    @php
                                        $parentKey = ($lastSubProject ?? '') . '|' . ($lastCategory ?? '');
                                    @endphp
                                    @if (count($subCategoriesPerCategory[$parentKey] ?? []) > 1)
                                        <tr class="table-light fw-bold">
                                            <td colspan="8" class="text-center">សរុប</td>
                                            <td class="text-end">{{ number_format($subCategoryTotal) }}</td>
                                            <td colspan="3"></td>
                                        </tr>
                                    @endif
                                    @php
                                        $subCategoryTotal = 0;
                                        $lastSubCategory = null;
                                    @endphp
                                @endif

                                @if ($categoryChanged && $lastCategory !== null)
                                    @php
                                        $parentKey = $lastSubProject ?? '';
                                    @endphp
                                    @if (count($categoriesPerSubProject[$parentKey] ?? []) > 1)
                                        <tr class="table-light fw-bold">
                                            <td colspan="8" class="text-center">សរុប</td>
                                            <td class="text-end">{{ number_format($categoryTotal) }}</td>
                                            <td colspan="3"></td>
                                        </tr>
                                    @endif
                                    @php
                                        $categoryTotal = 0;
                                        $lastCategory = null;
                                    @endphp
                                @endif

                                @if ($subProjectChanged && $lastSubProject !== null)
                                    @if ($hasMultipleSubProjects)
                                        <tr class="table-light fw-bold">
                                            <td colspan="8" class="text-center">សរុប</td>
                                            <td class="text-end">{{ number_format($subProjectTotal) }}</td>
                                            <td colspan="3"></td>
                                        </tr>
                                    @endif
                                    @php
                                        $subProjectTotal = 0;
                                        $lastSubProject = null;
                                    @endphp
                                @endif

                                {{-- 1. SUB PROJECT HEADER --}}
                                @if ($subProjectName !== '' && $subProjectName !== $lastSubProject)
                                    <tr class="table-secondary fw-bold">
                                        <td colspan="12">{{ $subProjectName }}</td>
                                    </tr>
                                    @php $lastSubProject = $subProjectName; @endphp
                                @endif

                                {{-- 2. CATEGORY HEADER --}}
                                @if ($categoryName !== '' && $categoryName !== $lastCategory)
                                    <tr class="fw-bold" style="background-color: #f4f6f9;">
                                        <td colspan="12" class="ps-3">{{ $categoryName }}</td>
                                    </tr>
                                    @php $lastCategory = $categoryName; @endphp
                                @endif

                                {{-- 3. SUB CATEGORY HEADER --}}
                                @if ($subCategoryName !== '' && $subCategoryName !== $lastSubCategory)
                                    <tr class="fw-semibold" style="background-color: #fafbfc;">
                                        <td colspan="12" class="ps-4">{{ $subCategoryName }}</td>
                                    </tr>
                                    @php $lastSubCategory = $subCategoryName; @endphp
                                @endif

                                {{-- 4. DETAIL HEADER --}}
                                @if ($detailName !== '' && $detailName !== $lastDetail)
                                    <tr class="fst-italic">
                                        <td colspan="12" class="ps-5">{{ $detailName }}</td>
                                    </tr>
                                    @php $lastDetail = $detailName; @endphp
                                @endif

                                {{-- 5. ITEM ROW --}}
                                @php
                                    $selectedEntryId = old(
                                        "rows.$idx.material_entry_id",
                                        $row['material_entry_id'] ?? null,
                                    );
                                    $hasEntry = !empty($selectedEntryId);
                                    $stockQty = (float) ($row['stock_qty'] ?? 0);
                                    $remainingQty = (float) ($row['remaining_qty'] ?? 0);
                                    $qtyVal = old("rows.$idx.quantity_request", $row['quantity_request'] ?? 0);
                                    $priceVal = (float) ($row['price'] ?? 0);
                                    $rowTotal = (float) $qtyVal * $priceVal;

                                    $detailTotal += $rowTotal;
                                    $subCategoryTotal += $rowTotal;
                                    $categoryTotal += $rowTotal;
                                    $subProjectTotal += $rowTotal;
                                    $grandTotal += $rowTotal;

                                    $isOverStock = $hasEntry && (float) $qtyVal > $remainingQty + 1e-9;
                                    $hasError = !empty($row['error']) || !$hasEntry || $isOverStock;
                                    $isChecked = old(
                                        "rows.$idx.selected",
                                        !$hasError && (float) $qtyVal > 0 ? '1' : null,
                                    );
                                @endphp

                                <tr class="release-preview-row {{ $hasError ? 'table-danger' : '' }}"
                                    data-has-entry="{{ $hasEntry ? '1' : '0' }}"
                                    data-entry-id="{{ $selectedEntryId ?? '' }}" data-entry-name="{{ e($row['p_name']) }}"
                                    data-stock-qty="{{ $stockQty }}" data-remaining="{{ $remainingQty }}"
                                    data-price="{{ $priceVal }}">
                                    <td class="text-center">
                                        <input type="checkbox" class="form-check-input row-select-checkbox"
                                            name="rows[{{ $idx }}][selected]" value="1"
                                            @checked(!empty($isChecked) && $hasEntry) @disabled(!$hasEntry)>
                                    </td>
                                    <td class="text-center" title="Excel Row {{ $row['excel_row'] }}">
                                        {{ $no++ }}</td>
                                    <td style="white-space: pre-line;">
                                        <div>{{ $row['p_name'] }}</div>
                                        @if ($hasEntry)
                                            <small class="text-muted entry-meta-label">
                                                ID #{{ $selectedEntryId }} • DB Stock: {{ number_format($stockQty) }}
                                            </small>
                                        @endif
                                        @if (!empty($row['excel_p_name']) && $row['excel_p_name'] !== $row['p_name'])
                                            <div><small class="text-muted">Excel: {{ $row['excel_p_name'] }}</small></div>
                                        @endif

                                        @if (empty($row['material_entry_id']) && $availableEntries->isNotEmpty())
                                            <select name="rows[{{ $idx }}][material_entry_id]"
                                                class="form-select form-select-sm mt-1 entry-override-select">
                                                <option value="">-- Map to stock item --</option>
                                                @foreach ($availableEntries as $avail)
                                                    <option value="{{ $avail->id }}"
                                                        data-stock="{{ (float) $avail->qty }}"
                                                        data-price="{{ (float) $avail->price }}"
                                                        @selected((string) $selectedEntryId === (string) $avail->id)>
                                                        #{{ $avail->id }} — {{ $avail->p_name }} (Qty:
                                                        {{ (float) $avail->qty }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        @elseif ($hasEntry)
                                            <input type="hidden" name="rows[{{ $idx }}][material_entry_id]"
                                                value="{{ $selectedEntryId }}">
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $row['unit'] ?: '—' }}</td>
                                    <td class="text-end stock-cell">{{ number_format($stockQty) }}</td>
                                    <td class="text-end remaining-cell">{{ number_format($remainingQty) }}</td>
                                    <td>
                                        <input type="number" step="any" min="0"
                                            name="rows[{{ $idx }}][quantity_request]"
                                            class="form-control form-control-sm text-end release-qty-input @error("rows.$idx.quantity_request") is-invalid @enderror"
                                            value="{{ $qtyVal }}" @disabled(!$hasEntry)>
                                    </td>
                                    <td class="text-end price-cell">{{ number_format($priceVal) }}</td>
                                    <td class="text-end row-total-cell">{{ number_format($rowTotal) }}</td>
                                    <td class="text-center">{{ $row['source'] ?? '—' }}</td>
                                    <td class="text-center">{{ $row['p_year'] ?: '—' }}</td>
                                    <td class="text-center status-cell">
                                        @if (!$hasEntry)
                                            <span class="badge bg-danger status-badge">Not in stock</span>
                                        @elseif ($isOverStock)
                                            <span class="badge bg-danger status-badge">Not enough stock</span>
                                        @elseif (!empty($row['error']))
                                            <span class="badge bg-danger status-badge">{{ $row['error'] }}</span>
                                        @else
                                            <span class="badge bg-success status-badge">Ready</span>
                                        @endif
                                        <div class="text-danger small mt-1 stock-msg" style="display:none;"></div>
                                        <div class="dup-indicator mt-1" style="display:none;">
                                            <span class="badge bg-info text-dark">Shared stock pool</span>
                                        </div>
                                    </td>
                                </tr>

                                {{-- CLOSE FINAL REMAINING GROUPS AFTER LAST ROW --}}
                                @if ($loop->last)
                                    @if ($lastDetail !== null)
                                        @php
                                            $parentKey =
                                                ($lastSubProject ?? '') .
                                                '|' .
                                                ($lastCategory ?? '') .
                                                '|' .
                                                ($lastSubCategory ?? '');
                                        @endphp
                                        @if (count($detailsPerSubCategory[$parentKey] ?? []) > 1)
                                            <tr class="table-light fw-bold">
                                                <td colspan="8" class="text-center">សរុប</td>
                                                <td class="text-end">{{ number_format($detailTotal) }}</td>
                                                <td colspan="3"></td>
                                            </tr>
                                        @endif
                                    @endif

                                    @if ($lastSubCategory !== null)
                                        @php
                                            $parentKey = ($lastSubProject ?? '') . '|' . ($lastCategory ?? '');
                                        @endphp
                                        @if (count($subCategoriesPerCategory[$parentKey] ?? []) > 1)
                                            <tr class="table-light fw-bold">
                                                <td colspan="8" class="text-center">សរុប</td>
                                                <td class="text-end">{{ number_format($subCategoryTotal) }}</td>
                                                <td colspan="3"></td>
                                            </tr>
                                        @endif
                                    @endif

                                    @if ($lastCategory !== null)
                                        @php
                                            $parentKey = $lastSubProject ?? '';
                                        @endphp
                                        @if (count($categoriesPerSubProject[$parentKey] ?? []) > 1)
                                            <tr class="table-light fw-bold">
                                                <td colspan="8" class="text-center">សរុប</td>
                                                <td class="text-end">{{ number_format($categoryTotal) }}</td>
                                                <td colspan="3"></td>
                                            </tr>
                                        @endif
                                    @endif

                                    @if ($hasMultipleSubProjects && $lastSubProject !== null)
                                        <tr class="table-light fw-bold">
                                            <td colspan="8" class="text-center">សរុប</td>
                                            <td class="text-end">{{ number_format($subProjectTotal) }}</td>
                                            <td colspan="3"></td>
                                        </tr>
                                    @endif

                                    <tr class="table-light fw-bold">
                                        <td colspan="8" class="text-end">សរុបរួម (Total)</td>
                                        <td class="text-end" id="footer-grand-total">{{ number_format($grandTotal) }}
                                        </td>
                                        <td colspan="3"></td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center text-muted py-4">
                                        មិនមានទិន្នន័យសម្រាប់ពិនិត្យទេ (No rows found in Excel).
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 d-flex gap-2">
                    <a href="{{ route('materialRelease.index', $params) }}" class="btn btn-secondary">
                        បោះបង់ (Cancel)
                    </a>
                    <button type="submit" class="btn btn-primary" id="save-import-btn" @disabled($readyRows === 0)>
                        រក្សាទុកទិន្នន័យ (<span id="save-count">{{ $readyRows }}</span> Rows)
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('release-import-confirm-form');
            const rows = Array.from(document.querySelectorAll('tr.release-preview-row'));
            const selectAll = document.getElementById('select-all-rows');
            const badgeValid = document.getElementById('badge-valid');
            const badgeErrors = document.getElementById('badge-errors');
            const badgeTotal = document.getElementById('badge-total');
            const footerTotal = document.getElementById('footer-grand-total');
            const saveCount = document.getElementById('save-count');
            const saveBtn = document.getElementById('save-import-btn');
            const presaveAlert = document.getElementById('presave-stock-alert');
            const presaveList = document.getElementById('presave-stock-list');

            function formatMoney(num) {
                return Number(num || 0).toLocaleString(undefined, {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 2
                });
            }

            function validateRows(showPopup = false) {
                const selectedIssues = [];
                const allIssues = [];
                const entryCounts = {};
                const entryUsed = {};

                rows.forEach((tr) => {
                    const eid = (tr.dataset.entryId || '').trim();
                    if (eid !== '') {
                        entryCounts[eid] = (entryCounts[eid] || 0) + 1;
                    }
                });

                let ready = 0;
                let errors = 0;
                let grandTotal = 0;
                let selectedCount = 0;

                rows.forEach((tr) => {
                    const eid = (tr.dataset.entryId || '').trim();
                    const hasEntry = tr.dataset.hasEntry === '1' && eid !== '';
                    const name = tr.dataset.entryName || 'Item';
                    const baseRem = parseFloat(tr.dataset.remaining || '0');
                    const price = parseFloat(tr.dataset.price || '0');
                    const checkbox = tr.querySelector('.row-select-checkbox');
                    const qtyInput = tr.querySelector('.release-qty-input');
                    const totalCell = tr.querySelector('.row-total-cell');
                    const badge = tr.querySelector('.status-badge');
                    const stockMsg = tr.querySelector('.stock-msg');
                    const dupEl = tr.querySelector('.dup-indicator');

                    if (dupEl) {
                        dupEl.style.display = (eid !== '' && entryCounts[eid] > 1) ? '' : 'none';
                    }
                    if (stockMsg) {
                        stockMsg.style.display = 'none';
                        stockMsg.textContent = '';
                    }

                    const qty = qtyInput ? parseFloat(qtyInput.value || '0') : 0;
                    const rowTotal = (Number.isFinite(qty) && qty > 0 ? qty : 0) * price;
                    if (totalCell) {
                        totalCell.textContent = formatMoney(rowTotal);
                    }

                    const isSelected = checkbox ? checkbox.checked : false;
                    if (isSelected) selectedCount++;

                    if (!hasEntry) {
                        errors++;
                        tr.classList.add('table-danger');
                        const msg = 'មិនទាន់ភ្ជាប់សម្ភារៈក្នុងស្តុក (Not in stock)';
                        if (badge) {
                            badge.className = 'badge bg-danger status-badge';
                            badge.textContent = 'Not in stock';
                        }
                        if (stockMsg) {
                            stockMsg.textContent = msg;
                            stockMsg.style.display = '';
                        }
                        allIssues.push(`${name}: ${msg}`);
                        if (isSelected) selectedIssues.push(`${name}: ${msg}`);
                        return;
                    }

                    const prevUsed = entryUsed[eid] || 0;
                    const effectiveRem = Math.max(0, baseRem - prevUsed);
                    const isValidQty = Number.isFinite(qty) && qty > 0 && qty <= effectiveRem + 1e-9;

                    if (!isValidQty) {
                        errors++;
                        tr.classList.add('table-danger');
                        const msg = (!Number.isFinite(qty) || qty <= 0) ?
                            'បរិមាណត្រូវតែធំជាង 0' :
                            `ស្តុកមិនគ្រប់ (នៅសល់: ${formatMoney(effectiveRem)}, ស្នើសុំ: ${formatMoney(qty)})`;

                        if (badge) {
                            badge.className = 'badge bg-danger status-badge';
                            badge.textContent = (!Number.isFinite(qty) || qty <= 0) ? 'Invalid qty' :
                                'Not enough stock';
                        }
                        if (stockMsg) {
                            stockMsg.textContent = msg;
                            stockMsg.style.display = '';
                        }
                        allIssues.push(`#${eid} ${name}: ${msg}`);
                        if (isSelected) selectedIssues.push(`#${eid} ${name}: ${msg}`);
                    } else {
                        tr.classList.remove('table-danger');
                        if (badge) {
                            badge.className = 'badge bg-success status-badge';
                            badge.textContent = 'Ready';
                        }
                        if (isSelected) {
                            ready++;
                            grandTotal += rowTotal;
                            entryUsed[eid] = prevUsed + qty;
                        }
                    }
                });

                const issuesToShow = selectedIssues.length > 0 ? selectedIssues : allIssues;

                if (presaveAlert && presaveList) {
                    if (issuesToShow.length > 0) {
                        presaveList.innerHTML = issuesToShow.map((i) => `<li>${i}</li>`).join('');
                        presaveAlert.classList.remove('d-none');
                    } else {
                        presaveList.innerHTML = '';
                        presaveAlert.classList.add('d-none');
                    }
                }

                if (badgeValid) badgeValid.textContent = 'Ready: ' + ready;
                if (badgeErrors) badgeErrors.textContent = 'Errors: ' + errors;
                if (badgeTotal) badgeTotal.textContent = 'Total: ' + formatMoney(grandTotal);
                if (footerTotal) footerTotal.textContent = formatMoney(grandTotal);
                if (saveCount) saveCount.textContent = ready;

                if (saveBtn) {
                    saveBtn.disabled = (selectedCount === 0 || selectedIssues.length > 0);
                }

                if (showPopup && selectedIssues.length > 0) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'ស្តុកមិនគ្រប់គ្រាន់ (Not enough stock)',
                            html: '<ul class="text-start mb-0">' + selectedIssues.map((i) =>
                                `<li>${i}</li>`).join('') + '</ul>',
                        });
                    } else {
                        alert('ស្តុកមិនគ្រប់គ្រាន់:\n' + selectedIssues.join('\n'));
                    }
                }

                return selectedCount > 0 && selectedIssues.length === 0;
            }

            document.querySelectorAll('.entry-override-select').forEach((sel) => {
                sel.addEventListener('change', function() {
                    const tr = sel.closest('tr.release-preview-row');
                    if (!tr) return;

                    const opt = sel.options[sel.selectedIndex];
                    const checkbox = tr.querySelector('.row-select-checkbox');
                    const qtyInput = tr.querySelector('.release-qty-input');
                    const stockCell = tr.querySelector('.stock-cell');
                    const remCell = tr.querySelector('.remaining-cell');
                    const priceCell = tr.querySelector('.price-cell');
                    const metaLabel = tr.querySelector('.entry-meta-label');

                    if (sel.value) {
                        const stock = parseFloat(opt?.dataset.stock || '0');
                        const price = parseFloat(opt?.dataset.price || '0');
                        tr.dataset.hasEntry = '1';
                        tr.dataset.entryId = sel.value;
                        tr.dataset.stockQty = String(stock);
                        tr.dataset.remaining = String(stock);
                        tr.dataset.price = String(price);

                        if (stockCell) stockCell.textContent = formatMoney(stock);
                        if (remCell) remCell.textContent = formatMoney(stock);
                        if (priceCell) priceCell.textContent = formatMoney(price);
                        if (metaLabel) metaLabel.textContent =
                            `ID #${sel.value} • DB Stock: ${formatMoney(stock)}`;
                        if (checkbox) {
                            checkbox.disabled = false;
                            checkbox.checked = true;
                        }
                        if (qtyInput) qtyInput.disabled = false;
                    } else {
                        tr.dataset.hasEntry = '0';
                        tr.dataset.entryId = '';
                        tr.dataset.stockQty = '0';
                        tr.dataset.remaining = '0';
                        if (checkbox) {
                            checkbox.checked = false;
                            checkbox.disabled = true;
                        }
                        if (qtyInput) qtyInput.disabled = true;
                    }

                    validateRows(false);
                });
            });

            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    rows.forEach((tr) => {
                        const cb = tr.querySelector('.row-select-checkbox');
                        if (cb && !cb.disabled) {
                            cb.checked = selectAll.checked;
                        }
                    });
                    validateRows(false);
                });
            }

            document.querySelectorAll('.row-select-checkbox, .release-qty-input').forEach((el) => {
                el.addEventListener('change', () => validateRows(false));
                el.addEventListener('input', () => validateRows(false));
            });

            if (form && saveBtn) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    if (!validateRows(true)) {
                        presaveAlert?.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        return;
                    }
                    saveBtn.disabled = true;
                    form.submit();
                });
            }

            validateRows(false);
        });
    </script>
@endsection
