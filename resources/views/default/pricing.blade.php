@extends('layouts.app')

@php
  $pageSettings = $pageSettings ?? \App\Models\WebsitePageSetting::getByKey('pricing');
@endphp

@section('title'){{ !empty($pageSettings->seo_title) ? $pageSettings->seo_title . ' - ' : __('misc.pricing') . ' - ' }}@endsection
@if (!empty($pageSettings->meta_description))
@section('description_custom'){{ $pageSettings->meta_description . ' - ' }}@endsection
@endif
@if (!empty($pageSettings->meta_keywords))
@section('keywords_custom'){{ $pageSettings->meta_keywords . ',' }}@endsection
@endif

@section('css')
<style type="text/css">
:root {
  --pricing-bg: transparent;
  --pricing-card-bg: #ffffff;
  --pricing-card-border: #e2e8f0;
  --pricing-pro-card-bg: #ffffff;
  --pricing-pro-card-border: #0f172a;
  --pricing-pro-badge-bg: #0f172a;
  --pricing-pro-badge-text: #ffffff;
  --pricing-text-primary: #0f172a;
  --pricing-text-secondary: #334155;
  --pricing-text-muted: #64748b;
  --pricing-text-disabled: #94a3b8;
  --pricing-hero-badge-bg: rgba(245, 158, 11, 0.12);
  --pricing-hero-badge-border: rgba(245, 158, 11, 0.3);
  --pricing-hero-badge-text: #0f172a;
  --pricing-badge-bg: #f1f5f9;
  --pricing-badge-text: #334155;
  --pricing-badge-border: #e2e8f0;
  --pricing-daily-badge-bg: #fef3c7;
  --pricing-daily-badge-border: #fde68a;
  --pricing-daily-badge-text: #92400e;
  --pricing-save-badge-bg: #d1fae5;
  --pricing-save-badge-border: #a7f3d0;
  --pricing-save-badge-text: #065f46;
  --pricing-btn-pro-bg: #0f172a;
  --pricing-btn-pro-text: #ffffff;
  --pricing-btn-pro-border: #0f172a;
  --pricing-btn-pro-hover: #1e293b;
  --pricing-btn-free-bg: transparent;
  --pricing-btn-free-text: #0f172a;
  --pricing-btn-free-border: #0f172a;
  --pricing-btn-free-hover: #f1f5f9;
  --pricing-section-alt-bg: #f8fafc;
  --pricing-table-header-bg: #0f172a;
  --pricing-table-row-bg: #ffffff;
  --pricing-table-alt-row-bg: #f8fafc;
  --pricing-table-highlight-bg: #f0fdf4;
  --pricing-table-border: #e2e8f0;
  --pricing-faq-card-bg: #ffffff;
  --pricing-faq-border: #e2e8f0;
  --pricing-faq-button-bg: #ffffff;
  --pricing-faq-body-text: #475569;
  --pricing-modal-box-bg: #f8fafc;
  --pricing-modal-box-border: #e2e8f0;
}

[data-bs-theme="dark"] {
  --pricing-bg: transparent;
  --pricing-card-bg: #1a1e24;
  --pricing-card-border: rgba(255, 255, 255, 0.12);
  --pricing-pro-card-bg: #1e2530;
  --pricing-pro-card-border: var(--color-default, {{ $settings->color_default }});
  --pricing-pro-badge-bg: var(--color-default, {{ $settings->color_default }});
  --pricing-pro-badge-text: #051b11;
  --pricing-text-primary: #f8fafc;
  --pricing-text-secondary: #e2e8f0;
  --pricing-text-muted: #94a3b8;
  --pricing-text-disabled: #64748b;
  --pricing-hero-badge-bg: rgba(245, 158, 11, 0.16);
  --pricing-hero-badge-border: rgba(245, 158, 11, 0.4);
  --pricing-hero-badge-text: #f8fafc;
  --pricing-badge-bg: rgba(255, 255, 255, 0.08);
  --pricing-badge-text: #e2e8f0;
  --pricing-badge-border: rgba(255, 255, 255, 0.14);
  --pricing-daily-badge-bg: rgba(245, 158, 11, 0.18);
  --pricing-daily-badge-border: rgba(245, 158, 11, 0.4);
  --pricing-daily-badge-text: #fbbf24;
  --pricing-save-badge-bg: rgba(16, 185, 129, 0.18);
  --pricing-save-badge-border: rgba(16, 185, 129, 0.4);
  --pricing-save-badge-text: #34d399;
  --pricing-btn-pro-bg: var(--color-default, {{ $settings->color_default }});
  --pricing-btn-pro-text: #051b11;
  --pricing-btn-pro-border: var(--color-default, {{ $settings->color_default }});
  --pricing-btn-pro-hover: var(--color-default, {{ $settings->color_default }});
  --pricing-btn-free-bg: transparent;
  --pricing-btn-free-text: #f8fafc;
  --pricing-btn-free-border: rgba(255, 255, 255, 0.35);
  --pricing-btn-free-hover: rgba(255, 255, 255, 0.1);
  --pricing-section-alt-bg: #14171b;
  --pricing-table-header-bg: #0f1317;
  --pricing-table-row-bg: #1a1e24;
  --pricing-table-alt-row-bg: #161a20;
  --pricing-table-highlight-bg: rgba(0, 214, 144, 0.08);
  --pricing-table-border: rgba(255, 255, 255, 0.08);
  --pricing-faq-card-bg: #1a1e24;
  --pricing-faq-border: rgba(255, 255, 255, 0.1);
  --pricing-faq-button-bg: #1a1e24;
  --pricing-faq-body-text: #cbd5e1;
  --pricing-modal-box-bg: #161a20;
  --pricing-modal-box-border: rgba(255, 255, 255, 0.12);
}

/* Typography & Hero */
.pricing-hero-section {
  padding-top: 110px !important;
}
.pricing-hero-badge {
  background: var(--pricing-hero-badge-bg);
  border: 1px solid var(--pricing-hero-badge-border);
  max-width: 100%;
}
.pricing-hero-badge-text {
  color: var(--pricing-hero-badge-text);
  font-size: 0.85rem;
}
.pricing-hero-stars {
  font-size: 0.78rem;
  gap: 2px;
}
@media (max-width: 575.98px) {
  .pricing-hero-badge {
    padding: 5px 12px !important;
    gap: 0.35rem !important;
  }
  .pricing-hero-badge-text {
    font-size: 0.775rem;
    line-height: 1.3;
  }
  .pricing-hero-stars {
    font-size: 0.68rem;
    gap: 1.5px;
  }
}
.pricing-hero-title {
  color: var(--pricing-text-primary);
  font-size: clamp(2rem, 4vw, 3.25rem);
  letter-spacing: -0.02em;
}
.pricing-hero-subtitle {
  color: var(--pricing-text-muted);
  font-size: 1.15rem;
  line-height: 1.6;
}
.pricing-toggle-label {
  color: var(--pricing-text-primary) !important;
}
.text-color-default,
.text-theme-default,
.text-mint {
  color: var(--color-default, {{ $settings->color_default }}) !important;
}

/* Base Pricing Cards */
.pricing-card {
  background-color: var(--pricing-card-bg) !important;
  border-color: var(--pricing-card-border) !important;
  color: var(--pricing-text-secondary);
  transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.pricing-card:hover {
  transform: translateY(-4px);
}
.pricing-pro-card {
  background-color: var(--pricing-pro-card-bg) !important;
  border: 2px solid var(--pricing-pro-card-border) !important;
  color: var(--pricing-text-secondary);
  transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.pricing-pro-card:hover {
  transform: translateY(-4px);
}
[data-bs-theme="dark"] .pricing-pro-card {
  box-shadow: 0 10px 30px -5px rgba(0, 214, 144, 0.2) !important;
}

.pricing-title {
  color: var(--pricing-text-primary) !important;
}
.pricing-subtitle {
  color: var(--pricing-text-muted) !important;
}
.pricing-bullet-text {
  color: var(--pricing-text-secondary);
  font-size: 0.95rem;
  line-height: 1.5;
}
.pricing-bullet-strong {
  color: var(--pricing-text-primary);
  font-weight: 600;
}
.pricing-disabled-item {
  color: var(--pricing-text-disabled);
}
.pricing-disabled-text {
  color: var(--pricing-text-disabled) !important;
  font-size: 0.95rem;
}
.pricing-disabled-icon {
  color: var(--pricing-text-disabled) !important;
}

/* Badges */
.pricing-badge {
  background-color: var(--pricing-badge-bg) !important;
  color: var(--pricing-badge-text) !important;
  border: 1px solid var(--pricing-badge-border) !important;
}
.pricing-pro-badge {
  background-color: var(--pricing-pro-badge-bg) !important;
  color: var(--pricing-pro-badge-text) !important;
}
.pricing-daily-badge {
  background-color: var(--pricing-daily-badge-bg) !important;
  border: 1px solid var(--pricing-daily-badge-border) !important;
  color: var(--pricing-daily-badge-text) !important;
  white-space: normal;
  display: inline-block;
  line-height: 1.4;
}
.pricing-save-badge {
  background-color: var(--pricing-save-badge-bg) !important;
  border: 1px solid var(--pricing-save-badge-border) !important;
  color: var(--pricing-save-badge-text) !important;
  white-space: normal;
  display: inline-block;
  line-height: 1.4;
}

/* Buttons */
.pricing-btn-pro {
  background-color: var(--pricing-btn-pro-bg) !important;
  color: var(--pricing-btn-pro-text) !important;
  border: 1px solid var(--pricing-btn-pro-border) !important;
  transition: all 0.2s ease;
}
.pricing-btn-pro:hover {
  background-color: var(--pricing-btn-pro-hover) !important;
  border-color: var(--pricing-btn-pro-hover) !important;
  color: var(--pricing-btn-pro-text) !important;
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}
.pricing-btn-free {
  background-color: var(--pricing-btn-free-bg) !important;
  color: var(--pricing-btn-free-text) !important;
  border: 1px solid var(--pricing-btn-free-border) !important;
  transition: all 0.2s ease;
}
.pricing-btn-free:hover {
  background-color: var(--pricing-btn-free-hover) !important;
  color: var(--pricing-btn-free-text) !important;
  transform: translateY(-2px);
}

/* Section Backgrounds */
.pricing-section-alt {
  background-color: var(--pricing-section-alt-bg) !important;
  border-color: var(--pricing-table-border) !important;
}

/* Comparison Table */
.pricing-table-wrap {
  background-color: var(--pricing-table-row-bg) !important;
  border: 1px solid var(--pricing-table-border) !important;
}
.pricing-table {
  color: var(--pricing-text-secondary);
}
.pricing-th {
  background-color: var(--pricing-table-header-bg) !important;
  color: #ffffff !important;
  border-color: var(--pricing-table-border) !important;
}
.pricing-th-pro {
  background-color: var(--color-default, {{ $settings->color_default }}) !important;
  color: #051b11 !important;
  border-color: var(--color-default, {{ $settings->color_default }}) !important;
  font-weight: 700;
}
.pricing-table td {
  border-color: var(--pricing-table-border) !important;
}
.pricing-table-title {
  color: var(--pricing-text-primary) !important;
}
.pricing-table-val {
  color: var(--pricing-text-muted) !important;
}
.pricing-table-pro-val {
  background-color: var(--pricing-table-highlight-bg) !important;
  color: var(--pricing-text-primary) !important;
}

/* FAQ Accordion */
.pricing-faq-card {
  background-color: var(--pricing-faq-card-bg) !important;
  border: 1px solid var(--pricing-faq-border) !important;
}
.pricing-faq-btn {
  background-color: var(--pricing-faq-button-bg) !important;
  color: var(--pricing-text-primary) !important;
  box-shadow: none !important;
}
.pricing-faq-btn:not(.collapsed) {
  background-color: var(--pricing-faq-button-bg) !important;
  color: var(--pricing-text-primary) !important;
}
[data-bs-theme="dark"] .pricing-faq-btn::after {
  filter: invert(1) brightness(1.5);
}
.pricing-faq-body {
  color: var(--pricing-faq-body-text) !important;
}
.pricing-faq-body ul {
  list-style-type: disc !important;
  padding-left: 1.5rem !important;
  margin-top: 0.5rem;
  margin-bottom: 0.75rem;
}
.pricing-faq-body ol {
  list-style-type: decimal !important;
  padding-left: 1.5rem !important;
  margin-top: 0.5rem;
  margin-bottom: 0.75rem;
}
.pricing-faq-body ul > li {
  list-style-type: disc !important;
  margin-bottom: 0.4rem;
  line-height: 1.65;
}
.pricing-faq-body ol > li {
  list-style-type: decimal !important;
  margin-bottom: 0.4rem;
  line-height: 1.65;
}
.pricing-faq-body li::marker {
  color: var(--color-default, #00d690);
}

/* Closing CTA Card */
.pricing-closing-card {
  background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
  border: 1px solid rgba(255, 255, 255, 0.12) !important;
}

/* Checkout Modal */
.pricing-modal-content {
  background-color: var(--pricing-card-bg) !important;
  color: var(--pricing-text-primary) !important;
  border: 1px solid var(--pricing-card-border) !important;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25) !important;
}
.pricing-modal-header {
  border-bottom: 1px solid var(--pricing-modal-box-border) !important;
}
.pricing-modal-box {
  background-color: var(--pricing-modal-box-bg) !important;
  border: 1px solid var(--pricing-modal-box-border) !important;
  color: var(--pricing-text-primary) !important;
}
.pricing-modal-title {
  color: var(--pricing-text-primary) !important;
}
.pricing-modal-text {
  color: var(--pricing-text-primary) !important;
}
.pricing-modal-muted {
  color: var(--pricing-text-muted) !important;
}
.payment-method-card {
  background-color: var(--pricing-modal-box-bg);
  border: 1.5px solid var(--pricing-modal-box-border) !important;
  transition: all 0.2s ease-in-out;
  cursor: pointer;
}
.payment-method-card:hover {
  border-color: rgba(16, 185, 129, 0.5) !important;
  background-color: rgba(16, 185, 129, 0.02) !important;
}
.payment-method-card.active,
.payment-method-card:has(input[type="radio"]:checked) {
  border-color: #10b981 !important;
  background-color: rgba(16, 185, 129, 0.04) !important;
  box-shadow: 0 0 0 1px #10b981, 0 4px 12px rgba(16, 185, 129, 0.08);
}
.payment-method-card .form-check-input {
  cursor: pointer;
  width: 1.15em;
  height: 1.15em;
}
.payment-method-card .form-check-input:checked {
  background-color: #10b981;
  border-color: #10b981;
}
.letter-spacing-1 {
  letter-spacing: 0.05em;
}
.checkout-modal-footer {
  margin-top: auto;
  padding-top: 0.75rem;
}
.checkout-trust-badges {
  font-size: 0.72rem;
  color: var(--pricing-text-muted);
  gap: 0.5rem;
  line-height: 1.2;
}
.trust-badge-item {
  display: inline-flex;
  align-items: center;
  white-space: nowrap;
}
.trust-badge-dot {
  opacity: 0.4;
  font-size: 0.65rem;
}

/* Mobile Optimizations */
@media (max-width: 767.98px) {
  .pricing-hero-section {
    padding-top: 95px !important;
  }
  .pricing-hero-title {
    font-size: 1.85rem !important;
    line-height: 1.25 !important;
  }
  .pricing-hero-subtitle {
    font-size: 1rem !important;
  }
  .pricing-card, .pricing-pro-card {
    padding: 1.5rem 1.25rem !important;
  }
  .pricing-daily-badge, .pricing-save-badge {
    font-size: 0.76rem !important;
    padding: 6px 10px !important;
  }
  .pricing-table-scroll {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }
  .pricing-closing-card {
    padding: 2.25rem 1.25rem !important;
  }
}
</style>
@endsection

@section('content')
@php
  $isIndia = Helper::isIndia();
  $curr = Helper::currentCurrency();
  $testimonials = $testimonials ?? \App\Models\Testimonial::active()->ordered()->get();
  $clientLogos = $clientLogos ?? \App\Models\ClientLogo::active()->ordered()->get();
  $totalUsers = $totalUsers ?? cache()->remember('active_users_count', 3600, fn() => \App\Models\User::where('status', 'active')->count());
@endphp

<section class="section section-sm pricing-hero-section pb-5" style="padding-top: 110px !important;">
  <div class="container">

    @if (session('error'))
      <div class="alert alert-danger alert-dismissible fade show mt-3 shadow-sm rounded-3" role="alert">
        <i class="bi-exclamation-triangle me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    @if (session('success'))
      <div class="alert alert-success alert-dismissible fade show mt-3 shadow-sm rounded-3" role="alert">
        <i class="bi-check2 me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <!-- HERO HEADER SECTION -->
    <div class="row justify-content-center">
      <div class="col-lg-9 col-md-11 text-center py-4">
        
        <!-- Social Proof Pill Badge -->
        <div class="pricing-hero-badge d-inline-flex flex-wrap align-items-center justify-content-center gap-1 gap-sm-2 px-2.5 px-sm-3 py-1.5 rounded-pill mb-3 shadow-xs">
          <div class="d-inline-flex align-items-center gap-1 flex-shrink-0">
            <div class="d-inline-flex text-warning pricing-hero-stars">
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
            </div>
            <strong class="pricing-hero-badge-text">4.9 / 5<span class="d-none d-sm-inline"> Rating</span></strong>
          </div>
          <span class="pricing-hero-bullet text-muted opacity-50">&bull;</span>
          <span class="pricing-hero-badge-text fw-medium">
            {{ $pageSettings->getExtra('hero_badge_text') ?: ('Trusted by ' . number_format($totalUsers) . '+ Creators, Ecom Brands & Agencies') }}
          </span>
        </div>

        <h1 class="pricing-hero-title fw-bold mb-3">
          {!! !empty($pageSettings->page_title) ? $pageSettings->page_title : 'Studio-Grade AI Photoshoots <br class="d-none d-md-block"><span class="text-color-default font-serif-italic">For Less Than a Cup of Coffee</span>' !!}
        </h1>
        <p class="pricing-hero-subtitle mx-auto mb-4" style="max-width: 680px;">
          {{ !empty($pageSettings->subtitle) ? $pageSettings->subtitle : 'Unlock 100 daily production-grade AI prompts with camera lenses, studio lighting recipes, multi-angle variations, and full commercial client rights.' }}
        </p>

        <!-- Monthly / Yearly Billing Toggle Switch -->
        <div class="d-flex justify-content-center align-items-center mb-2">
          <div class="form-check form-switch form-switch-md flex-row d-flex align-items-center p-0 m-0">
            <label class="c-pointer fw-semibold pricing-toggle-label fs-6" for="plan">{{ __('misc.monthly') }}</label>
            <input class="form-check-input mx-3" value="mo" type="checkbox" id="plan" style="cursor: pointer; width: 48px; height: 26px;">
            <label class="c-pointer fw-semibold pricing-toggle-label fs-6 d-flex align-items-center" for="plan">
              {{ __('misc.yearly') }}
              <span class="badge bg-success text-white rounded-pill ms-2 px-2.5 py-1 font-monospace" style="font-size: 0.72rem; letter-spacing: 0.3px;">
                {{ $pageSettings->getExtra('save_badge_text', 'SAVE UP TO 48%') }}
              </span>
            </label>
          </div>
        </div>

      </div>
    </div><!-- row -->

    <!-- PRICING CARDS ROW -->
    <div class="row justify-content-center g-4 mb-5">

      <!-- FREE STARTER CARD -->
      <div class="col-lg-4 col-md-6 col-12">
        <div class="card h-100 rounded-4 shadow-sm p-4 border pricing-card position-relative">
          <div class="card-header py-3 bg-transparent border-bottom-0 text-center">
            <span class="w-100 mb-2 d-block">
              <span class="badge rounded-pill pricing-badge px-3 py-1.5 fw-semibold">Free Forever</span>
            </span>
            <h2 class="my-0 fw-bold pricing-title">Starter Free</h2>
            <p class="pricing-subtitle small mt-2 mb-0">Explore and try basic AI photography prompts</p>
          </div>
          <div class="card-body d-flex flex-column">
            <div class="text-center mb-4">
              <div class="h1 pricing-title my-0">
                <sup class="h4 fw-bold lh-1">{{ $curr['symbol'] }}</sup>0
                <small class="pricing-subtitle fw-light f-size-18">/forever</small>
              </div>
              <div class="mt-2">
                <span class="badge pricing-badge rounded-pill px-3 py-1 small fw-normal">
                  No credit card required
                </span>
              </div>
            </div>

            <ul class="list-unstyled mb-4 flex-grow-1">
              <li class="mb-3 d-flex align-items-center">
                <i class="bi bi-check2 text-success fs-5 me-2 flex-shrink-0"></i>
                <span class="pricing-bullet-text">Access to all <strong class="pricing-bullet-strong">Free AI Prompts</strong></span>
              </li>
              <li class="mb-3 d-flex align-items-center">
                <i class="bi bi-check2 text-success fs-5 me-2 flex-shrink-0"></i>
                <span class="pricing-bullet-text">Copy up to <strong class="pricing-bullet-strong">{{ isset($settings->daily_limit_prompts) && $settings->daily_limit_prompts == 0 ? trans('admin.unlimited') : ($settings->daily_limit_prompts ?? 3) }} free prompts</strong> / day</span>
              </li>
              <li class="mb-3 d-flex align-items-center">
                <i class="bi bi-check2 text-success fs-5 me-2 flex-shrink-0"></i>
                <span class="pricing-bullet-text">Up to <strong class="pricing-bullet-strong">{{ isset($settings->daily_limit_downloads) && $settings->daily_limit_downloads == 0 ? trans('admin.unlimited') : ($settings->daily_limit_downloads ?? 3) }} free photo downloads</strong> / day</span>
              </li>
              <li class="mb-3 d-flex align-items-center">
                <i class="bi bi-check2 text-success fs-5 me-2 flex-shrink-0"></i>
                <span class="pricing-bullet-text">Compatible with Midjourney, Gemini & ChatGPT</span>
              </li>
              <li class="mb-3 d-flex align-items-center pricing-disabled-item">
                <i class="bi bi-x fs-4 pricing-disabled-icon me-2 flex-shrink-0"></i>
                <span class="text-decoration-line-through pricing-disabled-text">Unlock Premium AI Prompts</span>
              </li>
              <li class="mb-3 d-flex align-items-center pricing-disabled-item">
                <i class="bi bi-x fs-4 pricing-disabled-icon me-2 flex-shrink-0"></i>
                <span class="text-decoration-line-through pricing-disabled-text">Studio Camera & Lens Parameters (85mm, f/1.4)</span>
              </li>
              <li class="mb-3 d-flex align-items-center pricing-disabled-item">
                <i class="bi bi-x fs-4 pricing-disabled-icon me-2 flex-shrink-0"></i>
                <span class="text-decoration-line-through pricing-disabled-text">High-Resolution Pro Downloads (100/day)</span>
              </li>
              <li class="mb-3 d-flex align-items-center pricing-disabled-item">
                <i class="bi bi-x fs-4 pricing-disabled-icon me-2 flex-shrink-0"></i>
                <span class="text-decoration-line-through pricing-disabled-text">Commercial Client License</span>
              </li>
            </ul>

            <div class="mt-auto">
              @if (!auth()->check())
                <a href="{{ url('register') }}" class="w-100 btn btn-lg pricing-btn-free rounded-pill py-3 fw-semibold">
                  Get Started Free
                </a>
              @elseif (!$getSubscription)
                <button type="button" class="w-100 btn btn-lg btn-outline-secondary rounded-pill py-3 fw-semibold disabled" disabled>
                  <i class="bi bi-check2 me-1"></i> Current Plan
                </button>
              @else
                <button type="button" class="w-100 btn btn-lg btn-outline-secondary rounded-pill py-3 fw-semibold disabled" disabled>
                  Free Tier
                </button>
              @endif
            </div>

          </div>
        </div>
      </div>

      <!-- PRO PLAN CARD 1: PRO PHOTOGRAPHY PLAN -->
      @php
        $planPro = \App\Models\Plans::where('plan_id', 'pro_149')->whereStatus('1')->first() ?: $plans->where('plan_id', 'pro_149')->first();
      @endphp
      @if ($planPro)
        @php
          $isCurrentProPlan = auth()->check() && $getSubscription && ($getSubscription->stripe_price == $planPro->plan_id || preg_replace('/_(month|year).*$/', '', $getSubscription->stripe_price) == $planPro->plan_id);
          $proMonthlyPrice = $isIndia ? ($planPro->price_inr ?: 284.00) : ($planPro->price ?: 3.00);
          $proYearlyPrice  = $isIndia ? ($planPro->price_year_inr ?: 2550.00) : ($planPro->price_year ?: 27.00);
          $proPlanDiscount = Helper::calculateSubscriptionDiscount($proMonthlyPrice, $proYearlyPrice);
          $proDailyMonthlyPrice = number_format($proMonthlyPrice / 30, 2);
          $proDailyYearlyPrice  = number_format($proYearlyPrice / 365, 2);
        @endphp
        <div class="col-lg-4 col-md-6 col-12">
          <div class="card h-100 rounded-4 p-4 position-relative pricing-pro-card shadow-sm border">
            
            <div class="card-header py-3 bg-transparent border-bottom-0 text-center">
              <span class="w-100 mb-2 d-block">
                <span class="badge rounded-pill bg-dark text-white px-3 py-1.5 shadow-sm fw-semibold">
                  PRO PHOTOGRAPHY
                </span>
              </span>
              <h2 class="my-0 fw-bold pricing-title">
                {{ $planPro->name }}
                @if ($proPlanDiscount > 0)
                  <small class="badge bg-success rounded-pill display-none planYearly fs-small align-middle ms-1">
                    {{ $proPlanDiscount }}% {{ __('misc.discount') }}
                  </small>
                @endif
              </h2>
              <p class="pricing-subtitle small mt-2 mb-0">Unlimited creative prompt copies &amp; photoshoot concepts</p>
            </div>

            <div class="card-body d-flex flex-column">
              
              <!-- Pricing & Micro-Pricing Banner -->
              <div class="text-center mb-4">
                <!-- Monthly Price -->
                <div class="planMonthly">
                  <div class="h1 pricing-title my-0">
                    <sup class="h4 fw-bold lh-1">{{ $curr['symbol'] }}</sup><span>{{ $isIndia ? number_format($proMonthlyPrice, 0) : number_format($proMonthlyPrice, 2) }}</span>
                    <small class="pricing-subtitle fw-light f-size-18">/{{ __('misc.mo') }}</small>
                  </div>
                  <div class="mt-2">
                    <span class="badge pricing-daily-badge rounded-pill px-3 py-1.5 fw-bold" style="font-size: 0.82rem;">
                      <i class="bi bi-lightning-charge-fill text-warning me-1"></i> Just {{ $curr['symbol'] }}{{ $proDailyMonthlyPrice }}/day &bull; Less than a coffee
                    </span>
                  </div>
                </div>

                <!-- Yearly Price -->
                <div class="planYearly display-none">
                  <div class="h1 pricing-title my-0">
                    <sup class="h4 fw-bold lh-1">{{ $curr['symbol'] }}</sup><span>{{ $isIndia ? number_format($proYearlyPrice, 0) : number_format($proYearlyPrice, 2) }}</span>
                    <small class="pricing-subtitle fw-light f-size-18">/{{ __('misc.yr') }}</small>
                  </div>
                  <div class="mt-2">
                    <span class="badge pricing-save-badge rounded-pill px-3 py-1.5 fw-bold" style="font-size: 0.82rem;">
                      <i class="bi bi-check-circle-fill me-1"></i> Best Value &bull; Just {{ $curr['symbol'] }}{{ $proDailyYearlyPrice }}/day &bull; 2 Months Free
                    </span>
                  </div>
                </div>
              </div>

              <!-- High-Converting Benefit Bullets -->
              <ul class="list-unstyled mb-4 flex-grow-1">
                <li class="mb-3 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-success fs-5 me-2 flex-shrink-0"></i>
                  <span class="pricing-bullet-text"><strong class="pricing-bullet-strong">Unlock &amp; copy ALL Premium AI Prompts</strong> (100% Unlocked)</span>
                </li>
                <li class="mb-3 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-success fs-5 me-2 flex-shrink-0"></i>
                  <span class="pricing-bullet-text">Copy up to <strong class="pricing-bullet-strong">{{ $planPro->download_limits ?: 100 }} prompts per day</strong></span>
                </li>
                <li class="mb-3 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-success fs-5 me-2 flex-shrink-0"></i>
                  <span class="pricing-bullet-text"><strong class="pricing-bullet-strong">{{ number_format($planPro->downloads_per_month ?: 3000) }} High-Res Downloads</strong> / mo</span>
                </li>
                <li class="mb-3 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-success fs-5 me-2 flex-shrink-0"></i>
                  <span class="pricing-bullet-text"><strong class="pricing-bullet-strong">Studio Camera &amp; Lighting Parameters</strong> (85mm, f/1.4, Profoto)</span>
                </li>
                <li class="mb-3 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-success fs-5 me-2 flex-shrink-0"></i>
                  <span class="pricing-bullet-text"><strong class="pricing-bullet-strong">100% Commercial Client License</strong> (Ads &amp; Stores)</span>
                </li>
                <li class="mb-3 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-success fs-5 me-2 flex-shrink-0"></i>
                  <span class="pricing-bullet-text">Compatible with <strong class="pricing-bullet-strong">Midjourney, Gemini &amp; ChatGPT</strong></span>
                </li>
                <li class="mb-3 d-flex align-items-center pricing-disabled-item">
                  <i class="bi bi-x fs-4 pricing-disabled-icon me-2 flex-shrink-0"></i>
                  <span class="text-decoration-line-through pricing-disabled-text">AI Skills Library ZIP Downloads</span>
                </li>
              </ul>

              <!-- CTA Button -->
              <div class="mt-auto">
                <a
                  data-plan-id="{{ $planPro->plan_id }}"
                  data-plan-name="{{ str_ends_with(strtolower(trim($planPro->name)), 'plan') ? $planPro->name : __('misc.plan_name', ['plan' => $planPro->name]) }}"
                  data-price="{{ Helper::formatPrice($proMonthlyPrice, $curr['code']) }}"
                  data-price-total="{{ Helper::formatPrice($proMonthlyPrice, $curr['code'], true) }}"
                  data-price-gross="{{ $proMonthlyPrice }}"
                  data-price-year="{{ Helper::formatPrice($proYearlyPrice, $curr['code']) }}"
                  data-price-year-gross="{{ $proYearlyPrice }}"
                  data-price-year-total="{{ Helper::formatPrice($proYearlyPrice, $curr['code'], true) }}"
                  href="@auth javascript:void(0); @else{{ url('/login') }}@endauth"
                  @if (auth()->check()) data-bs-toggle="modal" data-bs-target="#checkout" @endif
                  class="w-100 btn btn-lg rounded-pill py-3 fw-bold pricing-btn-pro shadow-sm">
                  @if ($isCurrentProPlan)
                    <i class="bi bi-check2 me-1"></i> {{ __('misc.active') }} (Switch)
                  @else
                    <i class="bi bi-stars me-1"></i> Get Pro Photography
                  @endif
                </a>
                <small class="pricing-subtitle d-block text-center mt-2" style="font-size: 0.8rem;">
                  <i class="bi bi-shield-lock text-success me-1"></i> 256-Bit SSL Secure Checkout &bull; Cancel Anytime
                </small>
              </div>

            </div>
          </div>
        </div>
      @endif

      <!-- PRO PLAN CARD 2: PRO PHOTOGRAPHY + AI SKILLS ACCESS -->
      @php
        $planSkills = \App\Models\Plans::where('plan_id', 'pro_skills_399')->whereStatus('1')->first() ?: $plans->where('skills_download_access', 1)->first();
      @endphp
      @if ($planSkills)
        @php
          $isCurrentSkillsPlan = auth()->check() && $getSubscription && ($getSubscription->stripe_price == $planSkills->plan_id || preg_replace('/_(month|year).*$/', '', $getSubscription->stripe_price) == $planSkills->plan_id);
          $sMonthlyPrice = $isIndia ? ($planSkills->price_inr ?: 399.00) : ($planSkills->price ?: 9.00);
          $sYearlyPrice  = $isIndia ? ($planSkills->price_year_inr ?: 3590.00) : ($planSkills->price_year ?: 89.00);
          $sPlanDiscount = Helper::calculateSubscriptionDiscount($sMonthlyPrice, $sYearlyPrice);
          $sDailyMonthlyPrice = number_format($sMonthlyPrice / 30, 2);
          $sDailyYearlyPrice  = number_format($sYearlyPrice / 365, 2);
        @endphp
        <div class="col-lg-4 col-md-12 col-12">
          <div class="card h-100 rounded-4 p-4 position-relative pricing-pro-card shadow-lg border border-2 border-success">
            
            <!-- Most Popular / Best Value Badge -->
            <div class="card-header py-3 bg-transparent border-bottom-0 text-center">
              <span class="w-100 mb-2 d-block">
                <span class="badge rounded-pill bg-success text-white px-3 py-1.5 shadow-sm fw-bold">
                  <i class="bi bi-stars me-1"></i> ALL-IN-ONE &bull; BEST VALUE
                </span>
              </span>
              <h2 class="my-0 fw-bold pricing-title">
                {{ $planSkills->name }}
                @if ($sPlanDiscount > 0)
                  <small class="badge bg-success rounded-pill display-none planYearly fs-small align-middle ms-1">
                    {{ $sPlanDiscount }}% {{ __('misc.discount') }}
                  </small>
                @endif
              </h2>
              <p class="pricing-subtitle small mt-2 mb-0">All Pro photography features + full AI Skills Library ZIP download access</p>
            </div>

            <div class="card-body d-flex flex-column">
              
              <!-- Pricing & Micro-Pricing Banner -->
              <div class="text-center mb-4">
                <!-- Monthly Price -->
                <div class="planMonthly">
                  <div class="h1 pricing-title my-0">
                    <sup class="h4 fw-bold lh-1">{{ $curr['symbol'] }}</sup><span>{{ $isIndia ? number_format($sMonthlyPrice, 0) : number_format($sMonthlyPrice, 2) }}</span>
                    <small class="pricing-subtitle fw-light f-size-18">/{{ __('misc.mo') }}</small>
                  </div>
                  <div class="mt-2">
                    <span class="badge pricing-daily-badge rounded-pill px-3 py-1.5 fw-bold" style="font-size: 0.82rem;">
                      <i class="bi bi-lightning-charge-fill text-warning me-1"></i> Just {{ $curr['symbol'] }}{{ $sDailyMonthlyPrice }}/day &bull; {{ $isIndia ? 'Complete Agency Blueprint' : 'Less than lunch' }}
                    </span>
                  </div>
                </div>

                <!-- Yearly Price -->
                <div class="planYearly display-none">
                  <div class="h1 pricing-title my-0">
                    <sup class="h4 fw-bold lh-1">{{ $curr['symbol'] }}</sup><span>{{ $isIndia ? number_format($sYearlyPrice, 0) : number_format($sYearlyPrice, 2) }}</span>
                    <small class="pricing-subtitle fw-light f-size-18">/{{ __('misc.yr') }}</small>
                  </div>
                  <div class="mt-2">
                    <span class="badge pricing-save-badge rounded-pill px-3 py-1.5 fw-bold" style="font-size: 0.82rem;">
                      <i class="bi bi-piggy-bank-fill text-success me-1"></i> Just {{ $curr['symbol'] }}{{ $sDailyYearlyPrice }}/day &bull; {{ $sPlanDiscount }}% OFF
                    </span>
                  </div>
                </div>
              </div>

              <!-- Bullet Points Updated as Requested -->
              <ul class="list-unstyled mb-4 flex-grow-1">
                <li class="mb-3 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-success fs-5 me-2 flex-shrink-0"></i>
                  <span class="pricing-bullet-text"><strong class="pricing-bullet-strong">All Pro Photography Prompts Included</strong> (100 copies/day, 3,000 photo downloads/mo)</span>
                </li>
                <li class="mb-3 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-success fs-5 me-2 flex-shrink-0"></i>
                  <span class="pricing-bullet-text"><strong class="pricing-bullet-strong">Unlimited On-Demand Access to All Problem-Specific AI Skills</strong> (Download Individual ZIPs Anytime)</span>
                </li>
                <li class="mb-3 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-success fs-5 me-2 flex-shrink-0"></i>
                  <span class="pricing-bullet-text"><strong class="pricing-bullet-strong">Zero Per-Skill Fees</strong> — Every New Weekly Skill Included</span>
                </li>
                <li class="mb-3 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-success fs-5 me-2 flex-shrink-0"></i>
                  <span class="pricing-bullet-text">Art-Direction Blueprints for <strong class="pricing-bullet-strong">Claude, Midjourney, Kling, Flux &amp; Gemini</strong></span>
                </li>
                <li class="mb-3 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-success fs-5 me-2 flex-shrink-0"></i>
                  <span class="pricing-bullet-text"><strong class="pricing-bullet-strong">100% Commercial Client License</strong></span>
                </li>
                <li class="mb-3 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-success fs-5 me-2 flex-shrink-0"></i>
                  <span class="pricing-bullet-text"><strong class="pricing-bullet-strong">VIP Priority Creative Support</strong></span>
                </li>
              </ul>

              <!-- CTA Button -->
              <div class="mt-auto">
                <a
                  data-plan-id="{{ $planSkills->plan_id }}"
                  data-plan-name="{{ str_ends_with(strtolower(trim($planSkills->name)), 'plan') ? $planSkills->name : __('misc.plan_name', ['plan' => $planSkills->name]) }}"
                  data-price="{{ Helper::formatPrice($sMonthlyPrice, $curr['code']) }}"
                  data-price-total="{{ Helper::formatPrice($sMonthlyPrice, $curr['code'], true) }}"
                  data-price-gross="{{ $sMonthlyPrice }}"
                  data-price-year="{{ Helper::formatPrice($sYearlyPrice, $curr['code']) }}"
                  data-price-year-gross="{{ $sYearlyPrice }}"
                  data-price-year-total="{{ Helper::formatPrice($sYearlyPrice, $curr['code'], true) }}"
                  href="@auth javascript:void(0); @else{{ url('/login') }}@endauth"
                  @if (auth()->check()) data-bs-toggle="modal" data-bs-target="#checkout" @endif
                  class="w-100 btn btn-lg rounded-pill py-3 fw-bold btn-success shadow-sm">
                  @if ($isCurrentSkillsPlan)
                    <i class="bi bi-check2 me-1"></i> Current Plan
                  @else
                    <i class="bi bi-stars me-1"></i> Get Pro + Skills Access
                  @endif
                </a>
                <small class="pricing-subtitle d-block text-center mt-2" style="font-size: 0.8rem;">
                  <i class="bi bi-shield-lock text-success me-1"></i> 256-Bit SSL Secure Checkout &bull; Instant Download Access &bull; Cancel Anytime
                </small>
              </div>

            </div>
          </div>
        </div>
      @endif

    </div><!-- pricing cards row -->

    <!-- DONE-FOR-YOU STUDIO FALLBACK BANNER -->
    <div class="row justify-content-center mt-5 mb-5 pt-3">
      <div class="col-12">
        <div class="p-4 p-md-5 rounded-4 shadow-sm position-relative overflow-hidden" style="background: linear-gradient(135deg, #062e24 0%, #064e3b 50%, #022c22 100%); border: 1px solid rgba(16, 185, 129, 0.35);">
          <div class="row align-items-center g-4">
            <div class="col-lg-8 text-center text-lg-start">
              <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill mb-3" style="background: rgba(16, 185, 129, 0.22); border: 1px solid rgba(16, 185, 129, 0.45); width: fit-content;">
                <i class="bi bi-briefcase-fill" style="color: #34d399; font-size: 0.78rem;"></i>
                <span class="text-white fw-bold" style="font-size: 0.72rem; letter-spacing: 0.05em; line-height: 1;">NATIVE DONE-FOR-YOU STUDIO</span>
              </div>
              <h4 class="text-white fw-bolder mb-2 fs-3" style="letter-spacing: -0.3px;">
                Need finished product photos or video ads without touching AI tools?
              </h4>
              <p class="text-white-50 mb-0" style="font-size: 0.95rem; line-height: 1.6;">
                Explore ImagineBuddy Done-For-You Studio Packages — send raw phone photos and receive studio-rendered commercial visual campaigns in 48 hours.
              </p>
            </div>
            <div class="col-lg-4 text-center text-lg-end">
              <a href="{{ url('hire') }}" class="btn btn-lg rounded-pill px-4 py-3 fw-bold shadow text-nowrap" style="background: #10b981; color: #ffffff; border: none; font-size: 1rem; transition: transform 0.2s, background-color 0.2s;" onmouseover="this.style.background='#059669'" onmouseout="this.style.background='#10b981'">
                Explore Studio Packages &rarr;
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="d-block text-center w-100 fst-italic mb-4">
      <small class="pricing-subtitle">
        <i class="bi bi-info-circle me-1"></i> {{ __('misc.prices_and_includes_tax', ['currency' => $curr['code']]) }}
      </small>
    </div>

  </div><!-- container -->
</section>

<!-- CLIENT LOGOS SLIDER SECTION -->
@if (isset($clientLogos) && $clientLogos->isNotEmpty())
  <div class="mb-5">
    @include('includes.client-logos-slider', ['clientLogos' => $clientLogos])
  </div>
@endif

<!-- VISUAL TRANSFORMATION PROOF: BEFORE / AFTER SHOWCASE -->
<div class="mb-5">
  @include('includes.transformation-section')
</div>

<!-- COMPARE PLANS & FEATURE MATRIX -->
@include('includes.compare-plans-matrix', ['matrixHeading' => $pageSettings->getExtra('table_heading', 'Compare Plans & Feature Matrix')])

<!-- CREATOR TESTIMONIALS SLIDER SECTION -->
@if (isset($testimonials) && $testimonials->isNotEmpty())
  <section class="section py-5 py-large testimonials-section border-bottom">
    <div class="container">
      <div class="text-center mb-5">
        <span class="badge rounded-pill pricing-badge px-3 py-1.5 fw-bold text-uppercase mb-2" style="font-size: 0.75rem;">
          <i class="bi bi-chat-heart text-warning me-1"></i> REAL STORIES
        </span>
        <h2 class="display-6 fw-bold title-custom mb-3">{{ __('misc.creators_testimonials_heading') }}</h2>
        <p class="pricing-hero-subtitle lead mx-auto" style="max-width: 620px;">
          {{ __('misc.creators_testimonials_subtitle') }}
        </p>
      </div>

      @include('includes.testimonials-slider', ['testimonials' => $testimonials])
    </div>
  </section>
@endif

<!-- MODERNIZED OBJECTION-BUSTING AI PHOTOSHOOT FAQS -->
<section class="section py-5 py-large faq-section position-relative pricing-section-alt border-bottom" id="pricingFaq">
  <div class="container">
    <div class="row g-4 g-lg-5">
      
      <!-- Left Column: FAQ Sticky Header -->
      <div class="col-12 col-lg-5">
        <div class="faq-sticky-header">
          <span class="badge rounded-pill pricing-badge px-3 py-2 fw-bold text-uppercase mb-3" style="font-size: 0.75rem; letter-spacing: 0.5px;">
            HAVE QUESTIONS?
          </span>
          <h2 class="display-5 fw-bold title-custom mb-4" style="line-height: 1.15;">
            Frequently Asked <br>
            <span class="font-serif-italic text-color-default">Questions</span>
          </h2>
          <p class="pricing-hero-subtitle lead mb-3" style="font-size: 1.05rem;">
            Everything you need to know about our studio prompts and subscription before getting started.
          </p>
          <p class="pricing-subtitle small">
            Have a different question? <a href="{{ url('contact') }}" class="title-custom fw-bold text-decoration-underline">Contact our support team</a>.
          </p>
        </div>
      </div>

      <!-- Right Column: Accordion Items -->
      <div class="col-12 col-lg-7">
        <div class="accordion" id="pricingFaqAccordion">

          <!-- FAQ 1 -->
          <div class="card border-0 rounded-4 mb-3 shadow-xs overflow-hidden pricing-faq-card">
            <h2 class="accordion-header" id="headingFaq1">
              <button class="accordion-button pricing-faq-btn fw-bold fs-6 py-3 px-4" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq1" aria-expanded="true" aria-controls="collapseFaq1">
                Do these prompts work on Midjourney, ChatGPT, and Google Gemini?
              </button>
            </h2>
            <div id="collapseFaq1" class="accordion-collapse collapse show" aria-labelledby="headingFaq1" data-bs-parent="#pricingFaqAccordion">
              <div class="accordion-body px-4 pb-4 pt-1 pricing-faq-body" style="line-height: 1.7;">
                Yes! Every single prompt in our library is thoroughly tested and optimized for all leading image models, including <strong>Midjourney (v6+)</strong>, <strong>Google Gemini / Imagen 3</strong>, and <strong>ChatGPT / DALL·E 3</strong>. Each prompt includes recommended aspect ratios, stylize parameters, and lighting recipes so you get consistent, artifact-free studio results on your very first generation.
              </div>
            </div>
          </div>

          <!-- FAQ 2 -->
          <div class="card border-0 rounded-4 mb-3 shadow-xs overflow-hidden pricing-faq-card">
            <h2 class="accordion-header" id="headingFaq2">
              <button class="accordion-button collapsed pricing-faq-btn fw-bold fs-6 py-3 px-4" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq2" aria-expanded="false" aria-controls="collapseFaq2">
                Why should I get ImagineBuddy Pro instead of writing my own prompts?
              </button>
            </h2>
            <div id="collapseFaq2" class="accordion-collapse collapse" aria-labelledby="headingFaq2" data-bs-parent="#pricingFaqAccordion">
              <div class="accordion-body px-4 pb-4 pt-1 pricing-faq-body" style="line-height: 1.7;">
                Writing realistic commercial prompts from scratch typically takes hours of trial-and-error, wasted AI generation credits, and often results in fake, plastic-looking renders. Our prompt recipes are engineered by professional commercial photographers with exact optical physics (focal lengths like 85mm f/1.4, sensor sizes, Profoto softbox diffusion, and reflection management) giving you instant magazine-quality results without guesswork.
              </div>
            </div>
          </div>

          <!-- FAQ 3 -->
          <div class="card border-0 rounded-4 mb-3 shadow-xs overflow-hidden pricing-faq-card">
            <h2 class="accordion-header" id="headingFaq3">
              <button class="accordion-button collapsed pricing-faq-btn fw-bold fs-6 py-3 px-4" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq3" aria-expanded="false" aria-controls="collapseFaq3">
                Can I use generated images for commercial client work and paid ads?
              </button>
            </h2>
            <div id="collapseFaq3" class="accordion-collapse collapse" aria-labelledby="headingFaq3" data-bs-parent="#pricingFaqAccordion">
              <div class="accordion-body px-4 pb-4 pt-1 pricing-faq-body" style="line-height: 1.7;">
                Absolutely. The Pro Photography Plan includes a full commercial license. You can freely use all generated visuals in commercial client campaigns, social media advertisements, Shopify or Amazon storefronts, billboards, and print collateral with zero royalties and no attribution required.
              </div>
            </div>
          </div>

          <!-- FAQ 4 -->
          <div class="card border-0 rounded-4 mb-3 shadow-xs overflow-hidden pricing-faq-card">
            <h2 class="accordion-header" id="headingFaq4">
              <button class="accordion-button collapsed pricing-faq-btn fw-bold fs-6 py-3 px-4" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq4" aria-expanded="false" aria-controls="collapseFaq4">
                How does the daily limit of 100 prompts work?
              </button>
            </h2>
            <div id="collapseFaq4" class="accordion-collapse collapse" aria-labelledby="headingFaq4" data-bs-parent="#pricingFaqAccordion">
              <div class="accordion-body px-4 pb-4 pt-1 pricing-faq-body" style="line-height: 1.7;">
                As a Pro subscriber, you receive 100 prompt copies every single day, covering both free and premium prompts. Your limit resets automatically each day at midnight, giving you virtually unlimited headroom for client brainstorming, brand campaigns, and rapid creative iteration.
              </div>
            </div>
          </div>

          <!-- FAQ 5 -->
          <div class="card border-0 rounded-4 mb-3 shadow-xs overflow-hidden pricing-faq-card">
            <h2 class="accordion-header" id="headingFaq5">
              <button class="accordion-button collapsed pricing-faq-btn fw-bold fs-6 py-3 px-4" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq5" aria-expanded="false" aria-controls="collapseFaq5">
                Can I cancel anytime? How does cancellation work?
              </button>
            </h2>
            <div id="collapseFaq5" class="accordion-collapse collapse" aria-labelledby="headingFaq5" data-bs-parent="#pricingFaqAccordion">
              <div class="accordion-body px-4 pb-4 pt-1 pricing-faq-body" style="line-height: 1.7;">
                Yes, there are zero commitments and no contracts. You can cancel your subscription in seconds with a single click directly from your Account Dashboard. If you cancel, your Pro access and downloads remain fully active until the end of your current billing period.
              </div>
            </div>
          </div>

        </div><!-- /.accordion -->
      </div>
    </div>
  </div>
</section>

<!-- FINAL RISK-FREE CLOSING CTA CARD -->
<section class="section py-5 py-large">
  <div class="container">
    <div class="card border-0 rounded-4 p-4 p-md-5 text-white text-center shadow-lg position-relative overflow-hidden pricing-closing-card">
      
      <!-- Background subtle glow -->
      <div class="position-absolute top-50 start-50 translate-middle w-100 h-100" style="background: radial-gradient(circle at center, rgba(56, 189, 248, 0.12) 0%, transparent 70%); pointer-events: none;"></div>

      <div class="position-relative z-1 py-3" style="max-width: 680px; margin: 0 auto;">
        <span class="badge rounded-pill bg-light text-dark px-3 py-1.5 fw-bold mb-3 shadow-xs" style="font-size: 0.8rem;">
          <i class="bi bi-stars text-warning me-1"></i> RISK-FREE CREATIVE FREEDOM
        </span>
        <h2 class="display-5 fw-bold text-white mb-3">
          {{ $pageSettings->getExtra('cta_title', 'Ready to Create Studio-Grade Visuals?') }}
        </h2>
        <p class="lead text-white-50 mb-4" style="font-size: 1.15rem; line-height: 1.6;">
          {{ $pageSettings->getExtra('cta_subtitle', 'Join ' . number_format($totalUsers) . '+ creators, brands, and agencies elevating their photography for just ' . $curr['symbol'] . ($isIndia ? '8' : '0.10') . '/day.') }}
        </p>

        @if ($plans->whereDownloadableContent('images')->count() > 0)
          @php
            $firstPlan = $plans->whereDownloadableContent('images')->first();
            $mPrice = $isIndia ? ($firstPlan->price_inr ?: 284.00) : ($firstPlan->price ?: 3.00);
            $yPrice = $isIndia ? ($firstPlan->price_year_inr ?: 2550.00) : ($firstPlan->price_year ?: 27.00);
          @endphp
          <div class="mb-4">
            <a
              data-plan-id="{{ $firstPlan->plan_id }}"
              data-plan-name="{{ str_ends_with(strtolower(trim($firstPlan->name)), 'plan') ? $firstPlan->name : __('misc.plan_name', ['plan' => $firstPlan->name]) }}"
              data-price="{{ Helper::formatPrice($mPrice, $curr['code']) }}"
              data-price-total="{{ Helper::formatPrice($mPrice, $curr['code'], true) }}"
              data-price-gross="{{ $mPrice }}"
              data-price-year="{{ Helper::formatPrice($yPrice, $curr['code']) }}"
              data-price-year-gross="{{ $yPrice }}"
              data-price-year-total="{{ Helper::formatPrice($yPrice, $curr['code'], true) }}"
              href="@auth javascript:void(0); @else{{ url('/login') }}@endauth"
              @if (auth()->check()) data-bs-toggle="modal" data-bs-target="#checkout" @endif
              class="btn btn-warning btn-lg rounded-pill px-5 py-3 fw-bold text-dark shadow">
              <i class="bi bi-stars me-1"></i> {{ $pageSettings->getExtra('cta_btn_text', 'Get Started with Pro Today') }}
            </a>
          </div>
        @endif

        <!-- Trust Badges Strip -->
        <div class="row g-2 justify-content-center align-items-center pt-2">
          <div class="col-auto">
            <span class="small text-white-50 d-inline-flex align-items-center">
              <i class="bi bi-shield-check text-success me-1"></i> 256-Bit SSL Checkout
            </span>
          </div>
          <div class="col-auto d-none d-sm-inline text-white-50">&bull;</div>
          <div class="col-auto">
            <span class="small text-white-50 d-inline-flex align-items-center">
              <i class="bi bi-arrow-repeat text-info me-1"></i> {{ $pageSettings->getExtra('cta_guarantee', 'Cancel anytime with one click. No questions asked.') }}
            </span>
          </div>
          <div class="col-auto d-none d-sm-inline text-white-50">&bull;</div>
          <div class="col-auto">
            <span class="small text-white-50 d-inline-flex align-items-center">
              <i class="bi bi-lightning-charge-fill text-warning me-1"></i> Instant Activation
            </span>
          </div>
          <div class="col-auto d-none d-sm-inline text-white-50">&bull;</div>
          <div class="col-auto">
            <span class="small text-white-50 d-inline-flex align-items-center">
              <i class="bi bi-check-circle-fill text-primary me-1"></i> 1-Click Cancel Anytime
            </span>
          </div>
          <div class="col-auto d-none d-sm-inline text-white-50">&bull;</div>
          <div class="col-auto">
            <span class="small text-white-50 d-inline-flex align-items-center">
              <i class="bi bi-briefcase-fill text-info me-1"></i> Commercial Rights
            </span>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- CHECKOUT MODAL (For Logged-in Users) -->
@if (auth()->check())
<div class="modal fade" tabindex="-1" id="checkout">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-fullscreen-sm-down">
    <div class="modal-content rounded-4 border-0 shadow-lg pricing-modal-content overflow-hidden">
      
      <!-- Modal Header -->
      <div class="modal-header pricing-modal-header px-4 py-3 align-items-center">
        <div class="d-flex align-items-center gap-3">
          <div class="d-flex align-items-center justify-content-center rounded-circle bg-success-subtle text-success" style="width: 40px; height: 40px; font-size: 1.15rem;">
            <i class="bi bi-shield-lock-fill"></i>
          </div>
          <div>
            <h5 class="modal-title fw-bold pricing-modal-title mb-0 lh-1">{{ __('misc.checkout') }}</h5>
            <small class="pricing-modal-muted" style="font-size: 0.78rem;">Safe, 256-bit encrypted checkout</small>
          </div>
        </div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-4">
        <form method="post" action="{{url('buy/subscription')}}" id="formBuySubscription">
          @csrf

          <input type="hidden" id="interval" name="interval" value="month">
          <input type="hidden" id="planId" name="plan" value="">

          <div class="row g-4 align-items-stretch">

            <!-- Payment Options Column -->
            <div class="col-md-6 d-flex flex-column">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="pricing-modal-text text-uppercase fw-bold small letter-spacing-1">{{ __('misc.payments_options') }}</span>
                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0.5" style="font-size: 0.68rem; font-weight: 600;">
                  <i class="bi bi-patch-check-fill me-1"></i> Instant Activation
                </span>
              </div>

              @php
                $allGateways = PaymentGateways::whereEnabled('1')->whereSubscription('1')->orderBy('type', 'DESC')->get();
                if ($isIndia) {
                  $availableGateways = $allGateways->filter(function($p) {
                    return $p->name === 'Razorpay';
                  });
                } else {
                  // International: Allow Razorpay (Card) and PayPal/Stripe (if enabled)
                  $availableGateways = $allGateways->filter(function($p) {
                    return in_array($p->name, ['Razorpay', 'PayPal', 'Stripe']);
                  });
                }
              @endphp

              <div class="payment-methods-list mb-3">
                @forelse ($availableGateways as $payment)
                  <label class="payment-method-card d-block p-3 mb-2.5 rounded-3 border @if($loop->first) active @endif" for="payment_radio{{$payment->id}}">
                    <div class="d-flex align-items-start gap-3">
                      <div class="pt-1">
                        <input name="payment_gateway" value="{{$payment->id}}" id="payment_radio{{$payment->id}}" class="form-check-input radio-bws m-0" type="radio" @if($loop->first) checked @endif>
                      </div>
                      <div class="flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                          <span class="fw-bold pricing-modal-text d-flex align-items-center gap-2">
                            <img class="rounded" src="{{ url('public/img/payments', $payment->logo) }}" height="22" style="max-height: 22px; width: auto;" alt="{{ $payment->name }}" />
                            <span>{{ $payment->name }}</span>
                          </span>
                          @if ($payment->name == 'Razorpay')
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0.5" style="font-size: 0.68rem; font-weight: 600;">Preferred</span>
                          @endif
                        </div>

                        <small class="pricing-modal-muted d-block mb-2 lh-sm" style="font-size: 0.78rem;">
                          @if ($payment->name == 'Razorpay')
                            @if ($isIndia)
                              UPI (GPay, PhonePe, Paytm), RuPay, Cards & NetBanking
                            @else
                              Credit / Debit Cards (Visa, Mastercard, Amex)
                            @endif
                          @elseif ($payment->name == 'PayPal')
                            PayPal Balance, Linked Bank Accounts & Cards
                          @elseif ($payment->type == 'card')
                            {{ __('misc.debit_credit_card') }}
                          @endif
                        </small>

                        <!-- Method Badges -->
                        <div class="d-flex flex-wrap gap-1 align-items-center">
                          @if ($payment->name == 'Razorpay' && $isIndia)
                            <span class="badge bg-secondary-subtle text-secondary border py-0.5 px-1.5" style="font-size: 0.65rem; font-weight: 500;">UPI / QR</span>
                            <span class="badge bg-secondary-subtle text-secondary border py-0.5 px-1.5" style="font-size: 0.65rem; font-weight: 500;">GPay</span>
                            <span class="badge bg-secondary-subtle text-secondary border py-0.5 px-1.5" style="font-size: 0.65rem; font-weight: 500;">PhonePe</span>
                            <span class="badge bg-secondary-subtle text-secondary border py-0.5 px-1.5" style="font-size: 0.65rem; font-weight: 500;">Paytm</span>
                            <span class="badge bg-secondary-subtle text-secondary border py-0.5 px-1.5" style="font-size: 0.65rem; font-weight: 500;">Cards</span>
                            <span class="badge bg-secondary-subtle text-secondary border py-0.5 px-1.5" style="font-size: 0.65rem; font-weight: 500;">NetBanking</span>
                          @elseif ($payment->name == 'Razorpay' && !$isIndia)
                            <span class="badge bg-secondary-subtle text-secondary border py-0.5 px-1.5" style="font-size: 0.65rem; font-weight: 500;">Visa</span>
                            <span class="badge bg-secondary-subtle text-secondary border py-0.5 px-1.5" style="font-size: 0.65rem; font-weight: 500;">Mastercard</span>
                            <span class="badge bg-secondary-subtle text-secondary border py-0.5 px-1.5" style="font-size: 0.65rem; font-weight: 500;">Amex</span>
                          @elseif ($payment->name == 'PayPal')
                            <span class="badge bg-secondary-subtle text-secondary border py-0.5 px-1.5" style="font-size: 0.65rem; font-weight: 500;">PayPal</span>
                            <span class="badge bg-secondary-subtle text-secondary border py-0.5 px-1.5" style="font-size: 0.65rem; font-weight: 500;">Credit/Debit</span>
                          @endif
                        </div>
                      </div>
                    </div>
                  </label>
                @empty
                  @if ($isIndia)
                    <div class="alert alert-warning py-2 mb-2 small">
                      <i class="bi bi-exclamation-triangle me-1"></i> Razorpay gateway is currently unavailable.
                    </div>
                  @else
                    <div class="alert alert-warning py-2 mb-2 small">
                      <i class="bi bi-exclamation-triangle me-1"></i> Payment gateway is currently unavailable.
                    </div>
                  @endif
                @endforelse
              </div>

              @php
                $authUser = auth()->user();
                $allCountries = \App\Models\Countries::orderBy('country_name')->get();
                $userCountryId = $authUser->countries_id;
                if (!$userCountryId) {
                  $detectedCode = \App\Helper::resolveUserCountry();
                  $detectedCountry = $allCountries->firstWhere('country_code', $detectedCode);
                  $userCountryId = $detectedCountry ? $detectedCountry->id : null;
                }
                $hasCompleteBilling = !empty($authUser->name)
                  && !empty($userCountryId)
                  && !empty($authUser->address)
                  && !empty($authUser->city)
                  && !empty($authUser->zip)
                  && (!$isIndia || !empty($authUser->state));
              @endphp

              <!-- Billing Details (For Valid Tax / Export Invoice) -->
              <div class="p-3 rounded-3 border mb-3 pricing-modal-box">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="pricing-modal-text text-uppercase fw-bold small letter-spacing-1">
                    <i class="bi bi-person-vcard me-1 text-success"></i> Billing Details (For Invoice)
                  </span>
                  @if ($hasCompleteBilling)
                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold" id="toggleBillingFields">Edit</button>
                  @endif
                </div>

                @if ($hasCompleteBilling)
                  <div id="billingSummaryBox" class="small pricing-modal-muted lh-sm mb-1">
                    <div class="fw-semibold pricing-modal-text">
                      {{ $authUser->name }}@if($authUser->company) ({{ $authUser->company }})@endif
                    </div>
                    <div>{{ $authUser->address }}, {{ $authUser->city }} {{ $authUser->zip }}</div>
                    <div>
                      @if($authUser->state){{ $authUser->state }}, @endif{{ $authUser->country()->country_name ?? '' }}
                      @if($authUser->customer_gstin) • GSTIN: <span class="font-monospace">{{ $authUser->customer_gstin }}</span>@endif
                    </div>
                  </div>
                @endif

                <div id="billingFieldsWrap" class="@if($hasCompleteBilling) d-none @endif mt-2">
                  <div class="row g-2">
                    <div class="col-12">
                      <input type="text" name="billing_name" class="form-control form-control-sm" placeholder="Full Name / Legal Name *" value="{{ $authUser->name }}" required maxlength="100">
                    </div>
                    <div class="col-sm-6">
                      <select name="billing_country_id" id="billingCountrySelect" class="form-select form-select-sm" required>
                        <option value="">Select Country *</option>
                        @foreach ($allCountries as $country)
                          <option value="{{ $country->id }}" data-code="{{ strtoupper($country->country_code) }}" @if($userCountryId == $country->id) selected @endif>{{ $country->country_name }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="col-sm-6" id="billingStateIndiaWrap" @if(!$isIndia) style="display:none;" @endif>
                      <select name="billing_state" id="billingStateSelect" class="form-select form-select-sm">
                        <option value="">Select State (India) *</option>
                        @foreach (\App\Services\TaxService::getIndianStates() as $code => $stateName)
                          <option value="{{ $stateName }}" @if($authUser->state == $stateName || $authUser->state == $code) selected @endif>{{ $code }} - {{ $stateName }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="col-sm-6" id="billingStateIntlWrap" @if($isIndia) style="display:none;" @endif>
                      <input type="text" id="billingStateIntlInput" class="form-control form-control-sm" placeholder="State / Province (Optional)" value="{{ !$isIndia ? $authUser->state : '' }}" maxlength="100">
                    </div>
                    <div class="col-12">
                      <input type="text" name="billing_address" class="form-control form-control-sm" placeholder="Billing Street Address *" value="{{ $authUser->address }}" required maxlength="255">
                    </div>
                    <div class="col-6">
                      <input type="text" name="billing_city" class="form-control form-control-sm" placeholder="City *" value="{{ $authUser->city }}" required maxlength="100">
                    </div>
                    <div class="col-6">
                      <input type="text" name="billing_zip" class="form-control form-control-sm" placeholder="Postal / ZIP Code *" value="{{ $authUser->zip }}" required maxlength="30">
                    </div>
                    <div class="col-sm-6">
                      <input type="text" name="billing_company" class="form-control form-control-sm" placeholder="Company Name (Optional)" value="{{ $authUser->company }}" maxlength="150">
                    </div>
                    <div class="col-sm-6" id="billingGstinWrap" @if(!$isIndia) style="display:none;" @endif>
                      <input type="text" name="billing_gstin" class="form-control form-control-sm text-uppercase" placeholder="GSTIN (Optional)" value="{{ $authUser->customer_gstin }}" maxlength="15">
                    </div>
                  </div>
                </div>
              </div>

              <!-- Buyer Protection Guarantee Card -->
              <div class="p-3 rounded-3 mt-auto" style="background: rgba(16, 185, 129, 0.05); border: 1px dashed rgba(16, 185, 129, 0.3);">
                <div class="d-flex align-items-center gap-2 mb-1">
                  <i class="bi bi-shield-check text-success fs-5"></i>
                  <span class="fw-bold pricing-modal-text small">Safe &amp; Protected Checkout</span>
                </div>
                <small class="pricing-modal-muted d-block lh-sm" style="font-size: 0.74rem;">
                  Your payment is processed through RBI &amp; PCI-DSS compliant secure gateways. Card details are never stored on our servers.
                </small>
              </div>

            </div>

            <!-- Order Summary Column -->
            <div class="col-md-6 d-flex flex-column">
              <div class="p-3.5 p-lg-4 rounded-4 border pricing-modal-box flex-grow-1 d-flex flex-column">
                <div>
                  <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <span class="pricing-modal-text text-uppercase fw-bold small letter-spacing-1">{{ __('misc.order_summary') }}</span>
                    <span class="badge bg-light text-muted border py-1 px-2" style="font-size: 0.7rem; font-weight: 500;">
                      <i class="bi bi-receipt me-1 text-success"></i> GST Invoice
                    </span>
                  </div>

                  <!-- Plan Header Banner -->
                  <div class="p-3 rounded-3 mb-3" style="background: rgba(15, 23, 42, 0.03); border: 1px solid var(--pricing-modal-box-border);">
                    <div class="d-flex align-items-center justify-content-between">
                      <div>
                        <span class="d-block fw-bold fs-6 pricing-modal-text" id="summaryPlan"></span>
                        <small class="planMonthly pricing-modal-muted"><i class="bi bi-arrow-repeat me-1 text-success"></i>{{ __('misc.billed_monthly') }}</small>
                        <small class="planYearly display-none pricing-modal-muted"><i class="bi bi-arrow-repeat me-1 text-success"></i>{{ __('misc.billed_yearly') }}</small>
                      </div>
                      <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 small">
                        Active Plan
                      </span>
                    </div>
                  </div>

                  <!-- Calculation Breakdown -->
                  <div class="mb-3">
                    <div class="d-flex align-items-center justify-content-between py-1.5">
                      <span class="pricing-modal-muted small">{{ __('misc.subtotal') }}:</span>
                      <span class="fw-semibold pricing-modal-text" id="subtotal"></span>
                    </div>

                    @if (auth()->user()->isTaxable()->count())
                      <ul class="list-unstyled p-0 m-0">
                        @foreach (auth()->user()->isTaxable() as $tax)
                          <li class="d-flex align-items-center justify-content-between py-1.5 isTaxable">
                            <span class="pricing-modal-muted small">{{ $tax->name }} {{ $tax->percentage }}%:</span>
                            <span class="percentageAppliedTax{{$loop->iteration}}" data="{{ $tax->percentage }}">
                              <span class="fw-semibold pricing-modal-text">
                                {{ $curr['symbol'] }}<span class="amount{{$loop->iteration}}"></span>
                              </span>
                            </span>
                          </li>
                        @endforeach
                      </ul>
                    @else
                      <div class="d-flex align-items-center justify-content-between py-1.5">
                        <span class="pricing-modal-muted small">
                          <i class="bi bi-shield-check me-1 text-success"></i> Taxes:
                        </span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle fw-semibold" style="font-size: 0.72rem;">
                          @if ($isIndia)
                            GST ({{ $settings->gst_percentage ?? 18 }}%) Included
                          @else
                            0% GST (Zero-Rated Export)
                          @endif
                        </span>
                      </div>
                    @endif

                    <!-- Total Due Today Row -->
                    <div class="d-flex align-items-center justify-content-between pt-2.5 mt-2 border-top">
                      <div>
                        <span class="fw-bold pricing-modal-text fs-6 d-block">{{ __('misc.total') }}:</span>
                        <small class="pricing-modal-muted" style="font-size: 0.72rem;">All taxes included</small>
                      </div>
                      <div class="text-end">
                        <span class="pricing-modal-text fs-4 fw-bolder" id="total"></span>
                        <span class="pricing-modal-muted fw-bold small ms-1">{{ $curr['code'] }}</span>
                      </div>
                    </div>
                  </div>

                  <!-- Subscription Terms Disclaimer -->
                  <div class="mb-3 p-2.5 rounded-2 bg-light-subtle border" style="font-size: 0.75rem; line-height: 1.45;">
                    <span class="pricing-modal-muted">
                      {!! __('misc.agree_subscription', [
                        'company' => $settings->company ?: $settings->title,
                        'terms' => '<a href="'.$settings->link_terms.'" target="_blank" class="text-decoration-underline pricing-modal-text fw-bold">'. __('misc.terms_services') .'</a>'
                      ]) !!}
                    </span>
                  </div>

                  <!-- Error Purchase Container -->
                  <div class="alert alert-danger py-2 display-none" id="errorPurchase">
                    <ul class="list-unstyled m-0 small" id="showErrorsPurchase"></ul>
                  </div>
                </div>

                <div class="checkout-modal-footer">
                  <!-- Submit / Pay Button -->
                  <button type="submit" class="btn btn-success btn-lg w-100 rounded-3 py-2.5 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2 mb-2" id="subscribe" style="font-size: 1.05rem;">
                    <i></i>
                    <span class="bi bi-lock-fill"></span>
                    <span>{{ __('misc.pay') }} &amp; Subscribe</span>
                  </button>

                  <!-- Trust Badges Row -->
                  <div class="checkout-trust-badges d-flex flex-wrap align-items-center justify-content-center text-center mb-1">
                    <span class="trust-badge-item">
                      <i class="bi bi-shield-lock-fill text-success me-1"></i>256-Bit SSL
                    </span>
                    <span class="trust-badge-dot">•</span>
                    <span class="trust-badge-item">
                      <i class="bi bi-lightning-charge-fill text-warning me-1"></i>Instant Access
                    </span>
                    <span class="trust-badge-dot">•</span>
                    <span class="trust-badge-item">
                      <i class="bi bi-arrow-repeat text-primary me-1"></i>Cancel Anytime
                    </span>
                  </div>

                  <!-- Cancel Dismiss Link -->
                  <div class="text-center mt-1">
                    <button type="button" class="btn btn-link text-decoration-none pricing-modal-muted small p-0 border-0 lh-sm" data-bs-dismiss="modal" style="font-size: 0.78rem;">
                      {{ __('admin.cancel') }}
                    </button>
                  </div>
                </div>

              </div>
            </div>

          </div><!-- row -->
        </form>
      </div><!-- modal-body -->

    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->
@endif

@endsection

@section('javascript')
  @auth
    <script src="{{ asset('public/js/subscription.js') }}?v={{$settings->version}}"></script>
    <script type="text/javascript">
      $(document).on('change', 'input[name="payment_gateway"]', function () {
        $('.payment-method-card').removeClass('active');
        $(this).closest('.payment-method-card').addClass('active');
      });

      $(document).on('click', '#toggleBillingFields', function () {
        $('#billingFieldsWrap').toggleClass('d-none');
      });

      var initialPageIsIndia = {{ $isIndia ? 'true' : 'false' }};

      function syncBillingCountryFields() {
        var code = ($('#billingCountrySelect option:selected').data('code') || '').toString().toUpperCase();
        if (code === 'IN') {
          $('#billingStateIndiaWrap').show();
          $('#billingGstinWrap').show();
          $('#billingStateIntlWrap').hide();
          $('#billingStateSelect').attr('name', 'billing_state');
          $('#billingStateIntlInput').removeAttr('name');
        } else {
          $('#billingStateIndiaWrap').hide();
          $('#billingGstinWrap').hide();
          $('#billingStateIntlWrap').show();
          $('#billingStateIntlInput').attr('name', 'billing_state');
          $('#billingStateSelect').removeAttr('name');
        }
      }

      $(document).on('change', '#billingCountrySelect', function () {
        syncBillingCountryFields();
        var code = ($('#billingCountrySelect option:selected').data('code') || '').toString().toUpperCase();
        var selectedIsIndia = (code === 'IN');
        if (code && selectedIsIndia !== initialPageIsIndia) {
          var url = new URL(window.location.href);
          url.searchParams.set('country', code);
          window.location.href = url.toString();
        }
      });
      $(document).ready(syncBillingCountryFields);
    </script>
  @endauth

  <script type="text/javascript">
  $(document).ready(function () {
    // Ensure default toggle state is Monthly
    $('#plan').prop('checked', false).trigger('change');
  });

  $('#plan').change(function () {
	  if ($(this).is(":checked")) {
	    $('.planMonthly').hide();
	    $('.planYearly').show();
	    $('#interval').val('year');
	  } else {
	    $('.planMonthly').show();
	    $('.planYearly').hide();
	    $('#interval').val('month');
	  }
	});
  </script>
@endsection
