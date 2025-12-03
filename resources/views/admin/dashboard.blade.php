<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sahabat Senja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #8B7355;
            --secondary-color: #A67B5B;
            --accent-color: #D7CCC8;
            --dark-brown: #5D4037;
            --light-bg: #FAF3E0;
            --text-dark: #4E342E;
            --text-light: #8D6E63;
            --success-color: #7CB342;
            --warning-color: #FFB74D;
            --info-color: #4DB6AC;
            --income-color: #2E7D32;
            --expense-color: #C62828;
            --card-shadow: 0 4px 6px rgba(139, 115, 85, 0.1);
            --hover-shadow: 0 8px 15px rgba(139, 115, 85, 0.15);
        }

        body {
            background: linear-gradient(135deg, var(--light-bg) 0%, #F5E8D0 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-dark);
            min-height: 100vh;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
        }

        /* Sidebar */
        .sidebar {
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--dark-brown) 100%);
            color: white;
            width: 280px;
            min-height: 100vh;
            position: fixed;
            box-shadow: 2px 0 10px rgba(93, 64, 55, 0.2);
            z-index: 1000;
            transition: all 0.3s;
            left: 0;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar.collapsed .sidebar-brand h1 span,
        .sidebar.collapsed .sidebar-brand p,
        .sidebar.collapsed .nav-link span,
        .sidebar.collapsed .nav-item .dropdown-toggle::after {
            display: none;
        }

        .sidebar.collapsed .sidebar-brand i,
        .sidebar.collapsed .nav-link i {
            margin-right: 0;
        }

        .sidebar.collapsed .dropdown-menu {
            display: none !important;
        }

        .sidebar-brand {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
        }

        .sidebar-brand-content {
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s;
        }

        .sidebar-logo {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            padding: 5px;
            background: white;
            box-shadow: 0 3px 10px rgba(139, 115, 85, 0.15);
            border: 2px solid var(--accent-color);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }

        .sidebar-brand-text {
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .sidebar-brand h1 {
            font-weight: 700;
            font-size: 1.4rem;
            margin: 0;
            color: white;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-brand p {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.8);
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .toggle-btn {
            position: absolute;
            right: -12px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--primary-color);
            border: 2px solid white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: white;
            font-size: 0.8rem;
            transition: all 0.3s;
        }

        .toggle-btn:hover {
            background: var(--dark-brown);
        }

        .sidebar.collapsed .toggle-btn {
            transform: translateY(-50%) rotate(180deg);
        }

        .sidebar-nav {
            padding: 0.5rem 0;
        }

        .nav-item {
            margin-bottom: 0.2rem;
            position: relative;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.85);
            padding: 0.6rem 1.5rem;
            display: flex;
            align-items: center;
            transition: all 0.3s;
            border-left: 4px solid transparent;
            white-space: nowrap;
            overflow: hidden;
        }

        .nav-link:hover, .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-left-color: var(--accent-color);
        }

        .nav-link i {
            width: 24px;
            margin-right: 12px;
            font-size: 1.1rem;
            transition: all 0.3s;
            flex-shrink: 0;
        }

        .dropdown-menu {
            background-color: var(--dark-brown);
            border: none;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 0;
            padding: 0.5rem 0;
        }

        .dropdown-item {
            color: rgba(255, 255, 255, 0.85);
            padding: 0.6rem 1.5rem;
            transition: all 0.3s;
        }

        .dropdown-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 0;
            min-height: 100vh;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .main-content.expanded {
            margin-left: 80px;
        }

        /* Header */
        .top-header {
            background-color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
            flex-shrink: 0;
        }

        .header-title {
            font-weight: 600;
            color: var(--dark-brown);
            margin: 0;
            display: flex;
            align-items: center;
        }

        .header-title i {
            margin-right: 10px;
            color: var(--primary-color);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .header-icon-btn {
            background: none;
            border: none;
            position: relative;
            color: var(--text-light);
            font-size: 1.5rem;
            transition: all 0.3s;
            padding: 0.6rem;
            border-radius: 50%;
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .header-icon-btn:hover {
            background-color: rgba(139, 115, 85, 0.1);
            color: var(--primary-color);
        }

        .notification-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            background-color: #e53935;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.5rem;
            border-radius: 8px;
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
        }

        .user-profile:hover {
            background-color: rgba(139, 115, 85, 0.1);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--dark-brown));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        .user-role {
            font-size: 0.8rem;
            color: var(--text-light);
        }

        .user-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            min-width: 180px;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }

        .user-dropdown.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .user-dropdown-item {
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--text-dark);
            text-decoration: none;
            transition: all 0.2s;
            border-bottom: none;
        }

        .user-dropdown-item:hover {
            background-color: rgba(139, 115, 85, 0.05);
            color: var(--primary-color);
        }

        .user-dropdown-item i {
            width: 20px;
            text-align: center;
        }

        .logout-btn {
            background-color: var(--primary-color);
            border: none;
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background-color: var(--dark-brown);
            transform: translateY(-2px);
        }

        /* Financial Overview Section */
        .financial-overview {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .financial-card {
            flex: 1;
            min-width: 300px;
            background-color: white;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            padding: 1.5rem;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .financial-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }

        .financial-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
        }

        .financial-card.income::before {
            background: linear-gradient(90deg, var(--income-color), #4CAF50);
        }

        .financial-card.expense::before {
            background: linear-gradient(90deg, var(--expense-color), #EF5350);
        }

        .financial-header {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .financial-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-right: 1rem;
        }

        .financial-icon.income {
            background-color: rgba(46, 125, 50, 0.1);
            color: var(--income-color);
        }

        .financial-icon.expense {
            background-color: rgba(198, 40, 40, 0.1);
            color: var(--expense-color);
        }

        .financial-title {
            font-size: 1rem;
            color: var(--text-light);
            font-weight: 500;
        }

        .financial-value {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
        }

        .financial-value .currency {
            font-size: 1.5rem;
            margin-right: 0.3rem;
            color: var(--text-light);
        }

        /* Dashboard Cards */
        .dashboard-card {
            background-color: white;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            padding: 1.5rem;
            transition: all 0.3s;
            height: 100%;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }

        .dashboard-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
        }

        .dashboard-card.primary::before {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }

        .dashboard-card.success::before {
            background: linear-gradient(90deg, var(--success-color), #9CCC65);
        }

        .dashboard-card.warning::before {
            background: linear-gradient(90deg, var(--warning-color), #FFCC80);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }

        .card-icon.primary {
            background-color: rgba(139, 115, 85, 0.1);
            color: var(--primary-color);
        }

        .card-icon.success {
            background-color: rgba(124, 179, 66, 0.1);
            color: var(--success-color);
        }

        .card-icon.warning {
            background-color: rgba(255, 183, 77, 0.1);
            color: var(--warning-color);
        }

        .card-title {
            font-size: 0.9rem;
            color: var(--text-light);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .card-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stats-grid a {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .stats-grid a .dashboard-card {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stats-grid a .dashboard-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 20px rgba(139, 115, 85, 0.2);
        }

        .stats-grid a .dashboard-card::after {
            content: 'Klik untuk melihat detail';
            position: absolute;
            bottom: 10px;
            right: 10px;
            font-size: 0.7rem;
            color: var(--text-light);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .stats-grid a .dashboard-card:hover::after {
            opacity: 1;
        }

        /* Chart Container */
        .chart-container {
            background-color: white;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .chart-header {
            border-bottom: 1px solid var(--accent-color);
            padding-bottom: 1rem;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chart-header h3 {
            font-weight: 600;
            color: var(--text-dark);
            margin: 0;
            display: flex;
            align-items: center;
        }

        .chart-header h3 i {
            margin-right: 10px;
            color: var(--primary-color);
        }

        /* Table Styling */
        .table-container {
            background-color: white;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .table {
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid var(--accent-color);
            margin-bottom: 0;
        }

        .table thead {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .table th {
            border: none;
            font-weight: 600;
            padding: 1rem 0.75rem;
        }

        .table td {
            padding: 0.75rem;
            vertical-align: middle;
            border-color: var(--accent-color);
        }

        .table tbody tr {
            transition: background-color 0.2s;
        }

        .table tbody tr:hover {
            background-color: rgba(139, 115, 85, 0.05);
        }

        /* Activity Section */
        .activity-card {
            background-color: white;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .activity-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .activity-item {
            padding: 1rem 0;
            border-bottom: 1px solid var(--accent-color);
            display: flex;
            align-items: center;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            background-color: rgba(139, 115, 85, 0.1);
            color: var(--primary-color);
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .activity-time {
            font-size: 0.85rem;
            color: var(--text-light);
        }

        /* History Section */
        .history-card {
            background-color: white;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        /* Footer */
        .footer {
            background-color: var(--dark-brown);
            color: white;
            padding: 1.5rem 0;
            margin-top: auto;
            flex-shrink: 0;
            width: 100%;
            position: relative;
        }

        /* Responsive */
        @media (max-width: 992px) {

            .sidebar {
                width: 80px;
            }

            .sidebar .sidebar-brand-content {
                justify-content: center;
            }

            .sidebar .sidebar-brand h1 span,
            .sidebar .sidebar-brand p,
            .sidebar .nav-link span,
            .sidebar .nav-item .dropdown-toggle::after {
                display: none;
            }

            .sidebar .sidebar-brand i,
            .sidebar .nav-link i {
                margin-right: 0;
            }

            .main-content {
                margin-left: 80px;
            }

            .toggle-btn {
                display: none;
            }

            .user-info {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .financial-overview {
                flex-direction: column;
            }

            .financial-card {
                min-width: 100%;
            }

            .sidebar {
                width: 0;
                transform: translateX(-100%);
            }

            .sidebar.show {
                width: 280px;
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-menu-btn {
                display: block !important;
            }

            .header-actions {
                gap: 0.8rem;
            }

            .user-name {
                display: none;
            }

            .user-dropdown {
                right: -50px;
                min-width: 160px;
            }
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-right: 1rem;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-content">
                <div class="sidebar-logo">
                    <img src="{{ asset('images/logo_sahabatsenja.png') }}" alt="Logo Sahabat Senja">
                </div>
                <div class="sidebar-brand-text">
                    <h1>Sahabat Senja</h1>
                </div>
            </div>
            <div class="toggle-btn" id="toggleSidebar">
                <i class="fas fa-chevron-left"></i>
            </div>
        </div>

        <div class="sidebar-nav">
            <div class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.datalansia.index') }}?view=readonly" class="nav-link">
                    <i class="fas fa-user-friends"></i>
                    <span>Data Lansia</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.dataperawat.index') }}?view=readonly" class="nav-link">
                    <i class="fas fa-user-md"></i>
                    <span>Data Perawat</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-hand-holding-heart"></i>
                    <span>Donasi</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.keuangan.laporanpemasukan') }}" class="nav-link">
                    <i class="fas fa-chart-line"></i>
                    <span>Laporan Pemasukan</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.keuangan.laporanpengeluaran') }}" class="nav-link">
                    <i class="fas fa-chart-bar"></i>
                    <span>Laporan Pengeluaran</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.keuangan.grafikkeseluruhan') }}" class="nav-link">
                    <i class="fas fa-chart-pie"></i>
                    <span>Grafik Keseluruhan</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Header -->
        <div class="top-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="header-title">
                    <i class="fas fa-tachometer-alt"></i>Dashboard Admin
                </h1>
            </div>

            <div class="header-actions">
                <button class="header-icon-btn" id="notificationBtn">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">3</span>
                </button>

                <div class="user-profile" id="userProfile">
                    <div class="user-avatar">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="user-info">
                        <div class="user-name">Profil</div>
                        <div class="user-role">Admin</div>
                    </div>
                    <i class="fas fa-chevron-down"></i>

                    <!-- Dropdown Menu Profil - Hanya Edit Profil -->
                    <div class="user-dropdown" id="userDropdown">
                        <a href="{{ route('admin.profil.edit') }}" class="user-dropdown-item">
                            <i class="fas fa-user-edit"></i>
                            <span>Edit Profil</span>
                        </a>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="d-none d-md-block">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt me-2"></i>Keluar
                    </button>
                </form>
            </div>
        </div>

        <div class="container-fluid p-4 grow">
            <!-- Financial Overview -->
            <div class="financial-overview">
                <div class="financial-card income">
                    <div class="financial-header">
                        <div class="financial-icon income">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div>
                            <div class="financial-title">Total Pemasukkan</div>
                        </div>
                    </div>
                    <div class="financial-value">
                        <span class="currency">Rp</span>
                        15.250.000
                    </div>
                </div>

                <div class="financial-card expense">
                    <div class="financial-header">
                        <div class="financial-icon expense">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div>
                            <div class="financial-title">Total Pengeluaran</div>
                        </div>
                    </div>
                    <div class="financial-value">
                        <span class="currency">Rp</span>
                        8.750.000
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <a href="{{ route('admin.dataperawat.index') }}?view=readonly">
                    <div class="dashboard-card primary">
                        <div class="card-icon primary">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div class="card-title">Total Perawat</div>
                        <div class="card-value">{{ $stats['total_perawat'] }}</div>
                    </div>
                </a>

                <a href="{{ route('admin.datalansia.index') }}?view=readonly">
                    <div class="dashboard-card success">
                        <div class="card-icon success">
                            <i class="fas fa-user-friends"></i>
                        </div>
                        <div class="card-title">Total Lansia</div>
                        <div class="card-value">{{ $stats['total_lansia'] }}</div>
                    </div>
                </a>

                <div class="dashboard-card warning">
                    <div class="card-icon warning">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <div class="card-title">Donasi Untuk Lansia</div>
                    <div class="card-value">0</div>
                </div>
            </div>

            <!-- Grafik dan Aktivitas -->
            <div class="row">
                <!-- Grafik Pemasukan dan Pengeluaran -->
                <div class="col-lg-8">
                    <div class="chart-container">
                        <div class="chart-header">
                            <h3><i class="fas fa-chart-line"></i>Grafik Pemasukan dan Pengeluaran</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="combinedChart" height="100"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Aktivitas Terbaru -->
                <div class="col-lg-4">
                    <div class="activity-card">
                        <div class="chart-header">
                            <h3><i class="fas fa-clock"></i>Aktivitas Terbaru</h3>
                            <a href="#" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                        </div>
                        <ul class="activity-list">
                            <li class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-user-plus"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Data lansia baru ditambahkan</div>
                                    <div class="activity-time">2 jam yang lalu</div>
                                </div>
                            </li>
                            <li class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-edit"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Data lansia diperbarui</div>
                                    <div class="activity-time">5 jam yang lalu</div>
                                </div>
                            </li>
                            <li class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Donasi baru diterima</div>
                                    <div class="activity-time">Hari ini, 10:30</div>
                                </div>
                            </li>
                            <li class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-user-md"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Perawat baru bergabung</div>
                                    <div class="activity-time">Kemarin, 15:45</div>
                                </div>
                            </li>
                            <li class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-pills"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Stok obat diperbarui</div>
                                    <div class="activity-time">Kemarin, 09:20</div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer">
            <div class="container-fluid text-center">
                <p class="mb-0">&copy; 2025 Sahabat Senja. Sistem Informasi Layanan Panti Jompo Berbasis Website & Mobile.</p>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle Sidebar
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');

            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        });

        // Mobile Menu Toggle
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        });

        // Notification button functionality
        document.getElementById('notificationBtn').addEventListener('click', function() {
            alert('Fitur notifikasi akan ditampilkan di sini');
        });

        // User profile dropdown functionality
        const userProfile = document.getElementById('userProfile');
        const userDropdown = document.getElementById('userDropdown');

        userProfile.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdown.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function() {
            userDropdown.classList.remove('show');
        });

        // Prevent dropdown from closing when clicking inside it
        userDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');

            if (window.innerWidth <= 768 &&
                !sidebar.contains(event.target) &&
                !mobileMenuBtn.contains(event.target) &&
                sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
            }
        });

        // === GRAFIK GABUNGAN PEMASUKAN DAN PENGELUARAN ===
        const combinedChart = document.getElementById('combinedChart');
        if (combinedChart) {
            new Chart(combinedChart, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                    datasets: [
                        {
                            label: 'Pemasukan (Rp)',
                            data: [5250000, 4800000, 5200000, 5100000, 5300000, 5500000],
                            backgroundColor: 'rgba(25, 135, 84, 0.7)',
                            borderColor: 'rgba(25, 135, 84, 1)',
                            borderWidth: 1,
                            borderRadius: 5,
                            order: 2
                        },
                        {
                            label: 'Pengeluaran (Rp)',
                            data: [3100000, 2850000, 2800000, 2950000, 3000000, 2900000],
                            backgroundColor: 'rgba(220, 53, 69, 0.7)',
                            borderColor: 'rgba(220, 53, 69, 1)',
                            borderWidth: 1,
                            borderRadius: 5,
                            order: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                    return label;
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>
</body>
</html>
