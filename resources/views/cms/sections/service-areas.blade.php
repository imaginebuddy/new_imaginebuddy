<section class="cms-section cms-section-sm" id="service-areas-{{ $section->id }}">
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
      $areas = $section->settings_data['areas'] ?? [];
    @endphp

    @if (!empty($areas))
      <div class="row g-4 justify-content-center">
        @foreach ($areas as $area)
          <div class="col-lg-4 col-md-6">
            <div class="cms-feature-card h-100">
              <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-geo-alt-fill text-mint fs-5"></i>
                <h3 class="cms-feature-title mb-0">{{ $area['region'] ?? 'Market Region' }}</h3>
              </div>
              @if (!empty($area['market_focus']))
                <p class="small fw-semibold text-muted mb-3">{{ $area['market_focus'] }}</p>
              @endif
              @if (!empty($area['highlights']) && is_array($area['highlights']))
                <ul class="cms-checklist mb-0">
                  @foreach ($area['highlights'] as $hl)
                    <li class="cms-checklist-item">
                      <span class="cms-checklist-dot"></span>
                      <span>{{ $hl }}</span>
                    </li>
                  @endforeach
                </ul>
              @endif
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
