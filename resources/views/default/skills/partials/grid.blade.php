<div id="skillsFlexGrid" class="skills-masonry-grid flex-images d-block w-100">
    @forelse ($skills as $skill)
        @include('default.skills.partials.card', ['skill' => $skill, 'canDownload' => $canDownload ?? false])
    @empty
        <div class="col-12 py-5 text-center w-100" style="column-span: all; -webkit-column-span: all;">
            <div class="py-5">
                <i class="bi bi-collection-play fs-1 text-muted opacity-50 d-block mb-3"></i>
                <h5 class="fw-bold text-body">No skills found</h5>
                <p class="text-muted small">Try broadening your search term or clearing category filters.</p>
                <a href="{{ url('skills') }}" class="btn btn-sm btn-outline-primary rounded-pill px-4 mt-2">
                    Reset All Filters
                </a>
            </div>
        </div>
    @endforelse
</div>

{{-- Crawlable pagination for Googlebot and keyboard/no-JS fallback (visually hidden when JS infinite scroll runs) --}}
<nav id="skillsPaginationWrapper" class="@if($skills->hasPages()) infinite-pagination-sr @endif" aria-label="Pagination">
    @if ($skills->hasPages())
        {{ $skills->appends(request()->query())->onEachSide(1)->links() }}
    @endif
</nav>
