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
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h5 class="mb-0 fw-light">
        <a class="text-reset" href="{{ url('panel/admin') }}">{{ __('admin.dashboard') }}</a>
        <i class="bi-chevron-right me-1 fs-6"></i>
        <a class="text-reset" href="{{ route('admin.skills.index') }}">AI Skills Library</a>
        <i class="bi-chevron-right me-1 fs-6"></i>
        <span class="text-muted">Edit Skill: {{ $skill->title }}</span>
    </h5>
    <div class="d-flex gap-2 flex-shrink-0">
        <a href="{{ route('admin.skills.edit.json', $skill->id) }}" class="btn btn-sm btn-outline-dark">
            <i class="bi bi-filetype-json me-1"></i> Edit via JSON
        </a>
        <a href="{{ route('admin.skills.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Library
        </a>
    </div>
</div>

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

    <form method="post" action="{{ route('admin.skills.update', $skill->id) }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <!-- Left Column: Core Content -->
            <div class="col-lg-8">
                <div class="card shadow-custom border-0 mb-4">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-info-circle me-2 text-primary"></i>Skill Information</h6>
                        <a href="{{ url('skills/' . $skill->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Preview Live
                        </a>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Skill Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $skill->title) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">URL Slug</label>
                            <input type="text" name="slug" class="form-control" value="{{ old('slug', $skill->slug) }}">
                            <small class="text-muted">Public URL: <code>{{ url('skills') }}/{{ $skill->slug }}</code></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Short Excerpt / Card Description <span class="text-danger">*</span></label>
                            <textarea name="short_description" rows="2" class="form-control" required>{{ old('short_description', $skill->short_description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Skill Description & Art Direction Blueprint <span class="text-danger">*</span></label>
                            <textarea name="description" rows="8" class="form-control" required>{{ old('description', $skill->description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Usage & Setup Instructions</label>
                            <textarea name="usage_instructions" rows="6" class="form-control">{{ old('usage_instructions', $skill->usage_instructions) }}</textarea>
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
                            <input type="text" name="meta_title" class="form-control" maxlength="255" value="{{ old('meta_title', $skill->meta_title) }}" placeholder="Leave blank to auto-generate (recommended <= 60 chars)">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Custom Meta Description</label>
                            <textarea name="meta_description" rows="2" class="form-control" maxlength="320" placeholder="Leave blank to auto-generate from short description (recommended <= 155 chars)">{{ old('meta_description', $skill->meta_description) }}</textarea>
                        </div>
                        <div class="mb-2 d-flex justify-content-between align-items-center">
                            <label class="form-label fw-semibold mb-0">Skill-Specific FAQs (Overrides default boilerplate FAQs)</label>
                            <button type="button" class="btn btn-sm btn-outline-success" onclick="addSkillFaqRow()"><i class="bi bi-plus-lg me-1"></i>Add FAQ</button>
                        </div>
                        <div id="skill_faqs_container" class="d-flex flex-column gap-2">
                            @php
                                $existingFaqs = is_array($skill->faqs) ? $skill->faqs : [];
                            @endphp
                            @foreach ($existingFaqs as $faqItem)
                                <div class="border rounded-3 p-3 bg-light">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="small fw-semibold text-muted">FAQ Item</span>
                                        <button type="button" class="btn-close btn-sm" aria-label="Remove" onclick="this.closest('.border').remove()"></button>
                                    </div>
                                    <input type="text" name="faq_questions[]" class="form-control form-control-sm mb-2" value="{{ $faqItem['question'] ?? '' }}" placeholder="Question" maxlength="500">
                                    <textarea name="faq_answers[]" rows="2" class="form-control form-control-sm" placeholder="Direct, concise answer..." maxlength="2000">{{ $faqItem['answer'] ?? '' }}</textarea>
                                </div>
                            @endforeach
                        </div>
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
                        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-images me-2 text-primary"></i>Showcase Media Gallery ({{ $skill->media->count() }} Assets)</h6>
                        <span class="badge bg-primary-subtle text-primary fw-semibold px-2.5 py-1">Multi-Asset Carousel</span>
                    </div>
                    <div class="card-body p-4">
                        <div class="alert alert-light border small text-muted mb-4">
                            <i class="bi bi-info-circle-fill text-info me-1"></i> 
                            All media items below appear sequentially in the interactive slider on <code>/skills</code> cards, quick-view modal, and the skill detail page. Portrait, square, and landscape aspect ratios are displayed naturally without forced cropping.
                        </div>

                        <!-- 1. Master Cover Image -->
                        <div class="mb-4 pb-3 border-bottom">
                            <label class="form-label fw-semibold">Master Cover Image</label>
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded border p-1 bg-dark text-center" style="width: 140px; height: 95px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                    <img src="{{ $skill->cover_image_url }}" alt="Cover" class="img-fluid" style="max-height: 100%; object-fit: contain;">
                                </div>
                                <div class="flex-grow-1">
                                    <label class="form-label small fw-semibold text-muted mb-1">Replace Cover Image</label>
                                    <input type="file" name="cover_image" class="form-control custom-file skill-file-input" accept="image/jpeg,image/png,image/webp" style="position: static !important; opacity: 1 !important; visibility: visible !important; display: block !important;">
                                    <small class="text-muted d-block mt-1">Recommended: High-resolution JPG/PNG/WebP (Max 10 MB).</small>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Existing Media Items -->
                        <div class="mb-4 pb-3 border-bottom">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <label class="form-label fw-semibold mb-0">Active Gallery Items ({{ $skill->media->count() }})</label>
                                <span class="small text-muted">Use order numbers or up/down arrows to reorder items</span>
                            </div>

                            @if ($skill->media->count() > 0)
                                <div class="row g-3" id="existing_media_grid">
                                    @foreach ($skill->media as $m)
                                        @php
                                            $isVid = $m->is_video;
                                            $thumb = $m->thumbnail_url ?: $m->url;
                                        @endphp
                                        <div class="col-md-6 col-lg-4 media-item-card" id="media_card_{{ $m->id }}">
                                            <div class="card border rounded-3 h-100 shadow-xs position-relative overflow-hidden bg-body">
                                                <!-- Media Thumbnail Container -->
                                                <div class="position-relative bg-dark d-flex align-items-center justify-content-center" style="height: 140px; overflow: hidden;">
                                                    @if ($isVid)
                                                        <video src="{{ $m->url }}#t=0.001" @if($m->has_image_thumbnail) poster="{{ $m->thumbnail_url }}" @endif preload="metadata" style="max-height: 100%; max-width: 100%; object-fit: contain;"></video>
                                                        <span class="badge bg-danger position-absolute top-0 start-0 m-2 shadow-sm">
                                                            <i class="bi bi-camera-reels me-1"></i> Video
                                                        </span>
                                                    @else
                                                        <img src="{{ $thumb }}" alt="{{ $m->title }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                                        <span class="badge bg-primary position-absolute top-0 start-0 m-2 shadow-sm">
                                                            <i class="bi bi-image me-1"></i> Image
                                                        </span>
                                                    @endif

                                                    @if ($m->width && $m->height)
                                                        <span class="badge bg-dark bg-opacity-75 text-white position-absolute top-0 end-0 m-2 small font-monospace">
                                                            {{ $m->width }}×{{ $m->height }}
                                                        </span>
                                                    @endif
                                                </div>

                                                <!-- Meta Controls -->
                                                <div class="card-body p-3">
                                                    <div class="mb-2">
                                                        <label class="form-label small text-muted mb-1">Caption / View Angle</label>
                                                        <input type="text" name="existing_media_titles[{{ $m->id }}]" value="{{ old('existing_media_titles.' . $m->id, $m->title) }}" class="form-control form-control-sm" placeholder="e.g. Master Angle, Detail Zoom">
                                                    </div>

                                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                                        <div class="d-flex align-items-center gap-1.5">
                                                            <span class="small text-muted">Order:</span>
                                                            <input type="number" name="existing_media_orders[{{ $m->id }}]" value="{{ old('existing_media_orders.' . $m->id, $m->sort_order) }}" class="form-control form-control-sm media-order-input" style="width: 60px;" min="0">
                                                            <div class="btn-group-vertical btn-group-sm">
                                                                <button type="button" class="btn btn-outline-secondary py-0 px-1 btn-order-up" title="Move earlier in slider"><i class="bi bi-chevron-up"></i></button>
                                                                <button type="button" class="btn btn-outline-secondary py-0 px-1 btn-order-down" title="Move later in slider"><i class="bi bi-chevron-down"></i></button>
                                                            </div>
                                                        </div>

                                                        <button type="button" 
                                                                class="btn btn-sm btn-outline-danger instant-media-delete-btn" 
                                                                data-url="{{ route('admin.skills.media.delete', [$skill->id, $m->id]) }}" 
                                                                data-id="{{ $m->id }}"
                                                                title="Delete this media asset permanently">
                                                            <i class="bi bi-trash3"></i>
                                                        </button>
                                                    </div>

                                                    <!-- Checkbox to mark removal upon form submit -->
                                                    <div class="form-check small">
                                                        <input class="form-check-input" type="checkbox" name="remove_media_ids[]" value="{{ $m->id }}" id="chk_del_{{ $m->id }}">
                                                        <label class="form-check-label text-muted" for="chk_del_{{ $m->id }}">
                                                            Mark for removal on Save
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-secondary text-center py-4 mb-3">
                                    <i class="bi bi-collection fs-3 d-block mb-2 text-muted"></i>
                                    <p class="mb-0">No example media items in this skill yet. Upload new images or videos below.</p>
                                </div>
                            @endif
                        </div>

                        <!-- 3. Upload Additional Example Media (Images & Videos) -->
                        <div class="mb-4 pb-3 border-bottom">
                            <label class="form-label fw-semibold d-flex justify-content-between align-items-center">
                                <span>Add New Example Media (Images & Videos)</span>
                                <span class="badge bg-secondary-subtle text-secondary small fw-normal">Images: JPG/PNG/WebP | Videos: MP4/WebM</span>
                            </label>
                            <div class="border border-2 border-dashed rounded-3 p-4 text-center bg-light mb-3" id="edit_media_drop_zone" style="cursor: pointer;">
                                <i class="bi bi-cloud-arrow-up text-primary fs-2 d-block mb-1"></i>
                                <span class="fw-semibold text-dark d-block">Click or Drag & Drop multiple new files to add</span>
                                <small class="text-muted">Upload high-res example renders and animated video demos (Up to 35 MB each)</small>
                                <input type="file" name="example_media[]" id="edit_example_media_input" class="d-none" accept="image/jpeg,image/png,image/webp,video/mp4,video/webm" multiple>
                            </div>

                            <!-- Live Upload Preview Container -->
                            <div id="edit_media_preview_container" class="row g-3 d-none">
                                <!-- Previews injected via JS -->
                            </div>
                        </div>

                        <!-- 4. Video Preview URL -->
                        <div class="mb-2">
                            <label class="form-label fw-semibold">External Video Preview URL (Optional)</label>
                            <input type="url" name="preview_video_url" class="form-control" value="{{ old('preview_video_url', $skill->preview_video_url) }}" placeholder="https://cdn.example.com/videos/skill-preview.mp4">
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
                        <!-- Current Vault File Status -->
                        <div class="alert alert-info py-2.5 px-3 small mb-3 d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-file-earmark-zip-fill text-primary fs-5"></i>
                                <div>
                                    <span class="text-muted">Current Vault Archive:</span>
                                    <strong class="d-block text-dark">{{ $skill->zip_file_name ?: 'No file uploaded' }}</strong>
                                </div>
                            </div>
                            <span class="badge bg-primary">{{ $skill->formatted_file_size }}</span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold d-flex justify-content-between align-items-center">
                                <span>Replace ZIP Archive File (Optional)</span>
                                <span class="badge bg-secondary-subtle text-secondary small fw-normal">Leave empty to keep existing ZIP</span>
                            </label>

                            <!-- Modern File Input Box -->
                            <div class="p-3 border rounded-3 bg-light zip-upload-box">
                                <input type="file" 
                                       name="zip_file" 
                                       id="edit_zip_file_input" 
                                       class="form-control custom-file skill-file-input" 
                                       accept=".zip,application/zip,application/x-zip-compressed" 
                                       style="position: static !important; opacity: 1 !important; visibility: visible !important; display: block !important;">
                                <div id="edit_zip_file_selected_info" class="mt-2 d-none">
                                    <div class="alert alert-warning py-2 px-3 mb-0 small d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-arrow-repeat text-warning fs-5"></i>
                                            <div>
                                                <span>Will replace current file with:</span>
                                                <strong id="edit_zip_selected_name" class="d-block">new_filename.zip</strong>
                                                <span class="text-muted" id="edit_zip_selected_size">(0 MB)</span>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" id="clear_edit_zip_btn">Cancel Selection</button>
                                    </div>
                                </div>
                            </div>

                            <small class="text-muted d-block mt-2">
                                Max allowed size: <strong>250 MB</strong>. Uploading a new ZIP will securely replace the old asset file.
                            </small>
                        </div>

                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold">Pack Version <span class="text-danger">*</span></label>
                                <input type="text" name="version" class="form-control" value="{{ old('version', $skill->version) }}" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold">Display Sort Order</label>
                                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $skill->sort_order) }}" min="0">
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
                                <option value="image" {{ old('category', $skill->category) == 'image' ? 'selected' : '' }}>Image Skill</option>
                                <option value="video" {{ old('category', $skill->category) == 'video' ? 'selected' : '' }}>Video Skill</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Thematic Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">-- Select Category --</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $skill->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }} ({{ ucfirst($cat->type) }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Primary AI Platform <span class="text-danger">*</span></label>
                            <select name="ai_platform" class="form-select" required>
                                <option value="Claude AI" {{ old('ai_platform', $skill->ai_platform) == 'Claude AI' ? 'selected' : '' }}>Claude AI</option>
                                <option value="ChatGPT 4o" {{ old('ai_platform', $skill->ai_platform) == 'ChatGPT 4o' ? 'selected' : '' }}>ChatGPT 4o</option>
                                <option value="Midjourney v6" {{ old('ai_platform', $skill->ai_platform) == 'Midjourney v6' ? 'selected' : '' }}>Midjourney v6</option>
                                <option value="Flux.1" {{ old('ai_platform', $skill->ai_platform) == 'Flux.1' ? 'selected' : '' }}>Flux.1</option>
                                <option value="Runway Gen-3" {{ old('ai_platform', $skill->ai_platform) == 'Runway Gen-3' ? 'selected' : '' }}>Runway Gen-3</option>
                                <option value="Kling AI" {{ old('ai_platform', $skill->ai_platform) == 'Kling AI' ? 'selected' : '' }}>Kling AI</option>
                                <option value="Luma Dream Machine" {{ old('ai_platform', $skill->ai_platform) == 'Luma Dream Machine' ? 'selected' : '' }}>Luma Dream Machine</option>
                                <option value="Multi-Platform" {{ old('ai_platform', $skill->ai_platform) == 'Multi-Platform' ? 'selected' : '' }}>Multi-Platform Blueprint</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Platform Version / Model Spec</label>
                            <input type="text" name="platform_version" class="form-control" value="{{ old('platform_version', $skill->platform_version) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tags (Comma-Separated)</label>
                            <input type="text" name="tags" class="form-control" value="{{ old('tags', $skill->tags) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Publishing Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="published" {{ old('status', $skill->status) == 'published' ? 'selected' : '' }}>Published (Visible to all)</option>
                                <option value="draft" {{ old('status', $skill->status) == 'draft' ? 'selected' : '' }}>Draft (Hidden)</option>
                                <option value="archived" {{ old('status', $skill->status) == 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured" {{ old('is_featured', $skill->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_featured">Feature on Skills Homepage</label>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-dark btn-lg">
                                <i class="bi bi-check2-circle me-1"></i> Update Skill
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
    // 1. Instant AJAX Media Deletion
    const csrfToken = document.querySelector('input[name="_token"]').value;

    document.querySelectorAll('.instant-media-delete-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const url = this.getAttribute('data-url');
            const mediaId = this.getAttribute('data-id');
            const card = document.getElementById('media_card_' + mediaId);

            if (!confirm('Are you sure you want to permanently delete this example media asset?')) {
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span>';

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (card) {
                        card.style.transition = 'all 0.3s ease';
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.8)';
                        setTimeout(() => card.remove(), 300);
                    }
                } else {
                    alert('Error: ' + (data.message || 'Could not delete media'));
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-trash3"></i>';
                }
            })
            .catch(err => {
                console.error(err);
                alert('Request failed. Please try again or mark for removal on save.');
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-trash3"></i>';
            });
        });
    });

    // 2. Up / Down Order Buttons
    document.querySelectorAll('.btn-order-up').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.closest('.media-item-card').querySelector('.media-order-input');
            if (input) {
                let val = parseInt(input.value) || 0;
                if (val > 0) {
                    input.value = val - 1;
                }
            }
        });
    });

    document.querySelectorAll('.btn-order-down').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.closest('.media-item-card').querySelector('.media-order-input');
            if (input) {
                let val = parseInt(input.value) || 0;
                input.value = val + 1;
            }
        });
    });

    // 3. Edit Page New Media Drag & Drop and Preview
    const editDropZone = document.getElementById('edit_media_drop_zone');
    const editMediaInput = document.getElementById('edit_example_media_input');
    const editPreviewContainer = document.getElementById('edit_media_preview_container');

    if (editDropZone && editMediaInput) {
        editDropZone.addEventListener('click', () => editMediaInput.click());

        ['dragenter', 'dragover'].forEach(evt => {
            editDropZone.addEventListener(evt, (e) => {
                e.preventDefault();
                e.stopPropagation();
                editDropZone.classList.add('border-primary', 'bg-white');
            });
        });

        ['dragleave', 'drop'].forEach(evt => {
            editDropZone.addEventListener(evt, (e) => {
                e.preventDefault();
                e.stopPropagation();
                editDropZone.classList.remove('border-primary', 'bg-white');
            });
        });

        editDropZone.addEventListener('drop', (e) => {
            if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                editMediaInput.files = e.dataTransfer.files;
                renderEditMediaPreviews(e.dataTransfer.files);
            }
        });

        editMediaInput.addEventListener('change', function () {
            if (this.files && this.files.length > 0) {
                renderEditMediaPreviews(this.files);
            }
        });
    }

    function renderEditMediaPreviews(files) {
        editPreviewContainer.innerHTML = '';
        if (!files || files.length === 0) {
            editPreviewContainer.classList.add('d-none');
            return;
        }

        editPreviewContainer.classList.remove('d-none');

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
                    <input type="text" name="example_media_titles[]" class="form-control form-control-sm mb-1" placeholder="Caption / Angle (Optional)" value="New Example #${index + 1}">
                    <div class="d-flex justify-content-between align-items-center text-muted" style="font-size: 0.72rem;">
                        <span class="text-truncate" style="max-width: 110px;" title="${file.name}">${file.name}</span>
                        <span>${sizeMb} MB</span>
                    </div>
                </div>
            `;
            col.appendChild(card);
            editPreviewContainer.appendChild(col);
        });
    }

    // Real-time ZIP replacement selection feedback
    const editZipInput = document.getElementById('edit_zip_file_input');
    const editZipSelectedInfo = document.getElementById('edit_zip_file_selected_info');
    const editZipSelectedName = document.getElementById('edit_zip_selected_name');
    const editZipSelectedSize = document.getElementById('edit_zip_selected_size');
    const clearEditZipBtn = document.getElementById('clear_edit_zip_btn');

    if (editZipInput) {
        editZipInput.addEventListener('change', function () {
            if (this.files && this.files.length > 0) {
                const file = this.files[0];
                const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                editZipSelectedName.textContent = file.name;
                editZipSelectedSize.textContent = `(${sizeMb} MB)`;
                editZipSelectedInfo.classList.remove('d-none');
            } else {
                editZipSelectedInfo.classList.add('d-none');
            }
        });
    }

    if (clearEditZipBtn && editZipInput) {
        clearEditZipBtn.addEventListener('click', function () {
            editZipInput.value = '';
            editZipSelectedInfo.classList.add('d-none');
        });
    }
});
</script>
@endsection
