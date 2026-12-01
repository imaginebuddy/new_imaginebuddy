@php
  $homeContent = $homeContent ?? \App\Models\HomepageSetting::getSettings();
@endphp
@if (isset($featuredPromptCollections) && $featuredPromptCollections->isNotEmpty())
<section class="section py-4 py-md-5 latest-photoshoots-section position-relative border-top border-bottom">
  <div class="container px-3 px-md-4">
    <div class="btn-block text-center mb-4 mb-md-5">
      <h2 class="m-0 fw-bold title-custom" style="font-size: clamp(1.45rem, 3.2vw, 1.85rem);">
        {{ $homeContent->getVal('prompts_heading', 'Featured Prompt Collections') }}
      </h2>
      <p class="text-muted mt-2 mx-auto small-on-mobile" style="max-width: 680px; font-size: 0.98rem; line-height: 1.6;">
        {{ $homeContent->getVal('prompts_subheading', 'Curated, production-tested AI prompt sets built for e-commerce brands, marketplaces, and commercial product campaigns.') }}
      </p>
    </div>

    <div class="row g-3 g-md-4">
      @foreach ($featuredPromptCollections->take(6) as $collection)
        @include('includes.prompt-collection-card', ['collection' => $collection])
      @endforeach
    </div>

    <div class="w-100 d-block text-center mt-4 mt-md-5">
      <a href="{{ url('prompts') }}" class="btn btn-main rounded-pill btn-custom px-4 px-md-5 py-2.5 arrow shadow-sm fw-semibold">
        Explore All Prompt Collections
      </a>
    </div>
  </div>
</section>
@endif
