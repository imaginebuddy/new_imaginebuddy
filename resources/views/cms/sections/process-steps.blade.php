<section class="cms-section" id="process-steps-{{ $section->id }}">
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
      $steps = $section->steps;
    @endphp

    @if (!empty($steps))
      <div class="row g-4">
        @foreach ($steps as $idx => $step)
          <div class="col-lg-4 col-md-6">
            <div class="cms-process-step-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="cms-process-step-num">{{ $step['step'] ?? sprintf('%02d', $idx + 1) }}</span>
                <span class="cms-feature-icon mb-0">
                  <i class="{{ $step['icon'] ?? 'bi bi-arrow-right-circle' }}"></i>
                </span>
              </div>
              <h3 class="cms-feature-title">{{ $step['title'] ?? ('Step ' . ($idx + 1)) }}</h3>
              <p class="cms-feature-desc">{{ $step['description'] ?? '' }}</p>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
