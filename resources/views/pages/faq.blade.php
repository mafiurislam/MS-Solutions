@extends('layouts.app')

@section('title', 'Best Website Development, Digital Marketing & App Development Company Near Me FAQ – ' . ($siteSettings['site_title'] ?? 'WebGrid'))
@section('meta_description', 'Answers to top questions about choosing the best web developer company near me, digital marketing company near me, mobile app development & website design in Kolkata, Howrah, Bagnan & West Bengal.')
@section('meta_keywords', 'digital marketing company near me, web developer company near me, best website development company, best digital marketing company, app development company, web development company in howrah, website development company near howrah, bagnan, kolkata, west bengal')

@push('schema')
@if(isset($faqs) && $faqs->count() > 0)
@php
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faqs->map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f->question,
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $f->answer,
            ],
        ])->values()->all(),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif
@endpush

@section('content')
    @php
        $hero = $sections['faq_hero'] ?? null;
    @endphp

    <!-- Banner -->
    <section class="hero-slider-section" style="padding: 60px 0;">
        <div class="auto-container">
            <div class="hero-content">
                <span class="sub-title">{{ $hero->badge ?? 'Help Center' }}</span>
                <h1>{{ $hero->title ?? 'Frequently Asked Questions' }}</h1>
                <p>{{ $hero->subtitle ?? 'Answers to common questions about our custom web design, development, and marketing packages.' }}</p>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-5">
        <div class="auto-container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="accordion" id="faqPageAccordion">
                        @foreach($faqs as $index => $faq)
                            <div class="accordion-item">
                                <h3 class="accordion-header" id="faqHeadingP{{ $faq->id }}">
                                    <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseP{{ $faq->id }}">
                                        {{ $faq->question }}
                                    </button>
                                </h3>
                                <div id="faqCollapseP{{ $faq->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#faqPageAccordion">
                                    <div class="accordion-body">
                                        {{ $faq->answer }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
