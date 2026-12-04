@php
    $groupOrder = [
        'E-Commerce' => ['icon' => 'fa fa-shopping-bag', 'accent' => '#0284c7'],
        'Medicine & Doctor' => ['icon' => 'fa fa-stethoscope', 'accent' => '#059669'],
        'Tours & Travels' => ['icon' => 'fa fa-plane-departure', 'accent' => '#d97706'],
        'Real Estate & Interior' => ['icon' => 'fa fa-building', 'accent' => '#7c3aed'],
        'Corporate & Business' => ['icon' => 'fa fa-briefcase', 'accent' => '#2563eb'],
        'NGO & Charity' => ['icon' => 'fa fa-hand-holding-heart', 'accent' => '#e11d48'],
    ];

    $normalizeGroup = static function (?string $rawCategory): string {
        $c = strtolower(trim((string) $rawCategory));
        if (str_contains($c, 'commerce') || str_contains($c, 'nursery') || str_contains($c, 'retail') || str_contains($c, 'jewelry') || str_contains($c, 'hypermarket')) {
            return 'E-Commerce';
        }
        if (str_contains($c, 'medicine') || str_contains($c, 'doctor') || str_contains($c, 'health') || str_contains($c, 'hospital') || str_contains($c, 'clinic') || str_contains($c, 'pharma')) {
            return 'Medicine & Doctor';
        }
        if (str_contains($c, 'tour') || str_contains($c, 'travel') || str_contains($c, 'transport')) {
            return 'Tours & Travels';
        }
        if (str_contains($c, 'real estate') || str_contains($c, 'property') || str_contains($c, 'interior')) {
            return 'Real Estate & Interior';
        }
        if (str_contains($c, 'ngo') || str_contains($c, 'charity') || str_contains($c, 'foundation')) {
            return 'NGO & Charity';
        }
        if (str_contains($c, 'corporate') || str_contains($c, 'business') || str_contains($c, 'service') || str_contains($c, 'web')) {
            return 'Corporate & Business';
        }
        return $rawCategory ?: 'Corporate & Business';
    };

    $groupedPortfolios = $portfolios->groupBy(fn ($item) => $normalizeGroup($item->category));

    // Order known categories first, then any custom categories created by admin
    $orderedGroups = collect();
    foreach ($groupOrder as $name => $meta) {
        if ($groupedPortfolios->has($name) && $groupedPortfolios->get($name)->isNotEmpty()) {
            $orderedGroups->put($name, $groupedPortfolios->get($name));
        }
    }
    foreach ($groupedPortfolios as $name => $items) {
        if (! $orderedGroups->has($name) && $items->isNotEmpty()) {
            $orderedGroups->put($name, $items);
        }
    }
@endphp

@forelse($orderedGroups as $groupName => $items)
    @php
        $meta = $groupOrder[$groupName] ?? ['icon' => 'fa fa-globe', 'accent' => '#0284c7'];
    @endphp
    <div class="portfolio-subsection mb-5">
        <div class="portfolio-subsection-head">
            <div class="portfolio-subsection-title-wrap">
                <span class="portfolio-subsection-icon" style="background: {{ $meta['accent'] }}1a; color: {{ $meta['accent'] }};">
                    <i class="{{ $meta['icon'] }}"></i>
                </span>
                <h3 class="portfolio-subsection-title">{{ $groupName }}</h3>
            </div>
            <span class="portfolio-subsection-count">{{ $items->count() }} {{ $items->count() === 1 ? 'Website' : 'Websites' }}</span>
        </div>

        <div class="row g-4">
            @foreach($items as $portfolio)
                <div class="col-lg-4 col-md-6 col-12">
                    <a href="{{ $portfolio->project_url ?? '#' }}" target="_blank" rel="noopener noreferrer" class="portfolio-clean-card">
                        <div class="portfolio-clean-media">
                            <img src="{{ $portfolio->image_url }}" alt="{{ $portfolio->title }}" loading="lazy">
                        </div>
                        <div class="portfolio-clean-footer">
                            <h4 class="portfolio-clean-title">{{ $portfolio->title }}</h4>
                            <span class="portfolio-clean-visit">Visit <i class="fa fa-arrow-up-right-from-square"></i></span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@empty
    <div class="text-center text-muted py-4">
        <p>No portfolios available yet.</p>
    </div>
@endforelse
