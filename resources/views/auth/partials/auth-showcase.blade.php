<div class="col-sm-6 px-0 d-none d-sm-flex bg-auth position-relative overflow-hidden">
  <div class="bg-auth-overlay d-flex flex-column justify-content-between p-4 p-lg-5 w-100 h-100 text-white position-relative">
    <div>
      <a href="{{ url('/') }}" class="d-inline-flex align-items-center text-white text-decoration-none small fw-semibold opacity-75 auth-back-link">
        <i class="bi bi-arrow-left me-2"></i> Back to Imagine Buddy
      </a>
    </div>

    <div class="my-auto py-4" style="max-width: 440px;">
      <span class="badge rounded-pill px-3 py-2 mb-3 fw-semibold" style="background: rgba(255, 255, 255, 0.14); backdrop-filter: blur(6px); border: 1px solid rgba(255, 255, 255, 0.2); font-size: 12px;">
        <i class="bi bi-stars text-warning me-1"></i> Commercial AI Photography Platform
      </span>
      <h2 class="fw-bold mb-3" style="font-size: clamp(1.5rem, 2.3vw, 2.1rem); line-height: 1.25; letter-spacing: -0.02em;">
        Turn ordinary product photos into studio-grade campaigns
      </h2>
      <p class="mb-4 opacity-75" style="font-size: 0.95rem; line-height: 1.6;">
        Built for e-commerce brands, Amazon sellers, and creative agencies using ChatGPT &amp; Google Gemini.
      </p>

      <ul class="list-unstyled mb-0 d-grid gap-2" style="font-size: 0.9rem;">
        <li class="d-flex align-items-center gap-2">
          <i class="bi bi-check-circle-fill text-success flex-shrink-0"></i>
          <span>{{ isset($settings->daily_limit_prompts) && $settings->daily_limit_prompts == 0 ? 'Unlimited' : ($settings->daily_limit_prompts ?? 5) }} free adaptive prompt copies every day</span>
        </li>
        <li class="d-flex align-items-center gap-2">
          <i class="bi bi-check-circle-fill text-success flex-shrink-0"></i>
          <span>Studio lighting, camera lens &amp; framing parameters</span>
        </li>
        <li class="d-flex align-items-center gap-2">
          <i class="bi bi-check-circle-fill text-success flex-shrink-0"></i>
          <span>Save collections &amp; download ready-to-use AI skills</span>
        </li>
      </ul>
    </div>

    <div class="d-flex align-items-center gap-2 small opacity-75">
      <i class="bi bi-shield-check"></i>
      <span>Free forever &bull; No credit card required</span>
    </div>
  </div>
</div>
