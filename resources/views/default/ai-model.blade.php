@extends('layouts.app')

@php
  $modelContent = $modelContent ?? \App\Models\AiModelContent::getBySlug($slug ?? \Illuminate\Support\Str::slug($modelName), $modelName);
@endphp

@section('title'){{ !empty($modelContent->seo_title) ? $modelContent->seo_title . ' - ' : ($modelName . ' - AI Prompts - ') }}@endsection
@section('description_custom'){{ !empty($modelContent->meta_description) ? $modelContent->meta_description . ' - ' : ('Explore ' . number_format($images->total()) . ' curated, tested AI prompts designed for ' . $modelName . '. Generate high-end commercial product visuals.') }}@endsection
@section('keywords_custom'){{ !empty($modelContent->meta_keywords) ? $modelContent->meta_keywords . ',' : (strtolower($modelName) . ' prompts, ' . strtolower($modelName) . ' ai photography, ai product photography, commercial prompts') }}@endsection

@section('content')
<section class="section section-sm">
  <div class="container">

    {{-- Hero Section --}}
    <div class="col-lg-12 py-5">
      <h1 class="mb-0">
        @if (!empty($modelContent->page_title))
          {!! $modelContent->page_title !!}
        @else
          {{ $modelName }} - <span style="color: #00d690;">AI Prompts</span>
        @endif
      </h1>

      @if (!empty($otherModels) && count($otherModels) > 1)
        <div class="my-3 d-flex flex-wrap gap-1">
          @foreach ($otherModels as $other)
            <a href="{{ url('ai-model', $other['slug']) }}" 
               class="mb-2 btn btn-sm rounded-pill {{ $other['active'] ? 'btn-custom text-white' : 'btn-outline-custom btn-tags' }} px-4 me-1">
              {{ $other['name'] }}
            </a>
          @endforeach
        </div>
      @endif

      <p class="lead text-muted mt-0">
        @if (!empty($modelContent->hero_lead))
          {{ $modelContent->hero_lead }}
        @else
          Explore <span style="color: #00d690;font-weight: bold;">{{ number_format($images->total()) }}</span> curated, tested AI prompts designed for {{ $modelName }}. Generate high-end commercial visuals with tested prompts for {{ $modelName }}.
        @endif
      </p>
    </div>

    <!-- Col MD -->
    <div class="col-md-12">
      <div class="row">

        @if ($images->total() != 0)
          <div class="dataResult">
            @include('includes.images')
            @include('includes.infinite-scroll-footer', ['paginator' => $images, 'itemLabel' => 'prompts'])
          </div>
        @else
          <h3 class="mt-0 fw-light">
            {{ __('misc.no_results_found') }}
          </h3>
        @endif

      </div><!-- row -->
    </div><!-- col-md-12 -->

  </div><!-- container -->
</section>
@endsection

@section('javascript')
<script type="text/javascript">
(function($) {
  "use strict";

  $('#imagesFlex').flexImages({ rowHeight: 580 });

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
