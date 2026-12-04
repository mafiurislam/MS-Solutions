@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')
<style>
    .hero-welcome-card {
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.25) 0%, rgba(99, 102, 241, 0.28) 52%, rgba(236, 72, 153, 0.25) 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 20px;
        padding: 24px 28px;
        margin-bottom: 24px;
        box-shadow: 0 14px 36px rgba(0, 0, 0, 0.28);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }

    .stat-card {
        border-radius: 18px;
        padding: 22px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.12);
        transition: transform 0.22s ease, box-shadow 0.22s ease;
        height: 100%;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 16px 32px rgba(0, 0, 0, 0.35);
    }
    .stat-card.cyan {
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.28) 0%, rgba(14, 116, 144, 0.14) 60%, rgba(15, 23, 42, 0.9) 100%);
        border-color: rgba(6, 226, 235, 0.38);
    }
    .stat-card.purple {
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.28) 0%, rgba(109, 40, 217, 0.14) 60%, rgba(15, 23, 42, 0.9) 100%);
        border-color: rgba(168, 85, 247, 0.38);
    }
    .stat-card.emerald {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.28) 0%, rgba(5, 150, 105, 0.14) 60%, rgba(15, 23, 42, 0.9) 100%);
        border-color: rgba(52, 211, 153, 0.38);
    }
    .stat-card.rose {
        background: linear-gradient(135deg, rgba(244, 63, 94, 0.28) 0%, rgba(236, 72, 153, 0.14) 60%, rgba(15, 23, 42, 0.9) 100%);
        border-color: rgba(251, 113, 133, 0.38);
    }
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        margin-bottom: 14px;
        color: #fff;
    }
    .cyan .stat-icon { background: linear-gradient(135deg, #06e2eb, #0284c7); box-shadow: 0 6px 16px rgba(6, 226, 235, 0.35); }
    .purple .stat-icon { background: linear-gradient(135deg, #a855f7, #6366f1); box-shadow: 0 6px 16px rgba(139, 92, 246, 0.35); }
    .emerald .stat-icon { background: linear-gradient(135deg, #10b981, #06b6d4); box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35); }
    .rose .stat-icon { background: linear-gradient(135deg, #f43f5e, #ec4899); box-shadow: 0 6px 16px rgba(244, 63, 94, 0.35); }

    .quick-customizer-card {
        border-radius: 16px;
        padding: 18px 20px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        background: rgba(15, 23, 46, 0.78);
        transition: all 0.22s ease;
        height: 100%;
    }
    .quick-customizer-card:hover {
        transform: translateY(-3px);
        border-color: rgba(6, 226, 235, 0.45);
    }
</style>

<!-- Colorful Welcome & Quick Actions Banner -->
<div class="hero-welcome-card">
    <div>
        <span class="badge rounded-pill px-3 py-1 mb-2" style="background: rgba(255,255,255,0.16); color: #fff;">
            <i class="fa fa-sparkles me-1 text-warning"></i> Dynamic Control Center
        </span>
        <h3 class="fw-bold mb-1 text-white">Welcome, {{ Auth::user()->name }}!</h3>
        <p class="text-light opacity-75 mb-0 small">Customize your website logo, phone, WhatsApp, email, portfolios, page sections, and admin login credentials from one place.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.settings.index') }}" class="btn btn-theme-emerald rounded-pill px-3 btn-sm">
            <i class="fa fa-image me-1"></i> Change Logo &amp; Contact
        </a>
        <a href="{{ route('admin.settings.index') }}#credentials-card" class="btn btn-theme-rose rounded-pill px-3 btn-sm">
            <i class="fa fa-key me-1"></i> Change Login Password
        </a>
        <a href="{{ route('admin.portfolios.create') }}" class="btn btn-theme-primary rounded-pill px-3 btn-sm">
            <i class="fa fa-plus me-1"></i> Add Portfolio
        </a>
    </div>
</div>

<!-- Colorful Stat Cards Grid -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card cyan">
            <div class="stat-icon"><i class="fa fa-briefcase"></i></div>
            <div class="text-muted small fw-semibold text-uppercase">Total Portfolios</div>
            <h2 class="display-6 fw-bold text-white mb-0">{{ $stats['portfolios'] }}</h2>
            <div class="mt-2 small"><a href="{{ route('admin.portfolios.index') }}" class="text-info text-decoration-none fw-semibold">Manage Websites <i class="fa fa-arrow-right ms-1"></i></a></div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card purple">
            <div class="stat-icon"><i class="fa fa-layer-group"></i></div>
            <div class="text-muted small fw-semibold text-uppercase">Page Sections</div>
            <h2 class="display-6 fw-bold text-white mb-0">{{ $stats['sections'] }}</h2>
            <div class="mt-2 small"><a href="{{ route('admin.sections.index') }}" class="text-decoration-none fw-semibold" style="color: #d8b4fe;">Section Editor <i class="fa fa-arrow-right ms-1"></i></a></div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card emerald">
            <div class="stat-icon"><i class="fa fa-cubes"></i></div>
            <div class="text-muted small fw-semibold text-uppercase">Active Services</div>
            <h2 class="display-6 fw-bold text-white mb-0">{{ $stats['services'] }}</h2>
            <div class="mt-2 small"><a href="{{ route('admin.services.index') }}" class="text-decoration-none fw-semibold" style="color: #6ee7b7;">Manage Services <i class="fa fa-arrow-right ms-1"></i></a></div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card rose">
            <div class="stat-icon"><i class="fa fa-envelope"></i></div>
            <div class="text-muted small fw-semibold text-uppercase">Inquiries Received</div>
            <h2 class="display-6 fw-bold text-white mb-0">{{ $stats['messages'] }}</h2>
            <div class="mt-2 small"><a href="{{ route('admin.messages.index') }}" class="text-decoration-none fw-semibold" style="color: #fda4af;">View {{ $stats['unread_messages'] }} Unread <i class="fa fa-arrow-right ms-1"></i></a></div>
        </div>
    </div>
</div>

<!-- Quick Website Customizer Strip (Logo, Contact/WhatsApp, Admin Credentials) -->
<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="quick-customizer-card d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="badge rounded-pill px-3 py-2" style="background: rgba(6, 226, 235, 0.18); color: #22d3ee;">
                    <i class="fa fa-palette me-1"></i> Website Logo
                </span>
                <a href="{{ route('admin.settings.index') }}#logo-card" class="btn btn-sm btn-outline-info rounded-pill px-3">Upload New</a>
            </div>
            <div class="p-3 rounded-3 text-center mb-2" style="background: rgba(255,255,255,0.95);">
                <img src="{{ $siteLogoUrl ?? asset('images/logo.svg') }}" alt="Current Logo" style="max-height: 44px; max-width: 180px; object-fit: contain;">
            </div>
            <small class="text-muted">Upload PNG, JPG, SVG or WebP directly from your device.</small>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="quick-customizer-card d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="badge rounded-pill px-3 py-2" style="background: rgba(16, 185, 129, 0.18); color: #34d399;">
                    <i class="fab fa-whatsapp me-1"></i> Contact &amp; WhatsApp
                </span>
                <a href="{{ route('admin.settings.index') }}#contact-card" class="btn btn-sm btn-outline-success rounded-pill px-3">Edit Info</a>
            </div>
            <div class="small">
                <div class="mb-1 text-white"><i class="fa fa-phone text-info me-2"></i>{{ $siteSettings['contact_phone'] ?? '9382559266' }}</div>
                <div class="mb-1 text-white"><i class="fab fa-whatsapp text-success me-2"></i>+{{ $whatsappNumber ?? '919382559266' }}</div>
                <div class="text-white text-truncate"><i class="fa fa-envelope text-warning me-2"></i>{{ $siteSettings['contact_email'] ?? 'mssolutions101@gmail.com' }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="quick-customizer-card d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="badge rounded-pill px-3 py-2" style="background: rgba(236, 72, 153, 0.18); color: #f472b6;">
                    <i class="fa fa-shield-halved me-1"></i> Admin Credentials
                </span>
                <a href="{{ route('admin.settings.index') }}#credentials-card" class="btn btn-sm btn-outline-danger rounded-pill px-3">Change ID/Pass</a>
            </div>
            <div class="small">
                <div class="mb-1 text-white"><i class="fa fa-user text-info me-2"></i>Username: <strong class="text-warning">{{ Auth::user()->username }}</strong></div>
                <div class="mb-1 text-white text-truncate"><i class="fa fa-at text-purple me-2" style="color:#c084fc;"></i>{{ Auth::user()->email }}</div>
                <div class="text-muted">Update your Admin username &amp; password anytime.</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Portfolios Table -->
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header header-cyan">
                <h5><i class="fa fa-briefcase text-info me-2"></i> Recent Portfolios</h5>
                <a href="{{ route('admin.portfolios.index') }}" class="btn btn-sm btn-outline-light rounded-pill px-3">View All ({{ $stats['portfolios'] }})</a>
            </div>
            <div class="table-responsive">
                <table class="table admin-table mb-0">
                    <thead>
                        <tr>
                            <th>Thumbnail</th>
                            <th>Title &amp; Category</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPortfolios as $portfolio)
                            <tr>
                                <td style="width: 76px;">
                                    <img src="{{ $portfolio->image_url }}" alt="{{ $portfolio->title }}" class="rounded-3 border border-secondary" style="width: 60px; height: 40px; object-fit: cover;">
                                </td>
                                <td>
                                    <div class="fw-bold text-white">{{ $portfolio->title }}</div>
                                    <span class="badge badge-cyan py-0">{{ $portfolio->category }}</span>
                                </td>
                                <td>
                                    @if($portfolio->is_featured)
                                        <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25">Home &amp; Portfolio</span>
                                    @else
                                        <span class="badge bg-secondary">Portfolio Only</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="btn btn-sm btn-outline-info rounded-3 me-1" title="Edit">
                                        <i class="fa fa-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.portfolios.destroy', $portfolio) }}" class="d-inline" onsubmit="return confirm('Delete this portfolio?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No portfolios available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Quick Section Access Sidebar -->
    <div class="col-lg-4">
        <div class="admin-card">
            <div class="admin-card-header header-indigo">
                <h5><i class="fa fa-layer-group me-2" style="color:#c084fc;"></i> Page Sections Editor</h5>
                <a href="{{ route('admin.sections.index') }}" class="btn btn-sm btn-outline-light rounded-pill px-3">All</a>
            </div>
            <div class="admin-card-body p-0">
                <div class="list-group list-group-flush bg-transparent">
                    @foreach($recentSections as $sec)
                        <div class="list-group-item bg-transparent text-light d-flex align-items-center justify-content-between p-3" style="border-bottom: 1px solid rgba(255,255,255,0.08);">
                            <div>
                                <span class="badge badge-purple mb-1">{{ strtoupper($sec->page) }}</span>
                                <div class="fw-semibold text-white small">{{ $sec->section_name }}</div>
                            </div>
                            <a href="{{ route('admin.sections.edit', $sec) }}" class="btn btn-sm btn-outline-info rounded-pill px-3" title="Edit Section">
                                Edit <i class="fa fa-pencil ms-1"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
