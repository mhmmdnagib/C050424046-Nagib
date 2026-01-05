<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIRM - Sistem Informasi Rawat Jalan Medis')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #d4af37; /* gold */
            --primary-dark: #b38600;
            --bg-dark: #0f0f12;
            --bg-panel: #181a1f;
            --bg-elevated: #1f2127;
            --text-main: #f4f4f5;
            --text-muted: #9ea3ae;
            --border-muted: #2a2d33;
            --sidebar-width: 270px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(160deg, #0b0c0f 0%, #161821 45%, #0b0c0f 100%);
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px;
            color: var(--text-main);
            box-shadow: 0 2px 16px rgba(0, 0, 0, 0.35);
            border-right: 1px solid var(--border-muted);
        }

        .sidebar .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar .nav-link {
            color: rgba(244, 244, 245, 0.82);
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 10px;
            transition: all 0.25s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            border: 1px solid transparent;
            background: transparent;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(20, 22, 28, 0.8);
            color: var(--primary-color);
            border-color: rgba(212, 175, 55, 0.35);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .sidebar .nav-link i {
            width: 20px;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            background: var(--bg-dark);
            min-height: 100vh;
        }

        /* Header */
        .header {
            background: var(--bg-panel);
            padding: 20px 30px;
            border-bottom: 1px solid var(--border-muted);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: -30px -30px 30px -30px;
            border-radius: 10px 10px 0 0;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-main);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #d4af37 0%, #8c6f1f 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0b0c0f;
            font-weight: bold;
            border: 1px solid rgba(212, 175, 55, 0.6);
        }

        /* Cards */
        .stat-card {
            background: var(--bg-panel);
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            border-left: 4px solid var(--primary-color);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            box-shadow: 0 14px 36px rgba(0, 0, 0, 0.35);
            transform: translateY(-2px);
        }

        .stat-card.primary { border-left-color: var(--primary-color); }
        .stat-card.success { border-left-color: #5cb85c; }
        .stat-card.warning { border-left-color: #d4af37; }
        .stat-card.info { border-left-color: #8f98a3; }

        .stat-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .stat-icon.primary { color: var(--primary-color); }
        .stat-icon.success { color: #5cb85c; }
        .stat-icon.warning { color: #d4af37; }
        .stat-icon.info { color: #c9ced8; }

        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: var(--text-main);
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 14px;
            margin-top: 5px;
        }

        /* Table */
        .table-container {
            background: var(--bg-panel);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            margin-bottom: 20px;
            border: 1px solid var(--border-muted);
        }

        .table-container h5 {
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table {
            margin-bottom: 0;
            background: var(--bg-panel);
        }

        .table thead {
            background-color: transparent;
        }

        /* Make table headers high-contrast: white background and black text */
        .table thead th {
            border: none;
            color: #0b0c0f;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            background: #ffffff;
            padding: 12px 16px;
            vertical-align: middle;
        }

        .table tbody tr {
            background: var(--bg-panel);
        }

        .table tbody tr:nth-child(even) {
            background: #1b1d23;
        }

        .table tbody tr:hover {
            background: #1f2229;
        }

        .table tbody td {
            vertical-align: middle;
            border-color: var(--border-muted);
            color: var(--text-main);
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            background: rgba(212, 175, 55, 0.14);
            color: var(--primary-color);
            border: 1px solid rgba(212, 175, 55, 0.35);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }

            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .header-right {
                width: 100%;
                justify-content: center;
            }

            .stat-card {
                text-align: center;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <i class="bi bi-hospital"></i>
            <div>SIRM</div>
        </div>
        <nav>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('pasien.index') }}" class="nav-link {{ request()->routeIs('pasien.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Pasien</span>
            </a>
            <a href="{{ route('dokter.index') }}" class="nav-link {{ request()->routeIs('dokter.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i>
                <span>Dokter</span>
            </a>
            <a href="{{ route('poli.index') }}" class="nav-link {{ request()->routeIs('poli.*') ? 'active' : '' }}">
                <i class="bi bi-hospital"></i>
                <span>Poli</span>
            </a>
            <a href="{{ route('riwayat-medis.index') }}" class="nav-link {{ request()->routeIs('riwayat-medis.*') ? 'active' : '' }}">
                <i class="bi bi-file-medical"></i>
                <span>Riwayat Medis</span>
            </a>
            <hr style="opacity: 0.2; margin: 20px 0;">
            <a href="{{ route('admin.settings') }}" class="nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                <i class="bi bi-gear"></i>
                <span>Pengaturan</span>
            </a>
            <a href="{{ route('auth.logout') }}" class="nav-link">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <div>
                <h1>@yield('title', 'Dashboard')</h1>
            </div>
            <div class="header-right">
                <div class="user-profile">
                    <div class="user-avatar">{{ substr(session('admin_name', 'A'), 0, 1) }}</div>
                    <div>
                        <div style="font-weight: 600; color: #2d3436;">{{ session('admin_name', 'Admin') }}</div>
                        <div style="font-size: 12px; color: #636e72;">Administrator</div>
                    </div>
                </div>
                <a href="{{ route('auth.logout') }}" style="color: #636e72; text-decoration: none; margin-left: 20px;">
                    <i class="bi bi-box-arrow-right" style="font-size: 20px;"></i>
                </a>
            </div>
        </div>

        <!-- Content -->
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
