@extends('layouts.master')

@section('css')
    {{-- Plugin CSS (only if used on this page) --}}
    <link href="{{ asset('assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link rel="stylesheet"
        href="{{ asset('https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css') }}" />
    <style>
        /* Stylish table wrapper */
        .styled-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 14px;
            font-family: 'Khmer OS Battambang', sans-serif;
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }

        .styled-table thead tr {
            background-color: #343a40;
            color: #ffffff;
            text-align: center;
            font-weight: bold;
        }

        .styled-table th,
        .styled-table td {
            padding: 12px 15px;
            border: 1px solid #dee2e6;
            vertical-align: middle;
            text-align: center;
        }

        .styled-table tbody tr {
            border-bottom: 1px solid #dddddd;
        }

        .styled-table tbody tr:nth-of-type(even) {
            background-color: #f9f9f9;
        }

        .styled-table tbody tr:last-of-type {
            border-bottom: 2px solid #343a40;
        }

        .styled-table tbody tr:hover {
            background-color: #f1f1f1;
        }

        .cursor-pointer {
            cursor: pointer;
        }

        #programSubModal .card {
            transition: all 0.25s ease;
            cursor: pointer;
        }

        #programSubModal .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, .12);
        }

        .table-scroll {
            max-height: 31vh;
            /* Set scroll height */
            overflow-y: auto;
        }

        .sticky-header th {
            position: sticky;
            top: 0;
            z-index: 2;
        }

        #tableBody td {
            font-size: small;
        }

        .cardhover:hover {
            background-color: #fdf9f9;
        }

        .tooltip-btn {
            position: relative;
            padding: 10px 20px;
            cursor: pointer;
        }

        /* Tooltip container element */
        .tooltip-btn::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 125%;
            /* Position above the button */
            left: 50%;
            transform: translateX(-50%);
            background-color: #333;
            color: #fff;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;

            /* Hidden by default */
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.2s ease-in-out;
            pointer-events: none;
        }

        /* Show on hover */
        .tooltip-btn:hover::after {
            opacity: 1;
            visibility: visible;
        }

        /* Revenue */

        .stat {
            border: none;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .stat .card-body {
            gap: 15px;
        }

        .stat i {
            font-size: 35px;
            color: var(--c);
            background: color-mix(in srgb, var(--c) 12%, white);
            padding: 12px;
            border-radius: 50%;
        }

        .stat b,
        .stat strong {
            display: block;
        }

        .stat strong {
            font-size: 24px;
            margin: 5px 0;
        }

        .stat .up {
            color: #16a36a;
            font-size: 12px;
        }

        .stat small {
            color: #888;
        }
    </style>
@endsection

@section('content')
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">{{ __('menus.dashboard') }}</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">{{ __('menus.dashboard') }}</a></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form id="filter" class="row gx-3 gy-2 align-items-center mb-4 mb-lg-0" method="GET"
                        action="{{ url()->current() }}">
                        <div class="col-sm-3">
                            <label for="year" class="form-label font-size-13 text-muted">
                                {{ __('forms.year') }}
                            </label>
                            <select class="form-control" name="year" id="year">
                                <option value="">{{ __('forms.search...') }}</option>
                                @foreach ($ministries as $item)
                                    <option value="{{ $item->year }}"
                                        {{ (string) $selectedYear === (string) $item->year ? 'selected' : '' }}>
                                        {{ $item->year }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <label class="form-label font-size-13 text-muted" for="cboTodo">កំណត់ចំណាំ</label>
                            <select class="form-select" id="cboTodo" name="cboTodo" onchange="this.form.submit()">
                                <option value="2" {{ request('cboTodo') == 2 ? 'selected' : '' }}>កំពុងធ្វើ</option>
                                <option value="3" {{ request('cboTodo') == 3 ? 'selected' : '' }}>បានបញ្ចប់</option>
                            </select>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Production --}}
    @if (hasPermission('beginVoucher.index') || hasPermission('budgetVoucher.index') || hasPermission('budgetMandate.index'))
        <div class="row">

            <div class="col-xl-2 col-md-6">
                <div class="card card-h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="d-flex flex-wrap align-items-center mb-4 w-100">
                                <span class="text-muted lh-4 d-block text-truncate">
                                    {{ __('tables.th.financeLaw') }}
                                </span>
                                <div class="ms-auto">
                                    <button type="button" class="btn btn-soft-primary btn-sm">
                                        {{ $totalBeginVoucher }}
                                    </button>
                                </div>
                            </div>
                            <div class="col-6">
                                <span class="mb-3">
                                    <span class="counter-value" data-target="{{ $total_fin_law }}">
                                        {{ number_format($total_fin_law) }} <span>រៀល</span>
                                    </span>
                                </span>
                            </div>
                            <div class="col-6">
                                <div id="mini-chart1" data-colors='["#5156be"]' class="apex-charts mb-2"></div>
                            </div>
                        </div>
                        <div class="text-nowrap mt-2">
                            <span class="badge bg-success-subtle text-success">
                                {{ number_format($total_fin_law) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-6">
                <div class="card card-h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="d-flex flex-wrap align-items-center mb-4 w-100">
                                <span class="text-muted lh-4 d-block text-truncate">
                                    {{ __('tables.th.credit_movement') }}
                                </span>
                                <div class="ms-auto">
                                    <button type="button" class="btn btn-soft-primary btn-sm">
                                        {{ $loanCount }}
                                    </button>
                                </div>
                            </div>
                            <div class="col-6">
                                <span class="mb-3">
                                    <span class="counter-value" data-target="{{ $total_total_increase }}">
                                        {{ number_format($total_total_increase) }} <span>រៀល</span>
                                    </span>
                                </span>
                            </div>
                            <div class="col-6">
                                <div id="mini-chart2" data-colors='["#5156be"]' class="apex-charts mb-2"></div>
                            </div>
                        </div>
                        <div class="text-nowrap">
                            <span class="badge bg-success-subtle text-success">
                                {{ number_format($total_total_increase) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-6">
                <div class="card card-h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="d-flex flex-wrap align-items-center mb-4 w-100">
                                <span class="text-muted lh-4 d-block text-truncate">
                                    {{ __('tables.th.decrease') }}
                                </span>
                                <div class="ms-auto">
                                    <button type="button" class="btn btn-soft-primary btn-sm">
                                        {{ $decreaseCount }}
                                    </button>
                                </div>
                            </div>
                            <div class="col-6">
                                <span class="mb-3">
                                    <span class="counter-value" data-target="{{ $total_decrease }}">
                                        {{ number_format($total_decrease) }} <span>រៀល</span>
                                    </span>
                                </span>
                            </div>
                            <div class="col-6">
                                <div id="mini-chart2" data-colors='["#5156be"]' class="apex-charts mb-2"></div>
                            </div>
                        </div>
                        <div class="text-nowrap">
                            <span class="badge bg-success-subtle text-success">
                                {{ number_format($total_decrease) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-6">
                <div class="card card-h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="d-flex flex-wrap align-items-center mb-4 w-100">
                                <span class="text-muted lh-4 d-block text-truncate">
                                    {{ __('tables.th.editorial') }}
                                </span>
                                <div class="ms-auto">
                                    <button type="button" class="btn btn-soft-primary btn-sm">
                                        {{ $editorialCount }}
                                    </button>
                                </div>
                            </div>
                            <div class="col-6">
                                <span class="mb-3">
                                    <span class="counter-value" data-target="{{ $total_editorial }}">
                                        {{ number_format($total_editorial) }} <span>រៀល</span>
                                    </span>
                                </span>
                            </div>
                            <div class="col-6">
                                <div id="mini-chart2" data-colors='["#5156be"]' class="apex-charts mb-2"></div>
                            </div>
                        </div>
                        <div class="text-nowrap">
                            <span class="badge bg-success-subtle text-success">
                                {{ number_format($total_editorial) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-6">
                <div class="card card-h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="d-flex flex-wrap align-items-center mb-4 w-100">
                                <span class="text-muted lh-4 d-block text-truncate">
                                    {{ __('tables.th.new_credit_status') }}
                                </span>
                                <div class="ms-auto">
                                    <button type="button" class="btn btn-soft-primary btn-sm">
                                        {{ $loanCount }}
                                    </button>
                                </div>
                            </div>
                            <div class="col-6">
                                <span class="mb-3">
                                    <span class="counter-value" data-target="{{ $total_new_credit_status }}">
                                        {{ number_format($total_new_credit_status) }} <span>រៀល</span>
                                    </span>
                                </span>
                            </div>
                            <div class="col-6">
                                <div id="mini-chart9" data-colors='["#5156be"]' class="apex-charts mb-2"></div>
                            </div>
                        </div>
                        <div class="text-nowrap">
                            <span class="badge bg-success-subtle text-success">
                                {{ number_format($total_total_increase) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-6">
                <div class="card card-h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="d-flex flex-wrap align-items-center mb-4 w-100">
                                <span class="text-muted lh-4 d-block text-truncate">
                                    {{ __('tables.th.deadline_balance') }}
                                </span>
                                <div class="ms-auto">
                                    <button type="button" class="btn btn-soft-primary btn-sm">
                                        {{ $totalBeginVoucher }}
                                    </button>
                                </div>
                            </div>
                            <div class="col-6">
                                <span class="mb-3">
                                    <span class="counter-value" data-target="{{ $total_deadline_balance }}">
                                        {{ number_format($total_deadline_balance) }} <span>រៀល</span>
                                    </span>
                                </span>
                            </div>
                            <div class="col-6">
                                <div id="mini-chart3" data-colors='["#5156be"]' class="apex-charts mb-2"></div>
                            </div>
                        </div>
                        <div class="text-nowrap">
                            <span class="badge bg-danger-subtle text-danger">
                                {{ number_format($total_deadline_balance) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-6">
                <div class="card card-h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-6 d-flex">
                                <div class="col-12">
                                    <span class="text-muted lh-4 d-block text-truncate">
                                        {{ __('tables.th.law_average') }}
                                    </span>
                                    <span class="mb-3">
                                        <span class="counter-value" data-target="{{ $law_average_percent }}">
                                            {{ number_format($law_average_percent, 2) }} %
                                        </span>
                                    </span>
                                    <div class="card-body">
                                        <span class="mb-3">
                                            <div id="mini-chart4" data-colors='["#5156be"]' class="apex-charts mb-2">
                                            </div>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <span class="text-muted lh-4 d-block text-truncate">
                                        {{ __('tables.th.law_correction') }}
                                    </span>
                                    <span class="mb-3">
                                        <span class="counter-value" data-target="{{ $law_correction_percent }}">
                                            {{ number_format($law_correction_percent, 2) }} %
                                        </span>
                                    </span>
                                    <div class="card-body">
                                        <span class="mb-3">
                                            <div id="mini-chart5" data-colors='["#5156be"]' class="apex-charts mb-2">
                                            </div>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 text-nowrap d-flex">
                            <div class="col-12">
                                <span class="badge bg-success-subtle text-success">
                                    {{ number_format($law_average_percent, 2) }} %
                                </span>
                            </div>
                            <div class="col-12">
                                <span class="badge bg-success-subtle text-success">
                                    {{ number_format($law_correction_percent, 2) }} %
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    {{-- Header Expense Type --}}
    @if (hasPermission('budgetAllocation.index'))
        <div class="row">
            @foreach ($expenseTypeCards as $card)
                <div class="col-xl-2 col-md-6">
                    <div class="card card-h-100">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="d-flex flex-wrap align-items-center mb-4 w-100">
                                    <span class="text-muted lh-4 d-block text-truncate" title="{{ $card->name_kh }}">
                                        {{ $card->name_kh }}
                                    </span>
                                    <div class="ms-auto">
                                        <button type="button" class="btn btn-soft-primary btn-sm">
                                            {{ $card->total_count }}
                                        </button>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <span class="mb-3">
                                        <span class="counter-value" data-target="{{ $card->total_amount }}">
                                            {{ number_format($card->total_amount) }} <span>រៀល</span>
                                        </span>
                                    </span>
                                </div>
                                <div class="col-6">
                                    <div id="mini-chart-expense-{{ $card->id }}" data-colors='["#5156be"]'
                                        class="apex-charts mb-2"></div>
                                </div>
                            </div>
                            <div class="text-nowrap">
                                <span class="badge bg-danger-subtle text-danger">
                                    {{ number_format($card->total_amount) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if (hasPermission('beginVoucher.index') || hasPermission('budgetVoucher.index') || hasPermission('budgetMandate.index'))
        {{-- Bar Chart For Chapter and Fin-Law --}}
        <div class="row">
            {{-- bar chart --}}
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-body">
                        <div id="bar_chart" data-colors='["#2ab57d"]' class="apex-charts" dir="ltr"></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <!-- card -->
                <div class="card card-h-100">
                    <!-- card body -->
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-sm">
                                <div id="wallet-balance" data-colors='["#310ef5","#fae605","#d91b1b" ]'
                                    class="apex-charts">
                                </div>
                            </div>
                            <div class="col-sm align-self-center">
                                <div class="mt-4 mt-sm-0">
                                    <div>
                                        <p class="mb-2">
                                            <i class="mdi mdi-circle align-middle font-size-10 me-2"
                                                style="color:#310ef5"></i>
                                            {{ __('tables.th.financeLaw') }}
                                        </p>
                                        <h6>
                                            <span class="text-muted font-size-14 fw-normal">
                                                {{ number_format($total_fin_law) }} រៀល
                                            </span>
                                        </h6>
                                    </div>
                                    <div class="mt-4 pt-2">
                                        <p class="mb-2">
                                            <i class="mdi mdi-circle align-middle font-size-10 me-2"
                                                style="color:#fae605"></i>
                                            បាន/កំពុង {{ __('tables.th.apply') }}
                                        </p>
                                        <h6>
                                            <span class="text-muted font-size-14 fw-normal">
                                                {{ number_format($total_deadline_balance) }} រៀល
                                            </span>
                                        </h6>
                                    </div>
                                    <div class="mt-4 pt-2">
                                        <p class="mb-2">
                                            <i class="mdi mdi-circle align-middle font-size-10 me-2"
                                                style="color:#d91b1b"></i>
                                            {{ __('tables.th.deadline_balance') }}
                                        </p>
                                        <h6>
                                            <span class="text-muted font-size-14 fw-normal">
                                                {{ number_format($total_credit) }} រៀល
                                            </span>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end card -->
            </div>
        </div>

        {{-- Bar Chart For ExpenseType --}}
        <div class="row">
            {{-- Expense type --}}
            <div class="col-xl-12">
                <!-- card -->
                <div class="card card-h-100">
                    <!-- card body -->
                    <div class="card-body">
                        <div class="row align-items-center text-center">
                            {{-- Advance Payment --}}
                            <div class="col-sm align-self-center ">
                                <div class="mt-4 mt-sm-0">
                                    <div>
                                        <p class="mb-2">
                                            <i class="mdi mdi-circle align-middle font-size-10 me-3"
                                                style="color:#1fad12"></i>
                                            <span class="me-3">{{ __('menus.advance.payment') }}</span>
                                            <button type="button"
                                                class="btn btn-soft-primary btn-sm first-letter: mb-3 tooltip-btn"
                                                data-tooltip="ស្នើរសុំ">
                                                {{ $totalCountAdvance }}
                                            </button>
                                            {{-- <button type="button" class="btn btn-soft-danger btn-sm mb-3 tooltip-btn"
                                            data-tooltip="ទូទាត់">
                                            {{ $totalCountPayment }}
                                        </button> --}}
                                        </p>
                                        <h6>
                                            <span class="text-muted font-size-14 fw-normal">
                                                {{ number_format($advance_Payment) }} រៀល
                                            </span>
                                        </h6>
                                    </div>
                                    <div class="mt-10 pt-2">
                                        <p class="mb-2">
                                            <i class="mdi mdi-circle align-middle font-size-12 me-3"
                                                style="color:#f6ff00"></i>
                                            <span class="me-3">{{ __('menus.payment') }}</span>
                                            <button type="button" class="btn btn-soft-primary btn-sm mb-3 tooltip-btn"
                                                data-tooltip="ទូទាត់">
                                                {{ $totalCountPayment }}
                                            </button>
                                        </p>
                                        <h6>
                                            <span class="text-muted font-size-14 fw-normal">
                                                {{ number_format($payment) }} រៀល
                                            </span>
                                        </h6>
                                    </div>
                                </div>
                                <div class="col-sm align-self-center mt-5">
                                    {{-- expense_Record --}}
                                    <div class="mt-4 mt-sm-0">
                                        <div>
                                            <p class="mb-2">
                                                <i class="mdi mdi-circle align-middle font-size-10 me-3"
                                                    style="color:#fa2314"></i>
                                                <span class="me-3">{{ __('menus.direct.payment') }}</span>
                                                <button type="button"
                                                    class="btn btn-soft-primary btn-sm first-letter: mb-3 tooltip-btn"
                                                    data-tooltip="ស្នើរសុំ">
                                                    {{ $totalCountExpenseR }}
                                                </button>
                                                {{-- <button type="button" class="btn btn-soft-danger btn-sm mb-3 tooltip-btn"
                                                data-tooltip="ទូទាត់">
                                                {{ $totalCountPaymentD }}
                                            </button> --}}
                                            </p>
                                            <h6>
                                                <span class="text-muted font-size-14 fw-normal">
                                                    {{ number_format($expense_Record) }} រៀល
                                                </span>
                                            </h6>
                                        </div>
                                        <div class="mt-10 pt-2">
                                            <p class="mb-2">
                                                <i class="mdi mdi-circle align-middle font-size-10 me-3"
                                                    style="color:#00fff2"></i>
                                                <span class="me-3">{{ __('menus.payment') }}</span>
                                                <button type="button"
                                                    class="btn btn-soft-primary btn-sm mb-3 tooltip-btn"
                                                    data-tooltip="ទូទាត់">
                                                    {{ $totalCountPaymentD }}
                                                </button>
                                            </p>
                                            <h6>
                                                <span class="text-muted font-size-14 fw-normal">
                                                    {{ number_format($payment_Deadline) }} រៀល
                                                </span>
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div id="Expense-Type"
                                    data-colors='["#1fad12" ,"#f6ff00","#fa2314","#00fff2","#faad14","#2200ff","#fa14fa","#65203e"]'
                                    class="apex-charts">
                                </div>
                            </div>
                            {{-- Guarantee --}}
                            <div class="col-sm align-self-center">
                                <div class="mt-4 mt-sm-0">
                                    <div>
                                        <p class="mb-2">
                                            <i class="mdi mdi-circle align-middle font-size-10 me-3"
                                                style="color:#faad14"></i>
                                            <span class="me-3">{{ __('menus.expenditure.guarantee') }}</span>
                                            <button type="button"
                                                class="btn btn-soft-primary btn-sm first-letter: mb-3 tooltip-btn"
                                                data-tooltip="ស្នើរសុំ">
                                                {{ $totalCountArch }}
                                            </button>
                                            {{-- <button type="button" class="btn btn-soft-danger btn-sm mb-3 tooltip-btn"
                                            data-tooltip="ទូទាត់">
                                            {{ $totalCountDir }}
                                        </button> --}}
                                        </p>
                                        <h6>
                                            <span class="text-muted font-size-14 fw-normal">
                                                {{ number_format($expenditure_Guarantee) }} រៀល
                                            </span>
                                        </h6>
                                    </div>
                                    <div class="mt-10 pt-2">
                                        <p class="mb-2">
                                            <i class="mdi mdi-circle align-middle font-size-10 me-3"
                                                style="color:#2200ff"></i>
                                            <span class="me-3">{{ __('menus.payment') }}</span>
                                            <button type="button" class="btn btn-soft-primary btn-sm mb-3 tooltip-btn"
                                                data-tooltip="ទូទាត់">
                                                {{ $totalCountDir }}
                                            </button>
                                        </p>
                                        <h6>
                                            <span class="text-muted font-size-14 fw-normal">
                                                {{ number_format($direct_Payment) }} រៀល
                                            </span>
                                        </h6>
                                    </div>
                                </div>
                                {{-- procurement --}}
                                <div class="col-sm align-self-center mt-5">
                                    <div class="mt-4 mt-sm-0">
                                        <div>
                                            <p class="mb-2">
                                                <i class="mdi mdi-circle align-middle font-size-10 me-3"
                                                    style="color:#fa14fa"></i>
                                                <span class="me-3">{{ __('menus.expenditure.procurement') }}</span>
                                                <button type="button"
                                                    class="btn btn-soft-primary btn-sm first-letter: mb-3 tooltip-btn"
                                                    data-tooltip="ស្នើរសុំ">
                                                    {{ $totalCountPro }}
                                                </button>
                                                {{-- <button type="button" class="btn btn-soft-danger btn-sm mb-3 tooltip-btn"
                                                data-tooltip="ទូទាត់">
                                                {{ $totalCountExp }}
                                            </button> --}}
                                            </p>
                                            <h6>
                                                <span class="text-muted font-size-14 fw-normal">
                                                    {{ number_format($procurement) }} រៀល
                                                </span>
                                            </h6>
                                        </div>
                                        <div class="mt-10 pt-2">
                                            <p class="mb-2">
                                                <i class="mdi mdi-circle align-middle font-size-10 me-3"
                                                    style="color:#65203e"></i>
                                                <span class="me-3">{{ __('menus.payment') }}</span>
                                                <button type="button"
                                                    class="btn btn-soft-primary btn-sm mb-3 tooltip-btn"
                                                    data-tooltip="ទូទាត់">
                                                    {{ $totalCountExp }}
                                                </button>
                                            </p>
                                            <h6>
                                                <span class="text-muted font-size-14 fw-normal">
                                                    {{ number_format($expenditure_Procurement) }} រៀល
                                                </span>
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end card -->
            </div>
        </div>

        {{-- Program Data Info --}}
        <div class="row">
            @foreach ($programs as $program)
                <div class="col-xl-3 col-lg-4 col-md-6 program-card" style="cursor:pointer"
                    data-program-id="{{ $program->id }}"
                    data-program-title="{{ __('menus.content.program') }} {{ $program->no }}">
                    <div class="card card-h-100 shadow-sm border-1 ">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="text-truncate">
                                    <div class="text-muted small">{{ __('menus.content.program') }}
                                        <span>{{ $program->no }}</span>
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <button type="button" class="btn btn-soft-info btn-sm js-count-btn">
                                        {{ $program->total_records }}
                                    </button>
                                    <button type="button" class="btn btn-soft-primary btn-sm js-count-btn tooltip-btn"
                                        data-tooltip="ស្នើរសុំ">
                                        {{ $program->total_record_voucher }}
                                    </button>
                                    <button type="button" class="btn btn-soft-danger btn-sm tooltip-btn"
                                        data-tooltip="ទូទាត់">
                                        {{ $program->total_record_mandate }}
                                    </button>
                                </div>
                            </div>
                            <div class="row text-center g-2">
                                <div class="col-4 border-end">
                                    <span class="text-muted font-size-12 d-block">ច្បាប់ហិរញ្ញវត្ថុ</span>
                                    <span
                                        class="counter-value mb-0 text-primary">{{ number_format($program->fin_law) }}</span>
                                    <small class="text-muted">រៀល</small>
                                </div>
                                <div class="col-4 border-end">
                                    <span class="text-muted font-size-12 d-block">អនុវត្ត</span>
                                    <span
                                        class="counter-value mb-0 text-success">{{ number_format($program->apply) }}</span>
                                    <small class="text-muted">រៀល</small>
                                </div>
                                <div class="col-4">
                                    <span class="text-muted font-size-12 d-block">នៅសល់</span>
                                    <span
                                        class="counter-value mb-0 text-danger">{{ number_format($program->credit) }}</span>
                                    <small class="text-muted">រៀល</small>
                                </div>
                            </div>
                            <div class="mt-3 text-center">
                                <small class="text-muted d-block">
                                    អនុវត្ត: <strong>{{ number_format($program->percent, 2) }}%</strong>
                                </small>
                            </div>
                            <span class="badge bg-success-subtle text-success" role="button" style="cursor:pointer;">
                                Click to view details
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- chapter ,account --}}
        <div class="row">
            <div class="card">
                <form id="chFilter" class="card-header align-items-center d-flex" method="GET"
                    action="{{ url()->current() }}">
                    <div class="flex-shrink-0">
                        <select class="form-select-sm" name="chapterLabels" id="chapterLabels">
                            <option selected="">ជំពូក</option>
                            @foreach ($chapterLabels as $ch)
                                <option value="{{ $ch }}"
                                    {{ request('chapterLabels') == $ch ? 'selected' : '' }}>
                                    {{ $ch }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>
                <div class="card-body">
                    <div class=" " data-simplebar style="max-height: 380px;">
                        <div class="table-responsive table-scroll">
                            <table class="table table-bordered table-striped table-hover align-middle  ">
                                <thead class=" text-center table-light sticky-header">
                                    <tr>
                                        <th>{{ __('tables.th.account') }}</th>
                                        <th>{{ __('tables.th.fin_law') }}</th>
                                        <th>{{ __('tables.th.deadline_balance') }}</th>
                                        <th>{{ __('tables.th.remaining_credit') }}</th>
                                        <th>ភាគរយ %</th>
                                        <th>បន្ថែម</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody">
                                    @forelse ($accounts as $acc)
                                        <tr data-chapter="{{ $acc->no }}">
                                            <td class="text-center">{{ $acc->no }}</td>
                                            <td class="text-end">{{ number_format($acc->fin_law) }} ៛</td>
                                            <td class="text-end">{{ number_format($acc->deadline_balance) }} ៛</td>
                                            <td class="text-end">{{ number_format($acc->credit) }} ៛</td>
                                            <td class="text-end">{{ number_format($acc->percent, 2) }} %</td>
                                            <td>
                                                <div class="dropdown text-center account-card"
                                                    data-account-id="{{ $acc->id }}"
                                                    data-account-title="គណនី {{ $acc->no }}">
                                                    <a class="text-muted dropdown-toggle font-size-15" role="button"
                                                        data-bs-toggle="dropdown" aria-haspopup="true">
                                                        <i class="mdi mdi-dots-vertical"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">
                                                No accounts found
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- end card body -->
            </div>
            <!-- end card -->
        </div>
    @endif

    {{-- Project --}}
    @if (hasPermission('project.index'))
        {{-- Duel :fual and oil --}}
        <div class="row">
            @php
                $qtyFuelRemain = max(($qtyFuel ?? 0) - ($qtyFuelRelease ?? 0), 0);
            @endphp

            {{-- <div class="col-xl-3 col-md-6">
            <div class="card card-h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <span class="text-muted lh-4 d-block text-truncate">ប្រេងសាំង</span>
                        <div class="ms-auto d-flex align-items-center gap-1">
                            <button type="button" class="btn btn-soft-primary btn-sm mb-3">
                                {{ $totalFuel }}
                            </button>
                            <button type="button" class="btn btn-soft-danger btn-sm mb-3">
                                {{ $totalFuelRelease }}
                            </button>
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-12">
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="p-2 rounded bg-success-subtle">
                                        <small class="text-muted d-block">{{ __('menus.entry') }}</small>
                                        <div class="fw-semibold">
                                            {{ number_format($qtyFuel ?? 0) }} <span class="text-muted">លីត្រ</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="p-2 rounded bg-danger-subtle">
                                        <small class="text-muted d-block">{{ __('menus.release') }}</small>
                                        <div class="fw-semibold">
                                            {{ number_format($qtyFuelRelease ?? 0) }} <span
                                                class="text-muted">លីត្រ</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="p-2 rounded bg-primary-subtle">
                                        <small class="text-muted d-block">{{ __('menus.remain') }}</small>
                                        <div class="fw-semibold">
                                            {{ number_format($qtyFuelRemain) }} <span class="text-muted">លីត្រ</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-5">
                            <div id="fuelDonutChart" class="apex-charts"></div>
                        </div>
                    </div>
                    <div class="text-nowrap mt-3">
                        <span class="badge bg-info-subtle text-info">Entry vs Release</span>
                        <span class="ms-1 text-muted font-size-13">{{ $year ?? '' }}</span>
                    </div>
                </div>
            </div>
        </div> --}}
            <div class="col-xl-3 col-md-6">

                <div class="card card-h-100" style="cursor: pointer;" data-bs-toggle="modal"
                    data-bs-target="#fuelDetailModal">

                    <div class="card-body">

                        <div class="d-flex align-items-center mb-3">

                            <span class="text-muted lh-4 d-block text-truncate">
                                ប្រេងសាំង
                            </span>

                            <div class="ms-auto d-flex align-items-center gap-1">

                                <button type="button" class="btn btn-soft-primary btn-sm mb-3"
                                    onclick="event.stopPropagation()">
                                    {{ $totalFuel }}
                                </button>

                                <button type="button" class="btn btn-soft-danger btn-sm mb-3"
                                    onclick="event.stopPropagation()">
                                    {{ $totalFuelRelease }}
                                </button>

                            </div>

                        </div>

                        <div class="row align-items-center">

                            <div class="col-12">

                                <div class="row g-2">

                                    <div class="col-6">

                                        <div class="p-2 rounded bg-success-subtle">

                                            <small class="text-muted d-block">
                                                {{ __('menus.entry') }}
                                            </small>

                                            <div class="fw-semibold">

                                                {{ number_format($qtyFuel ?? 0) }}

                                                <span class="text-muted">
                                                    លីត្រ
                                                </span>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-6">

                                        <div class="p-2 rounded bg-danger-subtle">

                                            <small class="text-muted d-block">
                                                {{ __('menus.release') }}
                                            </small>

                                            <div class="fw-semibold">

                                                {{ number_format($qtyFuelRelease ?? 0) }}

                                                <span class="text-muted">
                                                    លីត្រ
                                                </span>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-12">

                                        <div class="p-2 rounded bg-primary-subtle">

                                            <small class="text-muted d-block">
                                                {{ __('menus.remain') }}
                                            </small>

                                            <div class="fw-semibold">

                                                {{ number_format($qtyFuelRemain ?? 0) }}

                                                <span class="text-muted">
                                                    លីត្រ
                                                </span>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="text-nowrap mt-3">

                            <span class="badge bg-info-subtle text-info">
                                Entry vs Release
                            </span>

                            <span class="ms-1 text-muted font-size-13">
                                {{-- {{ $year }} --}}
                            </span>

                        </div>

                    </div>

                </div>

            </div>
            {{-- <div class="modal fade" id="fuelDetailModal" tabindex="-1" aria-labelledby="fuelDetailModalLabel"
            aria-hidden="true">

            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

                <div class="modal-content">

     
                    <div class="modal-header bg-light">

                        <div>

                            <h5 class="modal-title fw-semibold" id="fuelDetailModalLabel">

                                <i class="ri-oil-line align-middle me-1 text-primary"></i>

                                របាយការណ៍ការបញ្ចេញប្រេងសាំង

                            </h5>

                            <small class="text-muted">
                                បញ្ជី Duel Release ប្រចាំឆ្នាំ
                              
                            </small>

                        </div>

                        <button type="button" class="btn-close" data-bs-dismiss="modal">
                        </button>

                    </div>


  
                    <div class="modal-body">

                  
                        <div class="row g-3 mb-4">

                            <div class="col-md-4">

                                <div class="card bg-success-subtle border-0 mb-0">

                                    <div class="card-body py-3">

                                        <div class="text-muted small">
                                            ចំនួនឯកសារ Entry
                                        </div>

                                        <h4 class="mb-0 text-success">

                                            {{ number_format($totalFuel) }}

                                        </h4>

                                    </div>

                                </div>

                            </div>


                            <div class="col-md-4">

                                <div class="card bg-danger-subtle border-0 mb-0">

                                    <div class="card-body py-3">

                                        <div class="text-muted small">
                                            សរុបបញ្ចេញ
                                        </div>

                                        <h4 class="mb-0 text-danger">

                                            {{ number_format($qtyFuelRelease) }}

                                            <span class="fs-6">
                                                លីត្រ
                                            </span>

                                        </h4>

                                    </div>

                                </div>

                            </div>


                            <div class="col-md-4">

                                <div class="card bg-primary-subtle border-0 mb-0">

                                    <div class="card-body py-3">

                                        <div class="text-muted small">
                                            សល់
                                        </div>

                                        <h4 class="mb-0 text-primary">

                                            {{ number_format($qtyFuelRemain) }}

                                            <span class="fs-6">
                                                លីត្រ
                                            </span>

                                        </h4>

                                    </div>

                                </div>

                            </div>

                        </div>

                   
                        <div class="card border shadow-none">

                            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">

                                <div>
                                    <h5 class="card-title mb-1">
                                        <i class="ri-bar-chart-2-line text-primary me-1"></i>
                                        ក្រាបការបញ្ចេញប្រេងសាំង
                                    </h5>

                                    <small class="text-muted">
                                        ប្រៀបធៀប បរិមាណសរុប / បញ្ចេញ / សល់
                                    </small>
                                </div>

                                <span class="badge bg-primary-subtle text-primary">
                             
                                </span>

                            </div>

                            <div class="card-body">

                                <div id="fuelReleaseChart" style="min-height: 380px;"></div>

                            </div>

                        </div>

                    </div>


            
                    <div class="modal-footer bg-light">

                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">

                            <i class="ri-close-line me-1"></i>

                            បិទ

                        </button>

                    </div>

                </div>

            </div>

        </div> --}}
            @php
                $qtyDieselRemain = max(($qtyDiesel ?? 0) - ($qtyDieselRelease ?? 0), 0);
            @endphp

            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100">
                    <div class="card-body">
                        <div class="d-flex flex-wrap align-items-center mb-3 w-100">
                            <span class="text-muted lh-4 d-block text-truncate">ប្រេងម៉ាស៊ូត</span>
                            <div class="ms-auto d-flex align-items-center gap-1">
                                <button type="button" class="btn btn-soft-primary btn-sm mb-3">
                                    {{ $totalDiesel }}
                                </button>
                                <button type="button" class="btn btn-soft-danger btn-sm mb-3">
                                    {{ $totalDieselRelease }}
                                </button>
                            </div>
                        </div>
                        <div class="row align-items-center g-2">
                            <div class="col-12">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="p-2 rounded bg-success-subtle">
                                            <small class="text-muted d-block">{{ __('menus.entry') }}</small>
                                            <div class="fw-semibold">
                                                {{ number_format($qtyDiesel ?? 0) }} <span
                                                    class="text-muted">លីត្រ</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-2 rounded bg-danger-subtle">
                                            <small class="text-muted d-block">{{ __('menus.release') }}</small>
                                            <div class="fw-semibold">
                                                {{ number_format($qtyDieselRelease ?? 0) }} <span
                                                    class="text-muted">លីត្រ</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="p-2 rounded bg-primary-subtle">
                                            <small class="text-muted d-block">{{ __('menus.remain') }}</small>
                                            <div class="fw-semibold">
                                                {{ number_format($qtyDieselRemain) }} <span
                                                    class="text-muted">លីត្រ</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-5">
                                <div id="dieselDonutChart" class="apex-charts"></div>
                            </div>
                        </div>
                        <div class="text-nowrap mt-2">
                            <span class="badge bg-info-subtle text-info">Entry vs Release</span>
                            <span class="ms-1 text-muted font-size-13">{{ $year ?? '' }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @php
                $qtyOilRemain = max(($qtyOil ?? 0) - ($qtyOilRelease ?? 0), 0);
            @endphp
            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100">
                    <div class="card-body">
                        <div class="d-flex flex-wrap align-items-center mb-3 w-100">
                            <span class="text-muted lh-4 d-block text-truncate"> ប្រេងម៉ាស៊ីន</span>
                            <div class="ms-auto d-flex align-items-center gap-1">
                                <button type="button" class="btn btn-soft-primary btn-sm mb-3">
                                    {{ $totalOil }}
                                </button>
                                <button type="button" class="btn btn-soft-danger btn-sm mb-3">
                                    {{ $totalOilRelease }}
                                </button>
                            </div>
                        </div>
                        <div class="row align-items-center g-2">
                            <div class="col-12">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="p-2 rounded bg-success-subtle">
                                            <small class="text-muted d-block">{{ __('menus.entry') }}</small>
                                            <div class="fw-semibold">
                                                {{ number_format($qtyOil ?? 0) }} <span class="text-muted">លីត្រ</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-2 rounded bg-danger-subtle">
                                            <small class="text-muted d-block">{{ __('menus.release') }}</small>
                                            <div class="fw-semibold">
                                                {{ number_format($qtyOilRelease ?? 0) }} <span
                                                    class="text-muted">លីត្រ</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="p-2 rounded bg-primary-subtle">
                                            <small class="text-muted d-block">{{ __('menus.remain') }}</small>
                                            <div class="fw-semibold">
                                                {{ number_format($qtyOilRemain) }} <span class="text-muted">លីត្រ</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-5">
                                <div id="dieselDonutChart" class="apex-charts"></div>
                            </div>
                        </div>
                        <div class="text-nowrap mt-2">
                            <span class="badge bg-info-subtle text-info">Entry vs Release</span>
                            <span class="ms-1 text-muted font-size-13">{{ $year ?? '' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- <div class="col-xl-2 col-md-6">
            <!-- card -->
            <div class="card card-h-100">
                <!-- card body -->
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="d-flex flex-wrap align-items-center mb-4 w-100">
                            <span class="text-muted lh-4 d-block text-truncate">
                                សម្ភារ
                            </span>
                            <div class="ms-auto">
                                <button type="button" class="btn btn-soft-primary btn-sm">
                                    {{ $materialCount }}
                                </button>
                            </div>
                        </div>

                        <div class="col-6">
                            <span class="mb-3">
                                <span class="counter-value" data-target="{{ $total_quantity }}">
                                    {{ number_format($total_quantity) }} <span>{{ __('menus.type') }}</span>
                                </span>
                            </span>
                        </div>
                    </div>
                    <div class="text-nowrap">
                        <span class="badge bg-danger-subtle text-danger">-29 Trades</span>
                        <span class="ms-1 text-muted font-size-13">Since last week</span>
                    </div>
                </div><!-- end card body -->
            </div><!-- end card -->
        </div> --}}
        </div>
        {{-- ំMaterial --}}
        <div class="row">
            <div class="col-xl-6 col-md-12">
                <div class="row card">
                    <div class="card-body">

                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="card-title mb-1">
                                    {{ __('menus.material') }}
                                </div>
                                <p class="text-muted mb-0">
                                    Entry vs Release
                                </p>
                            </div>
                        </div>
                        <div style="height: 300px;">
                            <canvas id="materialMovementChart"></canvas>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Program Sub --}}
    <div class="modal fade" id="programSubModal" tabindex="-1" aria-labelledby="programSubModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="programSubModalLabel">Program Sub List</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="programSubContent">
                    Loading...
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Cluster --}}
    <div class="modal fade" id="clusterModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        {{ __('menus.content.program.sub') }} <span id="clusterModalTitle"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="clusterContent" class="text-center text-muted">
                        កំពុងផ្ទុកទិន្នន័យ...
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Sub-Account --}}
    <div class="modal fade" id="accountSubModal" tabindex="-1" aria-labelledby="accountSubModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content" style="height:70vh;">
                <div class="modal-header">
                    <h5 class="modal-title" id="accountSubModalLabel">Account Sub List</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="accountSubContent">
                    Loading...
                </div>
            </div>
        </div>
    </div>

    {{-- Mision --}}
    @if (hasPermission('missions.index'))
        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bx bx-wallet me-1"></i>
                            {{ __('menus.dashboard.unpaid') }}
                        </h5>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">

                            {{-- Unpaid Mission Count --}}
                            <div class="col-md-6">
                                <div class="card bg-label-warning shadow-none mb-0">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <p class="mb-1">
                                                    {{ __('menus.unpaidMissionCount') }}
                                                </p>
                                                <span class="mb-0">
                                                    {{ number_format($unpaidMissionCount) }}
                                                </span>
                                            </div>

                                            <i class="bx bx-file fs-1 text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Unpaid Total Amount --}}
                            <div class="col-md-6">
                                <div class="card bg-label-danger shadow-none mb-0">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <p class="mb-1">
                                                    {{ __('menus.unpaidTotalAmount') }}
                                                </p>
                                                <span class="mb-0">
                                                    {{ number_format($unpaidTotalAmount, 2) }} <span>រៀល</span>
                                                </span>
                                            </div>

                                            <i class="bx bx-money fs-1 text-danger"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bx bx-time-five me-1"></i>
                            {{ __('menus.dashboard.pending') }}
                        </h5>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">

                            {{-- Pending Mission Count --}}
                            <div class="col-md-6">
                                <div class="card bg-label-info shadow-none mb-0">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <p class="mb-1">
                                                    {{ __('menus.pendingMissionCount') }}
                                                </p>
                                                <span class="mb-0">
                                                    {{ number_format($pendingMissionCount) }}
                                                </span>
                                            </div>

                                            <i class="bx bx-file fs-1 text-info"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Pending Total Amount --}}
                            <div class="col-md-6">
                                <div class="card bg-label-primary shadow-none mb-0">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <p class="mb-1">
                                                    {{ __('menus.pendingTotalAmount') }}
                                                </p>
                                                <span class="mb-0">
                                                    {{ number_format($pendingTotalAmount, 2) }}
                                                    <span>រៀល</span>
                                                </span>
                                            </div>

                                            <i class="bx bx-money fs-1 text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bx bx-money me-1"></i>
                            {{ __('menus.dashboard.paid') }}
                        </h5>

                        <span class="badge bg-danger" id="totalRounds">
                            {{ $totalRounds }} ជុំ
                        </span>
                    </div>

                    <div class="card-body">

                        {{-- Summary Cards --}}
                        <div class="row g-3 mb-4">

                            <div class="col-md-4">
                                <div class="card bg-label-primary shadow-none mb-0">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <p class="mb-1">ចំនួនជុំទូទាត់</p>
                                                <span class="mb-0">
                                                    {{ number_format($totalRounds) }}
                                                </span>
                                            </div>
                                            <i class="bx bx-history fs-1 text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card bg-label-success shadow-none mb-0">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <p class="mb-1">ទឹកប្រាក់សរុបដែលបានទូទាត់</p>
                                                <span class="mb-0">
                                                    {{ number_format($exportLogs->sum('total_amount'), 2) }}
                                                    <span>រៀល</span>
                                                </span>
                                            </div>
                                            <i class="bx bx-wallet fs-1 text-success"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card bg-label-info shadow-none mb-0">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <p class="mb-1">ចំនួនបេសកកម្មដែលបានទូទាត់</p>
                                                <span class="mb-0">
                                                    {{ number_format($exportLogs->sum('mission_count')) }}
                                                </span>
                                            </div>
                                            <i class="bx bx-check-circle fs-1 text-info"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        {{-- Payment History --}}
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">
                                <i class="bx bx-history me-1"></i>
                                ប្រវត្តិការទាញយកទូទាត់
                            </h5>

                            <span class="text-muted">
                                សរុប {{ $totalRounds }} ជុំ
                            </span>
                        </div>

                        <p class="text-muted">
                            ប្រតិបត្តិទូទាត់ដែលបានទាញយករួចរាល់។
                            អ្នកអាចទាញយកទិន្នន័យនៃជុំនីមួយៗឡើងវិញ។
                        </p>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">

                                <thead class="table-light">
                                    <tr>
                                        <th width="60">ល.រ</th>
                                        <th>ប្រតិបត្តិជុំ</th>
                                        <th>ទឹកប្រាក់សរុប</th>
                                        <th>ថ្ងៃទីខែឆ្នាំ</th>
                                        <th class="text-center">ចំនួនបេសកកម្ម</th>
                                        <th width="150" class="text-center">សកម្មភាព</th>
                                    </tr>
                                </thead>

                                <tbody id="paidHistoryTableBody">

                                    @forelse ($exportLogs as $mission)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>

                                            <td>
                                                <span class="badge bg-primary">
                                                    ទូទាត់លើកទី{{ $loop->iteration }}
                                                </span>
                                            </td>

                                            <td class="text-end">
                                                {{ number_format($mission->total_amount ?? 0, 2) }} <span>រៀល</span>
                                            </td>

                                            <td>
                                                {{ $mission->paid_at ? \Carbon\Carbon::parse($mission->paid_at)->format('d/m/Y H:i:s') : '-' }}
                                            </td>

                                            <td class="text-center">
                                                {{ number_format($mission->mission_count) }}
                                            </td>

                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-success btn-export-again"
                                                    data-paid-at="{{ $mission->paid_at }}">
                                                    <i class="bx bx-export"></i>
                                                    {{ __('buttons.download') }}
                                                </button>
                                            </td>
                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                <i class="bx bx-info-circle fs-3 d-block mb-2"></i>
                                                មិនមានប្រតិបត្តិទូទាត់ដែលបានទាញយកទេ។
                                            </td>
                                        </tr>
                                    @endforelse

                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Revenue --}}

    @if (hasPermission('revenueSettlement.index'))
        <div class="row">
            @foreach ($stats as [$label, $value, $icon, $color])
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 mb-3">
                    <section class="card stat h-100" style="--c:{{ $color }}">
                        <div class="card-body d-flex align-items-center">
                            <i class="ti ti-{{ $icon }}"></i>

                            <div>
                                <b>{{ $label }}</b>
                                <span class="text-muted lh-4 d-block text-truncate">
                                    {{ $value }} </span>
                                {{-- <span class="up">
                                    ▲ {{ $change }}
                                </span> --}}
                                {{-- <small>vs last period</small> --}}
                            </div>
                        </div>
                    </section>
                </div>
            @endforeach
        </div>

        <div class="row g-3 mb-4">
            @foreach ($systemCards as $card)
                <div class="col-xl-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">

                                <div>
                                    <b>
                                        {{ $card['title'] }}
                                    </b>

                                    <span class="text-muted lh-4 d-block text-truncate">
                                        {{ number_format($card['total_revenue'], 2) }} រៀល
                                    </span>

                                    <small class="text-muted">
                                        សរុបចំណូល
                                    </small>
                                </div>

                                <div class="rounded-3 p-3" style="background: {{ $card['color'] }}15;">
                                    <i class="bx {{ $card['icon'] }} fs-2" style="color: {{ $card['color'] }};">
                                    </i>
                                </div>

                            </div>

                            <hr>

                            <div class="d-flex justify-content-between">
                                <span class="text-muted">
                                    <i class="bx bx-file"></i>
                                    សរុបរបាយការណ៍
                                </span>

                                <strong>{{ number_format($card['total_reports']) }}</strong>
                            </div>

                            <div class="d-flex justify-content-between mt-2">
                                <span class="text-muted">
                                    <i class="bx bx-calendar"></i>
                                    ថ្ងៃទី ខែ ឆ្នាំ ចុងក្រោយរបាយការណ៍
                                </span>

                                <strong>
                                    {{ $card['latest_report'] ? \Carbon\Carbon::parse($card['latest_report'])->format('d-M-Y') : 'N/A' }}
                                </strong>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row">
            <div class="col-xl-12 col-md-12">
                <div class="row">
                    <!-- Revenue by Bank -->
                    <div class="col-xl-6 col-lg-6 col-md-12 mb-3">
                        <section class="card h-100">
                            <div class="card-body">
                                <span class="text-muted lh-4 d-block text-truncate">

                                    <i class="ti ti-building-bank"></i>
                                    ចំណូលពីធនាគារ
                                    <span class="float-end">
                                        សរុប: {{ number_format(array_sum($banks)) }} <span>​រៀល</span>
                                    </span>
                                    </h2>

                                    <div class="chart">
                                        <canvas id="bankChart"></canvas>
                                    </div>
                                </span>
                            </div>
                        </section>
                    </div>

                    <!-- Allocation Distribution -->
                    <div class="col-xl-6 col-lg-6 col-md-12 mb-3">
                        <section class="card h-100">
                            <div class="card-body">
                                <span class="text-muted lh-4 d-block text-truncate">
                                    <i class="ti ti-chart-donut"></i>
                                    អត្រាបែងចែក
                                    <small>(ក្រាប)</small>
                                </span>

                                <div class="chart">
                                    <canvas id="allocationChart"></canvas>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="row">

            @foreach ([
        'Ministry' => ['Top Ministries', $ministry],
        'Province' => ['Top Provinces', $provinces],
    ] as $column => [$title, $rows])
                <div class="col-xl-4 col-lg-4 col-md-12 mb-3">
                    <section class="card h-100">
                        <div class="card-body">
                            <h2>{{ $title }}</h2>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>{{ $column }}</th>
                                            <th class="text-end">Revenue</th>
                                            <th class="text-end">Share</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($rows as $name => $amount)
                                            <tr>
                                                <td>{{ $name }}</td>
                                                <td class="text-end">
                                                    ${{ number_format($amount) }}
                                                </td>
                                                <td class="text-end">
                                                    {{ number_format(($amount / max(array_sum($rows), 1)) * 100, 1) }}%
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center text-muted">
                                                    No revenue for these filters.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                </div>
            @endforeach

            <div class="col-xl-4 col-lg-4 col-md-12 mb-3">
                <section class="card h-100">
                    <div class="card-body">
                        <h2>
                            <i class="ti ti-trending-up"></i>
                            Revenue Trend
                        </h2>

                        <div class="chart">
                            <canvas id="trendChart"></canvas>
                        </div>
                    </div>
                </section>
            </div>

        </div> --}}
    @endif

@endsection
@section('script')
    <script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/dashboard.init.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const element = document.getElementById('year');
            const choices = new Choices(element, {
                searchEnabled: true,
                itemSelectText: '',
                placeholder: true,
                placeholderValue: 'ស្វែងរក...',
                shouldSort: false
            });
        });
        document.addEventListener('DOMContentLoaded', function() {
            const cboTodo = document.getElementById('cboTodo');
            const cboTodoChoices = new Choices(cboTodo, {
                searchEnabled: true,
                itemSelectText: '',
                placeholderValue: '',
                searchPlaceholderValue: 'ស្វែងរក...',
                shouldSort: false
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {

            const labels = @json($chartLabels);

            const entryQty = @json($entryQty);
            const releaseQty = @json($releaseQty);

            const entryTotalQ = @json($entryTotalQ);
            const releaseTotalQ = @json($releaseTotalQ);

            const entryPrice = @json($entryPrice);
            const releasePrice = @json($releasePrice);


            const ctx = document
                .getElementById('materialMovementChart')
                .getContext('2d');


            new Chart(ctx, {

                type: 'bar',

                data: {
                    labels: labels,

                    datasets: [

                        // ==========================
                        // ENTRY
                        // ==========================
                        {
                            label: 'បញ្ចូល',

                            data: entryQty,

                            backgroundColor: '#3b82f6',

                            borderRadius: 1,

                            barPercentage: 0.75,

                            categoryPercentage: 0.65,
                            totalQ: entryTotalQ,

                            // Save price for tooltip
                            totalPrice: entryPrice
                        },


                        // ==========================
                        // RELEASE
                        // ==========================
                        {
                            label: 'បញ្ចេញ',

                            data: releaseQty,

                            backgroundColor: '#ef4444',

                            borderRadius: 1,

                            barPercentage: 0.75,

                            categoryPercentage: 0.65,
                            totalQ: releaseTotalQ,

                            // Save price for tooltip
                            totalPrice: releasePrice
                        }

                    ]
                },


                options: {

                    responsive: true,

                    maintainAspectRatio: false,


                    plugins: {

                        legend: {
                            position: 'top',

                            labels: {
                                usePointStyle: true,
                                padding: 20
                            }
                        },


                        tooltip: {

                            callbacks: {

                                title: function(tooltipItems) {

                                    return tooltipItems[0].label;

                                },


                                label: function(context) {

                                    const dataset = context.dataset;

                                    const index = context.dataIndex;

                                    const qty = context.raw;
                                    const qtytotal = dataset.totalQ[index] ?? 0;

                                    const price = dataset.totalPrice[index] ?? 0;

                                    return [
                                        `${dataset.label}ផលិតផល: ${Number(qty).toLocaleString()} ប្រភេទ`,
                                        `${dataset.label}ចំនួនសរុប: ${Number(qtytotal).toLocaleString()}`,
                                        `ថ្លៃសរុប: ៛​ ${Number(price).toLocaleString()}`
                                    ];

                                }

                            }

                        },


                        // Show quantity above every bar
                        datalabels: false
                    },


                    scales: {

                        x: {

                            grid: {
                                display: false
                            },

                            title: {
                                display: true,
                                text: 'Month'
                            }

                        },


                        y: {

                            beginAtZero: true,

                            title: {
                                display: true,
                                text: 'Quantity'
                            },

                            ticks: {

                                callback: function(value) {
                                    return Number(value).toLocaleString();
                                }

                            }

                        }

                    }

                },


                plugins: [

                    {

                        id: 'valueLabels',

                        afterDatasetsDraw(chart) {

                            const {
                                ctx
                            } = chart;

                            chart.data.datasets.forEach((dataset, datasetIndex) => {

                                const meta = chart.getDatasetMeta(datasetIndex);

                                meta.data.forEach((bar, index) => {

                                    const value = dataset.data[index];

                                    if (value === 0) {
                                        return;
                                    }

                                    ctx.save();

                                    ctx.fillStyle = '#1f2937';

                                    ctx.font = 'bold 12px Arial';

                                    ctx.textAlign = 'center';

                                    ctx.textBaseline = 'bottom';

                                    ctx.fillText(
                                        Number(value).toLocaleString(),
                                        bar.x,
                                        bar.y - 5
                                    );

                                    ctx.restore();

                                });

                            });

                        }

                    }

                ]

            });

        });
    </script> --}}


    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const labels = @json($chartLabels);

            const entryQty = @json($entryQty);
            const releaseQty = @json($releaseQty);

            const entryPrice = @json($entryPrice);
            const releasePrice = @json($releasePrice);

            const ctx = document
                .getElementById('materialMovementChart');

            if (!ctx) return;

            new Chart(ctx, {

                type: 'bar',

                data: {
                    labels: labels,

                    datasets: [

                        {
                            label: 'បញ្ចូល',
                            data: entryQty,

                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59,130,246,0.12)',

                            fill: true,
                            tension: 0.4,

                            borderWidth: 2,

                            pointRadius: 3,
                            pointHoverRadius: 5,

                        },

                        {
                            label: 'បញ្ចេញ',
                            data: releaseQty,

                            borderColor: '#ef4444',
                            backgroundColor: 'rgba(239,68,68,0.08)',

                            fill: true,
                            tension: 0.4,

                            borderWidth: 2,

                            pointRadius: 3,
                            pointHoverRadius: 5,

                        }

                    ]
                },

                options: {

                    responsive: true,
                    maintainAspectRatio: false,

                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },

                    plugins: {

                        legend: {
                            position: 'top',

                            labels: {
                                usePointStyle: true,
                                boxWidth: 7,
                                padding: 12
                            }
                        },

                        tooltip: {

                            callbacks: {

                                label: function(context) {

                                    const index = context.dataIndex;

                                    const isEntry = context.datasetIndex === 0;

                                    const price = isEntry ?
                                        entryPrice[index] :
                                        releasePrice[index];

                                    return [
                                        `${context.dataset.label}: ${Number(context.raw).toLocaleString()}`,
                                        `តម្លៃសរុប: ៛ ${Number(price).toLocaleString()}`
                                    ];
                                }

                            }

                        }

                    },

                    scales: {

                        x: {
                            grid: {
                                display: false
                            }
                        },

                        y: {
                            beginAtZero: true,

                            grid: {
                                color: 'rgba(128,128,128,0.12)'
                            },
                            // min: 0,
                            // max: 10000,
                            ticks: {
                                callback: value =>
                                    Number(value).toLocaleString()
                            }
                        }

                    }

                }

            });

        });
    </script>

    {{-- mini cahart --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            var chartDataFinLaw = @json($chartDataFinLaw);

            function getChartColorsArray(id) {
                var colors = document.getElementById(id).getAttribute("data-colors");
                return JSON.parse(colors);
            }

            var options = {
                chart: {
                    type: 'line',
                    height: 80,
                    sparkline: {
                        enabled: true
                    }
                },
                stroke: {
                    curve: 'smooth',
                    width: 2
                },
                colors: getChartColorsArray("mini-chart1"),
                series: [{
                    name: "ច្បាប់ហរិញ្ញវត្ថុ",
                    data: chartDataFinLaw
                }],
            };

            var chart = new ApexCharts(document.querySelector("#mini-chart1"), options);
            chart.render();

        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            var chartDataCreditStatus = @json($chartDataCreditStatus);

            function getChartColorsArray(id) {
                var colors = document.getElementById(id).getAttribute("data-colors");
                return JSON.parse(colors);
            }

            var options = {
                chart: {
                    type: 'line',
                    height: 80,
                    sparkline: {
                        enabled: true
                    }
                },
                stroke: {
                    curve: 'smooth',
                    width: 2
                },
                colors: getChartColorsArray("mini-chart9"),
                series: [{
                    name: "ស្ថានភាពឥណទានថ្មី",
                    data: chartDataCreditStatus
                }],
            };

            var chart = new ApexCharts(document.querySelector("#mini-chart9"), options);
            chart.render();
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            var chartTotalIncrease = @json($chartTotalIncrease);

            function getChartColorsArray(id) {
                var colors = document.getElementById(id).getAttribute("data-colors");
                return JSON.parse(colors);
            }
            var options = {
                chart: {
                    type: 'line',
                    height: 80,
                    sparkline: {
                        enabled: true
                    }
                },
                stroke: {
                    curve: 'smooth',
                    width: 2
                },
                colors: getChartColorsArray("mini-chart2"),
                series: [{
                    name: "ចលនាកើន",
                    data: chartTotalIncrease
                }],
            };

            var chart = new ApexCharts(document.querySelector("#mini-chart2"), options);
            chart.render();

        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            var chartDataDeadLine = @json($chartDataDeadLine);

            function getChartColorsArray(id) {
                var colors = document.getElementById(id).getAttribute("data-colors");
                return JSON.parse(colors);
            }

            var options = {
                chart: {
                    type: 'line',
                    height: 80,
                    sparkline: {
                        enabled: true
                    }
                },
                stroke: {
                    curve: 'smooth',
                    width: 2
                },
                colors: getChartColorsArray("mini-chart3"),
                series: [{
                    name: "សមតុល្យចុងគ្រា",
                    data: chartDataDeadLine
                }],
            };

            var chart = new ApexCharts(document.querySelector("#mini-chart3"), options);
            chart.render();

        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            var expenseTypeCards = @json($expenseTypeCards);

            function getChartColorsArray(id) {
                var el = document.getElementById(id);
                if (!el) return ["#5156be"];
                var colors = el.getAttribute("data-colors");
                return JSON.parse(colors);
            }

            expenseTypeCards.forEach(function(card) {
                var chartId = "mini-chart-expense-" + card.id;
                var chartEl = document.querySelector("#" + chartId);

                if (chartEl) {
                    var seriesData = (card.chart_data && card.chart_data.length > 0) ?
                        card.chart_data : [0];

                    var options = {
                        chart: {
                            type: 'line',
                            height: 80,
                            sparkline: {
                                enabled: true
                            }
                        },
                        stroke: {
                            curve: 'smooth',
                            width: 2
                        },
                        colors: getChartColorsArray(chartId),
                        series: [{
                            name: card.name_kh,
                            data: seriesData
                        }],
                    };

                    var chart = new ApexCharts(chartEl, options);
                    chart.render();
                }
            });

        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            var chartAvg = @json($chartAvg);

            function getChartColorsArray(id) {
                var colors = document.getElementById(id).getAttribute("data-colors");
                return JSON.parse(colors);
            }

            var options = {
                chart: {
                    type: 'line',
                    height: 80,
                    sparkline: {
                        enabled: true
                    }
                },
                stroke: {
                    curve: 'smooth',
                    width: 2
                },
                colors: getChartColorsArray("mini-chart4"),
                series: [{
                    name: "ច្បាប់មធ្យម",
                    data: chartAvg
                }],
            };

            var chart = new ApexCharts(document.querySelector("#mini-chart4"), options);
            chart.render();

        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            var chartAvgCorrect = @json($chartAvgCorrect);

            function getChartColorsArray(id) {
                var colors = document.getElementById(id).getAttribute("data-colors");
                return JSON.parse(colors);
            }

            var options = {
                chart: {
                    type: 'line',
                    height: 80,
                    sparkline: {
                        enabled: true
                    }
                },
                stroke: {
                    curve: 'smooth',
                    width: 2
                },
                colors: getChartColorsArray("mini-chart5"),
                series: [{
                    name: "កែសម្រួលច្បាប់",
                    data: chartAvgCorrect
                }],
            };

            var chart = new ApexCharts(document.querySelector("#mini-chart5"), options);
            chart.render();

        });
    </script>
    {{-- Search Auth Sticky --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const year = document.getElementById('year');
            const cboTodo = document.getElementById('cboTodo');
            const chapter = document.getElementById('chapterLabels');
            const form = document.getElementById('filter');
            const chapterForm = document.getElementById('chapterFilter');

            year.addEventListener('change', function() {
                form.submit();
            });
            cboTodo.addEventListener('change', function() {
                form.submit();
            });
            chapter.addEventListener('change', function() {
                chapterForm.submit();
            });
        });
    </script>
    {{-- program --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.program-card');

            cards.forEach(card => {
                card.addEventListener('click', function() {
                    const programId = this.dataset.programId;
                    const programTitle = this.dataset.programTitle;
                    // Set modal title
                    document.getElementById('programSubModalLabel').innerText = programTitle;
                    // Show modal immediately with loading spinner
                    const modalElement = document.getElementById('programSubModal');
                    document.getElementById('programSubContent').innerHTML = `
                        <div class="d-flex justify-content-center align-items-center" style="height:150px;">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    `;
                    const modal = new bootstrap.Modal(modalElement);
                    modal.show();

                    // Fetch programSubs via AJAX
                    fetch(`/dashboard/program/${programId}/subs`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.length === 0) {
                                document.getElementById('programSubContent').innerHTML =
                                    '<p class="text-center">មិនមានអនុកម្មវិធីដែលអាចបង្ហាញបាន។</p>';
                                return;
                            }
                            // Build HTML grid
                            let html = '<div class="row g-2">';
                            data.forEach(sub => {
                                html += `
                           <div class="col-md-4 mb-2">
                                <div class="card shadow-sm program-sub-card"
                                    data-sub-id="${sub.id}"
                                    data-sub-no="${sub.no}"
                                    style="cursor:pointer">
                                    <div class="card-body">

                                    <!-- Header -->
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="text-truncate">
                                            <div class="text-muted small">
                                                អនុកម្មវិធី <span>${sub.no}</span>
                                            </div>
                                            <small class="text-muted">
                                                ${sub.description ?? '-'}
                                            </small>
                                        </div>

                                        <div class="ms-auto">
                                            <button type="button" class="btn btn-soft-info btn-sm">
                                                ${sub.total_records ?? 0}
                                            </button>
                                             <button type="button" class="btn btn-soft-primary btn-sm tooltip-btn" data-tooltip="ស្នើរសុំ">
                                                ${sub.total_record_sub_voucher ?? 0}
                                            </button>
                                             <button type="button" class="btn btn-soft-danger btn-sm tooltip-btn" data-tooltip="ទូទាត់">
                                                ${sub.total_record_sub_mandate ?? 0}
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Financial Row -->
                                    <div class="row text-center g-2">
                                        <div class="col-4 border-end">
                                            <span class="text-muted font-size-12 d-block">ច្បាប់ហិរញ្ញវត្ថុ</span>
                                            <span class="counter-value mb-0 text-primary">
                                                ${Number(sub.fin_law ?? 0).toLocaleString()}
                                            </span>
                                            <small class="text-muted">រៀល</small>
                                        </div>

                                        <div class="col-4 border-end">
                                            <span class="text-muted font-size-12 d-block">អនុវត្ត</span>
                                            <span class="counter-value mb-0 text-success">
                                                ${Number(sub.apply ?? 0).toLocaleString()}
                                            </span>
                                            <small class="text-muted">រៀល</small>
                                        </div>

                                        <div class="col-4">
                                            <span class="text-muted font-size-12 d-block">នៅសល់</span>
                                            <span class="counter-value mb-0 text-danger">
                                                ${Number(sub.credit ?? 0).toLocaleString()}
                                            </span>
                                            <small class="text-muted">រៀល</small>
                                        </div>
                                    </div>

                                    <!-- Percent -->
                                    <div class="mt-3 text-center">
                                        <small class="text-muted d-block">
                                            អនុវត្ត:
                                            <strong>${Number(sub.percent ?? 0).toFixed(2)}%</strong>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        `;
                            });
                            html += '</div>';

                            document.getElementById('programSubContent').innerHTML = html;
                        })
                        .catch(err => {
                            console.error(err);
                            document.getElementById('programSubContent').innerHTML =
                                '<p class="text-danger text-center">មិនមានទិន្នន័យដែលអាចបង្ហាញបាន។</p>';
                        });
                });
            });
        });
    </script>
    {{-- program sub --}}
    <script>
        document.addEventListener('click', function(e) {
            const card = e.target.closest('.program-sub-card');
            if (!card) return;

            const programSubId = card.dataset.subId;
            const subNo = card.dataset.subNo;

            document.getElementById('clusterModalTitle').innerText = subNo;
            document.getElementById('clusterContent').innerHTML =
                '<p class="text-center">កំពុងផ្ទុកទិន្នន័យ...</p>';

            const modal = new bootstrap.Modal(document.getElementById('clusterModal'));
            modal.show();

            fetch(`/dashboard/program-sub/${programSubId}/clusters`)
                .then(res => res.json())
                .then(data => {
                    if (data.length === 0) {
                        document.getElementById('clusterContent').innerHTML =
                            '<p class="text-center">មិនមានចង្កោម (Cluster)</p>';
                        return;
                    }

                    let html = '<div class="row g-2">';
                    data.forEach(cluster => {
                        html += `
                        <div class="col-md-4">
                            <div class="card shadow-sm cluster-card"
                                data-cluster-id="${cluster.id}"
                                style="cursor:pointer">
                                <div class="card-body">

                                    <div class="text-muted small mb-1">
                                        ចង្កោម ${cluster.no}
                                    </div>

                                    <div class="row text-center g-2">
                                        <div class="col-4 border-end">
                                            <small class="text-muted">ច្បាប់</small>
                                            <div class="counter-value text-primary">
                                                ${Number(cluster.fin_law ?? 0).toLocaleString()}
                                            </div>
                                        </div>
                                        <div class="col-4 border-end">
                                            <small class="text-muted">អនុវត្ត</small>
                                            <div class="counter-valuetext-success ">
                                                ${Number(cluster.apply ?? 0).toLocaleString()}
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <small class="text-muted">នៅសល់</small>
                                            <div class="counter-value text-danger">
                                                ${Number(cluster.credit ?? 0).toLocaleString()}
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Percent -->
                                    <div class="mt-3 text-center">
                                        <small class="text-muted d-block">
                                            អនុវត្ត:
                                            <strong>${Number(cluster.percent ?? 0).toFixed(2)}%</strong>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    });
                    html += '</div>';

                    document.getElementById('clusterContent').innerHTML = html;
                })
                .catch(() => {
                    document.getElementById('clusterContent').innerHTML =
                        '<p class="text-danger text-center">បរាជ័យក្នុងការផ្ទុកទិន្នន័យ</p>';
                });
        });

        document.addEventListener('click', e => {
            const cluster = e.target.closest('.cluster-card');
            if (!cluster) return;

            const clusterId = cluster.dataset.clusterId;
            console.log('Load vouchers for cluster:', clusterId);
        });
    </script>
    {{-- wallet-balance --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const el = document.querySelector("#wallet-balance");
            const colors = JSON.parse(el.getAttribute("data-colors"));

            const options = {
                chart: {
                    type: "donut",
                    height: 260
                },
                series: [
                    {{ round($percent_fin_law, 2) }},
                    {{ round($percent_credit, 2) }},
                    {{ round($percent_deadline_balance, 2) }},
                ],
                labels: [
                    "{{ __('tables.th.financeLaw') }}",
                    "បាន/កំពុង{{ __('tables.th.apply') }}",
                    "{{ __('tables.th.deadline_balance') }}",
                ],
                colors: colors,
                plotOptions: {
                    pie: {
                        donut: {
                            size: "0%" // 👈 makes it look like your image
                        }
                    }
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val) {
                        return val.toFixed(1) + "%";
                    },
                    style: {
                        fontSize: "13px",
                        fontWeight: "600",
                        colors: ["#fff"]
                    },
                    dropShadow: {
                        enabled: false
                    }
                },
                stroke: {
                    width: 0
                },
                legend: {
                    position: "bottom",
                    show: true // 👈 image has no legend under donut
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val.toFixed(2) + "%";
                        }
                    }
                }
            };
            new ApexCharts(el, options).render();
        });
    </script>
    {{-- Expense type --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const el = document.querySelector("#Expense-Type");
            const colors = JSON.parse(el.getAttribute("data-colors"));

            const options = {
                chart: {
                    type: "donut",
                    height: 260
                },
                series: [
                    {{ round($percent_advance_Payment, 4) }},
                    {{ round($percent_Payment, 4) }},
                    {{ round($percent_expense_record, 4) }},
                    {{ round($percent_Payment_Deadline, 4) }},
                    {{ round($percent_expenditure_Guarantee, 4) }},
                    {{ round($percent_direct_Payment, 4) }},
                    {{ round($percent_procurement, 4) }},
                    {{ round($percent_expenditure_Procurement, 4) }},
                ],
                labels: [
                    "{{ __('menus.advance.payment') }}",
                    "{{ __('menus.payment') }}",
                    "{{ __('menus.direct.payment') }}",
                    "{{ __('menus.payment') }}",
                    "{{ __('menus.expenditure.guarantee') }}",
                    "{{ __('menus.payment') }}",
                    "{{ __('menus.expenditure.procurement') }}",
                    "{{ __('menus.payment') }}",
                ],
                colors: colors,
                plotOptions: {
                    pie: {
                        donut: {
                            size: "0%" // 👈 makes it look like your image
                        }
                    }
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val) {
                        return val.toFixed(1) + "%";
                    },
                    style: {
                        fontSize: "13px",
                        fontWeight: "600",
                        colors: ["#fff"]
                    },
                    dropShadow: {
                        enabled: false
                    }
                },
                stroke: {
                    width: 0
                },
                legend: {
                    position: "bottom",
                    show: true // 👈 image has no legend under donut
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val.toFixed(2) + "%";
                        }
                    }
                }
            };
            new ApexCharts(el, options).render();
        });
    </script>
    {{-- barchart --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            function formatCurrency(value) {
                return new Intl.NumberFormat('en-US').format(value) + " ៛";
            }
            const el = document.querySelector("#bar_chart");
            const colors = JSON.parse(el.getAttribute("data-colors"));

            let chapterLabels = @json($chapterLabels);
            let finLawData = @json($finLawData);
            let remainData = @json($remainData);
            let deadlineData = @json($deadlineData);
            // combine data
            let combined = chapterLabels.map((label, index) => ({
                label: label,
                finLaw: finLawData[index],
                remain: remainData[index],
                deadline: deadlineData[index]
            }));
            // sort big → small by chapter label
            combined.sort((a, b) => b.label - a.label);
            // rebuild arrays after sorting
            const label = combined.map(item => 'ជំពូក' + item.label);
            const sortedFinLaw = combined.map(item => item.finLaw);
            const sortedRemain = combined.map(item => item.remain);
            const sortedDeadline = combined.map(item => item.deadline);
            const options = {
                chart: {
                    type: "bar",
                    height: 260,
                    toolbar: {
                        show: false
                    }
                },
                colors: colors,
                series: [{
                    name: "",
                    data: sortedFinLaw.map((value, index) => ({
                        x: label[index],
                        y: value,
                        remain: sortedRemain[index],
                        deadline: sortedDeadline[index]
                    }))
                }],
                xaxis: {
                    categories: label
                },
                plotOptions: {
                    bar: {
                        borderRadius: 2,
                        columnWidth: "60%"
                    }
                },
                dataLabels: {
                    enabled: false
                },
                yaxis: {
                    labels: {
                        formatter: function(value) {
                            return formatCurrency(value);
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: function(value, opts) {
                            const remain = opts.w.config.series[0].data[opts.dataPointIndex].remain;
                            const deadline = opts.w.config.series[0].data[opts.dataPointIndex].deadline;

                            return "សរុប: " + formatCurrency(value) +
                                "<br>អនុវត្ដ: " + formatCurrency(remain) +
                                "<br>នៅសល់: " + formatCurrency(deadline);
                        }
                    }
                },
            };
            new ApexCharts(el, options).render();
        });
    </script>
    {{-- search Chapter --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const chapterSelect = document.getElementById('chapterLabels');
            const tableRows = document.querySelectorAll('#tableBody tr');

            new Choices(chapterSelect, {
                searchEnabled: true,
                itemSelectText: '',
                shouldSort: false,
                placeholderValue: 'ជ្រើសរើសជំពូក',
                searchPlaceholderValue: 'ស្វែងរក...'
            });

            chapterSelect.addEventListener('change', function() {

                const selectedChapter = this.value.trim().toLowerCase();

                tableRows.forEach(row => {
                    const rowChapter = (row.getAttribute('data-chapter') || '').trim()
                        .toLowerCase();
                    const selected = selectedChapter.trim().toLowerCase();

                    if (!selected || selected === 'ជំពូក'.toLowerCase()) {
                        row.style.display = '';
                    } else if (rowChapter.includes(selectedChapter)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });


            });
        });
    </script>
    {{-- Modal Sub-Account --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.account-card');

            cards.forEach(card => {
                card.addEventListener('click', function() {
                    const accountId = this.dataset.accountId;
                    const accountTitle = this.dataset.accountTitle;
                    const year = document.getElementById('year').value;
                    // Set modal title
                    document.getElementById('accountSubModalLabel').innerText = accountTitle;

                    // Show modal immediately with loading spinner
                    const modalElement = document.getElementById('accountSubModal');
                    document.getElementById('accountSubContent').innerHTML = `
                        <div class="d-flex justify-content-center align-items-center" style="height:150px;">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    `;
                    const modal = new bootstrap.Modal(modalElement);
                    modal.show();
                    // Fetch programSubs via AJAX
                    fetch(`/dashboard/account/${accountId}/subs?year=${year}`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.length === 0) {
                                document.getElementById('accountSubContent').innerHTML =
                                    '<p class="text-center">មិនមានអនុគណនីដែលអាចបង្ហាញបាន។</p>';
                                return;
                            }
                            // Build HTML grid
                            let html = `
                                <div class="card-body">
                                    <div data-simplebar style="height:60vh;">
                                        <div class="table-responsive" style="height:50vh;">
                                            <table class="table table-bordered table-striped table-hover align-middle">
                                                <thead class="text-center table-light sticky-header">
                                                    <tr>
                                                        <th>អនុគណនី</th>
                                                        <th>ច្បាប់ហិរញ្ញវត្ថុ</th>
                                                        <th>អនុវត្ត</th>
                                                        <th>នៅសល់</th>
                                                        <th>ភាគរយ %</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                            `;
                            data.forEach(subs => {
                                html += `
                                    <tr data-subs-id="${subs.id}" data-subs-no="${subs.no}" class="text-end font-size-14">
                                        <td class="text-center">${subs.no}</td>
                                        <td>${Number(subs.fin_law ?? 0).toLocaleString()} ៛</td>
                                        <td>${Number(subs.deadline_balance ?? 0).toLocaleString()} ៛</td>
                                        <td>${Number(subs.credit ?? 0).toLocaleString()} ៛</td>
                                        <td>${Number(subs.percent ?? 0).toFixed(2)} %</td>
                                    </tr>
                                `;
                            });

                            html += `
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            `;
                            document.getElementById('accountSubContent').innerHTML = html;
                        })
                        .catch(err => {
                            console.error(err);
                            document.getElementById('accountSubContent').innerHTML =
                                '<p class="text-danger text-center">មិនមានទិន្នន័យដែលអាចបង្ហាញបាន។</p>';
                        });
                });
            });
        });
    </script>
    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Update dropdown button text and active class when an item is picked
            document.querySelectorAll('.dropdown-tab-switch').forEach(item => {
                item.addEventListener('show.bs.tab', function(e) {
                    // Find the parent dropdown button and update its label text
                    const dropdown = this.closest('.dropdown');
                    const labelSpan = dropdown.querySelector('.dropdown-label');
                    if (labelSpan) {
                        labelSpan.textContent = this.getAttribute('data-label');
                    }

                    // Remove 'active' styling from all siblings, add to the selected one
                    dropdown.querySelectorAll('.dropdown-item').forEach(el => el.classList.remove(
                        'active'));
                    this.classList.add('active');

                    // 2. CRITICAL: Force window resize so hidden ApexCharts render at 100% width
                    window.dispatchEvent(new Event('resize'));
                });
            });
        });
    </script> --}}

    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {

            const fuelReleases = @json($fuelReleases);
            const dieselReleases = @json($dieselReleases);
            const oilReleases = @json($oilReleases);


            const modal = document.getElementById('duelReleaseModal');

            if (!modal) {
                return;
            }


            modal.addEventListener('show.bs.modal', function(event) {

                const card = event.relatedTarget;

                if (!card) {
                    return;
                }


                const item = card.dataset.item;
                const title = card.dataset.title;


                /*
                |--------------------------------------------------------------------------
                | Select Data
                |--------------------------------------------------------------------------
                */

                let releases = [];

                if (item === '1') {

                    releases = fuelReleases;

                } else if (item === '2') {

                    releases = dieselReleases;

                } else if (item === '3') {

                    releases = oilReleases;

                }


                /*
                |--------------------------------------------------------------------------
                | Modal Title
                |--------------------------------------------------------------------------
                */

                document.getElementById(
                    'duelReleaseTitle'
                ).innerText = title;


                /*
                |--------------------------------------------------------------------------
                | Summary
                |--------------------------------------------------------------------------
                */

                const totalRelease = releases.reduce(
                    function(total, row) {

                        return total +
                            Number(row.quantity_request || 0);

                    },
                    0
                );


                const lastRow =
                    releases.length > 0 ?
                    releases[releases.length - 1] :
                    null;


                const remaining =
                    lastRow ?
                    Number(lastRow.quantity_remain || 0) :
                    0;


                document.getElementById(
                    'modalEntryCount'
                ).innerText = releases.length.toLocaleString();


                document.getElementById(
                        'modalReleaseQuantity'
                    ).innerText =
                    numberFormat(totalRelease) + ' លីត្រ';


                document.getElementById(
                        'modalRemainQuantity'
                    ).innerText =
                    numberFormat(remaining) + ' លីត្រ';


                /*
                |--------------------------------------------------------------------------
                | Table
                |--------------------------------------------------------------------------
                */

                renderReleaseTable(releases);

            });


            /*
            |--------------------------------------------------------------------------
            | Render Table
            |--------------------------------------------------------------------------
            */

            function renderReleaseTable(releases) {

                const tbody =
                    document.getElementById(
                        'duelReleaseModalTable'
                    );


                tbody.innerHTML = '';


                if (!releases.length) {

                    tbody.innerHTML = `
                <tr>
                    <td colspan="6"
                        class="text-center text-muted py-5">

                        <i class="ri-database-2-line fs-2 d-block mb-2"></i>

                        មិនមានទិន្នន័យ

                    </td>
                </tr>
            `;

                    return;
                }


                releases.forEach(function(row, index) {

                    const date = row.date_release ?
                        formatDate(row.date_release) :
                        '-';


                    tbody.innerHTML += `

                <tr>

                    <td>
                        ${index + 1}
                    </td>

                    <td>
                        <span class="fw-semibold">
                            ${row.receipt_number ?? '-'}
                        </span>
                    </td>

                    <td>
                        ${date}
                    </td>

                    <td class="text-end">

                        ${numberFormat(row.quantity_total)}

                        <span class="text-muted">
                            លីត្រ
                        </span>

                    </td>

                    <td class="text-end text-danger fw-semibold">

                        ${numberFormat(row.quantity_request)}

                        <span class="text-muted">
                            លីត្រ
                        </span>

                    </td>

                    <td class="text-end text-primary fw-semibold">

                        ${numberFormat(row.quantity_remain)}

                        <span class="text-muted">
                            លីត្រ
                        </span>

                    </td>

                </tr>

            `;

                });

            }


            /*
            |--------------------------------------------------------------------------
            | Number Format
            |--------------------------------------------------------------------------
            */

            function numberFormat(value) {

                return Number(value || 0).toLocaleString(
                    'en-US', {
                        maximumFractionDigits: 2
                    }
                );

            }


            /*
            |--------------------------------------------------------------------------
            | Date Format
            |--------------------------------------------------------------------------
            */

            function formatDate(value) {

                const date = new Date(value);

                if (isNaN(date.getTime())) {
                    return value;
                }

                const day =
                    String(date.getDate()).padStart(2, '0');

                const month =
                    String(date.getMonth() + 1).padStart(2, '0');

                const year =
                    date.getFullYear();


                return `${day}/${month}/${year}`;

            }

        });
    </script> --}}
    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {

            const fuelReleases = @json($fuelReleases);

            const dates = fuelReleases.map(function(item) {
                return item.date_release ?
                    formatDate(item.date_release) :
                    '-';
            });

            const quantityTotal = fuelReleases.map(function(item) {
                return Number(item.quantity_total ?? 0);
            });

            const quantityRequest = fuelReleases.map(function(item) {
                return Number(item.quantity_request ?? 0);
            });

            const quantityRemain = fuelReleases.map(function(item) {
                return Number(item.quantity_remain ?? 0);
            });


            // ==========================================
            // Fuel Release Chart
            // ==========================================

            const chartElement = document.querySelector('#fuelReleaseChart');

            if (!chartElement) {
                return;
            }

            const options = {

                chart: {
                    type: 'line',
                    height: 380,
                    toolbar: {
                        show: true
                    },
                    zoom: {
                        enabled: true
                    }
                },

                series: [{
                        name: 'បរិមាណសរុប',
                        data: quantityTotal
                    },
                    {
                        name: 'បញ្ចេញ',
                        data: quantityRequest
                    },
                    {
                        name: 'សល់',
                        data: quantityRemain
                    }
                ],

                xaxis: {
                    categories: dates,
                    title: {
                        text: 'កាលបរិច្ឆេទ'
                    },
                    labels: {
                        rotate: -45
                    }
                },

                yaxis: {
                    title: {
                        text: 'បរិមាណ (លីត្រ)'
                    },

                    labels: {
                        formatter: function(value) {
                            return Number(value).toLocaleString();
                        }
                    }
                },

                stroke: {
                    curve: 'smooth',
                    width: 3
                },

                markers: {
                    size: 5,
                    hover: {
                        size: 7
                    }
                },

                dataLabels: {
                    enabled: false
                },

                tooltip: {
                    shared: true,
                    intersect: false,

                    y: {
                        formatter: function(value) {
                            return Number(value).toLocaleString() + ' លីត្រ';
                        }
                    }
                },

                legend: {
                    position: 'top',
                    horizontalAlign: 'center'
                },

                grid: {
                    strokeDashArray: 4
                },

                noData: {
                    text: 'មិនមានទិន្នន័យ'
                }
            };


            const fuelChart = new ApexCharts(
                chartElement,
                options
            );

            fuelChart.render();


            // ==========================================
            // Format Date
            // ==========================================

            function formatDate(value) {

                const date = new Date(value);

                if (isNaN(date.getTime())) {
                    return value;
                }

                const day = String(date.getDate()).padStart(2, '0');

                const month = String(
                    date.getMonth() + 1
                ).padStart(2, '0');

                const year = date.getFullYear();

                return `${day}/${month}/${year}`;
            }

        });
    </script> --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const chartLabels = @json($chartLabels);

            const entryQty = @json($fuelEntryQty);

            const releaseQty = @json($fuelReleaseQty);

            const remainQty = @json($fuelRemainQty);


            const chartElement = document.querySelector('#fuelReleaseChart');

            if (!chartElement) {
                return;
            }


            const options = {

                chart: {
                    type: 'line',
                    height: 400,
                    toolbar: {
                        show: true
                    }
                },

                series: [{
                        name: 'Entry',
                        data: entryQty
                    },
                    {
                        name: 'Release',
                        data: releaseQty
                    },
                    {
                        name: 'Remain',
                        data: remainQty
                    }
                ],

                xaxis: {
                    categories: chartLabels,

                    title: {
                        text: 'Month'
                    }
                },

                yaxis: {
                    title: {
                        text: 'Quantity (Liter)'
                    },

                    labels: {
                        formatter: function(value) {
                            return Number(value).toLocaleString();
                        }
                    }
                },

                stroke: {
                    curve: 'smooth',
                    width: 3
                },

                markers: {
                    size: 5
                },

                tooltip: {
                    shared: true,
                    intersect: false,

                    y: {
                        formatter: function(value) {
                            return Number(value).toLocaleString() + ' លីត្រ';
                        }
                    }
                },

                legend: {
                    position: 'top',
                    horizontalAlign: 'center'
                },

                grid: {
                    strokeDashArray: 4
                },

                noData: {
                    text: 'មិនមានទិន្នន័យ'
                }
            };


            const fuelChart = new ApexCharts(
                chartElement,
                options
            );

            fuelChart.render();

        });
    </script>

    {{-- Mission Export ID History --}}

    <script>
        $(document).on('click', '.btn-export-again', function() {

            const paidAt = $(this).attr('data-paid-at');
            const $button = $(this);

            $button.prop('disabled', true);

            $.ajax({
                url: @json(route('dashboard.exportIds')),
                type: 'GET',
                dataType: 'json',
                data: {
                    paid_at: paidAt,
                    year: $('#year').val()
                },

                success: function(response) {

                    if (!response.success || !response.mission_ids.length) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'No data found',
                            text: 'No missions found for this payment round.'
                        });
                        return;
                    }

                    // Pass the required params
                    const exportUrl = new URL(
                        @json(route('dashboard.export', ['params' => '__YEAR__'])).replace('__YEAR__', $('#year').val()),
                        window.location.origin
                    );

                    response.mission_ids.forEach(function(id) {
                        exportUrl.searchParams.append('cboId[]', id);
                    });

                    window.location.href = exportUrl.toString();
                },

                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Export failed',
                        text: xhr.responseJSON?.message || 'Something went wrong.'
                    });
                },

                complete: function() {
                    $button.prop('disabled', false);
                }
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const banks = @json($banks);
        const allocation = @json($allocation);
        const trend = @json($trend);
        const colors = ['#1d7ff0', '#2f9e6e', '#f7931e', '#7656c9', '#18bcd4'];
        const money = v => 'រៀល ' + v.toLocaleString('en-US');
        const draw = (id, type, data, options = {}) => new Chart(document.getElementById(id), {
            type,
            data,
            options: {
                maintainAspectRatio: false,
                ...options
            }
        });

        draw('bankChart', 'bar', {
            labels: Object.keys(banks),
            datasets: [{
                label: 'Total Revenue',
                data: Object.values(banks).map(Number),
                backgroundColor: [
                    '#0664c4',
                    '#1d7ff0',
                    '#2f9e6e',
                    '#f7931e',
                    '#7656c9',
                    '#18bcd4'
                ],
                borderRadius: 5,
                barThickness: 'flex',
                maxBarThickness: 45
            }]
        }, {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: c => `សរុប: ${money(c.raw)}`
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: v => '' + (v / 1000000).toLocaleString('en-US') + ' លានរៀល'
                    }
                }
            }
        });

        draw('allocationChart', 'doughnut', {
            labels: Object.entries(allocation).map(([k, v]) => `${k}  ${money(v)}`),
            datasets: [{
                data: Object.values(allocation),
                backgroundColor: colors
            }]
        }, {
            cutout: '55%',
            plugins: {
                legend: {
                    position: 'right'
                }
            }
        });

        draw('trendChart', 'line', {
            labels: trend.labels,
            datasets: ['Total Revenue', 'Ministry', 'Province'].map((name, i) => ({
                label: name,
                data: trend[name],
                borderColor: colors[i],
                backgroundColor: colors[i],
                tension: 0.3,
                pointRadius: 5
            }))
        }, {
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: v => '$' + v + 'M'
                    }
                }
            }
        });
    </script>
@endsection
