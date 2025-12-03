<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pemasukan - Sahabat Senja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
    .sidebar.collapsed .nav-link span,
    .sidebar.collapsed .nav-item .dropdown-toggle::after {
        display: none;
    }

    .sidebar.collapsed .sidebar-brand i,
    .sidebar.collapsed .nav-link i {
        margin-right: 0;
    }

    .sidebar-brand {
        padding: 1.5rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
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
        font-size: 1.5rem;
        margin: 0;
        color: white;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sidebar-brand p {
        font-size: 0.8rem;
        color: rgba(255, 255, 255, 0.8)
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
        padding: 1rem 0;
    }

    .nav-item {
        margin-bottom: 0;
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
        text-decoration: none;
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
        font-size: 1.5rem; /* Diperbesar dari 1.2rem */
        transition: all 0.3s;
        padding: 0.6rem; /* Diperbesar dari 0.5rem */
        border-radius: 50%;
        width: 48px; /* Diperbesar dari 42px */
        height: 48px; /* Diperbesar dari 42px */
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
        top: 8px; /* Disesuaikan dengan ukuran tombol yang lebih besar */
        right: 8px; /* Disesuaikan dengan ukuran tombol yang lebih besar */
        background-color: #e53935;
        color: white;
        border-radius: 50%;
        width: 20px; /* Sedikit lebih besar */
        height: 20px; /* Sedikit lebih besar */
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

    /* Container */
    .container {
        padding: 2rem;
    }

    /* Laporan Section */
    .laporan-section {
        background: var(--card-bg);
        border-radius: 12px;
        padding: 0;
        margin-bottom: 25px;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        border: 1px solid var(--border-color);
        overflow: hidden;
        border-left: 4px solid var(--success-color);
    }

    .laporan-section:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 15px rgba(139, 69, 19, 0.15);
    }

    .laporan-header {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0;
    }

    .laporan-header h4 {
        margin: 0;
        font-weight: 600;
        font-size: 1.3rem;
    }

    .laporan-header h4 i {
        margin-right: 10px;
        color: white;
    }

    /* Tabel */
    .table {
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid var(--accent-color);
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

    /* Status badges */
    .badge-success {
        background: linear-gradient(135deg, var(--success-color), #32CD32);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .badge-warning {
        background: linear-gradient(135deg, var(--warning-color), #CD853F);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .badge-auto {
        background: linear-gradient(135deg, #1E90FF, #4169E1);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    /* Angka dengan warna tema */
    .amount-positive {
        color: var(--success-color);
        font-weight: 600;
    }

    .amount-negative {
        color: #8B0000;
        font-weight: 600;
    }

    /* Card Statistik */
    .stats-card {
        background: var(--card-bg);
        border-radius: 10px;
        padding: 20px;
        box-shadow: var(--card-shadow);
        border-left: 4px solid var(--accent-color);
        transition: all 0.3s ease;
    }

    .stats-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 12px rgba(139, 69, 19, 0.15);
    }

    .stats-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }

    .stats-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--primary-color);
        margin: 5px 0;
    }

    .stats-label {
        color: var(--text-light);
        font-size: 0.9rem;
    }

    /* Sistem Otomatis Info */
    .auto-system-info {
        background: linear-gradient(135deg, var(--cream-light), var(--cream-medium));
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .auto-system-info h6 {
        color: var(--primary-color);
        font-weight: 600;
        margin-bottom: 10px;
    }

    .auto-system-info ul {
        margin: 0;
        padding-left: 20px;
    }

    .auto-system-info li {
        color: var(--text-light);
        margin-bottom: 5px;
        font-size: 0.9rem;
    }

    /* Footer */
    .footer {
        background-color: var(--dark-brown);
        color: white;
        padding: 1.5rem 0;
        margin-top: auto;
        text-align: center;
        border-top: 1px solid var(--accent-color);
    }

    /* Responsive */
    @media (max-width: 992px) {
        .sidebar {
            width: 80px;
        }

        .sidebar .sidebar-brand h1 span,
        .sidebar .nav-link span {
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
    }

    @media (max-width: 768px) {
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

        .user-info {
            display: none;
        }

        .laporan-header {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }

        .container {
            padding: 0 1rem;
        }
    }

    .mobile-menu-btn {
        display: none;
        background: none;
        border: none;
        font-size: 1.5rem;
        color: white;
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
                <a href="{{ route('admin.dashboard') }}" class="nav-link">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.datalansia.index') }}" class="nav-link">
                    <i class="fas fa-user-friends"></i>
                    <span>Data Lansia</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.dataperawat.index') }}" class="nav-link">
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
                <a href="{{ route('admin.keuangan.laporanpemasukan') }}" class="nav-link active">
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
                    <i class="fas fa-chart-line"></i>Laporan Pemasukan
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
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt me-2"></i>Keluar
                    </button>
                </form>
            </div>
        </div>

        <div class="container">
            <!-- Laporan Bulanan Otomatis -->
            <div class="laporan-section">
                <div class="laporan-header">
                    <h4><i class="fas fa-money-bill-wave me-2"></i>Laporan Pemasukan September 2025</h4>
                    <span class="badge-auto"><i class="fas fa-robot me-1"></i>Dihasilkan Otomatis</span>
                </div>

                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Sumber Pemasukan</th>
                                    <th>Jenis</th>
                                    <th>Nominal (Rp)</th>
                                    <th>Status</th>
                                    <th>Metode</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>01/09/2025</td>
                                    <td>Iuran Rutin Lansia</td>
                                    <td>Iuran Bulanan</td>
                                    <td class="amount-positive">1.250.000</td>
                                    <td><span class="badge-auto">Auto</span></td>
                                    <td>Transfer Otomatis</td>
                                </tr>
                                <tr>
                                    <td>05/09/2025</td>
                                    <td>PT. Sejahtera Abadi</td>
                                    <td>Donasi Perusahaan</td>
                                    <td class="amount-positive">3.000.000</td>
                                    <td><span class="badge-auto">Auto</span></td>
                                    <td>Transfer Berjadwal</td>
                                </tr>
                                <tr>
                                    <td>10/09/2025</td>
                                    <td>Yayasan Peduli Lansia</td>
                                    <td>Bantuan Rutin</td>
                                    <td class="amount-positive">2.500.000</td>
                                    <td><span class="badge-auto">Auto</span></td>
                                    <td>Transfer Otomatis</td>
                                </tr>
                                <tr>
                                    <td>15/09/2025</td>
                                    <td>Donatur Tetap - Bpk. Ahmad</td>
                                    <td>Donasi Perorangan</td>
                                    <td class="amount-positive">500.000</td>
                                    <td><span class="badge-auto">Auto</span></td>
                                    <td>Auto Debit</td>
                                </tr>
                                <tr>
                                    <td>20/09/2025</td>
                                    <td>Acara Amal Komunitas</td>
                                    <td>Donasi Event</td>
                                    <td class="amount-positive">750.000</td>
                                    <td><span class="badge-success">Manual</span></td>
                                    <td>Transfer Manual</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr style="background-color: var(--cream-medium);">
                                    <td colspan="3" class="fw-bold">Total Pemasukan September 2025:</td>
                                    <td class="amount-positive fw-bold">8.000.000</td>
                                    <td colspan="2" class="text-end">
                                        <small class="text-muted">*Auto: Diproses otomatis oleh sistem</small>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Laporan Bulan Sebelumnya -->
            <div class="laporan-section">
                <div class="laporan-header">
                    <h4><i class="fas fa-money-bill-wave me-2"></i>Laporan Pemasukan Agustus 2025</h4>
                    <span class="badge-auto"><i class="fas fa-robot me-1"></i>Dihasilkan Otomatis</span>
                </div>

                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Sumber Pemasukan</th>
                                    <th>Jenis</th>
                                    <th>Nominal (Rp)</th>
                                    <th>Status</th>
                                    <th>Metode</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>01/08/2025</td>
                                    <td>Iuran Rutin Lansia</td>
                                    <td>Iuran Bulanan</td>
                                    <td class="amount-positive">1.200.000</td>
                                    <td><span class="badge-auto">Auto</span></td>
                                    <td>Transfer Otomatis</td>
                                </tr>
                                <tr>
                                    <td>05/08/2025</td>
                                    <td>PT. Sejahtera Abadi</td>
                                    <td>Donasi Perusahaan</td>
                                    <td class="amount-positive">3.000.000</td>
                                    <td><span class="badge-auto">Auto</span></td>
                                    <td>Transfer Berjadwal</td>
                                </tr>
                                <tr>
                                    <td>12/08/2025</td>
                                    <td>Donasi Masyarakat</td>
                                    <td>Donasi Umum</td>
                                    <td class="amount-positive">450.000</td>
                                    <td><span class="badge-success">Manual</span></td>
                                    <td>Kas</td>
                                </tr>
                                <tr>
                                    <td>25/08/2025</td>
                                    <td>Yayasan Peduli Lansia</td>
                                    <td>Bantuan Rutin</td>
                                    <td class="amount-positive">2.500.000</td>
                                    <td><span class="badge-auto">Auto</span></td>
                                    <td>Transfer Otomatis</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr style="background-color: var(--cream-medium);">
                                    <td colspan="3" class="fw-bold">Total Pemasukan Agustus 2025:</td>
                                    <td class="amount-positive fw-bold">7.150.000</td>
                                    <td colspan="2"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <footer class="footer">
            <div class="container text-center">
                <p class="mb-0">&copy; 2025 Sahabat Senja. Sistem Informasi Panti Jompo Berbasis Website & Mobile.</p>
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

        // Auto-refresh data setiap 30 detik (simulasi)
        setInterval(function() {
            console.log('Memperbarui data pemasukan otomatis...');
            // Di sini akan ada kode untuk mengambil data terbaru dari server
        }, 30000);
    </script>
</body>
</html>
