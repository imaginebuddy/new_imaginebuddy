@extends('admin.layout')

@section('content')
<div class="content-wrapper">
  <!-- Content Header -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2 align-items-center g-2">
        <div class="col-lg-5">
          <h1 class="m-0 text-dark fw-bold">
            <i class="bi bi-file-earmark-plus me-2 text-primary"></i> Create New Page
          </h1>
          <p class="text-muted small mb-0">Publish a new vertical solution page, listing hub, or guide.</p>
        </div>
        <div class="col-lg-7 text-lg-end">
          <div class="d-inline-flex flex-wrap justify-content-lg-end align-items-center gap-2">
            <button type="button" class="btn btn-outline-primary rounded-pill px-3 shadow-sm text-nowrap" data-bs-toggle="modal" data-bs-target="#geminiPromptModal">
              <i class="bi bi-stars me-1"></i> AI Gemini Prompt
            </button>
            <button type="button" class="btn btn-primary rounded-pill px-3 shadow-sm text-nowrap" data-bs-toggle="modal" data-bs-target="#aiJsonImportModal">
              <i class="bi bi-robot me-1"></i> Paste AI Writer JSON
            </button>
            <a href="{{ url('panel/admin/page-manager') }}" class="btn btn-outline-secondary rounded-pill px-3 text-nowrap">
              <i class="bi bi-arrow-left me-1"></i> Back to All Pages
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Main Form -->
  <section class="content">
    <div class="container-fluid">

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

      <form action="{{ url('panel/admin/page-manager/create') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
          <!-- Left Column (Core Details & Content) -->
          <div class="col-lg-8">
            <div class="card card-outline card-primary shadow-sm mb-4">
              <div class="card-header bg-light">
                <h5 class="card-title fw-bold m-0"><i class="bi bi-info-circle me-1"></i> Core Page Attributes</h5>
              </div>
              <div class="card-body">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Target Vertical / Silo <span class="text-danger">*</span></label>
                    <select name="route_prefix" id="route_prefix" class="form-select" required>
                      <option value="use-case" {{ old('route_prefix') === 'use-case' ? 'selected' : '' }}>Use Case (/use-case)</option>
                      <option value="industry" {{ old('route_prefix') === 'industry' ? 'selected' : '' }}>Industry (/industry)</option>
                      <option value="product" {{ old('route_prefix') === 'product' ? 'selected' : '' }}>Product Content (/product)</option>
                      <option value="garment" {{ old('route_prefix') === 'garment' ? 'selected' : '' }}>Garment & Apparel (/garment)</option>
                      <option value="marketplace" {{ old('route_prefix') === 'marketplace' ? 'selected' : '' }}>Marketplace (/marketplace)</option>
                      <option value="platform-ai-ads" {{ old('route_prefix') === 'platform-ai-ads' ? 'selected' : '' }}>Platform AI Ads (/platform-ai-ads)</option>
                    </select>
                    <div class="form-text">Determines the public URL hierarchy prefix.</div>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label fw-bold">Page Type <span class="text-danger">*</span></label>
                    <select name="page_type" id="page_type" class="form-select" required>
                      <option value="solution" {{ old('page_type', 'solution') === 'solution' ? 'selected' : '' }}>Solution Detail (High-Converting Landing)</option>
                      <option value="hub" {{ old('page_type') === 'hub' ? 'selected' : '' }}>Hub Directory (Listing Index)</option>
                    </select>
                  </div>

                  <div class="col-12">
                    <label class="form-label fw-bold">Page Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="page_title" class="form-control form-control-lg" placeholder="e.g. AI Saree Product Photography" value="{{ old('title') }}" required>
                  </div>

                  <div class="col-12">
                    <label class="form-label fw-bold">URL Slug</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light text-muted" id="url_prefix_label">/use-case/</span>
                      <input type="text" name="slug" id="page_slug" class="form-control" placeholder="saree-product-photography" value="{{ old('slug') }}">
                    </div>
                    <div class="form-text">Leave blank to auto-generate from the title.</div>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label fw-bold">Eyebrow Badge</label>
                    <input type="text" name="header_badge" class="form-control" placeholder="e.g. APPAREL & DRAPE FIDELITY" value="{{ old('header_badge') }}">
                  </div>

                  <div class="col-md-6">
                    <label class="form-label fw-bold">Card Icon / Emoji</label>
                    <input type="text" name="icon" class="form-control" placeholder="e.g. 👗 or bi-camera-fill" value="{{ old('icon') }}">
                  </div>

                  <div class="col-12">
                    <label class="form-label fw-bold">Short Excerpt / Value Proposition</label>
                    <textarea name="excerpt" rows="3" class="form-control" placeholder="Brief summary of the solution's core business outcome...">{{ old('excerpt') }}</textarea>
                  </div>
                </div>
              </div>
            </div>

            <!-- SEO & Meta Card -->
            <div class="card card-outline card-info shadow-sm mb-4">
              <div class="card-header bg-light">
                <h5 class="card-title fw-bold m-0"><i class="bi bi-google me-1"></i> SEO & Structured Data</h5>
              </div>
              <div class="card-body">
                <div class="row g-3">
                  <div class="col-12">
                    <label class="form-label fw-bold">Primary Focus Keyword</label>
                    <input type="text" name="primary_keyword" class="form-control" placeholder="e.g. saree product photography" value="{{ old('primary_keyword') }}">
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold">Meta Title</label>
                    <input type="text" name="meta_title" class="form-control" placeholder="Leave blank to use Page Title - ImagineBuddy" value="{{ old('meta_title') }}">
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold">Meta Description</label>
                    <textarea name="meta_description" rows="2" class="form-control" placeholder="Search engine description (150-160 characters)...">{{ old('meta_description') }}</textarea>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Schema.org Type</label>
                    <select name="schema_type" class="form-select">
                      <option value="Service" {{ old('schema_type') === 'Service' ? 'selected' : '' }}>Service</option>
                      <option value="Product" {{ old('schema_type') === 'Product' ? 'selected' : '' }}>Product</option>
                      <option value="WebPage" {{ old('schema_type') === 'WebPage' ? 'selected' : '' }}>WebPage</option>
                      <option value="HowTo" {{ old('schema_type') === 'HowTo' ? 'selected' : '' }}>HowTo</option>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Robots Directive</label>
                    <select name="robots" class="form-select">
                      <option value="index, follow" selected>index, follow</option>
                      <option value="noindex, follow">noindex, follow</option>
                      <option value="noindex, nofollow">noindex, nofollow</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <!-- Connected Prompts Selector Card -->
            <div class="card card-outline card-primary shadow-sm mb-4">
              <div class="card-header bg-light">
                <h5 class="card-title fw-bold m-0"><i class="bi bi-images me-1"></i> Attach Prompts from Library (Optional)</h5>
              </div>
              <div class="card-body">
                @include('admin.page-manager.partials.prompt-selector', ['categories' => $categories, 'mode' => 'create'])
              </div>
            </div>
          </div>

          <!-- Right Column (Publishing & Media) -->
          <div class="col-lg-4">
            <div class="card card-outline card-success shadow-sm mb-4">
              <div class="card-header bg-light">
                <h5 class="card-title fw-bold m-0"><i class="bi bi-send me-1"></i> Publishing Settings</h5>
              </div>
              <div class="card-body">
                <div class="mb-3">
                  <label class="form-label fw-bold">Publishing Status <span class="text-danger">*</span></label>
                  <select name="status" class="form-select" required>
                    <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="scheduled" {{ old('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                    <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-bold">Publish Date</label>
                  <input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}">
                </div>

                <div class="mb-3">
                  <label class="form-label fw-bold">Author <span class="text-danger">*</span></label>
                  <select name="user_id" class="form-select" required>
                    @foreach ($authors as $author)
                      <option value="{{ $author->id }}" {{ old('user_id', auth()->id()) == $author->id ? 'selected' : '' }}>
                        {{ $author->name ?: $author->username }}
                      </option>
                    @endforeach
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-bold">Search Intent</label>
                  <select name="search_intent" id="search_intent" class="form-select">
                    <option value="commercial" selected>Commercial (Buyer looking for tools)</option>
                    <option value="transactional">Transactional (Ready to convert)</option>
                    <option value="informational">Informational (Educational/Guide)</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- Before / After Transformation Media Card -->
            <div class="card card-outline card-secondary shadow-sm mb-4">
              <div class="card-header bg-light d-flex align-items-center justify-content-between">
                <h6 class="fw-bold m-0"><i class="bi bi-arrow-left-right text-primary me-1"></i> Before / After Hero Slider</h6>
                <span class="badge bg-mint text-dark">Interactive</span>
              </div>
              <div class="card-body">
                <div class="mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label small fw-bold m-0 text-dark"><i class="bi bi-camera me-1"></i> Before Image (Raw)</label>
                    <input type="text" name="before_label" class="form-control form-control-sm w-50" placeholder="Raw Snapshot" value="{{ old('before_label', 'Raw Snapshot') }}" title="Badge Label">
                  </div>
                  <input type="file" name="before_image" class="form-control custom-file" accept="image/jpeg,image/png,image/webp,image/jpg">
                  <div class="form-text" style="font-size: 0.72rem;">Flat-lay, smartphone snapshot, or unedited packshot.</div>
                </div>

                <div class="mb-2">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label small fw-bold m-0 text-dark"><i class="bi bi-stars text-mint me-1"></i> After Image (Hero)</label>
                    <input type="text" name="after_label" class="form-control form-control-sm w-50" placeholder="Campaign Ready" value="{{ old('after_label', 'Campaign Ready') }}" title="Badge Label">
                  </div>
                  <input type="file" name="after_image" class="form-control custom-file" accept="image/jpeg,image/png,image/webp,image/jpg">
                  <div class="form-text" style="font-size: 0.72rem;">AI-generated commercial lifestyle or on-model visual.</div>
                </div>
              </div>
            </div>

            <!-- Section Builder Preset Preview -->
            <div class="card card-outline card-info shadow-sm mb-4">
              <div class="card-header bg-light d-flex align-items-center justify-content-between">
                <h6 class="fw-bold m-0"><i class="bi bi-layers text-primary me-1"></i> Auto-Loaded Section Preset</h6>
                <span class="badge bg-primary rounded-pill" id="presetSectionCount">0 sections</span>
              </div>
              <div class="card-body p-3">
                <p class="text-muted small mb-2" id="presetVerticalDesc">Select a Target Vertical to preview its Section Builder configuration.</p>
                <ol class="list-group list-group-numbered small mb-0" id="presetSectionsList"></ol>
              </div>
            </div>

            <!-- Submit Action -->
            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-success btn-lg rounded-pill shadow-sm">
                <i class="bi bi-check2-circle me-1"></i> Create Page & Launch Builder
              </button>
            </div>
          </div>
        </div>
      </form>

    </div>
  </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const verticalPresets = @json($verticalPresets ?? []);
  const prefixSelect = document.getElementById('route_prefix');
  const pageTypeSelect = document.getElementById('page_type');
  const prefixLabel = document.getElementById('url_prefix_label');
  const titleInput = document.getElementById('page_title');
  const slugInput = document.getElementById('page_slug');
  const presetList = document.getElementById('presetSectionsList');
  const presetCount = document.getElementById('presetSectionCount');
  const presetDesc = document.getElementById('presetVerticalDesc');

  function updatePrefixLabel() {
    const val = prefixSelect.value;
    prefixLabel.textContent = val ? '/' + val + '/' : '/guides/';
  }

  function updatePresetPreview() {
    if (!presetList || !prefixSelect) return;
    const verticalKey = prefixSelect.value || 'use-case';
    const pageType = pageTypeSelect ? (pageTypeSelect.value || 'solution') : 'solution';
    const config = verticalPresets[verticalKey];

    if (!config) {
      presetList.innerHTML = '';
      if (presetCount) presetCount.textContent = '0 sections';
      return;
    }

    const sections = config[pageType] || config.solution || [];
    if (presetDesc) {
      presetDesc.textContent = config.description || '';
    }
    if (presetCount) {
      presetCount.textContent = sections.length + ' sections';
    }

    presetList.innerHTML = sections.map(function(sec) {
      const label = sec.type.replace(/_/g, ' ').toUpperCase();
      return '<li class="list-group-item d-flex justify-content-between align-items-center py-1 px-2">' +
        '<span class="text-truncate me-2">' + (sec.heading || label) + '</span>' +
        '<span class="badge bg-light text-dark border">' + label + '</span>' +
      '</li>';
    }).join('');
  }

  prefixSelect.addEventListener('change', function() {
    updatePrefixLabel();
    updatePresetPreview();
  });
  if (pageTypeSelect) {
    pageTypeSelect.addEventListener('change', updatePresetPreview);
  }
  updatePrefixLabel();
  updatePresetPreview();

  // Auto-slugify on title input if slug is empty
  titleInput.addEventListener('input', function() {
    if (!slugInput.dataset.manuallyEdited) {
      slugInput.value = titleInput.value
        .toLowerCase()
        .replace(/[^a-z0-9 -]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-');
    }
  });

  slugInput.addEventListener('input', function() {
    slugInput.dataset.manuallyEdited = "true";
  });

  // =========================================================================
  // Dynamic Google Gemini AI Prompt Generator
  // =========================================================================
  const searchIntentSelect = document.getElementById('search_intent');
  const geminiModalEl = document.getElementById('geminiPromptModal');
  const geminiConfigSummary = document.getElementById('geminiConfigSummary');
  const geminiStaleAlert = document.getElementById('geminiStaleAlert');
  const geminiAlert = document.getElementById('geminiGeneratorAlert');
  const geminiTopicInput = document.getElementById('geminiTopicInput');
  const geminiDescInput = document.getElementById('geminiDescInput');
  const geminiRefUrlsContainer = document.getElementById('geminiRefUrlsContainer');
  const geminiExtraInstructions = document.getElementById('geminiExtraInstructions');
  const geminiPromptOutputWrap = document.getElementById('geminiPromptOutputWrap');
  const geminiPromptOutput = document.getElementById('geminiPromptOutput');
  const geminiPromptCharCount = document.getElementById('geminiPromptCharCount');
  const btnGenerateGemini = document.getElementById('btnGenerateGeminiPrompt');
  const btnCopyGemini = document.getElementById('btnCopyGeminiPrompt');
  const btnResetGemini = document.getElementById('btnResetGeminiInputs');
  const btnOpenPasteJson = document.getElementById('btnGeminiToPasteJson');

  let hasGeneratedPrompt = false;
  let lastGeneratedConfigKey = '';

  function currentConfigKey() {
    return [
      prefixSelect ? prefixSelect.value : '',
      pageTypeSelect ? pageTypeSelect.value : '',
      searchIntentSelect ? searchIntentSelect.value : ''
    ].join('|');
  }

  function refreshGeminiConfigContext() {
    if (!geminiConfigSummary) return;
    const params = new URLSearchParams({
      route_prefix: prefixSelect ? prefixSelect.value : 'use-case',
      page_type: pageTypeSelect ? pageTypeSelect.value : 'solution',
      search_intent: searchIntentSelect ? searchIntentSelect.value : 'commercial'
    });

    geminiConfigSummary.innerHTML = '<span class="text-muted small"><span class="spinner-border spinner-border-sm me-1"></span> Loading preset configuration...</span>';

    fetch('{{ url("panel/admin/page-manager/preset-context") }}?' + params.toString(), {
      headers: { 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(data => {
      if (!data.success || !data.context) {
        geminiConfigSummary.innerHTML = '<span class="text-danger small">Could not load preset configuration.</span>';
        return;
      }
      const ctx = data.context;
      geminiConfigSummary.innerHTML =
        '<div class="d-flex flex-wrap align-items-center gap-2">' +
          '<span class="badge bg-primary">' + ctx.vertical.label + ' (/' + ctx.vertical.key + ')</span>' +
          '<span class="badge bg-dark text-uppercase">' + ctx.page_type + '</span>' +
          '<span class="badge bg-info text-dark text-capitalize">' + ctx.search_intent + ' Intent</span>' +
          '<span class="badge bg-success">' + ctx.preset.name + ' v' + ctx.preset.version + ' • ' + ctx.preset.sections_count + ' sections</span>' +
        '</div>';
    })
    .catch(() => {
      geminiConfigSummary.innerHTML = '<span class="text-danger small">Failed to load preset context.</span>';
    });

    if (hasGeneratedPrompt && currentConfigKey() !== lastGeneratedConfigKey && geminiStaleAlert) {
      geminiStaleAlert.classList.remove('d-none');
    } else if (geminiStaleAlert) {
      geminiStaleAlert.classList.add('d-none');
    }
  }

  [prefixSelect, pageTypeSelect, searchIntentSelect].forEach(function(el) {
    if (el) {
      el.addEventListener('change', refreshGeminiConfigContext);
    }
  });

  if (geminiModalEl) {
    geminiModalEl.addEventListener('shown.bs.modal', function() {
      refreshGeminiConfigContext();
      if (geminiTopicInput && !geminiTopicInput.value && titleInput && titleInput.value) {
        geminiTopicInput.value = titleInput.value;
      }
    });
  }

  // Reference URLs repeater
  const btnAddRefUrl = document.getElementById('btnAddGeminiRefUrl');
  if (btnAddRefUrl && geminiRefUrlsContainer) {
    btnAddRefUrl.addEventListener('click', function() {
      const row = document.createElement('div');
      row.className = 'input-group input-group-sm mb-2 gemini-ref-url-row';
      row.innerHTML = '<input type="url" class="form-control gemini-ref-url-input" placeholder="https://example.com/reference-page">' +
        '<button type="button" class="btn btn-outline-danger btn-remove-ref-url" title="Remove"><i class="bi bi-x-lg"></i></button>';
      geminiRefUrlsContainer.appendChild(row);
    });

    geminiRefUrlsContainer.addEventListener('click', function(e) {
      const btn = e.target.closest('.btn-remove-ref-url');
      if (btn) {
        const row = btn.closest('.gemini-ref-url-row');
        if (row) row.remove();
      }
    });
  }

  // Generate / Regenerate Prompt
  if (btnGenerateGemini) {
    btnGenerateGemini.addEventListener('click', function() {
      geminiAlert.classList.add('d-none');

      const topic = geminiTopicInput ? geminiTopicInput.value.trim() : '';
      const desc = geminiDescInput ? geminiDescInput.value.trim() : '';

      if (!topic || !desc) {
        geminiAlert.textContent = 'Please provide both a Page Title / Topic and a Short Description / Page Purpose.';
        geminiAlert.classList.remove('d-none');
        return;
      }

      const formData = new FormData();
      formData.append('_token', '{{ csrf_token() }}');
      formData.append('route_prefix', prefixSelect ? prefixSelect.value : 'use-case');
      formData.append('page_type', pageTypeSelect ? pageTypeSelect.value : 'solution');
      formData.append('search_intent', searchIntentSelect ? searchIntentSelect.value : 'commercial');
      formData.append('topic_title', topic);
      formData.append('short_description', desc);
      formData.append('additional_instructions', geminiExtraInstructions ? geminiExtraInstructions.value.trim() : '');

      if (geminiRefUrlsContainer) {
        geminiRefUrlsContainer.querySelectorAll('.gemini-ref-url-input').forEach(function(inp) {
          const val = inp.value.trim();
          if (val) formData.append('reference_urls[]', val);
        });
      }

      btnGenerateGemini.disabled = true;
      btnGenerateGemini.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Generating Prompt...';

      fetch('{{ url("panel/admin/page-manager/generate-gemini-prompt") }}', {
        method: 'POST',
        headers: { 'Accept': 'application/json' },
        body: formData
      })
      .then(async res => {
        const data = await res.json();
        return { ok: res.ok, data };
      })
      .then(({ ok, data }) => {
        if (ok && data.success && data.prompt) {
          geminiPromptOutput.value = data.prompt;
          geminiPromptOutputWrap.classList.remove('d-none');
          if (geminiPromptCharCount) {
            geminiPromptCharCount.textContent = data.prompt.length + ' chars';
          }
          hasGeneratedPrompt = true;
          lastGeneratedConfigKey = currentConfigKey();
          if (geminiStaleAlert) geminiStaleAlert.classList.add('d-none');
          btnGenerateGemini.innerHTML = '<i class="bi bi-arrow-clockwise me-1"></i> Regenerate Prompt';
        } else {
          let errMsg = data.message || 'Validation error.';
          if (data.errors) {
            const firstKey = Object.keys(data.errors)[0];
            if (firstKey && data.errors[firstKey][0]) {
              errMsg = data.errors[firstKey][0];
            }
          }
          geminiAlert.textContent = errMsg;
          geminiAlert.classList.remove('d-none');
          btnGenerateGemini.innerHTML = hasGeneratedPrompt
            ? '<i class="bi bi-arrow-clockwise me-1"></i> Regenerate Prompt'
            : '<i class="bi bi-stars me-1"></i> Generate Prompt';
        }
        btnGenerateGemini.disabled = false;
      })
      .catch(() => {
        geminiAlert.textContent = 'Unexpected server error while generating Gemini prompt.';
        geminiAlert.classList.remove('d-none');
        btnGenerateGemini.disabled = false;
        btnGenerateGemini.innerHTML = '<i class="bi bi-stars me-1"></i> Generate Prompt';
      });
    });
  }

  // Copy Prompt
  if (btnCopyGemini && geminiPromptOutput) {
    btnCopyGemini.addEventListener('click', function() {
      if (!geminiPromptOutput.value) return;
      navigator.clipboard.writeText(geminiPromptOutput.value).then(function() {
        const orig = btnCopyGemini.innerHTML;
        btnCopyGemini.innerHTML = '<i class="bi bi-check2 me-1"></i> Copied!';
        setTimeout(() => { btnCopyGemini.innerHTML = orig; }, 2000);
      });
    });
  }

  // Reset Inputs
  if (btnResetGemini) {
    btnResetGemini.addEventListener('click', function() {
      if (geminiTopicInput) geminiTopicInput.value = '';
      if (geminiDescInput) geminiDescInput.value = '';
      if (geminiExtraInstructions) geminiExtraInstructions.value = '';
      if (geminiRefUrlsContainer) {
        geminiRefUrlsContainer.innerHTML = '<div class="input-group input-group-sm mb-2 gemini-ref-url-row">' +
          '<input type="url" class="form-control gemini-ref-url-input" placeholder="https://example.com/reference-page">' +
          '<button type="button" class="btn btn-outline-danger btn-remove-ref-url" title="Remove"><i class="bi bi-x-lg"></i></button>' +
        '</div>';
      }
      if (geminiPromptOutput) geminiPromptOutput.value = '';
      if (geminiPromptOutputWrap) geminiPromptOutputWrap.classList.add('d-none');
      if (geminiAlert) geminiAlert.classList.add('d-none');
      if (geminiStaleAlert) geminiStaleAlert.classList.add('d-none');
      hasGeneratedPrompt = false;
      lastGeneratedConfigKey = '';
      if (btnGenerateGemini) {
        btnGenerateGemini.innerHTML = '<i class="bi bi-stars me-1"></i> Generate Prompt';
      }
    });
  }

  // Switch from Gemini modal to Paste AI Writer JSON modal
  if (btnOpenPasteJson) {
    btnOpenPasteJson.addEventListener('click', function() {
      bootstrap.Modal.getOrCreateInstance(geminiModalEl).hide();
      const pasteModal = document.getElementById('aiJsonImportModal');
      if (pasteModal) {
        bootstrap.Modal.getOrCreateInstance(pasteModal).show();
      }
    });
  }
});
</script>

<!-- Modal: AI Page Content Generator - Google Gemini -->
<div class="modal fade" id="geminiPromptModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content shadow-lg border-0">
      <div class="modal-header bg-light">
        <div>
          <h5 class="modal-title fw-bold text-dark mb-0">
            <i class="bi bi-stars text-primary me-2"></i>AI Page Content Generator – Google Gemini
          </h5>
          <small class="text-muted">Generates a schema-locked, SEO/GEO-optimized system prompt from your live Section Preset.</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <!-- Dynamic Configuration Summary -->
        <div class="p-3 bg-light rounded-3 border mb-3">
          <div class="small fw-bold text-muted text-uppercase mb-2">Active Configuration Context</div>
          <div id="geminiConfigSummary">
            <span class="text-muted small">Loading active configuration...</span>
          </div>
        </div>

        <!-- Stale Prompt Alert -->
        <div id="geminiStaleAlert" class="alert alert-warning d-none py-2 small mb-3">
          <i class="bi bi-exclamation-triangle-fill me-1"></i> Configuration changed (Vertical, Page Type, or Search Intent). Click <strong>Regenerate Prompt</strong> to update the JSON schema and strategy.
        </div>

        <!-- Validation / Error Alert -->
        <div id="geminiGeneratorAlert" class="alert alert-danger d-none py-2 small mb-3"></div>

        <div class="row g-3">
          <div class="col-12">
            <label class="form-label fw-bold">Page Title / Topic <span class="text-danger">*</span></label>
            <input type="text" id="geminiTopicInput" class="form-control" placeholder="e.g. AI Jewelry Product Photography for D2C Brands">
            <div class="form-text">Enter a proposed title or broad topic. (If you have reference screenshots or product images, attach them directly in Google Gemini alongside this prompt.)</div>
          </div>

          <div class="col-12">
            <label class="form-label fw-bold">Short Description / Page Purpose <span class="text-danger">*</span></label>
            <textarea id="geminiDescInput" rows="3" class="form-control" placeholder="Describe what this page communicates, the target audience, core problem solved, and desired conversion outcome..."></textarea>
          </div>

          <div class="col-md-6">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <label class="form-label fw-bold m-0">Reference URLs (Optional)</label>
              <button type="button" class="btn btn-xs btn-outline-primary" id="btnAddGeminiRefUrl">
                <i class="bi bi-plus-lg me-1"></i>Add URL
              </button>
            </div>
            <div id="geminiRefUrlsContainer">
              <div class="input-group input-group-sm mb-2 gemini-ref-url-row">
                <input type="url" class="form-control gemini-ref-url-input" placeholder="https://example.com/reference-page">
                <button type="button" class="btn btn-outline-danger btn-remove-ref-url" title="Remove"><i class="bi bi-x-lg"></i></button>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-bold">Additional Instructions (Optional)</label>
            <textarea id="geminiExtraInstructions" rows="3" class="form-control" placeholder="Target geography (e.g. India, USA), brand tone, USPs, pricing offers, or content restrictions..."></textarea>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-4">
          <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold" id="btnGenerateGeminiPrompt">
            <i class="bi bi-stars me-1"></i> Generate Prompt
          </button>
          <button type="button" class="btn btn-outline-secondary rounded-pill px-3" id="btnResetGeminiInputs">
            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Inputs
          </button>
        </div>

        <!-- Generated Prompt Output -->
        <div id="geminiPromptOutputWrap" class="mt-4 d-none">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label fw-bold m-0">
              <i class="bi bi-terminal me-1 text-success"></i> Generated Google Gemini System Prompt
              <span class="badge bg-light text-dark border ms-2" id="geminiPromptCharCount">0 chars</span>
            </label>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-sm btn-success rounded-pill px-3" id="btnCopyGeminiPrompt">
                <i class="bi bi-clipboard me-1"></i> Copy Gemini Prompt
              </button>
              <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" id="btnGeminiToPasteJson">
                <i class="bi bi-robot me-1"></i> Paste JSON Result
              </button>
            </div>
          </div>
          <textarea id="geminiPromptOutput" rows="14" class="form-control font-monospace small bg-light" readonly></textarea>
        </div>
      </div>
    </div>
  </div>
</div>

@include('admin.page-manager.partials.ai-json-import-modal')
@endsection
