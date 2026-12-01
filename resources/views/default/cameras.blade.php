@extends('layouts.app')

@section('title'){{ $title.' - ' }}@endsection

@section('content')
<section class="section section-sm">

<div class="container">
  <div class="row">

    <div class="col-lg-12 py-5">
      <h1 class="mb-0 text-break">
        {{ ucfirst($camera) }}
      </h1>

      <p class="lead text-muted mt-0">
        {{trans('misc.photos_taken_with_this_camera' )}} ({{$total}})
      </p>

      </div>

<!-- Col MD -->
<div class="col-md-12">

	@if ($images->total() != 0)

    <div class="dataResult">
       @include('includes.images')
       @include('includes.infinite-scroll-footer', ['paginator' => $images, 'itemLabel' => 'prompts'])
     </div>

	  @else
	   		<h3 class="mt-0 fw-light">
	    		{{ trans('misc.no_results_found') }}
	    	</h3>
	  @endif

 </div><!-- /COL MD -->
</div><!-- row -->
 </div><!-- container wrap-ui -->
</section>
@endsection

@section('javascript')
<script type="text/javascript">
(function($) {
  "use strict";
  $('#imagesFlex').flexImages({ rowHeight: 320 });
  if (window.ImagineInfiniteScroll && document.getElementById('imagesFlex')) {
    window.ImagineInfiniteScroll.create({
      containerSelector: '#imagesFlex',
      itemSelector: '.item',
      currentPage: {{ $images->currentPage() }},
      hasMore: {{ $images->hasMorePages() ? 'true' : 'false' }},
      nextPage: {{ $images->hasMorePages() ? ($images->currentPage() + 1) : 'null' }}
    });
  }
})(jQuery);
</script>
@endsection
