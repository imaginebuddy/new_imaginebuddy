@extends('admin.layout')

@php
    $isEditMode = isset($editingSkill) && $editingSkill;
    $formAction = $isEditMode ? route('admin.skills.edit.json.update', $editingSkill->id) : route('admin.skills.import.store');
    $previewAction = $isEditMode ? route('admin.skills.edit.json.preview', $editingSkill->id) : route('admin.skills.import.preview');
@endphp

@section('content')
<h5 class="mb-4 fw-light">
    <a class="text-reset" href="{{ url('panel/admin') }}">{{ __('admin.dashboard') }}</a>
    <i class="bi-chevron-right me-1 fs-6"></i>
    <a class="text-reset" href="{{ route('admin.skills.index') }}">AI Skills Library</a>
    <i class="bi-chevron-right me-1 fs-6"></i>
    @if ($isEditMode)
        <a class="text-reset" href="{{ route('admin.skills.edit', $editingSkill->id) }}">Edit: {{ $editingSkill->title }}</a>
        <i class="bi-chevron-right me-1 fs-6"></i>
        <span class="text-muted">Edit via JSON</span>
    @else
        <span class="text-muted">Import Skill via JSON</span>
    @endif

    <div class="float-lg-end mt-2 mt-lg-0 d-flex gap-2">
        @if ($isEditMode)
            <a href="{{ route('admin.skills.edit', $editingSkill->id) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-pencil-square me-1"></i> Standard Edit Form
            </a>
        @else
            <a href="{{ route('admin.skills.create') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-pencil-square me-1"></i> Standard Form
            </a>
        @endif
        <a href="{{ route('admin.skills.index') }}" class="btn btn-sm btn-outline-dark">
            <i class="bi bi-arrow-left me-1"></i> Back to Library
        </a>
    </div>
</h5>

<div class="content">
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Validation Errors:</strong>
            <ul class="mb-0 mt-1 small">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('import_errors'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>JSON Import Validation Failed:</strong>
            <ul class="mb-0 mt-1 small">
                @foreach (session('import_errors') as $field => $msgs)
                    @foreach ((array) $msgs as $msg)
                        <li><code>{{ $field }}</code>: {{ $msg }}</li>
                    @endforeach
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" id="skillJsonImportForm">
        @csrf
        <div class="row g-4">
            <!-- Left Column: JSON Editor & Optional Assets -->
            <div class="col-lg-7">
                <div class="card shadow-custom border-0 mb-4">
                    <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-filetype-json me-2 text-primary"></i>Skill JSON Payload
                        </h6>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="btnLoadSampleJson">
                                <i class="bi bi-file-earmark-code me-1"></i> {{ $isEditMode ? 'Reset to Current' : 'Load Sample' }}
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="btnFormatJson">
                                <i class="bi bi-braces me-1"></i> Format JSON
                            </button>
                            <button type="button" class="btn btn-sm btn-primary" id="btnPreviewJson">
                                <i class="bi bi-check2-circle me-1"></i> Validate &amp; Preview
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <textarea name="json_payload"
                                      id="jsonPayloadInput"
                                      rows="20"
                                      class="form-control font-monospace small"
                                      style="line-height: 1.5; tab-size: 2;"
                                      placeholder='Paste structured skill JSON here... Click "Load Sample" for a complete SEO/GEO-ready template.'
                                      required>{{ old('json_payload', $initialJson ?? '') }}</textarea>
                            <div id="clientJsonStatus" class="small mt-2"></div>
                        </div>

                        <div class="row g-3 pt-2 border-top">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Optional Cover Image Upload</label>
                                <input type="file" name="cover_image" id="importCoverInput" class="form-control form-control-sm custom-file skill-file-input" accept="image/jpeg,image/png,image/webp" style="position: static !important; opacity: 1 !important; visibility: visible !important; display: block !important; height: auto !important; font-size: 0.875rem !important;">
                                <small class="text-muted d-block mt-1">Overrides <code>cover_image</code> in JSON if uploaded.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Optional Skill Pack (.zip)</label>
                                <input type="file" name="zip_file" id="importZipInput" class="form-control form-control-sm custom-file skill-file-input" accept=".zip" style="position: static !important; opacity: 1 !important; visibility: visible !important; display: block !important; height: auto !important; font-size: 0.875rem !important;">
                                <small class="text-muted d-block mt-1">Required if JSON sets <code>"status": "published"</code>.</small>
                            </div>
                        </div>

                        <div class="mt-3 pt-3 border-top">
                            <label class="form-label fw-semibold small mb-1">Duplicate Slug Handling</label>
                            <select name="duplicate_mode" id="duplicateModeSelect" class="form-select form-select-sm" style="max-width: 340px;">
                                <option value="fail" {{ old('duplicate_mode', 'fail') === 'fail' ? 'selected' : '' }}>Fail if slug already exists (Recommended)</option>
                                <option value="suffix" {{ old('duplicate_mode') === 'suffix' ? 'selected' : '' }}>Auto-append numeric suffix (e.g. -1, -2)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Live Validation, Preview & Confirm -->
            <div class="col-lg-5">
                <div class="card shadow-custom border-0 mb-4">
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-eye me-2 text-success"></i>Pre-Import Validation &amp; Preview
                        </h6>
                        <span id="previewBadge" class="badge bg-secondary-subtle text-secondary">Waiting for validation</span>
                    </div>
                    <div class="card-body p-4">
                        <div id="previewErrorsBox" class="alert alert-danger small d-none mb-3"></div>
                        <div id="previewWarningsBox" class="alert alert-warning small d-none mb-3"></div>

                        <div id="previewEmptyState" class="text-center py-4 text-muted small">
                            <i class="bi bi-clipboard-check fs-2 d-block mb-2 opacity-50"></i>
                            Paste your JSON and click <strong>Validate &amp; Preview</strong> to inspect SEO metadata, slug, category, FAQs, and media before importing.
                        </div>

                        <div id="previewContent" class="d-none">
                            <dl class="row small mb-3">
                                <dt class="col-4 text-muted">Title</dt>
                                <dd class="col-8 fw-semibold" id="pvTitle"></dd>

                                <dt class="col-4 text-muted">Slug</dt>
                                <dd class="col-8"><code id="pvSlug"></code></dd>

                                <dt class="col-4 text-muted">Canonical URL</dt>
                                <dd class="col-8 text-break small text-primary" id="pvCanonical"></dd>

                                <dt class="col-4 text-muted">Type / Category</dt>
                                <dd class="col-8" id="pvCategory"></dd>

                                <dt class="col-4 text-muted">Platform</dt>
                                <dd class="col-8" id="pvPlatform"></dd>

                                <dt class="col-4 text-muted">Status / Version</dt>
                                <dd class="col-8" id="pvStatus"></dd>

                                <dt class="col-4 text-muted">SEO Title</dt>
                                <dd class="col-8"><span id="pvSeoTitle"></span> <span class="badge bg-light text-dark border" id="pvSeoTitleLen"></span></dd>

                                <dt class="col-4 text-muted">SEO Desc</dt>
                                <dd class="col-8"><span id="pvSeoDesc"></span> <span class="badge bg-light text-dark border" id="pvSeoDescLen"></span></dd>

                                <dt class="col-4 text-muted">FAQs / Gallery</dt>
                                <dd class="col-8" id="pvCounts"></dd>
                            </dl>
                        </div>

                        <div class="d-grid gap-2 mt-3">
                            <button type="submit" id="btnConfirmImport" class="btn btn-dark btn-lg" disabled>
                                <i class="bi bi-cloud-arrow-up me-1"></i> {{ $isEditMode ? 'Confirm & Update Skill' : 'Confirm & Import Skill' }}
                            </button>
                        </div>
                    </div>
                </div>

                @if ($categories->isNotEmpty())
                <div class="card shadow-custom border-0">
                    <div class="card-header bg-white py-2.5 border-bottom">
                        <h6 class="fw-bold mb-0 small text-dark"><i class="bi bi-tags me-1 text-muted"></i>Available Category Slugs</h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="d-flex flex-wrap gap-1">
                            @foreach ($categories as $cat)
                                <span class="badge bg-light text-dark border" title="{{ $cat->name }}">
                                    <code>{{ $cat->slug }}</code> ({{ $cat->type }})
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const textarea = document.getElementById('jsonPayloadInput');
    const clientStatus = document.getElementById('clientJsonStatus');
    const btnLoadSample = document.getElementById('btnLoadSampleJson');
    const btnFormat = document.getElementById('btnFormatJson');
    const btnPreview = document.getElementById('btnPreviewJson');
    const btnConfirm = document.getElementById('btnConfirmImport');
    const previewBadge = document.getElementById('previewBadge');
    const previewEmpty = document.getElementById('previewEmptyState');
    const previewContent = document.getElementById('previewContent');
    const previewErrors = document.getElementById('previewErrorsBox');
    const previewWarnings = document.getElementById('previewWarningsBox');
    const coverInput = document.getElementById('importCoverInput');
    const zipInput = document.getElementById('importZipInput');
    const dupSelect = document.getElementById('duplicateModeSelect');

    const samplePayload = @if($isEditMode && !empty($initialJson)) {!! $initialJson !!} @else {
        title: "Luxury Perfume Liquid Splash & Caustics Studio",
        slug: "luxury-perfume-liquid-splash-studio",
        category: "image",
        category_slug: "{{ $categories->first()->slug ?? 'commercial-packshots' }}",
        status: "draft",
        is_featured: false,
        version: "1.0.0",
        ai_platform: "Claude & Google Gemini",
        platform_version: "Claude 3.5 Sonnet / Gemini 2.5",
        short_description: "Turn smartphone perfume bottle photos into high-speed liquid splash studio commercials with crisp glass caustics and unaltered label typography.",
        description: "### What Problem This Skill Solves\nEliminates melted bottle labels and synthetic plastic reflections when generating luxury fragrance splash visuals.\n\n### Ideal Use Cases\n- D2C fragrance launch banners\n- Amazon A+ hero modules",
        usage_instructions: [
            "Download the verified **Luxury Perfume Liquid Splash & Caustics Studio** ZIP from ImagineBuddy.",
            "Upload `SKILL.md` into your Claude Project or Gemini Gem instructions.",
            "Upload a clean smartphone photo of your perfume bottle and specify your target splash liquid."
        ],
        tags: ["perfume photography", "liquid splash", "glass caustics", "commercial packshot"],
        cover_image: "",
        preview_video_url: null,
        gallery_media: [],
        seo: {
            meta_title: "Luxury Perfume Splash AI Skill | ImagineBuddy",
            meta_description: "Generate studio-grade perfume liquid splash commercials from smartphone photos with crisp glass caustics and preserved label typography."
        },
        faqs: [
            {
                question: "Does this skill preserve engraved or gold-foil perfume bottle labels?",
                answer: "Yes. The system instructions lock label geometry, serif typography, and metallic foil specular highlights while synthesizing surrounding liquid splashes."
            }
        ]
    } @endif;

    function resetPreviewState() {
        btnConfirm.disabled = true;
        previewBadge.className = 'badge bg-secondary-subtle text-secondary';
        previewBadge.textContent = 'Needs validation';
    }

    textarea.addEventListener('input', function () {
        resetPreviewState();
        const val = textarea.value.trim();
        if (!val) {
            clientStatus.innerHTML = '';
            return;
        }
        try {
            JSON.parse(val);
            clientStatus.innerHTML = '<span class="text-success"><i class="bi bi-check-circle me-1"></i>Valid JSON syntax. Click "Validate &amp; Preview" to verify schema.</span>';
        } catch (err) {
            clientStatus.innerHTML = '<span class="text-danger"><i class="bi bi-exclamation-triangle me-1"></i>Syntax error: ' + err.message + '</span>';
        }
    });

    [coverInput, zipInput, dupSelect].forEach(el => {
        if (el) el.addEventListener('change', resetPreviewState);
    });

    btnLoadSample.addEventListener('click', function () {
        textarea.value = JSON.stringify(samplePayload, null, 2);
        textarea.dispatchEvent(new Event('input'));
    });

    btnFormat.addEventListener('click', function () {
        try {
            const parsed = JSON.parse(textarea.value);
            textarea.value = JSON.stringify(parsed, null, 2);
            textarea.dispatchEvent(new Event('input'));
        } catch (err) {
            clientStatus.innerHTML = '<span class="text-danger"><i class="bi bi-exclamation-triangle me-1"></i>Cannot format invalid JSON: ' + err.message + '</span>';
        }
    });

    btnPreview.addEventListener('click', function () {
        previewErrors.classList.add('d-none');
        previewWarnings.classList.add('d-none');
        previewErrors.innerHTML = '';
        previewWarnings.innerHTML = '';

        try {
            JSON.parse(textarea.value);
        } catch (err) {
            previewErrors.textContent = 'JSON Syntax Error: ' + err.message;
            previewErrors.classList.remove('d-none');
            resetPreviewState();
            return;
        }

        btnPreview.disabled = true;
        btnPreview.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Validating...';

        fetch('{{ $previewAction }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                json_payload: textarea.value,
                duplicate_mode: dupSelect.value,
                has_zip: zipInput.files && zipInput.files.length > 0,
                has_cover: coverInput.files && coverInput.files.length > 0
            })
        })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
            if (data.warnings && data.warnings.length > 0) {
                previewWarnings.innerHTML = '<strong>Warnings:</strong><ul class="mb-0 mt-1">' +
                    data.warnings.map(w => '<li>' + w + '</li>').join('') + '</ul>';
                previewWarnings.classList.remove('d-none');
            }

            if (!ok || !data.valid) {
                const errs = data.errors || { error: ['Validation failed.'] };
                let html = '<strong>Validation Errors:</strong><ul class="mb-0 mt-1">';
                Object.keys(errs).forEach(k => {
                    (errs[k] || []).forEach(m => {
                        const li = document.createElement('li');
                        li.textContent = k + ': ' + m;
                        html += li.outerHTML;
                    });
                });
                html += '</ul>';
                previewErrors.innerHTML = html;
                previewErrors.classList.remove('d-none');
                previewEmpty.classList.remove('d-none');
                previewContent.classList.add('d-none');
                previewBadge.className = 'badge bg-danger-subtle text-danger';
                previewBadge.textContent = 'Invalid';
                btnConfirm.disabled = true;
                return;
            }

            const p = data.preview;
            document.getElementById('pvTitle').textContent = p.title;
            document.getElementById('pvSlug').textContent = p.slug;
            document.getElementById('pvCanonical').textContent = p.canonical_url;
            document.getElementById('pvCategory').textContent = p.category_type.toUpperCase() + ' · ' + p.category_name;
            document.getElementById('pvPlatform').textContent = p.ai_platform;
            document.getElementById('pvStatus').textContent = p.status.toUpperCase() + ' · v' + p.version;
            document.getElementById('pvSeoTitle').textContent = p.seo_title;
            document.getElementById('pvSeoTitleLen').textContent = p.seo_title_length + ' chars';
            document.getElementById('pvSeoDesc').textContent = p.seo_description;
            document.getElementById('pvSeoDescLen').textContent = p.seo_description_length + ' chars';
            document.getElementById('pvCounts').textContent = p.faqs_count + ' custom FAQs · ' + p.gallery_count + ' gallery items';

            previewEmpty.classList.add('d-none');
            previewContent.classList.remove('d-none');
            previewBadge.className = 'badge bg-success-subtle text-success';
            previewBadge.textContent = 'Ready to Import';
            btnConfirm.disabled = false;
        })
        .catch(() => {
            previewErrors.textContent = 'Network or server error during validation preview.';
            previewErrors.classList.remove('d-none');
            resetPreviewState();
        })
        .finally(() => {
            btnPreview.disabled = false;
            btnPreview.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Validate &amp; Preview';
        });
    });
});
</script>
@endsection
