<section class="cms-section" id="use-cases-{{ $section->id }}">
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
      <div class="row g-4">
        @foreach ($cards as $card)
          <div class="col-lg-4 col-md-6">
            <div class="cms-role-card h-100">
              @if (!empty($card['tag']))
                <div class="mb-2">
                  <span class="cms-role-tag">{{ $card['tag'] }}</span>
                </div>
              @endif
              <h3 class="cms-role-title">{{ $card['title'] ?? 'Application' }}</h3>
              <p class="cms-role-desc">{{ $card['description'] ?? '' }}</p>
              @if (!empty($card['outcome']))
                <div class="small fw-semibold text-mint mt-2">
                  <i class="bi bi-graph-up-arrow me-1"></i> {{ $card['outcome'] }}
                </div>
              @endif
              @if (!empty($card['cta_text']))
                <div class="mt-auto pt-3">
                  <a href="{{ $card['cta_url'] ?? url('register') }}" class="cms-role-link">
                    {{ $card['cta_text'] }} <i class="bi bi-arrow-right ms-1"></i>
                  </a>
                </div>
              @endif
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
