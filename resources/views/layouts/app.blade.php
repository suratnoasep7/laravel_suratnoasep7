<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Informasi Pemerintah')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1e3a8a;
            --secondary-color: #dc2626;
            --gold-color: #fbbf24;
            --sidebar-width: 280px;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f1f5f9;
        }

        /* Navbar Styles */
        .navbar-custom {
            background: linear-gradient(135deg, #1e3a8a 0%, #dc2626 100%);
            box-shadow: 0 2px 8px rgba(0,0,0,.2);
            padding: 0.75rem 0;
            border-bottom: 3px solid #fbbf24;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: white !important;
        }

        .logo-container {
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 4px rgba(0,0,0,.2);
        }

        .logo-container i {
            font-size: 1.5rem;
            background: linear-gradient(135deg, #1e3a8a 0%, #dc2626 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .brand-title {
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .brand-subtitle {
            font-size: 0.7rem;
            opacity: 0.9;
            font-weight: 400;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 73px;
            left: 0;
            height: calc(100vh - 73px);
            width: var(--sidebar-width);
            background: white;
            box-shadow: 2px 0 8px rgba(0,0,0,.1);
            padding: 1.5rem 0;
            overflow-y: auto;
            transition: transform 0.3s ease;
            z-index: 1000;
            border-right: 2px solid #e2e8f0;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        .sidebar.collapsed {
            transform: translateX(-100%);
        }

        .sidebar-header {
            padding: 0 1.5rem 1rem;
            border-bottom: 2px solid #e2e8f0;
            margin-bottom: 1rem;
        }

        .sidebar-header h6 {
            color: #1e3a8a;
            font-weight: 700;
            font-size: 0.75rem;
            letter-spacing: 1px;
            margin-bottom: 0;
        }

        .sidebar-section {
            margin-bottom: 1.5rem;
        }

        .sidebar-section-title {
            padding: 0 1.5rem;
            margin-bottom: 0.5rem;
            color: #64748b;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.875rem 1.5rem;
            color: #475569;
            text-decoration: none;
            transition: all 0.3s;
            gap: 0.875rem;
            position: relative;
        }

        .sidebar-link:hover {
            background: linear-gradient(90deg, #f1f5f9 0%, transparent 100%);
            color: #1e3a8a;
            padding-left: 2rem;
        }

        .sidebar-link.active {
            background: linear-gradient(90deg, #dbeafe 0%, transparent 100%);
            color: #1e3a8a;
            font-weight: 600;
            border-left: 4px solid #1e3a8a;
        }

        .sidebar-link.active::after {
            content: '';
            position: absolute;
            right: 1rem;
            width: 8px;
            height: 8px;
            background: #fbbf24;
            border-radius: 50%;
        }

        .sidebar-link i {
            font-size: 1.1rem;
            width: 28px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            transition: margin-left 0.3s ease;
            min-height: calc(100vh - 73px);
        }

        .main-content.expanded {
            margin-left: 0;
        }

        /* Page Header */
        .page-header {
            background: white;
            padding: 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,.1);
            margin-bottom: 2rem;
            border-left: 4px solid #1e3a8a;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1e3a8a;
            margin: 0;
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 0.5rem 0 0 0;
        }

        .breadcrumb-item.active {
            color: #64748b;
        }

        /* Card Styles */
        .card-custom {
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,.1);
            margin-bottom: 1.5rem;
            border-top: 3px solid #1e3a8a;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: white;
            border-radius: 0.5rem 0.5rem 0 0;
            padding: 1rem 1.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-header-icon {
            width: 35px;
            height: 35px;
            background: rgba(255,255,255,0.2);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Alert Styles */
        .alert {
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,.1);
            padding: 1rem 1.25rem;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .alert-danger {
            background-color: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #dc2626;
        }

        .alert-warning {
            background-color: #fef3c7;
            color: #92400e;
            border-left: 4px solid #f59e0b;
        }

        .alert-info {
            background-color: #dbeafe;
            color: #1e40af;
            border-left: 4px solid #3b82f6;
        }

        /* User Dropdown */
        .user-dropdown {
            background: rgba(255,255,255,0.15);
            border-radius: 2rem;
            padding: 0.5rem 1rem;
            transition: all 0.3s;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .user-dropdown:hover {
            background: rgba(255,255,255,0.25);
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: white;
            color: #1e3a8a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-right: 0.5rem;
            border: 2px solid #fbbf24;
            font-size: 0.9rem;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,.1);
            border-radius: 0.5rem;
            margin-top: 0.5rem;
        }

        .dropdown-item {
            padding: 0.75rem 1.25rem;
            transition: all 0.3s;
        }

        .dropdown-item:hover {
            background-color: #f1f5f9;
            color: #1e3a8a;
        }

        .dropdown-divider {
            border-color: #e2e8f0;
        }

        /* Toggle Sidebar Button */
        .toggle-sidebar-btn {
            position: fixed;
            top: 87px;
            left: var(--sidebar-width);
            background: white;
            border: 2px solid #1e3a8a;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            box-shadow: 0 2px 8px rgba(0,0,0,.2);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1001;
            transition: left 0.3s ease;
            cursor: pointer;
            color: #1e3a8a;
        }

        .toggle-sidebar-btn:hover {
            background: #1e3a8a;
            color: white;
        }

        .toggle-sidebar-btn.collapsed {
            left: 10px;
        }

        /* Footer */
        .footer {
            background: white;
            padding: 1.5rem 0;
            margin-top: 3rem;
            box-shadow: 0 -2px 8px rgba(0,0,0,.1);
            border-top: 3px solid #1e3a8a;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.5rem;
        }

        .footer-logo i {
            font-size: 1.5rem;
            color: #1e3a8a;
        }

        .footer-text {
            color: #64748b;
            font-size: 0.875rem;
        }

        .footer-links a {
            color: #64748b;
            text-decoration: none;
            font-size: 0.875rem;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: #1e3a8a;
        }

        /* Badge Official */
        .badge-official {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #78350f;
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* Loading Spinner */
        .spinner-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(30, 58, 138, 0.7);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .spinner-content {
            text-align: center;
            color: white;
        }

        .spinner-content .spinner-border {
            width: 3.5rem;
            height: 3.5rem;
            border-width: 0.4rem;
        }

        /* Stats Card */
        .stats-card {
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,.1);
            padding: 1.5rem;
            border-left: 4px solid;
            background: white;
        }

        .stats-card.primary {
            border-left-color: #1e3a8a;
        }

        .stats-card.success {
            border-left-color: #10b981;
        }

        .stats-card.warning {
            border-left-color: #f59e0b;
        }

        .stats-card.danger {
            border-left-color: #dc2626;
        }

        /* Button Styles */
        .btn-primary {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            border: none;
            font-weight: 600;
            padding: 0.625rem 1.5rem;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0,0,0,.2);
        }

        .btn-secondary {
            background: #64748b;
            border: none;
            font-weight: 600;
        }

        .btn-secondary:hover {
            background: #475569;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .toggle-sidebar-btn {
                left: 10px;
            }

            .brand-text {
                display: none;
            }
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Notification Badge */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc2626;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.65rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Loading Overlay -->
    <div class="spinner-overlay" id="loadingSpinner">
        <div class="spinner-content">
            <div class="spinner-border text-light" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3 mb-0">Memproses data...</p>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('rumah-sakit.index') }}">
                <div class="logo-container">
                    <i class="fas fa-landmark"></i>
                </div>
                <div class="brand-text">
                    <span class="brand-title">PEMERINTAH RI</span>
                    <span class="brand-subtitle">Sistem Informasi</span>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                    <!-- Notification Icon -->
                    <li class="nav-item me-3">
                        <a class="nav-link position-relative" href="#">
                            <i class="fas fa-bell fa-lg"></i>
                            <span class="notification-badge">3</span>
                        </a>
                    </li>

                    <!-- User Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle user-dropdown" href="#" role="button" data-bs-toggle="dropdown">
                            <span class="user-avatar">{{ strtoupper(substr(Auth::user()->username, 0, 1)) }}</span>
                            <span class="d-none d-md-inline">{{ Auth::user()->username }}</span>
                            <span class="badge-official ms-2 d-none d-lg-inline">PEGAWAI</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-bold text-primary">{{ Auth::user()->username }}</div>
                                <small class="text-muted">Administrator</small>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user me-2 text-primary"></i> Profil Saya
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-id-card me-2 text-primary"></i> Data Kepegawaian
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-cog me-2 text-primary"></i> Pengaturan
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i> Keluar Sistem
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @auth
    <!-- Toggle Sidebar Button -->
    <button class="toggle-sidebar-btn" id="toggleSidebar" onclick="toggleSidebar()" title="Toggle Menu">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h6>MENU NAVIGASI</h6>
        </div>

        <!-- Main Menu Section -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">Menu Utama</div>
            <nav>
                <a href="{{ route('rumah-sakit.index') }}" class="sidebar-link {{ request()->routeIs('rumah-sakit.*') ? 'active' : '' }}">
                    <i class="fas fa-hospital-alt"></i>
                    <span>Rumah Sakit</span>
                </a>
                <a href="{{ route('pasien.index') }}" class="sidebar-link {{ request()->routeIs('pasien.*') ? 'active' : '' }}">
                    <i class="fas fa-user-injured"></i>
                    <span>Data Pasien</span>
                </a>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-users"></i>
                    <span>SDM & Kepegawaian</span>
                </a>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-calendar-check"></i>
                    <span>Jadwal & Agenda</span>
                </a>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-file-medical-alt"></i>
                    <span>Rekam Medis</span>
                </a>
            </nav>
        </div>

        <!-- Reports Section -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">Laporan & Analisis</div>
            <nav>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard Analytics</span>
                </a>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-file-alt"></i>
                    <span>Laporan Berkala</span>
                </a>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-chart-pie"></i>
                    <span>Statistik</span>
                </a>
            </nav>
        </div>

        <!-- Settings Section -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">Pengaturan</div>
            <nav>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-cog"></i>
                    <span>Konfigurasi Sistem</span>
                </a>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-user-shield"></i>
                    <span>Manajemen Pengguna</span>
                </a>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-database"></i>
                    <span>Backup & Restore</span>
                </a>
            </nav>
        </div>

        <!-- Support Section -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">Bantuan & Dukungan</div>
            <nav>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-book"></i>
                    <span>Panduan Pengguna</span>
                </a>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-question-circle"></i>
                    <span>FAQ</span>
                </a>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-phone-alt"></i>
                    <span>Hubungi Support</span>
                </a>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-info-circle"></i>
                    <span>Tentang Sistem</span>
                </a>
            </nav>
        </div>
    </aside>
    @endauth

    <!-- Main Content -->
    <div class="main-content {{ auth()->guest() ? 'expanded' : '' }}" id="mainContent" style="{{ auth()->guest() ? 'margin-left: 0;' : '' }}">
        @auth
        <div style="height: 73px;"></div>
        @endif

        <!-- Alerts -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <strong>Berhasil!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Kesalahan!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Peringatan!</strong> {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Informasi!</strong> {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')

        <!-- Footer -->
        @auth
        <footer class="footer">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="footer-logo">
                            <i class="fas fa-landmark"></i>
                            <div>
                                <div class="fw-bold text-primary">Pemerintah Republik Indonesia</div>
                                <small class="footer-text">Sistem Informasi Manajemen</small>
                            </div>
                        </div>
                        <p class="footer-text mb-0 mt-2">
                            &copy; {{ date('Y') }} Pemerintah RI. Hak Cipta Dilindungi Undang-Undang.
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                        <div class="footer-links mb-2">
                            <a href="#" class="me-3"><i class="fas fa-shield-alt me-1"></i> Kebijakan Privasi</a>
                            <a href="#" class="me-3"><i class="fas fa-file-contract me-1"></i> Syarat & Ketentuan</a>
                            <a href="#"><i class="fas fa-question-circle me-1"></i> Bantuan</a>
                        </div>
                        <p class="footer-text mb-0">
                            <span class="badge bg-primary">Version 1.0.0</span>
                            <span class="ms-2">Build: {{ date('Y.m.d') }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </footer>
        @endauth
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // CSRF Token Setup
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Toggle Sidebar Function
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const toggleBtn = document.getElementById('toggleSidebar');

            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
            toggleBtn.classList.toggle('collapsed');

            // Save state to localStorage
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        }

        // Restore sidebar state on load
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (sidebarCollapsed) {
                toggleSidebar();
            }
        });

        // Auto dismiss alerts after 5 seconds
        setTimeout(function() {
            $('.alert').not('.alert-permanent').fadeOut('slow', function() {
                $(this).remove();
            });
        }, 5000);

        // Loading Spinner Functions
        function showLoading() {
            document.getElementById('loadingSpinner').style.display = 'flex';
        }

        function hideLoading() {
            document.getElementById('loadingSpinner').style.display = 'none';
        }

        // Show loading on AJAX requests
        $(document).ajaxStart(function() {
            showLoading();
        }).ajaxStop(function() {
            hideLoading();
        });

        // Smooth scroll to top button
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 100) {
                if (!document.getElementById('scrollTopBtn')) {
                    const btn = document.createElement('button');
                    btn.id = 'scrollTopBtn';
                    btn.innerHTML = '<i class="fas fa-arrow-up"></i>';
                    btn.className = 'btn btn-primary rounded-circle shadow';
                    btn.style.cssText = 'position: fixed; bottom: 20px; right: 20px; z-index: 1000; width: 45px; height: 45px; border: 2px solid #fbbf24;';
                    btn.onclick = function() {
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    };
                    document.body.appendChild(btn);
                }
            } else {
                const btn = document.getElementById('scrollTopBtn');
                if (btn) btn.remove();
            }
        });

        // Responsive sidebar for mobile
        if (window.innerWidth <= 768) {
            const sidebar = document.getElementById('sidebar');
            if (sidebar) {
                sidebar.classList.add('collapsed');
            }
        }

        // Close sidebar on mobile when clicking outside
        // Close sidebar on mobile when clicking outside
        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 768) {
                const sidebar = document.getElementById('sidebar');
                const toggleBtn = document.getElementById('toggleSidebar');
                const isClickInsideSidebar = sidebar && sidebar.contains(event.target);
                const isClickOnToggle = toggleBtn && toggleBtn.contains(event.target);

                if (!isClickInsideSidebar && !isClickOnToggle && sidebar && !sidebar.classList.contains('collapsed')) {
                    toggleSidebar();
                }
            }
        });

        // Highlight active menu based on current URL
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const sidebarLinks = document.querySelectorAll('.sidebar-link');

            sidebarLinks.forEach(link => {
                const linkPath = new URL(link.href).pathname;
                if (currentPath.includes(linkPath) && linkPath !== '/') {
                    link.classList.add('active');
                }
            });
        });

        // Confirmation dialog for logout
        document.addEventListener('DOMContentLoaded', function() {
            const logoutForm = document.querySelector('form[action*="logout"]');
            if (logoutForm) {
                logoutForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    if (confirm('Apakah Anda yakin ingin keluar dari sistem?')) {
                        this.submit();
                    }
                });
            }
        });

        // Tooltip initialization
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Session timeout warning (30 minutes)
        let sessionTimeout;
        let sessionWarningTimeout;

        function resetSessionTimer() {
            clearTimeout(sessionTimeout);
            clearTimeout(sessionWarningTimeout);

            // Warning 5 minutes before timeout
            sessionWarningTimeout = setTimeout(function() {
                showSessionWarning();
            }, 25 * 60 * 1000); // 25 minutes

            // Timeout after 30 minutes
            sessionTimeout = setTimeout(function() {
                window.location.href = '{{ route("logout") }}';
            }, 30 * 60 * 1000); // 30 minutes
        }

        function showSessionWarning() {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-warning alert-dismissible fade show position-fixed';
            alertDiv.style.cssText = 'top: 90px; right: 20px; z-index: 9999; min-width: 300px;';
            alertDiv.innerHTML = `
                <i class="fas fa-clock me-2"></i>
                <strong>Peringatan Sesi!</strong><br>
                <small>Sesi Anda akan berakhir dalam 5 menit. Silakan lakukan aktivitas untuk melanjutkan.</small>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(alertDiv);

            setTimeout(() => {
                alertDiv.remove();
            }, 10000);
        }

        // Reset timer on user activity
        @auth
        document.addEventListener('mousemove', resetSessionTimer);
        document.addEventListener('keypress', resetSessionTimer);
        document.addEventListener('click', resetSessionTimer);
        resetSessionTimer(); // Initialize
        @endauth

        // Print function
        function printPage() {
            window.print();
        }

        // Export to PDF function (requires additional library in production)
        function exportToPDF() {
            alert('Fitur ekspor PDF akan segera tersedia.');
        }

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + K to toggle sidebar
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                toggleSidebar();
            }

            // Ctrl/Cmd + H to go home
            if ((e.ctrlKey || e.metaKey) && e.key === 'h') {
                e.preventDefault();
                window.location.href = '{{ route("rumah-sakit.index") }}';
            }
        });

        // Form validation enhancement
        (function () {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation')
            Array.prototype.slice.call(forms).forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
        })();

        // Auto-save form data to localStorage
        function autoSaveForm(formId) {
            const form = document.getElementById(formId);
            if (!form) return;

            const formInputs = form.querySelectorAll('input, textarea, select');

            // Load saved data
            formInputs.forEach(input => {
                const savedValue = localStorage.getItem(formId + '_' + input.name);
                if (savedValue && input.type !== 'password') {
                    input.value = savedValue;
                }
            });

            // Save on change
            formInputs.forEach(input => {
                input.addEventListener('change', function() {
                    if (this.type !== 'password') {
                        localStorage.setItem(formId + '_' + this.name, this.value);
                    }
                });
            });

            // Clear on submit
            form.addEventListener('submit', function() {
                formInputs.forEach(input => {
                    localStorage.removeItem(formId + '_' + input.name);
                });
            });
        }

        // Double-click prevention on buttons
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('button[type="submit"]');
            buttons.forEach(button => {
                button.addEventListener('click', function() {
                    if (this.disabled) return;
                    this.disabled = true;
                    setTimeout(() => {
                        this.disabled = false;
                    }, 2000);
                });
            });
        });

        // Table search functionality
        function searchTable(inputId, tableId) {
            const input = document.getElementById(inputId);
            const table = document.getElementById(tableId);

            if (!input || !table) return;

            input.addEventListener('keyup', function() {
                const filter = this.value.toUpperCase();
                const rows = table.getElementsByTagName('tr');

                for (let i = 1; i < rows.length; i++) {
                    let txtValue = rows[i].textContent || rows[i].innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        rows[i].style.display = '';
                    } else {
                        rows[i].style.display = 'none';
                    }
                }
            });
        }

        // Copy to clipboard function
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                showToast('success', 'Berhasil disalin ke clipboard!');
            }, function() {
                showToast('error', 'Gagal menyalin ke clipboard!');
            });
        }

        // Toast notification
        function showToast(type, message) {
            const toastHtml = `
                <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0" role="alert" style="position: fixed; top: 90px; right: 20px; z-index: 9999;">
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                            ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
            `;

            const toastContainer = document.createElement('div');
            toastContainer.innerHTML = toastHtml;
            document.body.appendChild(toastContainer);

            const toastElement = toastContainer.querySelector('.toast');
            const toast = new bootstrap.Toast(toastElement, { delay: 3000 });
            toast.show();

            toastElement.addEventListener('hidden.bs.toast', function() {
                toastContainer.remove();
            });
        }

        // Dark mode toggle (optional)
        function toggleDarkMode() {
            document.body.classList.toggle('dark-mode');
            const isDarkMode = document.body.classList.contains('dark-mode');
            localStorage.setItem('darkMode', isDarkMode);
        }

        // Load dark mode preference
        if (localStorage.getItem('darkMode') === 'true') {
            document.body.classList.add('dark-mode');
        }

        // Format number as currency
        function formatCurrency(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(number);
        }

        // Format date
        function formatDate(date) {
            return new Intl.DateTimeFormat('id-ID', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            }).format(new Date(date));
        }

        // Confirm before delete
        function confirmDelete(message = 'Apakah Anda yakin ingin menghapus data ini?') {
            return confirm(message);
        }

        // Initialize all tooltips and popovers
        document.addEventListener('DOMContentLoaded', function() {
            // Tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Popovers
            var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            popoverTriggerList.map(function (popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });
        });

        // Browser compatibility check
        function checkBrowserCompatibility() {
            const isIE = /*@cc_on!@*/false || !!document.documentMode;
            if (isIE) {
                alert('Browser Anda tidak didukung. Silakan gunakan browser modern seperti Chrome, Firefox, atau Edge.');
            }
        }
        checkBrowserCompatibility();

        console.log('%c🏛️ Sistem Informasi Pemerintah RI', 'color: #1e3a8a; font-size: 20px; font-weight: bold;');
        console.log('%c⚠️ PERINGATAN: Sistem ini hanya untuk pengguna yang berwenang!', 'color: #dc2626; font-size: 14px; font-weight: bold;');
    </script>

    @stack('scripts')
</body>
</html>
