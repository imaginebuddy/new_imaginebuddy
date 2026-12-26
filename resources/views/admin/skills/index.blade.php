@extends('admin.layout')

@section('content')
<h5 class="mb-4 fw-light">
    <a class="text-reset" href="{{ url('panel/admin') }}">{{ __('admin.dashboard') }}</a>
    <i class="bi-chevron-right me-1 fs-6"></i>
    <span class="text-muted">AI Skills Library ({{ $skills->total() }})</span>

    <div class="float-lg-end mt-2 mt-lg-0 d-flex gap-2">
        <a href="{{ route('admin.skills.hero.index') }}" class="btn btn-sm btn-outline-success">
            <i class="bi bi-images me-1"></i> Hero 9-Card Showcase
        </a>
        <a href="{{ route('admin.skills.analytics') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-graph-up me-1"></i> Analytics
        </a>
        <a href="{{ route('admin.skills.categories.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-tags me-1"></i> Categories
        </a>
        <a href="{{ route('admin.skills.import') }}" class="btn btn-sm btn-outline-dark">
            <i class="bi bi-filetype-json me-1"></i> Import JSON
        </a>
        <a href="{{ route('admin.skills.create') }}" class="btn btn-sm btn-dark">
            <i class="bi bi-plus-lg me-1"></i> Add New Skill
        </a>
    </div>
</h5>

<div class="content">
    <!-- Metrics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3 text-primary">
                        <i class="bi bi-collection fs-4"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold text-dark">{{ $metrics['total'] }}</div>
                        <div class="text-muted small">Total Skills ({{ $metrics['published'] }} Published)</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-info bg-opacity-10 p-3 me-3 text-info">
                        <i class="bi bi-image fs-4"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold text-dark">{{ $metrics['image_skills'] }}</div>
                        <div class="text-muted small">Image Skills</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-purple bg-opacity-10 p-3 me-3" style="color: #8b5cf6;">
                        <i class="bi bi-camera-reels fs-4"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold text-dark">{{ $metrics['video_skills'] }}</div>
                        <div class="text-muted small">Video Skills</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3 text-success">
                        <i class="bi bi-download fs-4"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold text-dark">{{ number_format($metrics['total_downloads']) }}</div>
                        <div class="text-muted small">Total Pack Downloads</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check2 me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card shadow-custom border-0">
        <div class="card-body p-lg-4">
            <!-- Filter Bar -->
            <form method="get" action="{{ route('admin.skills.index') }}" class="row g-2 mb-4 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" class="form-control" placeholder="Search skill title or tags..." value="{{ request('q') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="category" class="form-select" onchange="this.form.submit()">
                        <option value="all">All Types</option>
                        <option value="image" {{ request('category') == 'image' ? 'selected' : '' }}>Image Skills</option>
                        <option value="video" {{ request('category') == 'video' ? 'selected' : '' }}>Video Skills</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="platform" class="form-select" onchange="this.form.submit()">
                        <option value="all">All Platforms</option>
                        @foreach ($platforms as $platform)
                            <option value="{{ $platform }}" {{ request('platform') == $platform ? 'selected' : '' }}>{{ $platform }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="all">All Statuses</option>
                        <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-dark w-100">Filter</button>
                    @if(request()->hasAny(['q', 'category', 'platform', 'status']))
                        <a href="{{ route('admin.skills.index') }}" class="btn btn-outline-secondary" title="Reset Filters"><i class="bi bi-x"></i></a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">Cover</th>
                            <th>Skill Title & Platform</th>
                            <th>Type</th>
                            <th>Version</th>
                            <th>Size</th>
                            <th>Status</th>
                            <th>Featured</th>
                            <th>Downloads</th>
                            <th class="text-end" style="width: 140px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($skills as $skill)
                        <tr>
                            <td>
                                <img src="{{ $skill->cover_image_url }}" alt="{{ $skill->title }}" class="rounded object-fit-cover shadow-sm" style="width: 54px; height: 54px;">
                            </td>
                            <td>
                                <div class="fw-bold text-dark">
                                    <a href="{{ route('admin.skills.edit', $skill->id) }}" class="text-reset text-decoration-none hover-primary">
                                        {{ $skill->title }}
                                    </a>
                                </div>
                                <div class="small text-muted d-flex gap-2 align-items-center mt-1">
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">{{ $skill->ai_platform }}</span>
                                    @if($skill->categoryRel)
                                        <span><i class="bi bi-folder2 me-1"></i>{{ $skill->categoryRel->name }}</span>
                                    @endif
                                    <span><i class="bi bi-eye me-1"></i>{{ $skill->views_count }} views</span>
                                </div>
                            </td>
                            <td>
                                @if ($skill->category === 'video')
                                    <span class="badge rounded-pill bg-purple-subtle text-purple px-2 py-1" style="background-color: rgba(139, 92, 246, 0.15); color: #8b5cf6;">
                                        <i class="bi bi-camera-reels me-1"></i> Video
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-info bg-opacity-10 text-info px-2 py-1">
                                        <i class="bi bi-image me-1"></i> Image
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark font-monospace">v{{ $skill->version }}</span>
                            </td>
                            <td>
                                <span class="small text-muted font-monospace">{{ $skill->formatted_file_size }}</span>
                            </td>
                            <td>
                                <form method="post" action="{{ route('admin.skills.toggle_status', $skill->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-link p-0 text-decoration-none" title="Click to toggle status">
                                        @if ($skill->status === 'published')
                                            <span class="badge bg-success rounded-pill px-2.5 py-1.5"><i class="bi bi-check-circle me-1"></i> Published</span>
                                        @elseif ($skill->status === 'draft')
                                            <span class="badge bg-warning text-dark rounded-pill px-2.5 py-1.5"><i class="bi bi-hourglass-split me-1"></i> Draft</span>
                                        @else
                                            <span class="badge bg-secondary rounded-pill px-2.5 py-1.5">Archived</span>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form method="post" action="{{ route('admin.skills.toggle_featured', $skill->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-link p-0 text-decoration-none">
                                        @if ($skill->is_featured)
                                            <i class="bi bi-star-fill text-warning fs-5" title="Featured Skill"></i>
                                        @else
                                            <i class="bi bi-star text-muted fs-5" title="Not Featured"></i>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td>
                                <span class="fw-semibold text-dark">{{ number_format($skill->downloads_count) }}</span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ url('skills/' . $skill->slug) }}" target="_blank" class="btn btn-outline-secondary" title="View Public Page">
                                        <i class="bi bi-box-arrow-up-right"></i>
                                    </a>
                                    <a href="{{ route('admin.skills.edit', $skill->id) }}" class="btn btn-outline-primary" title="Edit Skill">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteSkillModal{{ $skill->id }}" title="Delete Skill">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <!-- Delete Modal -->
                                <div class="modal fade" id="deleteSkillModal{{ $skill->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title fw-bold">Archive Skill</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                Are you sure you want to archive <strong>{{ $skill->title }}</strong>? It will no longer be visible on the public skills directory.
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                                <form method="post" action="{{ route('admin.skills.destroy', $skill->id) }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger btn-sm">Yes, Archive</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-collection fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                No AI Skills found matching your filters.
                                <div class="mt-3">
                                    <a href="{{ route('admin.skills.create') }}" class="btn btn-sm btn-dark">
                                        <i class="bi bi-plus-lg me-1"></i> Add Your First Skill
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $skills->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
