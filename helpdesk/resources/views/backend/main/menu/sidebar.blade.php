<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('dashboard') }}" class="brand-link">
        <span class="brand-text font-weight-light ml-2">{{ config('master.app.profile.short_name') }}</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <i class="fas fa-user-circle fa-2x text-white"></i>
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ $user->name }}</a>
                <small class="text-muted">{{ $user->level->name ?? '' }}</small>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url(config('master.app.url.backend').'/ticket') }}" class="nav-link {{ request()->is(config('master.app.url.backend').'/ticket*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-ticket-alt"></i>
                        <p>Ticket</p>
                    </a>
                </li>
                @if(in_array($user->level->code ?? '', ['root', 'admin']))
                    <li class="nav-header">MASTER DATA</li>
                    <li class="nav-item">
                        <a href="{{ url(config('master.app.url.backend').'/ticket-category') }}" class="nav-link {{ request()->is(config('master.app.url.backend').'/ticket-category*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>Kategori Ticket</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url(config('master.app.url.backend').'/user') }}" class="nav-link {{ request()->is(config('master.app.url.backend').'/user*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>User</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url(config('master.app.url.backend').'/announcement') }}" class="nav-link {{ request()->is(config('master.app.url.backend').'/announcement*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-bullhorn"></i>
                            <p>Announcement</p>
                        </a>
                    </li>
                    <li class="nav-header">SYSTEM</li>
                    <li class="nav-item">
                        <a href="{{ url(config('master.app.url.backend').'/menu') }}" class="nav-link {{ request()->is(config('master.app.url.backend').'/menu*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-bars"></i>
                            <p>Menu</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url(config('master.app.url.backend').'/level') }}" class="nav-link {{ request()->is(config('master.app.url.backend').'/level*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-layer-group"></i>
                            <p>Level</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url(config('master.app.url.backend').'/access-group') }}" class="nav-link {{ request()->is(config('master.app.url.backend').'/access-group*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-shield"></i>
                            <p>Access Group</p>
                        </a>
                    </li>
                @endif
                <li class="nav-item mt-3">
                    <a href="#" class="nav-link logoutBtn">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
