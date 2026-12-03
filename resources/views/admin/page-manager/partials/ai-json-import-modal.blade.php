<!-- Modal: Paste AI JSON (Draft Mode) with Strict Syntax & Schema Validator -->
<div class="modal fade" id="aiJsonImportModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content shadow-lg border-0">
      <div class="modal-header bg-light">
        <div>
          <h5 class="modal-title fw-bold text-dark mb-0">
            <i class="bi bi-robot text-primary me-2"></i>Create Page From AI Writer JSON
          </h5>
          <small class="text-muted">Paste raw 2-space formatted JSON. Validated for syntax (line &amp; column) and application schema before saving.</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
          <div class="d-flex align-items-center gap-2">
            <label for="aiJsonInput" class="form-label fw-bold m-0">AI Output JSON</label>
            <span class="badge bg-secondary" id="aiJsonStatusBadge">
              <i class="bi bi-dash-circle me-1"></i>Empty
            </span>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-xs btn-outline-secondary" id="btnFormatAiJson" title="Prettify with 2-space indentation">
              <i class="bi bi-code-square me-1"></i>Format JSON
            </button>
            <button type="button" class="btn btn-xs btn-outline-success" id="btnCopyValidAiJson" title="Copy formatted valid JSON">
              <i class="bi bi-clipboard me-1"></i>Copy Valid JSON
            </button>
          </div>
        </div>

        <textarea id="aiJsonInput" rows="16" spellcheck="false" class="form-control font-monospace small bg-light" style="font-size: 13px; line-height: 1.5; tab-size: 2;" placeholder='{
  "page": {
    "route_prefix": "use-case",
    "page_type": "solution",
    "search_intent": "commercial",
    "title": "AI Product Photography for D2C Brands",
    "slug": "ai-product-photography-d2c-brands"
  },
  "sections": [
    {
      "type": "hero",
      "sort_order": 1,
      "is_active": true
    }
  ]
}'></textarea>

        <div id="jsonImportAlert" class="alert alert-danger d-none py-2 px-3 small mt-3 mb-0 font-monospace" style="white-space: pre-wrap;"></div>
        <div id="jsonImportSchemaSuccess" class="alert alert-success d-none py-2 px-3 small mt-3 mb-0"></div>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary fw-bold px-4 rounded-pill" id="btnSubmitAiJson">
          <i class="bi bi-magic me-1"></i> Create Page in Draft Mode
        </button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const inputEl = document.getElementById('aiJsonInput');
  const statusBadge = document.getElementById('aiJsonStatusBadge');
  const alertBox = document.getElementById('jsonImportAlert');
  const successBox = document.getElementById('jsonImportSchemaSuccess');
  const formatBtn = document.getElementById('btnFormatAiJson');
  const copyBtn = document.getElementById('btnCopyValidAiJson');
  const submitBtn = document.getElementById('btnSubmitAiJson');

  if (!inputEl || !submitBtn) return;

  @php
    $allowedSectionTypes = array_merge(
      array_keys(config('cms_verticals.section_library', [])),
      array_keys(config('cms_verticals.section_type_aliases', []))
    );
  @endphp
  const ALLOWED_VERTICALS = @json(array_keys(config('cms_verticals.verticals', [])));
  const ALLOWED_SECTION_TYPES = @json($allowedSectionTypes);
  const ALLOWED_PAGE_TYPES = ['solution', 'hub'];
  const ALLOWED_INTENTS = ['informational', 'commercial', 'transactional'];
  const ALLOWED_SCHEMAS = ['Service', 'Product', 'WebPage', 'HowTo'];

  function computeLineColumn(text, pos) {
    const slice = text.slice(0, Math.max(0, pos));
    const lines = slice.split('\n');
    return {
      line: lines.length,
      column: lines[lines.length - 1].length + 1
    };
  }

  function formatContextSnippet(text, lineNum, colNum) {
    const lines = text.split('\n');
    const lineText = lines[lineNum - 1] || '';
    if (!lineText) return '';
    const start = Math.max(0, colNum - 45);
    const end = Math.min(lineText.length, colNum + 45);
    const snippet = lineText.slice(start, end);
    const pointerOffset = Math.max(0, (colNum - 1) - start);
    const prefix = start > 0 ? '...' : '';
    const suffix = end < lineText.length ? '...' : '';
    return `\n\n${prefix}${snippet}${suffix}\n${' '.repeat(prefix.length + pointerOffset)}^`;
  }

  function extractSyntaxLocation(text, err) {
    const msg = err && err.message ? err.message : 'Invalid JSON syntax';
    const posMatch = msg.match(/position\s+(\d+)/i);
    if (posMatch) {
      const pos = parseInt(posMatch[1], 10);
      const loc = computeLineColumn(text, pos);
      return `JSON Syntax Error at Line ${loc.line}, Column ${loc.column}: ${msg}${formatContextSnippet(text, loc.line, loc.column)}`;
    }
    const lineColMatch = msg.match(/line\s+(\d+)\s+column\s+(\d+)/i);
    if (lineColMatch) {
      const lineNum = parseInt(lineColMatch[1], 10);
      const colNum = parseInt(lineColMatch[2], 10);
      return `JSON Syntax Error at Line ${lineNum}, Column ${colNum}: ${msg}${formatContextSnippet(text, lineNum, colNum)}`;
    }
    return `JSON Syntax Error: ${msg}`;
  }

  function validateSchema(parsed) {
    const errors = [];
    if (!parsed || typeof parsed !== 'object' || Array.isArray(parsed)) {
      errors.push('Root payload must be a JSON object with "page" and "sections" properties.');
      return errors;
    }

    const page = (parsed.page && typeof parsed.page === 'object' && !Array.isArray(parsed.page)) ? parsed.page : parsed;
    if (!page.title || typeof page.title !== 'string' || !page.title.trim()) {
      errors.push('Missing or empty required field: page.title');
    } else if (page.title.length > 255) {
      errors.push('page.title exceeds 255 characters.');
    }

    if (page.route_prefix !== undefined && page.route_prefix !== '') {
      if (!ALLOWED_VERTICALS.includes(page.route_prefix)) {
        errors.push(`Invalid page.route_prefix "${page.route_prefix}". Allowed: ${ALLOWED_VERTICALS.join(', ')}`);
      }
    }

    if (page.page_type !== undefined && page.page_type !== '') {
      if (!ALLOWED_PAGE_TYPES.includes(page.page_type)) {
        errors.push(`Invalid page.page_type "${page.page_type}". Allowed: ${ALLOWED_PAGE_TYPES.join(', ')}`);
      }
    }

    if (page.search_intent !== undefined && page.search_intent !== '') {
      if (!ALLOWED_INTENTS.includes(page.search_intent)) {
        errors.push(`Invalid page.search_intent "${page.search_intent}". Allowed: ${ALLOWED_INTENTS.join(', ')}`);
      }
    }

    if (page.schema_type !== undefined && page.schema_type !== '') {
      if (!ALLOWED_SCHEMAS.includes(page.schema_type)) {
        errors.push(`Invalid page.schema_type "${page.schema_type}". Allowed: ${ALLOWED_SCHEMAS.join(', ')}`);
      }
    }

    if (parsed.sections !== undefined) {
      if (!Array.isArray(parsed.sections)) {
        errors.push('"sections" must be an array.');
      } else {
        parsed.sections.forEach(function(sec, idx) {
          if (!sec || typeof sec !== 'object' || Array.isArray(sec)) {
            errors.push(`sections[${idx}] must be an object.`);
            return;
          }
          if (!sec.type || typeof sec.type !== 'string') {
            errors.push(`sections[${idx}] is missing required "type".`);
          } else if (!ALLOWED_SECTION_TYPES.includes(sec.type)) {
            errors.push(`sections[${idx}].type "${sec.type}" is not supported.`);
          }
          if (sec.settings !== undefined && (typeof sec.settings !== 'object' || sec.settings === null)) {
            errors.push(`sections[${idx}].settings must be an object or array.`);
          }
        });
      }
    }

    return errors;
  }

  function runValidation() {
    const raw = inputEl.value;
    const trimmed = raw.trim();

    alertBox.classList.add('d-none');
    successBox.classList.add('d-none');
    inputEl.classList.remove('is-invalid', 'is-valid');

    if (!trimmed) {
      statusBadge.className = 'badge bg-secondary';
      statusBadge.innerHTML = '<i class="bi bi-dash-circle me-1"></i>Empty';
      return { valid: false, parsed: null, errors: ['Please paste the JSON payload first.'] };
    }

    if (/^```/m.test(trimmed)) {
      const fenceLine = trimmed.split('\n').findIndex(l => l.trim().startsWith('```')) + 1;
      const errMsg = `Markdown code fences (\`\`\`) detected at Line ${fenceLine}. Paste raw JSON only without Markdown fences.`;
      statusBadge.className = 'badge bg-danger';
      statusBadge.innerHTML = `<i class="bi bi-exclamation-triangle me-1"></i>Syntax Error (Line ${fenceLine})`;
      inputEl.classList.add('is-invalid');
      alertBox.textContent = errMsg;
      alertBox.classList.remove('d-none');
      return { valid: false, parsed: null, errors: [errMsg] };
    }

    let parsed;
    try {
      parsed = JSON.parse(trimmed);
    } catch (err) {
      const errMsg = extractSyntaxLocation(trimmed, err);
      statusBadge.className = 'badge bg-danger';
      statusBadge.innerHTML = '<i class="bi bi-exclamation-triangle me-1"></i>Syntax Error';
      inputEl.classList.add('is-invalid');
      alertBox.textContent = errMsg;
      alertBox.classList.remove('d-none');
      return { valid: false, parsed: null, errors: [errMsg] };
    }

    const schemaErrors = validateSchema(parsed);
    if (schemaErrors.length > 0) {
      statusBadge.className = 'badge bg-warning text-dark';
      statusBadge.innerHTML = `<i class="bi bi-exclamation-circle me-1"></i>Schema Error (${schemaErrors.length})`;
      inputEl.classList.add('is-invalid');
      alertBox.textContent = 'Schema Validation Failed:\n- ' + schemaErrors.join('\n- ');
      alertBox.classList.remove('d-none');
      return { valid: false, parsed: parsed, errors: schemaErrors };
    }

    const secCount = Array.isArray(parsed.sections) ? parsed.sections.length : 0;
    statusBadge.className = 'badge bg-success';
    statusBadge.innerHTML = `<i class="bi bi-check-circle me-1"></i>Valid JSON &amp; Schema (${secCount} sections)`;
    inputEl.classList.add('is-valid');
    successBox.textContent = `Valid JSON & application schema verified (${secCount} sections ready for Draft import).`;
    successBox.classList.remove('d-none');

    return { valid: true, parsed: parsed, errors: [] };
  }

  inputEl.addEventListener('input', runValidation);

  if (formatBtn) {
    formatBtn.addEventListener('click', function() {
      const res = runValidation();
      if (!res.parsed) return;
      inputEl.value = JSON.stringify(res.parsed, null, 2);
      runValidation();
    });
  }

  if (copyBtn) {
    copyBtn.addEventListener('click', function() {
      const res = runValidation();
      if (!res.valid || !res.parsed) return;
      const formatted = JSON.stringify(res.parsed, null, 2);
      navigator.clipboard.writeText(formatted).then(function() {
        const orig = copyBtn.innerHTML;
        copyBtn.innerHTML = '<i class="bi bi-check2 me-1"></i>Copied!';
        setTimeout(() => { copyBtn.innerHTML = orig; }, 2000);
      });
    });
  }

  submitBtn.addEventListener('click', function() {
    const res = runValidation();
    if (!res.valid) {
      inputEl.focus();
      return;
    }

    const formattedJson = JSON.stringify(res.parsed, null, 2);
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Creating Page...';

    fetch('{{ url("panel/admin/seo-pages/import-json") }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({
        json_content: formattedJson,
        redirect_to_page_manager: true
      })
    })
    .then(async r => ({ ok: r.ok, data: await r.json() }))
    .then(({ ok, data }) => {
      if (ok && data.success && data.redirect_url) {
        window.location.href = data.redirect_url;
      } else {
        alertBox.textContent = data.message || 'Error importing JSON.';
        alertBox.classList.remove('d-none');
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bi bi-magic me-1"></i> Create Page in Draft Mode';
      }
    })
    .catch(() => {
      alertBox.textContent = 'An unexpected server error occurred. Please verify your JSON format.';
      alertBox.classList.remove('d-none');
      submitBtn.disabled = false;
      submitBtn.innerHTML = '<i class="bi bi-magic me-1"></i> Create Page in Draft Mode';
    });
  });
});
</script>
