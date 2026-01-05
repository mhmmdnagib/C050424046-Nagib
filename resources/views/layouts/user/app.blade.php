<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Pasien - SIRM')</title>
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
            --navbar-height: 70px;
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
            padding-top: var(--navbar-height);
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(160deg, #0b0c0f 0%, #161821 45%, #0b0c0f 100%);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
            border-bottom: 1px solid var(--border-muted);
            height: var(--navbar-height);
            display: flex;
            align-items: center;
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary-color) !important;
            margin-right: auto;
            letter-spacing: 0.5px;
        }

        .nav-link {
            color: rgba(244, 244, 245, 0.8) !important;
            transition: all 0.25s ease;
            margin-left: 10px;
            padding-bottom: 6px;
            border-bottom: 2px solid transparent;
            background: transparent;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
            opacity: 1;
        }

        .nav-link.active {
            color: var(--primary-color) !important;
            border-bottom: 2px solid var(--primary-color);
        }

        /* Main Content */
        .main-content {
            padding: 30px 20px;
            max-width: 1200px;
            margin: 0 auto;
            background: var(--bg-dark);
            min-height: calc(100vh - var(--navbar-height));
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 10px;
        }

        .page-header p {
            color: var(--text-muted);
            margin: 0;
        }

        /* Cards */
        .info-card {
            background: var(--bg-panel);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            border-left: 4px solid var(--primary-color);
        }

        .info-card h5 {
            color: var(--text-main);
            font-weight: 700;
            margin-bottom: 15px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid var(--border-muted);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--text-muted);
            font-weight: 600;
        }

        .info-value {
            color: var(--text-main);
            font-weight: 600;
        }

        /* Stat Box */
        .stat-box {
            background: var(--bg-panel);
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            margin-bottom: 20px;
            border-top: 4px solid var(--primary-color);
            transition: all 0.3s ease;
        }

        .stat-box:hover {
            box-shadow: 0 14px 36px rgba(0, 0, 0, 0.35);
            transform: translateY(-2px);
        }

        .stat-icon {
            font-size: 36px;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: var(--text-main);
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 14px;
            margin-top: 5px;
        }

        /* Table */
        .table-card {
            background: var(--bg-panel);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            margin-bottom: 20px;
            border: 1px solid var(--border-muted);
        }

        .table-card h5 {
            color: var(--text-main);
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead {
            background-color: transparent;
        }

        /* Make table headers and data high-contrast black for patient management tables */
        .table thead th {
            border: none;
            color: #0b0c0f;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            background: #ffffff;
            padding: 10px 12px;
        }

        .table tbody td {
            vertical-align: middle;
            border-color: var(--border-muted);
            color: #0b0c0f; /* make table cell text black for readability on light rows */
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

        .btn-custom {
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-custom-primary {
            background: linear-gradient(135deg, #d4af37 0%, #8c6f1f 100%);
            color: #0b0c0f;
        }

        .btn-custom-primary:hover {
            opacity: 0.92;
            color: #0b0c0f;
            box-shadow: 0 10px 24px rgba(212, 175, 55, 0.35);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 24px;
            }

            .stat-box {
                margin-bottom: 15px;
            }

            .info-row {
                flex-direction: column;
                gap: 8px;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="{{ route('user.dashboard') }}">
                <i class="bi bi-hospital"></i> SIRM
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.jadwal.*') ? 'active' : '' }}" href="{{ route('user.jadwal.index') }}">
                            <i class="bi bi-calendar-event"></i> Jadwal
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.profile') ? 'active' : '' }}" href="{{ route('user.profile') }}">
                            <i class="bi bi-person"></i> Profil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('auth.logout') }}">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer style="background: #2d3436; color: white; padding: 30px 20px; text-align: center; margin-top: 50px;">
        <p style="margin: 0;">
            &copy; 2025 SIRM - Sistem Informasi Rawat Jalan Medis. All rights reserved.
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
