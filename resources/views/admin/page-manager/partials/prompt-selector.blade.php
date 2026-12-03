@php
  $selectorMode = $mode ?? 'edit';
  $selectorPageId = $pageId ?? null;
  $initialAttachedIds = array_map('intval', $attachedPromptIds ?? []);
@endphp

<div class="prompt-selector-widget" data-mode="{{ $selectorMode }}">
  <!-- 1. Category Dropdown -->
  <div class="mb-3">
    <label for="promptSelectorCategory" class="form-label small fw-bold">
      <i class="bi bi-folder2-open me-1 text-primary"></i> Prompt Category
    </label>
    <select id="promptSelectorCategory" class="form-select">
      <option value="">All Categories</option>
      @foreach ($categories as $cat)
        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
      @endforeach
    </select>
  </div>

  <!-- 2. Searchable Select Prompt List with Per-Prompt Attach Button -->
  <div class="mb-3 position-relative" id="promptDropdownWrapper">
    <div class="d-flex justify-content-between align-items-center mb-1">
      <label for="promptSelectorDropdownBtn" class="form-label small fw-bold m-0">
        <i class="bi bi-card-list me-1 text-primary"></i> Select Prompt
      </label>
      <span class="small text-muted" id="promptSelectorStatus">Loading...</span>
    </div>

    <!-- Hidden native select kept for compatibility -->
    <select id="promptSelectorDropdown" class="d-none" aria-hidden="true">
      <option value="">-- Select a prompt --</option>
    </select>

    <!-- Dropdown Trigger -->
    <button type="button" id="promptSelectorDropdownBtn" class="form-select text-start d-flex justify-content-between align-items-center" aria-expanded="false">
      <span class="text-truncate" id="promptSelectorBtnLabel">-- Select or search prompts --</span>
    </button>

    <!-- Dropdown Panel with Search + Per-Row Attach Button -->
    <div id="promptSelectorMenu" class="card shadow border position-absolute w-100 mt-1 d-none" style="z-index: 1055;">
      <div class="p-2 border-bottom bg-light">
        <div class="input-group input-group-sm">
          <span class="input-group-text bg-white"><i class="bi bi-search text-primary"></i></span>
          <input type="text" id="promptSelectorSearch" class="form-control" placeholder="Search by title, ID, description, or prompt content..." autocomplete="off">
          <button type="button" class="btn btn-outline-secondary d-none" id="btnClearPromptSearch" title="Clear search">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>
        <div class="text-muted mt-1" style="font-size: 0.7rem;">Click <strong>Attach</strong> next to any prompt to add it immediately.</div>
      </div>
      <div id="promptSelectorOptionsList" class="list-group list-group-flush" style="max-height: 260px; overflow-y: auto;">
        <div class="list-group-item text-muted small py-3 text-center">Loading prompts...</div>
      </div>
    </div>
  </div>

  <!-- 3. Optional Custom Badge applied when clicking Attach -->
  <div class="mb-3">
    <label for="promptSelectorCustomBadge" class="form-label small fw-bold">Custom Badge (Optional)</label>
    <input type="text" id="promptSelectorCustomBadge" class="form-control form-control-sm" placeholder="e.g. Amazon Best Seller (applied on Attach)">
  </div>

  <div id="promptSelectorFeedback" class="alert d-none py-2 px-3 small mb-3"></div>

  <!-- Selected Prompt Preview -->
  <div id="promptSelectorPreview" class="p-2 bg-white rounded border mb-3 d-none">
    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
      <div class="small fw-bold text-dark" id="promptPreviewTitle"></div>
      <span class="badge bg-light text-dark border" id="promptPreviewCategory"></span>
    </div>
    <div class="small text-muted mb-1" id="promptPreviewDesc"></div>
    <div class="p-2 bg-light rounded border font-monospace" style="font-size: 0.74rem; max-height: 95px; overflow-y: auto;" id="promptPreviewContent"></div>
  </div>

  @if ($selectorMode === 'create')
    <div id="queuedPromptsContainer" class="d-none">
      <label class="form-label small fw-bold text-dark">Prompts Attached to This Page (<span id="queuedPromptsCount">0</span>)</label>
      <div id="queuedPromptsList" class="d-flex flex-column gap-2"></div>
    </div>
  @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const mode = @json($selectorMode);
  const pageId = @json($selectorPageId);
  const attachUrl = pageId ? '{{ url("panel/admin/page-manager") }}/' + pageId + '/items/attach' : null;

  const categorySelect = document.getElementById('promptSelectorCategory');
  const customBadgeInput = document.getElementById('promptSelectorCustomBadge');
  const wrapper = document.getElementById('promptDropdownWrapper');
  const dropdownBtn = document.getElementById('promptSelectorDropdownBtn');
  const btnLabel = document.getElementById('promptSelectorBtnLabel');
  const menu = document.getElementById('promptSelectorMenu');
  const optionsList = document.getElementById('promptSelectorOptionsList');
  const searchInput = document.getElementById('promptSelectorSearch');
  const clearSearchBtn = document.getElementById('btnClearPromptSearch');
  const promptDropdown = document.getElementById('promptSelectorDropdown');
  const statusEl = document.getElementById('promptSelectorStatus');
  const feedbackEl = document.getElementById('promptSelectorFeedback');
  const previewBox = document.getElementById('promptSelectorPreview');
  const previewTitle = document.getElementById('promptPreviewTitle');
  const previewCat = document.getElementById('promptPreviewCategory');
  const previewDesc = document.getElementById('promptPreviewDesc');
  const previewContent = document.getElementById('promptPreviewContent');

  const queuedContainer = document.getElementById('queuedPromptsContainer');
  const queuedList = document.getElementById('queuedPromptsList');
  const queuedCount = document.getElementById('queuedPromptsCount');

  if (!categorySelect || !searchInput || !promptDropdown || !dropdownBtn || !menu || !optionsList) return;

  let promptsCache = [];
  let debounceTimer = null;
  let queuedPrompts = [];
  let attachedIds = new Set(@json($initialAttachedIds));

  function escapeText(str) {
    if (!str) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function showFeedback(type, msg) {
    if (!feedbackEl) return;
    feedbackEl.className = 'alert alert-' + type + ' py-2 px-3 small mb-3';
    feedbackEl.textContent = msg;
    feedbackEl.classList.remove('d-none');
    setTimeout(() => feedbackEl.classList.add('d-none'), 3500);
  }

  function openMenu() {
    menu.classList.remove('d-none');
    dropdownBtn.setAttribute('aria-expanded', 'true');
    setTimeout(() => searchInput.focus(), 20);
  }

  function closeMenu() {
    menu.classList.add('d-none');
    dropdownBtn.setAttribute('aria-expanded', 'false');
  }

  dropdownBtn.addEventListener('click', function(e) {
    e.stopPropagation();
    if (menu.classList.contains('d-none')) {
      openMenu();
    } else {
      closeMenu();
    }
  });

  document.addEventListener('click', function(e) {
    if (wrapper && !wrapper.contains(e.target)) {
      closeMenu();
    }
  });

  function showPromptPreview(promptObj) {
    if (!promptObj) {
      if (previewBox) previewBox.classList.add('d-none');
      return;
    }
    if (btnLabel) {
      btnLabel.textContent = '#' + promptObj.id + ' — ' + (promptObj.title || 'Untitled');
    }
    if (previewTitle) previewTitle.textContent = '#' + promptObj.id + ' — ' + (promptObj.title || 'Untitled');
    if (previewCat) {
      previewCat.textContent = promptObj.category_name || 'Uncategorized';
      previewCat.classList.toggle('d-none', !promptObj.category_name);
    }
    if (previewDesc) {
      previewDesc.textContent = promptObj.description || '';
      previewDesc.classList.toggle('d-none', !promptObj.description);
    }
    if (previewContent) {
      previewContent.textContent = promptObj.prompt || '(No prompt content stored)';
    }
    if (previewBox) previewBox.classList.remove('d-none');
  }

  function appendAttachedShowcaseCard(item) {
    const grid = document.getElementById('attachedPromptsGrid');
    if (!grid) return;

    const emptyNotice = grid.querySelector('.text-muted');
    if (emptyNotice && grid.children.length === 1 && !emptyNotice.querySelector('.card')) {
      grid.innerHTML = '';
    }

    const col = document.createElement('div');
    col.className = 'col-md-6 attached-prompt-card';
    col.dataset.promptId = String(item.item_id);
    const imgHtml = item.preview_url
      ? '<img src="' + escapeText(item.preview_url) + '" class="img-fluid rounded mb-2" style="max-height: 120px; width: 100%; object-fit: cover;" alt="' + escapeText(item.title) + '" loading="lazy">'
      : '<div class="bg-light rounded mb-2 d-flex align-items-center justify-content-center text-muted" style="height: 90px;"><i class="bi bi-image fs-3"></i></div>';

    const badgeHtml = item.custom_badge
      ? '<span class="badge bg-mint text-dark w-auto mt-1">' + escapeText(item.custom_badge) + '</span>'
      : '';

    col.innerHTML =
      '<div class="card p-2 border shadow-sm">' +
        imgHtml +
        '<div class="small fw-bold text-truncate">' + escapeText(item.title) + '</div>' +
        badgeHtml +
        '<div class="mt-2 text-end">' +
          '<button type="button" class="btn btn-sm btn-outline-danger btn-ajax-detach" data-detach-url="' + escapeText(item.detach_url) + '" data-prompt-id="' + escapeText(item.item_id) + '">' +
            '<i class="bi bi-trash"></i> Detach' +
          '</button>' +
        '</div>' +
      '</div>';

    grid.appendChild(col);

    const countEl = document.getElementById('attachedPromptsCount');
    if (countEl) countEl.textContent = String(item.total_count ?? (parseInt(countEl.textContent || '0', 10) + 1));
    const tabCountEl = document.getElementById('tabAssetsCount');
    if (tabCountEl) tabCountEl.textContent = String(item.total_count ?? (parseInt(tabCountEl.textContent || '0', 10) + 1));
  }

  function handleAttachClick(item, attachBtn) {
    const customBadge = customBadgeInput ? customBadgeInput.value.trim() : '';

    if (mode === 'create') {
      if (attachedIds.has(Number(item.id))) {
        return;
      }
      attachedIds.add(Number(item.id));
      queuedPrompts.push({
        id: item.id,
        title: item.title || ('Prompt #' + item.id),
        custom_badge: customBadge
      });
      if (customBadgeInput) customBadgeInput.value = '';
      renderQueuedPrompts();
      showPromptPreview(item);
      renderOptionsList();
      showFeedback('success', 'Prompt #' + item.id + ' added to page.');
      return;
    }

    if (!attachUrl) return;
    attachBtn.disabled = true;
    attachBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

    fetch(attachUrl, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({
        item_type: 'prompt',
        item_id: item.id,
        custom_badge: customBadge || null
      })
    })
    .then(async res => ({ ok: res.ok, data: await res.json() }))
    .then(({ ok, data }) => {
      if (ok && data.success && data.item) {
        attachedIds.add(Number(item.id));
        if (customBadgeInput) customBadgeInput.value = '';
        data.item.total_count = data.count;
        appendAttachedShowcaseCard(data.item);
        showPromptPreview(item);
        renderOptionsList();
        showFeedback('success', data.message || 'Prompt attached successfully.');
      } else {
        attachBtn.disabled = false;
        attachBtn.innerHTML = '<i class="bi bi-paperclip me-1"></i>Attach';
        showFeedback('danger', data.message || 'Could not attach prompt.');
      }
    })
    .catch(() => {
      attachBtn.disabled = false;
      attachBtn.innerHTML = '<i class="bi bi-paperclip me-1"></i>Attach';
      showFeedback('danger', 'Unexpected error while attaching prompt.');
    });
  }

  function renderOptionsList() {
    optionsList.innerHTML = '';
    promptDropdown.innerHTML = '<option value="">-- Select a prompt --</option>';

    if (promptsCache.length === 0) {
      optionsList.innerHTML = '<div class="list-group-item text-muted small py-3 text-center">No matching prompts found</div>';
      return;
    }

    promptsCache.forEach(function(item) {
      const opt = document.createElement('option');
      opt.value = String(item.id);
      opt.textContent = '#' + item.id + ' — ' + (item.title || 'Untitled');
      promptDropdown.appendChild(opt);

      const isAttached = attachedIds.has(Number(item.id));
      const row = document.createElement('div');
      row.className = 'list-group-item d-flex justify-content-between align-items-center gap-2 py-2 px-3';

      const info = document.createElement('div');
      info.className = 'flex-grow-1 overflow-hidden';
      info.style.cursor = 'pointer';
      info.innerHTML =
        '<div class="d-flex align-items-center gap-2">' +
          '<span class="small fw-semibold text-dark text-truncate">#' + item.id + ' — ' + escapeText(item.title || 'Untitled') + '</span>' +
          (item.category_name ? '<span class="badge bg-light text-muted border">' + escapeText(item.category_name) + '</span>' : '') +
        '</div>' +
        (item.description ? '<div class="text-truncate text-muted mt-1" style="font-size: 0.72rem;">' + escapeText(item.description) + '</div>' : '');

      info.addEventListener('click', function() {
        promptDropdown.value = String(item.id);
        showPromptPreview(item);
      });

      const attachBtn = document.createElement('button');
      attachBtn.type = 'button';
      if (isAttached) {
        attachBtn.className = 'btn btn-xs btn-success flex-shrink-0';
        attachBtn.disabled = true;
        attachBtn.innerHTML = '<i class="bi bi-check2 me-1"></i>Attached';
      } else {
        attachBtn.className = 'btn btn-xs btn-outline-primary flex-shrink-0';
        attachBtn.innerHTML = '<i class="bi bi-paperclip me-1"></i>Attach';
        attachBtn.addEventListener('click', function(e) {
          e.stopPropagation();
          handleAttachClick(item, attachBtn);
        });
      }

      row.appendChild(info);
      row.appendChild(attachBtn);
      optionsList.appendChild(row);
    });
  }

  function fetchPrompts() {
    const categoryId = categorySelect.value;
    const q = searchInput.value.trim();

    if (clearSearchBtn) {
      clearSearchBtn.classList.toggle('d-none', q === '');
    }

    if (statusEl) statusEl.textContent = 'Loading...';
    optionsList.innerHTML = '<div class="list-group-item text-muted small py-3 text-center"><span class="spinner-border spinner-border-sm me-1"></span> Loading prompts...</div>';

    const params = new URLSearchParams();
    if (categoryId) params.set('category_id', categoryId);
    if (q) params.set('q', q);

    fetch('{{ url("panel/admin/page-manager/search/prompts") }}?' + params.toString(), {
      headers: { 'Accept': 'application/json' }
    })
    .then(res => {
      if (!res.ok) throw new Error('HTTP ' + res.status);
      return res.json();
    })
    .then(items => {
      promptsCache = Array.isArray(items) ? items : [];

      if (statusEl) {
        statusEl.textContent = promptsCache.length === 0 ? '0 matches' : promptsCache.length + ' available';
      }
      if (btnLabel && !promptDropdown.value) {
        btnLabel.textContent = promptsCache.length > 0
          ? '-- Select or search prompts (' + promptsCache.length + ' found) --'
          : '-- No matching prompts found --';
      }

      renderOptionsList();
    })
    .catch(() => {
      promptsCache = [];
      optionsList.innerHTML = '<div class="list-group-item text-danger small py-3 text-center">Failed to load prompts. Please try again.</div>';
      if (statusEl) statusEl.textContent = 'Error loading';
    });
  }

  categorySelect.addEventListener('change', fetchPrompts);

  searchInput.addEventListener('input', function() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(fetchPrompts, 250);
  });

  if (clearSearchBtn) {
    clearSearchBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      searchInput.value = '';
      fetchPrompts();
      searchInput.focus();
    });
  }

  function renderQueuedPrompts() {
    if (!queuedContainer || !queuedList || !queuedCount) return;
    queuedCount.textContent = String(queuedPrompts.length);
    queuedContainer.classList.toggle('d-none', queuedPrompts.length === 0);

    queuedList.innerHTML = queuedPrompts.map(function(item, idx) {
      return '<div class="d-flex align-items-center justify-content-between p-2 bg-light border rounded-3">' +
        '<div class="text-truncate me-2">' +
          '<span class="small fw-bold text-dark">#' + item.id + ' — ' + escapeText(item.title) + '</span>' +
          (item.custom_badge ? ' <span class="badge bg-mint text-dark ms-1">' + escapeText(item.custom_badge) + '</span>' : '') +
          '<input type="hidden" name="attached_prompts[' + idx + '][id]" value="' + item.id + '">' +
          '<input type="hidden" name="attached_prompts[' + idx + '][custom_badge]" value="' + escapeText(item.custom_badge || '') + '">' +
        '</div>' +
        '<button type="button" class="btn btn-xs btn-outline-danger btn-remove-queued-prompt" data-id="' + item.id + '" title="Remove">' +
          '<i class="bi bi-trash"></i>' +
        '</button>' +
      '</div>';
    }).join('');
  }

  if (queuedList) {
    queuedList.addEventListener('click', function(e) {
      const btn = e.target.closest('.btn-remove-queued-prompt');
      if (!btn) return;
      const removeId = Number(btn.dataset.id);
      attachedIds.delete(removeId);
      queuedPrompts = queuedPrompts.filter(p => Number(p.id) !== removeId);
      renderQueuedPrompts();
      renderOptionsList();
    });
  }

  // Delegated AJAX detach handler for Attached Prompts Showcase
  const attachedGrid = document.getElementById('attachedPromptsGrid');
  if (attachedGrid) {
    attachedGrid.addEventListener('click', function(e) {
      const btn = e.target.closest('.btn-ajax-detach');
      if (!btn) return;

      const detachUrl = btn.dataset.detachUrl;
      const promptId = Number(btn.dataset.promptId);
      const cardCol = btn.closest('.attached-prompt-card') || btn.closest('.col-md-6');
      if (!detachUrl) return;

      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

      fetch(detachUrl, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
      })
      .then(async res => ({ ok: res.ok, data: await res.json() }))
      .then(({ ok, data }) => {
        if (ok && data.success) {
          if (cardCol) cardCol.remove();
          if (promptId) {
            attachedIds.delete(promptId);
            renderOptionsList();
          }
          const countEl = document.getElementById('attachedPromptsCount');
          if (countEl) countEl.textContent = String(data.count ?? 0);
          const tabCountEl = document.getElementById('tabAssetsCount');
          if (tabCountEl) tabCountEl.textContent = String(data.count ?? 0);
          if ((data.count ?? 0) === 0 && attachedGrid.children.length === 0) {
            attachedGrid.innerHTML = '<div class="col-12 text-muted">No prompts attached yet.</div>';
          }
          showFeedback('success', data.message || 'Prompt detached.');
        } else {
          btn.disabled = false;
          btn.innerHTML = '<i class="bi bi-trash"></i> Detach';
          showFeedback('danger', data.message || 'Could not detach prompt.');
        }
      })
      .catch(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-trash"></i> Detach';
        showFeedback('danger', 'Unexpected error while detaching prompt.');
      });
    });
  }

  // Initial load (populates list only; never auto-attaches on page load)
  fetchPrompts();
});
</script>
