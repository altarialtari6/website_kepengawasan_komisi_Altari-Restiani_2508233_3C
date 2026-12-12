<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Kepala Komisi') - Sistem Monitoring Kepengawasan</title>
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/sidebar.css') }}">
</head>
<body>
<div id="wrapper">
    <!-- Sidebar Kepala Komisi -->
    <aside id="sidebar-wrapper">
        <div class="sidebar-heading">
            Monitoring Komisi
            <div class="small fw-normal text-secondary mt-1" style="font-size: 0.78rem;">Panel Kepala Komisi</div>
        </div>

        <nav class="nav flex-column sidebar-nav mt-3 flex-grow-1">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard Utama
            </a>

            <div class="px-4 pt-3 pb-1 text-uppercase text-secondary" style="font-size: 0.7rem; letter-spacing: 0.06em;">
                Modul Pengawasan (Step 4)
            </div>
            <span class="nav-link text-secondary" style="cursor: not-allowed; opacity: 0.6;">
                Data Bidang (Segera)
            </span>
            <span class="nav-link text-secondary" style="cursor: not-allowed; opacity: 0.6;">
                Agenda Pengawasan (Segera)
            </span>
            <span class="nav-link text-secondary" style="cursor: not-allowed; opacity: 0.6;">
                Rekap Laporan (Segera)
            </span>

            <div class="px-4 pt-3 pb-1 text-uppercase text-secondary" style="font-size: 0.7rem; letter-spacing: 0.06em;">
                Akun & Keamanan
            </div>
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
                <h6 class="mb-0 fw-semibold text-dark">@yield('page-title', 'Dashboard')</h6>
            </div>

            <a href="{{ route('profile.edit') }}" class="text-decoration-none d-flex align-items-center gap-2">
                <div class="text-end d-none d-sm-block">
                    <div class="fw-semibold text-dark small">{{ Auth::user()->name }}</div>
                    <div class="text-muted" style="font-size: 0.75rem;">
                        {{ Auth::user()->jabatan ?? 'Kepala Komisi' }}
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

<script src="{{ asset('assetsAdmin/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assetsAdmin/js/sidebar.js') }}"></script>
</body>
</html>