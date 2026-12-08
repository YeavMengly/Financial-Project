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
     <link href="{{ asset('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}"
         rel="stylesheet" type="text/css" />
     <link rel="stylesheet"
         href="{{ asset('https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css') }}" />
 @endsection

 @section('content')
     <!-- start page title -->
     <div class="row">
         <div class="col-12">
             <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                 <h4 class="mb-sm-0 font-size-18">{{ __('menus.dashboard') }}</h4>
                 <div class="page-title-right">
                     <ol class="breadcrumb m-0">
                         <li class="breadcrumb-item"><a href="javascript: void(0);">{{ __('menus.dashboard.second') }}</a>
                         </li>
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
                                         {{ (string) $year === (string) $item->year ? 'selected' : '' }}>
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
                                                 {{ number_format($exportLogs->sum('total_amount'), 2) }} <span>រៀល</span>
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

     {{-- Search Auth Sticky --}}
     <script>
         document.addEventListener('DOMContentLoaded', function() {
             const year = document.getElementById('year');
             const cboTodo = document.getElementById('cboTodo');

             const form = document.getElementById('filter');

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


     <script>
         $(document).on('click', '.btn-export-again', function() {

             const paidAt = $(this).attr('data-paid-at');
             const $button = $(this);

             $button.prop('disabled', true);

             $.ajax({
                 url: @json(route('dashboardMission.exportIds')),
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
                         @json(route('dashboardMission.export', ['params' => '__YEAR__'])).replace('__YEAR__', $('#year').val()),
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
 @endsection
