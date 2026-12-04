<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') – {{ $siteSettings['site_title'] ?? 'MS Solutions' }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="icon" href="{{ $siteFaviconUrl ?? asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ $siteFaviconUrl ?? asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ $siteLogoUrl ?? asset('images/logo.svg') }}">

    <!-- Google Fonts & FontAwesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #06e2eb;
            --primary-dark: #009ca3;
            --accent-purple: #8b5cf6;
            --accent-pink: #ec4899;
            --accent-emerald: #10b981;
            --accent-amber: #f59e0b;
            --sidebar-bg: #0b1124;
            --main-bg: #0e1529;
            --card-bg: rgba(24, 34, 61, 0.85);
            --border-color: rgba(255, 255, 255, 0.1);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        body {
            font-family: 'Lexend', sans-serif;
            background:
                radial-gradient(circle at 12% 10%, rgba(6, 226, 235, 0.14), transparent 36%),
                radial-gradient(circle at 88% 12%, rgba(139, 92, 246, 0.16), transparent 38%),
                radial-gradient(circle at 75% 88%, rgba(236, 72, 153, 0.11), transparent 40%),
                var(--main-bg);
            background-attachment: fixed;
            color: var(--text-main);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .text-muted {
            color: #9fb0cc !important;
        }

        /* Layout Structure */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .admin-sidebar {
            width: 276px;
            background: linear-gradient(180deg, #0b1124 0%, #111833 55%, #0d1329 100%);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 6px 0 30px rgba(0, 0, 0, 0.35);
        }

        .sidebar-brand {
            padding: 20px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--border-color);
            background: linear-gradient(135deg, rgba(6, 226, 235, 0.12) 0%, rgba(139, 92, 246, 0.12) 100%);
        }

        .sidebar-brand-logo {
            background: rgba(255, 255, 255, 0.95);
            padding: 6px 10px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            max-width: 112px;
        }

        .sidebar-brand-logo img {
            max-height: 30px;
            max-width: 96px;
            object-fit: contain;
        }

        .sidebar-brand .brand-title {
            font-size: 0.98rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
        }

        .sidebar-brand .brand-badge {
            font-size: 0.62rem;
            background: linear-gradient(135deg, #06e2eb 0%, #8b5cf6 55%, #ec4899 100%);
            color: #ffffff;
            padding: 2px 8px;
            border-radius: 20px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
            margin-top: 3px;
        }

        .sidebar-menu {
            padding: 14px 12px;
            flex-grow: 1;
            overflow-y: auto;
        }

        .menu-category {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #7c90b5;
            padding: 12px 14px 6px;
        }

        .nav-item-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 5px;
            transition: all 0.22s ease;
        }

        .nav-icon-badge {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.92rem;
            flex-shrink: 0;
            transition: transform 0.2s ease;
        }

        .nav-icon-cyan { background: rgba(6, 226, 235, 0.16); color: #22d3ee; }
        .nav-icon-violet { background: rgba(139, 92, 246, 0.18); color: #c084fc; }
        .nav-icon-emerald { background: rgba(16, 185, 129, 0.18); color: #34d399; }
        .nav-icon-amber { background: rgba(245, 158, 11, 0.18); color: #fbbf24; }
        .nav-icon-pink { background: rgba(236, 72, 153, 0.18); color: #f472b6; }
        .nav-icon-sky { background: rgba(56, 189, 248, 0.18); color: #38bdf8; }
        .nav-icon-rose { background: rgba(244, 63, 94, 0.18); color: #fb7185; }
        .nav-icon-indigo { background: rgba(99, 102, 241, 0.2); color: #818cf8; }

        .nav-item-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.07);
            transform: translateX(4px);
        }

        .nav-item-link:hover .nav-icon-badge {
            transform: scale(1.08);
        }

        .nav-item-link.active {
            color: #ffffff;
            background: linear-gradient(135deg, #06b6d4 0%, #6366f1 55%, #ec4899 100%);
            font-weight: 600;
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
        }

        .nav-item-link.active .nav-icon-badge {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }

        .nav-item-link .badge-counter {
            margin-left: auto;
            background: linear-gradient(135deg, #f43f5e, #fb7185);
            color: white;
            font-size: 0.72rem;
            padding: 2px 8px;
            border-radius: 20px;
            font-weight: 700;
        }

        /* Sidebar User Card */
        .sidebar-footer {
            padding: 14px 16px;
            border-top: 1px solid var(--border-color);
            background: rgba(11, 17, 36, 0.85);
        }

        .user-profile-widget {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar-circle {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #06e2eb 0%, #8b5cf6 55%, #ec4899 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: #ffffff;
            font-size: 1.05rem;
            box-shadow: 0 4px 14px rgba(139, 92, 246, 0.4);
            flex-shrink: 0;
        }

        /* Main Content Container */
        .admin-main {
            margin-left: 276px;
            flex-grow: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        /* Top Navbar */
        .admin-topbar {
            height: 72px;
            background: rgba(15, 23, 46, 0.78);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-color);
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .btn-sidebar-toggle {
            display: none;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            border-radius: 10px;
            padding: 7px 12px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* Content Body */
        .admin-content {
            padding: 28px;
            flex-grow: 1;
        }

        /* Custom Cards */
        .admin-card {
            background: var(--card-bg);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid var(--border-color);
            border-radius: 18px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .admin-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255, 255, 255, 0.03);
            gap: 12px;
            flex-wrap: wrap;
        }

        .admin-card-header.header-cyan {
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.22) 0%, rgba(59, 130, 246, 0.14) 100%);
            border-bottom-color: rgba(6, 226, 235, 0.25);
        }

        .admin-card-header.header-emerald {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.22) 0%, rgba(6, 182, 212, 0.14) 100%);
            border-bottom-color: rgba(16, 185, 129, 0.25);
        }

        .admin-card-header.header-rose {
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.22) 0%, rgba(139, 92, 246, 0.18) 100%);
            border-bottom-color: rgba(236, 72, 153, 0.28);
        }

        .admin-card-header.header-indigo {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.22) 0%, rgba(168, 85, 247, 0.14) 100%);
            border-bottom-color: rgba(129, 140, 248, 0.25);
        }

        .admin-card-header h5 {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 700;
            color: #fff;
        }

        .admin-card-body {
            padding: 24px;
        }

        /* Buttons & Forms */
        .btn-theme-primary {
            background: linear-gradient(135deg, #06e2eb 0%, #3b82f6 55%, #8b5cf6 100%);
            border: none;
            color: #ffffff;
            font-weight: 600;
            padding: 9px 20px;
            border-radius: 12px;
            transition: all 0.22s ease;
            box-shadow: 0 6px 18px rgba(59, 130, 246, 0.35);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-theme-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(139, 92, 246, 0.45);
            color: #ffffff;
        }

        .btn-theme-rose {
            background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%);
            border: none;
            color: #ffffff;
            font-weight: 600;
            padding: 9px 20px;
            border-radius: 12px;
            transition: all 0.22s ease;
            box-shadow: 0 6px 18px rgba(236, 72, 153, 0.35);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-theme-rose:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(236, 72, 153, 0.5);
            color: #ffffff;
        }

        .btn-theme-emerald {
            background: linear-gradient(135deg, #10b981 0%, #06b6d4 100%);
            border: none;
            color: #ffffff;
            font-weight: 600;
            padding: 9px 20px;
            border-radius: 12px;
            transition: all 0.22s ease;
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.35);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-theme-emerald:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(16, 185, 129, 0.5);
            color: #ffffff;
        }

        .form-control, .form-select {
            background-color: rgba(11, 17, 36, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #fff;
            border-radius: 12px;
            padding: 10px 14px;
        }

        .form-control::placeholder {
            color: #64748b;
        }

        .form-control:focus, .form-select:focus {
            background-color: #0b1124;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(6, 226, 235, 0.2);
            color: #fff;
        }

        .form-label {
            font-size: 0.84rem;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 6px;
        }

        .upload-dropzone {
            border: 2px dashed rgba(6, 226, 235, 0.38);
            background: rgba(11, 17, 36, 0.55);
            border-radius: 16px;
            padding: 18px;
            transition: all 0.25s ease;
        }

        .upload-dropzone:hover {
            border-color: #06e2eb;
            background: rgba(6, 226, 235, 0.07);
        }

        /* Tables */
        .admin-table {
            color: var(--text-main);
            margin-bottom: 0;
            vertical-align: middle;
        }

        .admin-table th {
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #9fb0cc;
            border-bottom: 1px solid var(--border-color);
            padding: 12px 16px;
            background: rgba(11, 17, 36, 0.55);
        }

        .admin-table td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border-color);
            background: transparent;
            color: #e2e8f0;
        }

        .admin-table tr:hover td {
            background: rgba(255, 255, 255, 0.03);
        }

        /* Badges */
        .badge-cyan {
            background: rgba(6, 226, 235, 0.16);
            color: #22d3ee;
            border: 1px solid rgba(6, 226, 235, 0.32);
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 8px;
        }

        .badge-purple {
            background: rgba(168, 85, 247, 0.18);
            color: #d8b4fe;
            border: 1px solid rgba(168, 85, 247, 0.34);
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 8px;
        }

        /* Mobile responsiveness */
        @media (max-width: 991px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            .admin-sidebar.show {
                transform: translateX(0);
            }
            .admin-main {
                margin-left: 0;
            }
            .btn-sidebar-toggle {
                display: block;
            }
            .admin-content {
                padding: 18px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-brand">
                <div class="sidebar-brand-logo">
                    <img src="{{ $siteLogoUrl ?? asset('images/logo.svg') }}" alt="{{ $siteSettings['site_title'] ?? 'MS Solutions' }}">
                </div>
                <div class="overflow-hidden">
                    <div class="brand-title text-truncate">{{ $siteSettings['site_title'] ?? 'MS Solutions' }}</div>
                    <span class="brand-badge">Admin Studio</span>
                </div>
            </div>

            <div class="sidebar-menu">
                <div class="menu-category">Overview</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-item-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon-badge nav-icon-cyan"><i class="fa fa-gauge-high"></i></span>
                    <span>Dashboard</span>
                </a>

                <div class="menu-category">Website Management</div>
                <a href="{{ route('admin.portfolios.index') }}" class="nav-item-link {{ request()->routeIs('admin.portfolios.*') ? 'active' : '' }}">
                    <span class="nav-icon-badge nav-icon-violet"><i class="fa fa-briefcase"></i></span>
                    <span>Portfolios (CRUD)</span>
                </a>
                <a href="{{ route('admin.sections.index') }}" class="nav-item-link {{ request()->routeIs('admin.sections.*') ? 'active' : '' }}">
                    <span class="nav-icon-badge nav-icon-indigo"><i class="fa fa-layer-group"></i></span>
                    <span>Page Sections</span>
                </a>
                <a href="{{ route('admin.services.index') }}" class="nav-item-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <span class="nav-icon-badge nav-icon-emerald"><i class="fa fa-cubes"></i></span>
                    <span>Services</span>
                </a>

                <div class="menu-category">Content &amp; Media</div>
                <a href="{{ route('admin.testimonials.index') }}" class="nav-item-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                    <span class="nav-icon-badge nav-icon-amber"><i class="fa fa-comment-dots"></i></span>
                    <span>Testimonials</span>
                </a>
                <a href="{{ route('admin.faqs.index') }}" class="nav-item-link {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}">
                    <span class="nav-icon-badge nav-icon-sky"><i class="fa fa-circle-question"></i></span>
                    <span>FAQs</span>
                </a>
                <a href="{{ route('admin.blogs.index') }}" class="nav-item-link {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">
                    <span class="nav-icon-badge nav-icon-pink"><i class="fa fa-newspaper"></i></span>
                    <span>Blog &amp; News</span>
                </a>

                <div class="menu-category">Branding, Contact &amp; Security</div>
                <a href="{{ route('admin.messages.index') }}" class="nav-item-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                    <span class="nav-icon-badge nav-icon-rose"><i class="fa fa-envelope"></i></span>
                    <span>Inquiries</span>
                    @php $unread = \App\Models\ContactMessage::where('is_read', false)->count(); @endphp
                    @if($unread > 0)
                        <span class="badge-counter">{{ $unread }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.settings.index') }}" class="nav-item-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <span class="nav-icon-badge nav-icon-cyan"><i class="fa fa-palette"></i></span>
                    <span>Logo &amp; Contact Settings</span>
                </a>
                <a href="{{ route('admin.settings.index') }}#credentials-card" class="nav-item-link">
                    <span class="nav-icon-badge nav-icon-rose"><i class="fa fa-key"></i></span>
                    <span>Login ID &amp; Password</span>
                </a>
            </div>

            <div class="sidebar-footer">
                <div class="user-profile-widget">
                    <div class="user-avatar-circle">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <div class="fw-bold text-white text-truncate">{{ Auth::user()->name ?? 'Admin' }}</div>
                        <small class="text-info d-block text-truncate">{{ '@' . (Auth::user()->username ?? 'admin12345') }}</small>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="ms-auto">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger border-0 rounded-circle" title="Sign Out">
                            <i class="fa fa-power-off"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Wrapper -->
        <div class="admin-main">
            <!-- Topbar -->
            <header class="admin-topbar">
                <div class="topbar-left">
                    <button class="btn btn-sidebar-toggle" id="sidebarToggle">
                        <i class="fa fa-bars"></i>
                    </button>
                    <h5 class="mb-0 fw-bold d-none d-sm-block">@yield('page_title', 'Dashboard')</h5>
                </div>
                <div class="topbar-right">
                    <a href="{{ route('admin.settings.index') }}" class="btn btn-sm btn-outline-light rounded-pill px-3">
                        <i class="fa fa-sliders me-1 text-info"></i> Logo &amp; Contact
                    </a>
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-info rounded-pill px-3">
                        <i class="fa fa-globe me-1"></i> View Live Site
                    </a>
                    <a href="{{ route('admin.portfolios.create') }}" class="btn btn-sm btn-theme-primary rounded-pill px-3">
                        <i class="fa fa-plus me-1"></i> New Portfolio
                    </a>
                </div>
            </header>

            <!-- Alerts -->
            <div class="admin-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 text-white mb-4 d-flex align-items-center shadow" style="background: linear-gradient(135deg, rgba(16,185,129,0.28), rgba(6,182,212,0.25)); border: 1px solid rgba(16,185,129,0.4) !important; border-radius: 14px;" role="alert">
                        <i class="fa fa-circle-check fs-5 me-2 text-success"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show border-0 text-white mb-4 shadow" style="background: linear-gradient(135deg, rgba(244,63,94,0.28), rgba(190,18,60,0.25)); border: 1px solid rgba(244,63,94,0.4) !important; border-radius: 14px;" role="alert">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fa fa-triangle-exclamation fs-5 me-2 text-danger"></i>
                            <strong>Please check the following errors:</strong>
                        </div>
                        <ul class="mb-0 ps-4 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('adminSidebar');
            const toggle = document.getElementById('sidebarToggle');
            if(toggle && sidebar) {
                toggle.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
