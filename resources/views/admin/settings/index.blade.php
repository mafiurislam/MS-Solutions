@extends('admin.layouts.app')

@section('title', 'Site Settings & Credentials')
@section('page_title', 'Website Branding, Contact & Admin Security')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1 text-white">Customize Entire Website Dynamically</h4>
        <p class="text-muted small mb-0">Upload your website logo, update Email, Phone &amp; WhatsApp numbers, and change your Admin Dashboard Username &amp; Password.</p>
    </div>
    <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-info rounded-pill px-4">
        <i class="fa fa-external-link-alt me-1"></i> Preview Website
    </a>
</div>

<div class="row g-4">
    <!-- Left Column: Logo Upload + Contact/WhatsApp + Social/Footer -->
    <div class="col-lg-8">
        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf

            <!-- Card 1: Website Logo & Branding Upload (File Upload Only — No Image URLs) -->
            <div class="admin-card" id="logo-card">
                <div class="admin-card-header header-cyan">
                    <h5><i class="fa fa-palette text-info me-2"></i> Website Logo &amp; Branding Upload</h5>
                    <span class="badge badge-cyan">Direct Image Upload</span>
                </div>
                <div class="admin-card-body">
                    <div class="row g-4">
                        <!-- Main Header Logo -->
                        <div class="col-md-6">
                            <div class="upload-dropzone h-100">
                                <label class="form-label d-block text-white mb-2">
                                    <i class="fa fa-image text-info me-1"></i> Main Website Logo (Header &amp; Admin)
                                </label>
                                <div class="p-3 rounded-3 text-center mb-3" style="background: rgba(255,255,255,0.96); min-height: 74px; display:flex; align-items:center; justify-content:center;">
                                    <img id="mainLogoPreview" src="{{ $siteLogoUrl ?? asset('images/logo.svg') }}" alt="Main Logo" style="max-height: 52px; max-width: 100%; object-fit: contain;">
                                </div>
                                <input type="file" name="site_logo" id="siteLogoInput" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp,image/svg+xml">
                                <div class="form-text text-muted small mt-1">Upload PNG, JPG, WebP, or SVG (Max 5MB).</div>
                                @if(!empty($settings['site_logo']))
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="reset_site_logo" value="1" id="resetSiteLogo">
                                        <label class="form-check-label small text-warning" for="resetSiteLogo">Reset to default MS Solutions logo</label>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Footer Logo (Optional White/Dark Version) -->
                        <div class="col-md-6">
                            <div class="upload-dropzone h-100">
                                <label class="form-label d-block text-white mb-2">
                                    <i class="fa fa-moon text-warning me-1"></i> Footer Logo (Dark Background)
                                </label>
                                <div class="p-3 rounded-3 text-center mb-3" style="background: #0f172a; border: 1px solid rgba(255,255,255,0.12); min-height: 74px; display:flex; align-items:center; justify-content:center;">
                                    <img id="footerLogoPreview" src="{{ $siteFooterLogoUrl ?? asset('images/logo-white.svg') }}" alt="Footer Logo" style="max-height: 52px; max-width: 100%; object-fit: contain;">
                                </div>
                                <input type="file" name="site_footer_logo" id="footerLogoInput" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp,image/svg+xml">
                                <div class="form-text text-muted small mt-1">Optional. Uses your Main Logo if left blank.</div>
                                @if(!empty($settings['site_footer_logo']))
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="reset_site_footer_logo" value="1" id="resetFooterLogo">
                                        <label class="form-check-label small text-warning" for="resetFooterLogo">Reset footer logo</label>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Favicon -->
                        <div class="col-12">
                            <div class="upload-dropzone d-flex align-items-center gap-3 flex-wrap">
                                <div class="p-2 rounded-3" style="background: rgba(255,255,255,0.95); width: 58px; height: 58px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                    <img id="faviconPreview" src="{{ $siteFaviconUrl ?? asset('images/favicon.png') }}" alt="Favicon" style="max-height: 40px; max-width: 40px; object-fit: contain;">
                                </div>
                                <div class="flex-grow-1">
                                    <label class="form-label text-white mb-1"><i class="fa fa-star text-warning me-1"></i> Browser Tab Icon (Favicon)</label>
                                    <input type="file" name="site_favicon" id="faviconInput" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp,image/svg+xml,.ico">
                                    <div class="form-text text-muted small">Square 64x64 PNG/SVG/ICO recommended.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Contact Info, Email, Phone & WhatsApp -->
            <div class="admin-card" id="contact-card">
                <div class="admin-card-header header-emerald">
                    <h5><i class="fab fa-whatsapp text-success me-2"></i> Contact Email, Phone &amp; WhatsApp Details</h5>
                    <span class="badge" style="background: rgba(16,185,129,0.2); color:#6ee7b7;">Live Across Entire Site</span>
                </div>
                <div class="admin-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Website Title <span class="text-danger">*</span></label>
                            <input type="text" name="site_title" class="form-control" value="{{ old('site_title', $settings['site_title'] ?? 'MS Solutions') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tagline / Subtitle</label>
                            <input type="text" name="site_tagline" class="form-control" value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label"><i class="fa fa-envelope text-warning me-1"></i> Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="contact_email" class="form-control" placeholder="yourname@domain.com" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><i class="fa fa-phone text-info me-1"></i> Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="contact_phone" class="form-control" placeholder="9382559266" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label"><i class="fab fa-whatsapp text-success me-1"></i> WhatsApp Number (with country code) <span class="text-danger">*</span></label>
                            <input type="text" name="whatsapp_number" id="whatsappInput" class="form-control" placeholder="919382559266" value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '919382559266') }}" required>
                            <div class="form-text text-muted small">
                                Live chat link: <span class="text-success font-monospace" id="waLinkPreview">https://wa.me/{{ $whatsappNumber ?? '919382559266' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><i class="fa fa-map-marker-alt text-danger me-1"></i> Office Address</label>
                            <input type="text" name="contact_address" class="form-control" value="{{ old('contact_address', $settings['contact_address'] ?? '') }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Social Links & Footer Content -->
            <div class="admin-card">
                <div class="admin-card-header header-indigo">
                    <h5><i class="fa fa-share-nodes me-2" style="color:#a5b4fc;"></i> Social Media &amp; Footer Content</h5>
                </div>
                <div class="admin-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label"><i class="fab fa-facebook-f text-primary me-1"></i> Facebook URL</label>
                            <input type="text" name="facebook_url" class="form-control" value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><i class="fab fa-twitter text-info me-1"></i> Twitter / X URL</label>
                            <input type="text" name="twitter_url" class="form-control" value="{{ old('twitter_url', $settings['twitter_url'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><i class="fab fa-instagram text-danger me-1"></i> Instagram URL</label>
                            <input type="text" name="instagram_url" class="form-control" value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><i class="fab fa-linkedin-in text-info me-1"></i> LinkedIn URL</label>
                            <input type="text" name="linkedin_url" class="form-control" value="{{ old('linkedin_url', $settings['linkedin_url'] ?? '') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label"><i class="fab fa-google text-warning me-1"></i> Google Business Profile URL</label>
                            <input type="text" name="google_business_url" class="form-control" placeholder="https://share.google/..." value="{{ old('google_business_url', $settings['google_business_url'] ?? 'https://share.google/Bc6DZHncWPwNP9hy8') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Footer About Text</label>
                            <textarea name="footer_about" class="form-control" rows="3">{{ old('footer_about', $settings['footer_about'] ?? '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Copyright Notice</label>
                            <input type="text" name="copyright_text" class="form-control" value="{{ old('copyright_text', $settings['copyright_text'] ?? '') }}">
                        </div>
                        <div class="col-12 text-end mt-3 pt-3 border-top border-secondary border-opacity-25">
                            <button type="submit" class="btn btn-theme-emerald rounded-pill px-5">
                                <i class="fa fa-check-circle me-1"></i> Save Logo &amp; Website Settings
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Right Column: Admin Login Credentials Card -->
    <div class="col-lg-4">
        <div class="admin-card sticky-lg-top" id="credentials-card" style="top: 94px;">
            <div class="admin-card-header header-rose">
                <h5><i class="fa fa-shield-halved text-danger me-2"></i> Admin Login ID &amp; Password</h5>
            </div>
            <div class="admin-card-body">
                <p class="text-muted small mb-3">
                    Change your Admin Panel username and password here. Once saved, the new Username &amp; Password immediately become active for logging into this dashboard.
                </p>

                <form method="POST" action="{{ route('admin.settings.credentials') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Admin Display Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $adminUser->name ?? 'Admin') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><i class="fa fa-user text-info me-1"></i> Admin Login Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" value="{{ old('username', $adminUser->username ?? 'admin12345') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><i class="fa fa-envelope text-warning me-1"></i> Admin Account Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $adminUser->email ?? 'admin@mssolutions.com') }}" required>
                    </div>

                    <hr class="border-secondary border-opacity-25 my-3">

                    <div class="mb-3">
                        <label class="form-label"><i class="fa fa-lock text-danger me-1"></i> New Password</label>
                        <div class="input-group">
                            <input type="password" name="new_password" id="newPasswordInput" class="form-control" placeholder="Enter new password">
                            <button type="button" class="btn btn-outline-secondary toggle-pw" data-target="newPasswordInput" title="Show/Hide Password">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                        <div class="form-text text-muted small">Leave blank to keep your current password.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label"><i class="fa fa-lock text-danger me-1"></i> Confirm New Password</label>
                        <div class="input-group">
                            <input type="password" name="new_password_confirmation" id="confirmPasswordInput" class="form-control" placeholder="Re-enter new password">
                            <button type="button" class="btn btn-outline-secondary toggle-pw" data-target="confirmPasswordInput" title="Show/Hide Password">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-theme-rose w-100 rounded-pill justify-content-center py-2">
                        <i class="fa fa-key me-1"></i> Save New Username &amp; Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function bindPreview(inputId, previewId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        if (!input || !preview) return;
        input.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    bindPreview('siteLogoInput', 'mainLogoPreview');
    bindPreview('footerLogoInput', 'footerLogoPreview');
    bindPreview('faviconInput', 'faviconPreview');

    const waInput = document.getElementById('whatsappInput');
    const waPreview = document.getElementById('waLinkPreview');
    if (waInput && waPreview) {
        waInput.addEventListener('input', function() {
            const digits = this.value.replace(/[^0-9]/g, '');
            waPreview.textContent = 'https://wa.me/' + (digits || '919382559266');
        });
    }

    document.querySelectorAll('.toggle-pw').forEach(btn => {
        btn.addEventListener('click', function() {
            const target = document.getElementById(this.dataset.target);
            if (!target) return;
            const icon = this.querySelector('i');
            if (target.type === 'password') {
                target.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                target.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });
</script>
@endpush
