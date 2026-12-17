<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kopdes Merah Putih CRM')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            width: 250px;
            background: linear-gradient(180deg, #b91c1c 0%, #991b1b 100%);
            color: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
        }
        .sidebar .brand {
            padding: 1.25rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            padding: 0.7rem 1.25rem;
            border-radius: 8px;
            margin: 0.15rem 0.75rem;
            font-size: 0.92rem;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #ffffff;
            color: #b91c1c;
            font-weight: 600;
        }
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }
        .topbar {
            background-color: #ffffff;
            border-bottom: 2px solid #fee2e2;
            padding: 0.85rem 1.5rem;
        }
        .text-kopdes { color: #dc2626; }
        .btn-kopdes {
            background-color: #dc2626;
            border-color: #dc2626;
            color: #fff;
        }
        .btn-kopdes:hover {
            background-color: #b91c1c;
            border-color: #b91c1c;
            color: #fff;
        }
        .card-stat {
            border: none;
            border-left: 4px solid #dc2626;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column justify-content-between">
        <div>
            <div class="brand d-flex align-items-center gap-2">
                <div class="bg-white text-kopdes fw-bold rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    MP
                </div>
                <div>
                    <div class="fw-bold lh-1">Kopdes CRM</div>
                    <small class="text-white-50" style="font-size: 0.72rem;">Merah Putih</small>
                </div>
            </div>

            <nav class="nav flex-column mt-3">
                @if (Auth::user()->role === 'admin')
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.anggota.*') ? 'active' : '' }}" href="{{ route('admin.anggota.index') }}">
                        <i class="bi bi-people me-2"></i> Data Anggota
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}" href="{{ route('admin.layanan.index') }}">
                        <i class="bi bi-box-seam me-2"></i> Layanan Koperasi
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.pengaduan.*') ? 'active' : '' }}" href="{{ route('admin.pengaduan.index') }}">
                        <i class="bi bi-chat-left-text me-2"></i> Pengaduan & CRM
                    </a>
                @else
                    <a class="nav-link {{ request()->routeIs('anggota.dashboard') ? 'active' : '' }}" href="{{ route('anggota.dashboard') }}">
                        <i class="bi bi-house-door me-2"></i> Beranda Anggota
                    </a>
                    <a class="nav-link {{ request()->routeIs('anggota.layanan.*') ? 'active' : '' }}" href="{{ route('anggota.layanan.index') }}">
                        <i class="bi bi-box-seam me-2"></i> Info Layanan
                    </a>
                    <a class="nav-link {{ request()->routeIs('anggota.pengaduan.*') ? 'active' : '' }}" href="{{ route('anggota.pengaduan.index') }}">
                        <i class="bi bi-megaphone me-2"></i> Pengaduan Saya
                    </a>
                @endif
            </nav>
        </div>

        <div class="p-3 border-top border-white border-opacity-10">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-light btn-sm w-100 text-kopdes fw-semibold">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-dark">@yield('page_title', 'Dashboard')</h5>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-danger-subtle text-danger text-uppercase px-2 py-1">
                    {{ Auth::user()->role }}
                </span>
                <span class="fw-semibold small">{{ Auth::user()->name }}</span>
            </div>
        </div>

        <div class="p-4">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>