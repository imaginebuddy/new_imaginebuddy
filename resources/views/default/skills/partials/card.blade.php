@php
    $wrapperClass = $wrapperClass ?? 'item position-relative d-block text-decoration-none skill-card-masonry-item';
@endphp
<div class="{{ $wrapperClass }}" data-skill-id="{{ $skill->id }}">
    <div class="card skill-card-wrapper border">
        <!-- Media Gallery Slider Component (Mode: Card) -->
        @include('default.skills.partials.media_gallery', ['skill' => $skill, 'mode' => 'card'])

        <!-- Card Body -->
        <div class="skill-card-info">
            <!-- Badges -->
            <div class="d-flex flex-wrap align-items-center gap-1 mb-2">
                <span class="badge skill-badge-category">
                    {{ $skill->categoryRel->name ?? ($skill->category === 'video' ? 'Video & Motion' : 'Commercial Packshot') }}
                </span>
                <span class="badge" style="font-size: 0.65rem; font-weight: 700; background: rgba(16, 185, 129, 0.12); color: #059669; border: 1px solid rgba(16, 185, 129, 0.25); border-radius: 9999px; padding: 2px 7px;">
                    Included in Pro + Skills
                </span>
                <span class="badge" style="font-size: 0.65rem; font-weight: 600; background: rgba(99, 102, 241, 0.1); color: #6366f1; border: 1px solid rgba(99, 102, 241, 0.2); border-radius: 9999px; padding: 2px 7px;">
                    Individual ZIP Download
                </span>
            </div>

            <h5 class="skill-card-heading">
                <a href="{{ url('skills/' . $skill->slug) }}" title="{{ $skill->title }}">
                    {{ $skill->title }}
                </a>
            </h5>

            <p class="skill-card-snippet" title="{{ $skill->short_description }}">
                {{ $skill->short_description ?: $skill->description }}
            </p>

            <!-- Card Actions Matching Reference Design -->
            <div class="skill-card-actions">
                <a href="{{ url('skills/' . $skill->slug) }}" class="btn btn-skill-collection text-nowrap" title="View Skill &amp; Blueprint">
                    View Skill &amp; Blueprint &rarr;
                </a>

                <div class="skill-card-right-group">
                    <button type="button" 
                            class="btn btn-skill-share" 
                            data-share-url="{{ url('skills/' . $skill->slug) }}" 
                            data-share-title="{{ $skill->title }}" 
                            title="Share this skill"
                            aria-label="Share this skill">
                        <i class="bi bi-share"></i>
                    </button>

                    @if (auth()->check() && ($canDownload ?? false))
                        <a href="{{ url('skills/' . $skill->slug . '/download') }}" 
                           class="btn btn-skill-download download-skill-btn" 
                           title="Download {{ $skill->title }} ZIP Archive">
                            <span class="download-label">Download ZIP</span>
                            <span class="download-icon-box">
                                <i class="bi bi-download"></i>
                            </span>
                        </a>
                    @else
                        <a href="{{ url('pricing?upgrade=skills&plan=pro_skills_399') }}" 
                           class="btn btn-skill-download btn-skill-unlock" 
                           title="Unlock with Pro + Skills">
                            <i class="bi bi-lock-fill"></i>
                            <span>Unlock with Pro + Skills</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
