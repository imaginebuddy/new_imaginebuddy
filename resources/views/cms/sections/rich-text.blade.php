<section class="cms-section cms-section-sm" id="guide-{{ $section->id }}">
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

    @if (!empty($section->content))
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="cms-feature-card cms-rich-text-card">
            <div class="cms-rich-text-body">
              @php
                $rawContent = trim($section->content);
                $hasHtmlTags = $rawContent !== strip_tags($rawContent);
              @endphp
              @if ($hasHtmlTags)
                {!! $rawContent !!}
              @else
                {!! nl2br(e($rawContent)) !!}
              @endif
            </div>
          </div>
        </div>
      </div>
    @endif
  </div>
</section>
