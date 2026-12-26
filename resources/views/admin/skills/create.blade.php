@extends('admin.layout')

@section('css')
<style>
/* Visible, modern file inputs for skills management */
input[type="file"].form-control,
input[type="file"].custom-file,
.custom-file,
.skill-file-input {
    opacity: 1 !important;
    position: static !important;
    visibility: visible !important;
    display: block !important;
    width: 100% !important;
    min-height: 42px !important;
    padding: 0.45rem 0.75rem !important;
    font-size: 0.9rem !important;
    cursor: pointer !important;
    background-color: #ffffff !important;
    border: 1px solid #ced4da !important;
    border-radius: 0.375rem !important;
}
input[type="file"].form-control:focus,
input[type="file"].custom-file:focus,
.skill-file-input:focus {
    border-color: #0d6efd !important;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
}
.zip-upload-box {
    background-color: #f8fafc !important;
    border: 1.5px dashed #cbd5e1 !important;
    border-radius: 0.5rem;
    transition: all 0.2s ease;
}
.zip-upload-box:hover {
    border-color: #3b82f6 !important;
    background-color: #f1f5f9 !important;
}
</style>
@endsection

@section('content')
<h5 class="mb-4 fw-light">
    <a class="text-reset" href="{{ url('panel/admin') }}">{{ __('admin.dashboard') }}</a>
    <i class="bi-chevron-right me-1 fs-6"></i>
    <a class="text-reset" href="{{ route('admin.skills.index') }}">AI Skills Library</a>
    <i class="bi-chevron-right me-1 fs-6"></i>
    <span class="text-muted">Create New Skill</span>
</h5>

<div class="content">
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

    <form method="post" action="{{ route('admin.skills.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <!-- Left Column: Core Content -->
            <div class="col-lg-8">
                <div class="card shadow-custom border-0 mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-info-circle me-2 text-primary"></i>Skill Information</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Skill Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="e.g. Festive Commercial Packshot Studio" required>
                            <small class="text-muted">Clear, descriptive title of what this AI skill directs or produces.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">URL Slug</label>
                            <input type="text" name="slug" class="form-control" value="{{ old('slug') }}" placeholder="Leave blank to auto-generate from title">
                            <small class="text-muted">Public URL will be: <code>{{ url('skills') }}/[slug]</code></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Short Excerpt / Card Description <span class="text-danger">*</span></label>
                            <textarea name="short_description" rows="2" class="form-control" placeholder="1-2 sentences summarizing the commercial value and output..." required>{{ old('short_description') }}</textarea>
                            <small class="text-muted">Displayed on the `/skills` grid cards and meta description.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Skill Description & Art Direction Blueprint <span class="text-danger">*</span></label>
                            <textarea name="description" rows="8" class="form-control" placeholder="Comprehensive breakdown of the skill, composition philosophy, lighting setups, and camera configurations..." required>{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Usage & Setup Instructions</label>
                            <textarea name="usage_instructions" rows="6" class="form-control" placeholder="Step 1: Install skill file in Claude Project Instructions or Custom GPT...
Step 2: Upload product photo...
Step 3: Run target prompts in Midjourney/Flux/Kling...">{{ old('usage_instructions') }}</textarea>
                            <small class="text-muted">Clear setup instructions to guide the user after downloading the ZIP pack.</small>
                        </div>
                    </div>
                </div>

                <!-- SEO & Custom FAQs Card (Optional) -->
                <div class="card shadow-custom border-0 mb-4">
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-search me-2 text-success"></i>SEO &amp; Custom FAQs (Optional)</h6>
                        <span class="badge bg-success-subtle text-success fw-semibold px-2.5 py-1">Search &amp; AEO</span>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Custom Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" maxlength="255" value="{{ old('meta_title') }}" placeholder="Leave blank to auto-generate (recommended <= 60 chars)">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Custom Meta Description</label>
                            <textarea name="meta_description" rows="2" class="form-control" maxlength="320" placeholder="Leave blank to auto-generate from short description (recommended <= 155 chars)">{{ old('meta_description') }}</textarea>
                        </div>
                        <div class="mb-2 d-flex justify-content-between align-items-center">
                            <label class="form-label fw-semibold mb-0">Skill-Specific FAQs (Overrides default boilerplate FAQs)</label>
                            <button type="button" class="btn btn-sm btn-outline-success" onclick="addSkillFaqRow()"><i class="bi bi-plus-lg me-1"></i>Add FAQ</button>
                        </div>
                        <div id="skill_faqs_container" class="d-flex flex-column gap-2"></div>
                        <script>
                            function addSkillFaqRow(q = '', a = '') {
                                const c = document.getElementById('skill_faqs_container');
                                if (!c) return;
                                const row = document.createElement('div');
                                row.className = 'border rounded-3 p-3 bg-light';
                                row.innerHTML = '<div class="d-flex justify-content-between align-items-center mb-2">'
                                    + '<span class="small fw-semibold text-muted">FAQ Item</span>'
                                    + '<button type="button" class="btn-close btn-sm" aria-label="Remove" onclick="this.closest(\'.border\').remove()"></button>'
                                    + '</div>'
                                    + '<input type="text" name="faq_questions[]" class="form-control form-control-sm mb-2" placeholder="Question (e.g., Does this preserve amber glass bottle labels?)" maxlength="500">'
                                    + '<textarea name="faq_answers[]" rows="2" class="form-control form-control-sm" placeholder="Direct, concise answer..." maxlength="2000"></textarea>';
                                row.querySelector('input').value = q;
                                row.querySelector('textarea').value = a;
                                c.appendChild(row);
                            }
                        </script>
                    </div>
                </div>

                <!-- Media Uploads Card -->
                <div class="card shadow-custom border-0 mb-4">
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-images me-2 text-primary"></i>Showcase Media & Example Slider</h6>
                        <span class="badge bg-primary-subtle text-primary fw-semibold px-2.5 py-1">Multi-Asset Carousel</span>
                    </div>
                    <div class="card-body p-4">
                        <div class="alert alert-light border small text-muted mb-4">
                            <i class="bi bi-info-circle-fill text-info me-1"></i> 
                            The skill card on <code>/skills</code>, quick-view modal, and detail page will display all uploaded media in an interactive slider with navigation arrows, dots, and natural aspect ratio preservation (portrait, square, and landscape).
                        </div>

                        <!-- 1. Cover Image -->
                        <div class="mb-4 pb-3 border-bottom">
                            <label class="form-label fw-semibold">Primary Cover Thumbnail <span class="text-danger">*</span></label>
                            <input type="file" name="cover_image" id="cover_image_input" class="form-control custom-file skill-file-input" accept="image/jpeg,image/png,image/webp" style="position: static !important; opacity: 1 !important; visibility: visible !important; display: block !important;" required>
                            <small class="text-muted d-block mt-1">Recommended: High-resolution JPG/PNG/WebP (Max 10 MB). This serves as the master thumbnail and primary slide.</small>
                            <div id="cover_preview_wrapper" class="mt-2 d-none">
                                <img id="cover_preview_img" src="" class="rounded border shadow-xs" style="max-height: 140px; max-width: 220px; object-fit: contain; background: #000;">
                            </div>
                        </div>

                        <!-- 2. Multiple Example Media Items (Images & Videos) -->
                        <div class="mb-4 pb-3 border-bottom">
                            <label class="form-label fw-semibold d-flex justify-content-between align-items-center">
                                <span>Example Media Gallery (Multiple Images & Videos)</span>
                                <span class="badge bg-secondary-subtle text-secondary small fw-normal">Images: JPG/PNG/WebP | Videos: MP4/WebM</span>
                            </label>
                            <div class="border border-2 border-dashed rounded-3 p-4 text-center bg-light mb-3" id="media_drop_zone" style="cursor: pointer;">
                                <i class="bi bi-cloud-arrow-up text-primary fs-2 d-block mb-1"></i>
                                <span class="fw-semibold text-dark d-block">Click or Drag & Drop multiple example files here</span>
                                <small class="text-muted">Upload sample packshots, angle variations, and video motion previews (Up to 35 MB each)</small>
                                <input type="file" name="example_media[]" id="example_media_input" class="d-none" accept="image/jpeg,image/png,image/webp,video/mp4,video/webm" multiple>
                            </div>

                            <!-- Live Upload Preview Container -->
                            <div id="media_preview_container" class="row g-3 d-none">
                                <!-- Previews injected via JS -->
                            </div>
                        </div>

                        <!-- 3. Direct Video Preview URL -->
                        <div class="mb-2">
                            <label class="form-label fw-semibold">External Video Preview URL (Optional)</label>
                            <input type="url" name="preview_video_url" class="form-control" value="{{ old('preview_video_url') }}" placeholder="https://cdn.example.com/videos/skill-preview.mp4">
                            <small class="text-muted">Direct MP4 or stream URL for animated output demos.</small>
                        </div>
                    </div>
                </div>

                <!-- Private ZIP Asset Vault Card -->
                <div class="card shadow-custom border-0 mb-4 border-start border-4 border-primary">
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-file-earmark-zip me-2 text-primary"></i>Skill Pack ZIP Archive</h6>
                        <span class="badge bg-primary-subtle text-primary">Protected Vault Asset</span>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold d-flex justify-content-between align-items-center">
                                <span>ZIP Archive File <span class="text-danger">*</span></span>
                                <span class="badge bg-secondary-subtle text-secondary small fw-normal">Format: .ZIP | Max 250 MB</span>
                            </label>

                            <div class="p-3 border rounded-3 bg-light zip-upload-box">
                                <input type="file" 
                                       name="zip_file" 
                                       id="zip_file_input" 
                                       class="form-control custom-file skill-file-input" 
                                       accept=".zip,application/zip,application/x-zip-compressed" 
                                       style="position: static !important; opacity: 1 !important; visibility: visible !important; display: block !important;" 
                                       required>
                                <div id="zip_file_selected_info" class="mt-2 d-none">
                                    <div class="alert alert-success py-2 px-3 mb-0 small d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-file-earmark-check-fill text-success fs-5"></i>
                                            <div>
                                                <strong id="zip_selected_name">filename.zip</strong>
                                                <span class="text-muted ms-2" id="zip_selected_size">(0 MB)</span>
                                            </div>
                                        </div>
                                        <span class="badge bg-success">Ready to upload</span>
                                    </div>
                                </div>
                            </div>

                            <small class="text-muted d-block mt-2">
                                <i class="bi bi-shield-lock me-1 text-success"></i> Stored in secure private vault.
                                Only subscribers with active <strong>Pro + Skills</strong> access will be able to download this file.
                            </small>
                        </div>

                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold">Pack Version <span class="text-danger">*</span></label>
                                <input type="text" name="version" class="form-control" value="{{ old('version', '1.0.0') }}" placeholder="1.0.0" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold">Display Sort Order</label>
                                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}" min="0">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Settings & Classifications -->
            <div class="col-lg-4">
                <div class="card shadow-custom border-0 mb-4 sticky-top" style="top: 20px;">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-sliders me-2 text-primary"></i>Classification & Publishing</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Skill Category Type <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                <option value="image" {{ old('category') == 'image' ? 'selected' : '' }}>Image Skill</option>
                                <option value="video" {{ old('category') == 'video' ? 'selected' : '' }}>Video Skill</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Thematic Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">-- Select Category --</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }} ({{ ucfirst($cat->type) }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Primary AI Platform <span class="text-danger">*</span></label>
                            <select name="ai_platform" class="form-select" required>
                                <option value="Claude AI" {{ old('ai_platform') == 'Claude AI' ? 'selected' : '' }}>Claude AI</option>
                                <option value="ChatGPT 4o" {{ old('ai_platform') == 'ChatGPT 4o' ? 'selected' : '' }}>ChatGPT 4o</option>
                                <option value="Midjourney v6" {{ old('ai_platform') == 'Midjourney v6' ? 'selected' : '' }}>Midjourney v6</option>
                                <option value="Flux.1" {{ old('ai_platform') == 'Flux.1' ? 'selected' : '' }}>Flux.1</option>
                                <option value="Runway Gen-3" {{ old('ai_platform') == 'Runway Gen-3' ? 'selected' : '' }}>Runway Gen-3</option>
                                <option value="Kling AI" {{ old('ai_platform') == 'Kling AI' ? 'selected' : '' }}>Kling AI</option>
                                <option value="Luma Dream Machine" {{ old('ai_platform') == 'Luma Dream Machine' ? 'selected' : '' }}>Luma Dream Machine</option>
                                <option value="Multi-Platform" {{ old('ai_platform') == 'Multi-Platform' ? 'selected' : '' }}>Multi-Platform Blueprint</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Platform Version / Model Spec</label>
                            <input type="text" name="platform_version" class="form-control" value="{{ old('platform_version') }}" placeholder="e.g. Claude 3.5 Sonnet / Midjourney v6.1">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tags (Comma-Separated)</label>
                            <input type="text" name="tags" class="form-control" value="{{ old('tags') }}" placeholder="Festive, Commercial, Packshot, Lighting, Indian Culture">
                            <small class="text-muted">Used for search and filter tags on `/skills`.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Publishing Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="published" {{ old('status', 'published') == 'published' ? 'selected' : '' }}>Published (Visible to all)</option>
                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft (Hidden)</option>
                                <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured" {{ old('is_featured') ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_featured">Feature on Skills Homepage</label>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-dark btn-lg">
                                <i class="bi bi-cloud-arrow-up me-1"></i> Save & Publish Skill
                            </button>
                            <a href="{{ route('admin.skills.index') }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('javascript')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Cover Image Preview
    const coverInput = document.getElementById('cover_image_input');
    const coverWrapper = document.getElementById('cover_preview_wrapper');
    const coverImg = document.getElementById('cover_preview_img');

    if (coverInput) {
        coverInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    coverImg.src = e.target.result;
                    coverWrapper.classList.remove('d-none');
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }

    // Example Media Drag & Drop and Preview
    const dropZone = document.getElementById('media_drop_zone');
    const mediaInput = document.getElementById('example_media_input');
    const previewContainer = document.getElementById('media_preview_container');

    if (dropZone && mediaInput) {
        dropZone.addEventListener('click', () => mediaInput.click());

        ['dragenter', 'dragover'].forEach(evt => {
            dropZone.addEventListener(evt, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.add('border-primary', 'bg-white');
            });
        });

        ['dragleave', 'drop'].forEach(evt => {
            dropZone.addEventListener(evt, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.remove('border-primary', 'bg-white');
            });
        });

        dropZone.addEventListener('drop', (e) => {
            if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                mediaInput.files = e.dataTransfer.files;
                renderMediaPreviews(e.dataTransfer.files);
            }
        });

        mediaInput.addEventListener('change', function () {
            if (this.files && this.files.length > 0) {
                renderMediaPreviews(this.files);
            }
        });
    }

    function renderMediaPreviews(files) {
        previewContainer.innerHTML = '';
        if (!files || files.length === 0) {
            previewContainer.classList.add('d-none');
            return;
        }

        previewContainer.classList.remove('d-none');

        Array.from(files).forEach((file, index) => {
            const isVideo = file.type.startsWith('video/');
            const col = document.createElement('div');
            col.className = 'col-6 col-md-4 col-lg-3';

            const card = document.createElement('div');
            card.className = 'card border h-100 shadow-xs position-relative overflow-hidden';

            let mediaPreviewHtml = '';
            if (isVideo) {
                const objectUrl = URL.createObjectURL(file);
                mediaPreviewHtml = `
                    <div style="height: 120px; background: #000; display: flex; align-items: center; justify-content: center; position: relative;">
                        <video src="${objectUrl}" style="max-height: 100%; max-width: 100%; object-fit: contain;"></video>
                        <span class="badge bg-danger position-absolute top-0 start-0 m-2"><i class="bi bi-camera-reels me-1"></i>Video</span>
                    </div>
                `;
            } else {
                const objectUrl = URL.createObjectURL(file);
                mediaPreviewHtml = `
                    <div style="height: 120px; background: #0b0f17; display: flex; align-items: center; justify-content: center; position: relative;">
                        <img src="${objectUrl}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                        <span class="badge bg-primary position-absolute top-0 start-0 m-2"><i class="bi bi-image me-1"></i>Image</span>
                    </div>
                `;
            }

            const sizeMb = (file.size / (1024 * 1024)).toFixed(1);
            card.innerHTML = `
                ${mediaPreviewHtml}
                <div class="card-body p-2">
                    <input type="text" name="example_media_titles[]" class="form-control form-control-sm mb-1" placeholder="Caption / Angle (Optional)" value="Example #${index + 1}">
                    <div class="d-flex justify-content-between align-items-center text-muted" style="font-size: 0.72rem;">
                        <span class="text-truncate" style="max-width: 110px;" title="${file.name}">${file.name}</span>
                        <span>${sizeMb} MB</span>
                    </div>
                </div>
            `;
            col.appendChild(card);
            previewContainer.appendChild(col);
        });
    }

    // Real-time ZIP selection feedback
    const zipInput = document.getElementById('zip_file_input');
    const zipSelectedInfo = document.getElementById('zip_file_selected_info');
    const zipSelectedName = document.getElementById('zip_selected_name');
    const zipSelectedSize = document.getElementById('zip_selected_size');

    if (zipInput) {
        zipInput.addEventListener('change', function () {
            if (this.files && this.files.length > 0) {
                const file = this.files[0];
                const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                zipSelectedName.textContent = file.name;
                zipSelectedSize.textContent = `(${sizeMb} MB)`;
                zipSelectedInfo.classList.remove('d-none');
            } else {
                zipSelectedInfo.classList.add('d-none');
            }
        });
    }
});
</script>
@endsection
