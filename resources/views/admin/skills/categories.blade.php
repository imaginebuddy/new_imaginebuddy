@extends('admin.layout')

@section('content')
<h5 class="mb-4 fw-light">
    <a class="text-reset" href="{{ url('panel/admin') }}">{{ __('admin.dashboard') }}</a>
    <i class="bi-chevron-right me-1 fs-6"></i>
    <a class="text-reset" href="{{ route('admin.skills.index') }}">AI Skills Library</a>
    <i class="bi-chevron-right me-1 fs-6"></i>
    <span class="text-muted">Skill Categories</span>

    <button type="button" class="btn btn-sm btn-dark float-lg-end mt-2 mt-lg-0" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="bi bi-plus-lg me-1"></i> Add Category
    </button>
</h5>

<div class="content">
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check2 me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card shadow-custom border-0">
        <div class="card-body p-lg-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Category Name</th>
                            <th>Slug</th>
                            <th>Applies To</th>
                            <th>Sort Order</th>
                            <th>Associated Skills</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $cat)
                        <tr>
                            <td class="fw-bold text-dark">{{ $cat->name }}</td>
                            <td><code>{{ $cat->slug }}</code></td>
                            <td>
                                @if ($cat->type === 'image')
                                    <span class="badge bg-info bg-opacity-10 text-info">Image Skills</span>
                                @elseif ($cat->type === 'video')
                                    <span class="badge bg-purple-subtle text-purple" style="background-color: rgba(139, 92, 246, 0.15); color: #8b5cf6;">Video Skills</span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">Both Types</span>
                                @endif
                            </td>
                            <td>{{ $cat->sort_order }}</td>
                            <td><span class="badge bg-light text-dark">{{ $cat->skills_count }} skills</span></td>
                            <td>
                                @if ($cat->status === '1')
                                    <span class="badge bg-success rounded-pill">Active</span>
                                @else
                                    <span class="badge bg-secondary rounded-pill">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $cat->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal{{ $cat->id }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editCategoryModal{{ $cat->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form method="post" action="{{ route('admin.skills.categories.update', $cat->id) }}">
                                        @csrf
                                        <div class="modal-header">
                                            <h6 class="modal-title fw-bold">Edit Category</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body text-start">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Name</label>
                                                <input type="text" name="name" class="form-control" value="{{ $cat->name }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Slug</label>
                                                <input type="text" name="slug" class="form-control" value="{{ $cat->slug }}">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Type</label>
                                                <select name="type" class="form-select" required>
                                                    <option value="both" {{ $cat->type == 'both' ? 'selected' : '' }}>Both Image & Video</option>
                                                    <option value="image" {{ $cat->type == 'image' ? 'selected' : '' }}>Image Skills Only</option>
                                                    <option value="video" {{ $cat->type == 'video' ? 'selected' : '' }}>Video Skills Only</option>
                                                </select>
                                            </div>
                                            <div class="row g-2 mb-3">
                                                <div class="col-6">
                                                    <label class="form-label fw-semibold">Sort Order</label>
                                                    <input type="number" name="sort_order" class="form-control" value="{{ $cat->sort_order }}">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label fw-semibold">Status</label>
                                                    <select name="status" class="form-select">
                                                        <option value="1" {{ $cat->status == '1' ? 'selected' : '' }}>Active</option>
                                                        <option value="0" {{ $cat->status == '0' ? 'selected' : '' }}>Inactive</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-dark btn-sm">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Delete Modal -->
                        <div class="modal fade" id="deleteCategoryModal{{ $cat->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h6 class="modal-title fw-bold">Delete Category</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-start">
                                        Are you sure you want to delete category <strong>{{ $cat->name }}</strong>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                        <form method="post" action="{{ route('admin.skills.categories.destroy', $cat->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm">Yes, Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No categories created yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="{{ route('admin.skills.categories.store') }}">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Add New Skill Category</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Automotive & Mobility" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Slug</label>
                        <input type="text" name="slug" class="form-control" placeholder="Leave empty to auto-generate">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Applies To <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="both">Both Image & Video Skills</option>
                            <option value="image">Image Skills Only</option>
                            <option value="video">Video Skills Only</option>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="0">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark btn-sm">Create Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
