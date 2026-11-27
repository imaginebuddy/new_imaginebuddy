@extends('admin.layout')

@section('content')
<h5 class="mb-4 fw-light">
    <a class="text-reset" href="{{ url('panel/admin') }}">{{ __('admin.dashboard') }}</a>
    <i class="bi-chevron-right me-1 fs-6"></i>
    <a class="text-reset" href="{{ route('admin.skills.index') }}">AI Skills Library</a>
    <i class="bi-chevron-right me-1 fs-6"></i>
    <span class="text-muted">Download Analytics & Performance</span>
</h5>

<div class="content">
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3 text-success">
                        <i class="bi bi-cloud-arrow-down fs-3"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold text-dark">{{ number_format($totalDownloads) }}</div>
                        <div class="text-muted small">Total Pack Downloads</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3 text-primary">
                        <i class="bi bi-people fs-3"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold text-dark">{{ number_format($uniqueUsers) }}</div>
                        <div class="text-muted small">Unique Subscribers Downloaded</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3 me-3 text-warning">
                        <i class="bi bi-star fs-3"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold text-dark">{{ $topSkills->first()?->title ?? 'N/A' }}</div>
                        <div class="text-muted small">Most Downloaded Skill</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Top 10 Downloaded Skills -->
        <div class="col-lg-5">
            <div class="card shadow-custom border-0 h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-trophy me-2 text-warning"></i>Top Downloaded Skills</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Skill</th>
                                    <th>Platform</th>
                                    <th class="text-end">Downloads</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topSkills as $top)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark text-truncate" style="max-width: 180px;">
                                            <a href="{{ route('admin.skills.edit', $top->id) }}" class="text-reset text-decoration-none">
                                                {{ $top->title }}
                                            </a>
                                        </div>
                                        <small class="text-muted">{{ ucfirst($top->category) }} Skill</small>
                                    </td>
                                    <td><span class="badge bg-light text-dark">{{ $top->ai_platform }}</span></td>
                                    <td class="text-end fw-bold text-success">{{ number_format($top->downloads_count) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">No downloads recorded yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Download Audit Log -->
        <div class="col-lg-7">
            <div class="card shadow-custom border-0 h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-clock-history me-2 text-primary"></i>Live Download Audit Log</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>User</th>
                                    <th>Skill Downloaded</th>
                                    <th>Version</th>
                                    <th>IP / Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentDownloads as $log)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $log->user?->name ?? 'User #' . $log->user_id }}</div>
                                        <small class="text-muted">{{ $log->user?->email }}</small>
                                    </td>
                                    <td>
                                        <div class="text-dark">{{ $log->skill?->title ?? 'Skill #' . $log->skill_id }}</div>
                                        <small class="text-muted font-monospace">{{ $log->subscription ? 'Sub #' . $log->subscription_id : 'Active Entitlement' }}</small>
                                    </td>
                                    <td><span class="badge bg-light text-dark">v{{ $log->skill_version }}</span></td>
                                    <td>
                                        <div class="small text-dark">{{ $log->downloaded_at?->diffForHumans() }}</div>
                                        <small class="text-muted font-monospace">{{ $log->ip_address }}</small>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">No downloads logged yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3">
                        {{ $recentDownloads->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
