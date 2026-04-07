<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Inventaris</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #4318FF;
            --sidebar-bg: #2b3674;
            --body-bg: #f4f7fe;
            --text-muted: #d1d5db;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--body-bg);
            margin: 0;
        }

        /* SIDEBAR MODERN DENGAN SCROLL */
        .sidebar {
            width: 280px;
            height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            transition: all 0.3s ease;
            z-index: 1000;
            border-right: 1px solid rgba(255,255,255,0.1);

            /* Fitur Scroll */
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        /* Custom Scrollbar untuk Sidebar */
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }
        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .sidebar .logo-details {
            padding: 30px 25px;
            text-align: center;
            flex-shrink: 0; /* Logo tetap di atas, tidak ikut terkompres */
        }

        .sidebar .logo-details img {
            width: 50px;
            height: 50px;
            object-fit: contain;
            margin-bottom: 15px;
            background: white;
            padding: 8px;
            border-radius: 12px;
            shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .sidebar .logo-details h4 {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0;
            letter-spacing: 0.5px;
        }

        /* NAVIGASI */
        .nav-link {
            color: var(--text-muted) !important;
            padding: 14px 25px !important;
            display: flex;
            align-items: center;
            font-weight: 500;
            transition: 0.2s;
            margin: 4px 15px;
            border-radius: 12px;
        }

        .nav-link i {
            font-size: 1.25rem;
            margin-right: 15px;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff !important;
            transform: translateX(5px);
        }

        /* MENU AKTIF */
        .nav-link.active {
            background: var(--primary-color) !important;
            color: #ffffff !important;
            box-shadow: 0px 4px 12px rgba(67, 24, 255, 0.3);
        }

        .nav-link.text-danger {
            color: #ff8b8b !important;
            margin-top: 20px; /* Jarak tambahan untuk logout */
        }

        .nav-link.text-danger:hover {
            background: rgba(234, 57, 67, 0.1);
            color: #ea3943 !important;
        }

        /* CONTENT AREA */
        .main-content {
            margin-left: 280px;
            width: calc(100% - 280px);
            min-height: 100vh;
            padding: 30px;
            transition: all 0.3s;
        }

        hr {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin: 15px 25px;
            opacity: 1;
        }

        /* Responsif untuk Mobile/Tablet */
        @media (max-width: 992px) {
            .sidebar {
                width: 85px;
            }
            .sidebar .logo-details h4,
            .sidebar .nav-link span,
            .sidebar hr {
                display: none;
            }
            .sidebar .logo-details {
                padding: 20px 10px;
            }
            .main-content {
                margin-left: 85px;
                width: calc(100% - 85px);
            }
            .nav-link {
                margin: 10px auto;
                justify-content: center;
                padding: 12px !important;
                width: 50px;
            }
            .nav-link i {
                margin-right: 0;
            }
        }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar shadow">
        <div class="logo-details">
            <img src="https://cdn-icons-png.flaticon.com/512/2822/2822608.png" alt="Logo">
            <h4>Peminjaman Alat</h4>
        </div>

        <hr>

        <ul class="nav flex-column mt-2 mb-4">
            <li class="nav-item">
                <a href="/admin/dashboard" class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="/admin/user" class="nav-link {{ Request::is('admin/user*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> <span>Manajemen User</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="/admin/alat" class="nav-link {{ Request::is('admin/alat*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam-fill"></i> <span>Data Barang</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="/admin/peminjaman" class="nav-link {{ Request::is('admin/peminjaman*') ? 'active' : '' }}">
                    <i class="bi bi-journal-plus"></i> <span>Peminjaman</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="/admin/pengembalian" class="nav-link {{ Request::is('admin/pengembalian*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i> <span>Pengembalian</span>
                </a>
            </li>

            <hr>

            <li class="nav-item">
                <a href="/logout" class="nav-link text-danger">
                    <i class="bi bi-door-open-fill"></i> <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
