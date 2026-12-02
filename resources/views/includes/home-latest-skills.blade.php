@php
  $latestSkills = $latestSkills ?? collect();
  $canDownloadSkills = $canDownloadSkills ?? (auth()->check() ? auth()->user()->canDownloadSkills() : false);
@endphp

@include('default.skills.partials.card_styles')

<section class="section py-4 py-md-5 home-latest-skills-section position-relative border-bottom">
  <div class="container px-3 px-md-4">
    <div class="btn-block text-center mb-4 mb-md-5">
      <div class="text-uppercase fw-bold small mb-2" style="letter-spacing: 0.14em; font-size: clamp(0.72rem, 1.8vw, 0.8rem); color: #00d690;">
        AI SKILLS LIBRARY
      </div>
      <h2 class="m-0 fw-bold title-custom" style="font-size: clamp(1.45rem, 3.2vw, 1.85rem);">
        Latest Uploaded Skills
      </h2>
      <p class="text-muted mt-2 mx-auto small-on-mobile" style="max-width: 680px; font-size: 0.98rem; line-height: 1.6;">
        Explore our newest problem-specific AI art-direction and video blueprints ready to download and run.
      </p>
    </div>

    @if ($latestSkills->isNotEmpty())
      <div id="homeSkillsGrid" class="skills-masonry-grid flex-images d-block w-100">
        @foreach ($latestSkills->take(6) as $skill)
          @include('default.skills.partials.card', ['skill' => $skill, 'canDownload' => $canDownloadSkills])
        @endforeach
      </div>

      <div class="w-100 d-block text-center mt-4 mt-md-5">
        <a href="{{ route('skills.index') }}" class="btn btn-lg btn-main rounded-pill btn-custom px-4 px-md-5 py-2.5 arrow shadow-sm fw-semibold">
          {{ __('misc.view_all') }}
        </a>
      </div>
    @else
      <div class="card border rounded-4 p-4 p-md-5 text-center bg-card-custom shadow-xs mx-auto" style="max-width: 640px;">
        <div class="mb-3">
          <i class="bi bi-collection-play fs-1 text-muted opacity-50"></i>
        </div>
        <h3 class="h5 fw-bold title-custom mb-2">No Skills Uploaded Yet</h3>
        <p class="text-muted small mb-4">
          New AI art-direction and video skills are being prepared. Browse the Skills Library to see upcoming releases.
        </p>
        <div>
          <a href="{{ route('skills.index') }}" class="btn btn-main rounded-pill btn-custom px-4 py-2 fw-semibold">
            {{ __('misc.view_all') }}
          </a>
        </div>
      </div>
    @endif
  </div>
</section>

<div class="modal fade" id="homeSkillQuickViewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow-lg" id="homeSkillQuickViewContent">
      <div class="p-5 text-center">
        <div class="spinner-border text-success" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const grid = document.getElementById('homeSkillsGrid');
  if (!grid) return;

  if (typeof window.initSkillCardAspects === 'function') {
    window.initSkillCardAspects(grid);
  }

  grid.addEventListener('click', function (e) {
    const shareBtn = e.target.closest('.btn-skill-share');
    if (shareBtn) {
      e.preventDefault();
      e.stopPropagation();
      const url = shareBtn.getAttribute('data-share-url') || window.location.href;
      const title = shareBtn.getAttribute('data-share-title') || document.title;
      const notifyShared = function () {
        const originalHtml = shareBtn.innerHTML;
        shareBtn.innerHTML = '<i class="bi bi-check2 text-success"></i>';
        setTimeout(function () {
          shareBtn.innerHTML = originalHtml;
        }, 2000);
      };
      if (navigator.share) {
        navigator.share({ title: title, url: url }).catch(function () {});
      } else if (navigator.clipboard) {
        navigator.clipboard.writeText(url).then(notifyShared).catch(notifyShared);
      } else {
        notifyShared();
      }
      return;
    }

    const qvBtn = e.target.closest('.quick-view-btn');
    if (qvBtn) {
      e.preventDefault();
      e.stopPropagation();
      const skillId = qvBtn.dataset.skillId;
      const modalEl = document.getElementById('homeSkillQuickViewModal');
      const modalContent = document.getElementById('homeSkillQuickViewContent');
      if (!skillId || !modalEl || !modalContent) return;

      modalContent.innerHTML = '<div class="p-5 text-center"><div class="spinner-border text-success" role="status"></div></div>';
      if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      } else if (typeof $ !== 'undefined') {
        $(modalEl).modal('show');
      }

      fetch('{{ url("skills/ajax/quick-view") }}/' + encodeURIComponent(skillId), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
        .then(function (res) {
          if (!res.ok) throw new Error('Request failed');
          return res.text();
        })
        .then(function (html) {
          modalContent.innerHTML = html;
          if (typeof window.initQuickViewMedia === 'function') {
            window.initQuickViewMedia(modalContent);
          }
        })
        .catch(function () {
          modalContent.innerHTML = '<div class="p-4 text-center text-danger">Failed to load skill preview. Please try again.</div>';
        });
    }
  });
});
</script>
