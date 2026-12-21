@if (hasPermission('revenueSettlement.index') || hasPermission('revenueSettlement.show'))

    <div class="dropdown">

        <button class="btn btn-link font-size-16 shadow-none py-0 text-muted dropdown-toggle" type="button"
            data-bs-toggle="dropdown" aria-expanded="false">

            <i class="bx bx-dots-horizontal-rounded"></i>

        </button>

        <ul class="dropdown-menu dropdown-menu-end">

            @if (hasPermission('revenueSettlement.show'))
                <li>

                    <a href="{{ route('revenueSettlement.show', [
                        'params' => encode_params($module->ministry_id),
                        'id' => encode_params($module->id),
                    ]) }}"
                        class="dropdown-item">

                        <i class="bx bx-show"></i>
                        {{ __('buttons.show') }}

                    </a>
                </li>
            @endif

        </ul>

    </div>

@endif
