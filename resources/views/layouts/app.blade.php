<!DOCTYPE html>
<html lang="en">
<head>
    @php
        $seoSiteTitle = $siteSettings['site_title'] ?? 'MS Solutions';
        $seoDefaultTitle = $seoSiteTitle . ' – Best Website Development, E-Commerce, Digital Marketing, Google Ads & Graphic Design Agency';
        $seoDefaultDesc = $seoSiteTitle . ' is a top website development, e-commerce store design, digital marketing, Google Ads, SEO, UI/UX & graphic designing agency in Kolkata, India. Build high-converting websites and grow your business online.';
        $seoDefaultKeywords = 'website development, web development, website design, best web development company, e-commerce website development, nursery website design, digital marketing agency, google ads management, facebook ads, graphic designing, logo design, ui ux design, seo services, custom software development, website developer in kolkata, web development agency india, MS Solutions, webgrid.store';
        $seoCanonicalUrl = url()->current();
        $seoBaseUrl = rtrim(str_contains(request()->getSchemeAndHttpHost(), 'localhost') ? config('app.url', 'https://webgrid.store') : request()->getSchemeAndHttpHost(), '/');
        $seoGoogleBusiness = $siteSettings['google_business_url'] ?? 'https://share.google/Bc6DZHncWPwNP9hy8';
        $seoOgImage = asset('images/portfolio_asha_nursery.png');
        $seoLogoAbs = $siteLogoUrl ?? asset('images/logo.svg');
        $seoSameAs = array_values(array_filter([
            $seoGoogleBusiness,
            $siteSettings['facebook_url'] ?? null,
            $siteSettings['instagram_url'] ?? null,
            $siteSettings['linkedin_url'] ?? null,
            $siteSettings['twitter_url'] ?? null,
        ], fn ($u) => is_string($u) && str_starts_with($u, 'http')));

        $orgSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => ['Organization', 'ProfessionalService'],
                    '@id' => $seoBaseUrl . '/#organization',
                    'name' => $seoSiteTitle,
                    'url' => $seoBaseUrl . '/',
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => $seoLogoAbs,
                    ],
                    'image' => $seoOgImage,
                    'description' => $seoDefaultDesc,
                    'telephone' => '+91-' . preg_replace('/^91/', '', (string) ($whatsappNumber ?? '919382559266')),
                    'email' => $siteSettings['contact_email'] ?? 'mssolutions101@gmail.com',
                    'priceRange' => '₹₹',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => 'Kolkata',
                        'addressRegion' => 'West Bengal',
                        'addressCountry' => 'IN',
                        'streetAddress' => $siteSettings['contact_address'] ?? 'Kolkata, West Bengal, India',
                    ],
                    'areaServed' => ['India', 'Kolkata', 'West Bengal', 'Worldwide'],
                    'sameAs' => $seoSameAs,
                    'hasOfferCatalog' => [
                        '@type' => 'OfferCatalog',
                        'name' => 'Web Development, Digital Marketing & Graphic Design Services',
                        'itemListElement' => [
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Website Development & Custom Web Design']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'E-Commerce & Online Nursery Website Development']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Digital Marketing & Social Media Marketing']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Google Ads & PPC Advertising Management']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Graphic Designing, Logo & Brand Identity']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'UI/UX Designing & SEO Optimization']],
                        ],
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => $seoBaseUrl . '/#website',
                    'url' => $seoBaseUrl . '/',
                    'name' => $seoSiteTitle,
                    'description' => $seoDefaultDesc,
                    'publisher' => ['@id' => $seoBaseUrl . '/#organization'],
                    'inLanguage' => 'en-IN',
                ],
            ],
        ];
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-site-verification" content="FJVsc9VTg91AXjOYW46-8dCCns1ahn6SH4AY4P47Oic" />

    <title>@yield('title', $seoDefaultTitle)</title>
    <meta name="description" content="@yield('meta_description', $seoDefaultDesc)">
    <meta name="keywords" content="@yield('meta_keywords', $seoDefaultKeywords)">
    <meta name="author" content="{{ $seoSiteTitle }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="googlebot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="theme-color" content="#01D8E1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="whatsapp-number" content="{{ $whatsappNumber ?? '919382559266' }}">

    <!-- Canonical & Manifest -->
    <link rel="canonical" href="@yield('canonical', $seoCanonicalUrl)">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">

    <!-- Open Graph / Social SEO -->
    <meta property="og:locale" content="en_IN">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $seoSiteTitle }}">
    <meta property="og:title" content="@yield('title', $seoDefaultTitle)">
    <meta property="og:description" content="@yield('meta_description', $seoDefaultDesc)">
    <meta property="og:url" content="@yield('canonical', $seoCanonicalUrl)">
    <meta property="og:image" content="@yield('og_image', $seoOgImage)">
    <meta property="og:image:alt" content="{{ $seoSiteTitle }} – Website Development & Digital Marketing">

    <!-- Twitter Card SEO -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $seoDefaultTitle)">
    <meta name="twitter:description" content="@yield('meta_description', $seoDefaultDesc)">
    <meta name="twitter:image" content="@yield('og_image', $seoOgImage)">

    <!-- Favicon & Site Brand Icons -->
    <link rel="icon" type="image/png" sizes="64x64" href="{{ $siteFaviconUrl ?? asset('images/favicon.png') }}">
    <link rel="icon" type="image/svg+xml" href="{{ $siteLogoUrl ?? asset('images/logo.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ $siteLogoUrl ?? asset('images/logo.svg') }}">

    <!-- Structured Data (Schema.org JSON-LD for Google Rich Results) -->
    <script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('schema')

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap CSS & Main CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>

    <div class="page-wrapper">
        <!-- Main Header -->
        <header class="main-header">
            <!-- Header Top -->
            <div class="header-top">
                <div class="auto-container">
                    <div class="inner-container">
                        <div class="top-left">
                            <ul class="list-style-one">
                                <li><i class="fa fa-envelope"></i> <a href="mailto:{{ $siteSettings['contact_email'] ?? 'mssolutions101@gmail.com' }}">{{ $siteSettings['contact_email'] ?? 'mssolutions101@gmail.com' }}</a></li>
                                <li><i class="fa fa-map-marker-alt"></i> {{ $siteSettings['contact_address'] ?? 'Kolkata, West Bengal, India' }}</li>
                            </ul>
                        </div>
                        <div class="top-right">
                            <ul class="useful-links">
                                <li><a href="{{ route('about') }}">About</a></li>
                                <li><a href="{{ route('faq') }}">FAQ</a></li>
                                <li><a href="{{ route('contact') }}">Contact</a></li>
                                @auth
                                    <li><a href="{{ route('admin.dashboard') }}" class="text-warning fw-bold"><i class="fa fa-gauge me-1"></i> Admin</a></li>
                                @else
                                    <li><a href="{{ route('login') }}"><i class="fa fa-lock me-1"></i> Login</a></li>
                                @endauth
                            </ul>
                            <ul class="social-icon-one">
                                <li><a href="{{ $siteSettings['google_business_url'] ?? 'https://share.google/Bc6DZHncWPwNP9hy8' }}" target="_blank" rel="noopener" title="Google Business Profile"><i class="fab fa-google"></i></a></li>
                                <li><a href="{{ $siteSettings['facebook_url'] ?? '#' }}" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="{{ $siteSettings['twitter_url'] ?? '#' }}" target="_blank" rel="noopener"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="{{ $siteSettings['instagram_url'] ?? '#' }}" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a></li>
                                <li><a href="{{ $siteSettings['linkedin_url'] ?? '#' }}" target="_blank" rel="noopener"><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="header-lower">
                <div class="auto-container">
                    <div class="main-box">
                        <div class="logo-box">
                            <a href="{{ route('home') }}"><img src="{{ $siteLogoUrl ?? asset('images/logo.svg') }}" alt="{{ $siteSettings['site_title'] ?? 'MS Solutions' }}"></a>
                        </div>
                        <div class="nav-outer">
                            <nav class="main-menu">
                                <ul class="navigation">
                                    <li class="{{ request()->routeIs('home') ? 'current' : '' }}"><a href="{{ route('home') }}">Home</a></li>
                                    <li class="dropdown {{ request()->routeIs('about') || request()->routeIs('testimonials') || request()->routeIs('faq') ? 'current' : '' }}"><a href="#">Pages</a>
                                        <ul>
                                            <li><a href="{{ route('about') }}">About Us</a></li>
                                            <li><a href="{{ route('testimonials') }}">Testimonials</a></li>
                                            <li><a href="{{ route('faq') }}">FAQ</a></li>
                                        </ul>
                                    </li>
                                    <li class="{{ request()->routeIs('services') ? 'current' : '' }}"><a href="{{ route('services') }}">Services</a></li>
                                    <li class="{{ request()->routeIs('portfolios') ? 'current' : '' }}"><a href="{{ route('portfolios') }}">Portfolios</a></li>
                                    <li class="{{ request()->routeIs('blog') ? 'current' : '' }}"><a href="{{ route('blog') }}">Blog</a></li>
                                    <li class="{{ request()->routeIs('contact') ? 'current' : '' }}"><a href="{{ route('contact') }}">Contact</a></li>
                                </ul>
                            </nav>
                        </div>
                        <div class="outer-box">
                            <a href="tel:{{ $siteSettings['contact_phone'] ?? '9382559266' }}" class="info-btn">
                                <i class="fa fa-phone"></i>
                                <div class="info-text">
                                    <small>Call Anytime</small>
                                    {{ $siteSettings['contact_phone'] ?? '9382559266' }}
                                </div>
                            </a>
                            <div class="mobile-nav-toggler"><i class="fa fa-bars"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Mobile Drawer -->
        <div class="menu-backdrop"></div>
        <div class="mobile-menu">
            <div class="upper-box">
                <div class="nav-logo"><a href="{{ route('home') }}"><img src="{{ $siteLogoUrl ?? asset('images/logo.svg') }}" alt="{{ $siteSettings['site_title'] ?? 'MS Solutions' }}"></a></div>
                <div class="close-btn"><i class="fa fa-times"></i></div>
            </div>
            <ul class="navigation">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('about') }}">About Us</a></li>
                <li><a href="{{ route('services') }}">Services</a></li>
                <li><a href="{{ route('portfolios') }}">Portfolios</a></li>
                <li><a href="{{ route('blog') }}">Blog</a></li>
                <li><a href="{{ route('faq') }}">FAQ</a></li>
                <li><a href="{{ route('testimonials') }}">Testimonials</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
                @auth
                    <li><a href="{{ route('admin.dashboard') }}" class="text-warning">Admin Dashboard</a></li>
                @else
                    <li><a href="{{ route('login') }}">Admin Login</a></li>
                @endauth
            </ul>
            <div class="contact-info-box">
                <span class="title">Call Now</span>
                <a href="tel:{{ $siteSettings['contact_phone'] ?? '9382559266' }}">{{ $siteSettings['contact_phone'] ?? '9382559266' }}</a>
            </div>
            <div class="contact-info-box">
                <span class="title">Send Email</span>
                <a href="mailto:{{ $siteSettings['contact_email'] ?? 'mssolutions101@gmail.com' }}">{{ $siteSettings['contact_email'] ?? 'mssolutions101@gmail.com' }}</a>
            </div>
        </div>

        <!-- Main Content Slot -->
        @yield('content')

        <!-- Main Footer -->
        <footer class="main-footer">
            <div class="auto-container">
                <div class="footer-upper">
                    <div class="row g-4">
                        <div class="col-lg-4 col-md-6">
                            <div class="footer-info-block">
                                <i class="fa fa-phone"></i>
                                <div>
                                    <span class="title">Call Anytime</span>
                                    <a href="tel:{{ $siteSettings['contact_phone'] ?? '9382559266' }}">{{ $siteSettings['contact_phone'] ?? '9382559266' }}</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="footer-info-block">
                                <i class="fa fa-envelope"></i>
                                <div>
                                    <span class="title">Send Email</span>
                                    <a href="mailto:{{ $siteSettings['contact_email'] ?? 'mssolutions101@gmail.com' }}">{{ $siteSettings['contact_email'] ?? 'mssolutions101@gmail.com' }}</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="footer-info-block">
                                <i class="fa fa-map-marker-alt"></i>
                                <div>
                                    <span class="title">Location</span>
                                    <a href="#">{{ $siteSettings['contact_address'] ?? 'Kolkata, West Bengal, India' }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-lg-5 col-md-12">
                        <div class="footer-widget">
                            <img src="{{ $siteFooterLogoUrl ?? asset('images/logo-white.svg') }}" alt="{{ $siteSettings['site_title'] ?? 'MS Solutions' }}" style="max-height: 54px; width: auto;" class="mb-3">
                            <p>{{ $siteSettings['footer_about'] ?? 'MS Solutions is a trusted digital agency offering web development, UI/UX designing, digital marketing, and software solutions.' }}</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-widget">
                            <h5>Quick Links</h5>
                            <ul>
                                <li><a href="{{ route('about') }}">About Us</a></li>
                                <li><a href="{{ route('services') }}">Services</a></li>
                                <li><a href="{{ route('portfolios') }}">Portfolios</a></li>
                                <li><a href="{{ route('contact') }}">Contact Us</a></li>
                                <li><a href="{{ route('admin.dashboard') }}">Admin Portal</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="footer-widget">
                            <h5>Our Services</h5>
                            <ul>
                                <li><a href="{{ route('services') }}">Website Development &amp; E-Commerce</a></li>
                                <li><a href="{{ route('services') }}">Digital Marketing &amp; Google Ads</a></li>
                                <li><a href="{{ route('services') }}">Graphic Designing &amp; UI/UX</a></li>
                                <li><a href="{{ route('services') }}">SEO Optimization</a></li>
                                <li><a href="{{ $siteSettings['google_business_url'] ?? 'https://share.google/Bc6DZHncWPwNP9hy8' }}" target="_blank" rel="noopener"><i class="fab fa-google me-1 text-info"></i> Google Business Profile</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="auto-container">
                    <p>{{ $siteSettings['copyright_text'] ?? '© 2026 MS Solutions. All Rights Reserved.' }}</p>
                </div>
            </div>
        </footer>

        <!-- Floating WhatsApp Widget & Scroll Top -->
        <a href="https://wa.me/{{ $whatsappNumber ?? '919382559266' }}" target="_blank" class="whatsapp-float" title="Chat on WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
        <div class="scroll-to-top"><i class="fa fa-angle-up"></i></div>
    </div>

    <!-- Bootstrap Bundle JS & Custom Main JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>
