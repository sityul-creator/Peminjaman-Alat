<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petugas - Lab Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root { --sidebar-color: #064e3b; --accent-color: #10b981; }

        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; }

        #sidebar {
            min-width: 260px;
            max-width: 260px;
            min-height: 100vh;
            background: var(--sidebar-color);
            color: white;
            transition: all 0.3s;
        }

        .brand-area { padding: 30px 25px; text-align: center; }

        #sidebar .nav-link {
            color: rgba(255,255,255,0.6);
            padding: 14px 20px;
            margin: 5px 15px;
            border-radius: 12px;
            transition: all 0.3s;
        }

        #sidebar .nav-link:hover, #sidebar .nav-link.active {
            color: white;
            background: var(--accent-color);
        }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .content-area { width: 100%; }
    </style>
</head>
<body>
    <div class="d-flex">
        <nav id="sidebar" class="shadow-sm">
            <div class="brand-area">
                <h5 class="fw-bold text-white"><i class="bi bi-shield-check me-2"></i> STAFF PORTAL</h5>
            </div>
            <ul class="nav flex-column mt-2">
                <li class="nav-item">
                    <a href="{{ route('petugas.dashboard') }}" class="nav-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-3"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('petugas.pinjam_index') }}" class="nav-link {{ request()->routeIs('petugas.pinjam_index') ? 'active' : '' }}">
                        <i class="bi bi-clipboard-check me-3"></i> Persetujuan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('petugas.kembali.index') }}" class="nav-link {{ request()->routeIs('petugas.kembali.index') ? 'active' : '' }}">
                        <i class="bi bi-arrow-return-left me-3"></i> Pengembalian
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('petugas.laporan') }}" class="nav-link {{ request()->routeIs('petugas.laporan') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-bar-graph me-3"></i> Laporan
                    </a>
                </li>
                <li class="nav-item mt-4">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start text-danger">
                            <i class="bi bi-box-arrow-right me-3"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </nav>

        <div class="content-area">
            <nav class="navbar navbar-expand-lg navbar-custom p-3 mb-4">
                <div class="container-fluid px-4">
                    <span class="navbar-text fw-bold text-dark">
                        <i class="bi bi-person-circle me-2"></i> Selamat Datang, {{ Auth::user()->name }}
                    </span>
                </div>
            </nav>
            <div class="container-fluid px-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
