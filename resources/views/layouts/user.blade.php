<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Staff Komisi') - Sistem Monitoring Kepengawasan</title>
    <link rel="stylesheet" href="{{ asset('assetsUser/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsUser/css/sidebar.css') }}">
</head>
<body>
<div id="wrapper">
    <!-- Sidebar Staff Komisi -->
    <aside id="sidebar-wrapper">
        <div class="sidebar-heading">
            Monitoring Komisi
            <div class="small fw-normal text-secondary mt-1" style="font-size: 0.78rem;">Portal Staff Lapangan</div>
        </div>

        <nav class="nav flex-column sidebar-nav mt-3 flex-grow-1">
            <a href="{{ route('user.home') }}"
               class="nav-link {{ request()->routeIs('user.home') ? 'active' : '' }}">
                Beranda Staff
            </a>

            <a href="#" class="nav-link">
                Laporan Kegiatan Saya
            </a>

            <a href="{{ route('profile.edit') }}"
               class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                Profil & Kata Sandi
            </a>
        </nav>

        <div class="p-3 border-top border-secondary border-opacity-25">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger w-100 btn-sm fw-semibold">
                    Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div id="page-content-wrapper">
        <header class="topbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary btn-sm" id="sidebarToggle">&#9776;</button>
                <h6 class="mb-0 fw-semibold text-dark">@yield('page-title', 'Beranda Staff')</h6>
            </div>

            <a href="{{ route('profile.edit') }}" class="text-decoration-none d-flex align-items-center gap-2">
                <div class="text-end d-none d-sm-block">
                    <div class="fw-semibold text-dark small">{{ Auth::user()->name }}</div>
                    <div class="text-muted" style="font-size: 0.75rem;">
                        {{ Auth::user()->jabatan ?? 'Staff Komisi' }}
                    </div>
                </div>
                @if(Auth::user()->foto_profil)
                    <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" alt="Foto Profil" class="avatar-circle">
                @else
                    <span class="avatar-circle">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                @endif
            </a>
        </header>

        <main class="container-fluid p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="{{ asset('assetsUser/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assetsUser/js/sidebar.js') }}"></script>
</body>
</html>