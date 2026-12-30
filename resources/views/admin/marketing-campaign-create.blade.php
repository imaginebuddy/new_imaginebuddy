@extends('admin.layout')

@section('content')
<style>
.preset-btn {
    background-color: #ffffff !important;
    border: 1px solid #cbd5e1 !important;
    color: #1e293b !important;
    font-weight: 500;
    transition: all 0.2s ease;
}
.preset-btn:hover {
    background-color: #111827 !important;
    color: #ffffff !important;
    border-color: #111827 !important;
}
.preset-btn:hover i {
    color: #ffffff !important;
}
.preset-btn.active {
    background-color: #111827 !important;
    color: #ffffff !important;
    border-color: #111827 !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}
.preset-btn.active i {
    color: #00d690 !important;
}
</style>

<h5 class="mb-4 fw-light">
    <a class="text-reset" href="{{ url('panel/admin') }}">{{ __('admin.dashboard') }}</a>
    <i class="bi-chevron-right me-1 fs-6"></i>
    <a class="text-reset" href="{{ url('panel/admin/email-marketing/campaigns') }}">Campaigns</a>
    <i class="bi-chevron-right me-1 fs-6"></i>
    <span class="text-muted">{{ isset($campaign) ? 'Edit & Resume Broadcast' : 'Create Broadcast Campaign' }}</span>

    <a href="{{ url('panel/admin/email-marketing/campaigns') }}" class="btn btn-sm btn-outline-dark float-lg-end mt-1 mt-lg-0 ms-2">
        <i class="bi-arrow-left me-1"></i> Back to Campaigns
    </a>
    <button type="button" class="btn btn-sm btn-outline-primary float-lg-end mt-1 mt-lg-0" data-bs-toggle="collapse" data-bs-target="#composerGuide" aria-expanded="false" aria-controls="composerGuide">
        <i class="bi-book-half me-1"></i> Composer Guide &amp; Tags
    </button>
</h5>

<div class="content">
    @if (session('error_message'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error_message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @include('errors.errors-forms')

    @php
        $isLocked = isset($campaign) && in_array($campaign->status, ['sent', 'sending'], true);
        $activePreset = old('template_preset', $campaign->template_preset ?? 'prompts_showcase');
    @endphp

    @if($isLocked)
        <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4" role="alert">
            <div>
                <i class="bi bi-lock-fill me-1"></i>
                <strong>Read-Only Mode:</strong> This campaign is <strong>{{ strtoupper($campaign->status) }}</strong>. To protect historical analytics and prevent duplicate sends, it cannot be edited or re-sent.
            </div>
            <form method="POST" action="{{ url('panel/admin/email-marketing/campaigns/' . $campaign->id . '/clone') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-dark">
                    <i class="bi bi-copy me-1"></i> Clone to New Draft
                </button>
            </form>
        </div>
    @endif

    <!-- Collapsible Composer Quick Guide (Feature 9) -->
    <div class="collapse mb-4" id="composerGuide">
        <div class="card shadow-custom border-0 bg-body-tertiary">
            <div class="card-body p-3 p-lg-4">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                    <h6 class="fw-bold mb-0 text-body">
                        <i class="bi-palette text-primary me-2"></i> Visual Composer Guide &amp; Dynamic Tags Reference (Feature 9)
                    </h6>
                    <button type="button" class="btn btn-sm btn-light border" data-bs-toggle="collapse" data-bs-target="#composerGuide">
                        <i class="bi-x-lg"></i>
                    </button>
                </div>
                <div class="row g-3 small">
                    <div class="col-md-4">
                        <div class="p-3 bg-body rounded border h-100">
                            <strong class="text-primary d-block mb-1"><i class="bi-magic me-1"></i> 1-Click Template Presets</strong>
                            <p class="text-muted mb-0">Clicking any preset button instantly replaces the subject line and loads a studio-tested responsive HTML layout optimized for high deliverability.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-body rounded border h-100">
                            <strong class="text-primary d-block mb-1"><i class="bi-braces me-1"></i> Personalization Tags</strong>
                            <ul class="text-muted mb-0 ps-3">
                                <li><code>{name}</code> &rarr; Customer's first name (fallback: "Friend").</li>
                                <li><code>{email}</code> &rarr; Customer's email address.</li>
                                <li><code>{vaultUrl}</code> &rarr; Direct link to 50+ Prompts Vault.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-body rounded border h-100">
                            <strong class="text-primary d-block mb-1"><i class="bi-phone me-1"></i> Device Preview &amp; Test Sending</strong>
                            <p class="text-muted mb-0">Toggle Desktop (600px) and Mobile (375px) in the live preview pane. Always use the <strong>"Send Test"</strong> box to inspect email rendering in your own inbox before broadcasting.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 1-Click Preset Template Pickers -->
    <div class="card shadow-custom border-0 mb-4 p-3 bg-light">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
            <span class="fw-bold small text-uppercase text-muted">
                <i class="bi-magic me-1 text-primary"></i> 1-Click Email Template Presets:
            </span>
            <small class="text-muted">Click any preset to instantly populate subject &amp; responsive layout</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @foreach($presets as $key => $preset)
            <button type="button" class="btn btn-sm preset-btn @if($activePreset === $key) active @endif" data-preset="{{ $key }}">
                <i class="bi-file-earmark-text me-1"></i> {{ $preset['name'] }}
            </button>
            @endforeach
        </div>
    </div>

    <form method="POST" action="{{ isset($campaign) ? url('panel/admin/email-marketing/campaigns/' . $campaign->id . '/update') : url('panel/admin/email-marketing/campaigns') }}" id="campaignForm">
        @csrf
        <input type="hidden" name="template_preset" id="templatePresetInput" value="{{ old('template_preset', $campaign->template_preset ?? 'prompts_showcase') }}">

        <div class="row g-4">
            <!-- Left Column: Settings, Content & CKEditor -->
            <div class="col-lg-7">
                <div class="card shadow-custom border-0 p-4 mb-4">
                    <h6 class="fw-bold mb-3"><i class="bi-pencil-square me-1"></i> Campaign Details</h6>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Internal Campaign Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="campaignName" class="form-control" placeholder="e.g. October 2026 Commercial Photoshoot Drop" value="{{ old('name', $campaign->name ?? '') }}" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Email Subject Line <span class="text-danger">*</span></label>
                            <input type="text" name="subject" id="campaignSubject" class="form-control" placeholder="Subject shown in recipient's inbox" value="{{ old('subject', $campaign->subject ?? '') }}" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Preview / Pre-Header Snippet</label>
                            <input type="text" name="preview_text" id="campaignPreview" class="form-control" placeholder="Secondary snippet text in inbox" value="{{ old('preview_text', $campaign->preview_text ?? '') }}">
                        </div>
                    </div>

                    <!-- Target Segment Selection & Live Counter -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Target Audience Segment <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <select name="target_segment" id="targetSegmentSelect" class="form-select">
                                @php $currentSegment = old('target_segment', $campaign->target_segment ?? 'all_verified'); @endphp
                                <option value="all_verified" {{ $currentSegment === 'all_verified' ? 'selected' : '' }}>All Deliverable Audience (Google OAuth + Double Opt-In)</option>
                                <option value="google_users" {{ $currentSegment === 'google_users' ? 'selected' : '' }}>Google OAuth Opted-In Users Only</option>
                                <option value="newsletter_subscribers" {{ $currentSegment === 'newsletter_subscribers' ? 'selected' : '' }}>Double Opt-In Newsletter Subscribers Only</option>
                                <option value="paying_subscribers" {{ $currentSegment === 'paying_subscribers' ? 'selected' : '' }}>Active Paid Subscribers Only</option>
                                <option value="free_users" {{ $currentSegment === 'free_users' ? 'selected' : '' }}>Free Users (Upgrade Candidates)</option>
                                <option value="recent_signups_7d" {{ $currentSegment === 'recent_signups_7d' ? 'selected' : '' }}>Recent Signups (Last 7 Days)</option>
                                <option value="inactive_30d" {{ $currentSegment === 'inactive_30d' ? 'selected' : '' }}>Inactive Users (30+ Days)</option>
                                <option value="churned_subscribers" {{ $currentSegment === 'churned_subscribers' ? 'selected' : '' }}>Churned / Expired Subscribers</option>
                                <option value="test_list" {{ $currentSegment === 'test_list' ? 'selected' : '' }}>Admin Test Email Only</option>
                            </select>
                            <button class="btn btn-outline-secondary" type="button" id="previewSegmentBtn" title="Inspect Segment Recipients">
                                <i class="bi-people me-1"></i> Preview Segment (<span id="segmentCountBadge">{{ number_format($totalAudience) }}</span>)
                            </button>
                        </div>
                        <small class="text-muted mt-1 d-block">
                            <i class="bi-shield-check text-success me-1"></i> All suppressed, bounced, and unsubscribed emails are automatically excluded.
                        </small>
                    </div>

                    <!-- Personalization Tags Pill Bar -->
                    <div class="mb-2">
                        <label class="form-label fw-semibold mb-1">Email Body Content <span class="text-danger">*</span></label>
                        <div class="d-flex align-items-center flex-wrap gap-1 mb-2">
                            <span class="small text-muted me-1">Insert Dynamic Tag:</span>
                            <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2 tag-btn" data-tag="{name}">{name}</button>
                            <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2 tag-btn" data-tag="{email}">{email}</button>
                            <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2 tag-btn" data-tag="{vaultUrl}">{vaultUrl}</button>
                            <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2 tag-btn" data-tag="{unsubscribe_url}">{unsubscribe_url}</button>
                            @if(!$isLocked)
                            <button type="button" class="btn btn-xs btn-dark py-0 px-2 ms-auto" id="openTrendingPromptsBtn">
                                <i class="bi-stars me-1 text-warning"></i> Insert Trending Prompt
                            </button>
                            @endif
                        </div>
                        <!-- CKEditor Textarea -->
                        <textarea name="content" id="campaignContent" class="form-control" rows="14">{{ old('content', $campaign->content ?? $presets['prompts_showcase']['html']) }}</textarea>
                    </div>

                    <!-- Tracking Options -->
                    <div class="row g-2 p-2 bg-light rounded border mb-3">
                        <div class="col-6">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="track_opens" id="trackOpensCheck" value="1" {{ old('track_opens', $campaign->track_opens ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label small fw-semibold" for="trackOpensCheck">
                                    <i class="bi-envelope-open me-1 text-primary"></i> Track Email Opens
                                </label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="track_clicks" id="trackClicksCheck" value="1" {{ old('track_clicks', $campaign->track_clicks ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label small fw-semibold" for="trackClicksCheck">
                                    <i class="bi-cursor me-1 text-primary"></i> Track Link Clicks
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Schedule Send Option -->
                    @if(!$isLocked)
                    <div class="p-3 bg-light rounded border mb-3">
                        <label for="scheduledAtInput" class="form-label small fw-semibold mb-1">
                            <i class="bi-calendar-event text-primary me-1"></i> Schedule Delivery (Optional — Leave blank to send now or save as draft)
                        </label>
                        <div class="row g-2 align-items-center">
                            <div class="col-sm-7">
                                <input type="datetime-local" name="scheduled_at" id="scheduledAtInput" class="form-control form-control-sm" value="{{ old('scheduled_at', isset($campaign) && $campaign->scheduled_at ? $campaign->scheduled_at->format('Y-m-d\TH:i') : '') }}" min="{{ now()->format('Y-m-d\TH:i') }}">
                            </div>
                            <div class="col-sm-5">
                                <button type="submit" name="action" value="schedule" class="btn btn-sm btn-info text-dark fw-semibold w-100" id="scheduleBtn">
                                    <i class="bi-clock me-1"></i> Schedule Campaign
                                </button>
                            </div>
                        </div>
                        <small class="text-muted d-block mt-1">Server timezone: {{ config('app.schedule_timezone', config('app.timezone', 'Asia/Kolkata')) }}</small>
                    </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-3">
                        @if($isLocked)
                            <a href="{{ url('panel/admin/email-marketing/campaigns') }}" class="btn btn-outline-secondary">
                                <i class="bi-arrow-left me-1"></i> Back to Campaigns
                            </a>
                            <span class="text-muted small"><i class="bi-lock me-1"></i> Locked ({{ ucfirst($campaign->status) }})</span>
                        @else
                            <button type="submit" name="action" value="save_draft" class="btn btn-outline-secondary">
                                <i class="bi-save me-1"></i> {{ isset($campaign) ? 'Update Draft' : 'Save Draft' }}
                            </button>
                            <button type="submit" name="action" value="send_now" class="btn btn-success fw-bold px-4" id="sendNowBtn">
                                <i class="bi-send-fill me-1"></i> Send Campaign Now
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Live Device Preview & Instant Test Sender -->
            <div class="col-lg-5">
                <!-- Device Preview Container -->
                <div class="card shadow-custom border-0 p-3 mb-4 sticky-top" style="top: 20px;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="fw-bold mb-0"><i class="bi-eye me-1"></i> Live Email Preview</h6>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-dark active" id="previewDesktopBtn">
                                <i class="bi-display me-1"></i> Desktop
                            </button>
                            <button type="button" class="btn btn-outline-dark" id="previewMobileBtn">
                                <i class="bi-phone me-1"></i> Mobile
                            </button>
                        </div>
                    </div>

                    <!-- Preview Frame Wrapper (Master Light-Mode Layout) -->
                    <div class="p-2 text-center rounded border" style="min-height: 460px; overflow-y: auto; background-color: #f1f5f9;">
                        <div id="previewFrameContainer" style="width: 100%; max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05); text-align: left; transition: all 0.25s ease; overflow: hidden;">
                            
                            <!-- Header / Logo -->
                            <div class="p-3 text-center border-bottom" style="background-color: #ffffff; border-bottom: 1px solid #f1f5f9;">
                                <a href="{{ url('/') }}" target="_blank" style="text-decoration: none; display: inline-block;">
                                    @if(!empty($settings->email_logo))
                                        <img src="{{ url($settings->email_logo) }}" alt="{{ $settings->title ?? 'Imagine Buddy' }}" style="max-height: 38px; width: auto; max-width: 200px; display: block; margin: 0 auto;">
                                    @elseif(!empty($settings->logo))
                                        <img src="{{ url('public/img', $settings->logo) }}" alt="{{ $settings->title ?? 'Imagine Buddy' }}" style="max-height: 38px; width: auto; max-width: 200px; display: block; margin: 0 auto;">
                                    @else
                                        <span style="font-size: 20px; font-weight: 800; color: #0f172a; letter-spacing: -0.5px;">
                                            {{ $settings->title ?? 'Imagine Buddy' }}
                                        </span>
                                    @endif
                                </a>
                            </div>

                            <!-- Subject & Sender Meta Bar -->
                            <div class="px-3 py-2 border-bottom" style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                <div class="fw-bold text-truncate mb-0" id="previewSubjectText" style="color: #0f172a; font-size: 13.5px;">{{ old('subject', $campaign->subject ?? '🔥 3 New AI Product Photoshoot Prompts Ready to Copy') }}</div>
                                <div class="text-muted" style="font-size: 11px;">
                                    From: <strong>{{ $settings->email_sender_name_updates ?: (($settings->title ?? 'Imagine Buddy') . ' Updates') }}</strong> &lt;{{ $settings->email_sender_address_updates ?: 'hello@updates.imaginebuddy.com' }}&gt;
                                </div>
                            </div>

                            <!-- Body Content Area -->
                            <div class="p-4" id="previewBodyContent" style="font-size: 14.5px; line-height: 1.6; color: #334155; background-color: #ffffff; min-height: 220px;">
                                {!! old('content', $campaign->content ?? $presets['prompts_showcase']['html']) !!}
                            </div>

                            <!-- Footer Area with Unsubscribe Notice -->
                            <div class="p-3 text-center border-top" style="font-size: 11.5px; line-height: 1.5; color: #64748b; background-color: #f8fafc; border-top: 1px solid #e2e8f0;">
                                <p style="margin: 0 0 4px 0;">&copy; {{ date('Y') }} {{ $settings->title ?? 'Imagine Buddy' }}. All rights reserved.</p>
                                <p style="margin: 0 0 4px 0; font-size: 11px;">
                                    <a href="#" class="text-decoration-underline" style="color: #64748b;">Unsubscribe instantly</a> &bull;
                                    <a href="{{ url('page/terms-and-conditions') }}" target="_blank" style="color: #94a3b8;">Terms</a> &bull;
                                    <a href="{{ url('page/privacy') }}" target="_blank" style="color: #94a3b8;">Privacy</a>
                                </p>
                                <p style="margin: 0; font-size: 10px; color: #94a3b8;">Protected by Amazon SES Enterprise Cloud &bull; updates.imaginebuddy.com</p>
                            </div>
                        </div>
                    </div>

                    <!-- Live Test Dispatch Box -->
                    <div class="mt-3 pt-3 border-top">
                        <label class="form-label fw-semibold small mb-1">
                            <i class="bi-lightning-charge-fill text-warning me-1"></i> Send Real Test Preview to Your Inbox:
                        </label>
                        <div class="input-group input-group-sm">
                            <input type="email" id="testEmailInput" class="form-control" placeholder="your-email@example.com" value="{{ auth()->user()->email }}">
                            <button class="btn btn-dark" type="button" id="sendTestBtn">
                                <span class="test-btn-text">Send Test</span>
                                <span class="spinner-border spinner-border-sm d-none ms-1" role="status"></span>
                            </button>
                        </div>
                        <div id="testAlertBox" class="mt-2 small d-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Modal: Segment Previewer -->
<div class="modal fade" id="segmentModal" tabindex="-1" aria-labelledby="segmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="segmentModalLabel">
                    <i class="bi-people-fill text-primary me-2"></i> Segment Audience Preview
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded mb-3">
                    <div>
                        <span class="text-muted small text-uppercase fw-bold">Total Eligible Recipients:</span>
                        <h4 class="mb-0 fw-bold text-dark" id="modalSegmentCount">0</h4>
                    </div>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                        <i class="bi-shield-check me-1"></i> 100% Deliverable (Zero Suppressed)
                    </span>
                </div>

                <h6 class="fw-bold mb-2 small text-uppercase text-muted">Sample Recipients (First 8):</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Account Source</th>
                                <th>Joined</th>
                            </tr>
                        </thead>
                        <tbody id="modalSampleTable">
                            <tr><td colspan="4" class="text-center py-3 text-muted">Loading segment sample...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Trending Prompts Picker -->
<div class="modal fade" id="trendingPromptsModal" tabindex="-1" aria-labelledby="trendingPromptsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="trendingPromptsModalLabel">
                    <i class="bi-stars text-warning me-2"></i> Insert Trending Prompt Card
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3" id="trendingPromptsBody">
                <div class="text-center py-4 text-muted">
                    <span class="spinner-border spinner-border-sm me-2"></span> Loading top prompts...
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function escapeHtml(str) {
    return String(str ?? '').replace(/[&<>"']/g, function (m) {
        return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const presets = @json($presets);

    // Initialize CKEditor on campaignContent textarea
    let editorInstance = null;
    if (typeof CKEDITOR !== 'undefined') {
        editorInstance = CKEDITOR.replace('campaignContent', {
            height: 380,
            contentsCss: ['{{ asset("public/css/bootstrap.min.css") }}'],
        });

        editorInstance.on('instanceReady', function () {
            updateLivePreview();
        });

        editorInstance.on('change', function () {
            updateLivePreview();
        });
    }

    const nameInput = document.getElementById('campaignName');
    const subjectInput = document.getElementById('campaignSubject');
    const previewInput = document.getElementById('campaignPreview');
    const previewSubjectText = document.getElementById('previewSubjectText');
    const previewBodyContent = document.getElementById('previewBodyContent');
    const templatePresetInput = document.getElementById('templatePresetInput');

    // 1-Click Template Presets Loader
    document.querySelectorAll('.preset-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const presetKey = this.getAttribute('data-preset');
            const p = presets[presetKey];
            if (!p) return;

            document.querySelectorAll('.preset-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            templatePresetInput.value = presetKey;
            if (!nameInput.value) nameInput.value = p.name;
            subjectInput.value = p.subject;
            previewInput.value = p.preview;

            if (editorInstance) {
                editorInstance.setData(p.html);
            } else {
                document.getElementById('campaignContent').value = p.html;
            }

            updateLivePreview();
        });
    });

    // Subject real-time preview sync
    subjectInput.addEventListener('input', function () {
        previewSubjectText.textContent = this.value || 'Email Subject Line';
    });

    function updateLivePreview() {
        let html = editorInstance ? editorInstance.getData() : document.getElementById('campaignContent').value;
        html = html.replace(/\{name\}/g, 'Creator')
                   .replace(/\{email\}/g, 'creator@example.com')
                   .replace(/\{vaultUrl\}/g, '{{ url("prompts/free") }}')
                   .replace(/\{vault_url\}/g, '{{ url("prompts/free") }}')
                   .replace(/\{app_name\}/g, '{{ $settings->title ?? "Imagine Buddy" }}')
                   .replace(/\{button_color\}/g, '{{ $buttonColor }}')
                   .replace(/\{primary_color\}/g, '{{ $primaryColor }}')
                   .replace(/\{unsubscribe_url\}/g, '#');

        previewBodyContent.innerHTML = html;
    }

    // Dynamic Tag Inserter
    document.querySelectorAll('.tag-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const tag = this.getAttribute('data-tag');
            if (editorInstance) {
                editorInstance.insertText(tag);
            }
        });
    });

    // Desktop vs Mobile Device Preview Toggles
    const frameContainer = document.getElementById('previewFrameContainer');
    document.getElementById('previewDesktopBtn').addEventListener('click', function () {
        this.classList.add('active');
        document.getElementById('previewMobileBtn').classList.remove('active');
        frameContainer.style.maxWidth = '600px';
    });

    document.getElementById('previewMobileBtn').addEventListener('click', function () {
        this.classList.add('active');
        document.getElementById('previewDesktopBtn').classList.remove('active');
        frameContainer.style.maxWidth = '375px';
    });

    // Segment Selector & Live Counter
    const segmentSelect = document.getElementById('targetSegmentSelect');
    const segmentCountBadge = document.getElementById('segmentCountBadge');

    segmentSelect.addEventListener('change', function () {
        fetchSegmentCount(this.value);
    });

    function fetchSegmentCount(segment) {
        segmentCountBadge.textContent = '...';
        fetch("{{ url('panel/admin/email-marketing/segment-preview') }}?segment=" + encodeURIComponent(segment))
            .then(res => res.json())
            .then(data => {
                segmentCountBadge.textContent = data.formatted_count;
            })
            .catch(() => {
                segmentCountBadge.textContent = '0';
            });
    }

    // Modal: Segment Preview
    const segmentModal = new bootstrap.Modal(document.getElementById('segmentModal'));
    document.getElementById('previewSegmentBtn').addEventListener('click', function () {
        const segment = segmentSelect.value;
        const modalTable = document.getElementById('modalSampleTable');
        const modalCount = document.getElementById('modalSegmentCount');

        modalTable.innerHTML = '<tr><td colspan="4" class="text-center py-3 text-muted"><span class="spinner-border spinner-border-sm me-2"></span>Loading audience...</td></tr>';
        modalCount.textContent = '...';
        segmentModal.show();

        fetch("{{ url('panel/admin/email-marketing/segment-preview') }}?segment=" + encodeURIComponent(segment))
            .then(res => res.json())
            .then(data => {
                modalCount.textContent = data.formatted_count;
                if (!data.sample || data.sample.length === 0) {
                    modalTable.innerHTML = '<tr><td colspan="4" class="text-center py-3 text-muted">No recipients found in this segment.</td></tr>';
                    return;
                }
                modalTable.innerHTML = data.sample.map(r => `
                    <tr>
                        <td class="fw-semibold">${escapeHtml(r.name)}</td>
                        <td>${escapeHtml(r.email)}</td>
                        <td><span class="badge bg-secondary-subtle text-dark border">${escapeHtml(r.source)}</span></td>
                        <td class="small text-muted">${escapeHtml(r.joined_at)}</td>
                    </tr>
                `).join('');
            });
    });

    // Trending Prompts Picker Modal
    const openTrendingBtn = document.getElementById('openTrendingPromptsBtn');
    const trendingModalEl = document.getElementById('trendingPromptsModal');
    if (openTrendingBtn && trendingModalEl) {
        const trendingModal = new bootstrap.Modal(trendingModalEl);
        const trendingBody = document.getElementById('trendingPromptsBody');

        openTrendingBtn.addEventListener('click', function () {
            trendingBody.innerHTML = '<div class="text-center py-4 text-muted"><span class="spinner-border spinner-border-sm me-2"></span> Loading top prompts...</div>';
            trendingModal.show();

            fetch("{{ route('email_campaigns.trending_prompts') }}")
                .then(res => res.json())
                .then(data => {
                    const prompts = data.prompts || [];
                    if (prompts.length === 0) {
                        trendingBody.innerHTML = '<div class="text-center py-4 text-muted">No active prompts found.</div>';
                        return;
                    }
                    trendingBody.innerHTML = prompts.map((p, idx) => `
                        <div class="border rounded p-3 mb-2 bg-light">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <div>
                                    <strong class="text-dark">${escapeHtml(p.title)}</strong>
                                    <span class="badge bg-secondary-subtle text-dark border ms-1">${escapeHtml(p.ai_model)}</span>
                                    <span class="small text-muted ms-1">(${p.copies_count} copies)</span>
                                </div>
                                <button type="button" class="btn btn-sm btn-primary insert-prompt-btn" data-idx="${idx}">
                                    <i class="bi-plus-lg me-1"></i> Insert
                                </button>
                            </div>
                            <div class="small text-muted font-monospace bg-white p-2 rounded border">${escapeHtml(p.prompt)}</div>
                        </div>
                    `).join('');

                    trendingBody.querySelectorAll('.insert-prompt-btn').forEach(btn => {
                        btn.addEventListener('click', function () {
                            const p = prompts[this.getAttribute('data-idx')];
                            if (!p) return;
                            const cardHtml = `<div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin: 20px 0;">
    <h3 style="margin-top: 0; font-size: 16px; color: #0f172a;">${escapeHtml(p.title)}</h3>
    <div style="font-family: 'Courier New', Courier, monospace; background-color: #ffffff; border: 1px solid #cbd5e1; padding: 12px; border-radius: 6px; color: #0f172a; font-size: 13px; line-height: 1.5; margin: 12px 0;">
        ${escapeHtml(p.prompt)}
    </div>
    <a href="${escapeHtml(p.url)}" style="color: {{ $primaryColor }}; font-size: 13px; font-weight: 600; text-decoration: underline;">View Full Prompt &rarr;</a>
</div>`;
                            if (editorInstance) {
                                editorInstance.insertHtml(cardHtml);
                            } else {
                                document.getElementById('campaignContent').value += cardHtml;
                            }
                            updateLivePreview();
                            trendingModal.hide();
                        });
                    });
                })
                .catch(() => {
                    trendingBody.innerHTML = '<div class="text-center py-4 text-danger">Failed to load trending prompts.</div>';
                });
        });
    }

    // Validate scheduled_at when Schedule Campaign button is clicked
    const scheduleBtn = document.getElementById('scheduleBtn');
    const scheduledAtInput = document.getElementById('scheduledAtInput');
    if (scheduleBtn && scheduledAtInput) {
        scheduleBtn.addEventListener('click', function (e) {
            if (!scheduledAtInput.value) {
                e.preventDefault();
                if (typeof swal === 'function') {
                    swal({
                        title: 'Schedule Date Required',
                        text: 'Please select a future date and time to schedule this campaign.',
                        type: 'warning',
                        confirmButtonText: 'OK'
                    });
                } else {
                    alert('Please select a future date and time to schedule this campaign.');
                }
                scheduledAtInput.focus();
            }
        });
    }

    // Real Live Test Email Dispatcher
    const sendTestBtn = document.getElementById('sendTestBtn');
    const testEmailInput = document.getElementById('testEmailInput');
    const testAlertBox = document.getElementById('testAlertBox');
    const testBtnText = sendTestBtn.querySelector('.test-btn-text');
    const testSpinner = sendTestBtn.querySelector('.spinner-border');

    sendTestBtn.addEventListener('click', function () {
        const testEmail = testEmailInput.value.trim();
        const subject = subjectInput.value.trim();
        const content = editorInstance ? editorInstance.getData() : document.getElementById('campaignContent').value;

        if (!testEmail) {
            showTestAlert('Please enter a test email address.', 'alert-danger');
            return;
        }

        if (!subject || !content) {
            showTestAlert('Please enter subject and content before testing.', 'alert-danger');
            return;
        }

        sendTestBtn.disabled = true;
        testSpinner.classList.remove('d-none');
        testBtnText.textContent = 'Sending...';
        testAlertBox.classList.add('d-none');

        fetch("{{ url('panel/admin/email-marketing/test-preview') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                test_email: testEmail,
                subject: subject,
                preview_text: previewInput.value,
                content: content
            })
        })
        .then(async res => {
            const data = await res.json().catch(() => ({}));
            if (res.ok && data.status === 'success') {
                showTestAlert('✅ ' + data.message, 'alert-success');
            } else {
                showTestAlert('❌ ' + (data.message || 'SES delivery failed. Please check your AWS credentials.'), 'alert-danger');
            }
        })
        .catch(err => {
            showTestAlert('❌ Failed to reach server. Check network or server logs.', 'alert-danger');
        })
        .finally(() => {
            sendTestBtn.disabled = false;
            testSpinner.classList.add('d-none');
            testBtnText.textContent = 'Send Test';
        });
    });

    function showTestAlert(msg, cls) {
        testAlertBox.className = 'mt-2 small alert p-2 ' + cls;
        testAlertBox.textContent = msg;
        testAlertBox.classList.remove('d-none');
    }

    // Form submit listener to ensure CKEditor updates textarea
    const campaignForm = document.getElementById('campaignForm');
    if (campaignForm) {
        campaignForm.addEventListener('submit', function () {
            if (editorInstance) {
                editorInstance.updateElement();
            }
        });
    }

    // Send Now Confirmation & Progress Indicator (SweetAlert)
    const sendNowBtn = document.getElementById('sendNowBtn');
    if (sendNowBtn && campaignForm) {
        sendNowBtn.addEventListener('click', function (e) {
            e.preventDefault();
            if (editorInstance) {
                editorInstance.updateElement();
            }
            if (!campaignForm.reportValidity()) {
                return;
            }
            const count = segmentCountBadge ? segmentCountBadge.textContent : 'audience';
            const submitSendNow = function () {
                let hiddenAction = campaignForm.querySelector('input[name="action"][type="hidden"]');
                if (!hiddenAction) {
                    hiddenAction = document.createElement('input');
                    hiddenAction.type = 'hidden';
                    hiddenAction.name = 'action';
                    campaignForm.appendChild(hiddenAction);
                }
                hiddenAction.value = 'send_now';
                sendNowBtn.disabled = true;
                sendNowBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Dispatching...';
                campaignForm.submit();
            };

            if (typeof swal === 'function') {
                swal({
                    title: 'Broadcast Campaign Now?',
                    text: 'Are you sure you want to broadcast this campaign to ' + count + ' recipients now?',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#198754',
                    confirmButtonText: 'Yes, Send Now',
                    cancelButtonText: 'Cancel',
                    closeOnConfirm: true
                }, function (isConfirm) {
                    if (isConfirm) {
                        submitSendNow();
                    }
                });
            } else if (confirm('Are you sure you want to broadcast this campaign to ' + count + ' recipients now?')) {
                submitSendNow();
            }
        });
    }
});
</script>
@endsection
