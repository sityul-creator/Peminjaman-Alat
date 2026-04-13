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
            --primary-color: #10b981;
            --sidebar-bg: #064e3b;
            --body-bg: #f8fafc;
            --accent-color: #34d399;
            --text-main: #1e293b;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--body-bg);
            color: var(--text-main);
        }

        /* SIDEBAR */
        .sidebar {
            width: 280px;
            height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        .logo-details { padding: 30px 25px; text-align: center; }
        .logo-details h4 { color: #ffffff; font-weight: 800; letter-spacing: 1px; }

        .nav-link {
            color: rgba(255,255,255,0.6) !important;
            padding: 12px 25px !important;
            margin: 4px 15px;
            border-radius: 12px;
            transition: all 0.3s;
        }

        .nav-link:hover { background: rgba(255, 255, 255, 0.08); color: #ffffff !important; }

        .nav-link.active {
            background: var(--primary-color) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        /* HEADER */
        .top-header {
            background: white;
            padding: 20px 30px;
            border-radius: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 280px;
            padding: 30px;
        }

        /* EFEK ESTETIKA TAMBAHAN */
        .card { border-radius: 16px !important; border: none !important; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .breadcrumb-item a { color: var(--text-muted); }

        @media (max-width: 992px) {
            .sidebar { width: 85px; }
            .sidebar .logo-details h4, .sidebar span { display: none; }
            .main-content { margin-left: 85px; }
        }
    </style>
</head>

<body>

<div class="d-flex">
    <div class="sidebar shadow">
        <div class="logo-details"><h4>LAB-INVENT</h4></div>
        <hr class="text-white opacity-25 mx-3">
        <ul class="nav flex-column mb-4">
            <li class="nav-item"><a href="/admin/dashboard" class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}"><i class="bi bi-cpu"></i> <span>Dashboard</span></a></li>
            <li class="nav-item"><a href="/admin/user" class="nav-link {{ Request::is('admin/user*') ? 'active' : '' }}"><i class="bi bi-person-badge"></i> <span>Manajemen User</span></a></li>
            <li class="nav-item"><a href="/admin/alat" class="nav-link {{ Request::is('admin/alat*') ? 'active' : '' }}"><i class="bi bi-nut"></i> <span>Katalog Alat Lab</span></a></li>
            <li class="nav-item"><a href="/admin/peminjaman" class="nav-link {{ Request::is('admin/peminjaman*') ? 'active' : '' }}"><i class="bi bi-clipboard2-pulse"></i> <span>Peminjaman</span></a></li>
            <li class="nav-item"><a href="/admin/pengembalian" class="nav-link {{ Request::is('admin/pengembalian*') ? 'active' : '' }}"><i class="bi bi-arrow-repeat"></i> <span>Pengembalian</span></a></li>
        </ul>
        <div class="logout-section mt-auto pb-4">
            <hr class="text-white opacity-25 mx-3">
            <a class="nav-link text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right"></i> <span>Keluar Sistem</span>
            </a>
        </div>
    </div>

    <div class="main-content flex-grow-1">
        <div class="top-header">
            <div>
                <h2 class="h4 fw-bold mb-1">
                    @if(Request::is('admin/dashboard')) Dashboard Ringkasan
                    @elseif(Request::is('admin/alat*')) Manajemen Alat
                    @else Panel Administrasi
                    @endif
                </h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Laboratorium</a></li>
                        <li class="breadcrumb-item active">Sistem Informasi</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex align-items-center">
                <div class="text-end me-3">
                    <p class="mb-0 fw-bold small">Administrator</p>
                </div>
                <div class="rounded-circle bg-success shadow-sm" style="width: 40px; height: 40px;"></div>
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
