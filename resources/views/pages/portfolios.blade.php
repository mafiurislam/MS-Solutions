@extends('layouts.app')

@section('title', 'Website Portfolio – E-Commerce, Medicine, Doctor, Travel, Real Estate, Corporate & NGO – ' . ($siteSettings['site_title'] ?? 'WebGrid'))
@section('meta_description', 'Browse 25+ live website designs across E-Commerce, Medicine & Doctor, Tours & Travels, Real Estate & Interior, Corporate Business, and NGO categories by WebGrid.')
@section('meta_keywords', 'website portfolio, ecommerce website design, medicine website, doctor portal, tours and travels website, real estate website, corporate website, ngo website, WebGrid portfolio')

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
                <p>{{ $hero->subtitle ?? 'Explore our complete website showcase across E-Commerce, Medicine & Doctor, Tours & Travels, Real Estate & Interior, Corporate Business, and NGO sectors.' }}</p>
            </div>
        </div>
    </section>

    <!-- Portfolio Gallery Grouped by Business Sub-Sections (No Top Tabs, Clean Bold Titles Only) -->
    <section class="py-5">
        <div class="auto-container">
            @include('partials.portfolio-showcase', ['portfolios' => $portfolios])
        </div>
    </section>
@endsection
