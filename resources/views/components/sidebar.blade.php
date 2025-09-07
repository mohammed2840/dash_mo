<nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar">
        <a class="sidebar-brand" href="{{ route('home') }}">
            <span class="align-middle">AdminKit</span>
        </a>

        @php
            $authOpen = request()->routeIs('signin') || request()->routeIs('signup') || request()->routeIs('profile.edit');
            $uiOpen   = request()->routeIs('alert') || request()->routeIs('button') || request()->routeIs('card')
                      || request()->routeIs('general') || request()->routeIs('grid') || request()->routeIs('typo');
        @endphp

        <ul class="sidebar-nav">
            <li class="sidebar-header">Pages</li>

            <li class="sidebar-item {{ request()->routeIs('home') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('home') }}">
                    <i class="align-middle" data-feather="sliders"></i>
                    <span class="align-middle">Dashboard</span>
                </a>
            </li>



            <li class="sidebar-item {{ request()->routeIs('setting') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('setting') }}">
                    <i class="align-middle" data-feather="settings"></i>
                    <span class="align-middle">Settings</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->routeIs('invoice') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('invoice') }}">
                    <i class="align-middle" data-feather="credit-card"></i>
                    <span class="align-middle">Invoice</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->routeIs('blank') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('blank') }}">
                    <i class="align-middle" data-feather="book"></i>
                    <span class="align-middle">Blank</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="#auth" data-bs-toggle="collapse" class="sidebar-link {{ $authOpen ? '' : 'collapsed' }}">
                    <i class="align-middle" data-feather="users"></i>
                    <span class="align-middle">Auth</span>
                </a>
                <ul id="auth" class="sidebar-dropdown list-unstyled collapse {{ $authOpen ? 'show' : '' }}" data-bs-parent="#sidebar">
                  


                </ul>
            </li>

            <li class="sidebar-header">Tools & Components</li>

            <li class="sidebar-item">
                <a data-bs-target="#ui" data-bs-toggle="collapse" class="sidebar-link {{ $uiOpen ? '' : 'collapsed' }}">
                    <i class="align-middle" data-feather="briefcase"></i>
                    <span class="align-middle">UI Elements</span>
                </a>
                <ul id="ui" class="sidebar-dropdown list-unstyled collapse {{ $uiOpen ? 'show' : '' }}" data-bs-parent="#sidebar">
                    <li class="sidebar-item {{ request()->routeIs('alert') ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('alert') }}">Alerts</a>
                    </li>
                    <li class="sidebar-item {{ request()->routeIs('button') ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('button') }}">Buttons</a>
                    </li>
                    <li class="sidebar-item {{ request()->routeIs('card') ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('card') }}">Cards</a>
                    </li>
                    <li class="sidebar-item {{ request()->routeIs('general') ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('general') }}">General</a>
                    </li>
                    <li class="sidebar-item {{ request()->routeIs('grid') ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('grid') }}">Grid</a>
                    </li>
                    <li class="sidebar-item {{ request()->routeIs('typo') ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('typo') }}">Typography</a>
                    </li>
                </ul>
            </li>

            <li class="sidebar-item {{ request()->routeIs('icon') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('icon') }}">
                    <i class="align-middle" data-feather="coffee"></i>
                    <span class="align-middle">Icons</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->routeIs('form') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('form') }}">
                    <i class="align-middle" data-feather="check-circle"></i>
                    <span class="align-middle">Forms</span>
                </a>
            </li>

            <li class="sidebar-header">Plugins & Addons</li>

            <li class="sidebar-item {{ request()->routeIs('card') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('card') }}">
                    <i class="align-middle" data-feather="bar-chart-2"></i>
                    <span class="align-middle">Charts</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->routeIs('maps') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('maps') }}">
                    <i class="align-middle" data-feather="map"></i>
                    <span class="align-middle">Maps</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-cta">
            <div class="sidebar-cta-content">
                <strong class="d-inline-block mb-2">Upgrade to Pro</strong>
                <div class="mb-3 text-sm">
                    Are you looking for more components? Check out our premium version.
                </div>
                <div class="d-grid">
                    <a href="https://adminkit.io/pricing" target="_blank" class="btn btn-primary">Upgrade to Pro</a>
                </div>
            </div>
        </div>
    </div>
</nav>
