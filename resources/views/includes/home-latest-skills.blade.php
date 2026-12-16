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
      <p class="text-muted mt-2 mx-auto small-on-mobile home-skills-subtitle" style="max-width: 920px; font-size: 0.98rem; line-height: 1.6;">
        Explore our newest problem-specific AI art-direction and video blueprints ready to download and run.
      </p>

      <!-- Category Type Tabs (Image / Video) -->
      <div class="d-flex flex-wrap justify-content-center gap-2 mt-3 mt-md-4" id="homeSkillsTabs" role="tablist" aria-label="Filter skills by type">
        <button type="button"
                class="home-skill-tab-pill active"
                data-type="image"
                role="tab"
                aria-selected="true">
          <i class="bi bi-image me-1"></i> Image Skills
        </button>
        <button type="button"
                class="home-skill-tab-pill"
                data-type="video"
                role="tab"
                aria-selected="false">
          <i class="bi bi-camera-reels me-1"></i> Video Skills
        </button>
      </div>
    </div>

    <div id="homeSkillsContainer" class="position-relative">
      <div id="homeSkillsLoading" class="d-none text-center py-5">
        <div class="spinner-border text-success" role="status">
          <span class="visually-hidden">Loading skills...</span>
        </div>
        <p class="text-muted small mt-2 mb-0">Loading skills...</p>
      </div>

      <div id="homeSkillsContent">
        @if ($latestSkills->isNotEmpty())
          <div id="homeSkillsGrid" class="skills-masonry-grid flex-images d-block w-100">
            @foreach ($latestSkills->take(6) as $skill)
              @include('default.skills.partials.card', ['skill' => $skill, 'canDownload' => $canDownloadSkills])
            @endforeach
          </div>
        @else
          <div class="card border rounded-4 p-4 p-md-5 text-center bg-card-custom shadow-xs mx-auto" style="max-width: 640px;">
            <div class="mb-3">
              <i class="bi bi-collection-play fs-1 text-muted opacity-50"></i>
            </div>
            <h3 class="h5 fw-bold title-custom mb-2">No Skills Uploaded Yet</h3>
            <p class="text-muted small mb-0">
              New AI art-direction and video skills are being prepared. Browse the Skills Library to see upcoming releases.
            </p>
          </div>
        @endif
      </div>
    </div>

    <div class="w-100 d-block text-center mt-4 mt-md-5">
      <a href="{{ route('skills.index') }}" class="btn btn-lg btn-main rounded-pill btn-custom px-4 px-md-5 py-2.5 arrow shadow-sm fw-semibold">
        {{ __('misc.view_all') }}
      </a>
    </div>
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

<style>
.home-skill-tab-pill {
  padding: 0.6rem 1.6rem;
  border-radius: 100px;
  font-weight: 700;
  font-size: 0.95rem;
  border: 1px solid #e2e8f0;
  background: #ffffff;
  color: #64748b;
  cursor: pointer;
  transition: all 0.2s ease;
  text-decoration: none !important;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

.home-skill-tab-pill.active,
.home-skill-tab-pill:hover {
  background: var(--color-default, #00d690) !important;
  color: #ffffff !important;
  border-color: var(--color-default, #00d690) !important;
}

[data-bs-theme="dark"] .home-skill-tab-pill,
html[data-bs-theme="dark"] .home-skill-tab-pill {
  border-color: rgba(255, 255, 255, 0.12);
  background: rgba(255, 255, 255, 0.04);
  color: #94a3b8;
}

@media (min-width: 992px) {
  .home-skills-subtitle {
    white-space: nowrap;
  }
}

@media (max-width: 767.98px) {
  .home-skill-tab-pill {
    padding: 0.5rem 0.95rem;
    font-size: 0.84rem;
    white-space: nowrap;
  }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const tabsContainer = document.getElementById('homeSkillsTabs');
  const contentEl = document.getElementById('homeSkillsContent');
  const loadingEl = document.getElementById('homeSkillsLoading');
  if (!contentEl) return;

  let activeType = 'image';
  let hasErrorState = false;
  let activeRequestId = 0;
  let currentController = null;
  const skillsAjaxUrl = @json(route('skills.index'));
  const tabCache = {
    image: null,
    video: null
  };

  const initGridAspects = function () {
    const grid = document.getElementById('homeSkillsGrid');
    if (grid && typeof window.initSkillCardAspects === 'function') {
      window.initSkillCardAspects(grid);
    }
  };

  initGridAspects();

  const renderEmptyState = function (type) {
    const label = type === 'image' ? 'Image Skills' : (type === 'video' ? 'Video Skills' : 'Skills');
    contentEl.innerHTML =
      '<div class="card border rounded-4 p-4 p-md-5 text-center bg-card-custom shadow-xs mx-auto" style="max-width: 640px;">' +
        '<div class="mb-3"><i class="bi bi-collection-play fs-1 text-muted opacity-50"></i></div>' +
        '<h3 class="h5 fw-bold title-custom mb-2">No ' + label + ' Found</h3>' +
        '<p class="text-muted small mb-0">No published ' + label.toLowerCase() + ' are available yet. Check back soon or explore the full library.</p>' +
      '</div>';
  };

  const renderErrorState = function (type) {
    contentEl.innerHTML =
      '<div class="card border rounded-4 p-4 p-md-5 text-center bg-card-custom shadow-xs mx-auto" style="max-width: 640px;">' +
        '<div class="mb-3"><i class="bi bi-exclamation-triangle fs-1 text-warning"></i></div>' +
        '<h3 class="h5 fw-bold title-custom mb-2">Unable to Load Skills</h3>' +
        '<p class="text-muted small mb-3">Please check your connection and try again.</p>' +
        '<div><button type="button" class="btn btn-sm btn-main rounded-pill px-4 fw-semibold home-skills-retry-btn" data-type="' + type + '">Try Again</button></div>' +
      '</div>';
  };

  const setActiveTabButton = function (selectedType) {
    if (!tabsContainer) return;
    tabsContainer.querySelectorAll('.home-skill-tab-pill').forEach(function (btn) {
      const isSelected = (btn.dataset.type || '') === selectedType;
      btn.classList.toggle('active', isSelected);
      btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
    });
  };

  const fetchSkillsByType = function (type) {
    if (currentController) {
      currentController.abort();
    }
    currentController = new AbortController();
    const requestId = ++activeRequestId;
    hasErrorState = false;

    if (loadingEl) loadingEl.classList.remove('d-none');
    contentEl.style.opacity = '0.45';
    contentEl.style.pointerEvents = 'none';

    const params = new URLSearchParams({ sort: 'newest', limit: '6', append: '1', type: type || 'image' });

    fetch(skillsAjaxUrl + '?' + params.toString(), {
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      signal: currentController.signal
    })
      .then(function (res) {
        if (!res.ok) throw new Error('Request failed');
        return res.json();
      })
      .then(function (data) {
        if (requestId !== activeRequestId) return;

        if (data && data.items_html && data.items_html.trim() !== '') {
          contentEl.innerHTML = '<div id="homeSkillsGrid" class="skills-masonry-grid flex-images d-block w-100">' + data.items_html + '</div>';
          initGridAspects();
        } else {
          renderEmptyState(type);
        }
      })
      .catch(function (err) {
        if (err && err.name === 'AbortError') return;
        if (requestId !== activeRequestId) return;
        hasErrorState = true;
        renderErrorState(type);
      })
      .finally(function () {
        if (requestId !== activeRequestId) return;
        if (loadingEl) loadingEl.classList.add('d-none');
        contentEl.style.opacity = '';
        contentEl.style.pointerEvents = '';
      });
  };

  if (tabsContainer) {
    tabsContainer.addEventListener('click', function (e) {
      const tabBtn = e.target.closest('.home-skill-tab-pill');
      if (!tabBtn) return;
      e.preventDefault();

      const nextType = tabBtn.dataset.type || 'image';
      if (nextType === activeType && !hasErrorState) {
        return;
      }

      if (!hasErrorState) {
        const frag = document.createDocumentFragment();
        while (contentEl.firstChild) {
          frag.appendChild(contentEl.firstChild);
        }
        tabCache[activeType] = frag;
      }

      activeType = nextType;
      setActiveTabButton(nextType);

      if (tabCache[nextType]) {
        contentEl.innerHTML = '';
        contentEl.appendChild(tabCache[nextType]);
        tabCache[nextType] = null;
        hasErrorState = false;
        initGridAspects();
        return;
      }

      fetchSkillsByType(nextType);
    });
  }

  contentEl.addEventListener('click', function (e) {
    const retryBtn = e.target.closest('.home-skills-retry-btn');
    if (retryBtn) {
      e.preventDefault();
      fetchSkillsByType(retryBtn.dataset.type || activeType);
      return;
    }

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
