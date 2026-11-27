@extends('admin.layout')

@section('css')
<style>
/* Visible, modern file inputs for hero showcase management */
input[type="file"].form-control,
input[type="file"].custom-file,
.custom-file,
.hero-file-input {
    opacity: 1 !important;
    position: static !important;
    visibility: visible !important;
    display: block !important;
    width: 100% !important;
    cursor: pointer !important;
    background-color: #ffffff !important;
}
</style>
@endsection

@section('content')
<h5 class="mb-4 fw-light">
    <a class="text-reset" href="{{ url('panel/admin') }}">{{ __('admin.dashboard') }}</a>
    <i class="bi-chevron-right me-1 fs-6"></i>
    <a class="text-reset" href="{{ route('admin.skills.index') }}">AI Skills Library</a>
    <i class="bi-chevron-right me-1 fs-6"></i>
    <span class="text-muted">Hero 9-Card Showcase</span>

    <div class="float-lg-end mt-2 mt-lg-0 d-flex gap-2">
        <form method="post" action="{{ route('admin.skills.hero.seed_defaults') }}" onsubmit="return confirm('Restore all 9 positions to default reference packshots?');">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Restore 9 Defaults
            </button>
        </form>
        <a href="{{ url('skills') }}" target="_blank" class="btn btn-sm btn-outline-dark">
            <i class="bi bi-box-arrow-up-right me-1"></i> View Live on /skills
        </a>
    </div>
</h5>

<div class="content">
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- 1. Visual Position Map of the 9-Card Fan -->
    <div class="card shadow-custom border-0 mb-4 overflow-hidden">
        <div class="card-header bg-dark text-white py-3 d-flex align-items-center justify-content-between">
            <div>
                <h6 class="fw-bold mb-0 text-white"><i class="bi bi-diagram-3-fill me-2 text-success"></i>Interactive 9-Card Curved Fan Layout Map</h6>
                <small class="text-white-50">Visual representation of how these 9 images are arranged in the curved fan on the <code>/skills</code> hero section.</small>
            </div>
            <span class="badge bg-success rounded-pill px-3 py-1 font-monospace">9 SLOTS ACTIVE</span>
        </div>
        <div class="card-body p-4 bg-dark bg-opacity-95 text-white">
            <div class="d-flex justify-content-center align-items-end gap-2 overflow-x-auto py-3 px-2 custom-scrollbar" style="min-height: 220px;">
                @php
                    $positionsMeta = [
                        1 => ['label' => 'Far Left', 'angle' => '-22°', 'y' => '32px'],
                        2 => ['label' => 'Mid Left', 'angle' => '-16°', 'y' => '20px'],
                        3 => ['label' => 'Inner Left', 'angle' => '-10°', 'y' => '10px'],
                        4 => ['label' => 'Left Center', 'angle' => '-5°', 'y' => '4px'],
                        5 => ['label' => 'Apex Center', 'angle' => '0°', 'y' => '-8px'],
                        6 => ['label' => 'Right Center', 'angle' => '+5°', 'y' => '4px'],
                        7 => ['label' => 'Inner Right', 'angle' => '+10°', 'y' => '10px'],
                        8 => ['label' => 'Mid Right', 'angle' => '+16°', 'y' => '20px'],
                        9 => ['label' => 'Far Right', 'angle' => '+22°', 'y' => '32px'],
                    ];
                @endphp

                @foreach ($positionsMeta as $pNum => $meta)
                    @php
                        $c = $cards[$pNum] ?? null;
                        $imgUrl = $c ? $c->url : '';
                    @endphp
                    <a href="#slot-card-{{ $pNum }}" class="text-decoration-none text-reset text-center flex-shrink-0" style="transition: transform 0.25s ease;">
                        <div class="rounded-3 border border-white border-opacity-25 overflow-hidden shadow position-relative" 
                             style="width: 78px; height: 110px; background: #080b12; transform: translateY({{ $meta['y'] }}); {{ $pNum == 5 ? 'border: 2px solid #00d690 !important; box-shadow: 0 0 15px rgba(0, 214, 144, 0.4) !important;' : '' }}">
                            @if ($imgUrl)
                                <img src="{{ $imgUrl }}" alt="Pos {{ $pNum }}" class="w-100 h-100 object-fit-contain bg-black">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted small">
                                    <i class="bi bi-image fs-4"></i>
                                </div>
                            @endif
                            <span class="badge position-absolute top-0 start-0 m-1 font-monospace {{ $pNum == 5 ? 'bg-success' : 'bg-dark bg-opacity-75' }}" style="font-size: 0.65rem;">
                                #{{ $pNum }}
                            </span>
                        </div>
                        <div class="mt-2 text-white-50" style="font-size: 0.68rem; transform: translateY({{ $meta['y'] }});">
                            <span class="d-block fw-bold text-white">{{ $meta['label'] }}</span>
                            <span>{{ $meta['angle'] }}</span>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Central Folder Marker Indicator -->
            <div class="text-center mt-3 pt-2 border-top border-white border-opacity-10">
                <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25 px-3 py-1.5 rounded-pill">
                    <i class="bi bi-folder-fill me-1"></i> ImagineBuddy Skills Pack Folder Overlaps Bottom Edge
                </span>
            </div>
        </div>
    </div>

    <!-- Main Form to Save All 9 Cards -->
    <form method="post" action="{{ route('admin.skills.hero.update') }}" enctype="multipart/form-data">
        @csrf

        <!-- 2. Bulk Upload Zone -->
        <div class="card shadow-custom border-0 mb-4 border-start border-4 border-primary">
            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-cloud-arrow-up-fill me-2 text-primary"></i>Bulk Fast Upload (Optional)</h6>
                <span class="badge bg-primary-subtle text-primary">Auto-distribute 1 to 9</span>
            </div>
            <div class="card-body p-4">
                <p class="text-muted small mb-3">
                    Drag and drop up to 9 images here to populate positions 1 through 9 sequentially, or edit individual positions below. Full images are preserved without forced cropping.
                </p>
                <div class="border border-2 border-dashed rounded-3 p-4 text-center bg-light" id="bulk_drop_zone" style="cursor: pointer;">
                    <i class="bi bi-images text-primary fs-2 d-block mb-1"></i>
                    <span class="fw-semibold text-dark d-block">Click or Drag & Drop multiple images here</span>
                    <small class="text-muted">Select up to 9 high-res JPG/PNG/WebP files (Max 15 MB each)</small>
                    <input type="file" name="bulk_images[]" id="bulk_images_input" class="d-none" accept="image/jpeg,image/png,image/webp" multiple>
                </div>
                <div id="bulk_preview_strip" class="d-flex gap-2 overflow-x-auto mt-3 d-none"></div>
            </div>
        </div>

        <!-- 3. Detailed Cards Grid for Positions 1 to 9 -->
        <div class="card shadow-custom border-0 mb-4">
            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-grid-3x3-gap-fill me-2 text-primary"></i>Manage 9 Individual Card Positions</h6>
                <button type="submit" class="btn btn-sm btn-dark">
                    <i class="bi bi-check2-circle me-1"></i> Save All Changes
                </button>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    @for ($pos = 1; $pos <= 9; $pos++)
                        @php
                            $card = $cards[$pos] ?? null;
                            $meta = $positionsMeta[$pos];
                            $isApex = ($pos == 5);
                        @endphp
                        <div class="col-md-6 col-lg-4" id="slot-card-{{ $pos }}">
                            <div class="card border rounded-4 h-100 shadow-sm position-relative overflow-hidden {{ $isApex ? 'border-success border-2' : '' }}">
                                <!-- Position Header Badge -->
                                <div class="card-header {{ $isApex ? 'bg-success text-white' : 'bg-light text-dark' }} py-2 px-3 d-flex align-items-center justify-content-between">
                                    <span class="fw-bold font-monospace small">
                                        <i class="bi bi-layers me-1"></i> Position #{{ $pos }}: {{ $meta['label'] }}
                                    </span>
                                    <span class="badge {{ $isApex ? 'bg-white text-success' : 'bg-dark text-white' }} small">
                                        {{ $meta['angle'] }} {{ $isApex ? '• Centerpiece' : '' }}
                                    </span>
                                </div>

                                <div class="card-body p-3">
                                    <!-- Image Preview Box -->
                                    <div class="position-relative bg-dark rounded-3 overflow-hidden d-flex align-items-center justify-content-center mb-3" 
                                         style="height: 190px; border: 1px solid rgba(0,0,0,0.1);">
                                        @if ($card && !empty($card->url))
                                            <img id="preview_img_{{ $pos }}" src="{{ $card->url }}" alt="{{ $card->title }}" class="w-100 h-100 object-fit-contain">
                                        @else
                                            <div id="placeholder_box_{{ $pos }}" class="text-center text-muted">
                                                <i class="bi bi-image fs-1 d-block mb-1"></i>
                                                <small>No image uploaded</small>
                                            </div>
                                            <img id="preview_img_{{ $pos }}" src="" class="w-100 h-100 object-fit-contain d-none">
                                        @endif

                                        @if ($card && $card->width && $card->height)
                                            <span class="badge bg-dark bg-opacity-75 text-white position-absolute top-0 end-0 m-2 small font-monospace">
                                                {{ $card->width }}×{{ $card->height }}
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Replace / Upload File Input -->
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold text-muted mb-1">Upload / Replace Image</label>
                                        <input type="file" 
                                               name="hero_images[{{ $pos }}]" 
                                               id="hero_input_{{ $pos }}" 
                                               class="form-control form-control-sm hero-file-input" 
                                               data-pos="{{ $pos }}" 
                                               accept="image/jpeg,image/png,image/webp">
                                        <small class="text-muted" style="font-size: 0.72rem;">Full uncropped display with natural aspect ratio.</small>
                                    </div>

                                    <!-- Title / Caption -->
                                    <div class="mb-2">
                                        <label class="form-label small fw-semibold text-muted mb-1">Concept Title / Description</label>
                                        <input type="text" 
                                               name="hero_titles[{{ $pos }}]" 
                                               value="{{ old('hero_titles.' . $pos, $card?->title) }}" 
                                               class="form-control form-control-sm" 
                                               placeholder="e.g. {{ $card?->title ?: 'Commercial Concept Name' }}">
                                    </div>

                                    <!-- Alt Text -->
                                    <div class="mb-2">
                                        <label class="form-label small fw-semibold text-muted mb-1">Alt Text (SEO & Accessibility)</label>
                                        <input type="text" 
                                               name="hero_alt_texts[{{ $pos }}]" 
                                               value="{{ old('hero_alt_texts.' . $pos, $card?->alt_text) }}" 
                                               class="form-control form-control-sm" 
                                               placeholder="Alt description for search engines">
                                    </div>

                                    <!-- Optional Link to Published Skill -->
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold text-muted mb-1">Link to Published Skill (Optional)</label>
                                        <select name="hero_skill_ids[{{ $pos }}]" class="form-select form-select-sm">
                                            <option value="">-- No Skill Link (Display Only) --</option>
                                            @foreach ($skills as $s)
                                                <option value="{{ $s->id }}" {{ ($card?->skill_id == $s->id) ? 'selected' : '' }}>
                                                    {{ $s->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Custom Destination URL -->
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold text-muted mb-1">Custom Click URL (Optional)</label>
                                        <input type="text" 
                                               name="hero_custom_urls[{{ $pos }}]" 
                                               value="{{ old('hero_custom_urls.' . $pos, $card?->custom_url) }}" 
                                               class="form-control form-control-sm" 
                                               placeholder="e.g. /skills#festive or https://...">
                                    </div>

                                    <!-- Display Order & Active State -->
                                    <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                                        <div class="d-flex align-items-center gap-1.5">
                                            <span class="small text-muted">Order:</span>
                                            <input type="number" 
                                                   name="hero_sort_orders[{{ $pos }}]" 
                                                   value="{{ old('hero_sort_orders.' . $pos, $card?->sort_order ?? $pos) }}" 
                                                   class="form-control form-control-sm" 
                                                   style="width: 55px;" 
                                                   min="1" 
                                                   max="9">
                                        </div>

                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" 
                                                   type="checkbox" 
                                                   name="hero_is_active[{{ $pos }}]" 
                                                   value="1" 
                                                   id="active_{{ $pos }}" 
                                                   {{ ($card?->is_active ?? true) ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="active_{{ $pos }}">Visible</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>

                <!-- Bottom Floating Actions -->
                <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                    <span class="text-muted small">
                        <i class="bi bi-info-circle me-1"></i> Changes will immediately appear in the hero section on <code>/skills</code>.
                    </span>
                    <button type="submit" class="btn btn-dark btn-lg px-4">
                        <i class="bi bi-cloud-arrow-up me-1"></i> Save All 9 Showcase Cards
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('javascript')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Live file preview for individual slots
    document.querySelectorAll('.hero-file-input').forEach(input => {
        input.addEventListener('change', function () {
            const pos = this.getAttribute('data-pos');
            const previewImg = document.getElementById('preview_img_' + pos);
            const placeholder = document.getElementById('placeholder_box_' + pos);

            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    if (previewImg) {
                        previewImg.src = e.target.result;
                        previewImg.classList.remove('d-none');
                    }
                    if (placeholder) {
                        placeholder.classList.add('d-none');
                    }
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });

    // 2. Bulk drag & drop handler
    const bulkDropZone = document.getElementById('bulk_drop_zone');
    const bulkInput = document.getElementById('bulk_images_input');
    const bulkStrip = document.getElementById('bulk_preview_strip');

    if (bulkDropZone && bulkInput) {
        bulkDropZone.addEventListener('click', () => bulkInput.click());

        ['dragenter', 'dragover'].forEach(evt => {
            bulkDropZone.addEventListener(evt, (e) => {
                e.preventDefault();
                bulkDropZone.classList.add('border-primary', 'bg-white');
            });
        });

        ['dragleave', 'drop'].forEach(evt => {
            bulkDropZone.addEventListener(evt, (e) => {
                e.preventDefault();
                bulkDropZone.classList.remove('border-primary', 'bg-white');
            });
        });

        bulkDropZone.addEventListener('drop', (e) => {
            if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                bulkInput.files = e.dataTransfer.files;
                renderBulkPreview(e.dataTransfer.files);
            }
        });

        bulkInput.addEventListener('change', function () {
            if (this.files && this.files.length > 0) {
                renderBulkPreview(this.files);
            }
        });
    }

    function renderBulkPreview(files) {
        bulkStrip.innerHTML = '';
        if (!files || files.length === 0) {
            bulkStrip.classList.add('d-none');
            return;
        }

        bulkStrip.classList.remove('d-none');

        Array.from(files).slice(0, 9).forEach((file, idx) => {
            const objUrl = URL.createObjectURL(file);
            const div = document.createElement('div');
            div.className = 'text-center flex-shrink-0';
            div.innerHTML = `
                <div class="rounded-3 border overflow-hidden shadow-xs" style="width: 70px; height: 95px; background: #000;">
                    <img src="${objUrl}" class="w-100 h-100 object-fit-contain">
                </div>
                <small class="badge bg-primary mt-1 font-monospace">→ Pos #${idx + 1}</small>
            `;
            bulkStrip.appendChild(div);
        });
    }
});
</script>
@endsection
