@php
  $paginationId = $paginationId ?? 'linkPagination';
  $sentinelId = $sentinelId ?? 'infiniteScrollSentinel';
  $loaderId = $loaderId ?? 'infiniteScrollLoader';
  $errorId = $errorId ?? 'infiniteScrollError';
  $endId = $endId ?? 'infiniteScrollEnd';
  $statusId = $statusId ?? 'infiniteScrollStatus';
  $loadMoreId = $loadMoreId ?? 'infiniteScrollLoadMore';
  $retryId = $retryId ?? 'infiniteScrollRetry';
  $itemLabel = $itemLabel ?? 'items';
  $paginationView = $paginationView ?? null;
  $hasPages = isset($paginator) && method_exists($paginator, 'hasPages') && $paginator->hasPages();
  $hasMore = isset($paginator) && method_exists($paginator, 'hasMorePages') && $paginator->hasMorePages();
@endphp

@if (isset($paginator))
<div class="infinite-scroll-region mt-3" data-infinite-region>
  {{-- Crawlable server-rendered pagination links for Googlebot & non-JS users; visually hidden when infinite scroll mounts --}}
  @if ($hasPages)
  <nav id="{{ $paginationId }}" class="container-paginator my-4 d-flex justify-content-center" aria-label="Pagination">
    @if (!empty($paginationView))
      {{ $paginator->appends(request()->query())->onEachSide(1)->links($paginationView) }}
    @else
      {{ $paginator->appends(request()->query())->onEachSide(1)->links() }}
    @endif
  </nav>
  @endif

  {{-- Screen reader live announcement region --}}
  <div id="{{ $statusId }}" class="visually-hidden" aria-live="polite" aria-atomic="true"></div>

  {{-- IntersectionObserver sentinel --}}
  <div id="{{ $sentinelId }}" class="w-100" style="height: 1px;" aria-hidden="true"></div>

  {{-- Keyboard-accessible Load More fallback (appears on keyboard focus) --}}
  <div class="text-center my-2">
    <button type="button" id="{{ $loadMoreId }}" class="btn btn-outline-secondary btn-sm rounded-pill px-4 visually-hidden-focusable @if(!$hasMore) d-none @endif">
      Load more {{ $itemLabel }}
    </button>
  </div>

  {{-- Subtle Loading Indicator --}}
  <div id="{{ $loaderId }}" class="text-center py-4 my-2 d-none" role="status">
    <div class="spinner-border text-primary" style="width: 2rem; height: 2rem;" aria-hidden="true"></div>
    <p class="text-muted small mt-2 mb-0">Loading more {{ $itemLabel }}...</p>
  </div>

  {{-- Error State with Retry Control --}}
  <div id="{{ $errorId }}" class="text-center py-4 my-2 d-none" role="alert">
    <p class="text-muted small mb-2">Unable to load more {{ $itemLabel }}. Please check your connection.</p>
    <button type="button" id="{{ $retryId }}" class="btn btn-sm btn-outline-primary rounded-pill px-4">
      <i class="bi bi-arrow-clockwise me-1"></i> Try Again
    </button>
  </div>

  {{-- End of Content State --}}
  <div id="{{ $endId }}" class="text-center py-3 my-2 d-none">
    <span class="text-muted small">You have reached the end of the {{ $itemLabel }}.</span>
  </div>
</div>
@endif
