<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" role="button">
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="themeSwitch">
                    <label class="custom-control-label" for="themeSwitch">
                        <i class="fas fa-moon"></i>
                    </label>
                </div>
            </a>
        </li>
        <li class="nav-item dropdown" id="notification-dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#" id="notification-button">
                <i class="far fa-bell"></i>
                <span class="badge badge-warning navbar-badge" style="display:none;">0</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-item dropdown-header">Notifikasi</span>
                <div class="dropdown-divider"></div>
                <div class="notification-list" style="max-height:300px;overflow-y:auto;">
                </div>
                <div class="dropdown-divider"></div>
                <a href="{{ url(config('master.app.url.backend').'/notification') }}" class="dropdown-item dropdown-footer">Lihat Semua</a>
            </div>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="far fa-user"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <a href="#" class="dropdown-item btn-action" data-action="edit" data-url="{{ url(config('master.app.url.backend').'/user') }}" data-title="Profil User" data-id="{{ $user->id }}">
                    <i class="fas fa-user mr-2"></i> {{ $user->name }}
                    <span class="float-right text-muted text-sm">{{ $user->level->name ?? '' }}</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item logoutBtn">
                    <i class="fas fa-sign-out-alt mr-2"></i> Sign Out
                </a>
            </div>
        </li>
    </ul>
</nav>
