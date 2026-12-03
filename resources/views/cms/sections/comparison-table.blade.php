<section class="cms-section cms-section-sm" id="comparison-{{ $section->id }}">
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
      $rows = $section->settings_data['rows'] ?? [];
    @endphp

    @if (!empty($rows))
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="cms-comparison-card table-responsive">
            <table class="table mb-0 cms-comparison-table align-middle">
              <thead>
                <tr>
                  <th>Capability</th>
                  <th>Traditional Studio</th>
                  <th class="cms-comparison-highlight">ImagineBuddy AI</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($rows as $row)
                  <tr>
                    <td class="fw-semibold">{{ $row['feature'] ?? '' }}</td>
                    <td class="text-muted">{{ $row['traditional'] ?? '' }}</td>
                    <td class="cms-comparison-highlight fw-semibold">
                      <i class="bi bi-check-circle-fill text-mint me-1"></i> {{ $row['imaginebuddy'] ?? '' }}
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    @endif
  </div>
</section>
