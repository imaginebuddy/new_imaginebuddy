<section class="cms-section cms-section-sm" id="trust-indicators-{{ $section->id }}">
  <div class="container">
    @if (!empty($section->heading))
      <div class="cms-section-header">
        @if (!empty($section->badge))
          <span class="cms-eyebrow-badge mb-2">{{ $section->badge }}</span>
        @endif
        <h2 class="cms-section-title">{{ $section->heading }}</h2>
        @if (!empty($section->subheading))
          <p class="cms-section-sub">{{ $section->subheading }}</p>
        @endif
      </div>
    @endif

    @php
      $cards = $section->cards;
    @endphp

    @if (!empty($cards))
      <div class="row g-3 g-lg-4 justify-content-center">
        @foreach ($cards as $card)
          <div class="col-lg-4 col-md-6">
            <div class="cms-trust-card h-100">
              <div class="cms-feature-icon mb-3">
                <i class="{{ $card['icon'] ?? 'bi bi-shield-check' }}"></i>
              </div>
              <h3 class="cms-feature-title">{{ $card['title'] ?? 'Verified Standard' }}</h3>
              <p class="cms-feature-desc">{{ $card['description'] ?? '' }}</p>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
