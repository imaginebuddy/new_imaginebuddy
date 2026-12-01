<section class="cms-section">
  <div class="container">
    @if (!empty($sectionHeading))
      <div class="cms-section-header">
        @if(!empty($sectionBadge))
          <span class="cms-eyebrow-badge mb-2">{{ $sectionBadge }}</span>
        @endif
        <h2 class="cms-section-title">{{ $sectionHeading }}</h2>
        @if(!empty($sectionSubheading))
          <p class="cms-section-sub">{{ $sectionSubheading }}</p>
        @endif
      </div>
    @endif

    <div class="row g-4" id="cmsHubGridContainer">
      @include('cms.sections.hub-grid-items', ['items' => $items, 'prefix' => $prefix ?? null, 'verticalName' => $verticalName ?? null])
    </div>

    @if (isset($items) && method_exists($items, 'links'))
      @include('includes.infinite-scroll-footer', [
        'paginator' => $items,
        'paginationId' => 'cmsHubPagination',
        'sentinelId' => 'cmsHubSentinel',
        'loaderId' => 'cmsHubLoader',
        'errorId' => 'cmsHubError',
        'endId' => 'cmsHubEnd',
        'statusId' => 'cmsHubStatus',
        'loadMoreId' => 'cmsHubLoadMore',
        'retryId' => 'cmsHubRetry',
        'itemLabel' => 'solutions',
      ])
    @endif
  </div>
</section>
@if (isset($items) && method_exists($items, 'currentPage'))
<script>
document.addEventListener('DOMContentLoaded', function() {
  if (window.ImagineInfiniteScroll && document.getElementById('cmsHubGridContainer')) {
    window.ImagineInfiniteScroll.create({
      containerSelector: '#cmsHubGridContainer',
      itemSelector: '.cms-hub-item',
      paginationSelector: '#cmsHubPagination',
      sentinelSelector: '#cmsHubSentinel',
      loaderSelector: '#cmsHubLoader',
      errorSelector: '#cmsHubError',
      endSelector: '#cmsHubEnd',
      statusSelector: '#cmsHubStatus',
      loadMoreBtnSelector: '#cmsHubLoadMore',
      retryBtnSelector: '#cmsHubRetry',
      currentPage: {{ $items->currentPage() }},
      hasMore: {{ $items->hasMorePages() ? 'true' : 'false' }},
      nextPage: {{ $items->hasMorePages() ? ($items->currentPage() + 1) : 'null' }}
    });
  }
});
</script>
@endif
