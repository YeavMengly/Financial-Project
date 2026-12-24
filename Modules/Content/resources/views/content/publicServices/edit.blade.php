@extends('layouts.master')
@section('css')
    <link href="{{ asset('assets/libs/summernote/summernote.min.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">{{ __('menus.public.service') }}</h4>

                <div class="page-title-right">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">{{ __('menus.public.service') }}</a>
                            </li>
                            <li class="breadcrumb-item active">{{ __('buttons.edit') }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-3"></div>
        <div class="col-6">
            <div class="card">
                <div class="card-body">
                    <form id="pristine-valid-example" novalidate method="POST"
                        action="{{ route('publicServices.update', $params) }}" autocomplete="off"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="row">

                            <div class="col-lg-6 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cboCate" class="form-label font-size-13 text-muted">
                                        {{ __('forms.public.service.agency') }}
                                    </label>
                                    <select class="form-select" id="cboCate" name="cboCate" required>
                                        <option value="">{{ __('forms.search...') }}</option>

                                        @foreach ($publicServiceCategory as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('cboCate', $publicService->categories_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->code . ' - ' . $category->service_cate_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('cboCate')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label font-size-13 text-muted d-block">
                                        {{ __('forms.public.service.agency') }}
                                        <span class="text-danger">*</span>
                                    </label>

                                    @php
                                        $systems = [
                                            '1' => 'LACMS',
                                            '2' => 'FWCMS',
                                            '3' => 'CamDX',
                                            '4' => 'ប្រមូលផ្ទាល់',
                                        ];
                                        $selectedSystem = old('cboSystemName', $publicService->system_name);
                                    @endphp

                                    <div id="systemNameGroup" class="d-flex flex-wrap gap-3">
                                        @foreach ($systems as $value => $label)
                                            <div class="form-check">
                                                <input class="form-check-input system-name-radio" type="radio"
                                                    name="cboSystemName" id="system_{{ strtolower($value) }}"
                                                    value="{{ $value }}"
                                                    {{ $selectedSystem === $value ? 'checked' : '' }} required
                                                    data-pristine-required-message="{{ __('messages.required') }}">
                                                <label class="form-check-label" for="system_{{ strtolower($value) }}">
                                                    {{ $label }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>

                                    @error('cboSystemName')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>{{ __('forms.service.code') }}</label>
                                    <input type="text" class="form-control" name="service_code"
                                        value="{{ old('service_code', $publicService->service_code) }}" required />
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="cboAccountSub" class="form-label font-size-13 text-muted">
                                        {{ __('forms.sub.account') }}
                                    </label>
                                    <select class="form-select" id="cboAccountSub" name="cboAccountSub" required
                                        data-pristine-required-message="{{ __('messages.required') }}">

                                        <option value="">{{ __('forms.search...') }}</option>

                                        @foreach ($accountSub as $item)
                                            <option value="{{ $item->no }}"
                                                {{ old('cboAccountSub', $publicService->account_sub_id) == $item->no ? 'selected' : '' }}>
                                                {{ $item->no . ' - ' . $item->name }}
                                            </option>
                                        @endforeach

                                    </select>
                                    @error('cboAccountSub')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label>{{ __('forms.service.name') }}</label>
                                    <textarea id="vDescription" rows="5" class="form-control" name="service_name">{{ old('service_name', $publicService->service_name) }}</textarea>
                                    @error('service_name')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>{{ __('forms.service.price') }}</label>
                                    <input type="text" class="form-control" name="service_price"
                                        value="{{ old('service_price', $publicService->service_price) }}" required />
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>{{ __('forms.max.service.time') }}</label>
                                    <input type="text" class="form-control" name="max_service_time"
                                        value="{{ old('max_service_time', $publicService->max_service_time) }}" required />
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>{{ __('forms.expired_as_month') }}</label>
                                    <input type="number" class="form-control" name="expired_as_month" min="0"
                                        value="{{ old('expired_as_month', $publicService->expired_as_month) }}" required
                                        data-pristine-required-message="{{ __('messages.required') }}" />
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>{{ __('forms.expired') }}</label>
                                    <input type="text" class="form-control" name="expired"
                                        value="{{ old('expired', $publicService->expired) }}" required />
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body">

                                            <h5 class="mb-0">
                                                ការបែងចែកចំណូលតាមភាគរយ (%)
                                            </h5>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>{{ __('forms.percentage.national') }}</label>
                                    <input type="text" class="form-control" name="percentage_national"
                                        value="{{ old('percentage_national', $publicService->percentage_national) }}"
                                        min="0" required />
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>{{ __('forms.percentage.mlvt') }}</label>
                                    <input type="text" class="form-control" name="percentage_mlvt"
                                        value="{{ old('percentage_mlvt', $publicService->percentage_mlvt) }}"
                                        min="0" required />
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>{{ __('forms.percentage.pfm') }}</label>
                                    <input type="text" class="form-control" name="percentage_pfm"
                                        value="{{ old('percentage_pfm', $publicService->percentage_pfm) }}"
                                        min="0" required />
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>{{ __('forms.percentage.interior') }}</label>
                                    <input type="text" class="form-control" name="percentage_interior"
                                        value="{{ old('percentage_interior', $publicService->percentage_interior) }}"
                                        min="0" required />
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>{{ __('forms.percentage.mef') }}</label>
                                    <input type="text" class="form-control" name="percentage_mef"
                                        value="{{ old('percentage_mef', $publicService->percentage_mef) }}"
                                        min="0" required />
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" id="btnSave" name="submit" value="save"
                                    class="btn btn-primary">
                                    {{ __('buttons.save') }}
                                </button>
                                <a class="btn btn-dark"
                                    href="{{ route('publicServices.index') }}">{{ __('buttons.back') }}</a>

                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
        <div class="col-3"></div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets/libs/pristinejs/pristine.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/form-validations.init.js') }}"></script>
    <script src="{{ asset('assets/libs/summernote/summernote.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#vDescription').summernote({
                height: 150,
                styleWithCSS: true,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['color', ['color']]
                ],
                callbacks: {
                    onPaste: function(e) {
                        // Preserve pasted text spacing and line breaks
                        const clipboardData = (e.originalEvent || e).clipboardData;
                        if (!clipboardData) return;

                        const text = clipboardData.getData('text/plain');

                        if (text) {
                            e.preventDefault();

                            document.execCommand(
                                'insertHTML',
                                false,
                                $('<div>').text(text).html()
                                .replace(/\r\n|\r|\n/g, '<br>')
                                .replace(/ {2,}/g, function(spaces) {
                                    return '&nbsp;'.repeat(spaces.length);
                                })
                            );
                        }
                    }
                }
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const element = document.getElementById('cboCate');
            const choices = new Choices(element, {
                searchEnabled: true,
                itemSelectText: '',
                placeholder: true,
                placeholderValue: 'ស្វែងរក...',
                shouldSort: false
            });
        });
    </script>
    <script>
        function validateSystemName() {
            const selected = $('input[name="system_name"]:checked').length > 0;
            $('#systemNameError').toggleClass('d-none', selected);
            return selected;
        }

        $(document).on('change', 'input[name="system_name"]', validateSystemName);

        // Replace #formEditPublicService with your edit form's id
        $('#formEditPublicService').on('submit', function(e) {
            if (!validateSystemName()) {
                e.preventDefault();
                e.stopImmediatePropagation();
                $('#systemNameGroup')[0].scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
        });

        // Hide the error on load if a saved value is already selected
        $(function() {
            validateSystemName();
        });
    </script>
@endsection
