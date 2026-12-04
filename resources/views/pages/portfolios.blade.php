@extends('layouts.app')

@section('title', 'Website Portfolio – E-Commerce, Nursery, Interior & Travel Websites – ' . ($siteSettings['site_title'] ?? 'MS Solutions'))
@section('meta_description', 'Browse 19+ live website designs including Nursery E-Commerce stores, Online Marketplaces, Interior Design, Tours & Travels, Real Estate, and Corporate Business websites by MS Solutions.')
@section('meta_keywords', 'website portfolio, ecommerce website examples, nursery website design, interior design website, tours and travels website, business website design, MS Solutions portfolio')

@section('content')
    @php
        $hero = $sections['portfolios_hero'] ?? null;
    @endphp

    <!-- Banner -->
    <section class="hero-slider-section" style="padding: 60px 0;">
        <div class="auto-container">
            <div class="hero-content">
                <span class="sub-title">{{ $hero->badge ?? 'Our Work' }}</span>
                <h1>{{ $hero->title ?? 'Recent Projects & Portfolios' }}</h1>
                <p>{{ $hero->subtitle ?? 'Explore our full catalog of Nursery E-Commerce stores, Online Marketplaces, Interior Design, Tours & Travels, Real Estate, and Corporate Business websites.' }}</p>
            </div>
        </div>
    </section>

    <!-- Portfolio Gallery Grid -->
    <section class="py-5">
        <div class="auto-container">
            <!-- Interactive Category Filter Pills -->
            <div class="portfolio-filter-bar mb-4" data-portfolio-filter-group="portfolios">
                <button type="button" class="portfolio-filter-btn active" data-filter="all">
                    <i class="fa fa-th-large me-1"></i> All Websites ({{ $portfolios->count() }})
                </button>
                <button type="button" class="portfolio-filter-btn" data-filter="nursery">
                    <i class="fa fa-leaf me-1"></i> Nursery E-Commerce
                </button>
                <button type="button" class="portfolio-filter-btn" data-filter="ecommerce">
                    <i class="fa fa-shopping-bag me-1"></i> E-Commerce Stores
                </button>
                <button type="button" class="portfolio-filter-btn" data-filter="interior">
                    <i class="fa fa-couch me-1"></i> Interior Design
                </button>
                <button type="button" class="portfolio-filter-btn" data-filter="travel">
                    <i class="fa fa-plane-departure me-1"></i> Tours &amp; Travels
                </button>
                <button type="button" class="portfolio-filter-btn" data-filter="business">
                    <i class="fa fa-building me-1"></i> Business &amp; Corporate
                </button>
            </div>

            <div class="row g-4" id="all-portfolio-grid">
                @forelse($portfolios as $portfolio)
                    @php
                        $catLower = strtolower($portfolio->category ?? '');
                        $filterTags = 'all';
                        if (str_contains($catLower, 'nursery')) {
                            $filterTags .= ' nursery ecommerce';
                        } elseif (str_contains($catLower, 'commerce') || str_contains($catLower, 'retail') || str_contains($catLower, 'hypermarket') || str_contains($catLower, 'jewelry')) {
                            $filterTags .= ' ecommerce';
                        }
                        if (str_contains($catLower, 'interior')) {
                            $filterTags .= ' interior business';
                        }
                        if (str_contains($catLower, 'travel') || str_contains($catLower, 'tour') || str_contains($catLower, 'transport')) {
                            $filterTags .= ' travel business';
                        }
                        if (str_contains($catLower, 'business') || str_contains($catLower, 'real estate') || str_contains($catLower, 'health') || str_contains($catLower, 'ngo') || str_contains($catLower, 'charity') || str_contains($catLower, 'corporate')) {
                            $filterTags .= ' business';
                        }
                    @endphp
                    <div class="col-lg-4 col-md-6 portfolio-grid-item" data-groups="{{ $filterTags }}">
                        <a href="{{ $portfolio->project_url ?? '#' }}" target="_blank" rel="noopener noreferrer" class="project-block-home3">
                            <span class="portfolio-cat-pill">{{ $portfolio->category }}</span>
                            <img src="{{ $portfolio->image_url }}" alt="{{ $portfolio->title }}" loading="lazy">
                            <div class="caption-box">
                                <div class="caption-text">
                                    <h4>{{ $portfolio->title }}</h4>
                                    @if($portfolio->description)
                                        <p class="caption-desc">{{ \Illuminate\Support\Str::limit($portfolio->description, 68) }}</p>
                                    @endif
                                </div>
                                <span class="visit-btn">Visit Site <i class="fa fa-external-link-alt"></i></span>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted">
                        <p>No portfolio items added yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
