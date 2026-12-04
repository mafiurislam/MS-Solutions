@extends('layouts.app')

@section('title', $location['meta_title'])
@section('meta_description', $location['meta_description'])
@section('meta_keywords', $location['meta_keywords'])

@push('schema')
@php
    $baseUrl = rtrim(str_contains(request()->getSchemeAndHttpHost(), 'localhost') ? config('app.url', 'https://webgrid.store') : request()->getSchemeAndHttpHost(), '/');
    $localServiceSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Service',
                'serviceType' => 'Website Designing, Web Development, E-Commerce, Digital Marketing, Google Ads & Graphic Designing',
                'name' => $location['headline'],
                'description' => $location['meta_description'],
                'provider' => [
                    '@type' => 'ProfessionalService',
                    'name' => ($siteSettings['site_title'] ?? 'MS Solutions') . ' (WebGrid)',
                    'url' => $baseUrl . '/',
                    'telephone' => '+91-' . preg_replace('/^91/', '', (string) ($whatsappNumber ?? '919382559266')),
                    'email' => $siteSettings['contact_email'] ?? 'mssolutions101@gmail.com',
                ],
                'areaServed' => [
                    '@type' => $location['area_type'],
                    'name' => $location['city'],
                ],
                'url' => url()->current(),
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => $baseUrl . '/services'],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => 'Web Development in ' . $location['city'], 'item' => url()->current()],
                ],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => collect($location['faqs'])->map(fn ($faq) => [
                    '@type' => 'Question',
                    'name' => $faq['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
                ])->all(),
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($localServiceSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <!-- Location SEO Hero Banner -->
    <section class="hero-slider-section" style="padding: 70px 0;">
        <div class="auto-container">
            <div class="hero-content" style="max-width: 820px;">
                <span class="sub-title"><i class="fa fa-map-marker-alt me-1"></i> #1 Digital Agency Serving {{ $location['city'] }}</span>
                <h1>{{ $location['headline'] }}</h1>
                <p>{{ $location['intro'] }}</p>
                <div class="btn-group-hero">
                    <a href="https://wa.me/{{ $whatsappNumber ?? '919382559266' }}?text={{ urlencode('Hi WebGrid / MS Solutions, I need a website or digital marketing service in ' . $location['city'] . '.') }}" target="_blank" class="theme-btn btn-style-one">
                        <i class="fab fa-whatsapp me-2"></i> Free Quote for {{ $location['city'] }}
                    </a>
                    <a href="tel:{{ $siteSettings['contact_phone'] ?? '9382559266' }}" class="theme-btn btn-style-outline">
                        <i class="fa fa-phone me-2"></i> Call {{ $siteSettings['contact_phone'] ?? '9382559266' }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Local Services Breakdown -->
    <section class="py-5 bg-light">
        <div class="auto-container">
            <div class="sec-title text-center">
                <span class="sub-title">OUR SERVICES IN {{ strtoupper($location['city']) }}</span>
                <h2>Complete Web Development &amp; Digital Marketing in {{ $location['city'] }}</h2>
                <p class="text-muted mx-auto" style="max-width: 740px;">{{ $location['subcopy'] }}</p>
            </div>
            <div class="row g-4">
                @foreach($services as $srv)
                    <div class="col-lg-3 col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                            <div class="fs-2 text-info mb-3"><i class="{{ $srv->icon }}"></i></div>
                            <h3 class="h5 fw-bold">{{ $srv->title }} in {{ $location['city'] }}</h3>
                            <p class="text-muted small">{{ $srv->short_description }}</p>
                            <a href="https://wa.me/{{ $whatsappNumber ?? '919382559266' }}?text={{ urlencode('Hi, I want ' . $srv->title . ' in ' . $location['city']) }}" target="_blank" class="text-info fw-bold small text-decoration-none mt-auto">
                                Get Quote <i class="fa fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Portfolios Showcase -->
    <section class="projects-section-home3">
        <div class="auto-container">
            <div class="sec-title text-center">
                <span class="sub-title">LIVE PORTFOLIO</span>
                <h2>Websites Built for Clients Across {{ $location['region'] }}</h2>
                <p class="text-muted">Explore our Nursery E-Commerce, Online Stores, Interior Design, Tours &amp; Travels, Real Estate &amp; Corporate websites.</p>
            </div>
            <div class="row g-4">
                @foreach($portfolios->take(9) as $portfolio)
                    <div class="col-lg-4 col-md-6">
                        <a href="{{ $portfolio->project_url ?? '#' }}" target="_blank" rel="noopener noreferrer" class="project-block-home3">
                            <span class="portfolio-cat-pill">{{ $portfolio->category }}</span>
                            <img src="{{ $portfolio->image_url }}" alt="{{ $portfolio->title }} - Web Development {{ $location['city'] }}" loading="lazy">
                            <div class="caption-box">
                                <div class="caption-text">
                                    <h4>{{ $portfolio->title }}</h4>
                                </div>
                                <span class="visit-btn">Visit Site <i class="fa fa-external-link-alt"></i></span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('portfolios') }}" class="theme-btn btn-style-one">View All {{ $portfolios->count() }} Live Websites <i class="fa fa-arrow-right ms-2"></i></a>
            </div>
        </div>
    </section>

    <!-- Nearby Service Areas & Local FAQ -->
    <section class="faq-section-home1">
        <div class="auto-container">
            <div class="row g-5">
                <div class="col-lg-7">
                    <div class="sec-title mb-4">
                        <span class="sub-title">LOCAL FAQ</span>
                        <h2>Questions About Website Development in {{ $location['city'] }}</h2>
                    </div>
                    <div class="accordion" id="localFaqAccordion">
                        @foreach($location['faqs'] as $idx => $faq)
                            <div class="accordion-item">
                                <h3 class="accordion-header">
                                    <button class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#localFaq{{ $idx }}">
                                        {{ $faq['q'] }}
                                    </button>
                                </h3>
                                <div id="localFaq{{ $idx }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#localFaqAccordion">
                                    <div class="accordion-body">{{ $faq['a'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="p-4 bg-white rounded-4 shadow-sm border">
                        <h4 class="fw-bold mb-3"><i class="fa fa-map-marked-alt text-info me-2"></i> Nearby Areas We Serve</h4>
                        <p class="small text-muted mb-3">{{ $location['nearby_text'] }}</p>
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            @foreach($allLocations as $locSlug => $locData)
                                <a href="{{ route('location.show', $locSlug) }}" class="badge rounded-pill text-decoration-none px-3 py-2 {{ $locSlug === $slug ? 'bg-info text-dark' : 'bg-light text-dark border' }}">
                                    {{ $locData['city'] }}
                                </a>
                            @endforeach
                        </div>
                        <a href="{{ route('contact') }}" class="theme-btn btn-style-one w-100">Start Your Project Today</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
