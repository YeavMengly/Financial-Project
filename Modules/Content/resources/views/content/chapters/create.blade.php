@extends('layouts.master')
@section('content')
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">{{ __('menus.content.chapters') }}</h4>

                <div class="page-title-right">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a
                                    href="javascript: void(0);"><span>{{ __('menus.content') }}</span></a>
                            </li>
                            <li class="breadcrumb-item"><a href="javascript: void(0);"><span>{{ $module->year }}</span></a>
                            </li>
                            <li class="breadcrumb-item"><a
                                    href="javascript: void(0);">{{ __('menus.content.chapters') }}</a></li>
                            <li class="breadcrumb-item active">{{ __('buttons.create') }}</li>
                        </ol>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-3"></div>
        <div class="col-6">
            <div class="card">
                <div class="card-body">
                    <form id="pristine-valid-example" novalidate method="POST"
                        action="{{ route('chapters.store', $params) }}" autocomplete="off">
                        @csrf
                        <input type="hidden" />
                        <div class="row">

                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label>{{ __('forms.chapter') }}</label>
                                    <input required data-pristine-required-message="{{ __('messages.required') }}"
                                        type="text" class="form-control" name="no" tabindex="2" />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label>{{ __('forms.name') }}</label>
                                    <input required data-pristine-required-message="{{ __('messages.required') }}"
                                        type="text" class="form-control" name="name" tabindex="3" />
                                    @error('name')
                                        <div class="pristine-error text-help">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label for="cboType" class="form-label font-size-13 text-muted">
                                        {{ __('forms.type') }}
                                    </label>

                                    <select class="form-control" name="cboType" required
                                        data-pristine-required-message="{{ __('messages.required') }}">
                                        <option value="">{{ __('forms.search...') }}</option>

                                        @foreach ($type as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->number_type }} - {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label>ប្រភេទផ្សេងៗ</label>

                                    @php
                                        $selectedTypes = old('subType', []);
                                    @endphp

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="subType[]" value="ចំណាយចរន្ត"
                                            id="type1" {{ in_array('ចំណាយចរន្ត', $selectedTypes) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="type1">
                                            ចំណាយចរន្ត
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="subType[]"
                                            value="មូលនិធិទ្រទ្រង់ថវិកា" id="type2"
                                            {{ in_array('មូលនិធិទ្រទ្រង់ថវិកា', $selectedTypes) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="type2">
                                            មូលនិធិទ្រទ្រង់ថវិកា
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="subType[]" value="បដិភាគ"
                                            id="type3" {{ in_array('បដិភាគ', $selectedTypes) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="type3">
                                            បដិភាគ
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="subType[]"
                                            value="គម្រោងវិនិយោគផ្ទាល់" id="type4"
                                            {{ in_array('គម្រោងវិនិយោគផ្ទាល់', $selectedTypes) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="type4">
                                            គម្រោងវិនិយោគផ្ទាល់
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="subType[]"
                                            value="ចំណូលមិនមែនសារពើពន្ធ" id="type5"
                                            {{ in_array('ចំណូលមិនមែនសារពើពន្ធ', $selectedTypes) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="type5">
                                            ចំណូលមិនមែនសារពើពន្ធ
                                        </label>
                                    </div>

                                    @error('subType')
                                        <div class="pristine-error text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <button class="btn btn-primary" type="submit" name="submit"
                                    value="save">{{ __('buttons.save') }}</button>
                                <a class="btn btn-dark"
                                    href="{{ route('chapters.index', $params) }}">{{ __('buttons.back') }}</a>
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
@endsection
