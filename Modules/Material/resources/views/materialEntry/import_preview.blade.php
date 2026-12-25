@extends('layouts.master')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">ពិនិត្យទិន្នន័យមុនពេលរក្សាទុក (Import Preview)</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item">{{ __('menus.material') }}</li>
                        <li class="breadcrumb-item">{{ __('menus.entry') }}</li>
                        <li class="breadcrumb-item active">{{ $ministry->year }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    @php
        $totalRows = count($previewRows);
        $errorRows = collect($previewRows)->filter(fn($r) => !empty($r['error']))->count();
        $validRows = $totalRows - $errorRows;
        $grandTotal = collect($previewRows)->sum(fn($r) => (float) ($r['total_price'] ?? 0));
    @endphp

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0">
                ពិនិត្យទិន្នន័យមុនពេលរក្សាទុក (Review Import: {{ $totalRows }} rows)
            </h5>
            <div class="d-flex gap-2">
                <span class="badge bg-success" id="badge-valid">Valid: {{ $validRows }}</span>
                <span class="badge bg-danger" id="badge-errors">Errors: {{ $errorRows }}</span>
                <span class="badge bg-dark">Total: {{ number_format($grandTotal) }}</span>
            </div>
        </div>

        <div class="card-body">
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

            <form action="{{ route('materialEntry.import.confirm', $params) }}" method="POST" id="import-confirm-form">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">គម្រោង (Project) <span class="text-danger">*</span></label>
                        <select name="cboProject" class="form-select @error('cboProject') is-invalid @enderror" required>
                            <option value="">ជ្រើសរើស</option>
                            @foreach ($projects as $p)
                                <option value="{{ $p->id }}" @selected((string) old('cboProject', $projectId) === (string) $p->id)>
                                    {{ $p->stock_number }} - {{ $p->stock_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('cboProject')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                @php
                    $lastSubProject = null;
                    $lastCategory = null;
                    $lastSubCategory = null;
                    $lastDetail = null;
                    $no = 1;
                    $grandTotal = 0;

                    // Optional: pre-count children so subtotals match Excel behavior
                    $subProjectTotal = 0;
                    $categoryTotal = 0;
                    $subCategoryTotal = 0;
                    $detailTotal = 0;

                    $uniqueSubProjects = collect($previewRows)
                        ->pluck('sub_project')
                        ->map(fn($v) => trim((string) $v))
                        ->filter()
                        ->unique();
                    $hasMultipleSubProjects = $uniqueSubProjects->count() > 1;

                    $categoriesPerSubProject = [];
                    $subCategoriesPerCategory = [];
                    $detailsPerSubCategory = [];

                    foreach ($previewRows as $r) {
                        $sp = trim((string) ($r['sub_project'] ?? ''));
                        $cat = trim((string) ($r['category'] ?? ''));
                        $sub = trim((string) ($r['sub_category'] ?? ''));
                        $det = trim((string) ($r['detail'] ?? ''));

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

                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th width="60">ល.រ</th>
                                <th style="min-width: 280px;">រាយមុខទំនិញ</th>
                                <th width="160">ឯកតា</th>
                                <th width="90">បរិមាណ</th>
                                <th width="120">តម្លៃឯកតា</th>
                                <th width="130">តម្លៃសរុប</th>
                                <th width="110">ប្រភព</th>
                                <th width="90">ឆ្នាំផលិត</th>
                                <th width="130">ស្ថានភាព</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($previewRows as $idx => $row)
                                @php
                                    $subProjectName = trim((string) ($row['sub_project'] ?? ''));
                                    $categoryName = trim((string) ($row['category'] ?? ''));
                                    $subCategoryName = trim((string) ($row['sub_category'] ?? ''));
                                    $detailName = trim((string) ($row['detail'] ?? ''));

                                    $subProjectChanged = $subProjectName !== '' && $subProjectName !== $lastSubProject;
                                    $categoryChanged =
                                        $subProjectChanged || ($categoryName !== '' && $categoryName !== $lastCategory);
                                    $subCategoryChanged =
                                        $categoryChanged ||
                                        ($subCategoryName !== '' && $subCategoryName !== $lastSubCategory);
                                    $detailChanged =
                                        $subCategoryChanged || ($detailName !== '' && $detailName !== $lastDetail);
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
                                            <td colspan="5" class="text-center">សរុប</td>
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
                                            <td colspan="5" class="text-center">សរុប</td>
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
                                            <td colspan="5" class="text-center">សរុប</td>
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
                                            <td colspan="5" class="text-center">សរុប</td>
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
                                        <td colspan="9">{{ $subProjectName }}</td>
                                    </tr>
                                    @php $lastSubProject = $subProjectName; @endphp
                                @endif

                                {{-- 2. CATEGORY HEADER --}}
                                @if ($categoryName !== '' && $categoryName !== $lastCategory)
                                    <tr class="fw-bold" style="background-color: #f4f6f9;">
                                        <td colspan="9" class="ps-3">{{ $categoryName }}</td>
                                    </tr>
                                    @php $lastCategory = $categoryName; @endphp
                                @endif

                                {{-- 3. SUB CATEGORY HEADER --}}
                                @if ($subCategoryName !== '' && $subCategoryName !== $lastSubCategory)
                                    <tr class="fw-semibold" style="background-color: #fafbfc;">
                                        <td colspan="9" class="ps-4">{{ $subCategoryName }}</td>
                                    </tr>
                                    @php $lastSubCategory = $subCategoryName; @endphp
                                @endif

                                {{-- 4. DETAIL HEADER --}}
                                @if ($detailName !== '' && $detailName !== $lastDetail)
                                    <tr class="fst-italic">
                                        <td colspan="9" class="ps-5">{{ $detailName }}</td>
                                    </tr>
                                    @php $lastDetail = $detailName; @endphp
                                @endif

                                {{-- 5. ITEM ROW --}}
                                @php
                                    $itemTotal = (float) ($row['total_price'] ?? 0);
                                    $detailTotal += $itemTotal;
                                    $subCategoryTotal += $itemTotal;
                                    $categoryTotal += $itemTotal;
                                    $subProjectTotal += $itemTotal;
                                    $grandTotal += $itemTotal;

                                    $hasQtyPriceError =
                                        (float) ($row['qty'] ?? 0) < 0 || (float) ($row['price'] ?? 0) < 0;
                                    $selectedUnitId = old("rows.$idx.unit_id", $row['unit_id'] ?? '');
                                @endphp

                                <tr class="preview-row {{ !empty($row['error']) ? 'table-danger' : '' }}"
                                    data-qty-price-error="{{ $hasQtyPriceError ? '1' : '0' }}"
                                    data-excel-row="{{ $row['excel_row'] }}">
                                    <td class="text-center" title="Excel Row {{ $row['excel_row'] }}">{{ $no++ }}
                                    </td>
                                    <td style="white-space: pre-line;">{{ $row['p_name'] }}</td>
                                    <td class="text-center">
                                        @if (!empty($row['unit_id']))
                                            {{ $row['unit_name'] }}
                                            <input type="hidden" name="rows[{{ $idx }}][unit_id]"
                                                value="{{ $row['unit_id'] }}">
                                        @else
                                            <select name="rows[{{ $idx }}][unit_id]"
                                                class="form-select form-select-sm unit-override-select @error("rows.$idx.unit_id") is-invalid @enderror">
                                                <option value="">-- {{ $row['unit_name'] ?: 'ជ្រើសរើស' }} --</option>
                                                @foreach ($unitTypes as $u)
                                                    <option value="{{ $u->id }}" @selected((string) $selectedUnitId === (string) $u->id)>
                                                        {{ $u->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @endif
                                    </td>
                                    <td class="text-end">{{ number_format((float) $row['qty']) }}</td>
                                    <td class="text-end">{{ number_format((float) $row['price']) }}</td>
                                    <td class="text-end">{{ number_format($itemTotal) }}</td>
                                    <td class="text-center">{{ $row['source'] ?? '—' }}</td>
                                    <td class="text-center">{{ $row['p_year'] ?? '—' }}</td>
                                    <td class="text-center status-cell">
                                        @if (!empty($row['error']))
                                            <span class="badge bg-danger">{{ $row['error'] }}</span>
                                        @else
                                            <span class="badge bg-success">OK</span>
                                        @endif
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
                                                <td colspan="5" class="text-center">សរុប</td>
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
                                                <td colspan="5" class="text-center">សរុប</td>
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
                                                <td colspan="5" class="text-center">សរុប</td>
                                                <td class="text-end">{{ number_format($categoryTotal) }}</td>
                                                <td colspan="3"></td>
                                            </tr>
                                        @endif
                                    @endif

                                    @if ($hasMultipleSubProjects && $lastSubProject !== null)
                                        <tr class="table-light fw-bold">
                                            <td colspan="5" class="text-center">សរុប</td>
                                            <td class="text-end">{{ number_format($subProjectTotal) }}</td>
                                            <td colspan="3"></td>
                                        </tr>
                                    @endif

                                    <tr class="table-light fw-bold">
                                        <td colspan="5" class="text-center">សរុបរួម</td>
                                        <td class="text-end">{{ number_format($grandTotal) }}</td>
                                        <td colspan="3"></td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        មិនមានទិន្នន័យសម្រាប់ពិនិត្យទេ (No rows found in Excel).
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <a href="{{ route('materialEntry.index', $params) }}" class="btn btn-secondary">
                        បោះបង់ (Cancel)
                    </a>
                    <button type="submit" class="btn btn-primary" id="save-import-btn" @disabled($totalRows === 0)>
                        រក្សាទុកទិន្នន័យ (<span id="save-count">{{ $validRows }}</span> Rows)
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('tr.preview-row');
            const badgeValid = document.getElementById('badge-valid');
            const badgeErrors = document.getElementById('badge-errors');
            const saveCount = document.getElementById('save-count');
            const saveBtn = document.getElementById('save-import-btn');

            function refreshCounts() {
                let valid = 0;
                let errors = 0;

                rows.forEach((tr) => {
                    const badQtyPrice = tr.dataset.qtyPriceError === '1';
                    const select = tr.querySelector('select.unit-override-select');
                    const hasUnit = select ? select.value !== '' : true;

                    if (!badQtyPrice && hasUnit) {
                        valid++;
                        tr.classList.remove('table-danger');
                    } else {
                        errors++;
                        tr.classList.add('table-danger');
                    }
                });

                if (badgeValid) badgeValid.textContent = 'Valid: ' + valid;
                if (badgeErrors) badgeErrors.textContent = 'Errors: ' + errors;
                if (saveCount) saveCount.textContent = valid;
                if (saveBtn) saveBtn.disabled = valid === 0;
            }

            document.querySelectorAll('select.unit-override-select').forEach((sel) => {
                sel.addEventListener('change', refreshCounts);
            });

            refreshCounts();
        });
    </script>
@endsection
