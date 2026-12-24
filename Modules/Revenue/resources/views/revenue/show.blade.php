@extends('layouts.master')

@section('content')
    <div class="container-fluid">

        {{-- Page Header --}}
        <div class="row mb-3">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">{{ __('menus.revenue.report.details') }}</h5>
                        <p class="text-muted mb-0">
                            {{-- {{ $ministry->name ?? '' }} --}}
                        </p>
                    </div>

                    <a href="{{ url()->previous() }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back"></i> {{ __('buttons.back') }}
                    </a>
                </div>
            </div>
        </div>

        {{-- Report Information --}}
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">{{ __('menus.report.information') }}</h5>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="fw-bold">{{ __('labels.department') }}</label>
                        <div class="mt-1">
                            {{ __('labels.mlvt') }}
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="fw-bold">{{ __('label.system') }}</label>
                        <div class="text-muted">
                            {{ $store->system_name }}
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="fw-bold">{{ __('labels.bank.name') }}</label>
                        <div class="text-muted">
                            {{ $store->bank_code }}
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="fw-bold">{{ __('labels.report') }}</label>
                        <div class="text-muted">{{ $store->report_name ?? '-' }}</div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="fw-bold">{{ __('labels.date') }}</label>
                        <div class="text-muted">
                            {{ $store->report_date ? \Carbon\Carbon::parse($store->report_date)->format('d-m-Y') : '-' }}
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="fw-bold">{{ __('labels.total.service') }}</label>
                        <div class="text-muted">{{ $settlementItems->count() }} </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Summary --}}
        <div class="row mb-3">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-1">{{ __('labels.total.service') }}</p>
                        <h4>{{ number_format($settlementItems->count()) }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-1">{{ __('labels.total.quantity') }}</p>
                        <h4>
                            ចំនួន {{ number_format($settlementItems->sum('unit_qty'), 0) }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-1">{{ __('labels.total.revenue') }}</p>
                        <h4 class="text-success">
                            {{ number_format($totalAmount, 0) }} រៀល
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- Settlement Items Table --}}
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Settlement Items</h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th class="text-center" width="60"> {{ __('tables.th.no') }} </th>
                                <th class="text-center" width="60"> {{ __('tables.th.no') }} FWCMS </th>
                                <th>{{ __('tables.th.department') }}</th>
                                <th>{{ __('tables.th.service.code') }}</th>
                                <th width="300">{{ __('tables.th.service.name') }}</th>
                                <th>{{ __('tables.th.service.fee') }}</th>
                                <th>{{ __('tables.th.service.quantity') }}</th>
                                <th>{{ __('tables.th.service.total') }}</th>
                                <th>{{ __('tables.th.national') }}</th>
                                <th>{{ __('tables.th.mlvt') }}</th>
                                <th>{{ __('tables.th.pfm') }}</th>
                                <th>{{ __('tables.th.interior') }}</th>
                                <th>{{ __('tables.th.mef') }}</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($settlementItems as $index => $item)
                                <tr>
                                    <td class="text-center">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="text-center">
                                        {{ $item->seq_no }}
                                    </td>
                                    <td class="text-center">
                                        {{ $item->service_department }}
                                    </td>
                                    <td>
                                        {{ $item->service_code }}
                                    </td>

                                    <td>
                                        {{ $item->service_name }}
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($item->service_fee, 2) }}
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($item->unit_qty, 2) }}
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($item->service_fee * $item->unit_qty, 2) }}
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($item->alloc_national, 2) }}
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($item->alloc_mlvt, 2) }}
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($item->alloc_pfm, 2) }}
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($item->alloc_interior, 2) }}
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($item->alloc_mef, 2) }}
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        No settlement items found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        {{-- @if ($settlementItems->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="4" class="text-end">
                                        {{ __('tables.th.grand.total') }}
                                    </th>

                                    <th class="text-end">
                                        {{ number_format($settlementItems->sum('unit_qty'), 2) }}
                                    </th>

                                    <th class="text-end text-success">
                                        {{ number_format($totalAmount, 2) }}
                                    </th>
                                </tr>
                            </tfoot>
                        @endif --}}

                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection
