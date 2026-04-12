<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Inventaris Laboratorium</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Palette: Emerald Saintifik */
            --primary-color: #10b981;    /* Hijau Emerald */
            --sidebar-bg: #064e3b;      /* Hijau Tua Botol */
            --body-bg: #f8fafc;
            --accent-color: #34d399;
            --text-muted: #94a3b8;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--body-bg);
            color: #1e293b;
        }

        /* SIDEBAR MODERN */
        .sidebar {
            width: 280px;
            height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255,255,255,0.05);
        }

        .sidebar .logo-details {
            padding: 40px 25px;
            text-align: center;
        }

        .sidebar .logo-details img {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 12px;
            border-radius: 16px;
            margin-bottom: 15px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .sidebar .logo-details h4 {
            color: #ffffff;
            font-weight: 800;
            font-size: 1.2rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .sidebar .logo-details p {
            color: var(--accent-color);
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 2px;
            margin: 0;
        }

        /* NAVIGASI */
        .nav-link {
            color: rgba(255,255,255,0.6) !important;
            padding: 12px 20px !important;
            margin: 4px 18px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            font-weight: 500;
            transition: all 0.3s;
        }

        .nav-link i {
            font-size: 1.2rem;
            margin-right: 15px;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff !important;
            padding-left: 25px !important;
        }

        .nav-link.active {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color)) !important;
            color: #ffffff !important;
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2);
        }

        /* HEADER JUDUL DI KONTEN */
        .top-header {
            background: white;
            padding: 20px 30px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-header h2 {
            font-weight: 700;
            font-size: 1.5rem;
            margin: 0;
            color: #0f172a;
        }

        .main-content {
            margin-left: 280px;
            padding: 30px;
            transition: all 0.4s;
        }

        .logout-section {
            margin-top: auto;
            padding-bottom: 30px;
        }

        hr {
            border-color: rgba(255,255,255,0.1);
            margin: 20px;
        }

        /* Animasi Transisi */
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 992px) {
            .sidebar { width: 85px; }
            .sidebar .logo-details h4, .sidebar .logo-details p, .sidebar .nav-link span { display: none; }
            .main-content { margin-left: 85px; }
            .nav-link { justify-content: center; padding: 12px !important; margin: 10px; }
            .nav-link i { margin-right: 0; }
        }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar shadow">
        <div class="logo-details">
            <img src="https://cdn-icons-png.flaticon.com/512/3062/3062331.png" alt="Lab Logo">
            <h4>LAB-INVENT</h4>
            <p>SCIENCE & RESEARCH</p>
        </div>

        <hr>

        <ul class="nav flex-column mb-4">
            <li class="nav-item">
                <a href="/admin/dashboard" class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                    <i class="bi bi-cpu"></i> <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="/admin/user" class="nav-link {{ Request::is('admin/user*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i> <span>Manajemen User</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="/admin/alat" class="nav-link {{ Request::is('admin/alat*') ? 'active' : '' }}">
                    <i class="bi bi-flask"></i> <span>Katalog Alat Lab</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="/admin/peminjaman" class="nav-link {{ Request::is('admin/peminjaman*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard2-pulse"></i> <span>Peminjaman</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="/admin/pengembalian" class="nav-link {{ Request::is('admin/pengembalian*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-repeat"></i> <span>Pengembalian</span>
                </a>
            </li>
        </ul>

        <div class="logout-section">
            <hr>
            <a class="nav-link text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right"></i> <span>Keluar Sistem</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="top-header fade-in">
            <div>
                <h2>
                    @if(Request::is('admin/dashboard')) Dashboard Ringkasan
                    @elseif(Request::is('admin/alat*')) Manajemen Alat Laboratorium
                    @elseif(Request::is('admin/user*')) Kontrol Akses Pengguna
                    @elseif(Request::is('admin/peminjaman*')) Sirkulasi Peminjaman Alat
                    @else Panel Administrasi
                    @endif
                </h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item small"><a href="#" class="text-decoration-none text-muted">Laboratorium</a></li>
                        <li class="breadcrumb-item small active" aria-current="page">Sistem Informasi</li>
                    </ol>
                </nav>
            </div>

            <div class="d-flex align-items-center">
                <div class="text-end me-3 d-none d-md-block">
                    <p class="mb-0 fw-bold small">Administrator</p>
                    <p class="mb-0 text-muted small" style="font-size: 0.7rem;">Lab Center Active</p>
                </div>
                <div class="rounded-circle bg-success shadow-sm" style="width: 40px; height: 40px; border: 2px solid white;"></div>
            </div>
        </div>

        <div class="fade-in">
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
