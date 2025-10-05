<div id="layoutSidenav_nav">
    <nav class="sidenav shadow-right">
        <div class="sidenav-menu">
            <div class="nav accordion" id="accordionSidenav">
                <!-- Dashboard -->
                <a class="nav-link {{ \Ekko::isActiveRoute('admin.dashboard') }}" href="{{ route('admin.dashboard') }}">
                    <div class="nav-link-icon"><i class="fas fa-fw fa-chart-line"></i></div>
                    Dashboard
                </a>

                <!-- Core Business -->
                @php
                    $coreBusinessActive = \Ekko::isActiveRoute('admin.operators.*') || \Ekko::isActiveRoute('admin.devices.*') || \Ekko::isActiveRoute('admin.circles.*');
                @endphp
                <a class="nav-link {{ $coreBusinessActive ? '' : 'collapsed' }}" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseCoreBusiness" aria-expanded="{{ $coreBusinessActive ? 'true' : 'false' }}" aria-controls="collapseCoreBusiness">
                    <div class="nav-link-icon"><i class="fas fa-fw fa-building"></i></div>
                    Core Business
                    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse {{ $coreBusinessActive ? 'show' : '' }}" id="collapseCoreBusiness">
                    <nav class="sidenav-menu-nested nav">
                        <a class="nav-link {{ \Ekko::isActiveRoute('admin.operators.*') }}" href="{{ route('admin.operators.index') }}">
                            <div class="nav-link-icon"><i class="fas fa-fw fa-users"></i></div>
                            Operators
                        </a>
                        <a class="nav-link {{ \Ekko::isActiveRoute('admin.devices.*') }}" href="{{ route('admin.devices.index') }}">
                            <div class="nav-link-icon"><i class="fas fa-fw fa-mobile-alt"></i></div>
                            Devices
                        </a>
                        <a class="nav-link {{ \Ekko::isActiveRoute('admin.circles.*') }}" href="{{ route('admin.circles.index') }}">
                            <div class="nav-link-icon"><i class="fas fa-fw fa-sitemap"></i></div>
                            Circles
                        </a>
                    </nav>
                </div>

                <!-- Products & Services -->
                @php
                    $productsActive = \Ekko::isActiveRoute('admin.plans.*') || \Ekko::isActiveRoute('admin.vouchers.*') || \Ekko::isActiveRoute('admin.sessions.*');
                @endphp
                <a class="nav-link {{ $productsActive ? '' : 'collapsed' }}" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseProducts" aria-expanded="{{ $productsActive ? 'true' : 'false' }}" aria-controls="collapseProducts">
                    <div class="nav-link-icon"><i class="fas fa-fw fa-box"></i></div>
                    Products & Services
                    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse {{ $productsActive ? 'show' : '' }}" id="collapseProducts">
                    <nav class="sidenav-menu-nested nav">
                        <a class="nav-link {{ \Ekko::isActiveRoute('admin.plans.*') }}" href="{{ route('admin.plans.index') }}">
                            <div class="nav-link-icon"><i class="fas fa-fw fa-list-alt"></i></div>
                            Plans
                        </a>
                        <a class="nav-link {{ \Ekko::isActiveRoute('admin.vouchers.*') }}" href="{{ route('admin.vouchers.index') }}">
                            <div class="nav-link-icon"><i class="fas fa-fw fa-ticket-alt"></i></div>
                            Vouchers
                        </a>
                        <a class="nav-link {{ \Ekko::isActiveRoute('admin.sessions.*') }}" href="{{ route('admin.sessions.index') }}">
                            <div class="nav-link-icon"><i class="fas fa-fw fa-wifi"></i></div>
                            Sessions
                        </a>
                    </nav>
                </div>

                <!-- Financial -->
                @php
                    $financialActive = \Ekko::isActiveRoute('admin.payments.*') || \Ekko::isActiveRoute('admin.revenue-profiles.*');
                @endphp
                <a class="nav-link {{ $financialActive ? '' : 'collapsed' }}" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseFinancial" aria-expanded="{{ $financialActive ? 'true' : 'false' }}" aria-controls="collapseFinancial">
                    <div class="nav-link-icon"><i class="fas fa-fw fa-dollar-sign"></i></div>
                    Financial
                    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse {{ $financialActive ? 'show' : '' }}" id="collapseFinancial">
                    <nav class="sidenav-menu-nested nav">
                        <a class="nav-link {{ \Ekko::isActiveRoute('admin.payments.*') }}" href="{{ route('admin.payments.index') }}">
                            <div class="nav-link-icon"><i class="fas fa-fw fa-credit-card"></i></div>
                            Payments
                        </a>
                        <a class="nav-link {{ \Ekko::isActiveRoute('admin.revenue-profiles.*') }}" href="{{ route('admin.revenue-profiles.index') }}">
                            <div class="nav-link-icon"><i class="fas fa-fw fa-chart-pie"></i></div>
                            Revenue Profiles
                        </a>
                    </nav>
                </div>

                <!-- Customer Experience -->
                @php
                    $customerActive = \Ekko::isActiveRoute('admin.feedback.*') || \Ekko::isActiveRoute('admin.operator-reviews.*') || \Ekko::isActiveRoute('admin.feedback-categories.*');
                @endphp
                <a class="nav-link {{ $customerActive ? '' : 'collapsed' }}" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseCustomer" aria-expanded="{{ $customerActive ? 'true' : 'false' }}" aria-controls="collapseCustomer">
                    <div class="nav-link-icon"><i class="fas fa-fw fa-smile"></i></div>
                    Customer Experience
                    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse {{ $customerActive ? 'show' : '' }}" id="collapseCustomer">
                    <nav class="sidenav-menu-nested nav">
                        <a class="nav-link {{ \Ekko::isActiveRoute('admin.feedback.*') }}" href="{{ route('admin.feedback.index') }}">
                            <div class="nav-link-icon"><i class="fas fa-fw fa-comments"></i></div>
                            Feedback
                        </a>
                        <a class="nav-link {{ \Ekko::isActiveRoute('admin.operator-reviews.*') }}" href="{{ route('admin.operator-reviews.index') }}">
                            <div class="nav-link-icon"><i class="fas fa-fw fa-star"></i></div>
                            Reviews
                        </a>
                        <a class="nav-link {{ \Ekko::isActiveRoute('admin.feedback-categories.*') }}" href="{{ route('admin.feedback-categories.index') }}">
                            <div class="nav-link-icon"><i class="fas fa-fw fa-tags"></i></div>
                            Feedback Categories
                        </a>
                    </nav>
                </div>

                <!-- Onboarding -->
                @php
                    $onboardingActive = \Ekko::isActiveRoute('admin.onboarding-submissions.*');
                @endphp
                <a class="nav-link {{ $onboardingActive ? '' : 'collapsed' }}" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseOnboarding" aria-expanded="{{ $onboardingActive ? 'true' : 'false' }}" aria-controls="collapseOnboarding">
                    <div class="nav-link-icon"><i class="fas fa-fw fa-user-plus"></i></div>
                    Onboarding
                    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse {{ $onboardingActive ? 'show' : '' }}" id="collapseOnboarding">
                    <nav class="sidenav-menu-nested nav">
                        <a class="nav-link {{ \Ekko::isActiveRoute('admin.onboarding-submissions.*') }}" href="{{ route('admin.onboarding-submissions.index') }}">
                            <div class="nav-link-icon"><i class="fas fa-fw fa-user-check"></i></div>
                            Onboarding Submissions
                        </a>
                    </nav>
                </div>

                <!-- System Management -->
                @php
                    $systemActive = \Ekko::isActiveRoute('admin.device-types.*') || \Ekko::isActiveRoute('admin.circle-settings.*') || \Ekko::isActiveRoute('admin.operator-plan-overrides.*') || \Ekko::isActiveRoute('admin.blacklisted-clients.*');
                @endphp
                <a class="nav-link {{ $systemActive ? '' : 'collapsed' }}" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseSystem" aria-expanded="{{ $systemActive ? 'true' : 'false' }}" aria-controls="collapseSystem">
                    <div class="nav-link-icon"><i class="fas fa-fw fa-cogs"></i></div>
                    System Management
                    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse {{ $systemActive ? 'show' : '' }}" id="collapseSystem">
                    <nav class="sidenav-menu-nested nav">
                        <a class="nav-link {{ \Ekko::isActiveRoute('admin.device-types.*') }}" href="{{ route('admin.device-types.index') }}">
                            <div class="nav-link-icon"><i class="fas fa-fw fa-laptop"></i></div>
                            Device Types
                        </a>
                        <a class="nav-link {{ \Ekko::isActiveRoute('admin.circle-settings.*') }}" href="{{ route('admin.circle-settings.index') }}">
                            <div class="nav-link-icon"><i class="fas fa-fw fa-cogs"></i></div>
                            Circle Settings
                        </a>
                        <a class="nav-link {{ \Ekko::isActiveRoute('admin.operator-plan-overrides.*') }}" href="{{ route('admin.operator-plan-overrides.index') }}">
                            <div class="nav-link-icon"><i class="fas fa-fw fa-exchange-alt"></i></div>
                            Plan Overrides
                        </a>
                        <a class="nav-link {{ \Ekko::isActiveRoute('admin.blacklisted-clients.*') }}" href="{{ route('admin.blacklisted-clients.index') }}">
                            <div class="nav-link-icon"><i class="fas fa-fw fa-ban"></i></div>
                            Blacklisted Clients
                        </a>
                    </nav>
                </div>

                <!-- Monitoring -->
                @php
                    $monitoringActive = \Ekko::isActiveRoute('admin.heartbeats.*');
                @endphp
                <a class="nav-link {{ $monitoringActive ? '' : 'collapsed' }}" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseMonitoring" aria-expanded="{{ $monitoringActive ? 'true' : 'false' }}" aria-controls="collapseMonitoring">
                    <div class="nav-link-icon"><i class="fas fa-fw fa-chart-line"></i></div>
                    Monitoring
                    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse {{ $monitoringActive ? 'show' : '' }}" id="collapseMonitoring">
                    <nav class="sidenav-menu-nested nav">
                        <a class="nav-link {{ \Ekko::isActiveRoute('admin.heartbeats.*') }}" href="{{ route('admin.heartbeats.index') }}">
                            <div class="nav-link-icon"><i class="fas fa-fw fa-heartbeat"></i></div>
                            Device Heartbeats
                        </a>
                    </nav>
                </div>

                <!-- Content -->
                @php
                    $contentActive = \Ekko::isActiveRoute('admin.contact-forms.*');
                @endphp
                <a class="nav-link {{ $contentActive ? '' : 'collapsed' }}" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseContent" aria-expanded="{{ $contentActive ? 'true' : 'false' }}" aria-controls="collapseContent">
                    <div class="nav-link-icon"><i class="fas fa-fw fa-file-alt"></i></div>
                    Content
                    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse {{ $contentActive ? 'show' : '' }}" id="collapseContent">
                    <nav class="sidenav-menu-nested nav">
                        <a class="nav-link {{ \Ekko::isActiveRoute('admin.contact-forms.*') }}" href="{{ route('admin.contact_forms.index') }}">
                            <div class="nav-link-icon"><i class="fas fa-fw fa-envelope"></i></div>
                            Contact Forms
                        </a>
                    </nav>
                </div>

                @if(auth('admin')->user()->isSuperAdmin())
                    <!-- Administration -->
                    @php
                        $adminActive = \Ekko::isActiveRoute('admin.admins.*') || \Ekko::isActiveRoute('admin.users.*') || \Ekko::isActiveRoute('admin.settings.*');
                    @endphp
                    <a class="nav-link {{ $adminActive ? '' : 'collapsed' }}" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseAdmin" aria-expanded="{{ $adminActive ? 'true' : 'false' }}" aria-controls="collapseAdmin">
                        <div class="nav-link-icon"><i class="fas fa-fw fa-user-shield"></i></div>
                        Administration
                        <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse {{ $adminActive ? 'show' : '' }}" id="collapseAdmin">
                        <nav class="sidenav-menu-nested nav">
                    <a class="nav-link {{ \Ekko::isActiveRoute('admin.admins.*') }}" href="{{ route('admin.admins.index') }}">
                                <div class="nav-link-icon"><i class="fas fa-fw fa-user-shield"></i></div>
                        Admins
                    </a>
                    <a class="nav-link {{ \Ekko::isActiveRoute('admin.users.*') }}" href="{{ route('admin.users.index') }}">
                                <div class="nav-link-icon"><i class="fas fa-fw fa-user"></i></div>
                        Users
                            </a>
                            <a class="nav-link {{ \Ekko::isActiveRoute('admin.settings.*') }}" href="{{ route('admin.settings.index') }}">
                                <div class="nav-link-icon"><i class="fas fa-fw fa-gear"></i></div>
                                Settings
                            </a>
                        </nav>
                    </div>

                    <!-- System Tools -->
                    @php
                        $toolsActive = request()->is('*' . config('horizon.path') . '*');
                    @endphp
                    <a class="nav-link {{ $toolsActive ? '' : 'collapsed' }}" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseTools" aria-expanded="{{ $toolsActive ? 'true' : 'false' }}" aria-controls="collapseTools">
                        <div class="nav-link-icon"><i class="fas fa-fw fa-tools"></i></div>
                        System Tools
                        <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse {{ $toolsActive ? 'show' : '' }}" id="collapseTools">
                        <nav class="sidenav-menu-nested nav">
                            <a class="nav-link {{ $toolsActive }}" href="/{{ config('horizon.path') }}" target="_blank">
                                <div class="nav-link-icon"><i class="fas fa-fw fa-tasks"></i></div>
                        Queues
                    </a>
                        </nav>
                    </div>
                @endif
{{--                <a class="nav-link {{ \Ekko::isActiveRoute('admin.logs.system') }}" href="{{ route('admin.logs.system') }}">--}}
{{--                    <div class="nav-link-icon"><i class="fas fa-fw fa-building-shield"></i></div>--}}
{{--                    System--}}
{{--                </a>--}}

{{--                <div class="sidenav-menu-heading">Example</div>--}}
{{--                <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">--}}
{{--                    <div class="nav-link-icon"><i class="fas fa-fw fa-box"></i></div>--}}
{{--                    Dropdown--}}
{{--                    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>--}}
{{--                </a>--}}
{{--                <div class="collapse" id="collapseLayouts" data-bs-parent="#accordionSidenav">--}}
{{--                    <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavLayout">--}}

{{--                        <a class="nav-link" href="#">Example 1</a>--}}
{{--                        <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseLayoutSidenavVariations" aria-expanded="false" aria-controls="collapseLayoutSidenavVariations">--}}
{{--                            Example 2--}}
{{--                            <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>--}}
{{--                        </a>--}}
{{--                        <div class="collapse" id="collapseLayoutSidenavVariations" data-bs-parent="#accordionSidenavLayout">--}}
{{--                            <nav class="sidenav-menu-nested nav">--}}
{{--                                <a class="nav-link" href="#">Example 1</a>--}}
{{--                                <a class="nav-link" href="#">Example 2</a>--}}
{{--                            </nav>--}}
{{--                        </div>--}}
{{--                    </nav>--}}
{{--                </div>--}}
            </div>
        </div>
        <!-- Sidenav Footer-->
        <div class="sidenav-footer">
            <div class="sidenav-footer-content">
                <div class="sidenav-footer-subtitle">Logged in as:</div>
                <div class="sidenav-footer-title">{{ auth('admin')->user()->name }}</div>
            </div>
        </div>
    </nav>
</div>
