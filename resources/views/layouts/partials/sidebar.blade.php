<div class="vertical-menu">
    <div data-simplebar class="h-100">
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">

                {{-- Dashboard --}}
                <li class="{{ Request::routeIs('dashboard.*') ? 'mm-active' : '' }}">
                    <a href="{{ route('dashboard.index') }}"
                        class="{{ Request::routeIs('dashboard.*') ? 'active' : '' }}">
                        <i data-feather="home"></i>
                        <span data-key="t-dashboard">{{ __('menus.dashboard') }}</span>
                    </a>
                </li>

                {{-- ========== Credit ========== --}}
                <li class="menu-title" data-key="t-inventory">{{ __('menus.not.inventory') }}</li>

                @if (hasPermission('beginVoucher.index'))

                    @php
                        $credit =
                            Request::routeIs('initialBudgetVoucher.*') ||
                            Request::routeIs('beginVoucher.*') ||
                            Request::routeIs('voucherLoan.*') ||
                            Request::routeIs('voucher.*');
                    @endphp

                    <li class="{{ $credit ? 'mm-active' : '' }}">
                        <a href="javascript: void(0);" class="has-arrow">
                            <i data-feather="sliders"></i>
                            <span data-key="t-credit">{{ __('menus.credit') }}</span>
                        </a>

                        <ul class="sub-menu {{ $credit ? 'mm-show' : '' }}"
                            aria-expanded="{{ $credit ? 'true' : 'false' }}">

                            @if (hasPermission('beginVoucher.index'))
                                <li>
                                    <a href="{{ route('initialBudgetVoucher.index') }}"
                                        class="{{ Request::routeIs('initialBudgetVoucher.*') ? 'active' : '' }}">
                                        <i data-feather="book"></i>
                                        <span data-key="t-credit">{{ __('menus.credit') }}</span>
                                    </a>
                                </li>
                            @endif

                            @if (hasPermission('voucher.index'))
                                <li>
                                    <a href="{{ route('voucherLoan.index') }}"
                                        class="{{ Request::routeIs('voucherLoan.*') ? 'active' : '' }}">
                                        <i data-feather="pie-chart"></i>
                                        <span data-key="t-budget.control.voucherLoan">
                                            {{ __('menus.budget.control') }}
                                        </span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if (hasPermission('budgetVoucher.index') || hasPermission('budgetVoucher.index'))
                    {{-- ========== Budget Plan ========== --}}
                    @php
                        $budgetPlanActive =
                            Request::routeIs('initialVoucher.*') ||
                            Request::routeIs('initialMandate.*') ||
                            Request::routeIs('budgetVoucher.*') ||
                            Request::routeIs('budgetMandate.*') ||
                            Request::routeIs('initialRevenue.*') ||
                            Request::routeIs('initialBonus.*') ||
                            Request::routeIs('duelEntry.*') ||
                            Request::routeIs('duelRelease.*');
                        $budgetPlan = Request::routeIs([
                            'initialVoucher.*',
                            'initialMandate.*',
                            'budgetVoucher.*',
                            'budgetMandate.*',
                        ]);
                        $revenue = Request::routeIs([
                            'initialRevenue.*',
                            'initialBonus.*',
                            'duelEntry.*',
                            'duelRelease.*',
                        ]);
                    @endphp

                    <li class="{{ $budgetPlanActive ? 'mm-active' : '' }}">
                        <a href="javascript: void(0);" class="has-arrow">
                            <i data-feather="sliders"></i>
                            <span data-key="t-budget-plan">{{ __('menus.budget.plan') }}</span>
                        </a>

                        <ul class="sub-menu {{ $budgetPlanActive ? 'mm-show' : '' }}"
                            aria-expanded="{{ $budgetPlanActive ? 'true' : 'false' }}">
                            @if (hasPermission('budgetVoucher.index') || hasPermission('budgetMandate.index'))
                                <li class="{{ $budgetPlan ? 'mm-active' : '' }}">
                                    <a href="javascript: void(0);" class="has-arrow">
                                        <i data-feather="file-text"></i>
                                        <span data-key="t-duel">ចំណាយ</span>
                                    </a>
                                    <ul class="sub-menu {{ $budgetPlan ? 'mm-show' : '' }}"
                                        aria-expanded="{{ $budgetPlan ? 'true' : 'false' }}">

                                        @if (hasPermission('budgetVoucher.index'))
                                            <li>
                                                <a href="{{ route('initialVoucher.index') }}"
                                                    class="{{ Request::routeIs('initialVoucher.*') ? 'active' : '' }}">
                                                    <i data-feather="file-plus"></i>
                                                    <span
                                                        data-key="t-budget-control-voucher">{{ __('menus.budget.control.voucher') }}</span>
                                                </a>
                                            </li>
                                        @endif

                                        @if (hasPermission('budgetMandate.index'))
                                            <li>
                                                <a href="{{ route('initialMandate.index') }}"
                                                    class="{{ Request::routeIs('initialMandate.*') ? 'active' : '' }}">
                                                    <i data-feather="file-plus"></i>
                                                    <span
                                                        data-key="t-budget-control-mandate">{{ __('menus.budget.control.mandate') }}</span>
                                                </a>
                                            </li>
                                        @endif
                                    </ul>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif

                {{-- </li> --}}
                {{-- Reneue --}}
                @if (hasPermission('revenueSettlement.index'))
                    <li>
                        <a href="{{ route('initialRevenue.index') }}"
                            class="{{ Request::routeIs('revenueSettlement.*') ? 'active' : '' }}">
                            <i data-feather="sliders"></i>
                            <span data-key="t-duel-entry">{{ __('menus.revenue') }}</span>
                        </a>
                    </li>
                @endif
                {{-- ========== Missions ========== --}}
                @php
                    $missionActive = Request::routeIs('initialMission.*') || Request::routeIs('missions.*');
                @endphp

                @if (hasPermission('missions.index'))
                    <li>
                        <a href="{{ route('initialMission.index') }}"
                            class="{{ Request::routeIs('initialMission.*') ? 'active' : '' }}">
                            <i data-feather="navigation"></i>

                            <span data-key="t-missions">
                                {{ __('menus.missions') }}
                            </span>
                        </a>
                    </li>
                @endif

                @if (hasPermission('project.index'))
                    {{-- Material --}}
                    <li class="menu-title" data-key="t-inventory">{{ __('menus.material') }}</li>


                    {{-- ========== Inventory Item ========== --}}
                    @php
                        $duelActive = Request::routeIs([
                            'initialDuelEntry.*',
                            'initialDuelRelease.*',
                            'duelEntry.*',
                            'duelRelease.*',
                        ]);

                        $materialActive = Request::routeIs([
                            'initialMaterialEntry.*',
                            'initialMaterialRelease.*',
                            'materialEntry.*',
                            'materialRelease.*',
                        ]);

                        $inventoryItemActive = $duelActive || $materialActive;
                    @endphp

                    <li class="{{ $inventoryItemActive ? 'mm-active' : '' }}">
                        <a href="javascript: void(0);" class="has-arrow">
                            <i data-feather="archive"></i>
                            <span data-key="t-inventory-item">{{ __('menus.inventory_item') }}</span>
                        </a>

                        <ul class="sub-menu {{ $inventoryItemActive ? 'mm-show' : '' }}"
                            aria-expanded="{{ $inventoryItemActive ? 'true' : 'false' }}">

                            @if (hasPermission('project.index'))
                                <li>
                                    <a href="{{ route('initialProject.index') }}"
                                        class="{{ Request::routeIs('initialProject.*') ? 'active' : '' }}">
                                        <i data-feather="crosshair"></i>
                                        <span data-key="t-project">{{ __('menus.project') }}</span>
                                    </a>
                                </li>
                            @endif


                            {{-- ---------- Duel Submenu ---------- --}}
                            @if (hasPermission('duelEntry.index') || hasPermission('duelRelease.index'))
                                <li class="{{ $duelActive ? 'mm-active' : '' }}">
                                    <a href="javascript: void(0);" class="has-arrow">
                                        <i data-feather="file-text"></i>
                                        <span data-key="t-duel">{{ __('menus.duel') }}</span>
                                    </a>
                                    <ul class="sub-menu {{ $duelActive ? 'mm-show' : '' }}"
                                        aria-expanded="{{ $duelActive ? 'true' : 'false' }}">

                                        @if (hasPermission('duelEntry.index'))
                                            <li>
                                                <a href="{{ route('initialDuelEntry.index') }}"
                                                    class="{{ Request::routeIs('initialDuelEntry.*') ? 'active' : '' }}">
                                                    <i data-feather="crosshair"></i>
                                                    <span data-key="t-duel-entry">{{ __('menus.duel.entry') }}</span>
                                                </a>
                                            </li>
                                        @endif

                                        @if (hasPermission('duelRelease.index'))
                                            <li>
                                                <a href="{{ route('initialDuelRelease.index') }}"
                                                    class="{{ Request::routeIs('initialDuelRelease.*') ? 'active' : '' }}">
                                                    <i data-feather="package"></i>
                                                    <span
                                                        data-key="t-duel-release">{{ __('menus.duel.release') }}</span>
                                                </a>
                                            </li>
                                        @endif
                                    </ul>
                                </li>
                            @endif

                            {{-- ---------- Material Submenu ---------- --}}
                            @if (hasPermission('materialEntry.index') || hasPermission('materialRelease.index'))
                                <li class="{{ $materialActive ? 'mm-active' : '' }}">
                                    <a href="javascript: void(0);" class="has-arrow">
                                        <i data-feather="file-text"></i>
                                        <span data-key="t-material">{{ __('menus.material') }}</span>
                                    </a>
                                    <ul class="sub-menu {{ $materialActive ? 'mm-show' : '' }}"
                                        aria-expanded="{{ $materialActive ? 'true' : 'false' }}">

                                        @if (hasPermission('materialEntry.index'))
                                            <li>
                                                <a href="{{ route('initialMaterialEntry.index') }}"
                                                    class="{{ Request::routeIs('initialMaterialEntry.*') ? 'active' : '' }}">
                                                    <i data-feather="git-merge"></i>
                                                    <span
                                                        data-key="t-material-entry">{{ __('menus.material.entry') }}</span>
                                                </a>
                                            </li>
                                        @endif

                                        @if (hasPermission('materialRelease.index'))
                                            <li>
                                                <a href="{{ route('initialMaterialRelease.index') }}"
                                                    class="{{ Request::routeIs('initialMaterialRelease.*') ? 'active' : '' }}">
                                                    <i data-feather="package"></i>
                                                    <span
                                                        data-key="t-material-release">{{ __('menus.material.release') }}</span>
                                                </a>
                                            </li>
                                        @endif
                                    </ul>
                                </li>
                            @endif

                        </ul>
                    </li>

                @endif


                @if (hasPermission('water.index'))
                    {{-- invoice --}}
                    <li class="menu-title" data-key="t-invoice">{{ __('menus.invoice') }}</li>


                    {{-- ========== Water ========== --}}
                    @php
                        $waterActive =
                            Request::routeIs('initialWater.*') ||
                            Request::routeIs('initialWaterEntity.*') ||
                            Request::routeIs('water.*') ||
                            Request::routeIs('waterEntity.*');
                    @endphp
                    <li class="{{ $waterActive ? 'mm-active' : '' }}">
                        <a href="javascript: void(0);" class="has-arrow">
                            <i data-feather="file-text"></i>
                            <span data-key="t-inventory">{{ __('menus.water') }}</span>
                        </a>
                        <ul class="sub-menu {{ $waterActive ? 'mm-show' : '' }}"
                            aria-expanded="{{ $waterActive ? 'true' : 'false' }}">

                            @if (hasPermission('water.index'))
                                <li>
                                    <a href="{{ route('initialWater.index') }}"
                                        class="{{ Request::routeIs('initialWater.*') ? 'active' : '' }}">
                                        <i data-feather="git-merge"></i>
                                        <span data-key="t-water">{{ __('menus.water.entry') }}</span>
                                    </a>
                                </li>
                            @endif

                            @if (hasPermission('waterEntity.index'))
                                <li>
                                    <a href="{{ route('initialWaterEntity.index') }}"
                                        class="{{ Request::routeIs('initialWaterEntity.*') ? 'active' : '' }}">
                                        <i data-feather="package"></i>
                                        <span data-key="t-water">{{ __('menus.water.entity') }}</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif
                {{-- ========== Electric ========== --}}

                @if (hasPermission('electric.index'))
                    @php
                        $electricActive =
                            Request::routeIs('initialElectric.*') ||
                            Request::routeIs('initialElectricEntity.*') ||
                            Request::routeIs('electric.*') ||
                            Request::routeIs('electricEntity.*');
                    @endphp
                    <li class="{{ $electricActive ? 'mm-active' : '' }}">
                        <a href="javascript: void(0);" class="has-arrow">
                            <i data-feather="file-text"></i>
                            <span data-key="t-inventory">{{ __('menus.electric') }}</span>
                        </a>

                        <ul class="sub-menu {{ $electricActive ? 'mm-show' : '' }}"
                            aria-expanded="{{ $electricActive ? 'true' : 'false' }}">

                            @if (hasPermission('electric.index'))
                                <li>
                                    <a href="{{ route('initialElectric.index') }}"
                                        class="{{ Request::routeIs('initialElectric.*') ? 'active' : '' }}">
                                        <i data-feather="git-merge"></i>
                                        <span>{{ __('menus.electric.entry') }}</span>
                                    </a>
                                </li>
                            @endif

                            @if (hasPermission('electricEntity.index'))
                                <li>
                                    <a href="{{ route('initialElectricEntity.index') }}"
                                        class="{{ Request::routeIs('initialElectricEntity.*') ? 'active' : '' }}">
                                        <i data-feather="zap"></i>
                                        <span>{{ __('menus.electric.entity') }}</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif

                {{-- ========== Reports ========== --}}
                <li class="menu-title" data-key="t-reports">{{ __('menus.reports') }}</li>
                {{-- @if (hasPermission('budgetVoucher.index') || hasPermission('budgetMandate.index')) --}}

                {{-- ========== Setting ========== --}}
                @if (hasPermission('beginVoucher.index') || hasPermission('budgetVoucher.index'))
                    <li
                        class="{{ Request::routeIs('cost.implement.*') || Request::routeIs('states.assets.vehicles.*') ? 'mm-active' : '' }}">
                        <a href="javascript:void(0);" class="has-arrow">
                            <i data-feather="folder"></i>
                            <span>{{ __('menus.reports') }}</span>
                        </a>

                        <ul class="sub-menu"
                            aria-expanded="{{ Request::routeIs('cost.implement.*') || Request::routeIs('states.assets.vehicles.*') ? 'true' : 'false' }}">

                            <li>
                                <a href="{{ route('cost.implement.agency.index') }}"
                                    class="{{ Request::routeIs('cost.implement.agency.*') ? 'active' : '' }}">
                                    <i data-feather="folder"></i>
                                    {{ __('menus.cost.implement.agency') }}
                                </a>
                            </li>

                            {{-- program --}}
                            <li
                                class="{{ Request::routeIs('cost.implement.*') || Request::routeIs('states.assets.vehicles.*') ? 'mm-active' : '' }}">
                                <a href="javascript:void(0);" class="has-arrow">
                                    <i data-feather="folder"></i>
                                    <span> {{ __('menus.cost.implement.program') }}</span>
                                </a>

                                <ul class="sub-menu"
                                    aria-expanded="{{ Request::routeIs('cost.implement.*') || Request::routeIs('states.assets.vehicles.*') ? 'true' : 'false' }}">

                                    <li>
                                        <a href="{{ route('cost.implement.program.index') }}"
                                            class="{{ Request::routeIs('cost.implement.program.*') ? 'active' : '' }}">
                                            <i data-feather="package"></i>
                                            {{ __('menus.expenditure.guarantee') }}
                                        </a>
                                    </li>

                                    <li>
                                        <a href="{{ route('cost.implement.programMandate.index') }}"
                                            class="{{ Request::routeIs('cost.implement.programMandate.*') ? 'active' : '' }}">
                                            <i data-feather="package"></i>
                                            {{ __('menus.payment') }}
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            {{-- chapter --}}
                            <li
                                class="{{ Request::routeIs('cost.implement.*') || Request::routeIs('states.assets.vehicles.*') ? 'mm-active' : '' }}">
                                <a href="javascript:void(0);" class="has-arrow">
                                    <i data-feather="folder"></i>
                                    <span> {{ __('menus.cost.implement.chapter') }}</span>
                                </a>

                                <ul class="sub-menu"
                                    aria-expanded="{{ Request::routeIs('cost.implement.*') || Request::routeIs('states.assets.vehicles.*') ? 'true' : 'false' }}">

                                    <li>
                                        <a href="{{ route('cost.implement.chapter.index') }}"
                                            class="{{ Request::routeIs('cost.implement.chapter.*') ? 'active' : '' }}">
                                            <i data-feather="package"></i>
                                            {{ __('menus.expenditure.guarantee') }}
                                        </a>
                                    </li>

                                    <li>
                                        <a href="{{ route('cost.implement.chapterMandate.index') }}"
                                            class="{{ Request::routeIs('cost.implement.chapterMandate.*') ? 'active' : '' }}">
                                            <i data-feather="package"></i>
                                            {{ __('menus.payment') }}
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <a href="{{ route('cost.implement.importants.index') }}"
                                    class="{{ Request::routeIs('cost.implement.importants.*') ? 'active' : '' }}">
                                    <i data-feather="folder"></i>
                                    {{ __('menus.cost.implement.importants') }}
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('states.assets.vehicles.index') }}"
                                    class="{{ Request::routeIs('states.assets.vehicles.*') ? 'active' : '' }}">
                                    <i data-feather="folder"></i>
                                    {{ __('menus.state.assets.vehicles') }}
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif
                {{-- @endif --}}

                {{-- Mission Reports --}}
                @if (hasPermission('missions.index'))
                    <li>
                        <a href="{{ route('mission.reports.index') }}"
                            class="{{ Request::routeIs('mission.reports.*') ? 'active' : '' }}">
                            <i data-feather="folder"></i>
                            {{ __('menus.national.level') }}
                        </a>
                    </li>
                @endif

                @if (hasPermission('revenueSettlement.index'))
                    <li>
                        <a href="{{ route('revenueReport.index') }}"
                            class="{{ Request::routeIs('revenueReport.*') ? 'active' : '' }}">
                            <i data-feather="folder"></i>
                            {{-- {{ __('menus.revenue.public.service.report') }} --}}
                            ប្រាក់រង្វាន់លើកទឹកចិត្ត
                        </a>
                    </li>
                @endif

                {{-- <h4 class="mb-sm-0 font-size-18"> តារាងគណនាប្រាក់រង្វាន់លើកទឹកចិត្តប្រចាំខែ </h4>
 <h4 class="mb-sm-0 font-size-18"> តារាងប្រព័ន្ធស្វ័យប្រវត្តិកម្មប្រចាំខែ </h4>
 <h4 class="mb-sm-0 font-size-18"> តារាងតាមដានការបង់ចំណូលប្រចាំខែ </h4>
 <h4 class="mb-sm-0 font-size-18"> ចំណូលពីការផ្ដល់សេវាសាធារណៈ និងពិន័យ</h4> --}}

                {{-- ========== Setting ========== --}}
                <li class="menu-title" data-key="t-setting">{{ __('menus.setting') }}</li>

                @if (hasPermission('publicServices.index'))
                    <li>
                        <a href="{{ route('publicServices.index') }}"
                            class="{{ Request::routeIs('publicServices.*') ? 'active' : '' }}">
                            <i data-feather="layers"></i>
                            {{ __('menus.content.public.service') }}
                        </a>
                    </li>
                @endif

                @if (hasPermission('agencyAllocation.index'))
                    <li>
                        <a href="{{ route('agencyAllocation.index') }}"
                            class="{{ Request::routeIs('agencyAllocation.*') ? 'active' : '' }}">
                            <i data-feather="layers"></i>
                            {{ __('menus.content.agency.service') }}
                        </a>
                    </li>
                @endif

                @if (hasPermission('ministries.index') ||
                        hasPermission('chapters.index') ||
                        hasPermission('program.index') ||
                        hasPermission('agency.index') ||
                        hasPermission('expenseType.index') ||
                        hasPermission('employees.index'))
                    <li
                        class="{{ Request::routeIs('ministries.*') ||
                        Request::routeIs('initialChapter.*') ||
                        Request::routeIs('initialProgram.*') ||
                        Request::routeIs('initialAgency.*') ||
                        Request::routeIs('expenseType.*') ||
                        Request::routeIs('employees.*')
                            ? 'mm-active'
                            : '' }}">

                        <a href="javascript:void(0);" class="has-arrow">
                            <i data-feather="book-open"></i>
                            <span>{{ __('menus.content') }}</span>
                        </a>

                        <ul class="sub-menu"
                            aria-expanded="{{ Request::routeIs('ministries.*') ||
                            Request::routeIs('initialChapter.*') ||
                            Request::routeIs('initialProgram.*') ||
                            Request::routeIs('initialAgency.*') ||
                            Request::routeIs('expenseType.*') ||
                            Request::routeIs('employees.*')
                                ? 'true'
                                : 'false' }}">

                            @if (hasPermission('ministries.index'))
                                <li>
                                    <a href="{{ route('ministries.index') }}"
                                        class="{{ Request::routeIs('ministries.*') ? 'active' : '' }}">
                                        <i data-feather="book"></i>
                                        {{ __('menus.create.year') }}
                                    </a>
                                </li>
                            @endif

                            @if (hasPermission('chapters.index'))
                                <li>
                                    <a href="{{ route('initialChapter.index') }}"
                                        class="{{ Request::routeIs('initialChapter.*') ? 'active' : '' }}">
                                        <i data-feather="book"></i>
                                        {{ __('menus.content.chapters') }}
                                    </a>
                                </li>
                            @endif

                            @if (hasPermission('program.index'))
                                <li>
                                    <a href="{{ route('initialProgram.index') }}"
                                        class="{{ Request::routeIs('initialProgram.*') ? 'active' : '' }}">
                                        <i data-feather="layers"></i>
                                        {{ __('menus.content.program') }}
                                    </a>
                                </li>
                            @endif

                            @if (hasPermission('agency.index'))
                                <li>
                                    <a href="{{ route('initialAgency.index') }}"
                                        class="{{ Request::routeIs('initialAgency.*') ? 'active' : '' }}">
                                        <i data-feather="layers"></i>
                                        {{ __('menus.content.agency') }}
                                    </a>
                                </li>
                            @endif

                            @if (hasPermission('expenseType.index'))
                                <li>
                                    <a href="{{ route('expenseType.index') }}"
                                        class="{{ Request::routeIs('expenseType.*') ? 'active' : '' }}">
                                        <i data-feather="layers" title="expense_ty"></i>
                                        {{ __('menus.content.expense.type') }}
                                    </a>
                                </li>
                            @endif
                            @if (hasPermission('employees.index'))
                                <li>
                                    <a href="{{ route('employees.index') }}"
                                        class="{{ Request::routeIs('employees.*') ? 'active' : '' }}">
                                        <i data-feather="layers"></i>
                                        {{ __('menus.content.employee') }}
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif
                {{-- ========== Setting ========== --}}
                @if (auth()->user()->role_id == 1)
                    <li class="menu-title" data-key="t-setting">{{ __('menus.setting') }}</li>

                    <li class="{{ Request::routeIs('system.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('system.index') }}"
                            class="{{ Request::routeIs('system.*') ? 'active' : '' }}">
                            <i data-feather="database"></i>
                            <span data-key="t-roles">{{ __('menus.setting.log') }}</span>
                        </a>
                    </li>

                    {{-- <li class="{{ Request::routeIs('keys.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('keys.index') }}"
                            class="{{ Request::routeIs('keys.*') ? 'active' : '' }}">
                            <i data-feather="shield"></i>
                            <span data-key="t-roles">{{ __('menus.api.key') }}</span>
                        </a>
                    </li> --}}

                    {{-- <li class="{{ Request::routeIs('category.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('category.index') }}"
                            class="{{ Request::routeIs('category.*') ? 'active' : '' }}">
                            <i data-feather="folder"></i>
                            <span data-key="t-roles">{{ __('menus.setting.category') }}</span>
                        </a>
                    </li> --}}

                    <li class="{{ Request::routeIs('role.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('role.index') }}">
                            <i data-feather="sliders"></i>
                            <span data-key="t-roles">{{ __('menus.setting.roles') }}</span>
                        </a>
                    </li>

                    <li class="{{ Request::routeIs('user.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('user.index') }}">
                            <i data-feather="users"></i>
                            <span data-key="t-member">{{ __('menus.setting.member') }}</span>
                        </a>
                    </li>
                @endif
                @if (hasPermission('role.index') and auth()->user()->role_id != 1)
                    <li class="{{ Request::routeIs('role.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('role.index') }}">
                            <i data-feather="sliders"></i>
                            <span data-key="t-roles">{{ __('menus.setting.roles') }}</span>
                        </a>
                    </li>
                @endif
                @if (hasPermission('category.index') and auth()->user()->role_id != 1)
                    <li class="menu-title" data-key="t-setting">{{ __('menus.setting') }}</li>
                    <li class="{{ Request::routeIs('category.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('category.index') }}"
                            class="{{ Request::routeIs('category.*') ? 'active' : '' }}">
                            <i data-feather="folder"></i>
                            <span data-key="t-roles">{{ __('menus.setting.category') }}</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</div>
