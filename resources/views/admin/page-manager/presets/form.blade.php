@extends('admin.layout')

@section('content')
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2 align-items-center">
        <div class="col-sm-7">
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <h1 class="m-0 text-dark fw-bold">
              <i class="bi bi-layers-half me-2 text-primary"></i>
              {{ $isEdit ? 'Edit Preset: ' . $preset->name : 'Create Vertical Section Preset' }}
            </h1>
            @if ($isEdit)
              <span class="badge bg-light text-dark border">v{{ $preset->version }}</span>
              <span class="badge {{ $preset->is_active ? 'bg-success' : 'bg-secondary' }}">
                {{ $preset->is_active ? 'Active' : 'Inactive' }}
              </span>
            @endif
          </div>
          <p class="text-muted small mb-0">Changes saved here apply only to new pages (or explicit preset loads) and never alter existing published pages.</p>
        </div>
        <div class="col-sm-5 text-end">
          @if ($isEdit)
            <a href="{{ url('panel/admin/page-manager/presets/export-json/' . $preset->id) }}" class="btn btn-outline-primary rounded-pill px-3 me-1">
              <i class="bi bi-download me-1"></i> Export JSON
            </a>
          @endif
          <a href="{{ url('panel/admin/page-manager/presets') }}" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> All Presets
          </a>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      @if (session('success_message'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
          <i class="bi bi-check-circle-fill me-2"></i> {{ session('success_message') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      <form id="presetBuilderForm" action="{{ $isEdit ? url('panel/admin/page-manager/presets/update/' . $preset->id) : url('panel/admin/page-manager/presets/create') }}" method="POST">
        @csrf
        <input type="hidden" name="sections_json" id="sectionsJsonInput" value="{{ json_encode($preset->sections_config ?? []) }}">

        <div class="row g-4">
          <!-- Left Column: Preset Metadata & Safety -->
          <div class="col-lg-4">
            <div class="card card-outline card-primary shadow-sm mb-4">
              <div class="card-header bg-light">
                <h6 class="fw-bold m-0"><i class="bi bi-sliders me-1"></i> Preset Configuration</h6>
              </div>
              <div class="card-body">
                <div class="mb-3">
                  <label class="form-label fw-bold">Preset Name <span class="text-danger">*</span></label>
                  <input type="text" name="name" id="presetNameInput" class="form-control" value="{{ old('name', $preset->name) }}" placeholder="e.g. Marketplace Standard" required>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-bold">Unique Identifier</label>
                  <input type="text" name="identifier" id="presetIdentifierInput" class="form-control font-monospace" value="{{ old('identifier', $preset->identifier) }}" placeholder="e.g. marketplace-standard">
                  <div class="form-text">URL-safe unique key. Auto-generated if left blank.</div>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-bold">Target Vertical <span class="text-danger">*</span></label>
                  <select name="route_prefix" class="form-select" required>
                    @foreach ($verticals as $vKey => $vCfg)
                      <option value="{{ $vKey }}" {{ old('route_prefix', $preset->route_prefix) === $vKey ? 'selected' : '' }}>
                        {{ $vCfg['label'] }} (/{{ $vKey }})
                      </option>
                    @endforeach
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-bold">Description</label>
                  <textarea name="description" rows="2" class="form-control" placeholder="Short summary of when this preset is used...">{{ old('description', $preset->description) }}</textarea>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-bold">Internal Notes</label>
                  <textarea name="notes" rows="2" class="form-control" placeholder="Admin notes or changelog...">{{ old('notes', $preset->notes) }}</textarea>
                </div>

                <div class="form-check form-switch p-3 bg-light rounded border mb-3">
                  <input class="form-check-input ms-0 me-2" type="checkbox" name="is_active" value="1" id="presetIsActiveSwitch" {{ old('is_active', $preset->is_active ?? true) ? 'checked' : '' }}>
                  <label class="form-check-label fw-bold" for="presetIsActiveSwitch">Active for New Pages</label>
                  <div class="small text-muted mt-1">Inactive presets are never auto-applied to new pages.</div>
                </div>

                <div class="d-grid gap-2">
                  <button type="button" class="btn btn-primary rounded-pill fw-bold" id="btnOpenLivePreview">
                    <i class="bi bi-display me-1"></i> Live Preview
                  </button>
                  <button type="button" class="btn btn-outline-info rounded-pill" id="btnPreviewPreset">
                    <i class="bi bi-eye me-1"></i> Preview Page Structure
                  </button>
                  <button type="submit" class="btn btn-success rounded-pill fw-bold py-2">
                    <i class="bi bi-check2-circle me-1"></i> {{ $isEdit ? 'Save Preset (v' . ($preset->version + 1) . ')' : 'Create Preset' }}
                  </button>
                </div>
              </div>
            </div>

            @if ($isEdit && !empty($preset->previous_config))
              <div class="card card-outline card-warning shadow-sm">
                <div class="card-header bg-light">
                  <h6 class="fw-bold m-0"><i class="bi bi-clock-history me-1"></i> Revision Safety</h6>
                </div>
                <div class="card-body">
                  <p class="small text-muted mb-2">
                    Previous snapshot saved (v{{ $preset->previous_config['version'] ?? ($preset->version - 1) }}).
                  </p>
                  <button type="submit" form="restorePreviousForm" class="btn btn-sm btn-outline-warning w-100" onclick="return confirm('Restore the previous preset configuration?')">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Restore Previous Version
                  </button>
                </div>
              </div>
            @endif
          </div>

          <!-- Right Column: Section Builder Preset Editor -->
          <div class="col-lg-8">
            <div class="card card-outline card-secondary shadow-sm">
              <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                  <h5 class="fw-bold m-0"><i class="bi bi-list-ol me-1"></i> Preset Sections (<span id="presetSectionsCount">0</span>)</h5>
                  <small class="text-muted">Drag and drop rows to reorder, toggle visibility, or configure default content and JSON settings.</small>
                </div>
                <div class="d-flex gap-2 align-items-center flex-wrap">
                  <select id="addSectionTypeSelect" class="form-select form-select-sm" style="min-width: 240px;">
                    @foreach (($groupedSectionLibrary ?? []) as $catName => $catSections)
                      <optgroup label="{{ $catName }}">
                        @foreach ($catSections as $sType => $sMeta)
                          <option value="{{ $sType }}">{{ $sMeta['label'] }} {{ !empty($sMeta['required']) ? '(Required)' : '' }}</option>
                        @endforeach
                      </optgroup>
                    @endforeach
                  </select>
                  <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 text-nowrap" id="btnAddPresetSection">
                    <i class="bi bi-plus-lg me-1"></i> Add Section
                  </button>
                </div>
              </div>

              <div class="px-3 py-2 bg-light border-bottom small text-muted" id="selectedSectionTypeHint">
                Select a section component above to see its purpose and category.
              </div>

              <div class="card-body">
                <div id="presetSectionsContainer" class="d-flex flex-column gap-3"></div>
              </div>
            </div>
          </div>
        </div>
      </form>

      @if ($isEdit && !empty($preset->previous_config))
        <form id="restorePreviousForm" action="{{ url('panel/admin/page-manager/presets/restore/' . $preset->id) }}" method="POST" class="d-none">
          @csrf
        </form>
      @endif
    </div>
  </section>
</div>

<!-- Modal: Preview Resulting Page Structure -->
<div class="modal fade" id="presetPreviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-light">
        <h5 class="modal-title fw-bold"><i class="bi bi-eye text-primary me-2"></i>Preset Structure Preview</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="presetPreviewBody"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btnStructureToLivePreview">
          <i class="bi bi-display me-1"></i> Live Preview
        </button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal: Live Frontend Page Preview (Responsive Iframe) -->
<div class="modal fade" id="liveFrontendPreviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen">
    <div class="modal-content bg-dark">
      <div class="modal-header bg-white border-bottom py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
          <h5 class="modal-title fw-bold m-0 text-dark">
            <i class="bi bi-display text-primary me-2"></i>Live Frontend Page Preview
          </h5>
          <span class="badge bg-info text-dark" id="livePreviewMetaBadge">0 active sections</span>
        </div>

        <div class="btn-group btn-group-sm" role="group" aria-label="Device preview controls">
          <button type="button" class="btn btn-primary live-device-btn active" data-width="100%" title="Desktop view">
            <i class="bi bi-laptop me-1"></i> Desktop
          </button>
          <button type="button" class="btn btn-outline-secondary live-device-btn" data-width="768px" title="Tablet view">
            <i class="bi bi-tablet me-1"></i> Tablet
          </button>
          <button type="button" class="btn btn-outline-secondary live-device-btn" data-width="375px" title="Mobile view">
            <i class="bi bi-phone me-1"></i> Mobile
          </button>
        </div>

        <div class="d-flex align-items-center gap-2">
          <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" id="btnRefreshLivePreview">
            <i class="bi bi-arrow-clockwise me-1"></i> Refresh
          </button>
          <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">
            <i class="bi bi-arrow-left me-1"></i> Back to Editor
          </button>
        </div>
      </div>

      <div class="modal-body p-0 position-relative d-flex justify-content-center align-items-stretch bg-secondary bg-opacity-25 overflow-auto">
        <div id="livePreviewLoading" class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-50 d-none" style="z-index: 10;">
          <div class="bg-white rounded-3 px-4 py-3 shadow d-flex align-items-center gap-2">
            <span class="spinner-border spinner-border-sm text-primary"></span>
            <span class="fw-semibold small text-dark">Rendering live frontend preview...</span>
          </div>
        </div>

        <div id="livePreviewError" class="alert alert-danger m-4 align-self-start d-none" style="max-width: 600px;"></div>

        <iframe id="livePreviewFrame"
          title="Live Frontend Preset Preview"
          class="bg-white border-0 shadow-lg my-0"
          style="width: 100%; height: 100%; min-height: calc(100vh - 60px); transition: width 0.2s ease;"></iframe>
      </div>
    </div>
  </div>
</div>
@endsection

@section('javascript')
<script>
(function() {
  const sectionLibrary = @json($sectionLibrary);
  let sections = @json($preset->sections_config ?? []);
  if (!Array.isArray(sections)) sections = [];

  const container = document.getElementById('presetSectionsContainer');
  const countEl = document.getElementById('presetSectionsCount');
  const hiddenInput = document.getElementById('sectionsJsonInput');
  const addSelect = document.getElementById('addSectionTypeSelect');
  const addBtn = document.getElementById('btnAddPresetSection');
  const form = document.getElementById('presetBuilderForm');

  function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  let livePreviewTimer = null;

  function syncHidden() {
    hiddenInput.value = JSON.stringify(sections);
    countEl.textContent = sections.length;
    const liveModal = document.getElementById('liveFrontendPreviewModal');
    if (liveModal && liveModal.classList.contains('show')) {
      clearTimeout(livePreviewTimer);
      livePreviewTimer = setTimeout(loadLiveFrontendPreview, 350);
    }
  }

  let dragIndex = null;

  function renderSections() {
    container.innerHTML = '';

    if (sections.length === 0) {
      container.innerHTML = '<div class="text-center py-5 text-muted border rounded-3 bg-light">No sections in this preset yet. Select a component above and click <strong>Add Section</strong>.</div>';
      syncHidden();
      return;
    }

    sections.forEach((sec, idx) => {
      const meta = sectionLibrary[sec.type] || { label: sec.type, description: '' };
      const isActive = sec.is_active !== false;
      const settingsStr = sec.settings && Object.keys(sec.settings).length > 0
        ? JSON.stringify(sec.settings, null, 2)
        : '';

      const card = document.createElement('div');
      card.className = 'card border shadow-xs preset-section-card ' + (isActive ? 'bg-white' : 'bg-light opacity-75');
      card.setAttribute('draggable', 'true');
      card.dataset.index = idx;

      card.innerHTML = `
        <div class="card-header d-flex align-items-center justify-content-between py-2 px-3 bg-light">
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="text-muted" style="cursor: grab;" title="Drag to reorder"><i class="bi bi-grip-vertical fs-5"></i></span>
            <span class="badge bg-dark">${idx + 1}</span>
            <span class="badge bg-secondary text-uppercase">${escapeHtml(sec.type)}</span>
            ${meta.required ? '<span class="badge bg-warning text-dark">Required</span>' : '<span class="badge bg-light text-muted border">Optional</span>'}
            <span class="fw-bold text-dark">${escapeHtml(sec.heading || meta.label)}</span>
          </div>
          <div class="d-flex align-items-center gap-2">
            <div class="form-check form-switch m-0">
              <input class="form-check-input sec-toggle-active" type="checkbox" ${isActive ? 'checked' : ''} title="Enable/Disable Section">
            </div>
            <button type="button" class="btn btn-xs btn-outline-secondary sec-move-up" ${idx === 0 ? 'disabled' : ''} title="Move Up"><i class="bi bi-arrow-up"></i></button>
            <button type="button" class="btn btn-xs btn-outline-secondary sec-move-down" ${idx === sections.length - 1 ? 'disabled' : ''} title="Move Down"><i class="bi bi-arrow-down"></i></button>
            <button type="button" class="btn btn-xs btn-outline-primary sec-toggle-details" title="Configure"><i class="bi bi-sliders"></i></button>
            <button type="button" class="btn btn-xs btn-outline-danger sec-remove" title="Remove"><i class="bi bi-trash"></i></button>
          </div>
        </div>
        <div class="card-body p-3 sec-details d-none">
          <div class="row g-2">
            <div class="col-md-4">
              <label class="form-label small fw-bold mb-1">Eyebrow Badge</label>
              <input type="text" class="form-control form-control-sm sec-input-badge" value="${escapeHtml(sec.badge || '')}" placeholder="e.g. CORE ADVANTAGES">
            </div>
            <div class="col-md-8">
              <label class="form-label small fw-bold mb-1">Default Heading</label>
              <input type="text" class="form-control form-control-sm sec-input-heading" value="${escapeHtml(sec.heading || '')}" placeholder="Leave blank for Page Title (Hero)">
            </div>
            <div class="col-12">
              <label class="form-label small fw-bold mb-1">Default Subheading</label>
              <textarea rows="2" class="form-control form-control-sm sec-input-subheading" placeholder="Explanatory subtitle...">${escapeHtml(sec.subheading || '')}</textarea>
            </div>
            <div class="col-12">
              <label class="form-label small fw-bold mb-1">Default HTML Content (Optional)</label>
              <textarea rows="2" class="form-control form-control-sm font-monospace sec-input-content" placeholder="<p>...</p>">${escapeHtml(sec.content || '')}</textarea>
            </div>
            <div class="col-12">
              <label class="form-label small fw-bold mb-1">Default Settings JSON (cards, specs, stats, faqs)</label>
              <textarea rows="4" class="form-control form-control-sm font-monospace sec-input-settings" placeholder='{"cards": [...]}'>${escapeHtml(settingsStr)}</textarea>
              <div class="small text-danger mt-1 d-none sec-settings-error">Invalid JSON syntax</div>
            </div>
          </div>
        </div>
      `;

      // Drag & Drop handlers
      card.addEventListener('dragstart', function() {
        dragIndex = idx;
        card.classList.add('border-primary');
      });
      card.addEventListener('dragend', function() {
        card.classList.remove('border-primary');
      });
      card.addEventListener('dragover', function(e) {
        e.preventDefault();
      });
      card.addEventListener('drop', function(e) {
        e.preventDefault();
        if (dragIndex === null || dragIndex === idx) return;
        const moved = sections.splice(dragIndex, 1)[0];
        sections.splice(idx, 0, moved);
        dragIndex = null;
        renderSections();
      });

      // Controls
      card.querySelector('.sec-toggle-details').addEventListener('click', function() {
        card.querySelector('.sec-details').classList.toggle('d-none');
      });
      card.querySelector('.sec-toggle-active').addEventListener('change', function(e) {
        sections[idx].is_active = e.target.checked;
        renderSections();
      });
      card.querySelector('.sec-move-up').addEventListener('click', function() {
        if (idx > 0) {
          [sections[idx - 1], sections[idx]] = [sections[idx], sections[idx - 1]];
          renderSections();
        }
      });
      card.querySelector('.sec-move-down').addEventListener('click', function() {
        if (idx < sections.length - 1) {
          [sections[idx], sections[idx + 1]] = [sections[idx + 1], sections[idx]];
          renderSections();
        }
      });
      card.querySelector('.sec-remove').addEventListener('click', function() {
        sections.splice(idx, 1);
        renderSections();
      });

      // Field listeners
      card.querySelector('.sec-input-badge').addEventListener('input', function(e) {
        sections[idx].badge = e.target.value || null;
        syncHidden();
      });
      card.querySelector('.sec-input-heading').addEventListener('input', function(e) {
        sections[idx].heading = e.target.value || null;
        syncHidden();
      });
      card.querySelector('.sec-input-subheading').addEventListener('input', function(e) {
        sections[idx].subheading = e.target.value || null;
        syncHidden();
      });
      card.querySelector('.sec-input-content').addEventListener('input', function(e) {
        sections[idx].content = e.target.value || null;
        syncHidden();
      });
      card.querySelector('.sec-input-settings').addEventListener('input', function(e) {
        const errEl = card.querySelector('.sec-settings-error');
        const val = e.target.value.trim();
        if (!val) {
          sections[idx].settings = {};
          errEl.classList.add('d-none');
          e.target.classList.remove('is-invalid');
          syncHidden();
          return;
        }
        try {
          sections[idx].settings = JSON.parse(val);
          errEl.classList.add('d-none');
          e.target.classList.remove('is-invalid');
          syncHidden();
        } catch (err) {
          errEl.classList.remove('d-none');
          e.target.classList.add('is-invalid');
        }
      });

      container.appendChild(card);
    });

    syncHidden();
  }

  const sectionHintEl = document.getElementById('selectedSectionTypeHint');
  function updateSectionTypeHint() {
    if (!sectionHintEl || !addSelect) return;
    const meta = sectionLibrary[addSelect.value];
    if (!meta) return;
    const reqBadge = meta.required
      ? '<span class="badge bg-warning text-dark me-1">Required</span>'
      : '<span class="badge bg-light text-muted border me-1">Optional</span>';
    sectionHintEl.innerHTML = reqBadge + '<strong>' + escapeHtml(meta.category || 'General') + ':</strong> ' + escapeHtml(meta.description || '');
  }
  if (addSelect) {
    addSelect.addEventListener('change', updateSectionTypeHint);
    updateSectionTypeHint();
  }

  addBtn.addEventListener('click', function() {
    const type = addSelect.value;
    const meta = sectionLibrary[type] || { label: type };
    const defaultSettings = (meta.settings_schema && meta.settings_schema.default_settings && !Array.isArray(meta.settings_schema.default_settings))
      ? JSON.parse(JSON.stringify(meta.settings_schema.default_settings))
      : {};
    sections.push({
      type: type,
      badge: meta.label.toUpperCase(),
      heading: type === 'hero' ? null : meta.label,
      subheading: null,
      content: null,
      settings: defaultSettings,
      is_active: true
    });
    renderSections();
  });

  document.getElementById('btnPreviewPreset').addEventListener('click', function() {
    const body = document.getElementById('presetPreviewBody');
    const enabled = sections.filter(s => s.is_active !== false);
    if (enabled.length === 0) {
      body.innerHTML = '<div class="alert alert-warning">No active sections enabled in this preset.</div>';
    } else {
      body.innerHTML = '<ol class="list-group list-group-numbered">' + enabled.map(s => {
        const meta = sectionLibrary[s.type] || { label: s.type };
        return `<li class="list-group-item">
          <div class="d-flex justify-content-between align-items-center">
            <strong>${escapeHtml(s.heading || meta.label)}</strong>
            <span class="badge bg-secondary text-uppercase">${escapeHtml(s.type)}</span>
          </div>
          ${s.badge ? `<div class="small text-primary mt-1">${escapeHtml(s.badge)}</div>` : ''}
          ${s.subheading ? `<div class="small text-muted mt-1">${escapeHtml(s.subheading)}</div>` : ''}
        </li>`;
      }).join('') + '</ol>';
    }
    bootstrap.Modal.getOrCreateInstance(document.getElementById('presetPreviewModal')).show();
  });

  form.addEventListener('submit', function(e) {
    const invalid = container.querySelector('.sec-input-settings.is-invalid');
    if (invalid) {
      e.preventDefault();
      alert('Please fix invalid JSON syntax in section settings before saving.');
      invalid.focus();
      return false;
    }
    syncHidden();
  });

  // Live Frontend Preview Controller
  const liveModalEl = document.getElementById('liveFrontendPreviewModal');
  const liveFrame = document.getElementById('livePreviewFrame');
  const liveLoading = document.getElementById('livePreviewLoading');
  const liveError = document.getElementById('livePreviewError');
  const liveMetaBadge = document.getElementById('livePreviewMetaBadge');
  const routePrefixSelect = document.querySelector('select[name="route_prefix"]');
  const presetNameInput = document.getElementById('presetNameInput');

  function loadLiveFrontendPreview() {
    if (!liveFrame) return;
    const activeCount = sections.filter(s => s.is_active !== false).length;
    if (liveMetaBadge) {
      liveMetaBadge.textContent = activeCount + ' active section' + (activeCount === 1 ? '' : 's');
    }
    if (liveError) liveError.classList.add('d-none');
    if (liveLoading) liveLoading.classList.remove('d-none');

    fetch('{{ url("panel/admin/page-manager/presets/live-preview") }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'text/html',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({
        name: presetNameInput ? presetNameInput.value : 'Preset Live Preview',
        route_prefix: routePrefixSelect ? routePrefixSelect.value : 'use-case',
        sections: sections
      })
    })
    .then(async res => {
      const html = await res.text();
      if (!res.ok) throw new Error('HTTP ' + res.status);
      liveFrame.srcdoc = html;
      if (liveLoading) liveLoading.classList.add('d-none');
    })
    .catch(err => {
      if (liveLoading) liveLoading.classList.add('d-none');
      if (liveError) {
        liveError.textContent = 'Unable to render live preview (' + err.message + ').';
        liveError.classList.remove('d-none');
      }
    });
  }

  function openLiveFrontendPreview() {
    if (!liveModalEl) return;
    bootstrap.Modal.getOrCreateInstance(liveModalEl).show();
    loadLiveFrontendPreview();
  }

  const btnOpenLive = document.getElementById('btnOpenLivePreview');
  if (btnOpenLive) btnOpenLive.addEventListener('click', openLiveFrontendPreview);

  const btnStructToLive = document.getElementById('btnStructureToLivePreview');
  if (btnStructToLive) {
    btnStructToLive.addEventListener('click', function() {
      const structModal = document.getElementById('presetPreviewModal');
      if (structModal) bootstrap.Modal.getOrCreateInstance(structModal).hide();
      openLiveFrontendPreview();
    });
  }

  const btnRefreshLive = document.getElementById('btnRefreshLivePreview');
  if (btnRefreshLive) btnRefreshLive.addEventListener('click', loadLiveFrontendPreview);

  document.querySelectorAll('.live-device-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      document.querySelectorAll('.live-device-btn').forEach(b => {
        b.classList.remove('btn-primary', 'active');
        b.classList.add('btn-outline-secondary');
      });
      this.classList.remove('btn-outline-secondary');
      this.classList.add('btn-primary', 'active');
      if (liveFrame) {
        const w = this.dataset.width || '100%';
        liveFrame.style.setProperty('width', w, 'important');
        liveFrame.style.setProperty('max-width', w, 'important');
        liveFrame.style.setProperty('flex', '0 0 auto', 'important');
        if (w === '100%') {
          liveFrame.classList.remove('rounded-3', 'my-3');
          liveFrame.classList.add('my-0');
        } else {
          liveFrame.classList.remove('my-0');
          liveFrame.classList.add('rounded-3', 'my-3');
        }
      }
    });
  });

  renderSections();
})();
</script>
@endsection
