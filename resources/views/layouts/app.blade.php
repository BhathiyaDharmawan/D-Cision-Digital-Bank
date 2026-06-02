<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SPK Bank Digital') - AHP & MCDM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --navy-dark: #0f172a;
            --navy-mid: #1e293b;
            --card-bg: rgba(30, 41, 59, 0.7);
            --accent: #38bdf8;
            --text-primary: #f8fafc;
            --text-dim: #94a3b8;
            --border: rgba(255, 255, 255, 0.08);
            --sidebar-width: 240px;
            /* Ukuran sidebar yang lebih ramping */
        }

        /* Style Global untuk Header Halaman */
        .page-header h2 {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-weight: 800;
            color: #FFFFFF;
            margin-bottom: 4px;
        }

        .page-header p,
        .page-header .text-muted {
            color: #94a3b8 !important;
            /* Warna Slate Grey agar tidak terlalu redup */
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.01em;
        }

        /* RESET & HIDE SCROLLBAR SECARA GLOBAL */
        * {
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
        }

        *::-webkit-scrollbar {
            display: none;
            /* Chrome, Safari and Opera */
        }

        /* Styling Header Sidebar D-CISION */
        .sidebar-header {
            padding: 25px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .logo-box {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--accent), var(--accent-3));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 15px rgba(56, 189, 248, 0.3);
        }

        .logo-box i {
            font-size: 22px;
            color: var(--navy);
            /* Warna kontras di dalam box accent */
        }

        .brand-text .main-title {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: #FFFFFF;
            line-height: 1.2;
        }

        .brand-text .main-title span {
            color: var(--accent);
            /* Warna biru terang untuk huruf D */
            text-shadow: 0 0 10px rgba(56, 189, 248, 0.5);
        }

        .sub-title {
            color: #94a3b8 !important;
            /* Konsisten dengan warna 'p' yang kita buat sebelumnya */
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        body {
            background-color: var(--navy-dark);
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            margin: 0;
            overflow-x: hidden;
        }

        /* SIDEBAR STYLING */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--navy-mid);
            border-right: 1px solid var(--border);
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            padding: 20px 15px;
            z-index: 1000;
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 30px;
            padding-left: 5px;
        }

        .logo-box {
            width: 32px;
            height: 32px;
            background: rgba(56, 189, 248, 0.1);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: var(--accent);
        }

        .brand-text .main-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        .sidebar-menu {
            flex-grow: 1;
            overflow-y: auto;
            /* Tetap bisa scroll tapi bar disembunyikan */
        }

        .menu-category {
            font-size: 9px;
            font-weight: 800;
            color: rgba(255, 255, 255, 0.2);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding: 15px 0 8px 10px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 10px 12px;
            color: var(--text-dim);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 4px;
            transition: all 0.2s ease;
            font-weight: 600;
            font-size: 13px;
        }

        .nav-item i {
            font-size: 16px;
            margin-right: 10px;
        }

        .nav-item:hover,
        .nav-item.active {
            background: rgba(56, 189, 248, 0.1);
            color: var(--accent);
        }

        /* CONTENT AREA */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: 100vh;
            background: radial-gradient(circle at top right, rgba(56, 189, 248, 0.03), transparent);
        }

        /* FOOTER SIDEBAR */
        .sidebar-footer {
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid var(--border);
        }

        .user-profile {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border);
            padding: 8px;
            border-radius: 12px;
        }

        .avatar-sm {
            width: 30px;
            height: 30px;
            background: var(--accent);
            color: var(--navy-dark);
            font-weight: 800;
            font-size: 10px;
            border-radius: 50%;
        }

        .btn-logout {
            background: rgba(248, 113, 113, 0.05);
            color: #f87171;
            font-size: 12px;
            font-weight: 700;
            width: 100%;
            text-align: left;
            padding: 10px 12px;
            border-radius: 10px;
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-logout:hover {
            background: rgba(248, 113, 113, 0.15);
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo-box">
                <i class="bi bi-cpu-fill"></i>
            </div>
            <div class="brand-text">
                <span class="d-block main-title"><span>D</span>-CISION</span>
                <span class="d-block sub-title">Digital Bank Analysis</span>
            </div>
        </div>

        <div class="sidebar-menu">
            <div class="menu-category">Main Menu</div>

            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> <span>Dashboard</span>
            </a>

            <a href="{{ route('ahp.form') }}" class="nav-item {{ request()->routeIs('ahp.*') ? 'active' : '' }}">
                <i class="bi bi-calculator-fill"></i> <span>Input Bobot AHP</span>
            </a>

            <a href="{{ route('analisis.index') }}" class="nav-item {{ request()->routeIs('analisis.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-steps"></i> <span>Hasil Analisis</span>
            </a>

            @if(Auth::check() && Auth::user()->role === 'admin')
            <div class="menu-category mt-3">Admin Panel</div>

            <a href="{{ route('kriteria.index') }}" class="nav-item {{ request()->routeIs('kriteria.*') ? 'active' : '' }}">
                <i class="bi bi-list-stars"></i> <span>Kelola Kriteria</span>
            </a>

            <a href="{{ route('subkriteria.index') }}" class="nav-item {{ request()->routeIs('subkriteria.*') ? 'active' : '' }}">
                <i class="bi bi-diagram-3-fill"></i> <span>Kelola Sub Kriteria</span>
            </a>

            <a href="{{ route('alternatif.index') }}" class="nav-item {{ request()->routeIs('alternatif.*') ? 'active' : '' }}">
                <i class="bi bi-bank2"></i> <span>Kelola Alternatif</span>
            </a>

            <a href="{{ route('penilaian.index') }}" class="nav-item {{ request()->routeIs('penilaian.*') ? 'active' : '' }}">
                <i class="bi bi-pencil-square"></i> <span>Input Penilaian</span>
            </a>
            @endif
        </div>

        <div class="sidebar-footer">
            <div class="user-profile mb-2 d-flex align-items-center">
                <div class="avatar-sm me-2 d-flex align-items-center justify-content-center">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div class="overflow-hidden">
                    <span class="d-block text-white fw-bold small text-truncate" style="font-size: 11px;">{{ Auth::user()->name }}</span>
                    <span class="badge bg-{{ Auth::user()->role === 'admin' ? 'danger' : 'success' }} opacity-75" style="font-size: 7px; text-transform: uppercase; padding: 2px 4px;">
                        {{ Auth::user()->role }}
                    </span>
                </div>
            </div>

            {{-- Perbaikan: Tombol Logout memicu JavaScript --}}
            <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
                @csrf
            </form>
            <button type="button" class="btn-logout border-0 w-100" onclick="confirmLogout(event)">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </div>
    </div>

    <main class="main-content">
        @yield('content')
    </main>

    {{-- Script Dependencies --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function confirmLogout(event) {
            event.preventDefault();

            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: "Apakah Anda yakin ingin mengakhiri sesi ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#38bdf8', // Blue accent D-CISION
                cancelButtonColor: '#1e293b',  // Dark navy
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal',
                background: '#1e293b',         // Dark theme
                color: '#fff',
                backdrop: `rgba(15, 23, 42, 0.8)`
            }).then((result) => {
                if (result.isConfirmed) {
                    // Animasi loading transisi
                    Swal.fire({
                        title: 'Sesi Berakhir',
                        text: 'Mengalihkan ke halaman login...',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1000,
                        background: '#1e293b',
                        color: '#fff',
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Submit form asli
                    setTimeout(() => {
                        document.getElementById('logout-form').submit();
                    }, 1000);
                }
            });
        }
    </script>
</body>

</html>