@extends('admin.layout')

@section('content')
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2 align-items-center">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark fw-bold">
            <i class="bi bi-layers-half me-2 text-primary"></i> Vertical Section Presets
          </h1>
          <p class="text-muted small mb-0">Centrally manage default Section Builder configurations for each Target Vertical without altering existing published pages.</p>
        </div>
        <div class="col-sm-6 text-end">
          <button type="button" class="btn btn-outline-primary rounded-pill px-3 me-1" data-bs-toggle="modal" data-bs-target="#importPresetJsonModal">
            <i class="bi bi-upload me-1"></i> Import Preset JSON
          </button>
          <a href="{{ url('panel/admin/page-manager/presets/create') }}" class="btn btn-success rounded-pill px-4 me-1">
            <i class="bi bi-plus-lg me-1"></i> New Preset
          </a>
          <a href="{{ url('panel/admin/page-manager') }}" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Page Manager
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

      <!-- Vertical Filter Pills -->
      @php $activeVert = request('vertical', 'all'); @endphp
      <div class="card card-outline card-primary shadow-sm">
        <div class="card-header p-2 bg-light border-bottom">
          <ul class="nav nav-pills flex-wrap">
            <li class="nav-item">
              <a class="nav-link {{ $activeVert === 'all' ? 'active' : '' }}" href="{{ url('panel/admin/page-manager/presets') }}">
                All Verticals
              </a>
            </li>
            @foreach ($verticals as $vKey => $vCfg)
              <li class="nav-item">
                <a class="nav-link {{ $activeVert === $vKey ? 'active' : '' }}" href="{{ url('panel/admin/page-manager/presets?vertical=' . $vKey) }}">
                  {{ $vCfg['label'] }}
                </a>
              </li>
            @endforeach
          </ul>
        </div>

        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Preset Name & Identifier</th>
                  <th>Target Vertical</th>
                  <th>Sections</th>
                  <th>Version</th>
                  <th>Status</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($presets as $preset)
                  @php
                    $totalSections = is_array($preset->sections_config) ? count($preset->sections_config) : 0;
                    $enabledSections = count($preset->enabled_sections);
                  @endphp
                  <tr>
                    <td>
                      <div class="fw-bold text-dark">{{ $preset->name }}</div>
                      <div class="small text-muted font-monospace">{{ $preset->identifier }}</div>
                      @if ($preset->description)
                        <div class="small text-muted mt-1">{{ Str::limit($preset->description, 90) }}</div>
                      @endif
                    </td>
                    <td>
                      <span class="badge bg-info text-dark rounded-pill">{{ $preset->route_prefix }}</span>
                    </td>
                    <td>
                      <span class="fw-bold">{{ $enabledSections }}</span>
                      <span class="text-muted small">/ {{ $totalSections }} enabled</span>
                    </td>
                    <td>
                      <span class="badge bg-light text-dark border">v{{ $preset->version }}</span>
                      @if (!empty($preset->previous_config))
                        <div class="small text-muted" style="font-size: 0.72rem;">Rollback ready</div>
                      @endif
                    </td>
                    <td>
                      @if ($preset->is_active)
                        <span class="badge bg-success">Active</span>
                      @else
                        <span class="badge bg-secondary">Inactive</span>
                      @endif
                    </td>
                    <td class="text-end">
                      <div class="d-inline-flex gap-1">
                        <a href="{{ url('panel/admin/page-manager/presets/edit/' . $preset->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Preset">
                          <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="{{ url('panel/admin/page-manager/presets/export-json/' . $preset->id) }}" class="btn btn-sm btn-outline-secondary" title="Export JSON">
                          <i class="bi bi-download"></i>
                        </a>
                        <form action="{{ url('panel/admin/page-manager/presets/duplicate/' . $preset->id) }}" method="POST" class="d-inline">
                          @csrf
                          <button type="submit" class="btn btn-sm btn-outline-info" title="Duplicate Preset">
                            <i class="bi bi-files"></i>
                          </button>
                        </form>
                        <form action="{{ url('panel/admin/page-manager/presets/toggle/' . $preset->id) }}" method="POST" class="d-inline">
                          @csrf
                          <button type="submit" class="btn btn-sm {{ $preset->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                            onclick="return confirm('{{ $preset->is_active ? 'Disable this preset? New pages for this vertical will fall back to default system config until re-enabled.' : 'Enable this preset for new pages?' }}')"
                            title="{{ $preset->is_active ? 'Disable Preset' : 'Enable Preset' }}">
                            <i class="bi {{ $preset->is_active ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                          </button>
                        </form>
                        @if (!$preset->is_active)
                          <form action="{{ url('panel/admin/page-manager/presets/delete/' . $preset->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this inactive preset permanently?')" title="Delete Preset">
                              <i class="bi bi-trash"></i>
                            </button>
                          </form>
                        @endif
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                      No Vertical Section Presets found. Click <strong>New Preset</strong> or run database migrations to seed the 6 default vertical presets.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- Modal: Import Preset JSON -->
<div class="modal fade" id="importPresetJsonModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-lg border-0">
      <div class="modal-header bg-light">
        <h5 class="modal-title fw-bold"><i class="bi bi-upload text-primary me-2"></i>Import Vertical Section Preset JSON</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="alert alert-info border-0 py-2 small mb-3">
          <i class="bi bi-info-circle-fill me-1"></i> Importing a preset JSON creates or updates a Vertical Section Preset only. Existing published pages are never modified.
        </div>
        <textarea id="presetJsonImportInput" rows="12" class="form-control font-monospace small" placeholder='{
  "preset": {
    "name": "Marketplace Custom",
    "identifier": "marketplace-custom",
    "route_prefix": "marketplace",
    "is_active": true
  },
  "sections": [
    { "type": "hero", "badge": "COMPLIANCE", "is_active": true }
  ]
}'></textarea>
        <div id="presetJsonImportAlert" class="alert alert-danger d-none py-2 small mt-3"></div>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary fw-bold px-4 rounded-pill" id="btnSubmitPresetJson">
          <i class="bi bi-check2-circle me-1"></i> Import Preset
        </button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('javascript')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const btn = document.getElementById('btnSubmitPresetJson');
  if (!btn) return;

  btn.addEventListener('click', function() {
    const raw = document.getElementById('presetJsonImportInput').value.trim();
    const alertBox = document.getElementById('presetJsonImportAlert');
    alertBox.classList.add('d-none');

    if (!raw) {
      alertBox.textContent = 'Please paste a valid Preset JSON payload.';
      alertBox.classList.remove('d-none');
      return;
    }

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Importing...';

    fetch('{{ url("panel/admin/page-manager/presets/import-json") }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({ json_content: raw })
    })
    .then(res => res.json())
    .then(data => {
      if (data.success && data.redirect_url) {
        window.location.href = data.redirect_url;
      } else {
        alertBox.textContent = data.message || 'Failed to import preset JSON.';
        alertBox.classList.remove('d-none');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Import Preset';
      }
    })
    .catch(() => {
      alertBox.textContent = 'Unexpected server error while importing preset JSON.';
      alertBox.classList.remove('d-none');
      btn.disabled = false;
      btn.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Import Preset';
    });
  });
});
</script>
@endsection
