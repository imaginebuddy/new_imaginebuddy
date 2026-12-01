@extends('layouts.app')

@section('title'){{ $title }}@endsection
@section('robots', 'noindex, follow')

@section('content')
<section class="section section-sm">

  <div class="container">
    <div class="row">

      <div class="col-lg-12 py-5">
        <h1 class="mb-0">
          {{ __('misc.collections') }} ({{number_format($data->total())}})
        </h1>
        <p class="lead text-muted mt-0">{{ __('misc.collections_desc') }}</p>
      </div>

      @if ($data->total() != 0)
      <div class="container">
        <div class="row dataResult" id="collectionsGridContainer">
          @include('includes.collections-grid')
        </div>
        @include('includes.infinite-scroll-footer', [
          'paginator' => $data,
          'paginationId' => 'collectionsPagination',
          'sentinelId' => 'collectionsSentinel',
          'loaderId' => 'collectionsLoader',
          'errorId' => 'collectionsError',
          'endId' => 'collectionsEnd',
          'statusId' => 'collectionsStatus',
          'loadMoreId' => 'collectionsLoadMore',
          'retryId' => 'collectionsRetry',
          'itemLabel' => 'collections',
        ])
      </div>

      @else
      <!-- Col MD -->
      <div class="col-md-12">
        <h3 class="mt-0 fw-light">
          {{ __('misc.no_results_found') }}
        </h3>
      </div><!-- /COL MD -->
      @endif

    </div><!-- row -->
  </div><!-- container wrap-ui -->
</section>
@endsection

@section('javascript')
<script type="text/javascript">
(function() {
  "use strict";
  if (window.ImagineInfiniteScroll && document.getElementById('collectionsGridContainer')) {
    window.ImagineInfiniteScroll.create({
      containerSelector: '#collectionsGridContainer',
      itemSelector: '.collection-card-item',
      paginationSelector: '#collectionsPagination',
      sentinelSelector: '#collectionsSentinel',
      loaderSelector: '#collectionsLoader',
      errorSelector: '#collectionsError',
      endSelector: '#collectionsEnd',
      statusSelector: '#collectionsStatus',
      loadMoreBtnSelector: '#collectionsLoadMore',
      retryBtnSelector: '#collectionsRetry',
      currentPage: {{ $data->currentPage() }},
      hasMore: {{ $data->hasMorePages() ? 'true' : 'false' }},
      nextPage: {{ $data->hasMorePages() ? ($data->currentPage() + 1) : 'null' }}
    });
  }
})();
</script>
@endsection