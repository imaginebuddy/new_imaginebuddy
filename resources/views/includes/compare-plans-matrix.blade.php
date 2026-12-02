@php
  $isIndia = Helper::isIndia();
  $curr = Helper::currentCurrency();
  $activePlans = \App\Models\Plans::whereStatus('1')->get();
  $planPro = $activePlans->firstWhere('plan_id', 'pro_149') ?? $activePlans->first(fn($p) => !$p->skills_download_access);
  $planSkills = $activePlans->firstWhere('plan_id', 'pro_skills_399') ?? $activePlans->first(fn($p) => (bool) $p->skills_download_access);

  $freeDailyPrompts = isset($settings->daily_limit_prompts) && $settings->daily_limit_prompts == 0 ? 'Unlimited' : ($settings->daily_limit_prompts ?? 3);
  $freeDailyDownloads = isset($settings->daily_limit_downloads) && $settings->daily_limit_downloads == 0 ? 'Unlimited' : ($settings->daily_limit_downloads ?? 3);

  $proMonthly = $planPro ? ($isIndia ? ($planPro->price_inr ?: 284.00) : ($planPro->price ?: 3.00)) : ($isIndia ? 284.00 : 3.00);
  $proYearly  = $planPro ? ($isIndia ? ($planPro->price_year_inr ?: 2550.00) : ($planPro->price_year ?: 27.00)) : ($isIndia ? 2550.00 : 27.00);
  $proDailyPrompts = $planPro->download_limits ?? 100;
  $proMonthlyDownloads = $planPro->downloads_per_month ?? 3000;

  $skillsMonthly = $planSkills ? ($isIndia ? ($planSkills->price_inr ?: 399.00) : ($planSkills->price ?: 9.00)) : ($isIndia ? 399.00 : 9.00);
  $skillsYearly  = $planSkills ? ($isIndia ? ($planSkills->price_year_inr ?: 3590.00) : ($planSkills->price_year ?: 89.00)) : ($isIndia ? 3590.00 : 89.00);
  $skillsDailyPrompts = $planSkills->download_limits ?? 100;
  $skillsMonthlyDownloads = $planSkills->downloads_per_month ?? 3000;

  $formatMatrixAmt = function ($amount) use ($isIndia, $curr) {
    return $curr['symbol'] . ($isIndia ? number_format((float) $amount, 0) : rtrim(rtrim(number_format((float) $amount, 2), '0'), '.'));
  };

  $matrixHeading = $matrixHeading ?? (isset($pageSettings) ? $pageSettings->getExtra('table_heading', 'Compare Plans & Feature Matrix') : 'Compare Plans & Feature Matrix');
  $showMatrixCta = $showMatrixCta ?? false;
@endphp

<section class="section py-5 compare-plans-matrix-section border-top border-bottom">
  <div class="container px-3 px-md-4">
    <div class="text-center mb-4 mb-md-5">
      <span class="badge rounded-pill matrix-eyebrow-badge px-3 py-1.5 fw-bold text-uppercase mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">
        SIDE-BY-SIDE
      </span>
      <h2 class="display-6 fw-bold title-custom mb-3">{{ $matrixHeading }}</h2>
      <p class="text-muted lead mx-auto" style="max-width: 660px; font-size: 1rem;">
        Compare Starter Free, Prompt Plans, and AI Skills Access side by side.
      </p>
    </div>

    <!-- Mobile Scroll Hint -->
    <div class="d-lg-none text-center mb-3 text-muted small">
      <i class="bi bi-arrow-left-right text-success me-1"></i> Scroll horizontally to compare all plans
    </div>

    <div class="row justify-content-center">
      <div class="col-12 col-xl-11">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden matrix-table-wrap">
          <div class="table-responsive">
            <table class="table align-middle mb-0 matrix-table" style="font-size: 0.94rem;">
              <thead>
                <tr>
                  <th scope="col" class="py-3 ps-4 matrix-th" style="width: 34%; min-width: 220px;">Feature / Capability</th>
                  <th scope="col" class="py-3 text-center matrix-th" style="width: 20%; min-width: 145px;">
                    <div class="fw-bold">Starter Free</div>
                    <small class="fw-normal opacity-75">Free Forever</small>
                  </th>
                  <th scope="col" class="py-3 text-center matrix-th" style="width: 22%; min-width: 165px;">
                    <div class="fw-bold">{{ $planPro->name ?? 'Pro Photography' }}</div>
                    <small class="fw-normal opacity-75">Prompts Plan</small>
                  </th>
                  <th scope="col" class="py-3 text-center matrix-th-skills" style="width: 24%; min-width: 185px;">
                    <div class="fw-bold"><i class="bi bi-stars text-warning me-1"></i> {{ $planSkills->name ?? 'Pro + AI Skills' }}</div>
                    <small class="fw-normal opacity-75">Prompts + Skills</small>
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="py-3 ps-4 fw-semibold matrix-table-title">
                    <i class="bi bi-tag text-success me-2"></i> Plan Pricing (Monthly / Yearly)
                  </td>
                  <td class="text-center matrix-table-val fw-semibold">
                    {{ $curr['symbol'] }}0 <span class="small text-muted fw-normal">/forever</span>
                  </td>
                  <td class="text-center matrix-table-val fw-bold">
                    {{ $formatMatrixAmt($proMonthly) }}/mo
                    <span class="d-block small text-muted fw-normal">or {{ $formatMatrixAmt($proYearly) }}/yr</span>
                  </td>
                  <td class="text-center matrix-table-skills-val fw-bold">
                    <span class="text-success">{{ $formatMatrixAmt($skillsMonthly) }}/mo</span>
                    <span class="d-block small text-muted fw-normal">or {{ $formatMatrixAmt($skillsYearly) }}/yr</span>
                  </td>
                </tr>

                <tr>
                  <td class="py-3 ps-4 fw-semibold matrix-table-title">
                    <i class="bi bi-copy text-success me-2"></i> Daily Prompt Copies
                  </td>
                  <td class="text-center matrix-table-val">
                    {{ $freeDailyPrompts }} / day
                  </td>
                  <td class="text-center matrix-table-val fw-bold">
                    <span class="badge matrix-pill-badge px-2.5 py-1">{{ $proDailyPrompts }} / day</span>
                  </td>
                  <td class="text-center matrix-table-skills-val fw-bold">
                    <span class="badge matrix-pill-badge px-2.5 py-1">{{ $skillsDailyPrompts }} / day</span>
                  </td>
                </tr>

                <tr>
                  <td class="py-3 ps-4 fw-semibold matrix-table-title">
                    <i class="bi bi-collection text-success me-2"></i> Premium Prompts Access
                  </td>
                  <td class="text-center matrix-table-val">
                    <span class="text-danger fw-semibold"><i class="bi bi-x-circle me-1"></i> Locked</span>
                  </td>
                  <td class="text-center fw-bold text-success matrix-table-val">
                    <i class="bi bi-check-circle-fill me-1"></i> 100% Full Library
                  </td>
                  <td class="text-center fw-bold text-success matrix-table-skills-val">
                    <i class="bi bi-check-circle-fill me-1"></i> 100% Full Library
                  </td>
                </tr>

                <tr>
                  <td class="py-3 ps-4 fw-semibold matrix-table-title">
                    <i class="bi bi-file-earmark-zip text-success me-2"></i> AI Skills Library ZIP Downloads
                  </td>
                  <td class="text-center matrix-table-val">
                    <span class="text-danger fw-semibold"><i class="bi bi-x-circle me-1"></i> Locked</span>
                  </td>
                  <td class="text-center matrix-table-val">
                    <span class="text-danger fw-semibold"><i class="bi bi-x-circle me-1"></i> Not Included</span>
                  </td>
                  <td class="text-center fw-bold text-success matrix-table-skills-val">
                    <i class="bi bi-check-circle-fill me-1"></i> Unlimited ZIPs
                  </td>
                </tr>

                <tr>
                  <td class="py-3 ps-4 fw-semibold matrix-table-title">
                    <i class="bi bi-arrow-repeat text-success me-2"></i> Weekly New AI Skills Included
                  </td>
                  <td class="text-center matrix-table-val">
                    <i class="bi bi-dash fs-5"></i>
                  </td>
                  <td class="text-center matrix-table-val">
                    <i class="bi bi-dash fs-5"></i>
                  </td>
                  <td class="text-center fw-bold text-success matrix-table-skills-val">
                    <i class="bi bi-check-circle-fill me-1"></i> Zero Per-Skill Fees
                  </td>
                </tr>

                <tr>
                  <td class="py-3 ps-4 fw-semibold matrix-table-title">
                    <i class="bi bi-download text-success me-2"></i> High-Res Photo Downloads
                  </td>
                  <td class="text-center matrix-table-val">
                    {{ $freeDailyDownloads }} / day
                  </td>
                  <td class="text-center fw-bold matrix-table-val">
                    {{ $proDailyPrompts }} / day <span class="small text-muted fw-normal">({{ number_format($proMonthlyDownloads) }}/mo)</span>
                  </td>
                  <td class="text-center fw-bold matrix-table-skills-val">
                    {{ $skillsDailyPrompts }} / day <span class="small text-muted fw-normal">({{ number_format($skillsMonthlyDownloads) }}/mo)</span>
                  </td>
                </tr>

                <tr>
                  <td class="py-3 ps-4 fw-semibold matrix-table-title">
                    <i class="bi bi-camera text-success me-2"></i> Studio Camera &amp; Lighting Parameters
                  </td>
                  <td class="text-center matrix-table-val">
                    <i class="bi bi-dash fs-5"></i>
                  </td>
                  <td class="text-center fw-bold text-success matrix-table-val">
                    <i class="bi bi-check-circle-fill me-1"></i> Included
                  </td>
                  <td class="text-center fw-bold text-success matrix-table-skills-val">
                    <i class="bi bi-check-circle-fill me-1"></i> Included
                  </td>
                </tr>

                <tr>
                  <td class="py-3 ps-4 fw-semibold matrix-table-title">
                    <i class="bi bi-grid-3x3 text-success me-2"></i> Multi-Angle Output Gallery
                  </td>
                  <td class="text-center matrix-table-val">
                    <i class="bi bi-dash fs-5"></i>
                  </td>
                  <td class="text-center fw-bold text-success matrix-table-val">
                    <i class="bi bi-check-circle-fill me-1"></i> Included
                  </td>
                  <td class="text-center fw-bold text-success matrix-table-skills-val">
                    <i class="bi bi-check-circle-fill me-1"></i> Included
                  </td>
                </tr>

                <tr>
                  <td class="py-3 ps-4 fw-semibold matrix-table-title">
                    <i class="bi bi-briefcase text-success me-2"></i> Commercial Client Rights (Ads, Amazon, Shopify)
                  </td>
                  <td class="text-center matrix-table-val small">
                    Personal use only
                  </td>
                  <td class="text-center fw-bold text-success matrix-table-val">
                    <i class="bi bi-shield-check me-1"></i> 100% Commercial
                  </td>
                  <td class="text-center fw-bold text-success matrix-table-skills-val">
                    <i class="bi bi-shield-check me-1"></i> 100% Commercial
                  </td>
                </tr>

                <tr>
                  <td class="py-3 ps-4 fw-semibold matrix-table-title">
                    <i class="bi bi-cpu text-success me-2"></i> Supported AI Platforms
                  </td>
                  <td class="text-center matrix-table-val small">
                    Midjourney, Gemini, ChatGPT (Basic)
                  </td>
                  <td class="text-center fw-semibold matrix-table-val small">
                    Midjourney, Gemini &amp; ChatGPT
                  </td>
                  <td class="text-center fw-bold text-success matrix-table-skills-val small">
                    Claude, Midjourney, Kling, Flux &amp; Gemini
                  </td>
                </tr>

                <tr>
                  <td class="py-3 ps-4 fw-semibold matrix-table-title">
                    <i class="bi bi-headset text-success me-2"></i> Customer Support
                  </td>
                  <td class="text-center matrix-table-val">
                    Standard
                  </td>
                  <td class="text-center fw-semibold matrix-table-val">
                    Priority Fast-Track
                  </td>
                  <td class="text-center fw-bold matrix-table-skills-val">
                    <span class="badge bg-success text-white px-2.5 py-1">VIP Priority</span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        @if ($showMatrixCta)
        <div class="text-center mt-4">
          <a href="{{ url('pricing') }}" class="btn btn-lg btn-main rounded-pill btn-custom px-4 px-md-5 py-2.5 arrow shadow-sm fw-semibold">
            Choose Your Plan
          </a>
        </div>
        @endif
      </div>
    </div>
  </div>
</section>

<style>
.compare-plans-matrix-section {
  background-color: #f8fafc;
  border-color: #e2e8f0 !important;
}
.matrix-eyebrow-badge {
  background-color: #e2e8f0;
  color: #334155;
}
.matrix-table-wrap {
  border: 1px solid #e2e8f0 !important;
  background-color: #ffffff;
}
.matrix-th {
  background-color: #0f172a !important;
  color: #ffffff !important;
  border-color: rgba(255, 255, 255, 0.1) !important;
}
.matrix-th-skills {
  background-color: #064e3b !important;
  color: #ffffff !important;
  border-color: rgba(255, 255, 255, 0.1) !important;
}
.matrix-table tbody tr {
  background-color: #ffffff;
}
.matrix-table tbody tr:nth-child(even) {
  background-color: #f8fafc;
}
.matrix-table td {
  border-color: #e2e8f0;
}
.matrix-table-title {
  color: #0f172a;
}
.matrix-table-val {
  color: #334155;
}
.matrix-table-skills-val {
  background-color: #f0fdf4 !important;
  color: #0f172a;
}
.matrix-pill-badge {
  background-color: #d1fae5;
  color: #065f46;
}

[data-bs-theme="dark"] .compare-plans-matrix-section {
  background-color: #14171b;
  border-color: rgba(255, 255, 255, 0.08) !important;
}
[data-bs-theme="dark"] .matrix-eyebrow-badge {
  background-color: rgba(255, 255, 255, 0.08);
  color: #e2e8f0;
}
[data-bs-theme="dark"] .matrix-table-wrap {
  border-color: rgba(255, 255, 255, 0.08) !important;
  background-color: #1a1e24;
}
[data-bs-theme="dark"] .matrix-th {
  background-color: #0f1317 !important;
}
[data-bs-theme="dark"] .matrix-th-skills {
  background-color: #043927 !important;
}
[data-bs-theme="dark"] .matrix-table tbody tr {
  background-color: #1a1e24;
}
[data-bs-theme="dark"] .matrix-table tbody tr:nth-child(even) {
  background-color: #161a20;
}
[data-bs-theme="dark"] .matrix-table td {
  border-color: rgba(255, 255, 255, 0.08);
}
[data-bs-theme="dark"] .matrix-table-title {
  color: #f8fafc;
}
[data-bs-theme="dark"] .matrix-table-val {
  color: #e2e8f0;
}
[data-bs-theme="dark"] .matrix-table-skills-val {
  background-color: rgba(0, 214, 144, 0.08) !important;
  color: #f8fafc;
}
[data-bs-theme="dark"] .matrix-pill-badge {
  background-color: rgba(16, 185, 129, 0.18);
  color: #34d399;
}
</style>
